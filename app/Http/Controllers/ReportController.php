<?php

namespace App\Http\Controllers;

use App\Exports\SarprasReportExport;
use App\Models\Asset;
use App\Models\DamageTicket;
use App\Models\MonitoringPeriod;
use App\Models\Room;
use App\Models\Setting;
use App\Support\SimasFormat;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        $periods = MonitoringPeriod::query()->latest('start_date')->get();

        $fundingTotals = Asset::query()
            ->where('status', '!=', 'afkir')
            ->selectRaw('funding_source, SUM(acquisition_cost) as total_val')
            ->groupBy('funding_source')
            ->pluck('total_val', 'funding_source');

        $totalValue = (float) $fundingTotals->sum();
        $sourcesMeta = [
            'bos' => ['label' => 'Dana BOS', 'color' => 'bg-[#F05A28]'],
            'apbd' => ['label' => 'APBD / Dinas', 'color' => 'bg-[#1A1A1A]'],
            'komite' => ['label' => 'Komite Sekolah', 'color' => 'bg-emerald-500'],
            'hibah' => ['label' => 'Hibah / Mitra Industri', 'color' => 'bg-amber-500'],
        ];

        $fundingBreakdown = [];
        foreach ($sourcesMeta as $key => $meta) {
            $sum = (float) ($fundingTotals[$key] ?? 0);
            $pct = $totalValue > 0 ? (int) round(($sum / $totalValue) * 100) : 0;

            $fundingBreakdown[] = [
                'label' => $meta['label'],
                'val' => SimasFormat::rupiah($sum),
                'pct' => $pct,
                'color' => $meta['color'],
            ];
        }

        $topDamagedRooms = Room::query()
            ->join('damage_tickets', 'damage_tickets.room_id', '=', 'rooms.id')
            ->leftJoin('maintenance_tasks', 'maintenance_tasks.damage_ticket_id', '=', 'damage_tickets.id')
            ->whereNull('damage_tickets.deleted_at')
            ->groupBy('rooms.id', 'rooms.name')
            ->selectRaw('rooms.name as room_name, COUNT(damage_tickets.id) as tickets_count, COALESCE(SUM(maintenance_tasks.total_cost), 0) as total_cost')
            ->orderByDesc('tickets_count')
            ->limit(4)
            ->get()
            ->map(fn ($row): array => [
                'room' => $row->room_name,
                'tickets' => $row->tickets_count.' Tiket',
                'cost' => SimasFormat::rupiah($row->total_cost),
            ]);

        return view('pages.keuangan.laporan', compact('periods', 'fundingBreakdown', 'topDamagedRooms'));
    }

    public function exportPdf(Request $request): Response
    {
        $reportData = $this->buildReportData($request, pdfLimit: 800);

        $pdf = Pdf::loadView('exports.report-pdf', [
            'title' => $reportData['title'],
            'subtitle' => $reportData['subtitle'],
            'headings' => $reportData['headings'],
            'rows' => $reportData['rows'],
            'schoolName' => Setting::getValue('school_name', 'SMK Negeri 1 Purwokerto'),
            'schoolNpsn' => Setting::getValue('school_npsn', '20301928'),
            'schoolAddress' => Setting::getValue('school_address', 'Jl. Dr. Soeparno No. 29 Purwokerto'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download($reportData['filename'].'.pdf');
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $reportData = $this->buildReportData($request);

        return Excel::download(
            new SarprasReportExport($reportData['rows'], $reportData['headings'], $reportData['title']),
            $reportData['filename'].'.xlsx',
        );
    }

    /**
     * @return array{title: string, subtitle: string, filename: string, headings: list<string>, rows: Collection<int, array<int, string|int|float>>}
     */
    private function buildReportData(Request $request, ?int $pdfLimit = null): array
    {
        $type = (string) $request->query('type', 'kib');
        $funding = (string) $request->query('funding_source', '');

        if ($type === 'dir') {
            $roomsQuery = Room::query()->with(['building:id,name', 'picUser:id,name'])->withCount('assets')->orderBy('code');
            if ($pdfLimit !== null) {
                $roomsQuery->limit($pdfLimit);
            }
            $rooms = $roomsQuery->get();
            $rows = $rooms->map(fn (Room $r): array => [
                $r->code,
                $r->name,
                ($r->building?->name ?? '-').' Lt. '.$r->floor,
                $r->typeLabel(),
                $r->picUser?->name ?? '-',
                $r->assets_count,
                $r->feasibilityLabel().' ('.number_format((float) ($r->last_feasibility_score ?? 0), 0).'%)',
            ]);

            return [
                'title' => 'Daftar Inventaris Ruangan (DIR)',
                'subtitle' => 'Dicetak pada '.now()->translatedFormat('d F Y H:i'),
                'filename' => 'laporan-dir-simas-'.date('Ymd'),
                'headings' => ['Kode Ruang', 'Nama Ruangan', 'Gedung & Lantai', 'Jenis', 'Penanggung Jawab', 'Total Aset', 'Kelayakan'],
                'rows' => $rows,
            ];
        }

        if ($type === 'biaya') {
            $ticketsQuery = DamageTicket::query()->with(['room:id,name', 'reporter:id,name', 'maintenanceTask:damage_ticket_id,assignee_type,technician_id,vendor_name,total_cost'])->latest('reported_at');
            if ($pdfLimit !== null) {
                $ticketsQuery->limit($pdfLimit);
            }
            $tickets = $ticketsQuery->get();
            $rows = $tickets->map(fn (DamageTicket $t): array => [
                $t->ticket_number,
                $t->title,
                $t->room?->name ?? '-',
                $t->reporterDisplayName(),
                $t->urgencyLabel(),
                $t->statusLabel(),
                $t->maintenanceTask?->assigneeDisplayName() ?? '-',
                SimasFormat::rupiah($t->maintenanceTask?->total_cost ?? 0),
            ]);

            return [
                'title' => 'Rekap Biaya Pemeliharaan & Perbaikan',
                'subtitle' => 'Dicetak pada '.now()->translatedFormat('d F Y H:i'),
                'filename' => 'laporan-biaya-pemeliharaan-'.date('Ymd'),
                'headings' => ['Kode Tiket', 'Judul Kerusakan', 'Ruangan', 'Pelapor', 'Urgensi', 'Status', 'Teknisi/Vendor', 'Total Biaya'],
                'rows' => $rows,
            ];
        }

        $assetsQuery = Asset::query()->with(['category:id,name', 'room:id,name'])->orderBy('inventory_code');
        if ($funding !== '') {
            $assetsQuery->where('funding_source', $funding);
        }
        if ($pdfLimit !== null) {
            $assetsQuery->limit($pdfLimit);
        }

        $assets = $assetsQuery->get();
        $rows = $assets->map(fn (Asset $a): array => [
            $a->inventory_code,
            $a->name,
            $a->category?->name ?? '-',
            $a->room?->name ?? '-',
            $a->fundingSourceLabel(),
            $a->procurement_year,
            SimasFormat::rupiah($a->acquisition_cost),
            $a->conditionLabel(),
        ]);

        return [
            'title' => $type === 'kondisi' ? 'Rekap Kondisi Aset Sekolah' : 'Kartu Inventaris Barang (KIB)',
            'subtitle' => 'Filter Sumber Dana: '.($funding !== '' ? strtoupper($funding) : 'Semua'),
            'filename' => 'laporan-kib-simas-'.date('Ymd'),
            'headings' => ['Kode Aset', 'Nama Barang', 'Kategori', 'Ruangan', 'Sumber Dana', 'Tahun', 'Nilai Perolehan', 'Kondisi'],
            'rows' => $rows,
        ];
    }
}
