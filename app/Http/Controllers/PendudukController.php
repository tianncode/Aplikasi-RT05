<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\KartuKeluarga;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PendudukController extends Controller
{
  public function index()
  {
    $query = Penduduk::with('kartuKeluarga')
      ->when(
        request('search'),
        fn($q, $s) =>
        $q->where('nama', 'like', "%$s%")
          ->orWhere('nik', 'like', "%$s%")
          ->orWhere('tempat_lahir', 'like', "%$s%")
      )
      ->when(request('jenis_kelamin'), fn($q, $v) => $q->where('jenis_kelamin', $v))
      ->when(request('status_keluarga'), fn($q, $v) => $q->where('status_keluarga', $v))
      ->when(request('agama'), fn($q, $v) => $q->where('agama', $v))
      ->when(request()->filled('is_alive'), fn($q) => $q->where('is_alive', request('is_alive')))
      ->when(request()->filled('umur_min'), function ($q) {
        $maxDate = now()->subYears((int) request('umur_min'))->format('Y-m-d');
        $q->whereDate('tanggal_lahir', '<=', $maxDate);
      })
      ->when(request()->filled('umur_max'), function ($q) {
        $minDate = now()->subYears((int) request('umur_max'))->format('Y-m-d');
        $q->whereDate('tanggal_lahir', '>=', $minDate);
      });

    return Inertia::render('Penduduk/Index', [
      'penduduk' => $query->latest()->paginate(10)->withQueryString(),
      'filters'  => request()->only(['search', 'jenis_kelamin', 'status_keluarga', 'agama', 'is_alive', 'umur_min', 'umur_max']),
      'stats'    => [
        'laki'     => Penduduk::where('jenis_kelamin', 'L')->count(),
        'perempuan' => Penduduk::where('jenis_kelamin', 'P')->count(),
        'aktif'    => Penduduk::where('is_alive', true)->count(),
      ],
    ]);
  }

  public function create()
  {
    return Inertia::render('Penduduk/Create', [
      'kartuKeluarga' => KartuKeluarga::select('id', 'no_kk', 'alamat')->get(),
      'penduduk'      => Penduduk::select('id', 'nama', 'nik')->get(),
      'options'       => $this->getOptions(),
    ]);
  }

    public function store(Request $request)
  {
    $validated = $request->validate([
      'nik'               => 'required|string|size:16|unique:penduduk',
      'kk_id'             => 'required|exists:kartu_keluarga,id',
      'nama'              => 'required|string|max:255',
      'jenis_kelamin'     => 'required|in:L,P',
      'tempat_lahir'      => 'nullable|string|max:255',
      'tanggal_lahir'     => 'nullable|date',
      'golongan_darah'    => 'nullable|in:A,B,AB,O,-',
      'agama'             => 'nullable|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
      'pendidikan'        => 'nullable|string|max:255',
      'pekerjaan'         => 'nullable|string|max:255',
      'status_perkawinan' => 'nullable|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
      'status_keluarga'   => 'required|in:Kepala Keluarga,Suami,Istri,Anak,Menantu,Cucu,Orang Tua,Mertua,Famili Lain,Pembantu,Lainnya',
      'is_alive'          => 'boolean',
    ]);

    Penduduk::create($validated);

    return redirect()->route('penduduk.index')
      ->with('success', 'Data penduduk berhasil ditambahkan.');
  }

  public function show(Penduduk $penduduk)
  {
    $penduduk->load([
      'kartuKeluarga',
      'user',
    ]);

    return Inertia::render('Penduduk/Show', [
      'penduduk' => $penduduk,
    ]);
  }

  public function edit(Penduduk $penduduk)
  {
    return Inertia::render('Penduduk/Edit', [
      'penduduk'      => $penduduk,
      'kartuKeluarga' => KartuKeluarga::select('id', 'no_kk', 'alamat')->get(),
      'semuaPenduduk' => Penduduk::select('id', 'nama', 'nik')
        ->where('id', '!=', $penduduk->id)
        ->get(),
      'options'       => $this->getOptions(),
    ]);
  }

  public function update(Request $request, Penduduk $penduduk)
  {
    $validated = $request->validate([
      'nik'               => 'required|string|size:16|unique:penduduk,nik,' . $penduduk->id,
      'kk_id'             => 'required|exists:kartu_keluarga,id',
      'nama'              => 'required|string|max:255',
      'jenis_kelamin'     => 'required|in:L,P',
      'tempat_lahir'      => 'nullable|string|max:255',
      'tanggal_lahir'     => 'nullable|date',
      'golongan_darah'    => 'nullable|in:A,B,AB,O,-',
      'agama'             => 'nullable|in:Islam,Kristen,Katolik,Hindu,Buddha,Konghucu',
      'pendidikan'        => 'nullable|string|max:255',
      'pekerjaan'         => 'nullable|string|max:255',
      'status_perkawinan' => 'nullable|in:Belum Kawin,Kawin,Cerai Hidup,Cerai Mati',
      'status_keluarga'   => 'required|in:Kepala Keluarga,Suami,Istri,Anak,Menantu,Cucu,Orang Tua,Mertua,Famili Lain,Pembantu,Lainnya',
      'is_alive'          => 'boolean',
    ]);

    $penduduk->update($validated);

    return redirect()->route('penduduk.index')
      ->with('success', 'Data penduduk berhasil diperbarui.');
  }

  public function destroy(Penduduk $penduduk)
  {
    $penduduk->delete(); // soft delete

    return redirect()->route('penduduk.index')
      ->with('success', 'Data penduduk berhasil dihapus.');
  }

  // Opsi enum untuk dikirim ke Vue
  private function getOptions(): array
  {
    return [
      'jenis_kelamin'     => [['value' => 'L', 'label' => 'Laki-laki'], ['value' => 'P', 'label' => 'Perempuan']],
      'golongan_darah'    => ['A', 'B', 'AB', 'O', '-'],
      'agama'             => ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'],
      'status_perkawinan' => ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'],
      'status_keluarga'   => ['Kepala Keluarga', 'Suami', 'Istri', 'Anak', 'Menantu', 'Cucu', 'Orang Tua', 'Mertua', 'Famili Lain', 'Pembantu', 'Lainnya'],
    ];
  }
}
