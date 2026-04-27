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
        Schema::table('penduduk', function (Blueprint $table) {
            $table->string('nama_ayah')->nullable()->after('status_perkawinan');
            $table->string('nama_ibu')->nullable()->after('nama_ayah');
            $table->text('alamat')->nullable()->after('nama_ibu');
        });
    }

    public function down(): void
    {
        Schema::table('penduduk', function (Blueprint $table) {
            $table->dropColumn(['nama_ayah', 'nama_ibu', 'alamat']);
        });
    }
};
