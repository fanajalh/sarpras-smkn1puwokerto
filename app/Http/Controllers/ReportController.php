<?php

namespace App\Http\Controllers;

use App\Exports\SarprasReportExport;
use App\Models\Asset;
use App\Models\BudgetProposal;
use App\Models\DamageTicket;
use App\Models\MonitoringPeriod;
use App\Models\Room;
use App\Models\Setting;
use App\Support\SimasFormat;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        $periods = MonitoringPeriod::query()->latest('start_date')->get();

        $ticketYearExpr = DB::connection()->getDriverName() === 'sqlite'
            ? "DISTINCT CAST(strftime('%Y', reported_at) AS INTEGER) as yr"
            : 'DISTINCT YEAR(reported_at) as yr';

        $availableYears = collect([(int) date('Y')])
            ->merge(Asset::query()->selectRaw('DISTINCT procurement_year')->pluck('procurement_year'))
            ->merge(DamageTicket::query()->whereNotNull('reported_at')->selectRaw($ticketYearExpr)->pluck('yr'))
            ->merge(BudgetProposal::query()->selectRaw('DISTINCT fiscal_year')->pluck('fiscal_year'))
            ->merge($periods->flatMap(fn (MonitoringPeriod $p): array => [
                $p->start_date?->year,
                $p->end_date?->year,
            ]))
            ->filter(fn ($year): bool => is_numeric($year) && (int) $year >= 1990 && (int) $year <= 2100)
            ->map(fn ($year): int => (int) $year)
            ->unique()
            ->sortDesc()
            ->values();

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
            'lainnya' => ['label' => 'Sumber Dana Lainnya', 'color' => 'bg-sky-500'],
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

        return view('pages.keuangan.laporan', compact('periods', 'availableYears', 'fundingBreakdown', 'topDamagedRooms'));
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

        activity('Laporan')
            ->causedBy($request->user())
            ->event('export_pdf')
            ->log(($request->user()?->name ?? 'Pengguna').' mengunduh PDF '.$reportData['title']);

        return $pdf->download($reportData['filename'].'.pdf');
    }

    public function exportExcel(Request $request): BinaryFileResponse
    {
        $reportData = $this->buildReportData($request);

        activity('Laporan')
            ->causedBy($request->user())
            ->event('export_excel')
            ->log(($request->user()?->name ?? 'Pengguna').' mengunduh Excel '.$reportData['title']);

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
        $yearFilter = $this->resolveYearRange($request);
        $yearFrom = $yearFilter['from'];
        $yearTo = $yearFilter['to'];

        if ($type === 'dir') {
            $roomsQuery = Room::query()
                ->with(['building:id,name', 'picUser:id,name'])
                ->withCount(['assets' => function ($query) use ($yearFrom, $yearTo): void {
                    if ($yearFrom !== null && $yearTo !== null) {
                        $query->whereBetween('procurement_year', [$yearFrom, $yearTo]);
                    }
                }])
                ->orderBy('code');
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
                $r->last_feasibility_status !== null
                    ? $r->feasibilityLabel().' ('.number_format((float) ($r->last_feasibility_score ?? 0), 0).'%)'
                    : 'Belum Dicek',
            ]);

            return [
                'title' => 'Daftar Inventaris Ruangan (DIR)',
                'subtitle' => 'Filter Periode: '.$yearFilter['label'].' • Dicetak '.now()->translatedFormat('d F Y H:i'),
                'filename' => 'laporan-dir-simas'.$yearFilter['suffix'].'-'.date('Ymd'),
                'headings' => ['Kode Ruang', 'Nama Ruangan', 'Gedung & Lantai', 'Jenis', 'Penanggung Jawab', 'Total Aset', 'Kelayakan'],
                'rows' => $rows,
            ];
        }

        if ($type === 'biaya') {
            $ticketsQuery = DamageTicket::query()->with(['room:id,name', 'reporter:id,name', 'maintenanceTask:damage_ticket_id,assignee_type,technician_id,vendor_name,total_cost'])->latest('reported_at');
            if ($yearFrom !== null && $yearTo !== null) {
                $ticketsQuery->whereBetween('reported_at', [
                    Carbon::create($yearFrom, 1, 1)->startOfDay(),
                    Carbon::create($yearTo, 12, 31)->endOfDay(),
                ]);
            }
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
                'subtitle' => 'Filter Periode: '.$yearFilter['label'].' • Dicetak '.now()->translatedFormat('d F Y H:i'),
                'filename' => 'laporan-biaya-pemeliharaan'.$yearFilter['suffix'].'-'.date('Ymd'),
                'headings' => ['Kode Tiket', 'Judul Kerusakan', 'Ruangan', 'Pelapor', 'Urgensi', 'Status', 'Teknisi/Vendor', 'Total Biaya'],
                'rows' => $rows,
            ];
        }

        $assetsQuery = Asset::query()->with(['category:id,name', 'room:id,name'])->orderBy('inventory_code');
        if ($funding !== '') {
            $assetsQuery->where('funding_source', $funding);
        }
        if ($yearFrom !== null && $yearTo !== null) {
            $assetsQuery->whereBetween('procurement_year', [$yearFrom, $yearTo]);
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
            'subtitle' => 'Periode: '.$yearFilter['label'].' • Sumber Dana: '.($funding !== '' ? strtoupper($funding) : 'Semua'),
            'filename' => ($type === 'kondisi' ? 'laporan-kondisi-simas' : 'laporan-kib-simas').$yearFilter['suffix'].'-'.date('Ymd'),
            'headings' => ['Kode Aset', 'Nama Barang', 'Kategori', 'Ruangan', 'Sumber Dana', 'Tahun', 'Nilai Perolehan', 'Kondisi'],
            'rows' => $rows,
        ];
    }

    /**
     * @return array{from: ?int, to: ?int, label: string, suffix: string}
     */
    private function resolveYearRange(Request $request): array
    {
        $singleYear = $this->sanitizeYear($request->query('year'));
        if ($singleYear !== null) {
            return [
                'from' => $singleYear,
                'to' => $singleYear,
                'label' => 'Tahun '.$singleYear,
                'suffix' => '-'.$singleYear,
            ];
        }

        $yearFrom = $this->sanitizeYear($request->query('year_from'));
        $yearTo = $this->sanitizeYear($request->query('year_to'));

        if ($yearFrom === null && $yearTo === null) {
            return [
                'from' => null,
                'to' => null,
                'label' => 'Semua Tahun',
                'suffix' => '',
            ];
        }

        $from = $yearFrom ?? $yearTo;
        $to = $yearTo ?? $yearFrom;

        if ($from > $to) {
            [$from, $to] = [$to, $from];
        }

        $label = $from === $to ? 'Tahun '.$from : "Tahun {$from} - {$to}";
        $suffix = $from === $to ? '-'.$from : "-{$from}-{$to}";

        return [
            'from' => $from,
            'to' => $to,
            'label' => $label,
            'suffix' => $suffix,
        ];
    }

    private function sanitizeYear(mixed $raw): ?int
    {
        if (! is_scalar($raw)) {
            return null;
        }

        $value = trim((string) $raw);
        if (! preg_match('/^\d{4}$/', $value)) {
            return null;
        }

        $year = (int) $value;

        return ($year >= 1990 && $year <= 2100) ? $year : null;
    }
}
