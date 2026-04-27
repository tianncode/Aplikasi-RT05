<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penduduk', function (Blueprint $table) {
            // Drop unique index di nik jika ada
            $table->dropUnique('penduduk_nik_unique');

            // Ubah ke TEXT
            $table->text('nik')->change();

            // Pastikan nik_hash yang unique (buat search & validasi)
            if (!Schema::hasColumn('penduduk', 'nik_hash')) {
                $table->string('nik_hash', 64)->unique()->after('nik')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('penduduk', function (Blueprint $table) {
            $table->string('nik', 16)->change();
        });
    }
};
