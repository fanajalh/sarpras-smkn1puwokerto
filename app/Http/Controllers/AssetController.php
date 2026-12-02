<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetMutation;
use App\Models\Category;
use App\Models\Department;
use App\Models\Room;
use App\Models\Setting;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class AssetController extends Controller
{
    public function index(Request $request): View
    {
        $roomId = $request->query('room_id');
        $fundingSource = $request->query('funding_source');
        $condition = $request->query('condition');
        $search = trim((string) $request->query('search', ''));

        $assetsQuery = Asset::query()
            ->with(['category', 'room.building', 'department'])
            ->latest('id');

        if (! empty($roomId)) {
            $assetsQuery->where('room_id', $roomId);
        }

        if (! empty($fundingSource)) {
            $assetsQuery->where('funding_source', $fundingSource);
        }

        if (! empty($condition)) {
            $assetsQuery->where('current_condition', $condition);
        }

        if ($search !== '') {
            $assetsQuery->where(function ($query) use ($search): void {
                $query->where('inventory_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('brand', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%");
            });
        }

        $assets = $assetsQuery->paginate(12)->withQueryString();

        $rooms = Room::query()->where('is_active', true)->with('building')->orderBy('name')->get();
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();
        $departments = Department::query()->where('is_active', true)->orderBy('name')->get();
        $users = User::query()->where('is_active', true)->orderBy('name')->get();
        $allAssets = Asset::query()->with('room')->orderBy('inventory_code')->get();

        return view('pages.aset', compact(
            'assets',
            'rooms',
            'categories',
            'departments',
            'users',
            'allAssets',
            'roomId',
            'fundingSource',
            'condition',
            'search',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'inventory_code' => ['nullable', 'string', 'max:60', 'unique:assets,inventory_code'],
            'name' => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'room_id' => ['required', 'exists:rooms,id'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'initial_condition' => ['required', 'in:baik,rusak_ringan,rusak_berat,hilang'],
            'funding_source' => ['required', 'in:bos,apbd,komite,hibah,lainnya'],
            'procurement_year' => ['required', 'integer', 'min:1990', 'max:'.((int) date('Y') + 1)],
            'acquisition_cost' => ['required', 'numeric', 'min:0'],
            'brand' => ['nullable', 'string', 'max:255'],
            'serial_number' => ['nullable', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'max:4096'],
        ], [
            'inventory_code.unique' => 'Kode inventaris sudah digunakan.',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('assets', 'public');
        }

        $room = Room::query()->find($validated['room_id']);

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
            'created_by' => $request->user()?->id,
        ]);

        return redirect()->route('aset.show', $asset)->with('success', 'Aset '.$asset->inventory_code.' berhasil ditambahkan.');
    }

    public function show(?Asset $asset = null): View
    {
        if (! $asset) {
            $asset = Asset::query()->firstOrFail();
        }

        $asset->load([
            'category',
            'room.building',
            'department',
            'mutations.fromRoom',
            'mutations.toRoom',
            'mutations.receivedUser',
            'assetChecks.monitoringPeriod',
            'assetChecks.checker',
            'damageTickets.maintenanceTask',
        ]);

        $rooms = Room::query()->where('is_active', true)->orderBy('name')->get();
        $users = User::query()->where('is_active', true)->orderBy('name')->get();

        $qrSvg = (string) QrCode::size(84)->margin(0)->generate(route('aset.show', $asset));

        $timeline = collect();

        foreach ($asset->damageTickets as $ticket) {
            $timeline->push([
                'date' => $ticket->reported_at,
                'date_label' => $ticket->reported_at?->translatedFormat('d M Y') ?? '-',
                'tag' => 'Tiket '.$ticket->statusLabel(),
                'desc' => $ticket->title.' — '.($ticket->maintenanceTask?->action_notes ?: $ticket->description),
                'dot' => $ticket->status === 'selesai' ? 'bg-emerald-500' : 'bg-rose-500',
            ]);
        }

        foreach ($asset->assetChecks as $check) {
            $timeline->push([
                'date' => $check->checked_at,
                'date_label' => $check->checked_at?->translatedFormat('d M Y') ?? '-',
                'tag' => 'Monitoring Kondisi',
                'desc' => 'Dicek pada '.($check->monitoringPeriod?->name ?? 'Periode').' — Kondisi: '.ucfirst(str_replace('_', ' ', $check->condition)),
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

        return view('pages.aset-detail', compact('asset', 'qrSvg', 'timeline', 'rooms', 'users'));
    }

    public function mutate(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'asset_id' => ['required', 'exists:assets,id'],
            'to_room_id' => ['required', 'exists:rooms,id'],
            'mutation_date' => ['required', 'date'],
            'reason' => ['required', 'string', 'max:1000'],
            'received_by' => ['nullable', 'exists:users,id'],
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

        return back()->with('success', 'Mutasi aset '.$asset->inventory_code.' berhasil diproses.');
    }

    public function printQr(Request $request): View|Response
    {
        $roomId = $request->query('room_id');
        $rooms = Room::query()->where('is_active', true)->orderBy('name')->get();

        $assetsQuery = Asset::query()->with('room')->orderBy('inventory_code');
        if (! empty($roomId)) {
            $assetsQuery->where('room_id', $roomId);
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

            return $pdf->download('stiker-qr-simas.pdf');
        }

        return view('pages.cetak-qr', compact('assets', 'rooms', 'roomId'));
    }

    public function scan(Request $request): View
    {
        $initialCode = trim((string) $request->query('code', ''));
        $firstAsset = Asset::query()->with('room.building')->first();

        return view('pages.scan', compact('initialCode', 'firstAsset'));
    }

    public function scanLookup(Request $request): JsonResponse
    {
        $rawCode = trim((string) $request->query('code', ''));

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
                'monitoring_url' => route('monitoring.index', ['asset_id' => $asset->id]),
                'report_url' => route('pelaporan', ['room_id' => $asset->room_id, 'asset_id' => $asset->id]),
            ]);
        }

        $room = Room::query()
            ->with(['building', 'picUser'])
            ->withCount('assets')
            ->where('code', $rawCode)
            ->orWhere('qr_token', $rawCode)
            ->first();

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
                'detail_url' => route('aset.index', ['room_id' => $room->id]),
                'monitoring_url' => route('monitoring.index', ['room_id' => $room->id]),
                'report_url' => route('pelaporan', ['room_id' => $room->id]),
            ]);
        }

        return response()->json(['found' => false, 'message' => 'Kode QR / inventaris "'.$rawCode.'" tidak ditemukan.'], 404);
    }
}
