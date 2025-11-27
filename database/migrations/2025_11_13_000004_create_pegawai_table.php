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
        Schema::create('pegawai', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('nip')->unique();
            $table->string('email')->unique();
            $table->string('no_telp')->nullable();
            $table->foreignId('eselon1_id')->nullable()->constrained('eselon1')->cascadeOnDelete();
            $table->foreignId('eselon2_id')->nullable()->constrained('eselon2')->cascadeOnDelete();
            $table->foreignId('eselon3_id')->nullable()->constrained('eselon3')->cascadeOnDelete();
            $table->enum('role', [
                'admin_eselon1',
                'admin_eselon2',
                'admin_eselon3',
                'pembimbing',
                'pegawai'
            ])->default('pegawai');
            $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            $table->foreignId('user_id')->nullable()->constrained('users')->cascadeOnDelete();
            $table->timestamps();

            // Indexes untuk performa query
            $table->index('eselon1_id');
            $table->index('eselon2_id');
            $table->index('eselon3_id');
            $table->index('role');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
