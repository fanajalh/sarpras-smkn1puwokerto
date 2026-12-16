<?php

namespace App\Http\Controllers;

use App\Models\BudgetProposal;
use App\Models\DamageTicket;
use App\Models\MaintenanceTask;
use App\Models\Room;
use App\Models\User;
use App\Support\SimasFormat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class NotificationController extends Controller
{
    private const NAV_VERSION_KEY = 'simas.nav.version';

    public static function bumpCacheVersion(): void
    {
        $next = ((int) Cache::get(self::NAV_VERSION_KEY, 1)) + 1;
        Cache::put(self::NAV_VERSION_KEY, $next, 86400);
    }

    /**
     * Cached plain-array navbar badge counts (serializable_classes=false safe).
     *
     * @return array{unread: int, incoming_reports: int}
     */
    public static function navbarCountsFor(?User $user, ?Carbon $readAt = null): array
    {
        if (! $user) {
            return ['unread' => 0, 'incoming_reports' => 0];
        }

        $version = (int) Cache::get(self::NAV_VERSION_KEY, 1);
        $readKey = $readAt ? (string) $readAt->timestamp : '0';
        $cacheKey = "simas.nav.v{$version}.u{$user->id}.r{$readKey}";

        $cached = Cache::remember($cacheKey, 60, function () use ($user, $readAt): array {
            $incomingReports = $user->hasAnyRole(['waka_sarpras', 'operator_sarpras'])
                ? DamageTicket::query()->where('status', 'dilaporkan')->count()
                : 0;

            return [
                'unread' => self::unreadCountFor($user, $readAt),
                'incoming_reports' => $incomingReports,
            ];
        });

        return [
            'unread' => (int) ($cached['unread'] ?? 0),
            'incoming_reports' => (int) ($cached['incoming_reports'] ?? 0),
        ];
    }
    public function index(Request $request): View
    {
        $user = $request->user();
        $filter = $request->query('filter', 'all');
        $readAtRaw = $request->session()->get('notifications_read_at');
        $readAt = $readAtRaw ? Carbon::parse($readAtRaw) : null;

        $items = self::buildNotificationsFor($user, $readAt);

        $unreadCount = $items->where('is_unread', true)->count();

        if ($filter === 'unread') {
            $items = $items->where('is_unread', true)->values();
        }

        return view('pages.sistem.notifikasi', [
            'notifications' => $items,
            'unreadCount' => $unreadCount,
            'filter' => $filter,
        ]);
    }

    public function markAllRead(Request $request): RedirectResponse
    {
        $request->session()->put('notifications_read_at', now()->toIso8601String());

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }

    /**
     * Fast SQL COUNT-only unread calculation used in app-shell navbar on every page load.
     */
    public static function unreadCountFor(?User $user, ?Carbon $readAt = null): int
    {
        if (! $user) {
            return 0;
        }

        $count = 0;

        if ($user->hasAnyRole(['waka_sarpras', 'operator_sarpras'])) {
            $ticketQuery = DamageTicket::query()->whereIn('status', ['dilaporkan', 'diverifikasi']);
            if ($readAt) {
                $ticketQuery->whereRaw('COALESCE(reported_at, created_at) > ?', [$readAt]);
            }
            $count += $ticketQuery->count();

            $roomQuery = Room::query()->where('is_active', true)->where('last_feasibility_status', 'rusak_berat');
            if ($readAt) {
                $roomQuery->whereRaw('COALESCE(updated_at, created_at) > ?', [$readAt]);
            }
            $count += $roomQuery->count();
        }

        if ($user->hasRole('teknisi') && ! $user->hasAnyRole(['waka_sarpras', 'operator_sarpras'])) {
            $taskQuery = MaintenanceTask::query()
                ->where('technician_id', $user->id)
                ->whereIn('status', ['ditugaskan', 'dikerjakan']);
            if ($readAt) {
                $taskQuery->whereRaw('COALESCE(assigned_at, created_at) > ?', [$readAt]);
            }
            $count += $taskQuery->count();
        }

        if ($user->hasRole('kepala_sekolah')) {
            $propQuery = BudgetProposal::query()->whereIn('status', ['diajukan', 'direview']);
            if ($readAt) {
                $propQuery->whereRaw('COALESCE(updated_at, created_at) > ?', [$readAt]);
            }
            $count += $propQuery->count();
        }

        return $count;
    }

    /**
     * @return Collection<int, array<string, mixed>>
     */
    public static function buildNotificationsFor(?User $user, ?Carbon $readAt = null): Collection
    {
        if (! $user) {
            return collect();
        }

        $items = collect();

        if ($user->hasAnyRole(['waka_sarpras', 'operator_sarpras'])) {
            $openTickets = DamageTicket::query()
                ->with(['room', 'reporter'])
                ->whereIn('status', ['dilaporkan', 'diverifikasi'])
                ->latest('reported_at')
                ->limit(10)
                ->get();

            foreach ($openTickets as $t) {
                $ts = $t->reported_at ?? $t->created_at;
                $items->push([
                    'id' => 'ticket-'.$t->id,
                    'category' => $t->urgency === 'darurat' ? 'Darurat' : 'Tiket Masuk',
                    'tone' => $t->urgency === 'darurat' ? 'rose' : 'amber',
                    'title' => "{$t->ticket_number} - {$t->title}",
                    'body' => 'Lokasi: '.($t->room?->name ?? '-').' • Pelapor: '.$t->reporterDisplayName().' • Status: '.$t->statusLabel(),
                    'url' => route('perbaikan.show', $t),
                    'action_label' => 'Lihat Tiket',
                    'time' => $ts,
                    'is_unread' => ! $readAt || ($ts && $ts->gt($readAt)),
                ]);
            }

            $badRooms = Room::query()
                ->where('is_active', true)
                ->where('last_feasibility_status', 'rusak_berat')
                ->with('building')
                ->limit(5)
                ->get();

            foreach ($badRooms as $room) {
                $ts = $room->updated_at ?? $room->created_at;
                $items->push([
                    'id' => 'room-'.$room->id,
                    'category' => 'Kondisi Ruang',
                    'tone' => 'rose',
                    'title' => "Ruang {$room->name} berstatus Rusak Berat",
                    'body' => ($room->building?->name ?? '-').' • Skor kelayakan '.((int) round((float) $room->last_feasibility_score)).'%. Perlu tindak lanjut rehabilitasi.',
                    'url' => route('monitoring.index', ['room_id' => $room->id]),
                    'action_label' => 'Cek Monitoring',
                    'time' => $ts,
                    'is_unread' => ! $readAt || ($ts && $ts->gt($readAt)),
                ]);
            }
        }

        if ($user->hasRole('teknisi') && ! $user->hasAnyRole(['waka_sarpras', 'operator_sarpras'])) {
            $tasks = MaintenanceTask::query()
                ->with(['damageTicket.room.building'])
                ->where('technician_id', $user->id)
                ->whereIn('status', ['ditugaskan', 'dikerjakan'])
                ->latest('assigned_at')
                ->limit(15)
                ->get();

            foreach ($tasks as $task) {
                $ticket = $task->damageTicket;
                if (! $ticket) {
                    continue;
                }
                $ts = $task->assigned_at ?? $task->created_at;
                $items->push([
                    'id' => 'task-'.$task->id,
                    'category' => $ticket->urgency === 'darurat' ? 'Tugas Darurat' : 'Tugas Perbaikan',
                    'tone' => in_array($ticket->urgency, ['darurat', 'tinggi'], true) ? 'rose' : 'amber',
                    'title' => "{$ticket->ticket_number} - {$ticket->title}",
                    'body' => 'Lokasi: '.($ticket->room?->name ?? '-').' ('.($ticket->room?->building?->name ?? '-').') • Target: '.($task->due_date?->translatedFormat('d M Y') ?? '-'),
                    'url' => route('denah.index', ['room_id' => $ticket->room_id]),
                    'action_label' => 'Lihat Lokasi di Denah',
                    'time' => $ts,
                    'is_unread' => ! $readAt || ($ts && $ts->gt($readAt)),
                ]);
            }
        }

        if ($user->hasRole('kepala_sekolah')) {
            $proposals = BudgetProposal::query()
                ->with('department')
                ->whereIn('status', ['diajukan', 'direview'])
                ->latest()
                ->limit(10)
                ->get();

            foreach ($proposals as $p) {
                $ts = $p->updated_at ?? $p->created_at;
                $items->push([
                    'id' => 'proposal-'.$p->id,
                    'category' => 'Persetujuan Anggaran',
                    'tone' => $p->priority === 'P1' ? 'rose' : 'amber',
                    'title' => "{$p->proposal_number} - {$p->title}",
                    'body' => ($p->department?->name ?? '-').' • Estimasi '.SimasFormat::rupiah($p->estimated_total_cost).' • Menunggu keputusan.',
                    'url' => $user->hasRole('kepala_sekolah') ? route('pimpinan.dashboard') : route('anggaran.index'),
                    'action_label' => 'Tinjau Usulan',
                    'time' => $ts,
                    'is_unread' => ! $readAt || ($ts && $ts->gt($readAt)),
                ]);
            }
        }

        return $items
            ->sortByDesc(fn ($item) => $item['time']?->timestamp ?? 0)
            ->values();
    }
}
