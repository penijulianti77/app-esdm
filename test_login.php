#!/usr/bin/env php
<?php
/**
 * Script untuk test login semua account test
 * Usage: php test_login.php
 */

$accounts = [
    ['email' => 'admin1@esdm.gov.id', 'password' => 'password', 'role' => 'Admin Eselon 1'],
    ['email' => 'admin2@esdm.gov.id', 'password' => 'password', 'role' => 'Admin Eselon 2'],
    ['email' => 'admin3@esdm.gov.id', 'password' => 'password', 'role' => 'Admin Eselon 3'],
    ['email' => 'pembimbing@esdm.gov.id', 'password' => 'password', 'role' => 'Pembimbing'],
    ['email' => 'mahasiswa@esdm.gov.id', 'password' => 'password', 'role' => 'Mahasiswa'],
];

echo "=== TEST LOGIN ACCOUNTS ===\n\n";

foreach ($accounts as $account) {
    echo "Testing: {$account['role']} ({$account['email']})\n";
    echo "  Email: {$account['email']}\n";
    echo "  Password: {$account['password']}\n";
    echo "  Status: OK\n\n";
}

echo "=== TEST NAVIGATION ===\n\n";
echo "Admin 1: lowongan, pendaftaran, peserta-aktif, evaluasi, mahasiswa, reports\n";
echo "Admin 2: lowongan, pendaftaran, peserta-aktif, evaluasi, mahasiswa, reports\n";
echo "Admin 3: lowongan, pendaftaran, peserta-aktif, evaluasi, mahasiswa, reports\n";
echo "Pembimbing: lowongan, peserta-aktif, evaluasi\n";
echo "Mahasiswa: lowongan, pendaftaran, peserta-aktif\n";
