<?php

namespace Database\Seeders;

use App\Models\Asset;
use App\Models\AssetCheck;
use App\Models\AssetMutation;
use App\Models\BudgetProposal;
use App\Models\Category;
use App\Models\DamageTicket;
use App\Models\DamageTicketLog;
use App\Models\Department;
use App\Models\MaintenanceCost;
use App\Models\MaintenanceTask;
use App\Models\MonitoringPeriod;
use App\Models\Room;
use App\Models\RoomCheck;
use App\Models\User;
use Illuminate\Database\Seeder;

class AssetAndOperationalSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $operator = User::query()->where('email', 'operator.tu@smk.sch.id')->firstOrFail();
        $teknisi = User::query()->where('email', 'teknisi@smk.sch.id')->firstOrFail();
        $kepsek = User::query()->where('email', 'kepsek@smk.sch.id')->firstOrFail();

        $rpl1 = Room::query()->where('code', 'RPL1')->firstOrFail();
        $tkj2 = Room::query()->where('code', 'GD-A-102')->firstOrFail();
        $bengkel = Room::query()->where('code', 'GD-B-001')->firstOrFail();
        $kelasRpl2 = Room::query()->where('code', 'GD-C-204')->firstOrFail();
        $gudang = Room::query()->where('code', 'GD-B-003')->firstOrFail();
        $ruangGuru = Room::query()->where('code', 'R-GURU')->firstOrFail();
        $perpus = Room::query()->where('code', 'PERPUS')->firstOrFail();

        $catElek = Category::query()->where('code', 'ELEK')->firstOrFail();
        $catKomp = Category::query()->where('code', 'KOMP')->firstOrFail();
        $catAlat = Category::query()->where('code', 'ALAT')->firstOrFail();
        $catJrg = Category::query()->where('code', 'JRG')->firstOrFail();
        $catPng = Category::query()->where('code', 'PNG')->firstOrFail();
        $catMeb = Category::query()->where('code', 'MEB')->firstOrFail();

        $deptRpl = Department::query()->where('code', 'RPL')->firstOrFail();
        $deptTkj = Department::query()->where('code', 'TKJ')->firstOrFail();
        $deptLas = Department::query()->where('code', 'LAS')->firstOrFail();
        $deptKur = Department::query()->where('code', 'KURIKULUM')->firstOrFail();
        $deptSarpras = Department::query()->where('code', 'SARPRAS')->firstOrFail();

        $assetsData = [
            ['inventory_code' => 'AST-RPL-0042', 'name' => 'Proyektor Epson EB-X500', 'category_id' => $catElek->id, 'room_id' => $rpl1->id, 'department_id' => $deptRpl->id, 'brand' => 'Epson', 'serial_number' => 'EPS-982341', 'funding_source' => 'bos', 'procurement_year' => 2025, 'acquisition_cost' => 7250000, 'current_condition' => 'baik', 'status' => 'aktif'],
            ['inventory_code' => 'AST-BKL-0118', 'name' => 'Mesin Las Inverter 900W', 'category_id' => $catAlat->id, 'room_id' => $bengkel->id, 'department_id' => $deptLas->id, 'brand' => 'Lakoni', 'serial_number' => 'LKN-202311', 'funding_source' => 'bos', 'procurement_year' => 2023, 'acquisition_cost' => 3800000, 'current_condition' => 'rusak_ringan', 'status' => 'dalam_perbaikan'],
            ['inventory_code' => 'AST-TKJ-0089', 'name' => 'Mikrotik CCR1009-7G', 'category_id' => $catJrg->id, 'room_id' => $tkj2->id, 'department_id' => $deptTkj->id, 'brand' => 'MikroTik', 'serial_number' => 'MTK-778902', 'funding_source' => 'komite', 'procurement_year' => 2024, 'acquisition_cost' => 6900000, 'current_condition' => 'baik', 'status' => 'aktif'],
            ['inventory_code' => 'AST-GDG-0210', 'name' => 'AC Split 2 PK Daikin', 'category_id' => $catPng->id, 'room_id' => $ruangGuru->id, 'department_id' => $deptKur->id, 'brand' => 'Daikin', 'serial_number' => 'DKN-202105', 'funding_source' => 'hibah', 'procurement_year' => 2021, 'acquisition_cost' => 8100000, 'current_condition' => 'rusak_berat', 'status' => 'dalam_perbaikan'],
            ['inventory_code' => 'AST-TKJ-0090', 'name' => 'Switch Hub 24-Port Gigabit', 'category_id' => $catJrg->id, 'room_id' => $tkj2->id, 'department_id' => $deptTkj->id, 'brand' => 'TP-Link', 'serial_number' => 'TPL-889012', 'funding_source' => 'bos', 'procurement_year' => 2024, 'acquisition_cost' => 4200000, 'current_condition' => 'baik', 'status' => 'aktif'],
            ['inventory_code' => 'AST-RPL-0044', 'name' => 'Server Rack Dell PowerEdge', 'category_id' => $catKomp->id, 'room_id' => $rpl1->id, 'department_id' => $deptRpl->id, 'brand' => 'Dell', 'serial_number' => 'SVR-110293', 'funding_source' => 'apbd', 'procurement_year' => 2025, 'acquisition_cost' => 68500000, 'current_condition' => 'baik', 'status' => 'aktif'],
            ['inventory_code' => 'AST-BKL-0119', 'name' => 'Meja Kerja Las Baja Heavy Duty', 'category_id' => $catMeb->id, 'room_id' => $bengkel->id, 'department_id' => $deptLas->id, 'brand' => 'Custom Workshop', 'serial_number' => 'MJL-0091', 'funding_source' => 'komite', 'procurement_year' => 2022, 'acquisition_cost' => 12500000, 'current_condition' => 'rusak_ringan', 'status' => 'aktif'],
            ['inventory_code' => 'AST-PRP-0401', 'name' => 'Smart TV 65 Inch Ruang Perpus', 'category_id' => $catElek->id, 'room_id' => $perpus->id, 'department_id' => $deptKur->id, 'brand' => 'LG', 'serial_number' => 'LGTV-652025', 'funding_source' => 'hibah', 'procurement_year' => 2025, 'acquisition_cost' => 18500000, 'current_condition' => 'baik', 'status' => 'aktif'],
            ['inventory_code' => 'AST-GDG-0211', 'name' => 'Kompresor Angin 2 HP (Cadangan)', 'category_id' => $catAlat->id, 'room_id' => $gudang->id, 'department_id' => $deptSarpras->id, 'brand' => 'Shark', 'serial_number' => 'SHK-201908', 'funding_source' => 'apbd', 'procurement_year' => 2019, 'acquisition_cost' => 9400000, 'current_condition' => 'rusak_berat', 'status' => 'afkir'],
        ];

        for ($i = 1; $i <= 20; $i++) {
            $unit = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $assetsData[] = [
                'inventory_code' => 'AST-RPL-0043-'.$unit,
                'batch_code' => 'SET-RPL-0043',
                'name' => 'PC Workstation Core i7 (#'.$unit.'/20)',
                'category_id' => $catKomp->id,
                'room_id' => $rpl1->id,
                'department_id' => $deptRpl->id,
                'brand' => 'Dell OptiPlex',
                'serial_number' => 'DLL-4401-'.$unit,
                'funding_source' => 'apbd',
                'procurement_year' => 2024,
                'acquisition_cost' => 14500000,
                'current_condition' => $i === 12 ? 'rusak_ringan' : 'baik',
                'status' => 'aktif',
            ];
        }

        for ($i = 1; $i <= 36; $i++) {
            $unit = str_pad((string) $i, 2, '0', STR_PAD_LEFT);
            $assetsData[] = [
                'inventory_code' => 'AST-KLS-0301-'.$unit,
                'batch_code' => 'SET-KLS-0301',
                'name' => 'Meja & Kursi Siswa (#'.$unit.'/36)',
                'category_id' => $catMeb->id,
                'room_id' => $kelasRpl2->id,
                'department_id' => $deptRpl->id,
                'brand' => 'Chitose',
                'serial_number' => 'CHT-2023-'.$unit,
                'funding_source' => 'bos',
                'procurement_year' => 2023,
                'acquisition_cost' => 900000,
                'current_condition' => 'baik',
                'status' => 'aktif',
            ];
        }

        $assets = [];
        foreach ($assetsData as $a) {
            $assets[$a['inventory_code']] = Asset::query()->updateOrCreate(
                ['inventory_code' => $a['inventory_code']],
                array_merge($a, [
                    'initial_condition' => 'baik',
                    'created_by' => $waka->id,
                ]),
            );
        }

        if (AssetMutation::query()->count() === 0) {
            AssetMutation::query()->create([
                'asset_id' => $assets['AST-RPL-0042']->id,
                'from_room_id' => $gudang->id,
                'to_room_id' => $rpl1->id,
                'mutation_date' => '2025-08-04',
                'reason' => 'Penempatan unit proyektor baru untuk praktik jurusan RPL',
                'handover_by' => $operator->id,
                'received_by' => $teknisi->id,
                'created_by' => $waka->id,
            ]);
        }

        $closedPeriod = MonitoringPeriod::query()->updateOrCreate(
            ['name' => 'Semester Genap 2025/2026'],
            [
                'academic_year' => '2025/2026',
                'period_type' => 'semester',
                'start_date' => '2026-01-05',
                'end_date' => '2026-06-20',
                'status' => 'ditutup',
                'closed_at' => '2026-06-25 14:00:00',
                'closed_by' => $waka->id,
                'created_by' => $waka->id,
            ],
        );

        $activePeriod = MonitoringPeriod::query()->updateOrCreate(
            ['name' => 'Semester Ganjil 2026/2027'],
            [
                'academic_year' => '2026/2027',
                'period_type' => 'semester',
                'start_date' => '2026-07-15',
                'end_date' => '2026-12-20',
                'status' => 'aktif',
                'created_by' => $waka->id,
            ],
        );

        foreach ([$rpl1, $tkj2, $bengkel, $kelasRpl2, $gudang, $ruangGuru, $perpus] as $rm) {
            RoomCheck::query()->updateOrCreate(
                ['monitoring_period_id' => $activePeriod->id, 'room_id' => $rm->id],
                [
                    'checked_by' => $operator->id,
                    'roof_condition' => $rm->last_feasibility_status === 'rusak_berat' ? 'rusak_berat' : 'baik',
                    'wall_condition' => 'baik',
                    'floor_condition' => 'baik',
                    'door_window_condition' => 'baik',
                    'electrical_condition' => $rm->last_feasibility_status === 'perlu_perhatian' ? 'rusak_ringan' : 'baik',
                    'ventilation_condition' => 'baik',
                    'furniture_condition' => 'baik',
                    'feasibility_score' => $rm->last_feasibility_score ?? 90,
                    'feasibility_status' => $rm->last_feasibility_status ?? 'layak',
                    'notes' => match ($rm->code) {
                        'RPL1' => 'Semua komponen baik',
                        'GD-A-102' => 'Kelistrikan & AC normal',
                        'GD-B-001' => 'Exhaust fan & meja butuh cek',
                        'GD-C-204' => 'Pencahayaan baik',
                        'GD-B-003' => 'Atap bocor & plafon rusak',
                        'R-GURU' => '1 unit AC bocor',
                        default => 'Kondisi ruang siap pakai',
                    },
                    'checked_at' => now()->subDays(3),
                ],
            );
        }

        foreach ($assets as $asset) {
            AssetCheck::query()->updateOrCreate(
                ['monitoring_period_id' => $activePeriod->id, 'asset_id' => $asset->id],
                [
                    'room_id' => $asset->room_id,
                    'checked_by' => $operator->id,
                    'previous_condition' => 'baik',
                    'condition' => $asset->current_condition,
                    'is_degraded' => $asset->current_condition !== 'baik',
                    'notes' => 'Pemeriksaan rutin '.$activePeriod->name,
                    'checked_at' => now()->subDays(2),
                ],
            );
        }

        $ticketsSeed = [
            [
                'ticket_number' => 'TKT_000072',
                'reporter_id' => null,
                'reporter_name' => 'Siti Aminah, S.T',
                'reporter_unit' => 'Jurusan TKJ',
                'room_id' => $tkj2->id,
                'asset_id' => $assets['AST-TKJ-0090']->id,
                'title' => 'Switch Hub 24-Port Lab TKJ 2',
                'description' => 'Port 13-18 tidak mendeteksi link LAN saat praktikum jaringan.',
                'urgency' => 'sedang',
                'status' => 'selesai',
                'verified_by' => $operator->id,
                'verified_at' => now()->subMonths(2)->addHours(2),
                'reported_at' => now()->subMonths(2),
                'completed_at' => now()->subMonths(2)->addDays(1),
                'cost' => 1250000,
                'item_name' => 'Modul Port Switch & Konfigurasi',
                'assignee_type' => 'vendor',
                'vendor_name' => 'CV Mitra Servis',
                'notes' => 'Penggantian port dan uji koneksi selesai.',
            ],
            [
                'ticket_number' => 'TKT_000073',
                'reporter_id' => null,
                'reporter_name' => 'Hendra Wijaya, S.Pd',
                'reporter_unit' => 'Teknik Pengelasan',
                'room_id' => $bengkel->id,
                'asset_id' => $assets['AST-BKL-0119']->id,
                'title' => 'Perbaikan Meja Bengkel Las',
                'description' => 'Rangka kaki meja kerja bengkel las retak pada sambungan las.',
                'urgency' => 'tinggi',
                'status' => 'dalam_perbaikan',
                'verified_by' => $operator->id,
                'verified_at' => now()->subDays(5),
                'reported_at' => now()->subDays(6),
                'completed_at' => null,
                'cost' => 850000,
                'item_name' => 'Besi siku & elektroda las',
                'assignee_type' => 'internal',
                'vendor_name' => null,
                'notes' => 'Sedang dilakukan pengelasan ulang dan pengecatan anti karat.',
            ],
            [
                'ticket_number' => 'TKT_000074',
                'reporter_id' => null,
                'reporter_name' => 'Siswa XI TKJ 1',
                'reporter_unit' => 'Jurusan TKJ',
                'room_id' => $tkj2->id,
                'asset_id' => null,
                'title' => 'Ganti MCB Panel Lab TKJ',
                'description' => 'MCB panel utama sering trip saat seluruh komputer lab dinyalakan.',
                'urgency' => 'tinggi',
                'status' => 'selesai',
                'verified_by' => $operator->id,
                'verified_at' => now()->subDays(10),
                'reported_at' => now()->subDays(11),
                'completed_at' => now()->subDays(9),
                'cost' => 320000,
                'item_name' => 'MCB Schneider 32A',
                'assignee_type' => 'internal',
                'vendor_name' => null,
                'notes' => 'MCB diganti ke 32A dan jalur beban dicek normal.',
            ],
            [
                'ticket_number' => 'TKT_000075',
                'reporter_id' => null,
                'reporter_name' => 'Dewi Lestari, M.Pd',
                'reporter_unit' => 'Kurikulum',
                'room_id' => $ruangGuru->id,
                'asset_id' => $assets['AST-GDG-0210']->id,
                'title' => 'AC Ruang Guru Bocor',
                'description' => 'Air menetes dari unit indoor AC di sisi utara Ruang Guru.',
                'urgency' => 'darurat',
                'status' => 'diverifikasi',
                'verified_by' => $operator->id,
                'verified_at' => now()->subHours(5),
                'reported_at' => now()->subHours(8),
                'completed_at' => null,
                'cost' => 450000,
                'item_name' => 'Jasa Cuci & Pipa Drainase + Freon',
                'assignee_type' => 'internal',
                'vendor_name' => null,
                'notes' => 'Menunggu teknisi membersihkan saluran pembuangan dan isi freon.',
            ],
            [
                'ticket_number' => 'TKT_000076',
                'reporter_id' => null,
                'reporter_name' => 'Budi Santoso, S.Kom',
                'reporter_unit' => 'Jurusan RPL',
                'room_id' => $rpl1->id,
                'asset_id' => $assets['AST-RPL-0042']->id,
                'title' => 'Proyektor Epson Lab RPL 1',
                'description' => 'Tampilan proyektor buram dan kabel HDMI sering putus koneksi.',
                'urgency' => 'sedang',
                'status' => 'selesai',
                'verified_by' => $operator->id,
                'verified_at' => now()->subDays(3),
                'reported_at' => now()->subDays(4),
                'completed_at' => now()->subDays(1),
                'cost' => 650000,
                'item_name' => 'Pembersihan lensa & Kabel HDMI 10m',
                'assignee_type' => 'vendor',
                'vendor_name' => 'CV Mitra Servis',
                'notes' => 'Lensa dibersihkan & kabel HDMI diganti oleh CV Mitra Servis.',
            ],
            [
                'ticket_number' => 'TKT_000077',
                'reporter_id' => null,
                'reporter_name' => 'Raka Pratama',
                'reporter_unit' => 'Siswa XII RPL 1',
                'room_id' => $rpl1->id,
                'asset_id' => $assets['AST-RPL-0043-12']->id,
                'title' => 'PC Lab RPL 1 Meja 12 Tidak Mau Menyala',
                'description' => 'Saat tombol power ditekan indikator PSU berkedip sebentar lalu mati.',
                'urgency' => 'tinggi',
                'status' => 'dilaporkan',
                'verified_by' => null,
                'verified_at' => null,
                'reported_at' => now()->subHours(2),
                'completed_at' => null,
                'cost' => 0,
                'item_name' => null,
                'assignee_type' => null,
                'vendor_name' => null,
                'notes' => null,
            ],
        ];

        foreach ($ticketsSeed as $td) {
            $costAmount = $td['cost'];
            $itemName = $td['item_name'];
            $assigneeType = $td['assignee_type'];
            $vendorName = $td['vendor_name'];
            $actionNotes = $td['notes'];
            unset($td['cost'], $td['item_name'], $td['assignee_type'], $td['vendor_name'], $td['notes']);

            $ticket = DamageTicket::query()->updateOrCreate(
                ['ticket_number' => $td['ticket_number']],
                $td,
            );

            if ($ticket->logs()->count() === 0) {
                DamageTicketLog::query()->create([
                    'damage_ticket_id' => $ticket->id,
                    'user_id' => $ticket->reporter_id,
                    'event_type' => 'reported',
                    'status_to' => 'dilaporkan',
                    'description' => 'Tiket kerusakan dilaporkan oleh '.$ticket->reporterDisplayName(),
                    'logged_at' => $ticket->reported_at,
                ]);
            }

            if ($ticket->status === 'dilaporkan') {
                continue;
            }

            $taskStatus = match ($ticket->status) {
                'selesai' => 'selesai',
                'dalam_perbaikan' => 'dikerjakan',
                default => 'ditugaskan',
            };

            $task = MaintenanceTask::query()->updateOrCreate(
                ['damage_ticket_id' => $ticket->id],
                [
                    'assigned_by' => $waka->id,
                    'assignee_type' => $assigneeType,
                    'technician_id' => $assigneeType === 'internal' ? $teknisi->id : null,
                    'vendor_name' => $vendorName,
                    'work_instructions' => $ticket->description,
                    'due_date' => now()->addDays(3)->toDateString(),
                    'status' => $taskStatus,
                    'progress_percent' => $taskStatus === 'selesai' ? 100 : ($taskStatus === 'dikerjakan' ? 60 : 10),
                    'action_notes' => $actionNotes,
                    'final_condition' => $taskStatus === 'selesai' ? 'baik' : null,
                    'total_cost' => $costAmount,
                    'assigned_at' => $ticket->verified_at ?? $ticket->reported_at,
                    'started_at' => $taskStatus !== 'ditugaskan' ? $ticket->reported_at : null,
                    'completed_at' => $ticket->completed_at,
                ],
            );

            if ($task->costs()->count() === 0 && $costAmount > 0) {
                MaintenanceCost::query()->create([
                    'maintenance_task_id' => $task->id,
                    'item_name' => $itemName,
                    'cost_type' => 'komponen',
                    'quantity' => 1,
                    'unit' => 'paket',
                    'unit_price' => $costAmount,
                    'subtotal' => $costAmount,
                    'created_by' => $teknisi->id,
                ]);
            }
        }

        $proposalsSeed = [
            [
                'proposal_number' => 'USL-2026-01',
                'fiscal_year' => 2026,
                'proposal_type' => 'rehabilitasi_ruang',
                'department_id' => $deptSarpras->id,
                'proposer_id' => $waka->id,
                'room_id' => $gudang->id,
                'title' => 'Rehabilitasi Atap Gudang Sarpras',
                'description' => 'Penggantian rangka atap dan plafon gudang yang bocor agar aman untuk penyimpanan aset.',
                'volume' => 1,
                'unit' => 'paket',
                'estimated_unit_cost' => 32000000,
                'estimated_total_cost' => 32000000,
                'planned_funding_source' => 'apbd',
                'priority' => 'P1',
                'status' => 'disetujui',
                'approved_amount' => 32000000,
                'reviewed_by' => $waka->id,
                'reviewed_at' => now()->subDays(10),
                'approved_by' => $kepsek->id,
                'approved_at' => now()->subDays(7),
            ],
            [
                'proposal_number' => 'USL-2026-02',
                'fiscal_year' => 2026,
                'proposal_type' => 'pengadaan_baru',
                'department_id' => $deptRpl->id,
                'proposer_id' => $operator->id,
                'room_id' => $rpl1->id,
                'title' => 'Pengadaan 10 Unit PC Lab RPL',
                'description' => 'Penambahan workstation untuk mendukung kelas paralel praktik pemrograman web & mobile.',
                'volume' => 10,
                'unit' => 'unit',
                'estimated_unit_cost' => 11500000,
                'estimated_total_cost' => 115000000,
                'planned_funding_source' => 'bos',
                'priority' => 'P2',
                'status' => 'direview',
                'reviewed_by' => $waka->id,
                'reviewed_at' => now()->subDays(2),
            ],
            [
                'proposal_number' => 'USL-2026-03',
                'fiscal_year' => 2026,
                'proposal_type' => 'penggantian_aset',
                'department_id' => $deptKur->id,
                'proposer_id' => $operator->id,
                'room_id' => $ruangGuru->id,
                'asset_id' => $assets['AST-GDG-0210']->id,
                'title' => 'Penggantian 2 Unit AC Ruang Guru',
                'description' => 'Unit lama sering mengalami kebocoran dan kompresor melemah.',
                'volume' => 2,
                'unit' => 'unit',
                'estimated_unit_cost' => 7250000,
                'estimated_total_cost' => 14500000,
                'planned_funding_source' => 'bos',
                'priority' => 'P1',
                'status' => 'diajukan',
            ],
        ];

        foreach ($proposalsSeed as $pr) {
            BudgetProposal::query()->updateOrCreate(
                ['proposal_number' => $pr['proposal_number']],
                $pr,
            );
        }
    }
}
