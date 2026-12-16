<?php

namespace Tests\Feature;

use App\Exports\SarprasReportExport;
use App\Models\Asset;
use App\Models\BudgetProposal;
use App\Models\DamageTicket;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\AssetAndOperationalSeeder;
use Database\Seeders\MasterDataSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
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

    public function test_deactivated_user_is_immediately_logged_out_on_authenticated_and_public_routes(): void
    {
        $operator = User::query()->where('email', 'operator.tu@smk.sch.id')->firstOrFail();
        $asset = Asset::query()->firstOrFail();

        $operator->update(['is_active' => false]);

        $this->actingAs($operator)
            ->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('identity');

        $this->assertGuest();

        $this->actingAs($operator)
            ->get(route('aset.show', $asset))
            ->assertRedirect(route('login'));

        $this->assertGuest();

        $this->actingAs($operator)
            ->getJson(route('scan.lookup', ['code' => $asset->inventory_code]))
            ->assertForbidden();
    }

    public function test_teknisi_and_kepala_sekolah_have_scoped_asset_detail_access(): void
    {
        $asset = Asset::query()->where('inventory_code', 'AST-RPL-0042')->firstOrFail();
        $teknisi = User::query()->where('email', 'teknisi@smk.sch.id')->firstOrFail();
        $kepsek = User::query()->where('email', 'kepsek@smk.sch.id')->firstOrFail();

        $unassignedTicket = DamageTicket::query()->create([
            'reporter_name' => 'Pelapor Rahasia',
            'room_id' => $asset->room_id,
            'asset_id' => $asset->id,
            'title' => 'Tiket Tidak Ditugaskan ke Teknisi',
            'description' => 'Masalah belum ditugaskan.',
            'urgency' => 'sedang',
            'status' => 'dilaporkan',
        ]);

        // Teknisi cannot see acquisition cost or unassigned damage tickets on /aset/{asset}
        $this->actingAs($teknisi)
            ->get(route('aset.show', $asset))
            ->assertOk()
            ->assertDontSee('7.250.000')
            ->assertDontSee($unassignedTicket->title)
            ->assertDontSee('Pelapor Rahasia');

        // Kepala Sekolah sees acquisition cost read-only without admin action buttons or forbidden ticket links
        $this->actingAs($kepsek)
            ->get(route('aset.show', $asset))
            ->assertOk()
            ->assertSee('7.250.000')
            ->assertDontSee('modalMutasiDetail')
            ->assertDontSee(route('perbaikan.show', $unassignedTicket));
    }

    public function test_budget_proposal_cannot_be_tampered_after_approval_or_realization(): void
    {
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $operator = User::query()->where('email', 'operator.tu@smk.sch.id')->firstOrFail();
        $kepsek = User::query()->where('email', 'kepsek@smk.sch.id')->firstOrFail();

        $this->actingAs($operator)->post(route('anggaran.store'), [
            'proposal_type' => 'pengadaan_baru',
            'priority' => 'P1',
            'title' => 'Pengadaan Switch Lab',
            'volume' => 2,
            'estimated_total_cost' => 4000000,
            'planned_funding_source' => 'bos',
        ])->assertRedirect(route('anggaran.index'));

        $proposal = BudgetProposal::query()->where('title', 'Pengadaan Switch Lab')->firstOrFail();

        $this->actingAs($kepsek)->post(route('anggaran.decide', $proposal), [
            'status' => 'disetujui',
            'approved_amount' => 4000000,
        ])->assertRedirect();

        // Operator cannot edit or delete after Principal approved it
        $this->actingAs($operator)->put(route('anggaran.update', $proposal), [
            'proposal_type' => 'pengadaan_baru',
            'priority' => 'P1',
            'title' => 'Judul Diubah Diam-diam',
            'volume' => 10,
            'estimated_total_cost' => 99000000,
            'planned_funding_source' => 'bos',
        ])->assertSessionHas('error');

        $this->actingAs($operator)->delete(route('anggaran.destroy', $proposal))
            ->assertSessionHas('error');

        $proposal->refresh();
        $this->assertSame('Pengadaan Switch Lab', $proposal->title);
        $this->assertNull($proposal->deleted_at);

        // Waka realizes the approved proposal
        $this->actingAs($waka)->post(route('anggaran.realize', $proposal))->assertRedirect();
        $this->assertSame('direalisasikan', $proposal->fresh()->status);

        // Kepala Sekolah cannot change a realized proposal back to ditolak
        $this->actingAs($kepsek)->post(route('anggaran.decide', $proposal), [
            'status' => 'ditolak',
        ])->assertSessionHas('error');

        $this->assertSame('direalisasikan', $proposal->fresh()->status);
    }

    public function test_maintenance_manage_rejects_invalid_or_non_technician_assignee(): void
    {
        $operator = User::query()->where('email', 'operator.tu@smk.sch.id')->firstOrFail();
        $kepsek = User::query()->where('email', 'kepsek@smk.sch.id')->firstOrFail();
        $teknisi = User::query()->where('email', 'teknisi@smk.sch.id')->firstOrFail();
        $ticket = DamageTicket::query()->firstOrFail();

        // Non-technician role rejected
        $this->actingAs($operator)->post(route('perbaikan.manage', $ticket), [
            'status' => 'dalam_perbaikan',
            'assignee' => 'tech:'.$kepsek->id,
        ])->assertSessionHasErrors('assignee');

        // Empty vendor name rejected
        $this->actingAs($operator)->post(route('perbaikan.manage', $ticket), [
            'status' => 'dalam_perbaikan',
            'assignee' => 'vendor:   ',
        ])->assertSessionHasErrors('assignee');

        // Arbitrary malformed assignee rejected
        $this->actingAs($operator)->post(route('perbaikan.manage', $ticket), [
            'status' => 'dalam_perbaikan',
            'assignee' => 'arbitrary-string',
        ])->assertSessionHasErrors('assignee');

        // Inactive technician rejected
        $teknisi->update(['is_active' => false]);
        $this->actingAs($operator)->post(route('perbaikan.manage', $ticket), [
            'status' => 'dalam_perbaikan',
            'assignee' => 'tech:'.$teknisi->id,
        ])->assertSessionHasErrors('assignee');
    }

    public function test_public_report_rejects_forged_target_selection_and_unauthorized_redirect(): void
    {
        $room = Room::query()->where('is_active', true)->firstOrFail();

        // Forged non-existent room in target_selection returns validation error, not 500
        $this->post(route('pelaporan.store'), [
            'reporter_name' => 'Pelapor Uji',
            'target_selection' => 'room:999999',
            'urgency' => 'sedang',
            'title' => 'Tes Forged Room',
            'description' => 'Pengujian validasi target_selection.',
        ])->assertSessionHasErrors('room_id');

        // Guest cannot force redirect to admin route /perbaikan
        $response = $this->post(route('pelaporan.store'), [
            'reporter_name' => 'Pelapor Uji',
            'room_id' => $room->id,
            'urgency' => 'sedang',
            'title' => 'Tes Redirect Guest',
            'description' => 'Pengujian redirect publik.',
            'redirect_to' => 'perbaikan.index',
        ]);

        $response->assertRedirect();
        $this->assertStringContainsString('/tiket', (string) $response->headers->get('Location'));
    }

    public function test_invalid_role_or_date_filters_in_settings_and_audit_log_return_200(): void
    {
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $this->actingAs($waka);

        $this->get(route('pengaturan.index', ['role' => 'nonexistent_role']))->assertOk();
        $this->get(route('audit-log', ['role' => 'nonexistent_role', 'date' => 'not-a-date']))->assertOk();
    }

    public function test_excel_export_neutralizes_spreadsheet_formula_injection(): void
    {
        $export = new SarprasReportExport(
            collect([
                ['=SUM(A1:A10)', '+1+1', '@SUM(A1:A5)', '-2+3', '-', 'Normal Text', 150000],
            ]),
            ['=Header', 'Normal'],
            'Laporan: [KIB]*?',
        );

        $rows = $export->collection();
        $this->assertSame("'=SUM(A1:A10)", $rows[0][0]);
        $this->assertSame("'+1+1", $rows[0][1]);
        $this->assertSame("'@SUM(A1:A5)", $rows[0][2]);
        $this->assertSame("'-2+3", $rows[0][3]);
        $this->assertSame('-', $rows[0][4]);
        $this->assertSame('Normal Text', $rows[0][5]);
        $this->assertSame(150000, $rows[0][6]);
        $this->assertSame("'=Header", $export->headings()[0]);
        $this->assertDoesNotMatchRegularExpression('/[\\\\\/\?\*\[\]:]/', $export->title());
    }

    public function test_security_headers_and_authenticated_no_store_cache_control(): void
    {
        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();

        $response = $this->actingAs($waka)->get(route('dashboard'));
        $response->assertOk()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin')
            ->assertHeader('Cross-Origin-Resource-Policy', 'same-origin')
            ->assertHeader('Pragma', 'no-cache');

        $cacheControl = (string) $response->headers->get('Cache-Control');
        $this->assertStringContainsString('no-store', $cacheControl);
        $this->assertStringContainsString('private', $cacheControl);
        $this->assertFalse($response->headers->has('X-Powered-By'));
    }

    public function test_password_update_rotates_remember_token_and_rate_limits(): void
    {
        $operator = User::query()->where('email', 'operator.tu@smk.sch.id')->firstOrFail();
        $initialToken = Str::random(60);
        $operator->forceFill(['remember_token' => $initialToken])->save();

        $this->actingAs($operator)->put(route('profil.password'), [
            'current_password' => 'password',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertNotSame($initialToken, $operator->fresh()->remember_token);

        // Next 4 wrong attempts consume remaining quota, 6th hits throttle:password-update
        for ($i = 0; $i < 4; $i++) {
            $this->actingAs($operator)->put(route('profil.password'), [
                'current_password' => 'wrong',
                'password' => 'anotherpass123',
                'password_confirmation' => 'anotherpass123',
            ])->assertSessionHasErrors('current_password');
        }

        $this->actingAs($operator)->put(route('profil.password'), [
            'current_password' => 'newpassword123',
            'password' => 'anotherpass456',
            'password_confirmation' => 'anotherpass456',
        ])->assertSessionHasErrors('current_password');
    }

    public function test_login_rate_limiter_blocks_ip_wide_password_spraying(): void
    {
        for ($i = 1; $i <= 20; $i++) {
            $this->post('/login', [
                'identity' => "spray{$i}@smk.sch.id",
                'password' => 'wrong-password',
            ])->assertSessionHasErrors('identity');
        }

        // 21st attempt from same IP even with valid credentials is blocked by IP spray limit
        $this->post('/login', [
            'identity' => 'waka.sarpras@smk.sch.id',
            'password' => 'password',
        ])->assertSessionHasErrors('identity');

        $this->assertGuest();
    }

    public function test_all_custom_error_pages_400_to_5xx_render_cleanly_without_info_leak(): void
    {
        $codes = [
            '400', '401', '402', '403', '404', '405', '408', '413', '419', '422', '429', '4xx',
            '500', '501', '502', '503', '504', '5xx',
        ];

        foreach ($codes as $code) {
            $html = view('errors.'.$code)->render();
            $this->assertStringContainsString('E-Sarpras', $html);
            $this->assertStringNotContainsString('Stack trace', $html);
            $this->assertStringNotContainsString('vendor/laravel', $html);
        }
    }

    public function test_owasp_headers_apply_globally_on_404_405_and_login_pages(): void
    {
        $notFound = $this->get('/halaman-yang-tidak-pernah-ada-404');
        $notFound->assertNotFound()
            ->assertSee('Halaman Tidak Ditemukan')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff')
            ->assertHeader('X-DNS-Prefetch-Control', 'off')
            ->assertHeader('X-Download-Options', 'noopen')
            ->assertHeader('Cross-Origin-Opener-Policy', 'same-origin')
            ->assertHeader('Cross-Origin-Resource-Policy', 'same-origin')
            ->assertHeader('Pragma', 'no-cache');
        $this->assertStringContainsString('no-store', (string) $notFound->headers->get('Cache-Control'));

        $methodNotAllowed = $this->delete('/login');
        $methodNotAllowed->assertStatus(405)
            ->assertSee('Metode Tidak Diizinkan')
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $loginPage = $this->get('/login');
        $loginPage->assertOk()
            ->assertHeader('Pragma', 'no-cache');
        $this->assertStringContainsString('no-store', (string) $loginPage->headers->get('Cache-Control'));
    }

    public function test_simas_lookup_and_navbar_caches_work_with_serializable_classes_disabled(): void
    {
        $this->assertFalse(config('cache.serializable_classes'));

        // Switch to file cache driver to exercise actual PHP serialize/unserialize with allowed_classes=false
        config(['cache.default' => 'file']);
        \App\Support\SimasLookup::flush();

        $rooms = \App\Support\SimasLookup::activeRooms(withBuilding: true, withAssetCount: true);
        $this->assertNotEmpty($rooms);
        $this->assertNotNull($rooms->first()->building);
        $this->assertIsInt($rooms->first()->assets_count);

        // Second hit reads from file cache (deserialized) and still hydrates real Room & Building models
        $roomsCached = \App\Support\SimasLookup::activeRooms(withBuilding: true, withAssetCount: true);
        $this->assertInstanceOf(Room::class, $roomsCached->first());
        $this->assertInstanceOf(\App\Models\Building::class, $roomsCached->first()->building);

        $assets = \App\Support\SimasLookup::assetOptions();
        $assetsCached = \App\Support\SimasLookup::assetOptions();
        $this->assertInstanceOf(Asset::class, $assetsCached->first());
        $this->assertSame($assets->count(), $assetsCached->count());

        $waka = User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail();
        $counts = \App\Http\Controllers\NotificationController::navbarCountsFor($waka);
        $this->assertArrayHasKey('unread', $counts);
        $this->assertArrayHasKey('incoming_reports', $counts);

        \App\Support\SimasLookup::flush();
    }

    public function test_forgot_and_reset_password_endpoints_are_removed_and_hardened(): void
    {
        $this->get('/forgot-password')
            ->assertNotFound()
            ->assertHeader('X-Frame-Options', 'SAMEORIGIN')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $this->post('/forgot-password', ['email' => 'waka.sarpras@smk.sch.id'])
            ->assertNotFound();

        $this->get('/reset-password')
            ->assertNotFound();

        $this->get('/reset-password/fake-token-123')
            ->assertNotFound();

        $this->post('/reset-password', [
            'token' => 'fake-token-123',
            'email' => 'waka.sarpras@smk.sch.id',
            'password' => 'NewPassword123',
            'password_confirmation' => 'NewPassword123',
        ])->assertNotFound();

        $this->get('/login')
            ->assertOk()
            ->assertDontSee('Lupa sandi?')
            ->assertDontSee('/forgot-password')
            ->assertDontSee('name="remember" value="1" checked', false);
    }

    public function test_admin_password_reset_immediately_invalidates_active_user_session(): void
    {
        $operator = User::query()->where('email', 'operator.tu@smk.sch.id')->firstOrFail();

        $this->post('/login', [
            'identity' => $operator->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->get(route('dashboard'))->assertOk();

        // Simulate Waka Sarpras resetting the user's password
        $operator->update(['password' => 'ResetByAdmin123']);

        // Clear in-memory guard cache so the next request re-hydrates user from DB like a real HTTP request
        auth()->forgetGuards();

        // Existing session is immediately revoked on the very next request
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('identity');

        $this->assertGuest();
    }
}
