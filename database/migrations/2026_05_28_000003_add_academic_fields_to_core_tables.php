<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->enum('status', ['aktif', 'cuti', 'lulus', 'nonaktif'])->default('aktif')->after('angkatan');
            $table->integer('semester_berjalan')->default(1)->after('status');
            $table->foreignId('dosen_pa_id')->nullable()->after('semester_berjalan')->constrained('users')->nullOnDelete();
        });

        Schema::table('mata_kuliahs', function (Blueprint $table) {
            $table->string('prodi')->default('Semua Prodi')->after('semester');
            $table->enum('jenis', ['Wajib', 'Pilihan'])->default('Wajib')->after('prodi');
            $table->integer('kuota')->default(40)->after('jenis');
            $table->text('deskripsi')->nullable()->after('kuota');
        });

        Schema::table('jadwals', function (Blueprint $table) {
            $table->string('kelas', 10)->default('A')->after('ruangan');
            $table->foreignId('tahun_akademik_id')->nullable()->after('kelas')->constrained('tahun_akademiks')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('jadwals', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tahun_akademik_id');
            $table->dropColumn('kelas');
        });

        Schema::table('mata_kuliahs', function (Blueprint $table) {
            $table->dropColumn(['prodi', 'jenis', 'kuota', 'deskripsi']);
        });

        Schema::table('mahasiswas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('dosen_pa_id');
            $table->dropColumn(['status', 'semester_berjalan']);
        });
    }
};
