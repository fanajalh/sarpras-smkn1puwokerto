<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Building;
use App\Models\Category;
use App\Models\DamageTicket;
use App\Models\Department;
use App\Models\Room;
use App\Models\Setting;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BugfixAuditRegressionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Start from a clean database with only the 4 core accounts (same state as fresh deploy / cleared data)
        $this->seed(DatabaseSeeder::class);
    }

    public function test_empty_state_dashboards_and_locations_show_accurate_zero_metrics(): void
    {
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $kepsek = User::query()->where('email', 'kepsek@smk.sch.id')->firstOrFail();

        // Bug #1: Dashboard admin must NOT show hardcoded 55.0 Jt when settings/data are empty
        $this->actingAs($waka)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertDontSee('55,0 Jt')
            ->assertDontSee('Atur Plafon')
            ->assertSee('Rp 0')
            ->assertSee('Belum ada aset diinput')
            ->assertSee('Belum ada ruang aktif');

        // Bug #2: Master Lokasi with 0 buildings must NOT show 100% Terpetakan
        $this->actingAs($waka)
            ->get(route('lokasi.index'))
            ->assertOk()
            ->assertDontSee('Terpetakan')
            ->assertSee('Belum ada gedung')
            ->assertSee('Belum ada ruangan');

        // Bug #5: Principal dashboard with 0 assets must NOT show 100% kondisi baik
        $this->actingAs($kepsek)
            ->get(route('pimpinan.dashboard'))
            ->assertOk()
            ->assertDontSee('100%')
            ->assertSee('Belum Ada')
            ->assertSee('Aset belum diinputkan');

        // Setting plafon anggaran via Pengaturan updates dashboard accurately
        $this->actingAs($waka)
            ->post(route('pengaturan.update'), [
                'school_name' => 'SMK Negeri 1 Purwokerto',
                'school_npsn' => '20301928',
                'asset_code_prefix' => 'AST-SMK1-',
                'maintenance_budget_total' => 25000000,
            ])
            ->assertRedirect();

        $this->assertSame('25000000', Setting::getValue('maintenance_budget_total'));

        $this->actingAs($waka)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Rp 25,0 Jt');
    }

    public function test_denah_has_no_dummy_status_when_empty_and_syncs_real_room_and_asset_status(): void
    {
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();

        // Bug #3 & #4: Empty denah must NOT display hardcoded dummy statuses or PJ names
        $this->actingAs($waka)
            ->get(route('denah.index'))
            ->assertOk()
            ->assertSee('Belum ada data ruangan terdaftar di database.')
            ->assertSee('Belum Terdaftar')
            ->assertDontSee('data-status="Layak"', false)
            ->assertDontSee('data-pj="Kajur AKL"', false);

        // Sync official blueprint rooms -> rooms exist with status Belum Dicek (null) and 0 assets
        $this->actingAs($waka)
            ->post(route('lokasi.sinkron-denah'))
            ->assertRedirect();

        $this->assertSame(5, Building::query()->count());
        $rpl1 = Room::query()->where('code', 'RPL1')->firstOrFail();
        $this->assertNull($rpl1->last_feasibility_status);
        $this->assertNull($rpl1->last_feasibility_score);
        $this->assertSame(0, $rpl1->assets()->count());

        // Denah shows RPL1 as Belum Dicek (not Layak) when no checks and no assets exist
        $denahResp = $this->actingAs($waka)->get(route('denah.index'))->assertOk();
        $roomMap = $denahResp->viewData('roomMapData');
        $this->assertSame('belum_dicek', $roomMap['RPL1']['status_key']);
        $this->assertSame('Belum Dicek', $roomMap['RPL1']['status']);

        // Add a damaged asset to RPL1 -> denah status reflects real asset condition (Perhatian)
        $cat = Category::query()->create([
            'code' => 'KOMP',
            'name' => 'Komputer & IT',
            'kib_type' => 'KIB_B',
            'is_active' => true,
        ]);

        $asset = Asset::query()->create([
            'inventory_code' => 'AST-TEST-0001',
            'name' => 'PC Lab 01',
            'category_id' => $cat->id,
            'room_id' => $rpl1->id,
            'funding_source' => 'bos',
            'procurement_year' => 2026,
            'acquisition_cost' => 8000000,
            'initial_condition' => 'rusak_ringan',
            'current_condition' => 'rusak_ringan',
            'status' => 'aktif',
        ]);

        $denahAfterAsset = $this->actingAs($waka)->get(route('denah.index'))->assertOk();
        $roomMapAfterAsset = $denahAfterAsset->viewData('roomMapData');
        $this->assertSame('perlu_perhatian', $roomMapAfterAsset['RPL1']['status_key']);
        $this->assertSame('Perhatian', $roomMapAfterAsset['RPL1']['status']);

        // Deleting a room without assets from denah works cleanly
        $uks = Room::query()->where('code', 'UKS')->firstOrFail();
        $this->actingAs($waka)
            ->delete(route('lokasi.ruangan.destroy', $uks), ['redirect_to' => 'denah.index'])
            ->assertRedirect(route('denah.index'));

        $this->assertSoftDeleted('rooms', ['id' => $uks->id]);

        // Deleting a room with assets is still safely blocked
        $this->actingAs($waka)
            ->delete(route('lokasi.ruangan.destroy', $rpl1), ['redirect_to' => 'denah.index'])
            ->assertSessionHas('error');
        $this->assertNotSoftDeleted('rooms', ['id' => $rpl1->id]);
        $asset->delete();
    }

    public function test_departments_and_categories_full_crud_and_budget_empty_department_guard(): void
    {
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $operator = User::query()->where('email', 'operator.tu@smk.sch.id')->firstOrFail();

        // Submitting budget proposal with 0 departments returns validation error instead of 404 crash
        $this->actingAs($waka)
            ->post(route('anggaran.store'), [
                'proposal_type' => 'pengadaan_baru',
                'priority' => 'P1',
                'title' => 'Pengadaan Proyektor',
                'volume' => 1,
                'estimated_total_cost' => 5000000,
                'planned_funding_source' => 'bos',
            ])
            ->assertSessionHasErrors('department_id');

        // Bug #6 & #9: Create, update, and delete Department (Unit Kerja / Jurusan)
        $this->actingAs($operator)
            ->post(route('lokasi.department.store'), [
                'code' => 'rpl',
                'name' => 'Jurusan RPL',
                'type' => 'jurusan',
            ])
            ->assertRedirect();

        $dept = Department::query()->where('code', 'RPL')->firstOrFail();
        $this->assertSame('Jurusan RPL', $dept->name);

        // Department appears in Profile & Location dropdowns
        $this->actingAs($waka)
            ->get(route('profil'))
            ->assertOk()
            ->assertSee('RPL - Jurusan RPL');

        $this->actingAs($operator)
            ->put(route('lokasi.department.update', $dept), [
                'code' => 'RPL',
                'name' => 'Rekayasa Perangkat Lunak',
                'type' => 'jurusan',
            ])
            ->assertRedirect();
        $this->assertSame('Rekayasa Perangkat Lunak', $dept->fresh()->name);

        // Bug #7: Create Category via JSON (quick add from /aset/tambah), update, and delete
        $this->actingAs($operator)
            ->postJson(route('aset.kategori.store'), [
                'code' => 'elek',
                'name' => 'Elektronik',
                'kib_type' => 'KIB_B',
            ])
            ->assertCreated()
            ->assertJson([
                'code' => 'ELEK',
                'name' => 'Elektronik',
            ]);

        $category = Category::query()->where('code', 'ELEK')->firstOrFail();

        $this->actingAs($operator)
            ->get(route('aset.create'))
            ->assertOk()
            ->assertSee('Elektronik')
            ->assertSee('+ Tambah Kategori');

        $this->actingAs($operator)
            ->put(route('aset.kategori.update', $category), [
                'code' => 'ELEK',
                'name' => 'Peralatan Elektronik',
                'kib_type' => 'KIB_B',
            ])
            ->assertRedirect();
        $this->assertSame('Peralatan Elektronik', $category->fresh()->name);

        $this->actingAs($operator)
            ->delete(route('aset.kategori.destroy', $category))
            ->assertRedirect();
        $this->assertSoftDeleted('categories', ['id' => $category->id]);

        $this->actingAs($operator)
            ->delete(route('lokasi.department.destroy', $dept))
            ->assertRedirect();
        $this->assertSoftDeleted('departments', ['id' => $dept->id]);
    }

    public function test_public_and_technician_damage_report_with_photo_upload_works_cleanly(): void
    {
        Storage::fake('public');

        $building = Building::query()->create([
            'code' => 'GD-C',
            'name' => 'Gedung C',
            'floors_count' => 2,
            'is_active' => true,
        ]);
        $room = Room::query()->create([
            'building_id' => $building->id,
            'code' => 'RPL1',
            'name' => 'Lab RPL 1',
            'floor' => 1,
            'type' => 'lab',
            'is_active' => true,
        ]);

        // Bug #8: Guest submits report WITH multiple valid image attachments
        $response = $this->post(route('pelaporan.store'), [
            'reporter_name' => 'Siswa XI RPL 1',
            'reporter_unit' => 'XI RPL 1',
            'room_id' => $room->id,
            'urgency' => 'tinggi',
            'title' => 'AC Lab Bocor Parah',
            'description' => 'Air menetes di atas meja komputer baris depan.',
            'photos' => [
                UploadedFile::fake()->image('bukti-1.jpg', 800, 600),
                UploadedFile::fake()->image('bukti-2.png', 640, 480),
            ],
        ]);

        $response->assertRedirect();
        $ticket = DamageTicket::query()->where('title', 'AC Lab Bocor Parah')->firstOrFail();
        $this->assertCount(2, $ticket->photos);
        foreach ($ticket->photos as $photo) {
            Storage::disk('public')->assertExists($photo->file_path);
        }

        // Invalid non-image attachment produces clear Indonesian validation message
        $this->from(route('pelaporan'))
            ->post(route('pelaporan.store'), [
                'reporter_name' => 'Siswa XI RPL 1',
                'room_id' => $room->id,
                'urgency' => 'sedang',
                'title' => 'Tes File Salah',
                'description' => 'Mencoba upload dokumen bukan gambar.',
                'photos' => [
                    UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
                ],
            ])
            ->assertRedirect(route('pelaporan'))
            ->assertSessionHasErrors('photos.0');

        // Logged-in Teknisi visiting /pelaporan posts to pelaporan.store (NOT 403 perbaikan.store)
        $teknisi = User::query()->where('email', 'teknisi@smk.sch.id')->firstOrFail();
        $this->actingAs($teknisi)
            ->get(route('pelaporan'))
            ->assertOk()
            ->assertSee('action="'.route('pelaporan.store').'"', false);

        $this->actingAs($teknisi)
            ->post(route('pelaporan.store'), [
                'room_id' => $room->id,
                'urgency' => 'sedang',
                'title' => 'Stop Kontak Longgar',
                'description' => 'Ditemukan saat patroli teknisi.',
                'photos' => [
                    UploadedFile::fake()->image('temuan-teknisi.jpg', 640, 480),
                ],
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('damage_tickets', [
            'title' => 'Stop Kontak Longgar',
            'reporter_id' => $teknisi->id,
        ]);
    }
}
