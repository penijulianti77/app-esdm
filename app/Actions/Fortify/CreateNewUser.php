<?php

namespace App\Actions\Fortify;

use App\Models\User;
use App\Models\Mahasiswa; // <--- Pastikan Model Mahasiswa di-import
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Laravel\Fortify\Contracts\CreatesNewUsers;
use Laravel\Jetstream\Jetstream;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): User
    {
        Validator::make($input, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => $this->passwordRules(),
            'terms' => Jetstream::hasTermsAndPrivacyPolicyFeature() ? ['accepted', 'required'] : '',
        ])->validate();

        // Gunakan Database Transaction agar aman
        return DB::transaction(function () use ($input) {

            // 1. Buat Akun User Login
            $user = User::create([
                'name' => $input['name'],
                'email' => $input['email'],
                'password' => Hash::make($input['password']),
            ]);

            // 2. OTOMATIS Buat Data Mahasiswa
            // Ini yang bikin Dashboard Mahasiswa langsung muncul
            Mahasiswa::create([
                'user_id' => $user->id,      // Hubungkan ke User yang baru dibuat
                'nama'    => $user->name,    // Ambil nama dari input
                'email'   => $user->email,   // Ambil email dari input
                'jurusan' => null,
                'nim'     => null,           // Kosongkan dulu, nanti edit di profil
                'institusi_asal' => null,    // Kosongkan dulu
                'no_telp' => null,
            ]);

            return $user;
        });
    }
}
