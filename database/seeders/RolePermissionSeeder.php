<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Daftar Roles
        $roles = [
            ['name' => 'admin_eselon1', 'display_name' => 'Admin Eselon 1'],
            ['name' => 'admin_eselon2', 'display_name' => 'Admin Eselon 2'],
            ['name' => 'admin_eselon3', 'display_name' => 'Admin Eselon 3'],
            ['name' => 'pembimbing', 'display_name' => 'Pembimbing'],
            ['name' => 'mahasiswa', 'display_name' => 'Mahasiswa'],
            ['name' => 'pegawai', 'display_name' => 'Pegawai'],
        ];

        // Insert roles
        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(
                ['name' => $role['name']],
                $role
            );
        }

        // Daftar Permissions
        $permissions = [
            // Lowongan Permissions
            ['name' => 'lowongan.view', 'display_name' => 'Lihat Lowongan'],
            ['name' => 'lowongan.create', 'display_name' => 'Buat Lowongan'],
            ['name' => 'lowongan.edit', 'display_name' => 'Edit Lowongan'],
            ['name' => 'lowongan.delete', 'display_name' => 'Hapus Lowongan'],
            ['name' => 'lowongan.verify', 'display_name' => 'Verifikasi Lowongan'],
            ['name' => 'lowongan.approve', 'display_name' => 'Approve Lowongan'],

            // Pendaftaran Permissions
            ['name' => 'pendaftaran.view', 'display_name' => 'Lihat Pendaftaran'],
            ['name' => 'pendaftaran.create', 'display_name' => 'Buat Pendaftaran'],
            ['name' => 'pendaftaran.edit', 'display_name' => 'Edit Pendaftaran'],
            ['name' => 'pendaftaran.delete', 'display_name' => 'Hapus Pendaftaran'],
            ['name' => 'pendaftaran.approve', 'display_name' => 'Approve Pendaftaran'],

            // Peserta Aktif Permissions
            ['name' => 'peserta_aktif.view', 'display_name' => 'Lihat Peserta Aktif'],
            ['name' => 'peserta_aktif.activate', 'display_name' => 'Aktivasi Peserta'],
            ['name' => 'peserta_aktif.evaluate', 'display_name' => 'Evaluasi Peserta'],
            ['name' => 'peserta_aktif.complete', 'display_name' => 'Selesaikan Peserta'],

            // Mahasiswa Permissions
            ['name' => 'mahasiswa.view', 'display_name' => 'Lihat Mahasiswa'],
            ['name' => 'mahasiswa.create', 'display_name' => 'Buat Data Mahasiswa'],
            ['name' => 'mahasiswa.edit', 'display_name' => 'Edit Data Mahasiswa'],

            // Organisasi Permissions
            ['name' => 'organisasi.view', 'display_name' => 'Lihat Struktur Organisasi'],
            ['name' => 'organisasi.manage', 'display_name' => 'Kelola Organisasi'],

            // Dashboard & Report
            ['name' => 'dashboard.view', 'display_name' => 'Lihat Dashboard'],
            ['name' => 'report.view', 'display_name' => 'Lihat Laporan'],
            ['name' => 'report.export', 'display_name' => 'Export Laporan'],
        ];

        // Insert permissions
        foreach ($permissions as $permission) {
            DB::table('permissions')->updateOrInsert(
                ['name' => $permission['name']],
                $permission
            );
        }

        // Assign permissions to roles
        $this->assignPermissions();
    }

    private function assignPermissions()
    {
        $rolePermissions = [
            'admin_eselon1' => [
                'lowongan.view',
                'pendaftaran.view',
                'peserta_aktif.view',
                'mahasiswa.view',
                'organisasi.view',
                'dashboard.view',
                'report.view',
                'report.export',
            ],
            'admin_eselon2' => [
                'lowongan.view',
                'lowongan.approve',
                'pendaftaran.view',
                'peserta_aktif.view',
                'peserta_aktif.activate',
                'mahasiswa.view',
                'dashboard.view',
                'report.view',
                'report.export',
            ],
            'admin_eselon3' => [
                'lowongan.view',
                'lowongan.create',
                'lowongan.edit',
                'lowongan.delete',
                'lowongan.verify',
                'pendaftaran.view',
                'pendaftaran.approve',
                'peserta_aktif.view',
                'mahasiswa.view',
                'dashboard.view',
                'report.view',
            ],
            'pembimbing' => [
                'peserta_aktif.view',
                'peserta_aktif.evaluate',
                'dashboard.view',
            ],
            'mahasiswa' => [
                'lowongan.view',
                'pendaftaran.create',
                'pendaftaran.view',
                'dashboard.view',
            ],
            'pegawai' => [
                'dashboard.view',
            ],
        ];

        foreach ($rolePermissions as $roleName => $permissions) {
            $role = DB::table('roles')->where('name', $roleName)->first();
            if ($role) {
                foreach ($permissions as $permission) {
                    $perm = DB::table('permissions')->where('name', $permission)->first();
                    if ($perm) {
                        DB::table('role_has_permissions')->updateOrInsert(
                            [
                                'role_id' => $role->id,
                                'permission_id' => $perm->id,
                            ]
                        );
                    }
                }
            }
        }
    }
}
