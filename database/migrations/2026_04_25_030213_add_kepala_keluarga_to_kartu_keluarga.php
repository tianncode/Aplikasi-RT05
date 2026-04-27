<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menambahkan kolom kepala_keluarga_id ke tabel kartu_keluarga.
     * Migration ini sengaja dipisah untuk menyelesaikan circular dependency:
     *
     *   kartu_keluarga → (butuh) → penduduk
     *   penduduk       → (butuh) → kartu_keluarga
     *
     * Solusi: buat keduanya dulu tanpa FK, baru tambahkan FK di sini.
     */
    public function up(): void
    {
        Schema::table('kartu_keluarga', function (Blueprint $table) {
            $table->foreignId('kepala_keluarga_id')
                ->nullable()
                ->after('no_kk')
                ->constrained('penduduk')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('kartu_keluarga', function (Blueprint $table) {
            $table->dropForeign(['kepala_keluarga_id']);
            $table->dropColumn('kepala_keluarga_id');
        });
    }
};
