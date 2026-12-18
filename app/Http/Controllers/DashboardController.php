<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\BudgetProposal;
use App\Models\Category;
use App\Models\DamageTicket;
use App\Models\DamageTicketLog;
use App\Models\MaintenanceCost;
use App\Models\MaintenanceTask;
use App\Models\Room;
use App\Models\Setting;
use App\Models\User;
use App\Support\SimasFormat;
use App\Support\SimasLookup;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $selectedYear = (int) $request->query('year', date('Y'));
        $search = Str::limit(trim((string) $request->query('search', '')), 100, '');
        $statusFilter = trim((string) $request->query('ticket_status', ''));

        $years = SimasLookup::procurementYears();

        $totalAssetValue = (float) Asset::query()
            ->where('status', '!=', 'afkir')
            ->where('procurement_year', '<=', $selectedYear)
            ->sum('acquisition_cost');

        $ticketStatusCounts = DamageTicket::query()
            ->whereIn('status', ['dilaporkan', 'diverifikasi', 'dalam_perbaikan', 'selesai'])
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $waitingReviewCount = (int) ($ticketStatusCounts['dilaporkan'] ?? 0);
        $verifiedQueueCount = (int) ($ticketStatusCounts['diverifikasi'] ?? 0);
        $inRepairCount = (int) ($ticketStatusCounts['dalam_perbaikan'] ?? 0);
        $inProgressFlowCount = $verifiedQueueCount + $inRepairCount;
        $completedTotalCount = (int) ($ticketStatusCounts['selesai'] ?? 0);

        $pendingReports = DamageTicket::query()
            ->with(['reporter', 'room', 'asset'])
            ->whereIn('status', ['dilaporkan', 'diverifikasi'])
            ->orderByRaw("CASE urgency WHEN 'darurat' THEN 0 WHEN 'tinggi' THEN 1 WHEN 'sedang' THEN 2 ELSE 3 END")
            ->latest('reported_at')
            ->limit(2)
            ->get();

        $conditionCounts = Asset::query()
            ->whereIn('current_condition', ['baik', 'rusak_ringan', 'rusak_berat'])
            ->selectRaw('current_condition, COUNT(*) as total')
            ->groupBy('current_condition')
            ->pluck('total', 'current_condition');

        $baikCount = (int) ($conditionCounts['baik'] ?? 0);
        $rusakRinganCount = (int) ($conditionCounts['rusak_ringan'] ?? 0);
        $rusakBeratCount = (int) ($conditionCounts['rusak_berat'] ?? 0);
        $totalActiveAssets = $baikCount + $rusakRinganCount + $rusakBeratCount;
        $baikPercent = $totalActiveAssets > 0 ? (int) round(($baikCount / $totalActiveAssets) * 100) : 0;

        $roomFeasibility = Room::query()
            ->where('is_active', true)
            ->selectRaw("COUNT(*) as total_rooms, SUM(CASE WHEN last_feasibility_status = 'layak' THEN 1 ELSE 0 END) as layak_rooms")
            ->first();
        $totalActiveRooms = (int) ($roomFeasibility?->total_rooms ?? 0);
        $layakRoomsCount = (int) ($roomFeasibility?->layak_rooms ?? 0);
        $layakRoomPercent = $totalActiveRooms > 0 ? (int) round(($layakRoomsCount / $totalActiveRooms) * 100) : 0;

        $windowStart = Carbon::now()->subMonths(7)->startOfMonth();
        $isSqlite = DB::connection()->getDriverName() === 'sqlite';
        $reportedYearExpr = $isSqlite ? "CAST(strftime('%Y', reported_at) AS INTEGER)" : 'YEAR(reported_at)';
        $reportedMonthExpr = $isSqlite ? "CAST(strftime('%m', reported_at) AS INTEGER)" : 'MONTH(reported_at)';
        $completedYearExpr = $isSqlite ? "CAST(strftime('%Y', completed_at) AS INTEGER)" : 'YEAR(completed_at)';
        $completedMonthExpr = $isSqlite ? "CAST(strftime('%m', completed_at) AS INTEGER)" : 'MONTH(completed_at)';

        $masukByMonth = DamageTicket::query()
            ->where('reported_at', '>=', $windowStart)
            ->selectRaw("{$reportedYearExpr} as yr, {$reportedMonthExpr} as mo, COUNT(*) as total")
            ->groupByRaw("{$reportedYearExpr}, {$reportedMonthExpr}")
            ->get()
            ->mapWithKeys(fn ($row) => ["{$row->yr}-{$row->mo}" => (int) $row->total]);

        $selesaiByMonth = DamageTicket::query()
            ->where('status', 'selesai')
            ->whereNotNull('completed_at')
            ->where('completed_at', '>=', $windowStart)
            ->selectRaw("{$completedYearExpr} as yr, {$completedMonthExpr} as mo, COUNT(*) as total")
            ->groupByRaw("{$completedYearExpr}, {$completedMonthExpr}")
            ->get()
            ->mapWithKeys(fn ($row) => ["{$row->yr}-{$row->mo}" => (int) $row->total]);

        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $rawChartRows = [];
        $maxCombined = 0;
        for ($i = 7; $i >= 0; $i--) {
            $monthDate = Carbon::now()->subMonths($i);
            $ymKey = "{$monthDate->year}-{$monthDate->month}";
            $masuk = $masukByMonth[$ymKey] ?? 0;
            $selesai = $selesaiByMonth[$ymKey] ?? 0;
            $maxCombined = max($maxCombined, $masuk + $selesai);

            $rawChartRows[] = [
                'label' => $monthNames[$monthDate->month - 1],
                'masuk' => $masuk,
                'selesai' => $selesai,
            ];
        }

        $chartMax = max(5, (int) (ceil($maxCombined / 5) * 5));
        $chartSeries = array_map(function (array $row) use ($chartMax): array {
            $row['masuk_height'] = $row['masuk'] > 0 ? max(8, (int) round(($row['masuk'] / $chartMax) * 100)) : 0;
            $row['selesai_height'] = $row['selesai'] > 0 ? max(8, (int) round(($row['selesai'] / $chartMax) * 100)) : 0;

            return $row;
        }, $rawChartRows);

        $budgetTotal = max(0.0, (float) Setting::getValue('maintenance_budget_total', 0));
        $budgetUsed = (float) MaintenanceTask::query()
            ->whereYear('assigned_at', $selectedYear)
            ->sum('total_cost');
        $budgetPercent = $budgetTotal > 0 ? (int) round(($budgetUsed / $budgetTotal) * 100) : 0;

        $ticketsQuery = DamageTicket::query()
            ->with('maintenanceTask')
            ->latest('reported_at');

        if ($search !== '') {
            $escapedSearch = addcslashes($search, '%_\\');
            $ticketsQuery->where(function ($query) use ($escapedSearch): void {
                $query->where('ticket_number', 'like', "%{$escapedSearch}%")
                    ->orWhere('title', 'like', "%{$escapedSearch}%");
            });
        }

        if ($statusFilter !== '') {
            $ticketsQuery->where('status', $statusFilter);
        }

        $recentRows = $ticketsQuery->limit(6)->get()->map(function (DamageTicket $ticket): array {
            $statusDisplay = $ticket->urgency === 'darurat' && $ticket->status !== 'selesai'
                ? 'Darurat'
                : match ($ticket->status) {
                    'selesai' => 'Selesai',
                    'dalam_perbaikan' => 'Proses',
                    'ditolak' => 'Ditolak',
                    default => $ticket->statusLabel(),
                };

            return [
                'id' => $ticket->id,
                'code' => $ticket->ticket_number,
                'title' => $ticket->title,
                'cost' => SimasFormat::rupiah($ticket->maintenanceTask?->total_cost ?? 0),
                'status' => $statusDisplay,
                'date' => $ticket->reported_at?->translatedFormat('d M Y, H:i') ?? '-',
            ];
        })->all();

        $rooms = SimasLookup::activeRooms(withBuilding: true, withAssetCount: true);
        $categories = SimasLookup::activeCategories();
        $allAssets = SimasLookup::assetOptions();
        $users = SimasLookup::activeUsers();
        $technicians = SimasLookup::activeTechnicians();

        return view('pages.dashboard.admin', [
            'selectedYear' => $selectedYear,
            'years' => $years,
            'totalAssetValueFormatted' => SimasFormat::rupiah($totalAssetValue),
            'waitingReviewCount' => $waitingReviewCount,
            'verifiedQueueCount' => $verifiedQueueCount,
            'inRepairCount' => $inRepairCount,
            'inProgressFlowCount' => $inProgressFlowCount,
            'completedTotalCount' => $completedTotalCount,
            'pendingReports' => $pendingReports,
            'technicians' => $technicians,
            'baikCount' => number_format($baikCount, 0, ',', '.'),
            'baikPercent' => $baikPercent,
            'totalActiveAssets' => $totalActiveAssets,
            'totalActiveAssetsFormatted' => number_format($totalActiveAssets, 0, ',', '.'),
            'rusakRinganCount' => number_format($rusakRinganCount, 0, ',', '.'),
            'rusakBeratCount' => number_format($rusakBeratCount, 0, ',', '.'),
            'layakRoomsCount' => number_format($layakRoomsCount, 0, ',', '.'),
            'totalActiveRoomsCount' => $totalActiveRooms,
            'totalActiveRooms' => number_format($totalActiveRooms, 0, ',', '.'),
            'layakRoomPercent' => $layakRoomPercent,
            'chartSeries' => $chartSeries,
            'chartMax' => $chartMax,
            'budgetUsedLabel' => SimasFormat::rupiahCompact($budgetUsed),
            'budgetTotalLabel' => SimasFormat::rupiahCompact($budgetTotal),
            'budgetPercent' => $budgetPercent,
            'recentRows' => $recentRows,
            'search' => $search,
            'statusFilter' => $statusFilter,
            'rooms' => $rooms,
            'categories' => $categories,
            'allAssets' => $allAssets,
            'users' => $users,
        ]);
    }

    public function teknisi(Request $request): View
    {
        $user = $request->user();
        $statusFilter = trim((string) $request->query('status', ''));

        $baseQuery = MaintenanceTask::query()
            ->with(['damageTicket.room.building', 'damageTicket.asset', 'costs', 'technician']);

        if ($user->hasRole('teknisi') && ! $user->hasAnyRole(['waka_sarpras', 'operator_sarpras'])) {
            $baseQuery->where('technician_id', $user->id);
        }

        $urgentCount = (clone $baseQuery)
            ->whereIn('status', ['ditugaskan', 'dikerjakan'])
            ->whereHas('damageTicket', fn ($q) => $q->whereIn('urgency', ['darurat', 'tinggi']))
            ->count();

        $activeCount = (clone $baseQuery)
            ->where('status', 'dikerjakan')
            ->count();

        $completedMonthCount = (clone $baseQuery)
            ->where('status', 'selesai')
            ->whereMonth('completed_at', now()->month)
            ->whereYear('completed_at', now()->year)
            ->count();

        if ($statusFilter !== '') {
            $baseQuery->where('status', $statusFilter);
        }

        $tasks = $baseQuery->latest('assigned_at')->get();

        $activeLocations = $tasks
            ->filter(fn ($task) => $task->status !== 'selesai' && $task->damageTicket?->room)
            ->groupBy(fn ($task) => $task->damageTicket->room_id)
            ->map(function ($group) {
                $firstTicket = $group->first()->damageTicket;
                $room = $firstTicket->room;
                $hasUrgent = $group->contains(fn ($t) => in_array($t->damageTicket?->urgency, ['darurat', 'tinggi'], true));

                return [
                    'room_id' => $room->id,
                    'room_code' => $room->code,
                    'room_name' => $room->name,
                    'building_name' => $room->building?->name ?? '-',
                    'floor' => $room->floor,
                    'tasks_count' => $group->count(),
                    'has_urgent' => $hasUrgent,
                    'sample_issue' => $firstTicket->title,
                ];
            })
            ->values();

        return view('pages.dashboard.teknisi', compact(
            'tasks',
            'statusFilter',
            'urgentCount',
            'activeCount',
            'completedMonthCount',
            'activeLocations',
        ));
    }

    public function updateTeknisiTask(Request $request, MaintenanceTask $task): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasRole('teknisi') && ! $user->hasAnyRole(['waka_sarpras', 'operator_sarpras']) && $task->technician_id !== $user->id) {
            abort(403, 'Anda tidak berhak memperbarui tugas ini.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:ditugaskan,dikerjakan,selesai,dibatalkan'],
            'final_condition' => ['nullable', 'in:baik,rusak_ringan,rusak_berat,hilang'],
            'cost_item' => ['nullable', 'string', 'max:255'],
            'total_cost' => ['nullable', 'numeric', 'min:0'],
            'action_notes' => ['nullable', 'string', 'max:2000'],
            'after_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,jfif,png,webp,gif', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:4096'],
            'after_photos' => ['nullable', 'array', 'max:5'],
            'after_photos.*' => ['image', 'mimes:jpg,jpeg,jfif,png,webp,gif', 'mimetypes:image/jpeg,image/png,image/webp,image/gif', 'max:4096'],
        ], [
            'after_photos.*.uploaded' => 'Foto sesudah perbaikan gagal diunggah (maks. 4MB per foto).',
            'after_photos.*.image' => 'Lampiran harus berupa gambar yang valid.',
            'after_photos.*.mimes' => 'Format foto harus JPG, PNG, WebP, atau GIF.',
            'after_photos.*.max' => 'Ukuran tiap foto maksimal 4MB.',
        ]);

        DB::transaction(function () use ($request, $task, $validated, $user): void {
            $uploadedAfterFiles = [];
            if ($request->hasFile('after_photos')) {
                $uploadedAfterFiles = $request->file('after_photos');
            } elseif ($request->hasFile('after_photo')) {
                $uploadedAfterFiles = [$request->file('after_photo')];
            }

            $newAfterPaths = [];
            foreach ($uploadedAfterFiles as $file) {
                $newAfterPaths[] = [
                    'path' => $file->store('maintenance-photos', 'public'),
                    'name' => Str::limit(basename($file->getClientOriginalName()), 200, ''),
                    'mime' => $file->getMimeType() ?? 'image/jpeg',
                    'size' => $file->getSize() ?? 0,
                ];
            }

            $photoPath = $newAfterPaths[0]['path'] ?? $task->after_photo_path;

            $taskStatus = $validated['status'];
            $costAmount = isset($validated['total_cost']) ? (float) $validated['total_cost'] : (float) $task->total_cost;

            $task->update([
                'status' => $taskStatus,
                'progress_percent' => $taskStatus === 'selesai' ? 100 : ($taskStatus === 'dikerjakan' ? 60 : 15),
                'final_condition' => $validated['final_condition'] ?? $task->final_condition,
                'action_notes' => $validated['action_notes'] ?? $task->action_notes,
                'after_photo_path' => $photoPath,
                'total_cost' => $costAmount,
                'started_at' => $task->started_at ?? ($taskStatus === 'dikerjakan' ? now() : null),
                'completed_at' => $taskStatus === 'selesai' ? now() : null,
            ]);

            if (! empty($validated['cost_item']) && $costAmount > 0) {
                MaintenanceCost::query()->create([
                    'maintenance_task_id' => $task->id,
                    'item_name' => $validated['cost_item'],
                    'cost_type' => 'komponen',
                    'quantity' => 1,
                    'unit' => 'paket',
                    'unit_price' => $costAmount,
                    'subtotal' => $costAmount,
                    'created_by' => $user->id,
                ]);
                $task->update(['total_cost' => (float) $task->costs()->sum('subtotal')]);
            }

            $ticket = $task->damageTicket;
            $previousTicketStatus = $ticket->status;
            $newTicketStatus = $taskStatus === 'selesai' ? 'selesai' : ($taskStatus === 'dibatalkan' ? 'ditolak' : 'dalam_perbaikan');

            $ticket->update([
                'status' => $newTicketStatus,
                'completed_at' => $newTicketStatus === 'selesai' ? now() : null,
            ]);

            foreach ($newAfterPaths as $item) {
                $ticket->photos()->create([
                    'photo_type' => 'after_repair',
                    'file_path' => $item['path'],
                    'original_name' => $item['name'],
                    'mime_type' => $item['mime'],
                    'file_size' => $item['size'],
                    'uploaded_by' => $user->id,
                ]);
            }

            DamageTicketLog::query()->create([
                'damage_ticket_id' => $ticket->id,
                'user_id' => $user->id,
                'event_type' => $newTicketStatus === 'selesai' ? 'completed' : 'progress_updated',
                'status_from' => $previousTicketStatus,
                'status_to' => $newTicketStatus,
                'description' => $validated['action_notes'] ?: 'Progres perbaikan diperbarui oleh '.$user->name,
                'logged_at' => now(),
            ]);

            if ($ticket->asset && ! empty($validated['final_condition'])) {
                $ticket->asset->update([
                    'current_condition' => $validated['final_condition'],
                    'status' => $newTicketStatus === 'selesai'
                        ? ($validated['final_condition'] === 'hilang' ? 'hilang' : 'aktif')
                        : 'dalam_perbaikan',
                ]);
            }
        });

        SimasLookup::flushAssets();
        NotificationController::bumpCacheVersion();

        return back()->with('success', 'Progres perbaikan tiket '.$task->damageTicket->ticket_number.' berhasil disimpan.');
    }

    public function pimpinan(): View
    {
        $assetStats = Asset::query()
            ->selectRaw("COUNT(*) as total_count, COALESCE(SUM(CASE WHEN status != 'afkir' THEN acquisition_cost ELSE 0 END), 0) as total_val, SUM(CASE WHEN current_condition = 'baik' THEN 1 ELSE 0 END) as baik_count")
            ->first();

        $totalAssetValue = (float) ($assetStats?->total_val ?? 0);
        $totalAssets = (int) ($assetStats?->total_count ?? 0);
        $baikAssets = (int) ($assetStats?->baik_count ?? 0);
        $baikPercent = $totalAssets > 0 ? round(($baikAssets / $totalAssets) * 100, 1) : 0;

        $roomStats = Room::query()
            ->where('is_active', true)
            ->selectRaw("COUNT(*) as total_count, SUM(CASE WHEN last_feasibility_status IN ('perlu_perhatian', 'rusak_berat') THEN 1 ELSE 0 END) as rehab_count")
            ->first();

        $totalRooms = (int) ($roomStats?->total_count ?? 0);
        $rehabRoomsCount = (int) ($roomStats?->rehab_count ?? 0);
        $rehabPercent = $totalRooms > 0 ? round(($rehabRoomsCount / $totalRooms) * 100) : 0;

        $pendingProposals = BudgetProposal::query()
            ->with(['department', 'proposer'])
            ->whereIn('status', ['diajukan', 'direview'])
            ->orderByRaw("CASE priority WHEN 'P1' THEN 1 WHEN 'P2' THEN 2 ELSE 3 END")
            ->latest()
            ->get();

        $pendingTotalAmount = (float) $pendingProposals->sum('estimated_total_cost');
        $recentProposals = BudgetProposal::query()
            ->with(['department', 'proposer'])
            ->latest()
            ->limit(6)
            ->get();

        return view('pages.dashboard.pimpinan', [
            'totalAssetValueCompact' => SimasFormat::rupiah($totalAssetValue),
            'baikPercent' => $baikPercent,
            'baikAssets' => $baikAssets,
            'totalAssets' => $totalAssets,
            'rehabRoomsCount' => $rehabRoomsCount,
            'totalRooms' => $totalRooms,
            'rehabPercent' => $rehabPercent,
            'pendingProposals' => $pendingProposals,
            'recentProposals' => $recentProposals,
            'pendingCount' => $pendingProposals->count(),
            'pendingAmountCompact' => SimasFormat::rupiahCompact($pendingTotalAmount),
        ]);
    }
}
