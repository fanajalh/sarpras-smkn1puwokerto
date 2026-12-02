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

    public function test_guest_is_redirected_to_login_from_protected_routes(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/aset')->assertRedirect('/login');
        $this->get('/pelaporan')->assertRedirect('/login');
    }

    public function test_users_redirect_to_role_specific_home_after_login(): void
    {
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

        $this->post('/logout');

        $this->post('/login', [
            'identity' => 'budi.rpl@smk.sch.id',
            'password' => 'password',
        ])->assertRedirect(route('pelaporan'));
    }

    public function test_role_based_access_control_enforces_403_for_unauthorized_roles(): void
    {
        $pelapor = User::query()->where('email', 'budi.rpl@smk.sch.id')->firstOrFail();

        $this->actingAs($pelapor)->get('/pengaturan')->assertForbidden();
        $this->actingAs($pelapor)->get('/aset')->assertForbidden();
        $this->actingAs($pelapor)->get('/pelaporan')->assertOk();
        $this->actingAs($pelapor)->get('/denah')->assertOk();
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

        $this->getJson(route('scan.lookup', ['code' => 'RPL1']))
            ->assertOk()
            ->assertJson([
                'found' => true,
                'type' => 'room',
                'code' => 'RPL1',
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

    public function test_damage_ticket_reporting_assignment_and_technician_completion_flow(): void
    {
        $pelapor = User::query()->where('email', 'budi.rpl@smk.sch.id')->firstOrFail();
        $operator = User::query()->where('email', 'operator.tu@smk.sch.id')->firstOrFail();
        $teknisi = User::query()->where('email', 'teknisi@smk.sch.id')->firstOrFail();
        $asset = Asset::query()->where('inventory_code', 'AST-RPL-0042')->firstOrFail();

        $this->actingAs($pelapor)->post(route('perbaikan.store'), [
            'room_id' => $asset->room_id,
            'asset_id' => $asset->id,
            'urgency' => 'tinggi',
            'title' => 'Lampu Proyektor Redup',
            'description' => 'Tampilan proyektor redup saat siang hari.',
        ])->assertRedirect();

        $ticket = DamageTicket::query()->where('title', 'Lampu Proyektor Redup')->firstOrFail();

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

        $this->get(route('laporan.pdf', ['type' => 'kib']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->get(route('laporan.excel', ['type' => 'dir']))
            ->assertOk();

        $this->get(route('aset.cetak-qr', ['download' => 'pdf']))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_settings_audit_log_and_profile_pages_work(): void
    {
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $this->actingAs($waka);

        $this->get(route('pengaturan.index'))->assertOk();
        $this->get(route('audit-log'))->assertOk();
        $this->get(route('profil'))->assertOk();

        $this->put(route('profil.update'), [
            'name' => 'Arfan Pratama, S.T',
            'email' => 'waka.sarpras@smk.sch.id',
            'phone' => '081226001099',
        ])->assertRedirect();

        $this->assertDatabaseHas('users', [
            'id' => $waka->id,
            'name' => 'Arfan Pratama, S.T',
        ]);
    }
}
