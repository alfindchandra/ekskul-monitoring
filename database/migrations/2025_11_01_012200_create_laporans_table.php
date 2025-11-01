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
        Schema::create('laporans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('kegiatan_id')->constrained()->onDelete('cascade');
        $table->foreignId('pembuat_id')->constrained('users')->onDelete('cascade');
        $table->text('isi_laporan');
        $table->integer('jumlah_hadir')->default(0);
        $table->text('kendala')->nullable();
        $table->text('solusi')->nullable();
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporans');
    }
};
