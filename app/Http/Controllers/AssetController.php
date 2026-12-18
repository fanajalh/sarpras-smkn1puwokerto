<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetMutation;
use App\Models\Category;
use App\Models\Room;
use App\Models\Setting;
use App\Models\User;
use App\Support\SimasLookup;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AssetController extends Controller
{
    public function index(Request $request): View
    {
        $roomId = $request->query('room_id');
        $fundingSource = $request->query('funding_source');
        $condition = $request->query('condition');
        $batch = Str::limit(trim((string) $request->query('batch', '')), 80, '');
        $search = Str::limit(trim((string) $request->query('search', '')), 100, '');

        $assetsQuery = Asset::query()
            ->with(['category', 'room.building', 'department'])
            ->latest('id');

        if (! empty($roomId)) {
            $assetsQuery->where('room_id', $roomId);
        }

        if ($batch !== '') {
            $assetsQuery->where('batch_code', $batch);
        }

        if (! empty($fundingSource)) {
            $assetsQuery->where('funding_source', $fundingSource);
        }

        if (! empty($condition)) {
            $assetsQuery->where('current_condition', $condition);
        }

        if ($search !== '') {
            $escapedSearch = addcslashes($search, '%_\\');
            $assetsQuery->where(function ($query) use ($escapedSearch): void {
                $query->where('inventory_code', 'like', "%{$escapedSearch}%")
                    ->orWhere('batch_code', 'like', "%{$escapedSearch}%")
                    ->orWhere('name', 'like', "%{$escapedSearch}%")
                    ->orWhere('brand', 'like', "%{$escapedSearch}%")
                    ->orWhere('serial_number', 'like', "%{$escapedSearch}%");
            });
        }

        $isGroupedMode = $batch === '' && $search === '';
        if ($isGroupedMode) {
            $representativeIds = (clone $assetsQuery)
                ->reorder()
                ->selectRaw('MIN(id) as rep_id')
                ->groupByRaw("COALESCE(NULLIF(batch_code, ''), CONCAT('__SINGLE_', id))")
                ->pluck('rep_id');

            $assetsQuery->whereIn('id', $representativeIds);
        } elseif ($batch !== '') {
            $assetsQuery->reorder()->orderBy('inventory_code');
        }

        $assets = $assetsQuery->paginate($batch !== '' ? 50 : 12)->withQueryString();

        $visibleBatchCodes = $assets->getCollection()
            ->pluck('batch_code')
            ->filter()
            ->unique()
            ->values();

        $batchSummaries = [];
        if ($visibleBatchCodes->isNotEmpty()) {
            $batchItemsQuery = Asset::query()
                ->whereIn('batch_code', $visibleBatchCodes)
                ->with('room')
                ->orderBy('inventory_code');

            if (! empty($roomId)) {
                $batchItemsQuery->where('room_id', $roomId);
            }
            if (! empty($fundingSource)) {
                $batchItemsQuery->where('funding_source', $fundingSource);
            }
            if (! empty($condition)) {
                $batchItemsQuery->where('current_condition', $condition);
            }

            foreach ($batchItemsQuery->get()->groupBy('batch_code') as $code => $items) {
                $firstItem = $items->first();
                $lastItem = $items->last();
                $baseName = trim((string) preg_replace('/\s*\(#\d+\/\d+\)\s*$/', '', $firstItem->name)) ?: $firstItem->name;

                $batchSummaries[$code] = [
                    'total' => $items->count(),
                    'first_code' => $firstItem->inventory_code,
                    'last_code' => $lastItem->inventory_code,
                    'base_name' => $baseName,
                    'room_name' => $firstItem->room?->name ?? '-',
                    'unit_cost' => (float) $firstItem->acquisition_cost,
                    'total_cost' => (float) $items->sum('acquisition_cost'),
                    'conditions' => [
                        'baik' => $items->where('current_condition', 'baik')->count(),
                        'rusak_ringan' => $items->where('current_condition', 'rusak_ringan')->count(),
                        'rusak_berat' => $items->where('current_condition', 'rusak_berat')->count(),
                        'hilang' => $items->where('current_condition', 'hilang')->count(),
                    ],
                ];
            }
        }

        $activeBatchInfo = $batch !== '' ? ($batchSummaries[$batch] ?? null) : null;
        $batchCounts = collect($batchSummaries)->map(fn (array $item): int => $item['total']);

        $rooms = SimasLookup::activeRooms(withBuilding: true);
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount('assets')
            ->orderBy('name')
            ->get();
        $departments = SimasLookup::activeDepartments();
        $users = SimasLookup::activeUsers();
        $allAssets = SimasLookup::assetOptions();

        return view('pages.inventaris.aset', compact(
            'assets',
            'batchCounts',
            'batchSummaries',
            'activeBatchInfo',
            'isGroupedMode',
            'rooms',
            'categories',
            'departments',
            'users',
            'allAssets',
            'roomId',
            'fundingSource',
            'condition',
            'batch',
            'search',
        ));
    }

    public function create(Request $request): View
    {
        $selectedRoomId = $request->query('room_id');
        ['rooms' => $rooms, 'categories' => $categories] = $this->assetFormOptions();

        return view('pages.inventaris.aset-create', compact('rooms', 'categories', 'selectedRoomId'));
    }

    public function edit(Request $request, Asset $asset): View
    {
        ['rooms' => $rooms, 'categories' => $categories] = $this->assetFormOptions($asset);
        $from = $request->query('from') === 'detail' ? 'detail' : 'index';
        $backUrl = $from === 'detail' ? route('aset.show', $asset) : route('aset.index');

        return view('pages.inventaris.aset-edit', compact('asset', 'rooms', 'categories', 'from', 'backUrl'));
    }

    /**
     * Load shared room and category dropdown options for asset create/edit forms.
     */
    private function assetFormOptions(?Asset $asset = null): array
    {
        $rooms = Room::query()
            ->where(function ($query) use ($asset): void {
                $query->where('is_active', true);
                if ($asset?->room_id) {
                    $query->orWhere('id', $asset->room_id);
                }
            })
            ->with('building')
            ->withCount('assets')
            ->orderBy('name')
            ->get();

        $categories = Category::query()
            ->where(function ($query) use ($asset): void {
                $query->where('is_active', true);
                if ($asset?->category_id) {
                    $query->orWhere('id', $asset->category_id);
                }
            })
            ->orderBy('name')
            ->get();

        return compact('rooms', 'categories');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'inventory_code' => ['nullable', 'string', 'max:60', 'unique:assets,inventory_code'],
            'name' => ['required', 'string', 'max:255'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:200'],
            'category_id' => ['required', Rule::exists('categories', 'id')->where('is_active', true)],
            'room_id' => ['required', Rule::exists('rooms', 'id')->where('is_active', true)],
            'department_id' => ['nullable', Rule::exists('departments', 'id')->where('is_active', true)],
            'initial_condition' => ['required', 'in:baik,rusak_ringan,rusak_berat,hilang'],
            'funding_source' => ['required', 'in:bos,apbd,komite,hibah,lainnya'],
            'procurement_year' => ['required', 'integer', 'min:1990', 'max:'.((int) date('Y') + 1)],
            'acquisition_cost' => ['required', 'numeric', 'min:0'],
            'brand' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,jfif,png,webp,gif', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:4096'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,jfif,png,webp,gif', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:4096'],
        ], [
            'inventory_code.unique' => 'Kode inventaris sudah digunakan.',
            'photos.*.uploaded' => 'Foto gagal diunggah. Pastikan ukuran tiap foto maksimal 4MB.',
            'photos.*.image' => 'File lampiran harus berupa gambar yang valid.',
            'photos.*.mimes' => 'Format foto harus JPG, PNG, WebP, atau GIF.',
            'photos.*.max' => 'Ukuran tiap foto maksimal 4MB.',
        ]);

        $photoPaths = [];
        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $photoPaths[] = $file->store('assets', 'public');
            }
        } elseif ($request->hasFile('photo')) {
            $photoPaths[] = $request->file('photo')->store('assets', 'public');
        }
        $photoPath = $photoPaths[0] ?? null;

        $room = Room::query()->find($validated['room_id']);
        $quantity = max(1, (int) ($validated['quantity'] ?? 1));

        if ($quantity === 1) {
            $asset = Asset::query()->create([
                'inventory_code' => $validated['inventory_code'] ?: null,
                'name' => $validated['name'],
                'category_id' => $validated['category_id'],
                'room_id' => $validated['room_id'],
                'department_id' => $validated['department_id'] ?? $room?->department_id,
                'brand' => $validated['brand'] ?? null,
                'serial_number' => $validated['serial_number'] ?? null,
                'funding_source' => $validated['funding_source'],
                'procurement_year' => $validated['procurement_year'],
                'acquisition_cost' => $validated['acquisition_cost'],
                'initial_condition' => $validated['initial_condition'],
                'current_condition' => $validated['initial_condition'],
                'status' => $validated['initial_condition'] === 'hilang' ? 'hilang' : 'aktif',
                'photo_path' => $photoPath,
                'photo_paths' => $photoPaths ?: null,
                'created_by' => $request->user()?->id,
            ]);

            SimasLookup::flushAssets();

            return redirect()->route('aset.show', $asset)->with('success', 'Aset '.$asset->inventory_code.' berhasil ditambahkan.');
        }

        $batchCode = 'SET-'.now()->format('ymdHis').'-'.Str::upper(Str::random(3));

        DB::transaction(function () use ($validated, $quantity, $batchCode, $room, $photoPath, $photoPaths, $request): void {
            activity()->withoutLogs(function () use ($validated, $quantity, $batchCode, $room, $photoPath, $photoPaths, $request): void {
                $prefix = Setting::getValue('asset_code_prefix', 'AST-SMK1-');
                $nextNumber = (Asset::withTrashed()->max('id') ?? 0) + 1;
                $padWidth = max(2, strlen((string) $quantity));
                $customBaseCode = trim((string) ($validated['inventory_code'] ?? ''));

                for ($i = 1; $i <= $quantity; $i++) {
                    $unitLabel = str_pad((string) $i, $padWidth, '0', STR_PAD_LEFT);

                    if ($customBaseCode !== '') {
                        $code = $customBaseCode.'-'.$unitLabel;
                    } else {
                        do {
                            $code = $prefix.str_pad((string) $nextNumber, 4, '0', STR_PAD_LEFT);
                            $nextNumber++;
                        } while (Asset::withTrashed()->where('inventory_code', $code)->exists());
                    }

                    Asset::query()->create([
                        'inventory_code' => $code,
                        'batch_code' => $batchCode,
                        'name' => $validated['name'].' (#'.$unitLabel.'/'.$quantity.')',
                        'category_id' => $validated['category_id'],
                        'room_id' => $validated['room_id'],
                        'department_id' => $validated['department_id'] ?? $room?->department_id,
                        'brand' => $validated['brand'] ?? null,
                        'serial_number' => ! empty($validated['serial_number']) ? $validated['serial_number'].'-'.$unitLabel : null,
                        'funding_source' => $validated['funding_source'],
                        'procurement_year' => $validated['procurement_year'],
                        'acquisition_cost' => $validated['acquisition_cost'],
                        'initial_condition' => $validated['initial_condition'],
                        'current_condition' => $validated['initial_condition'],
                        'status' => $validated['initial_condition'] === 'hilang' ? 'hilang' : 'aktif',
                        'photo_path' => $photoPath,
                        'photo_paths' => $photoPaths ?: null,
                        'created_by' => $request->user()?->id,
                    ]);
                }
            });
        });

        activity('Inventaris Aset')
            ->causedBy($request->user())
            ->event('created_batch')
            ->log(($request->user()?->name ?? 'Petugas')." menambahkan {$quantity} unit aset set {$validated['name']} (batch {$batchCode})");

        SimasLookup::flushAssets();

        return redirect()
            ->route('aset.cetak-qr', ['batch' => $batchCode])
            ->with('success', "Berhasil menambahkan {$quantity} unit {$validated['name']} dengan kode QR unik per unit.");
    }

    public function update(Request $request, Asset $asset): RedirectResponse
    {
        $validated = $request->validate([
            'inventory_code' => ['required', 'string', 'max:60', Rule::unique('assets', 'inventory_code')->ignore($asset->id)],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'current_condition' => ['required', 'in:baik,rusak_ringan,rusak_berat,hilang'],
            'status' => ['required', 'in:aktif,dalam_perbaikan,afkir,hilang'],
            'funding_source' => ['required', 'in:bos,apbd,komite,hibah,lainnya'],
            'procurement_year' => ['required', 'integer', 'min:1990', 'max:'.((int) date('Y') + 1)],
            'acquisition_cost' => ['required', 'numeric', 'min:0'],
            'brand' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,jfif,png,webp,gif', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:4096'],
            'photos' => ['nullable', 'array', 'max:5'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,jfif,png,webp,gif', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:4096'],
            'remove_photo' => ['nullable', 'boolean'],
            'remove_photos' => ['nullable', 'array'],
            'remove_photos.*' => ['string'],
        ], [
            'inventory_code.unique' => 'Kode inventaris sudah digunakan aset lain.',
            'photos.*.uploaded' => 'Foto gagal diunggah. Pastikan ukuran tiap foto maksimal 4MB.',
            'photos.*.image' => 'File lampiran harus berupa gambar yang valid.',
            'photos.*.mimes' => 'Format foto harus JPG, PNG, WebP, atau GIF.',
            'photos.*.max' => 'Ukuran tiap foto maksimal 4MB.',
        ]);

        $currentPaths = $asset->allPhotoPaths();
        $removeList = $request->input('remove_photos', []);
        if ($request->boolean('remove_photo')) {
            $removeList = $currentPaths;
        }
        foreach ($removeList as $delPath) {
            if (in_array($delPath, $currentPaths, true)) {
                $sharedByOtherAsset = Asset::query()
                    ->whereKeyNot($asset->id)
                    ->where(function ($query) use ($delPath): void {
                        $query->where('photo_path', $delPath)
                            ->orWhereJsonContains('photo_paths', $delPath);
                    })
                    ->exists();

                if (! $sharedByOtherAsset) {
                    Storage::disk('public')->delete($delPath);
                }
            }
        }
        $remainingPaths = array_values(array_diff($currentPaths, $removeList));

        if ($request->hasFile('photos')) {
            foreach ($request->file('photos') as $file) {
                $remainingPaths[] = $file->store('assets', 'public');
            }
        } elseif ($request->hasFile('photo')) {
            $remainingPaths[] = $request->file('photo')->store('assets', 'public');
        }
        $remainingPaths = array_slice(array_values($remainingPaths), 0, 5);
        $photoPath = $remainingPaths[0] ?? null;

        $room = Room::query()->find($validated['room_id']);

        $asset->update([
            'inventory_code' => $validated['inventory_code'],
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'room_id' => $validated['room_id'],
            'department_id' => $room?->department_id ?? $asset->department_id,
            'brand' => $validated['brand'] ?? null,
            'serial_number' => $validated['serial_number'] ?? null,
            'funding_source' => $validated['funding_source'],
            'procurement_year' => $validated['procurement_year'],
            'acquisition_cost' => $validated['acquisition_cost'],
            'current_condition' => $validated['current_condition'],
            'status' => $validated['status'],
            'notes' => $validated['notes'] ?? null,
            'photo_path' => $photoPath,
            'photo_paths' => $remainingPaths ?: null,
        ]);

        SimasLookup::flushAssets();

        $redirectTarget = $request->input('from') === 'index'
            ? route('aset.index')
            : route('aset.show', $asset);

        return redirect($redirectTarget)->with('success', 'Data aset '.$asset->inventory_code.' berhasil diperbarui.');
    }

    public function destroy(Asset $asset): RedirectResponse
    {
        $code = $asset->inventory_code;
        $asset->delete();
        SimasLookup::flushAssets();

        return redirect()->route('aset.index')->with('success', 'Aset '.$code.' berhasil dihapus.');
    }

    public function storeCategory(Request $request): RedirectResponse|JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('categories', 'code')->whereNull('deleted_at')],
            'name' => ['required', 'string', 'max:255'],
            'kib_type' => ['nullable', 'in:KIB_A,KIB_B,KIB_C,KIB_E'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'code.required' => 'Kode kategori wajib diisi.',
            'code.unique' => 'Kode kategori sudah terdaftar.',
            'name.required' => 'Nama kategori wajib diisi.',
        ]);

        $code = Str::upper(trim($validated['code']));
        $trashed = Category::onlyTrashed()->where('code', $code)->first();

        if ($trashed) {
            $trashed->restore();
            $trashed->update([
                'name' => trim($validated['name']),
                'kib_type' => $validated['kib_type'] ?? 'KIB_B',
                'description' => $validated['description'] ?? null,
                'is_active' => true,
            ]);
            $category = $trashed;
        } else {
            $category = Category::query()->create([
                'code' => $code,
                'name' => trim($validated['name']),
                'kib_type' => $validated['kib_type'] ?? 'KIB_B',
                'description' => $validated['description'] ?? null,
                'is_active' => true,
            ]);
        }

        SimasLookup::flush();

        if ($request->expectsJson()) {
            return response()->json([
                'id' => $category->id,
                'code' => $category->code,
                'name' => $category->name,
                'kib_type' => $category->kib_type,
                'message' => 'Kategori aset '.$category->name.' berhasil ditambahkan.',
            ], 201);
        }

        return back()->with('success', 'Kategori aset '.$category->name.' berhasil ditambahkan.');
    }

    public function updateCategory(Request $request, Category $category): RedirectResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:30', Rule::unique('categories', 'code')->ignore($category->id)->whereNull('deleted_at')],
            'name' => ['required', 'string', 'max:255'],
            'kib_type' => ['nullable', 'in:KIB_A,KIB_B,KIB_C,KIB_E'],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'code.unique' => 'Kode kategori sudah digunakan.',
        ]);

        $category->update([
            'code' => Str::upper(trim($validated['code'])),
            'name' => trim($validated['name']),
            'kib_type' => $validated['kib_type'] ?? 'KIB_B',
            'description' => $validated['description'] ?? null,
        ]);

        SimasLookup::flush();

        return back()->with('success', 'Kategori aset '.$category->name.' berhasil diperbarui.');
    }

    public function destroyCategory(Category $category): RedirectResponse
    {
        if ($category->assets()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih digunakan oleh aset terdaftar.');
        }

        $name = $category->name;
        $category->delete();
        SimasLookup::flush();

        return back()->with('success', 'Kategori aset '.$name.' berhasil dihapus.');
    }

    public function show(Request $request, ?Asset $asset = null): View
    {
        if (! $asset) {
            if (! $request->user()) {
                abort(404);
            }
            $asset = Asset::query()->firstOrFail();
        }

        if (! $request->user()) {
            $asset->load([
                'category',
                'room.building',
                'damageTickets.maintenanceTask',
            ]);

            $publicTimeline = $asset->damageTickets->map(fn ($ticket): array => [
                'title' => $ticket->title,
                'status' => $ticket->statusLabel(),
                'reported_label' => $ticket->reported_at?->translatedFormat('d M Y') ?? '-',
                'completed_label' => $ticket->completed_at?->translatedFormat('d M Y') ?? 'Dalam penanganan',
            ]);

            return view('pages.publik.qr-asset', compact('asset', 'publicTimeline'));
        }

        $user = $request->user();
        $isStaffAdmin = $user->hasAnyRole(['waka_sarpras', 'operator_sarpras']);
        $isKepsek = $user->hasRole('kepala_sekolah');
        $isPureTeknisi = $user->hasRole('teknisi') && ! $isStaffAdmin && ! $isKepsek;
        $canViewFinancials = $isStaffAdmin || $isKepsek;
        $canViewTicketDetails = $isStaffAdmin || $isPureTeknisi;

        $asset->load([
            'category',
            'room.building',
            'department',
            'creator',
            'mutations.fromRoom',
            'mutations.toRoom',
            'mutations.receivedUser',
            'assetChecks.monitoringPeriod',
            'assetChecks.checker',
            'damageTickets' => function ($query) use ($isPureTeknisi, $user): void {
                $query->with(['reporter', 'maintenanceTask'])->latest('reported_at');
                if ($isPureTeknisi) {
                    $query->whereHas('maintenanceTask', fn ($tq) => $tq->where('technician_id', $user->id));
                }
            },
        ]);

        $rooms = $isStaffAdmin ? SimasLookup::activeRooms() : collect();
        $users = $isStaffAdmin ? SimasLookup::activeUsers() : collect();
        $batchCount = $asset->batch_code
            ? Asset::query()->where('batch_code', $asset->batch_code)->count()
            : 1;

        $qrSvg = (string) QrCode::size(84)->margin(0)->generate(route('aset.show', $asset));

        $timeline = collect();

        foreach ($asset->damageTickets as $ticket) {
            $timeline->push([
                'date' => $ticket->reported_at,
                'date_label' => $ticket->reported_at?->translatedFormat('d M Y') ?? '-',
                'tag' => 'Tiket '.$ticket->statusLabel(),
                'desc' => $ticket->title.' - '.($ticket->maintenanceTask?->action_notes ?: $ticket->description),
                'dot' => $ticket->status === 'selesai' ? 'bg-emerald-500' : 'bg-rose-500',
            ]);
        }

        foreach ($asset->assetChecks as $check) {
            $timeline->push([
                'date' => $check->checked_at,
                'date_label' => $check->checked_at?->translatedFormat('d M Y') ?? '-',
                'tag' => 'Monitoring Kondisi',
                'desc' => 'Dicek pada '.($check->monitoringPeriod?->name ?? 'Periode').' - Kondisi: '.ucfirst(str_replace('_', ' ', $check->condition)),
                'dot' => 'bg-[#1A1A1A]',
            ]);
        }

        foreach ($asset->mutations as $mutation) {
            $timeline->push([
                'date' => $mutation->mutation_date,
                'date_label' => $mutation->mutation_date?->translatedFormat('d M Y') ?? '-',
                'tag' => 'Mutasi Ruangan',
                'desc' => 'Dipindahkan dari '.($mutation->fromRoom?->name ?? '-').' ke '.($mutation->toRoom?->name ?? '-').' ('.$mutation->reason.')',
                'dot' => 'bg-[#F05A28]',
            ]);
        }

        $timeline = $timeline->sortByDesc('date')->values();

        return view('pages.inventaris.aset-detail', compact(
            'asset',
            'qrSvg',
            'timeline',
            'rooms',
            'users',
            'batchCount',
            'isStaffAdmin',
            'isPureTeknisi',
            'canViewFinancials',
            'canViewTicketDetails',
        ));
    }

    public function mutate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asset_id' => ['required', 'exists:assets,id'],
            'to_room_id' => ['required', Rule::exists('rooms', 'id')->where('is_active', true)],
            'mutation_date' => ['required', 'date'],
            'reason' => ['required', 'string', 'max:1000'],
            'received_by' => ['nullable', Rule::exists('users', 'id')->where('is_active', true)],
        ]);

        $asset = Asset::query()->findOrFail($validated['asset_id']);

        if ((int) $validated['to_room_id'] === (int) $asset->room_id) {
            return back()->withErrors(['to_room_id' => 'Ruangan tujuan harus berbeda dengan ruangan saat ini.']);
        }

        DB::transaction(function () use ($asset, $validated, $request): void {
            AssetMutation::query()->create([
                'asset_id' => $asset->id,
                'from_room_id' => $asset->room_id,
                'to_room_id' => $validated['to_room_id'],
                'mutation_date' => $validated['mutation_date'],
                'reason' => $validated['reason'],
                'handover_by' => $request->user()?->id,
                'received_by' => $validated['received_by'] ?? null,
                'created_by' => $request->user()?->id,
            ]);

            $targetRoom = Room::query()->find($validated['to_room_id']);
            $asset->update([
                'room_id' => $validated['to_room_id'],
                'department_id' => $targetRoom?->department_id ?? $asset->department_id,
            ]);
        });

        SimasLookup::flushAssets();

        return back()->with('success', 'Mutasi aset '.$asset->inventory_code.' berhasil diproses.');
    }

    public function split(Request $request, Asset $asset): RedirectResponse
    {
        if (! empty($asset->batch_code) && Asset::query()->where('batch_code', $asset->batch_code)->count() > 1) {
            return back()->withErrors(['quantity' => 'Aset ini sudah terpecah dalam set '.$asset->batch_code.'.']);
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:2', 'max:200'],
            'split_cost' => ['nullable', 'boolean'],
        ]);

        $quantity = (int) $validated['quantity'];
        $splitCost = $request->boolean('split_cost', true);
        $baseCode = preg_replace('/-\d+$/', '', $asset->inventory_code) ?: $asset->inventory_code;
        $baseName = trim((string) preg_replace('/\s*\(.*?(Set|Unit).*?\)\s*$/i', '', $asset->name)) ?: $asset->name;
        $batchCode = 'SET-'.now()->format('ymdHis').'-'.Str::upper(Str::random(3));
        $padWidth = max(2, strlen((string) $quantity));
        $unitCost = $splitCost && $asset->acquisition_cost > 0
            ? round((float) $asset->acquisition_cost / $quantity, 2)
            : (float) $asset->acquisition_cost;

        DB::transaction(function () use ($asset, $quantity, $baseCode, $baseName, $batchCode, $padWidth, $unitCost, $request): void {
            activity()->withoutLogs(function () use ($asset, $quantity, $baseCode, $baseName, $batchCode, $padWidth, $unitCost, $request): void {
                $firstSuffix = str_pad('1', $padWidth, '0', STR_PAD_LEFT);
                $firstCode = $baseCode.'-'.$firstSuffix;
                while (Asset::withTrashed()->where('inventory_code', $firstCode)->where('id', '!=', $asset->id)->exists()) {
                    $firstCode .= '-U1';
                }

                $asset->update([
                    'inventory_code' => $firstCode,
                    'batch_code' => $batchCode,
                    'name' => $baseName.' (#'.$firstSuffix.'/'.$quantity.')',
                    'acquisition_cost' => $unitCost,
                ]);

                for ($i = 2; $i <= $quantity; $i++) {
                    $suffix = str_pad((string) $i, $padWidth, '0', STR_PAD_LEFT);
                    $code = $baseCode.'-'.$suffix;
                    $counter = 1;
                    while (Asset::withTrashed()->where('inventory_code', $code)->exists()) {
                        $code = $baseCode.'-'.$suffix.'-'.$counter++;
                    }

                    Asset::query()->create([
                        'inventory_code' => $code,
                        'batch_code' => $batchCode,
                        'name' => $baseName.' (#'.$suffix.'/'.$quantity.')',
                        'category_id' => $asset->category_id,
                        'room_id' => $asset->room_id,
                        'department_id' => $asset->department_id,
                        'brand' => $asset->brand,
                        'serial_number' => ! empty($asset->serial_number) ? $asset->serial_number.'-'.$suffix : null,
                        'funding_source' => $asset->funding_source,
                        'procurement_year' => $asset->procurement_year,
                        'acquisition_cost' => $unitCost,
                        'initial_condition' => $asset->initial_condition,
                        'current_condition' => $asset->current_condition,
                        'status' => $asset->status,
                        'photo_path' => $asset->photo_path,
                        'photo_paths' => $asset->photo_paths,
                        'specifications' => $asset->specifications,
                        'notes' => $asset->notes,
                        'created_by' => $request->user()?->id,
                    ]);
                }
            });
        });

        activity('Inventaris Aset')
            ->causedBy($request->user())
            ->event('split_batch')
            ->log(($request->user()?->name ?? 'Petugas')." memecah aset {$baseName} menjadi {$quantity} unit (batch {$batchCode})");

        SimasLookup::flushAssets();

        return redirect()
            ->route('aset.cetak-qr', ['batch' => $batchCode])
            ->with('success', "Berhasil memecah menjadi {$quantity} unit dengan kode QR unik per unit.");
    }

    public function printQr(Request $request): View|Response
    {
        $roomId = $request->query('room_id');
        $batchCode = trim((string) $request->query('batch', ''));
        $assetId = $request->query('asset_id');
        $rooms = SimasLookup::activeRooms();
        $selectedRoom = ! empty($roomId) ? $rooms->firstWhere('id', (int) $roomId) : null;
        $roomDoorQrSvg = ($selectedRoom && $batchCode === '' && empty($assetId))
            ? (string) QrCode::size(72)->margin(0)->generate(route('pelaporan', ['room_id' => $selectedRoom->id]))
            : null;

        $batches = Asset::query()
            ->whereNotNull('batch_code')
            ->selectRaw('batch_code, MIN(name) as sample_name, COUNT(*) as total')
            ->groupBy('batch_code')
            ->orderByDesc('batch_code')
            ->get();

        $assetsQuery = Asset::query()
            ->select(['id', 'inventory_code', 'name', 'room_id'])
            ->with('room:id,name')
            ->orderBy('inventory_code');
        if (! empty($roomId)) {
            $assetsQuery->where('room_id', $roomId);
        }
        if ($batchCode !== '') {
            $assetsQuery->where('batch_code', $batchCode);
        }
        if (! empty($assetId)) {
            $assetsQuery->where('id', $assetId);
        }

        if ($request->query('download') === 'pdf') {
            $assetsQuery->limit(200);
        }

        $assets = $assetsQuery->get()->map(function (Asset $asset): Asset {
            $asset->setAttribute(
                'qr_svg',
                (string) QrCode::size(72)->margin(0)->generate(route('aset.show', $asset)),
            );

            return $asset;
        });

        if ($request->query('download') === 'pdf') {
            $schoolName = Setting::getValue('school_name', 'SMK Negeri 1 Purwokerto');
            $pdf = Pdf::loadView('exports.qr-pdf', compact('assets', 'schoolName'));

            activity('Inventaris Aset')
                ->causedBy($request->user())
                ->event('print_qr')
                ->log(($request->user()?->name ?? 'Petugas').' mengunduh PDF Stiker QR ('.$assets->count().' stiker)');

            return $pdf->download('stiker-qr-esarpras.pdf');
        }

        return view('pages.inventaris.cetak-qr', compact('assets', 'rooms', 'batches', 'roomId', 'batchCode', 'assetId', 'selectedRoom', 'roomDoorQrSvg'));
    }

    public function scan(Request $request): View
    {
        $initialCode = trim((string) $request->query('code', ''));

        return view('pages.publik.scan', compact('initialCode'));
    }

    public function scanLookup(Request $request): JsonResponse
    {
        $rawCode = Str::limit(trim((string) $request->query('code', '')), 255, '');

        if ($rawCode === '') {
            return response()->json(['found' => false, 'message' => 'Masukkan kode inventaris atau scan QR.'], 422);
        }

        if (preg_match('/\/aset\/(\d+)/', $rawCode, $matches)) {
            $asset = Asset::query()->with('room.building')->find($matches[1]);
        } else {
            $asset = Asset::query()
                ->with('room.building')
                ->where('inventory_code', $rawCode)
                ->orWhere('qr_token', $rawCode)
                ->first();
        }

        $isStaffAdmin = $request->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']) ?? false;

        if ($asset) {
            return response()->json([
                'found' => true,
                'type' => 'asset',
                'id' => $asset->id,
                'code' => $asset->inventory_code,
                'name' => $asset->name,
                'location' => ($asset->room?->name ?? '-').' ('.($asset->room?->building?->name ?? '-').')',
                'condition' => $asset->conditionLabel(),
                'condition_key' => $asset->current_condition,
                'detail_url' => route('aset.show', $asset),
                'monitoring_url' => $request->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras', 'teknisi'])
                    ? route('monitoring.index', ['asset_id' => $asset->id])
                    : null,
                'report_url' => $isStaffAdmin
                    ? route('perbaikan.create', ['room_id' => $asset->room_id, 'asset_id' => $asset->id])
                    : route('pelaporan', ['room_id' => $asset->room_id, 'asset_id' => $asset->id]),
            ]);
        }

        $room = null;
        if (preg_match('/room_id=(\d+)/', $rawCode, $roomMatches)) {
            $room = Room::query()
                ->where('is_active', true)
                ->with(['building', 'picUser'])
                ->withCount('assets')
                ->find($roomMatches[1]);
        } else {
            $room = Room::query()
                ->where('is_active', true)
                ->with(['building', 'picUser'])
                ->withCount('assets')
                ->where(function ($query) use ($rawCode): void {
                    $query->where('code', $rawCode)
                        ->orWhere('qr_token', $rawCode);
                })
                ->first();
        }

        if ($room) {
            return response()->json([
                'found' => true,
                'type' => 'room',
                'id' => $room->id,
                'code' => $room->code,
                'name' => $room->name,
                'location' => ($room->building?->name ?? '-').' • Lantai '.$room->floor.' ('.$room->assets_count.' unit aset)',
                'condition' => $room->feasibilityLabel(),
                'condition_key' => $room->last_feasibility_status ?? 'layak',
                'detail_url' => $isStaffAdmin
                    ? route('aset.index', ['room_id' => $room->id])
                    : route('pelaporan', ['room_id' => $room->id]),
                'monitoring_url' => $request->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras', 'teknisi'])
                    ? route('monitoring.index', ['room_id' => $room->id])
                    : null,
                'report_url' => $isStaffAdmin
                    ? route('perbaikan.create', ['room_id' => $room->id])
                    : route('pelaporan', ['room_id' => $room->id]),
            ]);
        }

        return response()->json(['found' => false, 'message' => 'Kode QR / inventaris "'.Str::limit($rawCode, 80).'" tidak ditemukan.'], 404);
    }
}
