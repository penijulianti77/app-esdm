<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mahasiswa', function (Blueprint $table) {
            $table->id();
            $table->string('nama');

            // UBAH JADI NULLABLE (Boleh kosong saat awal daftar)
            $table->string('nim')->unique()->nullable(); // <--- TAMBAH nullable()
            $table->string('email')->unique();
            $table->string('no_telp')->nullable();

            // UBAH JADI NULLABLE
            $table->string('institusi_asal')->nullable(); // <--- TAMBAH nullable()
            $table->string('jurusan')->nullable();        // <--- TAMBAH nullable()

            $table->text('alamat')->nullable();
            $table->enum('status', ['aktif', 'tidak_aktif'])->default('aktif');
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            // Indexes
            // Note: Index NIM tetap bisa jalan meski nullable
            $table->index('nim');
            $table->index('email');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mahasiswa');
    }
};
