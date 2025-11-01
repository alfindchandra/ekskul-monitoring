<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'pembina', 'siswa'])->default('siswa')->after('email');
            $table->string('nis')->nullable()->after('role');
            $table->string('nip')->nullable()->after('nis');
            $table->string('kelas')->nullable()->after('nip');
            $table->string('no_telp')->nullable()->after('kelas');
            $table->text('alamat')->nullable()->after('no_telp');
            $table->string('foto')->nullable()->after('alamat');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'nis', 'nip', 'kelas', 'no_telp', 'alamat', 'foto']);
        });
    }
};