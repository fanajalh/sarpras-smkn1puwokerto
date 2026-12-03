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
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $selectedYear = (int) $request->query('year', date('Y'));
        $search = trim((string) $request->query('search', ''));
        $statusFilter = trim((string) $request->query('ticket_status', ''));

        $years = Asset::query()
            ->selectRaw('DISTINCT procurement_year')
            ->orderByDesc('procurement_year')
            ->pluck('procurement_year')
            ->all();

        if (empty($years)) {
            $years = [(int) date('Y')];
        }

        $totalAssetValue = (float) Asset::query()
            ->where('status', '!=', 'afkir')
            ->where('procurement_year', '<=', $selectedYear)
            ->sum('acquisition_cost');

        $waitingReviewCount = DamageTicket::query()->where('status', 'dilaporkan')->count();
        $verifiedQueueCount = DamageTicket::query()->where('status', 'diverifikasi')->count();
        $inRepairCount = DamageTicket::query()->where('status', 'dalam_perbaikan')->count();

        $pendingReports = DamageTicket::query()
            ->with(['reporter', 'room', 'asset'])
            ->whereIn('status', ['dilaporkan', 'diverifikasi'])
            ->orderByRaw("CASE urgency WHEN 'darurat' THEN 0 WHEN 'tinggi' THEN 1 WHEN 'sedang' THEN 2 ELSE 3 END")
            ->latest('reported_at')
            ->limit(2)
            ->get();

        $baikCount = Asset::query()->where('current_condition', 'baik')->count();
        $rusakRinganCount = Asset::query()->where('current_condition', 'rusak_ringan')->count();
        $rusakBeratCount = Asset::query()->where('current_condition', 'rusak_berat')->count();
        $ticketsDoneMonthCount = DamageTicket::query()
            ->where('status', 'selesai')
            ->whereMonth('completed_at', now()->month)
            ->whereYear('completed_at', now()->year)
            ->count();

        $monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $chartSeries = [];
        for ($i = 7; $i >= 0; $i--) {
            $monthDate = Carbon::now()->subMonths($i);
            $masuk = DamageTicket::query()
                ->whereYear('reported_at', $monthDate->year)
                ->whereMonth('reported_at', $monthDate->month)
                ->count();
            $selesai = DamageTicket::query()
                ->where('status', 'selesai')
                ->whereYear('completed_at', $monthDate->year)
                ->whereMonth('completed_at', $monthDate->month)
                ->count();

            $chartSeries[] = [
                'label' => $monthNames[$monthDate->month - 1],
                'masuk' => $masuk,
                'selesai' => $selesai,
                'masuk_height' => min(50, max($masuk > 0 ? 14 : 4, $masuk * 10)),
                'selesai_height' => min(50, max($selesai > 0 ? 14 : 4, $selesai * 10)),
            ];
        }

        $budgetTotal = (float) Setting::getValue('maintenance_budget_total', 55000000);
        $budgetUsed = (float) MaintenanceTask::query()
            ->whereYear('assigned_at', $selectedYear)
            ->sum('total_cost');
        $budgetPercent = $budgetTotal > 0 ? (int) round(($budgetUsed / $budgetTotal) * 100) : 0;

        $ticketsQuery = DamageTicket::query()
            ->with('maintenanceTask')
            ->latest('reported_at');

        if ($search !== '') {
            $ticketsQuery->where(function ($query) use ($search): void {
                $query->where('ticket_number', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%");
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

        $rooms = Room::query()
            ->where('is_active', true)
            ->with('building')
            ->withCount('assets')
            ->orderBy('name')
            ->get();
        $categories = Category::query()->where('is_active', true)->orderBy('name')->get();
        $allAssets = Asset::query()->with('room')->orderBy('inventory_code')->get();
        $users = User::query()->where('is_active', true)->orderBy('name')->get();
        $technicians = User::role('teknisi')->where('is_active', true)->orderBy('name')->get();

        return view('pages.dashboard.admin', [
            'selectedYear' => $selectedYear,
            'years' => $years,
            'totalAssetValueFormatted' => SimasFormat::rupiah($totalAssetValue),
            'waitingReviewCount' => $waitingReviewCount,
            'verifiedQueueCount' => $verifiedQueueCount,
            'inRepairCount' => $inRepairCount,
            'pendingReports' => $pendingReports,
            'technicians' => $technicians,
            'baikCount' => number_format($baikCount, 0, ',', '.'),
            'rusakRinganCount' => number_format($rusakRinganCount, 0, ',', '.'),
            'rusakBeratCount' => number_format($rusakBeratCount, 0, ',', '.'),
            'ticketsDoneMonthCount' => number_format($ticketsDoneMonthCount, 0, ',', '.'),
            'chartSeries' => $chartSeries,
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
            'after_photo' => ['nullable', 'image', 'max:4096'],
        ]);

        DB::transaction(function () use ($request, $task, $validated, $user): void {
            $photoPath = $task->after_photo_path;
            if ($request->hasFile('after_photo')) {
                $photoPath = $request->file('after_photo')->store('maintenance-photos', 'public');
            }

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

            if ($photoPath && $request->hasFile('after_photo')) {
                $file = $request->file('after_photo');
                $ticket->photos()->create([
                    'photo_type' => 'after_repair',
                    'file_path' => $photoPath,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getClientMimeType() ?? 'image/jpeg',
                    'file_size' => $file->getSize() ?? 0,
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

        return back()->with('success', 'Progres perbaikan tiket '.$task->damageTicket->ticket_number.' berhasil disimpan.');
    }

    public function pimpinan(): View
    {
        $totalAssetValue = (float) Asset::query()->where('status', '!=', 'afkir')->sum('acquisition_cost');
        $totalAssets = Asset::query()->count();
        $baikAssets = Asset::query()->where('current_condition', 'baik')->count();
        $baikPercent = $totalAssets > 0 ? round(($baikAssets / $totalAssets) * 100, 1) : 100;

        $totalRooms = Room::query()->where('is_active', true)->count();
        $rehabRoomsCount = Room::query()
            ->where('is_active', true)
            ->whereIn('last_feasibility_status', ['perlu_perhatian', 'rusak_berat'])
            ->count();
        $rehabPercent = $totalRooms > 0 ? round(($rehabRoomsCount / $totalRooms) * 100) : 0;

        $pendingProposals = BudgetProposal::query()
            ->with(['department', 'proposer'])
            ->whereIn('status', ['diajukan', 'direview'])
            ->orderByRaw("CASE priority WHEN 'P1' THEN 1 WHEN 'P2' THEN 2 ELSE 3 END")
            ->latest()
            ->get();

        $pendingTotalAmount = (float) $pendingProposals->sum('estimated_total_cost');

        return view('pages.dashboard.pimpinan', [
            'totalAssetValueCompact' => SimasFormat::rupiahCompact($totalAssetValue),
            'baikPercent' => $baikPercent,
            'baikAssets' => $baikAssets,
            'totalAssets' => $totalAssets,
            'rehabRoomsCount' => $rehabRoomsCount,
            'totalRooms' => $totalRooms,
            'rehabPercent' => $rehabPercent,
            'pendingProposals' => $pendingProposals,
            'pendingCount' => $pendingProposals->count(),
            'pendingAmountCompact' => SimasFormat::rupiahCompact($pendingTotalAmount),
        ]);
    }
}
