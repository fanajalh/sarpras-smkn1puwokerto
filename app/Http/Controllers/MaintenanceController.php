<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\DamageTicket;
use App\Models\DamageTicketLog;
use App\Models\MaintenanceCost;
use App\Models\MaintenanceTask;
use App\Models\Room;
use App\Models\User;
use App\Support\SimasFormat;
use App\Support\SimasLookup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MaintenanceController extends Controller
{
    public function laporanMasuk(Request $request): View
    {
        if (! $request->query->has('status')) {
            $request->query->set('status', 'dilaporkan');
        }

        return $this->index($request);
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $isPureTeknisi = $user->hasRole('teknisi') && ! $user->hasAnyRole(['waka_sarpras', 'operator_sarpras']);
        $search = Str::limit(trim((string) $request->query('search', '')), 100, '');
        $status = trim((string) $request->query('status', ''));

        $baseScope = DamageTicket::query();
        if ($isPureTeknisi) {
            $baseScope->whereHas('maintenanceTask', fn ($q) => $q->where('technician_id', $user->id));
        }

        $ticketsQuery = (clone $baseScope)
            ->with(['reporter', 'room', 'asset', 'maintenanceTask.technician'])
            ->latest('reported_at');

        if ($search !== '') {
            $escapedSearch = addcslashes($search, '%_\\');
            $ticketsQuery->where(function ($query) use ($escapedSearch): void {
                $query->where('ticket_number', 'like', "%{$escapedSearch}%")
                    ->orWhere('title', 'like', "%{$escapedSearch}%")
                    ->orWhere('reporter_name', 'like', "%{$escapedSearch}%")
                    ->orWhereHas('reporter', fn ($r) => $r->where('name', 'like', "%{$escapedSearch}%"));
            });
        }

        if ($status === 'proses') {
            $ticketsQuery->whereIn('status', ['diverifikasi', 'dalam_perbaikan']);
        } elseif ($status === 'riwayat') {
            $ticketsQuery->whereIn('status', ['selesai', 'ditolak']);
        } elseif ($status !== '') {
            $ticketsQuery->where('status', $status);
        }

        $tickets = $ticketsQuery->paginate(12)->withQueryString();

        $ticketStats = (clone $baseScope)
            ->selectRaw("
                COUNT(*) as total_all,
                SUM(CASE WHEN urgency = 'darurat' AND status NOT IN ('selesai', 'ditolak') THEN 1 ELSE 0 END) as urgent_open,
                SUM(CASE WHEN status = 'dilaporkan' THEN 1 ELSE 0 END) as waiting_verify,
                SUM(CASE WHEN status = 'dalam_perbaikan' THEN 1 ELSE 0 END) as in_progress,
                SUM(CASE WHEN status IN ('diverifikasi', 'dalam_perbaikan') THEN 1 ELSE 0 END) as active_tickets,
                SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as completed_count,
                SUM(CASE WHEN status = 'ditolak' THEN 1 ELSE 0 END) as rejected_count
            ")
            ->first();

        $urgentOpenCount = (int) ($ticketStats?->urgent_open ?? 0);
        $waitingVerifyCount = (int) ($ticketStats?->waiting_verify ?? 0);
        $inProgressCount = (int) ($ticketStats?->in_progress ?? 0);
        $activeTicketCount = (int) ($ticketStats?->active_tickets ?? 0);
        $completedCount = (int) ($ticketStats?->completed_count ?? 0);
        $rejectedCount = (int) ($ticketStats?->rejected_count ?? 0);
        $allTicketsCount = (int) ($ticketStats?->total_all ?? 0);
        $monthlyCost = (float) MaintenanceTask::query()
            ->whereMonth('updated_at', now()->month)
            ->whereYear('updated_at', now()->year)
            ->sum('total_cost');

        ['reported' => $globalReported, 'in_progress' => $globalInProgress, 'completed' => $globalCompleted] = $this->globalTicketBuckets($baseScope);

        $rooms = SimasLookup::activeRooms();
        $assets = SimasLookup::assetOptions();
        $technicians = SimasLookup::activeTechnicians();

        return view('pages.perbaikan.index', [
            'tickets' => $tickets,
            'search' => $search,
            'status' => $status,
            'isPureTeknisi' => $isPureTeknisi,
            'urgentOpenCount' => $urgentOpenCount,
            'waitingVerifyCount' => $waitingVerifyCount,
            'inProgressCount' => $inProgressCount,
            'activeTicketCount' => $activeTicketCount,
            'completedCount' => $completedCount,
            'rejectedCount' => $rejectedCount,
            'allTicketsCount' => $allTicketsCount,
            'globalReported' => $globalReported,
            'globalInProgress' => $globalInProgress,
            'globalCompleted' => $globalCompleted,
            'monthlyCostCompact' => SimasFormat::rupiahCompact($monthlyCost),
            'rooms' => $rooms,
            'assets' => $assets,
            'technicians' => $technicians,
        ]);
    }

    public function show(Request $request, ?DamageTicket $ticket = null): View
    {
        $user = $request->user();
        $isPureTeknisi = $user->hasRole('teknisi') && ! $user->hasAnyRole(['waka_sarpras', 'operator_sarpras']);

        if (! $ticket) {
            $query = DamageTicket::query()->latest('reported_at');
            if ($isPureTeknisi) {
                $query->whereHas('maintenanceTask', fn ($q) => $q->where('technician_id', $user->id));
            }
            $ticket = $query->firstOrFail();
        }

        $ticket->load([
            'reporter',
            'room.building',
            'asset',
            'photos',
            'logs.user',
            'maintenanceTask.technician',
            'maintenanceTask.costs',
        ]);

        if ($isPureTeknisi && $ticket->maintenanceTask?->technician_id !== $user->id) {
            abort(403, 'Anda hanya dapat melihat tiket yang ditugaskan kepada Anda.');
        }

        $technicians = SimasLookup::activeTechnicians();

        return view('pages.perbaikan.detail', compact('ticket', 'technicians', 'isPureTeknisi'));
    }

    public function create(Request $request): View
    {
        $selectedRoomId = $request->query('room_id');
        $selectedAssetId = $request->query('asset_id');

        $rooms = SimasLookup::activeRooms(withBuilding: true);
        $assets = SimasLookup::assetOptions();

        return view('pages.perbaikan.create', compact(
            'rooms',
            'assets',
            'selectedRoomId',
            'selectedAssetId',
        ));
    }

    public function pelaporan(Request $request): View
    {
        $user = $request->user();
        $selectedRoomId = $request->query('room_id');
        $selectedAssetId = $request->query('asset_id');
        $lookupCode = Str::limit(trim((string) $request->query('kode', '')), 60, '');

        $rooms = SimasLookup::activeRooms(withBuilding: true);
        $assets = SimasLookup::assetOptions();

        if ($user) {
            $myTickets = DamageTicket::query()
                ->with(['room', 'asset', 'maintenanceTask.technician'])
                ->where('reporter_id', $user->id)
                ->latest('reported_at')
                ->get();
        } else {
            $sessionTicketIds = array_values(array_filter(array_map('intval', (array) $request->session()->get('public_ticket_ids', []))));
            $myTickets = count($sessionTicketIds) > 0
                ? DamageTicket::query()
                    ->with(['room', 'asset', 'maintenanceTask'])
                    ->whereIn('id', $sessionTicketIds)
                    ->latest('reported_at')
                    ->get()
                : collect();
        }

        $trackedTicket = null;
        if ($lookupCode !== '') {
            $trackedTicket = DamageTicket::query()
                ->with(['room', 'asset', 'maintenanceTask'])
                ->where('ticket_number', $lookupCode)
                ->first();
        }

        return view('pages.publik.pelaporan', compact(
            'rooms',
            'assets',
            'myTickets',
            'trackedTicket',
            'lookupCode',
            'selectedRoomId',
            'selectedAssetId',
        ));
    }

    public function publicTickets(Request $request): View
    {
        $rawStatus = trim((string) $request->query('status', ''));
        $status = in_array($rawStatus, ['dilaporkan', 'diverifikasi', 'dalam_perbaikan', 'selesai', 'ditolak', 'proses'], true) ? $rawStatus : '';
        $lookupCode = Str::limit(trim((string) $request->query('kode', '')), 100, '');
        $newTicketNumber = Str::limit(trim((string) $request->query('baru', '')), 40, '');

        $baseScope = DamageTicket::query();
        $stats = (clone $baseScope)
            ->selectRaw("
                COUNT(*) as total_all,
                SUM(CASE WHEN status = 'dilaporkan' THEN 1 ELSE 0 END) as reported_count,
                SUM(CASE WHEN status IN ('diverifikasi', 'dalam_perbaikan') THEN 1 ELSE 0 END) as in_progress_count,
                SUM(CASE WHEN status = 'selesai' THEN 1 ELSE 0 END) as completed_count
            ")
            ->first();

        ['reported' => $globalReported, 'in_progress' => $globalInProgress, 'completed' => $globalCompleted] = $this->globalTicketBuckets($baseScope);

        $ticketsQuery = (clone $baseScope)
            ->with(['room:id,name', 'asset:id,inventory_code,name', 'maintenanceTask:damage_ticket_id,assignee_type,technician_id,vendor_name,action_notes', 'maintenanceTask.technician:id,name'])
            ->latest('reported_at');

        if ($status === 'proses') {
            $ticketsQuery->whereIn('status', ['diverifikasi', 'dalam_perbaikan']);
        } elseif ($status !== '') {
            $ticketsQuery->where('status', $status);
        }

        if ($lookupCode !== '') {
            $escapedCode = addcslashes($lookupCode, '%_\\');
            $ticketsQuery->where(function ($q) use ($escapedCode): void {
                $q->where('ticket_number', 'like', "%{$escapedCode}%")
                    ->orWhere('title', 'like', "%{$escapedCode}%");
            });
        }

        $tickets = $ticketsQuery->paginate(10)->withQueryString();

        $user = $request->user();
        if ($user) {
            $myTickets = DamageTicket::query()
                ->with(['room:id,name', 'asset:id,inventory_code,name'])
                ->where('reporter_id', $user->id)
                ->latest('reported_at')
                ->limit(10)
                ->get();
        } else {
            $sessionTicketIds = array_values(array_filter(array_map('intval', (array) $request->session()->get('public_ticket_ids', []))));
            $myTickets = count($sessionTicketIds) > 0
                ? DamageTicket::query()
                    ->with(['room:id,name', 'asset:id,inventory_code,name'])
                    ->whereIn('id', $sessionTicketIds)
                    ->latest('reported_at')
                    ->get()
                : collect();
        }

        return view('pages.publik.tiket', [
            'tickets' => $tickets,
            'myTickets' => $myTickets,
            'status' => $status,
            'lookupCode' => $lookupCode,
            'newTicketNumber' => $newTicketNumber,
            'reportedCount' => (int) ($stats?->reported_count ?? 0),
            'inProgressCount' => (int) ($stats?->in_progress_count ?? 0),
            'completedCount' => (int) ($stats?->completed_count ?? 0),
            'totalAllCount' => (int) ($stats?->total_all ?? 0),
            'globalReported' => $globalReported,
            'globalInProgress' => $globalInProgress,
            'globalCompleted' => $globalCompleted,
        ]);
    }

    /**
     * Fetch lightweight 3-bucket preview lists for global ticket boards.
     */
    private function globalTicketBuckets($baseScope): array
    {
        return [
            'reported' => (clone $baseScope)
                ->with(['room:id,name', 'asset:id,inventory_code,name'])
                ->where('status', 'dilaporkan')
                ->latest('reported_at')
                ->limit(3)
                ->get(['id', 'ticket_number', 'title', 'room_id', 'asset_id', 'status']),
            'in_progress' => (clone $baseScope)
                ->with(['room:id,name', 'asset:id,inventory_code,name'])
                ->whereIn('status', ['diverifikasi', 'dalam_perbaikan'])
                ->latest('reported_at')
                ->limit(3)
                ->get(['id', 'ticket_number', 'title', 'room_id', 'asset_id', 'status']),
            'completed' => (clone $baseScope)
                ->with(['room:id,name', 'asset:id,inventory_code,name'])
                ->where('status', 'selesai')
                ->latest('completed_at')
                ->limit(3)
                ->get(['id', 'ticket_number', 'title', 'room_id', 'asset_id', 'status']),
        ];
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'room_id' => ['nullable', Rule::exists('rooms', 'id')->where('is_active', true)],
            'asset_id' => ['nullable', 'exists:assets,id'],
            'target_selection' => ['nullable', 'string', 'max:60'],
            'reporter_name' => [$user ? 'nullable' : 'required', 'string', 'max:120'],
            'reporter_unit' => ['nullable', 'string', 'max:120'],
            'reporter_phone' => ['nullable', 'string', 'max:40'],
            'urgency' => ['required', 'in:rendah,sedang,tinggi,darurat'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:3000'],
            'photos' => ['nullable', 'array', 'max:3'],
            'photos.*' => ['image', 'mimes:jpg,jpeg,jfif,png,webp,gif', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:4096'],
        ], [
            'reporter_name.required' => 'Nama pelapor wajib diisi.',
            'room_id.exists' => 'Ruangan yang dipilih tidak ditemukan atau tidak aktif.',
            'urgency.required' => 'Tingkat urgensi wajib dipilih.',
            'title.required' => 'Judul keluhan wajib diisi.',
            'description.required' => 'Deskripsi kerusakan wajib diisi.',
            'photos.max' => 'Maksimal 3 foto yang dapat dilampirkan.',
            'photos.*.uploaded' => 'Foto gagal diunggah ke server. Pastikan ukuran file tidak melebihi batas (maks. 4MB).',
            'photos.*.image' => 'Lampiran harus berupa file gambar yang valid (JPG, PNG, atau WebP).',
            'photos.*.mimes' => 'Format foto harus JPG, JPEG, PNG, WebP, atau GIF.',
            'photos.*.mimetypes' => 'Format file foto tidak didukung. Gunakan foto JPG, PNG, atau WebP.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 4MB.',
        ]);

        $roomId = isset($validated['room_id']) ? (int) $validated['room_id'] : null;
        $assetId = isset($validated['asset_id']) ? (int) $validated['asset_id'] : null;

        if (! empty($validated['target_selection'])) {
            if (str_starts_with($validated['target_selection'], 'asset:')) {
                $asset = Asset::query()->find((int) substr($validated['target_selection'], 6));
                if ($asset) {
                    $assetId = $asset->id;
                    $roomId = $asset->room_id;
                }
            } elseif (str_starts_with($validated['target_selection'], 'room:')) {
                $candidateRoomId = (int) substr($validated['target_selection'], 5);
                if (Room::query()->whereKey($candidateRoomId)->where('is_active', true)->exists()) {
                    $roomId = $candidateRoomId;
                }
            }
        }

        if (! empty($assetId)) {
            $resolvedAsset = Asset::query()->find($assetId);
            if ($resolvedAsset && empty($roomId)) {
                $roomId = $resolvedAsset->room_id;
            }
        }

        if (empty($roomId) || ! Room::query()->whereKey($roomId)->where('is_active', true)->exists()) {
            return back()->withInput()->withErrors(['room_id' => 'Pilih ruangan atau aset yang valid.']);
        }

        $ticket = DB::transaction(function () use ($request, $validated, $roomId, $assetId, $user): DamageTicket {
            $reporterName = $user?->name ?: trim((string) ($validated['reporter_name'] ?? 'Warga Sekolah'));
            $reporterUnit = trim((string) ($validated['reporter_unit'] ?? '')) ?: ($user?->department?->name ?? null);
            $reporterPhone = trim((string) ($validated['reporter_phone'] ?? '')) ?: ($user?->phone ?? null);

            $ticket = DamageTicket::query()->create([
                'reporter_id' => $user?->id,
                'reporter_name' => $reporterName,
                'reporter_unit' => $reporterUnit,
                'reporter_phone' => $reporterPhone,
                'room_id' => $roomId,
                'asset_id' => $assetId ?: null,
                'title' => $validated['title'],
                'description' => $validated['description'],
                'urgency' => $validated['urgency'],
                'status' => 'dilaporkan',
                'reported_at' => now(),
            ]);

            if ($request->hasFile('photos')) {
                foreach ($request->file('photos') as $file) {
                    $path = $file->store('ticket-photos', 'public');
                    $ticket->photos()->create([
                        'photo_type' => 'evidence',
                        'file_path' => $path,
                        'original_name' => Str::limit(basename($file->getClientOriginalName()), 200, ''),
                        'mime_type' => $file->getMimeType() ?? 'image/jpeg',
                        'file_size' => $file->getSize() ?? 0,
                        'uploaded_by' => $user?->id,
                    ]);
                }
            }

            DamageTicketLog::query()->create([
                'damage_ticket_id' => $ticket->id,
                'user_id' => $user?->id,
                'event_type' => 'reported',
                'status_to' => 'dilaporkan',
                'description' => 'Tiket kerusakan dibuat oleh '.$ticket->reporterDisplayName(),
                'logged_at' => now(),
            ]);

            return $ticket;
        });

        NotificationController::bumpCacheVersion();

        if (! $user) {
            $recentIds = array_values(array_slice(array_unique(array_merge(
                array_map('intval', (array) $request->session()->get('public_ticket_ids', [])),
                [$ticket->id],
            )), -20));
            $request->session()->put('public_ticket_ids', $recentIds);
        }

        if ($request->input('redirect_to') === 'perbaikan.index' && $user?->hasAnyRole(['waka_sarpras', 'operator_sarpras'])) {
            return redirect()->route('perbaikan.index')->with('success', 'Laporan kerusakan '.$ticket->ticket_number.' berhasil dikirim.');
        }

        return redirect()
            ->route('tiket.index', ['baru' => $ticket->ticket_number])
            ->with('success', 'Laporan '.$ticket->ticket_number.' berhasil dikirim. Simpan kode tiket untuk memantau progres.');
    }

    public function manage(Request $request, DamageTicket $ticket): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:diverifikasi,dalam_perbaikan,selesai,ditolak'],
            'assignee' => ['required', 'string', 'max:160'],
            'due_date' => ['nullable', 'date'],
            'total_cost' => ['nullable', 'numeric', 'min:0'],
            'action_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $assigneeType = 'internal';
        $technicianId = null;
        $vendorName = null;

        if (str_starts_with($validated['assignee'], 'tech:')) {
            $candidateId = (int) substr($validated['assignee'], 5);
            $technicianId = User::role('teknisi')
                ->where('is_active', true)
                ->whereKey($candidateId)
                ->value('id');

            if (! $technicianId) {
                throw ValidationException::withMessages([
                    'assignee' => 'Teknisi aktif yang dipilih tidak valid.',
                ]);
            }
        } elseif (str_starts_with($validated['assignee'], 'vendor:')) {
            $assigneeType = 'vendor';
            $vendorName = trim(substr($validated['assignee'], 7));
            if ($vendorName === '') {
                throw ValidationException::withMessages([
                    'assignee' => 'Nama vendor tidak boleh kosong.',
                ]);
            }
        } else {
            throw ValidationException::withMessages([
                'assignee' => 'Format penugasan teknisi atau vendor tidak valid.',
            ]);
        }

        DB::transaction(function () use ($request, $ticket, $validated, $assigneeType, $technicianId, $vendorName): void {
            $user = $request->user();
            $prevStatus = $ticket->status;
            $newStatus = $validated['status'];

            $ticketUpdates = ['status' => $newStatus];
            if ($newStatus === 'diverifikasi' && ! $ticket->verified_at) {
                $ticketUpdates['verified_by'] = $user->id;
                $ticketUpdates['verified_at'] = now();
            }
            if ($newStatus === 'ditolak') {
                $ticketUpdates['rejected_by'] = $user->id;
                $ticketUpdates['rejected_at'] = now();
                $ticketUpdates['rejection_reason'] = $validated['action_notes'] ?? 'Ditolak oleh admin sarpras';
            }
            if ($newStatus === 'selesai') {
                $ticketUpdates['completed_at'] = now();
            }

            $ticket->update($ticketUpdates);

            $taskStatus = match ($newStatus) {
                'selesai' => 'selesai',
                'ditolak' => 'dibatalkan',
                'dalam_perbaikan' => 'dikerjakan',
                default => 'ditugaskan',
            };

            $costAmount = isset($validated['total_cost']) ? (float) $validated['total_cost'] : 0;

            $task = MaintenanceTask::query()->updateOrCreate(
                ['damage_ticket_id' => $ticket->id],
                [
                    'assigned_by' => $user->id,
                    'assignee_type' => $assigneeType,
                    'technician_id' => $technicianId,
                    'vendor_name' => $vendorName,
                    'due_date' => $validated['due_date'] ?? now()->addDays(3)->toDateString(),
                    'status' => $taskStatus,
                    'progress_percent' => $taskStatus === 'selesai' ? 100 : ($taskStatus === 'dikerjakan' ? 50 : 10),
                    'action_notes' => $validated['action_notes'] ?? null,
                    'total_cost' => $costAmount,
                    'assigned_at' => now(),
                    'completed_at' => $taskStatus === 'selesai' ? now() : null,
                ],
            );

            if ($costAmount > 0 && $task->costs()->count() === 0) {
                MaintenanceCost::query()->create([
                    'maintenance_task_id' => $task->id,
                    'item_name' => $validated['action_notes'] ?: 'Biaya servis / sparepart',
                    'cost_type' => 'komponen',
                    'quantity' => 1,
                    'unit' => 'paket',
                    'unit_price' => $costAmount,
                    'subtotal' => $costAmount,
                    'created_by' => $user->id,
                ]);
            }

            if ($ticket->asset) {
                if ($newStatus === 'dalam_perbaikan') {
                    $ticket->asset->update(['status' => 'dalam_perbaikan']);
                } elseif ($newStatus === 'selesai') {
                    $ticket->asset->update([
                        'status' => 'aktif',
                        'current_condition' => 'baik',
                    ]);
                }
            }

            DamageTicketLog::query()->create([
                'damage_ticket_id' => $ticket->id,
                'user_id' => $user->id,
                'event_type' => $newStatus === 'selesai' ? 'completed' : ($newStatus === 'ditolak' ? 'rejected' : 'assigned'),
                'status_from' => $prevStatus,
                'status_to' => $newStatus,
                'description' => $validated['action_notes'] ?: 'Status tiket diperbarui menjadi '.$ticket->statusLabel(),
                'logged_at' => now(),
            ]);
        });

        SimasLookup::flushAssets();
        NotificationController::bumpCacheVersion();

        return back()->with('success', 'Tiket '.$ticket->ticket_number.' berhasil diperbarui.');
    }
}
