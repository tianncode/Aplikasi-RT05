<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Penduduk extends Model
{
    use SoftDeletes;

    protected $table = 'penduduk';

    protected $fillable = [
        'kk_id',
        'nik',
        'nik_hash',
        'nama',
        'jenis_kelamin',
        'tempat_lahir',
        'tanggal_lahir',
        'golongan_darah',
        'agama',
        'pendidikan',
        'pekerjaan',
        'status_perkawinan',
        'status_keluarga',
        'nama_ayah',  // ← tambah
        'nama_ibu',   // ← tambah
        'alamat',     // ← tambah
        'is_alive',
    ];

    protected $hidden = [
        'nik_hash',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'is_alive'      => 'boolean',
    ];

    public function setNikAttribute(string $value): void
    {
        $this->attributes['nik']      = encrypt($value);
        $this->attributes['nik_hash'] = hash('sha256', $value);
    }

    public function getNikAttribute(string $value): string
    {
        return decrypt($value);
    }

    public function kartuKeluarga()
    {
        return $this->belongsTo(KartuKeluarga::class, 'kk_id');
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }
}
