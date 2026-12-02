<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        $permissions = [
            'dashboard.view',
            'lokasi.manage',
            'aset.manage',
            'monitoring.manage',
            'perbaikan.manage',
            'teknisi.work',
            'anggaran.propose',
            'anggaran.decide',
            'laporan.export',
            'pengaturan.manage',
            'pelaporan.create',
        ];

        foreach ($permissions as $permission) {
            Permission::query()->firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        $roleMap = [
            'waka_sarpras' => $permissions,
            'operator_sarpras' => [
                'dashboard.view',
                'lokasi.manage',
                'aset.manage',
                'monitoring.manage',
                'perbaikan.manage',
                'anggaran.propose',
                'laporan.export',
                'pelaporan.create',
            ],
            'teknisi' => [
                'teknisi.work',
                'pelaporan.create',
            ],
            'kepala_sekolah' => [
                'dashboard.view',
                'anggaran.decide',
                'laporan.export',
            ],
            'pelapor' => [
                'pelaporan.create',
            ],
        ];

        foreach ($roleMap as $roleName => $rolePermissions) {
            $role = Role::query()->firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($rolePermissions);
        }
    }
}
