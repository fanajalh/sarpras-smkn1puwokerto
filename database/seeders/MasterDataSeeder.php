<?php

namespace Database\Seeders;

use App\Models\Building;
use App\Models\Category;
use App\Models\Department;
use App\Models\Room;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MasterDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $departmentsData = [
            ['code' => 'RPL', 'name' => 'Jurusan RPL', 'type' => 'jurusan'],
            ['code' => 'TKJ', 'name' => 'Jurusan TKJ', 'type' => 'jurusan'],
            ['code' => 'AKL', 'name' => 'Jurusan AKL', 'type' => 'jurusan'],
            ['code' => 'PBS', 'name' => 'Jurusan PBS', 'type' => 'jurusan'],
            ['code' => 'OTKP', 'name' => 'Jurusan OTKP', 'type' => 'jurusan'],
            ['code' => 'BDP', 'name' => 'Jurusan BDP', 'type' => 'jurusan'],
            ['code' => 'FKK', 'name' => 'Jurusan FKK', 'type' => 'jurusan'],
            ['code' => 'MM', 'name' => 'Jurusan Multimedia / DKV', 'type' => 'jurusan'],
            ['code' => 'LAS', 'name' => 'Bengkel Mesin / Las', 'type' => 'jurusan'],
            ['code' => 'SARPRAS', 'name' => 'Sarpras Pusat', 'type' => 'unit_kerja'],
            ['code' => 'TU', 'name' => 'Tata Usaha', 'type' => 'unit_kerja'],
            ['code' => 'KURIKULUM', 'name' => 'Kurikulum', 'type' => 'unit_kerja'],
            ['code' => 'PEMELIHARAAN', 'name' => 'Pemeliharaan', 'type' => 'unit_kerja'],
            ['code' => 'PIMPINAN', 'name' => 'Pimpinan', 'type' => 'unit_kerja'],
        ];

        $departments = [];
        foreach ($departmentsData as $dept) {
            $departments[$dept['code']] = Department::query()->updateOrCreate(
                ['code' => $dept['code']],
                ['name' => $dept['name'], 'type' => $dept['type'], 'is_active' => true],
            );
        }

        $usersData = [
            [
                'name' => 'Arfan Pratama',
                'email' => 'waka.sarpras@smk.sch.id',
                'username' => 'waka.sarpras',
                'nip' => '198504122010011001',
                'phone' => '081226001001',
                'department_id' => $departments['SARPRAS']->id,
                'role' => 'waka_sarpras',
            ],
            [
                'name' => 'Rina Kusuma',
                'email' => 'operator.tu@smk.sch.id',
                'username' => 'operator.tu',
                'nip' => '199008152015022002',
                'phone' => '081226001002',
                'department_id' => $departments['TU']->id,
                'role' => 'operator_sarpras',
            ],
            [
                'name' => 'Hendra Teknisi',
                'email' => 'teknisi@smk.sch.id',
                'username' => 'teknisi.hendra',
                'nip' => '199203202018011003',
                'phone' => '081226001003',
                'department_id' => $departments['PEMELIHARAAN']->id,
                'role' => 'teknisi',
            ],
            [
                'name' => 'Drs. Hanif Saeful',
                'email' => 'kepsek@smk.sch.id',
                'username' => 'kepsek.hanif',
                'nip' => '196911051994031004',
                'phone' => '081226001004',
                'department_id' => $departments['PIMPINAN']->id,
                'role' => 'kepala_sekolah',
            ],
            [
                'name' => 'Budi Santoso, S.Kom',
                'email' => 'budi.rpl@smk.sch.id',
                'username' => 'budi.rpl',
                'nip' => '198807102014021005',
                'phone' => '081226001005',
                'department_id' => $departments['RPL']->id,
                'role' => 'pelapor',
            ],
            [
                'name' => 'Siti Aminah, S.T',
                'email' => 'siti.tkj@smk.sch.id',
                'username' => 'siti.tkj',
                'nip' => '198902182015032006',
                'phone' => '081226001006',
                'department_id' => $departments['TKJ']->id,
                'role' => 'pelapor',
            ],
            [
                'name' => 'Dewi Lestari, M.Pd',
                'email' => 'dewi.kur@smk.sch.id',
                'username' => 'dewi.kur',
                'nip' => '198409212009032007',
                'phone' => '081226001007',
                'department_id' => $departments['KURIKULUM']->id,
                'role' => 'pelapor',
            ],
            [
                'name' => 'Hendra Wijaya, S.Pd',
                'email' => 'hendra.las@smk.sch.id',
                'username' => 'hendra.las',
                'nip' => '198612022012011008',
                'phone' => '081226001008',
                'department_id' => $departments['LAS']->id,
                'role' => 'pelapor',
            ],
        ];

        $users = [];
        foreach ($usersData as $u) {
            $role = $u['role'];
            unset($u['role']);

            $user = User::query()->updateOrCreate(
                ['email' => $u['email']],
                array_merge($u, [
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]),
            );
            $user->syncRoles([$role]);
            $users[$user->email] = $user;
        }

        Setting::setValue('school_name', 'SMK Negeri 1 Purwokerto', 'school', 'string', 'Nama Sekolah');
        Setting::setValue('school_npsn', '20301928', 'school', 'string', 'NPSN');
        Setting::setValue('asset_code_prefix', 'AST-SMK1-', 'asset', 'string', 'Prefix Kode Aset');
        Setting::setValue('school_address', 'Jl. Dr. Soeparno No. 29 Purwokerto', 'school', 'string', 'Alamat Sekolah');
        Setting::setValue('maintenance_budget_total', '55000000', 'budget', 'integer', 'Plafon Anggaran Pemeliharaan');

        $buildingsData = [
            ['code' => 'GD-A', 'name' => 'Gedung A', 'floors_count' => 2, 'description' => 'Gedung Utama, Lobi, Tata Usaha, BK, LSP & Lab Bahasa'],
            ['code' => 'GD-B', 'name' => 'Gedung B', 'floors_count' => 2, 'description' => 'Laboratorium TKJ, PM, Informatika & Bengkel Praktik'],
            ['code' => 'GD-C', 'name' => 'Gedung C', 'floors_count' => 2, 'description' => 'Lab RPL, Multimedia, Ruang Kelas & UKS'],
            ['code' => 'GD-D', 'name' => 'Gedung D', 'floors_count' => 2, 'description' => 'Ruang Kelas D & Perpustakaan Sekolah'],
            ['code' => 'GD-E', 'name' => 'Gedung E', 'floors_count' => 2, 'description' => 'Lab AKL, PBS, OTKP & FKK'],
        ];

        $buildings = [];
        foreach ($buildingsData as $b) {
            $buildings[$b['code']] = Building::query()->updateOrCreate(
                ['code' => $b['code']],
                $b + ['is_active' => true],
            );
        }

        $budiId = $users['budi.rpl@smk.sch.id']->id;
        $sitiId = $users['siti.tkj@smk.sch.id']->id;
        $dewiId = $users['dewi.kur@smk.sch.id']->id;
        $hendraLasId = $users['hendra.las@smk.sch.id']->id;
        $rinaId = $users['operator.tu@smk.sch.id']->id;

        $roomsData = [
            ['code' => 'RPL1', 'name' => 'Lab RPL 1', 'building' => 'GD-C', 'dept' => 'RPL', 'pj' => $budiId, 'floor' => 1, 'type' => 'lab', 'area' => 96, 'cap' => 40, 'score' => 94, 'status' => 'layak'],
            ['code' => 'GD-A-102', 'name' => 'Lab TKJ 2', 'building' => 'GD-B', 'dept' => 'TKJ', 'pj' => $sitiId, 'floor' => 1, 'type' => 'lab', 'area' => 90, 'cap' => 36, 'score' => 91, 'status' => 'layak'],
            ['code' => 'GD-B-001', 'name' => 'Bengkel Pengelasan', 'building' => 'GD-B', 'dept' => 'LAS', 'pj' => $hendraLasId, 'floor' => 1, 'type' => 'bengkel', 'area' => 140, 'cap' => 36, 'score' => 68, 'status' => 'perlu_perhatian'],
            ['code' => 'GD-C-204', 'name' => 'Ruang Kelas XII RPL 2', 'building' => 'GD-C', 'dept' => 'RPL', 'pj' => $dewiId, 'floor' => 2, 'type' => 'kelas', 'area' => 72, 'cap' => 36, 'score' => 88, 'status' => 'layak'],
            ['code' => 'GD-B-003', 'name' => 'Gudang Sarpras Lama', 'building' => 'GD-B', 'dept' => 'SARPRAS', 'pj' => $rinaId, 'floor' => 1, 'type' => 'gudang', 'area' => 56, 'cap' => 20, 'score' => 42, 'status' => 'rusak_berat'],
            ['code' => 'R-GURU', 'name' => 'Ruang Guru', 'building' => 'GD-A', 'dept' => 'KURIKULUM', 'pj' => $dewiId, 'floor' => 1, 'type' => 'kantor', 'area' => 110, 'cap' => 60, 'score' => 72, 'status' => 'perlu_perhatian'],
            ['code' => 'RPL2', 'name' => 'Lab RPL 2', 'building' => 'GD-C', 'dept' => 'RPL', 'pj' => $budiId, 'floor' => 1, 'type' => 'lab', 'area' => 96, 'cap' => 40, 'score' => 92, 'status' => 'layak'],
            ['code' => 'RPL3', 'name' => 'Lab RPL 3', 'building' => 'GD-C', 'dept' => 'RPL', 'pj' => $budiId, 'floor' => 1, 'type' => 'lab', 'area' => 96, 'cap' => 40, 'score' => 90, 'status' => 'layak'],
            ['code' => 'TJ2', 'name' => 'Lab TJ2', 'building' => 'GD-B', 'dept' => 'TKJ', 'pj' => $sitiId, 'floor' => 1, 'type' => 'lab', 'area' => 84, 'cap' => 36, 'score' => 89, 'status' => 'layak'],
            ['code' => 'TJ3', 'name' => 'Lab TJ3', 'building' => 'GD-B', 'dept' => 'TKJ', 'pj' => $sitiId, 'floor' => 1, 'type' => 'lab', 'area' => 84, 'cap' => 36, 'score' => 91, 'status' => 'layak'],
            ['code' => 'PERPUS', 'name' => 'Perpustakaan', 'building' => 'GD-D', 'dept' => 'UMUM', 'pj' => $rinaId, 'floor' => 1, 'type' => 'lainnya', 'area' => 160, 'cap' => 80, 'score' => 95, 'status' => 'layak'],
            ['code' => 'D04', 'name' => 'DII04 & DI04', 'building' => 'GD-D', 'dept' => 'KURIKULUM', 'pj' => $dewiId, 'floor' => 1, 'type' => 'kelas', 'area' => 72, 'cap' => 36, 'score' => 45, 'status' => 'rusak_berat'],
            ['code' => 'CII06', 'name' => 'CII06', 'building' => 'GD-C', 'dept' => 'RPL', 'pj' => $dewiId, 'floor' => 2, 'type' => 'kelas', 'area' => 72, 'cap' => 36, 'score' => 48, 'status' => 'rusak_berat'],
            ['code' => 'R-KS-TU', 'name' => 'R. KS & R. TU', 'building' => 'GD-A', 'dept' => 'TU', 'pj' => $rinaId, 'floor' => 1, 'type' => 'kantor', 'area' => 120, 'cap' => 30, 'score' => 93, 'status' => 'layak'],
            ['code' => 'LAB-BHS', 'name' => 'Lab Bahasa', 'building' => 'GD-A', 'dept' => 'KURIKULUM', 'pj' => $dewiId, 'floor' => 1, 'type' => 'lab', 'area' => 80, 'cap' => 36, 'score' => 90, 'status' => 'layak'],
            ['code' => 'LAB-AKL', 'name' => 'LAB AKL 1-2', 'building' => 'GD-E', 'dept' => 'AKL', 'pj' => $rinaId, 'floor' => 1, 'type' => 'lab', 'area' => 100, 'cap' => 40, 'score' => 91, 'status' => 'layak'],
            ['code' => 'LAB-PBS', 'name' => 'LAB PBS 1-2', 'building' => 'GD-E', 'dept' => 'PBS', 'pj' => $rinaId, 'floor' => 1, 'type' => 'lab', 'area' => 100, 'cap' => 40, 'score' => 90, 'status' => 'layak'],
            ['code' => 'BI01', 'name' => 'BI01', 'building' => 'GD-B', 'dept' => 'TKJ', 'pj' => $sitiId, 'floor' => 1, 'type' => 'kelas', 'area' => 72, 'cap' => 36, 'score' => 86, 'status' => 'layak'],
            ['code' => 'BII09', 'name' => 'BII09', 'building' => 'GD-B', 'dept' => 'TKJ', 'pj' => $sitiId, 'floor' => 2, 'type' => 'kelas', 'area' => 72, 'cap' => 36, 'score' => 70, 'status' => 'perlu_perhatian'],
        ];

        foreach ($roomsData as $r) {
            $deptId = isset($departments[$r['dept']]) ? $departments[$r['dept']]->id : null;
            Room::query()->updateOrCreate(
                ['code' => $r['code']],
                [
                    'building_id' => $buildings[$r['building']]->id,
                    'department_id' => $deptId,
                    'pic_user_id' => $r['pj'],
                    'name' => $r['name'],
                    'floor' => $r['floor'],
                    'type' => $r['type'],
                    'area_sqm' => $r['area'],
                    'capacity' => $r['cap'],
                    'last_feasibility_score' => $r['score'],
                    'last_feasibility_status' => $r['status'],
                    'is_active' => true,
                ],
            );
        }

        $categoriesData = [
            ['code' => 'ELEK', 'name' => 'Elektronik', 'kib_type' => 'KIB_B'],
            ['code' => 'KOMP', 'name' => 'Komputer & IT', 'kib_type' => 'KIB_B'],
            ['code' => 'ALAT', 'name' => 'Alat Praktik', 'kib_type' => 'KIB_B'],
            ['code' => 'JRG', 'name' => 'Jaringan', 'kib_type' => 'KIB_B'],
            ['code' => 'PNG', 'name' => 'Pendingin', 'kib_type' => 'KIB_B'],
            ['code' => 'MEB', 'name' => 'Mebeler', 'kib_type' => 'KIB_B'],
        ];

        foreach ($categoriesData as $cat) {
            Category::query()->updateOrCreate(
                ['code' => $cat['code']],
                $cat + ['is_active' => true],
            );
        }
    }
}
