<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'petugas', 'warga'])
                ->default('petugas')
                ->after('password');

            $table->foreignId('penduduk_id')
                ->nullable()
                ->after('role')
                ->constrained('penduduk')
                ->nullOnDelete();

            $table->boolean('is_active')
                ->default(true)
                ->after('penduduk_id');

            // Index untuk filter role dan status aktif
            $table->index('role');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex(['role']);
            $table->dropIndex(['is_active']);
            $table->dropForeign(['penduduk_id']);
            $table->dropColumn(['role', 'penduduk_id', 'is_active']);
        });
    }
};
