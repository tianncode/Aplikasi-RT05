<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penduduk', function (Blueprint $table) {
            $table->id();
            $table->string('nik', 16)->unique();

            $table->foreignId('kk_id')
                ->constrained('kartu_keluarga')
                ->cascadeOnDelete();

            $table->string('nama');
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->string('tempat_lahir')->nullable();
            $table->date('tanggal_lahir')->nullable();
            $table->enum('golongan_darah', ['A', 'B', 'AB', 'O', '-'])->nullable();

            $table->enum('agama', [
                'Islam',
                'Kristen',
                'Katolik',
                'Hindu',
                'Buddha',
                'Konghucu',
            ])->nullable();

            $table->string('pendidikan')->nullable();
            $table->string('pekerjaan')->nullable();

            $table->enum('status_perkawinan', [
                'Belum Kawin',
                'Kawin',
                'Cerai Hidup',
                'Cerai Mati',
            ])->nullable();

            $table->enum('status_keluarga', [
                'Kepala Keluarga',
                'Suami',
                'Istri',
                'Anak',
                'Menantu',
                'Cucu',
                'Orang Tua',
                'Mertua',
                'Famili Lain',
                'Pembantu',
                'Lainnya',
            ]);

            $table->boolean('is_alive')->default(true);

            // Index untuk pencarian & filter yang sering dipakai
            $table->index('nama');
            $table->index('is_alive');
            $table->index('jenis_kelamin');
            $table->index(['kk_id', 'is_alive']);

            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penduduk');
    }
};
