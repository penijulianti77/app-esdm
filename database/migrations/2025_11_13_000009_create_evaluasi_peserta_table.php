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
        Schema::create('evaluasi_peserta', function (Blueprint $table) {
            $table->id();
            $table->foreignId('peserta_aktif_id')->constrained('peserta_aktif')->cascadeOnDelete();
            $table->foreignId('pembimbing_id')->constrained('users')->cascadeOnDelete();
            $table->enum('tipe_evaluasi', ['bulanan', 'akhir'])->default('bulanan');
            $table->integer('nilai_kompetensi')->nullable(); // 1-100
            $table->integer('nilai_sikap')->nullable(); // 1-100
            $table->integer('nilai_akhir')->nullable(); // 1-100
            $table->text('catatan')->nullable();
            $table->date('tanggal_evaluasi');
            $table->timestamps();

            // Indexes
            $table->index('peserta_aktif_id');
            $table->index('pembimbing_id');
            $table->index('tipe_evaluasi');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('evaluasi_peserta');
    }
};
