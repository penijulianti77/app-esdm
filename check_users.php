<?php
// Quick test script to check users in database

require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;

$users = User::all();

echo "=== USERS IN DATABASE ===\n\n";
foreach ($users as $user) {
    echo "ID: {$user->id}\n";
    echo "Name: {$user->name}\n";
    echo "Email: {$user->email}\n";
    echo "Email Verified: " . ($user->email_verified_at ? 'YES' : 'NO') . "\n";
    echo "---\n\n";
}

echo "\n=== TEST LOGIN CREDENTIALS ===\n\n";
$testAccounts = [
    'admin1@esdm.gov.id',
    'admin2@esdm.gov.id',
    'admin3@esdm.gov.id',
    'pembimbing@esdm.gov.id',
    'mahasiswa@esdm.gov.id',
];

foreach ($testAccounts as $email) {
    $user = User::where('email', $email)->first();
    if ($user) {
        echo "$email: EXISTS (Password: password)\n";
        // Test password
        if (\Illuminate\Support\Facades\Hash::check('password', $user->password)) {
            echo "  ✓ Password is correct\n";
        } else {
            echo "  ✗ Password is INCORRECT\n";
        }
    } else {
        echo "$email: NOT FOUND\n";
    }
}
