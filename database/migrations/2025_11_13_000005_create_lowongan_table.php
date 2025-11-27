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
        Schema::create('lowongan', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->text('deskripsi');
            $table->integer('kuota');
            $table->text('kualifikasi')->nullable();
            $table->enum('status', [
                'draft',
                'verified',
                'approved',
                'rejected',
                'published'
            ])->default('draft');
            $table->foreignId('eselon3_id')->constrained('eselon3')->cascadeOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->text('dokumen_persyaratan')->nullable();
            $table->string('berkas_file')->nullable();
            $table->text('catatan_verifikasi')->nullable();
            $table->text('catatan_approval')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('eselon3_id');
            $table->index('status');
            $table->index('created_by');
            $table->index(['tanggal_mulai', 'tanggal_selesai']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lowongan');
    }
};
