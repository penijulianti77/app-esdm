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
        Schema::create('peserta_aktif', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pendaftaran_id')->constrained('pendaftaran')->cascadeOnDelete();
            $table->foreignId('pembimbing_id')->constrained('users')->cascadeOnDelete();
            $table->date('periode_mulai');
            $table->date('periode_selesai');
            $table->enum('status', [
                'aktif',
                'selesai',
                'batal'
            ])->default('aktif');
            $table->text('catatan_pembatalan')->nullable();
            $table->string('sertifikat_url')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('pendaftaran_id');
            $table->index('pembimbing_id');
            $table->index('status');
            $table->index(['periode_mulai', 'periode_selesai']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peserta_aktif');
    }
};
