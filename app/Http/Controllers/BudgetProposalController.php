<?php

namespace App\Http\Controllers;

use App\Models\BudgetProposal;
use App\Models\Department;
use App\Support\SimasFormat;
use App\Support\SimasLookup;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BudgetProposalController extends Controller
{
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));
        $priority = trim((string) $request->query('priority', ''));
        $search = trim((string) $request->query('search', ''));

        $proposalsQuery = BudgetProposal::query()
            ->with(['department', 'proposer', 'room', 'asset'])
            ->latest('id');

        if ($status !== '') {
            $proposalsQuery->where('status', $status);
        }

        if ($priority !== '') {
            $proposalsQuery->where('priority', $priority);
        }

        if ($search !== '') {
            $proposalsQuery->where(function ($query) use ($search): void {
                $query->where('proposal_number', 'like', "%{$search}%")
                    ->orWhere('title', 'like', "%{$search}%")
                    ->orWhereHas('department', fn ($d) => $d->where('name', 'like', "%{$search}%"));
            });
        }

        $proposals = $proposalsQuery->paginate(12)->withQueryString();

        $fiscalYear = (int) date('Y');
        $yearStats = BudgetProposal::query()
            ->where('fiscal_year', $fiscalYear)
            ->selectRaw("
                COUNT(*) as total_count,
                COALESCE(SUM(estimated_total_cost), 0) as total_proposed,
                COALESCE(SUM(CASE WHEN status IN ('disetujui', 'direalisasikan') THEN approved_amount ELSE 0 END), 0) as total_approved,
                SUM(CASE WHEN status IN ('diajukan', 'direview') THEN 1 ELSE 0 END) as pending_review,
                SUM(CASE WHEN priority = 'P1' THEN 1 ELSE 0 END) as p1_count
            ")
            ->first();

        $totalProposed = (float) ($yearStats?->total_proposed ?? 0);
        $totalProposedCount = (int) ($yearStats?->total_count ?? 0);
        $totalApproved = (float) ($yearStats?->total_approved ?? 0);
        $approvedPercent = $totalProposed > 0 ? round(($totalApproved / $totalProposed) * 100) : 0;
        $pendingReviewCount = (int) ($yearStats?->pending_review ?? 0);
        $p1Count = (int) ($yearStats?->p1_count ?? 0);

        $departments = SimasLookup::activeDepartments();
        $rooms = SimasLookup::activeRooms();
        $damagedAssets = SimasLookup::damagedAssetOptions();

        return view('pages.keuangan.anggaran', [
            'proposals' => $proposals,
            'status' => $status,
            'priority' => $priority,
            'search' => $search,
            'fiscalYear' => $fiscalYear,
            'totalProposedCompact' => SimasFormat::rupiahCompact($totalProposed),
            'totalProposedCount' => $totalProposedCount,
            'totalApprovedCompact' => SimasFormat::rupiahCompact($totalApproved),
            'approvedPercent' => $approvedPercent,
            'pendingReviewCount' => $pendingReviewCount,
            'p1Count' => $p1Count,
            'departments' => $departments,
            'rooms' => $rooms,
            'damagedAssets' => $damagedAssets,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']) ?? false, 403, 'Hanya Waka Sarpras atau Operator Sarpras yang dapat mengajukan usulan anggaran.');

        $validated = $this->validateProposal($request);

        $user = $request->user();
        $deptId = $validated['department_id']
            ?? $user->department_id
            ?? Department::query()->where('is_active', true)->value('id');

        if (! $deptId) {
            return back()
                ->withInput()
                ->withErrors(['department_id' => 'Belum ada Unit Kerja / Jurusan terdaftar. Tambahkan terlebih dahulu di menu Master Lokasi atau Pengaturan.']);
        }

        $volume = (float) $validated['volume'];
        $totalCost = (float) $validated['estimated_total_cost'];
        $unitCost = $volume > 0 ? round($totalCost / $volume, 2) : $totalCost;

        $proposal = BudgetProposal::query()->create([
            'fiscal_year' => (int) date('Y'),
            'proposal_type' => $validated['proposal_type'],
            'department_id' => $deptId,
            'proposer_id' => $user->id,
            'room_id' => $validated['room_id'] ?? null,
            'asset_id' => $validated['asset_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'volume' => $volume,
            'unit' => 'unit',
            'estimated_unit_cost' => $unitCost,
            'estimated_total_cost' => $totalCost,
            'planned_funding_source' => $validated['planned_funding_source'],
            'priority' => $validated['priority'],
            'status' => 'diajukan',
        ]);

        NotificationController::bumpCacheVersion();

        return redirect()->route('anggaran.index')->with('success', 'Usulan '.$proposal->proposal_number.' berhasil diajukan.');
    }

    public function update(Request $request, BudgetProposal $proposal): RedirectResponse
    {
        abort_unless($request->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']) ?? false, 403, 'Hanya Waka Sarpras atau Operator Sarpras yang dapat mengubah usulan anggaran.');

        if (in_array($proposal->status, ['disetujui', 'direalisasikan'], true)) {
            return back()->with('error', 'Usulan yang sudah disetujui atau direalisasikan tidak dapat diubah.');
        }

        $validated = $this->validateProposal($request);
        $volume = (float) $validated['volume'];
        $totalCost = (float) $validated['estimated_total_cost'];
        $unitCost = $volume > 0 ? round($totalCost / $volume, 2) : $totalCost;

        $proposal->update([
            'proposal_type' => $validated['proposal_type'],
            'department_id' => $validated['department_id'] ?? $proposal->department_id,
            'room_id' => $validated['room_id'] ?? null,
            'asset_id' => $validated['asset_id'] ?? null,
            'title' => $validated['title'],
            'description' => $validated['description'] ?? null,
            'volume' => $volume,
            'estimated_unit_cost' => $unitCost,
            'estimated_total_cost' => $totalCost,
            'planned_funding_source' => $validated['planned_funding_source'],
            'priority' => $validated['priority'],
        ]);

        NotificationController::bumpCacheVersion();

        return back()->with('success', 'Usulan '.$proposal->proposal_number.' berhasil diperbarui.');
    }

    public function destroy(Request $request, BudgetProposal $proposal): RedirectResponse
    {
        abort_unless($request->user()?->hasAnyRole(['waka_sarpras', 'operator_sarpras']) ?? false, 403, 'Hanya Waka Sarpras atau Operator Sarpras yang dapat menghapus usulan anggaran.');

        if (in_array($proposal->status, ['disetujui', 'direalisasikan'], true)) {
            return back()->with('error', 'Usulan yang sudah disetujui atau direalisasikan tidak dapat dihapus.');
        }

        $number = $proposal->proposal_number;
        $proposal->delete();

        NotificationController::bumpCacheVersion();

        return back()->with('success', 'Usulan '.$number.' berhasil dihapus.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateProposal(Request $request): array
    {
        return $request->validate([
            'proposal_type' => ['required', 'in:pengadaan_baru,rehabilitasi_ruang,penggantian_aset'],
            'priority' => ['required', 'in:P1,P2,P3'],
            'title' => ['required', 'string', 'max:255'],
            'volume' => ['required', 'numeric', 'min:1'],
            'estimated_total_cost' => ['required', 'numeric', 'min:0'],
            'planned_funding_source' => ['required', 'in:bos,apbd,komite,hibah,lainnya'],
            'department_id' => ['nullable', Rule::exists('departments', 'id')->where('is_active', true)],
            'room_id' => ['nullable', Rule::exists('rooms', 'id')->where('is_active', true)],
            'asset_id' => ['nullable', 'exists:assets,id'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);
    }

    public function decide(Request $request, BudgetProposal $proposal): RedirectResponse
    {
        abort_unless($request->user()?->hasRole('kepala_sekolah') ?? false, 403, 'Hanya Kepala Sekolah yang berwenang melakukan review dan keputusan anggaran.');

        if ($proposal->status === 'direalisasikan') {
            return back()->with('error', 'Usulan yang sudah direalisasikan tidak dapat diubah keputusannya.');
        }

        $validated = $request->validate([
            'status' => ['required', 'in:direview,disetujui,ditolak,direalisasikan'],
            'approved_amount' => ['nullable', 'numeric', 'min:0'],
            'revision_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = $request->user();
        $newStatus = $validated['status'];

        $updates = [
            'status' => $newStatus,
            'revision_notes' => $validated['revision_notes'] ?? $proposal->revision_notes,
        ];

        if ($newStatus === 'direview') {
            $updates['reviewed_by'] = $user->id;
            $updates['reviewed_at'] = now();
        }

        if ($newStatus === 'disetujui') {
            $updates['approved_by'] = $user->id;
            $updates['approved_at'] = now();
            $updates['approved_amount'] = $validated['approved_amount'] ?? $proposal->estimated_total_cost;
        }

        if ($newStatus === 'direalisasikan') {
            $updates['realized_at'] = now();
            $updates['approved_amount'] = $validated['approved_amount'] ?? $proposal->approved_amount ?? $proposal->estimated_total_cost;
        }

        if ($newStatus === 'ditolak') {
            $updates['approved_by'] = $user->id;
            $updates['approved_at'] = now();
            $updates['approved_amount'] = 0;
        }

        $proposal->update($updates);

        activity('Anggaran')
            ->causedBy($user)
            ->performedOn($proposal)
            ->event('decided')
            ->log($user->name.' menetapkan keputusan "'.$proposal->statusLabel().'" pada usulan '.$proposal->proposal_number);

        NotificationController::bumpCacheVersion();

        return back()->with('success', 'Keputusan untuk usulan '.$proposal->proposal_number.' berhasil disimpan.');
    }

    public function realize(Request $request, BudgetProposal $proposal): RedirectResponse
    {
        abort_unless($request->user()?->hasRole('waka_sarpras') ?? false, 403, 'Hanya Waka Sarpras yang berwenang menandai realisasi anggaran.');

        if ($proposal->status !== 'disetujui') {
            return back()->with('error', 'Hanya usulan yang sudah disetujui Kepala Sekolah yang dapat direalisasikan.');
        }

        $proposal->update([
            'status' => 'direalisasikan',
            'realized_at' => now(),
            'approved_amount' => $proposal->approved_amount ?? $proposal->estimated_total_cost,
        ]);

        activity('Anggaran')
            ->causedBy($request->user())
            ->performedOn($proposal)
            ->event('realized')
            ->log(($request->user()?->name ?? 'Waka Sarpras').' menandai realisasi usulan '.$proposal->proposal_number);

        NotificationController::bumpCacheVersion();

        return back()->with('success', 'Usulan '.$proposal->proposal_number.' berhasil ditandai direalisasikan.');
    }
}
