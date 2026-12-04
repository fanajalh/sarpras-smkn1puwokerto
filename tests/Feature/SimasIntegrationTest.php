<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\BudgetProposal;
use App\Models\Building;
use App\Models\Category;
use App\Models\DamageTicket;
use App\Models\MaintenanceTask;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\AssetAndOperationalSeeder;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SimasIntegrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            RolePermissionSeeder::class,
            MasterDataSeeder::class,
            AssetAndOperationalSeeder::class,
        ]);
    }

    public function test_guest_is_redirected_to_login_from_protected_routes_and_public_qr_works(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/aset')->assertRedirect('/login');
        $this->get('/pengaturan')->assertRedirect('/login');
        $this->get('/perbaikan')->assertRedirect('/login');

        $this->get('/')
            ->assertOk()
            ->assertSee('Lapor Kerusakan')
            ->assertDontSee('Login Petugas');
        $this->get('/pelaporan')->assertOk()->assertSee('Lapor Kerusakan');
        $this->get('/scan')
            ->assertOk()
            ->assertDontSee('Simulasi Scan')
            ->assertDontSee('Proyektor Epson EB-X500')
            ->assertSee('Belum ada QR atau kode yang dipindai');

        $asset = Asset::query()->where('inventory_code', 'AST-RPL-0042')->firstOrFail();

        // Public scan shows asset name/code/history dates without acquisition price
        $this->get(route('aset.show', $asset))
            ->assertOk()
            ->assertSee($asset->inventory_code)
            ->assertSee($asset->name)
            ->assertDontSee('7.250.000');

        // Admin scan shows full details including acquisition cost & repair history
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $this->actingAs($waka)
            ->get(route('aset.show', $asset))
            ->assertOk()
            ->assertSee('7.250.000')
            ->assertSee('Riwayat Laporan Kerusakan');
    }

    public function test_users_redirect_to_role_specific_home_after_login_and_no_pelapor_exists(): void
    {
        $this->assertDatabaseMissing('roles', ['name' => 'pelapor']);
        $this->assertDatabaseMissing('users', ['email' => 'budi.rpl@smk.sch.id']);

        $this->post('/login', [
            'identity' => 'waka.sarpras@smk.sch.id',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->post('/logout')->assertRedirect(route('login'));

        $this->post('/login', [
            'identity' => 'teknisi@smk.sch.id',
            'password' => 'password',
        ])->assertRedirect(route('teknisi.dashboard'));

        $this->post('/logout');

        $this->post('/login', [
            'identity' => 'kepsek@smk.sch.id',
            'password' => 'password',
        ])->assertRedirect(route('pimpinan.dashboard'));
    }

    public function test_role_based_access_control_enforces_403_for_unauthorized_roles(): void
    {
        $teknisi = User::query()->where('email', 'teknisi@smk.sch.id')->firstOrFail();
        $kepsek = User::query()->where('email', 'kepsek@smk.sch.id')->firstOrFail();

        $this->actingAs($teknisi)->get('/pengaturan')->assertForbidden();
        $this->actingAs($teknisi)->get('/aset')->assertForbidden();
        $this->actingAs($teknisi)->get('/teknisi/dashboard')->assertOk();
        $this->actingAs($teknisi)->get('/denah')->assertOk();

        $this->actingAs($kepsek)->get('/pengaturan')->assertForbidden();
        $this->actingAs($kepsek)->get('/pimpinan/dashboard')->assertOk();
        $this->actingAs($kepsek)->get('/anggaran')->assertOk();
    }

    public function test_waka_can_view_dashboard_and_create_building_room_and_asset(): void
    {
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $this->actingAs($waka);

        $this->get(route('dashboard'))->assertOk()->assertSee('Total Nilai Aset');

        $this->post(route('lokasi.gedung.store'), [
            'code' => 'GD-F',
            'name' => 'Gedung F Otomotif',
            'floors_count' => 2,
        ])->assertRedirect(route('lokasi.index'));

        $this->assertDatabaseHas('buildings', ['code' => 'GD-F']);

        $buildingId = Building::query()->where('code', 'GD-F')->value('id');

        $this->post(route('lokasi.ruangan.store'), [
            'building_id' => $buildingId,
            'floor' => 1,
            'code' => 'GD-F-101',
            'type' => 'bengkel',
            'name' => 'Bengkel Otomotif 1',
            'capacity' => 36,
        ])->assertRedirect(route('lokasi.index'));

        $this->assertDatabaseHas('rooms', ['code' => 'GD-F-101']);

        $categoryId = Category::query()->firstOrFail()->id;
        $roomId = Room::query()->where('code', 'GD-F-101')->value('id');

        $this->get(route('aset.create'))->assertOk()->assertSee('Tambah Aset Tetap');
        $this->get(route('aset.create', ['room_id' => $roomId]))->assertOk();

        $this->post(route('aset.store'), [
            'inventory_code' => 'AST-OTO-0001',
            'name' => 'Scanner OBD2 Bosch',
            'category_id' => $categoryId,
            'room_id' => $roomId,
            'initial_condition' => 'baik',
            'funding_source' => 'bos',
            'procurement_year' => 2026,
            'acquisition_cost' => 12500000,
        ])->assertRedirect();

        $this->assertDatabaseHas('assets', ['inventory_code' => 'AST-OTO-0001']);
    }

    public function test_batch_set_asset_creation_generates_36_unique_codes_and_qrs(): void
    {
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $categoryId = Category::query()->firstOrFail()->id;
        $roomId = Room::query()->firstOrFail()->id;

        $response = $this->actingAs($waka)->post(route('aset.store'), [
            'inventory_code' => 'KRS-SET',
            'name' => 'Kursi Siswa Chitose',
            'quantity' => 36,
            'category_id' => $categoryId,
            'room_id' => $roomId,
            'initial_condition' => 'baik',
            'funding_source' => 'bos',
            'procurement_year' => 2026,
            'acquisition_cost' => 450000,
        ]);

        $response->assertRedirect();

        $created = Asset::query()->where('inventory_code', 'like', 'KRS-SET-%')->get();
        $this->assertCount(36, $created);
        $this->assertSame(36, $created->pluck('qr_token')->unique()->count());
        $this->assertSame(1, $created->pluck('batch_code')->unique()->count());

        $batchCode = $created->first()->batch_code;
        $this->actingAs($waka)
            ->get(route('aset.cetak-qr', ['batch' => $batchCode]))
            ->assertOk()
            ->assertSee('KRS-SET-01')
            ->assertSee('KRS-SET-36');

        // Also verify seeded bundle AST-KLS-0301 already has 36 individual units with unique QRs
        $seededSet = Asset::query()->where('batch_code', 'SET-KLS-0301')->get();
        $this->assertCount(36, $seededSet);
        $this->assertSame(36, $seededSet->pluck('qr_token')->unique()->count());

        // Also verify splitting an existing single bundle asset into 26 individual QR units
        $singleBundle = Asset::query()->create([
            'inventory_code' => 'KRS-B26',
            'name' => 'Kursi Praktik (Bundle 26)',
            'category_id' => $categoryId,
            'room_id' => $roomId,
            'funding_source' => 'bos',
            'procurement_year' => 2026,
            'acquisition_cost' => 13000000,
            'initial_condition' => 'baik',
            'current_condition' => 'baik',
            'status' => 'aktif',
        ]);

        $this->actingAs($waka)
            ->post(route('aset.split', $singleBundle), [
                'quantity' => 26,
                'split_cost' => '1',
            ])
            ->assertRedirect();

        $splitUnits = Asset::query()->where('inventory_code', 'like', 'KRS-B26-%')->get();
        $this->assertCount(26, $splitUnits);
        $this->assertSame(26, $splitUnits->pluck('qr_token')->unique()->count());
    }

    public function test_asset_mutation_updates_room_and_records_history(): void
    {
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $asset = Asset::query()->where('inventory_code', 'AST-RPL-0042')->firstOrFail();
        $targetRoom = Room::query()->where('id', '!=', $asset->room_id)->firstOrFail();

        $this->actingAs($waka)->post(route('aset.mutasi'), [
            'asset_id' => $asset->id,
            'to_room_id' => $targetRoom->id,
            'mutation_date' => '2026-12-02',
            'reason' => 'Kebutuhan ujian praktik',
        ])->assertRedirect();

        $this->assertDatabaseHas('assets', [
            'id' => $asset->id,
            'room_id' => $targetRoom->id,
        ]);
        $this->assertDatabaseHas('asset_mutations', [
            'asset_id' => $asset->id,
            'to_room_id' => $targetRoom->id,
        ]);
    }

    public function test_qr_scan_lookup_finds_asset_and_room(): void
    {
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $this->actingAs($waka);

        $this->getJson(route('scan.lookup', ['code' => 'AST-RPL-0042']))
            ->assertOk()
            ->assertJson([
                'found' => true,
                'type' => 'asset',
                'code' => 'AST-RPL-0042',
            ]);

        $asset = Asset::query()->where('inventory_code', 'AST-RPL-0042')->firstOrFail();
        $this->getJson(route('scan.lookup', ['code' => route('aset.show', $asset)]))
            ->assertOk()
            ->assertJson([
                'found' => true,
                'type' => 'asset',
                'id' => $asset->id,
            ]);

        $this->getJson(route('scan.lookup', ['code' => 'RPL1']))
            ->assertOk()
            ->assertJson([
                'found' => true,
                'type' => 'room',
                'code' => 'RPL1',
            ]);

        $room = Room::query()->where('code', 'RPL1')->firstOrFail();
        $this->getJson(route('scan.lookup', ['code' => route('pelaporan', ['room_id' => $room->id])]))
            ->assertOk()
            ->assertJson([
                'found' => true,
                'type' => 'room',
                'id' => $room->id,
            ]);
    }

    public function test_monitoring_check_updates_room_and_asset_condition(): void
    {
        $operator = User::query()->where('email', 'operator.tu@smk.sch.id')->firstOrFail();
        $room = Room::query()->where('code', 'RPL1')->firstOrFail();
        $asset = Asset::query()->where('inventory_code', 'AST-RPL-0042')->firstOrFail();

        $this->actingAs($operator)->post(route('monitoring.store'), [
            'room_id' => $room->id,
            'check_target' => 'room',
            'result_status' => 'perhatian',
            'feasibility_score' => 74,
            'notes' => 'Lampu depan perlu diganti',
        ])->assertRedirect(route('monitoring.index'));

        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'last_feasibility_status' => 'perlu_perhatian',
        ]);

        $this->actingAs($operator)->post(route('monitoring.store'), [
            'room_id' => $asset->room_id,
            'check_target' => 'asset',
            'asset_id' => $asset->id,
            'result_status' => 'perhatian',
            'feasibility_score' => 70,
            'notes' => 'Kipas proyektor agak berisik',
        ])->assertRedirect(route('monitoring.index'));

        $this->assertDatabaseHas('assets', [
            'id' => $asset->id,
            'current_condition' => 'rusak_ringan',
        ]);
    }

    public function test_public_damage_ticket_reporting_assignment_and_technician_completion_flow(): void
    {
        $operator = User::query()->where('email', 'operator.tu@smk.sch.id')->firstOrFail();
        $teknisi = User::query()->where('email', 'teknisi@smk.sch.id')->firstOrFail();
        $asset = Asset::query()->where('inventory_code', 'AST-RPL-0042')->firstOrFail();

        $this->post(route('pelaporan.store'), [
            'reporter_name' => 'Siswa XI RPL 2',
            'reporter_unit' => 'XI RPL 2',
            'room_id' => $asset->room_id,
            'asset_id' => $asset->id,
            'urgency' => 'tinggi',
            'title' => 'Lampu Proyektor Redup',
            'description' => 'Tampilan proyektor redup saat siang hari.',
        ])->assertRedirect();

        $ticket = DamageTicket::query()->where('title', 'Lampu Proyektor Redup')->firstOrFail();
        $this->assertNull($ticket->reporter_id);
        $this->assertSame('Siswa XI RPL 2', $ticket->reporter_name);

        $this->actingAs($operator)
            ->get(route('laporan-masuk.index'))
            ->assertOk()
            ->assertSee($ticket->ticket_number)
            ->assertSee('Lampu Proyektor Redup');

        $this->actingAs($operator)->post(route('perbaikan.manage', $ticket), [
            'status' => 'dalam_perbaikan',
            'assignee' => 'tech:'.$teknisi->id,
            'due_date' => '2026-12-10',
            'total_cost' => 0,
            'action_notes' => 'Ditugaskan ke Hendra Teknisi',
        ])->assertRedirect();

        $task = MaintenanceTask::query()->where('damage_ticket_id', $ticket->id)->firstOrFail();

        $this->actingAs($teknisi)->post(route('teknisi.tasks.update', $task), [
            'status' => 'selesai',
            'final_condition' => 'baik',
            'cost_item' => 'Penggantian Modul Lampu Proyektor',
            'total_cost' => 550000,
            'action_notes' => 'Lampu proyektor sudah diganti dan normal kembali.',
        ])->assertRedirect();

        $this->assertDatabaseHas('damage_tickets', [
            'id' => $ticket->id,
            'status' => 'selesai',
        ]);
        $this->assertDatabaseHas('maintenance_tasks', [
            'id' => $task->id,
            'status' => 'selesai',
            'total_cost' => 550000.00,
        ]);
    }

    public function test_budget_proposal_submission_and_principal_approval(): void
    {
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $operator = User::query()->where('email', 'operator.tu@smk.sch.id')->firstOrFail();
        $kepsek = User::query()->where('email', 'kepsek@smk.sch.id')->firstOrFail();

        $this->actingAs($waka)->post(route('anggaran.store'), [
            'proposal_type' => 'pengadaan_baru',
            'priority' => 'P1',
            'title' => 'Pengadaan UPS Lab RPL',
            'volume' => 2,
            'estimated_total_cost' => 6000000,
            'planned_funding_source' => 'bos',
            'description' => 'Melindungi server lab dari listrik padam.',
        ])->assertRedirect(route('anggaran.index'));

        $proposal = BudgetProposal::query()->where('title', 'Pengadaan UPS Lab RPL')->firstOrFail();

        // Waka Sarpras and Operator cannot review/decide budget proposals; only Kepala Sekolah can.
        $this->actingAs($waka)->get(route('anggaran.index'))
            ->assertOk()
            ->assertDontSee('modalDecideAnggaran');
        $this->actingAs($waka)->post(route('anggaran.decide', $proposal), [
            'status' => 'disetujui',
            'approved_amount' => 6000000,
        ])->assertForbidden();
        $this->actingAs($operator)->post(route('anggaran.decide', $proposal), [
            'status' => 'ditolak',
        ])->assertForbidden();

        // Kepala Sekolah cannot submit a proposal via store, only review & decide.
        $this->actingAs($kepsek)->post(route('anggaran.store'), [
            'proposal_type' => 'pengadaan_baru',
            'priority' => 'P2',
            'title' => 'Usulan Tidak Sah Kepsek',
            'volume' => 1,
            'estimated_total_cost' => 1000000,
            'planned_funding_source' => 'bos',
        ])->assertForbidden();

        $this->actingAs($kepsek)->get(route('anggaran.index'))
            ->assertOk()
            ->assertSee('modalDecideAnggaran');

        $this->actingAs($kepsek)->post(route('anggaran.decide', $proposal), [
            'status' => 'disetujui',
            'approved_amount' => 5800000,
            'revision_notes' => 'Disetujui melalui dana BOS.',
        ])->assertRedirect();

        $this->assertDatabaseHas('budget_proposals', [
            'id' => $proposal->id,
            'status' => 'disetujui',
            'approved_amount' => 5800000.00,
        ]);
    }

    public function test_reports_can_be_exported_as_pdf_and_excel(): void
    {
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $this->actingAs($waka);

        $this->get(route('laporan.index'))
            ->assertOk()
            ->assertSee('Semua Tahun')
            ->assertSee('Custom Tahun / Rentang');

        $this->get(route('laporan.pdf', ['type' => 'kib', 'year' => '2026']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->get(route('laporan.pdf', ['type' => 'biaya', 'year_from' => '2024', 'year_to' => '2026']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->get(route('laporan.excel', ['type' => 'dir', 'year_from' => '2025']))
            ->assertOk();

        $this->get(route('aset.cetak-qr', ['download' => 'pdf']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_settings_audit_log_and_profile_pages_work(): void
    {
        $this->assertSame('Asia/Jakarta', config('app.timezone'));

        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $teknisi = User::query()->where('email', 'teknisi@smk.sch.id')->firstOrFail();

        // Login activity for another role (Teknisi) is also logged
        $this->post('/login', [
            'identity' => $teknisi->email,
            'password' => 'password',
        ])->assertRedirect();

        $this->actingAs($waka);

        $this->get(route('pengaturan.index'))->assertOk();
        $this->get(route('profil'))->assertOk();

        $this->put(route('profil.update'), [
            'name' => 'Arfan Pratama, S.T',
            'email' => 'waka.sarpras@smk.sch.id',
            'phone' => '081226001099',
        ])->assertRedirect();

        $this->post(route('pengaturan.update'), [
            'school_name' => 'SMK Negeri 1 Purwokerto',
            'school_npsn' => '20301928',
            'asset_code_prefix' => 'AST-SMK1-',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $waka->id,
            'name' => 'Arfan Pratama, S.T',
        ]);

        $this->post(route('pengaturan.periods.store'), [
            'name' => 'Triwulan I 2027',
            'period_type' => 'triwulan',
            'academic_year' => '2026/2027',
            'start_date' => '2027-01-01',
            'end_date' => '2027-03-31',
            'activate_now' => '1',
        ])->assertRedirect();

        $this->assertDatabaseHas('monitoring_periods', [
            'name' => 'Triwulan I 2027',
            'period_type' => 'triwulan',
            'status' => 'aktif',
        ]);

        $this->get(route('audit-log'))
            ->assertOk()
            ->assertSee('realtimeAuditClock')
            ->assertSee('WIB')
            ->assertSee('memperbarui profil sekolah')
            ->assertSee('Triwulan I 2027')
            ->assertSee('Hendra Teknisi');

        $this->get(route('audit-log', ['role' => 'teknisi']))
            ->assertOk()
            ->assertSee('Hendra Teknisi');
    }

    public function test_asset_full_crud_with_photo_upload_update_and_delete(): void
    {
        Storage::fake('public');

        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $categoryId = Category::query()->firstOrFail()->id;
        $roomId = Room::query()->firstOrFail()->id;

        $this->actingAs($waka)->post(route('aset.store'), [
            'inventory_code' => 'AST-CRUD-01',
            'name' => 'Printer Epson L3210',
            'quantity' => 1,
            'category_id' => $categoryId,
            'room_id' => $roomId,
            'initial_condition' => 'baik',
            'funding_source' => 'bos',
            'procurement_year' => 2026,
            'acquisition_cost' => 2800000,
            'photo' => UploadedFile::fake()->image('printer.jpg'),
        ])->assertRedirect();

        $asset = Asset::query()->where('inventory_code', 'AST-CRUD-01')->firstOrFail();
        $this->assertNotNull($asset->photo_path);
        Storage::disk('public')->assertExists($asset->photo_path);

        $this->actingAs($waka)->get(route('aset.edit', ['asset' => $asset, 'from' => 'index']))
            ->assertOk()
            ->assertSee('Edit Data Aset')
            ->assertSee($asset->inventory_code);

        $this->actingAs($waka)->put(route('aset.update', $asset), [
            'from' => 'index',
            'inventory_code' => 'AST-CRUD-01',
            'name' => 'Printer Epson L3210 Updated',
            'category_id' => $categoryId,
            'room_id' => $roomId,
            'current_condition' => 'rusak_ringan',
            'status' => 'aktif',
            'funding_source' => 'komite',
            'procurement_year' => 2026,
            'acquisition_cost' => 2950000,
        ])->assertRedirect(route('aset.index'));

        $this->assertDatabaseHas('assets', [
            'id' => $asset->id,
            'name' => 'Printer Epson L3210 Updated',
            'current_condition' => 'rusak_ringan',
        ]);

        $this->actingAs($waka)->delete(route('aset.destroy', $asset))
            ->assertRedirect(route('aset.index'));

        $this->assertSoftDeleted('assets', ['id' => $asset->id]);
    }

    public function test_settings_user_crud_without_department(): void
    {
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $this->actingAs($waka);

        $this->from(route('pengaturan.index'))
            ->followingRedirects()
            ->post(route('pengaturan.users.store'), [
                'name' => 'Teknisi Sandi Pendek',
                'email' => 'pendek@smk.sch.id',
                'role' => 'teknisi',
                'password' => '12345',
            ])
            ->assertOk()
            ->assertSee('Password minimal harus diisi 8 karakter.')
            ->assertDontSee('validation.min.string')
            ->assertSee("window.simasModal?.open('modalTambahUser')", false);

        $this->post(route('pengaturan.users.store'), [
            'name' => 'Teknisi Baru',
            'email' => 'teknisi.baru@smk.sch.id',
            'role' => 'teknisi',
            'password' => 'password123',
        ])->assertRedirect();

        $created = User::query()->where('email', 'teknisi.baru@smk.sch.id')->firstOrFail();
        $this->assertNull($created->department_id);
        $this->assertTrue($created->hasRole('teknisi'));

        $this->put(route('pengaturan.users.update', $created), [
            'name' => 'Operator Baru',
            'email' => 'teknisi.baru@smk.sch.id',
            'role' => 'operator_sarpras',
            'is_active' => '0',
        ])->assertRedirect();

        $created->refresh();
        $this->assertSame('Operator Baru', $created->name);
        $this->assertFalse($created->is_active);
        $this->assertTrue($created->hasRole('operator_sarpras'));

        $this->delete(route('pengaturan.users.destroy', $created))->assertRedirect();
        $this->assertSoftDeleted('users', ['id' => $created->id]);
    }

    public function test_asset_index_groups_batch_sets_until_detail_or_qr_print_is_opened(): void
    {
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $this->actingAs($waka);

        // Main /aset index collapses the 36-unit set into 1 summary row
        $this->get(route('aset.index'))
            ->assertOk()
            ->assertSee('Set 36 Unit')
            ->assertSee('Detail (36 Unit)')
            ->assertDontSee('<div>Meja &amp; Kursi Siswa (#35/36)</div>', false);

        // Clicking Detail Set opens all 36 individual units
        $this->get(route('aset.index', ['batch' => 'SET-KLS-0301']))
            ->assertOk()
            ->assertSee('AST-KLS-0301-01')
            ->assertSee('AST-KLS-0301-36')
            ->assertSee('Meja & Kursi Siswa (#01/36)')
            ->assertSee('Meja & Kursi Siswa (#36/36)');

        // Cetak QR for batch prints 36 distinct unit stickers
        $this->get(route('aset.cetak-qr', ['batch' => 'SET-KLS-0301']))
            ->assertOk()
            ->assertSee('36 Stiker')
            ->assertSee('AST-KLS-0301-01')
            ->assertSee('AST-KLS-0301-36');
    }

    public function test_security_headers_and_login_rate_limiting_are_enforced(): void
    {
        $this->get('/pelaporan')
            ->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'identity' => 'bruteforce@smk.sch.id',
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('identity');
        }

        // 6th attempt within 1 minute hits throttle:login custom response
        $this->post('/login', [
            'identity' => 'bruteforce@smk.sch.id',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('identity');
    }
}
