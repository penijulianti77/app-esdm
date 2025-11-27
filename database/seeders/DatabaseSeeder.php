<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Eselon1;
use App\Models\Eselon2;
use App\Models\Eselon3;
use App\Models\Pegawai;
use App\Models\Mahasiswa;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create organizational structure
        $eselon1 = Eselon1::create([
            'nama' => 'Badan Geologi',
            'kode_badan' => 'BG',
        ]);

        $eselon2 = Eselon2::create([
            'nama' => 'Pusat Sumber Daya Air Tanah dan Panas Bumi',
            'eselon1_id' => $eselon1->id,
        ]);

        $eselon3 = Eselon3::create([
            'nama' => 'Divisi Hidrologi dan Geokimia',
            'eselon2_id' => $eselon2->id,
        ]);

        // Create Users and Pegawai records
        // Admin Eselon 1
        $userAdmin1 = User::create([
            'name' => 'Admin Eselon 1',
            'email' => 'admin1@esdm.gov.id',
            'password' => bcrypt('password'),
            'email_verified_at' => Carbon::now(),
        ]);

        Pegawai::create([
            'nama' => 'Admin Eselon 1',
            'nip' => '19700101199203001',
            'email' => 'admin1@esdm.gov.id',
            'no_telp' => '081234567890',
            'eselon1_id' => $eselon1->id,
            'eselon2_id' => null,
            'eselon3_id' => null,
            'role' => 'admin_eselon1',
            'status' => 'aktif',
            'user_id' => $userAdmin1->id,
        ]);

        // Admin Eselon 2
        $userAdmin2 = User::create([
            'name' => 'Admin Eselon 2',
            'email' => 'admin2@esdm.gov.id',
            'password' => bcrypt('password'),
            'email_verified_at' => Carbon::now(),
        ]);

        Pegawai::create([
            'nama' => 'Admin Eselon 2',
            'nip' => '19700102199203001',
            'email' => 'admin2@esdm.gov.id',
            'no_telp' => '081234567891',
            'eselon1_id' => $eselon1->id,
            'eselon2_id' => $eselon2->id,
            'eselon3_id' => null,
            'role' => 'admin_eselon2',
            'status' => 'aktif',
            'user_id' => $userAdmin2->id,
        ]);

        // Admin Eselon 3
        $userAdmin3 = User::create([
            'name' => 'Admin Eselon 3',
            'email' => 'admin3@esdm.gov.id',
            'password' => bcrypt('password'),
            'email_verified_at' => Carbon::now(),
        ]);

        Pegawai::create([
            'nama' => 'Admin Eselon 3',
            'nip' => '19700103199203001',
            'email' => 'admin3@esdm.gov.id',
            'no_telp' => '081234567892',
            'eselon1_id' => $eselon1->id,
            'eselon2_id' => $eselon2->id,
            'eselon3_id' => $eselon3->id,
            'role' => 'admin_eselon3',
            'status' => 'aktif',
            'user_id' => $userAdmin3->id,
        ]);

        // Pembimbing
        $userPembimbing = User::create([
            'name' => 'Pembimbing',
            'email' => 'pembimbing@esdm.gov.id',
            'password' => bcrypt('password'),
            'email_verified_at' => Carbon::now(),
        ]);

        Pegawai::create([
            'nama' => 'Pembimbing',
            'nip' => '19700104199203001',
            'email' => 'pembimbing@esdm.gov.id',
            'no_telp' => '081234567893',
            'eselon1_id' => $eselon1->id,
            'eselon2_id' => $eselon2->id,
            'eselon3_id' => $eselon3->id,
            'role' => 'pembimbing',
            'status' => 'aktif',
            'user_id' => $userPembimbing->id,
        ]);

        // Mahasiswa
        $userMahasiswa = User::create([
            'name' => 'Mahasiswa',
            'email' => 'mahasiswa@esdm.gov.id',
            'password' => bcrypt('password'),
            'email_verified_at' => Carbon::now(),
        ]);

        Mahasiswa::create([
            'nama' => 'Mahasiswa Test',
            'nim' => '2024001',
            'email' => 'mahasiswa@esdm.gov.id',
            'no_telp' => '081234567894',
            'institusi_asal' => 'Universitas Indonesia',
            'jurusan' => 'Teknik Geologi',
            'status' => 'aktif',
            'user_id' => $userMahasiswa->id,
        ]);

        // Test User (default)
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);
    }
}
