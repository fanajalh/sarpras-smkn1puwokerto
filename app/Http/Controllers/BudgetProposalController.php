<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\BudgetProposal;
use App\Models\Department;
use App\Models\Room;
use App\Support\SimasFormat;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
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
        $yearQuery = BudgetProposal::query()->where('fiscal_year', $fiscalYear);

        $totalProposed = (float) (clone $yearQuery)->sum('estimated_total_cost');
        $totalProposedCount = (clone $yearQuery)->count();
        $totalApproved = (float) (clone $yearQuery)->whereIn('status', ['disetujui', 'direalisasikan'])->sum('approved_amount');
        $approvedPercent = $totalProposed > 0 ? round(($totalApproved / $totalProposed) * 100) : 0;
        $pendingReviewCount = (clone $yearQuery)->whereIn('status', ['diajukan', 'direview'])->count();
        $p1Count = (clone $yearQuery)->where('priority', 'P1')->count();

        $departments = Department::query()->where('is_active', true)->orderBy('name')->get();
        $rooms = Room::query()->where('is_active', true)->orderBy('name')->get();
        $damagedAssets = Asset::query()->whereIn('current_condition', ['rusak_ringan', 'rusak_berat'])->orderBy('inventory_code')->get();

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
        $validated = $request->validate([
            'proposal_type' => ['required', 'in:pengadaan_baru,rehabilitasi_ruang,penggantian_aset'],
            'priority' => ['required', 'in:P1,P2,P3'],
            'title' => ['required', 'string', 'max:255'],
            'volume' => ['required', 'numeric', 'min:1'],
            'estimated_total_cost' => ['required', 'numeric', 'min:0'],
            'planned_funding_source' => ['required', 'in:bos,apbd,komite,hibah,lainnya'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'room_id' => ['nullable', 'exists:rooms,id'],
            'asset_id' => ['nullable', 'exists:assets,id'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $user = $request->user();
        $deptId = $validated['department_id']
            ?? $user->department_id
            ?? Department::query()->firstOrFail()->id;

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

        return redirect()->route('anggaran.index')->with('success', 'Usulan '.$proposal->proposal_number.' berhasil diajukan.');
    }

    public function decide(Request $request, BudgetProposal $proposal): RedirectResponse
    {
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

        return back()->with('success', 'Keputusan untuk usulan '.$proposal->proposal_number.' berhasil disimpan.');
    }
}
