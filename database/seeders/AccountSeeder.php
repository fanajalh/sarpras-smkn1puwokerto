<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\SimasLookup;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AccountSeeder extends Seeder
{
    /**
     * Seed only the 4 core E-Sarpras accounts and their roles (without dummy operational data).
     */
    public function run(): void
    {
        $this->call(RolePermissionSeeder::class);

        $accounts = [
            [
                'name' => 'Arfan Pratama',
                'email' => 'waka.sarpras@smk.sch.id',
                'username' => 'waka.sarpras',
                'nip' => '198504122010011001',
                'phone' => '081226001001',
                'role' => 'waka_sarpras',
            ],
            [
                'name' => 'Rina Kusuma',
                'email' => 'operator.tu@smk.sch.id',
                'username' => 'operator.tu',
                'nip' => '199008152015022002',
                'phone' => '081226001002',
                'role' => 'operator_sarpras',
            ],
            [
                'name' => 'Hendra Teknisi',
                'email' => 'teknisi@smk.sch.id',
                'username' => 'teknisi.hendra',
                'nip' => '199203202018011003',
                'phone' => '081226001003',
                'role' => 'teknisi',
            ],
            [
                'name' => 'Drs. Hanif Saeful',
                'email' => 'kepsek@smk.sch.id',
                'username' => 'kepsek.hanif',
                'nip' => '196911051994031004',
                'phone' => '081226001004',
                'role' => 'kepala_sekolah',
            ],
        ];

        foreach ($accounts as $account) {
            $role = $account['role'];
            unset($account['role']);

            $user = User::query()->firstOrCreate(
                ['email' => $account['email']],
                array_merge($account, [
                    'password' => Hash::make('password'),
                    'email_verified_at' => now(),
                    'is_active' => true,
                ]),
            );

            if (! $user->hasRole($role)) {
                $user->syncRoles([$role]);
            }
        }

        SimasLookup::flush();
    }
}
