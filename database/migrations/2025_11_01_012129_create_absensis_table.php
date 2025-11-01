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
       Schema::create('absensis', function (Blueprint $table) {
        $table->id();
        $table->foreignId('kegiatan_id')->constrained()->onDelete('cascade');
        $table->foreignId('siswa_id')->constrained('users')->onDelete('cascade');
        $table->enum('status', ['hadir', 'izin', 'sakit', 'alpa']);
        $table->text('keterangan')->nullable();
        $table->timestamp('waktu_absen')->nullable();
        $table->timestamps();
        
        $table->unique(['kegiatan_id', 'siswa_id']);
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};
