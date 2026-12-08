<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dosens', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->unique()->constrained()->onDelete('cascade');
            $table->string('nidn')->nullable()->unique();
            $table->string('nama')->default('');
            $table->string('email')->nullable()->unique();
            $table->string('prodi')->default('Informatika');
            $table->string('jabatan')->nullable();
            $table->string('no_telepon')->nullable();
            $table->enum('status', ['aktif', 'cuti', 'nonaktif'])->default('aktif');
        });
    }

    public function down(): void
    {
        Schema::table('dosens', function (Blueprint $table) {
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn(['nidn', 'nama', 'email', 'prodi', 'jabatan', 'no_telepon', 'status']);
        });
    }
};
