<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
  nik: '',
  nama: '',
  jenis_kelamin: '',
  tempat_lahir: '',
  tanggal_lahir: '',
  golongan_darah: '',
  agama: '',
  pendidikan: '',
  pekerjaan: '',
  status_perkawinan: '',
  status_keluarga: '',
  is_alive: 1,
});

const submit = () => form.post(route('penduduk.store'));

const agamaOpts = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
const pendidikanOpts = ['Tidak Sekolah', 'SD', 'SMP', 'SMA/SMK', 'D1', 'D2', 'D3', 'S1', 'S2', 'S3'];
const statusKeluargaOpts = ['Kepala Keluarga','Suami','Istri','Anak','Menantu','Cucu','Orang Tua','Mertua','Famili Lain','Pembantu','Lainnya'];
const perkawinanOpts = ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'];
const golDarahOpts = ['A', 'B', 'AB', 'O'];
</script>

<template>
  <AuthenticatedLayout>
    <Head title="Tambah Penduduk" />

    <template #header>
      <div class="flex items-center gap-1.5">
        <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-widest">Dashboard</span>
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-slate-300 shrink-0"><path d="M9 18l6-6-6-6"/></svg>
        <Link :href="route('penduduk.index')" class="text-[11px] font-semibold text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">Data Penduduk</Link>
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" class="text-slate-300 shrink-0"><path d="M9 18l6-6-6-6"/></svg>
        <span class="text-[11px] font-bold text-slate-700 uppercase tracking-widest">Tambah</span>
      </div>
    </template>

    <div class="min-h-screen bg-slate-50/60 px-5 lg:px-8 py-6" style="font-family: 'Plus Jakarta Sans', sans-serif;">

      <!-- PAGE HEADER -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
          <h1 class="text-[18px] font-bold text-slate-900 tracking-tight">Tambah Data Penduduk</h1>
          <p class="text-[12px] text-slate-500 mt-0.5">Lengkapi informasi data kependudukan dengan benar dan lengkap.</p>
        </div>
        <Link :href="route('penduduk.index')"
          class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border border-slate-200 bg-white text-slate-600 text-[12px] font-semibold shadow-sm hover:bg-slate-50 hover:border-slate-300 transition-all self-start sm:self-auto">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M12 19l-7-7 7-7"/></svg>
          Kembali
        </Link>
      </div>

      <form @submit.prevent="submit" class="space-y-4">

        <!-- ══ SECTION 1: IDENTITAS UTAMA ══ -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
          <div class="flex items-center gap-3 px-5 py-3.5 border-b border-slate-100 bg-slate-50/70">
            <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center shrink-0">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" stroke="#4f46e5" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                <circle cx="12" cy="7" r="4" stroke="#4f46e5" stroke-width="1.8" stroke-linecap="round"/>
              </svg>
            </div>
            <div>
              <p class="text-[12.5px] font-bold text-slate-800">Identitas Utama</p>
              <p class="text-[11px] text-slate-400">Data dasar kependudukan warga</p>
            </div>
          </div>

          <div class="px-5 py-5 space-y-4">

            <!-- NIK + Nama -->
            <div class="grid grid-cols-12 gap-3">
              <div class="col-span-12 sm:col-span-4">
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">NIK <span class="text-rose-500">*</span></label>
                <input v-model="form.nik" type="text" maxlength="16" placeholder="16 digit NIK"
                  class="w-full h-10 px-3 font-mono text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300 placeholder:font-normal"
                  :class="{ 'border-rose-300 bg-rose-50': form.errors.nik }"/>
                <p v-if="form.errors.nik" class="mt-1 text-[11px] text-rose-500 font-medium">{{ form.errors.nik }}</p>
              </div>
              <div class="col-span-12 sm:col-span-8">
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Nama Lengkap <span class="text-rose-500">*</span></label>
                <input v-model="form.nama" type="text" placeholder="Nama sesuai dokumen kependudukan"
                  class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300"
                  :class="{ 'border-rose-300 bg-rose-50': form.errors.nama }"/>
                <p v-if="form.errors.nama" class="mt-1 text-[11px] text-rose-500 font-medium">{{ form.errors.nama }}</p>
              </div>
            </div>

            <!-- JK + Gol Darah + Agama -->
            <div class="grid grid-cols-12 gap-3">
              <div class="col-span-6 sm:col-span-3">
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Jenis Kelamin <span class="text-rose-500">*</span></label>
                <select v-model="form.jenis_kelamin"
                  class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 appearance-none cursor-pointer"
                  :class="{ 'border-rose-300 bg-rose-50': form.errors.jenis_kelamin }">
                  <option value="" disabled>Pilih</option>
                  <option value="L">Laki-laki</option>
                  <option value="P">Perempuan</option>
                </select>
                <p v-if="form.errors.jenis_kelamin" class="mt-1 text-[11px] text-rose-500 font-medium">{{ form.errors.jenis_kelamin }}</p>
              </div>
              <div class="col-span-6 sm:col-span-2">
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Gol. Darah</label>
                <select v-model="form.golongan_darah"
                  class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 appearance-none cursor-pointer">
                  <option value="" disabled>—</option>
                  <option v-for="g in golDarahOpts" :key="g" :value="g">{{ g }}</option>
                </select>
              </div>
              <div class="col-span-12 sm:col-span-3">
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Agama</label>
                <select v-model="form.agama"
                  class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 appearance-none cursor-pointer">
                  <option value="" disabled>Pilih</option>
                  <option v-for="a in agamaOpts" :key="a" :value="a">{{ a }}</option>
                </select>
              </div>
              <div class="col-span-12 sm:col-span-4">
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Status Hidup</label>
                <div class="flex items-center gap-1 p-1 bg-slate-100 rounded-lg border border-slate-200 h-10">
                  <label class="flex-1 flex items-center justify-center gap-1.5 h-full rounded-md cursor-pointer text-[11.5px] font-bold transition-all"
                    :class="form.is_alive === 1 ? 'bg-white text-emerald-600 shadow-sm' : 'text-slate-400 hover:text-slate-600'">
                    <input type="radio" :value="1" v-model="form.is_alive" class="sr-only"/>
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    Hidup
                  </label>
                  <label class="flex-1 flex items-center justify-center gap-1.5 h-full rounded-md cursor-pointer text-[11.5px] font-bold transition-all"
                    :class="form.is_alive === 0 ? 'bg-white text-slate-600 shadow-sm' : 'text-slate-400 hover:text-slate-600'">
                    <input type="radio" :value="0" v-model="form.is_alive" class="sr-only"/>
                    <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                    Meninggal
                  </label>
                </div>
              </div>
            </div>

            <!-- Tempat + Tanggal Lahir -->
            <div class="grid grid-cols-12 gap-3">
              <div class="col-span-12 sm:col-span-6">
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Tempat Lahir</label>
                <input v-model="form.tempat_lahir" type="text" placeholder="Kota kelahiran"
                  class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300"/>
              </div>
              <div class="col-span-12 sm:col-span-4">
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Tanggal Lahir <span class="text-rose-500">*</span></label>
                <input v-model="form.tanggal_lahir" type="date"
                  class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100"
                  :class="{ 'border-rose-300 bg-rose-50': form.errors.tanggal_lahir }"/>
                <p v-if="form.errors.tanggal_lahir" class="mt-1 text-[11px] text-rose-500 font-medium">{{ form.errors.tanggal_lahir }}</p>
              </div>
            </div>

          </div>
        </div>

        <!-- ══ SECTION 2: STATUS & LAINNYA ══ -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
          <div class="flex items-center gap-3 px-5 py-3.5 border-b border-slate-100 bg-slate-50/70">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                <path d="M9 11l3 3L22 4" stroke="#059669" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11" stroke="#059669" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </div>
            <div>
              <p class="text-[12.5px] font-bold text-slate-800">Status & Lainnya</p>
              <p class="text-[11px] text-slate-400">Informasi pendidikan, pekerjaan, dan status kependudukan</p>
            </div>
          </div>

          <div class="px-5 py-5 space-y-4">

            <!-- Pendidikan + Pekerjaan -->
            <div class="grid grid-cols-12 gap-3">
              <div class="col-span-12 sm:col-span-4">
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Pendidikan Terakhir</label>
                <select v-model="form.pendidikan"
                  class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 appearance-none cursor-pointer">
                  <option value="" disabled>Pilih jenjang</option>
                  <option v-for="p in pendidikanOpts" :key="p" :value="p">{{ p }}</option>
                </select>
              </div>
              <div class="col-span-12 sm:col-span-8">
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Pekerjaan</label>
                <input v-model="form.pekerjaan" type="text" placeholder="Contoh: Wiraswasta, PNS, Pelajar, Ibu Rumah Tangga, dll."
                  class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300"/>
              </div>
            </div>

            <!-- Status Perkawinan + Status Keluarga -->
            <div class="grid grid-cols-12 gap-3">
              <div class="col-span-12 sm:col-span-4">
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Status Perkawinan</label>
                <select v-model="form.status_perkawinan"
                  class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 appearance-none cursor-pointer">
                  <option value="" disabled>Pilih</option>
                  <option v-for="p in perkawinanOpts" :key="p" :value="p">{{ p }}</option>
                </select>
              </div>
              <div class="col-span-12 sm:col-span-5">
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Status dalam Keluarga</label>
                <select v-model="form.status_keluarga"
                  class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 appearance-none cursor-pointer"
                  :class="{ 'border-rose-300 bg-rose-50': form.errors.status_keluarga }">
                  <option value="" disabled>Pilih status</option>
                  <option v-for="s in statusKeluargaOpts" :key="s" :value="s">{{ s }}</option>
                </select>
                <p v-if="form.errors.status_keluarga" class="mt-1 text-[11px] text-rose-500 font-medium">{{ form.errors.status_keluarga }}</p>
              </div>
            </div>

          </div>
        </div>

        <!-- ── ACTION BUTTONS ── -->
        <div class="flex items-center justify-between pb-6">
          <p class="text-[11px] text-slate-400">
            Kolom bertanda <span class="text-rose-500 font-bold">*</span> wajib diisi.
          </p>
          <div class="flex items-center gap-2.5">
            <button type="button" onclick="history.back()"
              class="px-4 py-2.5 text-[12.5px] font-semibold bg-white border border-slate-200 text-slatFe-600 rounded-lg hover:bg-slate-50 hover:border-slate-300 transition-all shadow-sm">
              Batal
            </button>
            <button type="submit" :disabled="form.processing"
              class="inline-flex items-center gap-2 px-5 py-2.5 text-[12.5px] font-bold bg-[#0d1b3e] text-white rounded-lg shadow-sm hover:bg-[#162447] disabled:opacity-60 disabled:cursor-not-allowed transition-all">
              <svg v-if="form.processing" class="animate-spin" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M21 12a9 9 0 1 1-6.219-8.56"/>
              </svg>
              <svg v-else width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="20 6 9 17 4 12"/>
              </svg>
              {{ form.processing ? 'Menyimpan...' : 'Simpan Data' }}
            </button>
          </div>
        </div>

      </form>
    </div>
  </AuthenticatedLayout>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');
</style>