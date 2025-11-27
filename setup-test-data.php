#!/usr/bin/env php
<?php

/**
 * Quick Setup Script - Create Test Data for Dashboard Testing
 * 
 * Usage: php artisan tinker < setup-test-data.php
 * Or run commands manually in tinker
 */

// Create Eselon 1
$eselon1 = \App\Models\Eselon1::firstOrCreate([
    'kode_badan' => 'BG',
], [
    'nama' => 'Badan Geologi',
    'kepala_badan' => 'Dr. Test',
    'alamat' => 'Jl. Test No. 1',
    'no_telp' => '021-8234567',
    'email' => 'info@esdm.gov.id',
]);

echo "✅ Eselon1 created: {$eselon1->nama}\n";

// Create Eselon 2
$eselon2 = \App\Models\Eselon2::firstOrCreate([
    'nama' => 'Unit 1',
    'eselon1_id' => $eselon1->id,
], [
    'kepala_unit' => 'Head Unit',
    'alamat' => 'Jl. Test Unit',
    'no_telp' => '021-8234568',
    'email' => 'unit@esdm.gov.id',
]);

echo "✅ Eselon2 created: {$eselon2->nama}\n";

// Create Eselon 3
$eselon3 = \App\Models\Eselon3::firstOrCreate([
    'nama' => 'Bidang 1',
    'eselon2_id' => $eselon2->id,
], [
    'kepala_bidang' => 'Head Bidang',
    'alamat' => 'Jl. Test Bidang',
    'no_telp' => '021-8234569',
    'email' => 'bidang@esdm.gov.id',
]);

echo "✅ Eselon3 created: {$eselon3->nama}\n";

// Create Test Users and their Profiles

// 1. Admin Eselon 1
$userAdmin1 = \App\Models\User::firstOrCreate(
    ['email' => 'admin1@esdm.gov.id'],
    [
        'name' => 'Admin Eselon 1',
        'email_verified_at' => now(),
        'password' => bcrypt('password'),
    ]
);

$pegAdmin1 = \App\Models\Pegawai::firstOrCreate(
    ['nip' => '198501011985031001'],
    [
        'nama' => 'Admin Eselon 1',
        'email' => 'admin1@esdm.gov.id',
        'eselon1_id' => $eselon1->id,
        'role' => 'admin_eselon1',
        'status' => 'aktif',
        'user_id' => $userAdmin1->id,
    ]
);

echo "✅ User created: Admin Eselon 1 ({$userAdmin1->email})\n";

// 2. Admin Eselon 2
$userAdmin2 = \App\Models\User::firstOrCreate(
    ['email' => 'admin2@esdm.gov.id'],
    [
        'name' => 'Admin Eselon 2',
        'email_verified_at' => now(),
        'password' => bcrypt('password'),
    ]
);

$pegAdmin2 = \App\Models\Pegawai::firstOrCreate(
    ['nip' => '198602021986032001'],
    [
        'nama' => 'Admin Eselon 2',
        'email' => 'admin2@esdm.gov.id',
        'eselon1_id' => $eselon1->id,
        'eselon2_id' => $eselon2->id,
        'role' => 'admin_eselon2',
        'status' => 'aktif',
        'user_id' => $userAdmin2->id,
    ]
);

echo "✅ User created: Admin Eselon 2 ({$userAdmin2->email})\n";

// 3. Admin Eselon 3
$userAdmin3 = \App\Models\User::firstOrCreate(
    ['email' => 'admin3@esdm.gov.id'],
    [
        'name' => 'Admin Eselon 3',
        'email_verified_at' => now(),
        'password' => bcrypt('password'),
    ]
);

$pegAdmin3 = \App\Models\Pegawai::firstOrCreate(
    ['nip' => '198703031987033001'],
    [
        'nama' => 'Admin Eselon 3',
        'email' => 'admin3@esdm.gov.id',
        'eselon1_id' => $eselon1->id,
        'eselon2_id' => $eselon2->id,
        'eselon3_id' => $eselon3->id,
        'role' => 'admin_eselon3',
        'status' => 'aktif',
        'user_id' => $userAdmin3->id,
    ]
);

echo "✅ User created: Admin Eselon 3 ({$userAdmin3->email})\n";

// 4. Pembimbing
$userPembimbing = \App\Models\User::firstOrCreate(
    ['email' => 'pembimbing@esdm.gov.id'],
    [
        'name' => 'Pembimbing Test',
        'email_verified_at' => now(),
        'password' => bcrypt('password'),
    ]
);

$pegPembimbing = \App\Models\Pegawai::firstOrCreate(
    ['nip' => '198804041988034001'],
    [
        'nama' => 'Pembimbing Test',
        'email' => 'pembimbing@esdm.gov.id',
        'eselon1_id' => $eselon1->id,
        'eselon2_id' => $eselon2->id,
        'eselon3_id' => $eselon3->id,
        'role' => 'pembimbing',
        'status' => 'aktif',
        'user_id' => $userPembimbing->id,
    ]
);

echo "✅ User created: Pembimbing ({$userPembimbing->email})\n";

// 5. Mahasiswa
$userMahasiswa = \App\Models\User::firstOrCreate(
    ['email' => 'mahasiswa@university.ac.id'],
    [
        'name' => 'Mahasiswa Test',
        'email_verified_at' => now(),
        'password' => bcrypt('password'),
    ]
);

$mahasiswa = \App\Models\Mahasiswa::firstOrCreate(
    ['nim' => '123456789'],
    [
        'nama' => 'Mahasiswa Test',
        'email' => 'mahasiswa@university.ac.id',
        'institusi_asal' => 'Test University',
        'jurusan' => 'Computer Science',
        'no_telp' => '081234567890',
        'alamat' => 'Test Address',
        'status' => 'aktif',
        'user_id' => $userMahasiswa->id,
    ]
);

echo "✅ User created: Mahasiswa ({$userMahasiswa->email})\n";

echo "\n✅ All test data created successfully!\n\n";
echo "Test Accounts:\n";
echo "- Admin Eselon 1: admin1@esdm.gov.id (password: password)\n";
echo "- Admin Eselon 2: admin2@esdm.gov.id (password: password)\n";
echo "- Admin Eselon 3: admin3@esdm.gov.id (password: password)\n";
echo "- Pembimbing: pembimbing@esdm.gov.id (password: password)\n";
echo "- Mahasiswa: mahasiswa@university.ac.id (password: password)\n";
?>
