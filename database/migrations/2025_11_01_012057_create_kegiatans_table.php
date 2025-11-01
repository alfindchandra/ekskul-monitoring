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
        Schema::create('kegiatans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('ekstrakurikuler_id')->constrained()->onDelete('cascade');
        $table->string('nama_kegiatan');
        $table->date('tanggal');
        $table->time('jam_mulai');
        $table->time('jam_selesai');
        $table->string('tempat');
        $table->text('deskripsi')->nullable();
        $table->enum('jenis', ['latihan', 'lomba', 'pentas', 'lainnya']);
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kegiatans');
    }
};
