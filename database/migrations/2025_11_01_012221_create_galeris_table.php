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
          Schema::create('galeris', function (Blueprint $table) {
        $table->id();
        $table->foreignId('ekstrakurikuler_id')->constrained()->onDelete('cascade');
        $table->foreignId('kegiatan_id')->nullable()->constrained()->onDelete('set null');
        $table->string('judul');
        $table->text('deskripsi')->nullable();
        $table->string('file_path');
        $table->enum('tipe', ['foto', 'video']);
        $table->foreignId('uploaded_by')->constrained('users')->onDelete('cascade');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('galeris');
    }
};
