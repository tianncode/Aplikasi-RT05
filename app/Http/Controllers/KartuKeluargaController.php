<?php

namespace App\Http\Controllers;

use App\Models\KartuKeluarga;
use App\Models\Penduduk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class KartuKeluargaController extends Controller
{
    public function index()
    {
        $data = KartuKeluarga::with('kepalaKeluarga')
            ->withCount('anggota')
            ->latest()
            ->paginate(10);

        $totalKk = KartuKeluarga::count();
        $totalJiwa = Penduduk::count();
        $rataAnggota = $totalKk > 0 ? round($totalJiwa / $totalKk, 1) : 0;

        return Inertia::render('KartuKeluarga/Index', [
            'kartuKeluarga' => $data,
            'stats' => [
                'total_kk' => $totalKk,
                'total_jiwa' => $totalJiwa,
                'rata_anggota' => $rataAnggota,
            ],
        ]);
    }

    public function create()
    {
        $penduduk = Penduduk::select('id', 'nama', 'nik')->get();

        return Inertia::render('KartuKeluarga/Create', [
            'penduduk' => $penduduk,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_kk'                       => 'required|string|size:16|unique:kartu_keluarga,no_kk',
            'alamat'                      => 'required|string',
            'rt'                          => 'required|string|max:5',
            'rw'                          => 'required|string|max:5',
            'kelurahan'                   => 'required|string',
            'kecamatan'                   => 'required|string',
            'kota'                        => 'required|string',
            'provinsi'                    => 'required|string',
            'anggota'                     => 'required|array|min:1',
            'anggota.*.nik'               => 'required|string|size:16',
            'anggota.*.nama'              => 'required|string',
            'anggota.*.jenis_kelamin'     => 'required|in:L,P',
            'anggota.*.tempat_lahir'      => 'nullable|string|max:255',
            'anggota.*.tanggal_lahir'     => 'required|date',
            'anggota.*.golongan_darah'    => 'nullable|in:A,B,AB,O,-',
            'anggota.*.agama'             => 'nullable|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'anggota.*.pendidikan'        => 'nullable|string|max:255',
            'anggota.*.pekerjaan'         => 'nullable|string|max:255',
            'anggota.*.status_perkawinan' => 'nullable|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
            'anggota.*.status_keluarga'   => 'required|string',
            'anggota.*.nama_ayah'         => 'nullable|string|max:255',
            'anggota.*.nama_ibu'          => 'nullable|string|max:255',
            'anggota.*.alamat'            => 'nullable|string',
            'anggota.*.is_alive'          => 'boolean',
        ]);

        $jumlahKepala = collect($request->anggota)
            ->where('status_keluarga', 'Kepala Keluarga')
            ->count();

        if ($jumlahKepala !== 1) {
            return back()->withErrors(['anggota' => 'Harus tepat 1 Kepala Keluarga']);
        }

        DB::beginTransaction();

        try {
            $kk = KartuKeluarga::create([
                'no_kk'     => $request->no_kk,
                'alamat'    => $request->alamat,
                'rt'        => $request->rt,
                'rw'        => $request->rw,
                'kelurahan' => $request->kelurahan,
                'kecamatan' => $request->kecamatan,
                'kota'      => $request->kota,
                'provinsi'  => $request->provinsi,
            ]);

            $kepalaId = null;

            foreach ($request->anggota as $a) {
                if (Penduduk::where('nik_hash', hash('sha256', $a['nik']))->exists()) {
                    throw new \Exception('NIK sudah terdaftar: ' . $a['nik']);
                }

                $p = Penduduk::create([
                    'kk_id'              => $kk->id,
                    'nik'                => $a['nik'],
                    'nama'               => $a['nama'],
                    'jenis_kelamin'      => $a['jenis_kelamin'],
                    'tempat_lahir'       => $a['tempat_lahir'] ?? null,
                    'tanggal_lahir'      => $a['tanggal_lahir'],
                    'golongan_darah'     => $a['golongan_darah'] ?? null,
                    'agama'              => $a['agama'] ?? null,
                    'pendidikan'         => $a['pendidikan'] ?? null,
                    'pekerjaan'          => $a['pekerjaan'] ?? null,
                    'status_perkawinan'  => $a['status_perkawinan'] ?? null,
                    'status_keluarga'    => $a['status_keluarga'],
                    'nama_ayah'          => $a['nama_ayah'] ?? null,
                    'nama_ibu'           => $a['nama_ibu'] ?? null,
                    'alamat'             => $a['alamat'] ?? null,
                    'is_alive'           => $a['is_alive'] ?? true,
                ]);

                if ($a['status_keluarga'] === 'Kepala Keluarga') {
                    $kepalaId = $p->id;
                }
            }

            $kk->update(['kepala_keluarga_id' => $kepalaId]);

            DB::commit();

            return redirect()->route('kartu-keluarga.index')
                ->with('success', 'KK & anggota berhasil disimpan.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withErrors(['server' => $e->getMessage()]);
        }
    }


    public function show(KartuKeluarga $kartuKeluarga)
    {
        $kartuKeluarga->load([
            'kepalaKeluarga',
            'anggota' => function ($q) {
                $q->orderByRaw("status_keluarga = 'Kepala Keluarga' DESC")
                    ->orderBy('nama');
            },
        ]);

        return Inertia::render('KartuKeluarga/Show', [
            'kartuKeluarga' => $kartuKeluarga,
        ]);
    }

    public function edit(KartuKeluarga $kartuKeluarga)
    {
        $kartuKeluarga->load(['anggota']);

        return Inertia::render('KartuKeluarga/Edit', [
            'kartuKeluarga' => $kartuKeluarga,
        ]);
    }

    public function update(Request $request, KartuKeluarga $kartuKeluarga)
    {
        $request->validate([
            'no_kk'                       => 'required|string|size:16|unique:kartu_keluarga,no_kk,' . $kartuKeluarga->id,
            'alamat'                      => 'required|string',
            'rt'                          => 'required|string|max:5',
            'rw'                          => 'required|string|max:5',
            'kelurahan'                   => 'required|string',
            'kecamatan'                   => 'required|string',
            'kota'                        => 'required|string',
            'provinsi'                    => 'required|string',
            'anggota'                     => 'required|array|min:1',
            'anggota.*.id'                => 'nullable|exists:penduduk,id',
            'anggota.*.nik'               => 'required|string|size:16',
            'anggota.*.nama'              => 'required|string',
            'anggota.*.jenis_kelamin'     => 'required|in:L,P',
            'anggota.*.tempat_lahir'      => 'nullable|string|max:255',
            'anggota.*.tanggal_lahir'     => 'nullable|date',
            'anggota.*.golongan_darah'    => 'nullable|in:A,B,AB,O,-',
            'anggota.*.agama'             => 'nullable|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
            'anggota.*.pendidikan'        => 'nullable|string|max:255',
            'anggota.*.pekerjaan'         => 'nullable|string|max:255',
            'anggota.*.status_perkawinan' => 'nullable|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
            'anggota.*.status_keluarga'   => 'required|string',
            'anggota.*.nama_ayah'         => 'nullable|string|max:255',
            'anggota.*.nama_ibu'          => 'nullable|string|max:255',
            'anggota.*.alamat'            => 'nullable|string',
            'anggota.*.is_alive'          => 'boolean',
        ]);

        DB::beginTransaction();

        try {
            $kartuKeluarga->update([
                'no_kk'     => $request->no_kk,
                'alamat'    => $request->alamat,
                'rt'        => $request->rt,
                'rw'        => $request->rw,
                'kelurahan' => $request->kelurahan,
                'kecamatan' => $request->kecamatan,
                'kota'      => $request->kota,
                'provinsi'  => $request->provinsi,
            ]);

            $kepalaId = null;

            foreach ($request->anggota as $a) {
                if (!empty($a['id'])) {
                    $p = Penduduk::find($a['id']);
                    $p->update([
                        'nama'               => $a['nama'],
                        'jenis_kelamin'      => $a['jenis_kelamin'],
                        'tempat_lahir'       => $a['tempat_lahir'] ?? null,
                        'tanggal_lahir'      => $a['tanggal_lahir'] ?? null,
                        'golongan_darah'     => $a['golongan_darah'] ?? null,
                        'agama'              => $a['agama'] ?? null,
                        'pendidikan'         => $a['pendidikan'] ?? null,
                        'pekerjaan'          => $a['pekerjaan'] ?? null,
                        'status_perkawinan'  => $a['status_perkawinan'] ?? null,
                        'status_keluarga'    => $a['status_keluarga'],
                        'nama_ayah'          => $a['nama_ayah'] ?? null,
                        'nama_ibu'           => $a['nama_ibu'] ?? null,
                        'alamat'             => $a['alamat'] ?? null,
                        'is_alive'           => $a['is_alive'] ?? true,
                    ]);
                } else {
                    if (Penduduk::where('nik_hash', hash('sha256', $a['nik']))->exists()) {
                        throw new \Exception('NIK sudah terdaftar: ' . $a['nik']);
                    }

                    $p = Penduduk::create([
                        'kk_id'              => $kartuKeluarga->id,
                        'nik'                => $a['nik'],
                        'nama'               => $a['nama'],
                        'jenis_kelamin'      => $a['jenis_kelamin'],
                        'tempat_lahir'       => $a['tempat_lahir'] ?? null,
                        'tanggal_lahir'      => $a['tanggal_lahir'] ?? null,
                        'golongan_darah'     => $a['golongan_darah'] ?? null,
                        'agama'              => $a['agama'] ?? null,
                        'pendidikan'         => $a['pendidikan'] ?? null,
                        'pekerjaan'          => $a['pekerjaan'] ?? null,
                        'status_perkawinan'  => $a['status_perkawinan'] ?? null,
                        'status_keluarga'    => $a['status_keluarga'],
                        'nama_ayah'          => $a['nama_ayah'] ?? null,
                        'nama_ibu'           => $a['nama_ibu'] ?? null,
                        'alamat'             => $a['alamat'] ?? null,
                        'is_alive'           => $a['is_alive'] ?? true,
                    ]);
                }

                if ($a['status_keluarga'] === 'Kepala Keluarga') {
                    $kepalaId = $p->id;
                }
            }

            $kartuKeluarga->update(['kepala_keluarga_id' => $kepalaId]);

            DB::commit();

            return redirect()->route('kartu-keluarga.index')
                ->with('success', 'Data berhasil diperbarui.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()->withErrors(['server' => $e->getMessage()]);
        }
    }

    public function destroy(KartuKeluarga $kartuKeluarga)
    {
        DB::beginTransaction();

        try {
            // 1. Putus FK kepala_keluarga_id
            $kartuKeluarga->update(['kepala_keluarga_id' => null]);

            // 2. Hapus permanen semua anggota
            $kartuKeluarga->anggota()->forceDelete();

            // 3. Hapus permanen kartu keluarga
            $kartuKeluarga->forceDelete();

            DB::commit();

            return redirect()->route('kartu-keluarga.index')
                ->with('success', 'Data berhasil dihapus.');
        } catch (\Throwable $e) {
            DB::rollBack();

            // Sementara: lihat error aslinya
            dd($e->getMessage(), $e->getTrace());
        }
    }
}
