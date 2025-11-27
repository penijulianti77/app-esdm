<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pendaftaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mahasiswa_id')->constrained('mahasiswa')->cascadeOnDelete();
            $table->foreignId('lowongan_id')->constrained('lowongan')->cascadeOnDelete();
            $table->enum('status', [
                'submitted',
                'accepted',
                'rejected',
                'withdrawn'
            ])->default('submitted');
            $table->timestamp('tanggal_daftar')->useCurrent();
            $table->string('dokumen_surat')->nullable();
            $table->string('dokumen_cv')->nullable();
            $table->string('dokumen_tambahan')->nullable();
            $table->text('catatan_seleksi')->nullable();
            $table->timestamp('tanggal_seleksi')->nullable();
            $table->foreignId('diseleksi_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            // Indexes dan unique constraint
            $table->unique(['mahasiswa_id', 'lowongan_id']);
            $table->index('status');
            $table->index('mahasiswa_id');
            $table->index('lowongan_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pendaftaran');
    }
};
