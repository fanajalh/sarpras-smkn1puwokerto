<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\BudgetProposal;
use App\Models\Building;
use App\Models\DamageTicket;
use App\Models\Room;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_database_seeder_only_creates_the_four_core_accounts_and_roles(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(4, User::query()->count());
        $this->assertTrue(User::query()->where('email', 'waka.sarpras@smk.sch.id')->firstOrFail()->hasRole('waka_sarpras'));
        $this->assertTrue(User::query()->where('email', 'operator.tu@smk.sch.id')->firstOrFail()->hasRole('operator_sarpras'));
        $this->assertTrue(User::query()->where('email', 'teknisi@smk.sch.id')->firstOrFail()->hasRole('teknisi'));
        $this->assertTrue(User::query()->where('email', 'kepsek@smk.sch.id')->firstOrFail()->hasRole('kepala_sekolah'));

        // Zero dummy operational or location records created
        $this->assertSame(0, Building::query()->count());
        $this->assertSame(0, Room::query()->count());
        $this->assertSame(0, Asset::query()->count());
        $this->assertSame(0, DamageTicket::query()->count());
        $this->assertSame(0, BudgetProposal::query()->count());
    }
}
