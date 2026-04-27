<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';

const props = defineProps({
  kartuKeluarga: Object,
});

const form = useForm({
  no_kk: props.kartuKeluarga.no_kk ?? '',
  alamat: props.kartuKeluarga.alamat ?? '',
  rt: props.kartuKeluarga.rt ?? '',
  rw: props.kartuKeluarga.rw ?? '',
  kelurahan: props.kartuKeluarga.kelurahan ?? '',
  kecamatan: props.kartuKeluarga.kecamatan ?? '',
  kota: props.kartuKeluarga.kota ?? '',
  provinsi: props.kartuKeluarga.provinsi ?? '',
  anggota: (props.kartuKeluarga.anggota ?? []).map(a => ({
    _key: a.id ?? (Date.now() + Math.random()),
    id: a.id ?? null,
    nik: a.nik ?? '',
    nama: a.nama ?? '',
    jenis_kelamin: a.jenis_kelamin ?? '',
    tempat_lahir: a.tempat_lahir ?? '',
    tanggal_lahir: a.tanggal_lahir ?? '',
    golongan_darah: a.golongan_darah ?? '',
    agama: a.agama ?? '',
    pendidikan: a.pendidikan ?? '',
    pekerjaan: a.pekerjaan ?? '',
    status_perkawinan: a.status_perkawinan ?? '',
    status_keluarga: a.status_keluarga ?? '',
    nama_ayah: a.nama_ayah ?? '',  // ← tambah
    nama_ibu: a.nama_ibu ?? '',    // ← tambah
    alamat: a.alamat ?? '',        // ← tambah
    is_alive: a.is_alive ?? true,
  })),
});

const notif = ref({ show: false, type: 'success', message: '' });

const showNotif = (type, message) => {
  notif.value = { show: true, type, message };
  setTimeout(() => { notif.value.show = false; }, type === 'error' ? 5000 : 3000);
};

const anggotaDefault = () => ({
  _key: Date.now() + Math.random(),
  id: null,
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
  nama_ayah: '',  // ← tambah
  nama_ibu: '',   // ← tambah
  alamat: '',     // ← tambah
  is_alive: true,
});

const tambahAnggota = () => form.anggota.push(anggotaDefault());

const hapusAnggota = (idx) => {
  const removed = form.anggota[idx];
  form.anggota.splice(idx, 1);
  if (removed.status_keluarga === 'Kepala Keluarga') {
    form.anggota.forEach(a => {
      if (a.status_keluarga === 'Kepala Keluarga') a.status_keluarga = '';
    });
  }
};

const jumlahKepala = computed(() => form.anggota.filter(a => a.status_keluarga === 'Kepala Keluarga').length);
const sudahAdaKepala = computed(() => jumlahKepala.value >= 1);

const hitungUmur = (tgl) => {
  if (!tgl) return null;
  const today = new Date(), lahir = new Date(tgl);
  let umur = today.getFullYear() - lahir.getFullYear();
  if (today.getMonth() < lahir.getMonth() || (today.getMonth() === lahir.getMonth() && today.getDate() < lahir.getDate())) umur--;
  return umur >= 0 ? umur : null;
};

const avatarBg = (nama) => {
  const list = ['bg-indigo-100 text-indigo-700', 'bg-sky-100 text-sky-700', 'bg-emerald-100 text-emerald-700', 'bg-violet-100 text-violet-700', 'bg-rose-100 text-rose-700'];
  return list[(nama?.charCodeAt(0) ?? 0) % list.length];
};

const statusOpts = ['Kepala Keluarga', 'Suami', 'Istri', 'Anak', 'Menantu', 'Cucu', 'Orang Tua', 'Mertua', 'Famili Lain', 'Pembantu', 'Lainnya'];
const agamaOpts = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
const pendidikanOpts = ['Tidak Sekolah', 'SD', 'SMP', 'SMA/SMK', 'D1', 'D2', 'D3', 'S1', 'S2', 'S3'];
const golDarahOpts = ['A', 'B', 'AB', 'O', '-'];
const perkawinanOpts = ['Belum Kawin', 'Kawin', 'Cerai Hidup', 'Cerai Mati'];

const submit = () => {
  if (form.anggota.length === 0) { showNotif('error', 'Minimal 1 anggota keluarga harus diisi'); return; }
  if (jumlahKepala.value !== 1) { showNotif('error', 'Harus tepat 1 Kepala Keluarga'); return; }

  const payload = {
    ...form,
    _method: 'PUT',
    anggota: form.anggota.map(a => ({
      id: a.id ?? null,
      nik: String(a.nik || ''),
      nama: String(a.nama || ''),
      jenis_kelamin: String(a.jenis_kelamin || ''),
      tempat_lahir: a.tempat_lahir ? String(a.tempat_lahir) : null,
      tanggal_lahir: a.tanggal_lahir || null,
      golongan_darah: a.golongan_darah ? String(a.golongan_darah) : null,
      agama: a.agama ? String(a.agama) : null,
      pendidikan: a.pendidikan ? String(a.pendidikan) : null,
      pekerjaan: a.pekerjaan ? String(a.pekerjaan) : null,
      status_perkawinan: a.status_perkawinan ? String(a.status_perkawinan) : null,
      status_keluarga: String(a.status_keluarga || ''),
      nama_ayah: a.nama_ayah ? String(a.nama_ayah) : null,  // ← tambah
      nama_ibu: a.nama_ibu ? String(a.nama_ibu) : null,     // ← tambah
      alamat: a.alamat ? String(a.alamat) : null,            // ← tambah
      is_alive: Boolean(a.is_alive),
    }))
  };

  form.put(route('kartu-keluarga.update', props.kartuKeluarga.id), {
    data: payload,
    preserveScroll: true,
    onSuccess: () => showNotif('success', 'Data KK berhasil diperbarui'),
    onError: (errors) => {
      let message = 'Terjadi kesalahan saat menyimpan';
      if (errors.server) {
        message = errors.server;
      } else if (errors.anggota) {
        message = errors.anggota;
      } else {
        const anggotaErrorKey = Object.keys(errors).find(k => k.startsWith('anggota.'));
        if (anggotaErrorKey) {
          const match = anggotaErrorKey.match(/anggota\.(\d+)\.(.+)/);
          if (match) {
            message = `Anggota #${parseInt(match[1]) + 1}: ${errors[anggotaErrorKey]}`;
          } else {
            message = errors[anggotaErrorKey];
          }
        } else {
          const kkErrorKey = Object.keys(errors).find(k => !k.startsWith('anggota.'));
          if (kkErrorKey) message = errors[kkErrorKey];
        }
      }
      showNotif('error', message);
    }
  });
};

onMounted(() => {
  if (form.anggota.length === 0) tambahAnggota();
});
</script>

<template>
  <AuthenticatedLayout>

    <Head :title="`Edit KK - ${kartuKeluarga.no_kk}`" />

    <template #header>
      <div class="flex items-center gap-1.5">
        <span class="text-[11px] font-semibold text-slate-400 uppercase tracking-widest">Dashboard</span>
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
          class="text-slate-300 shrink-0">
          <path d="M9 18l6-6-6-6" />
        </svg>
        <Link :href="route('kartu-keluarga.index')"
          class="text-[11px] font-semibold text-slate-400 uppercase tracking-widest hover:text-slate-600 transition-colors">
          Kartu Keluarga</Link>
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
          class="text-slate-300 shrink-0">
          <path d="M9 18l6-6-6-6" />
        </svg>
        <span class="text-[11px] font-bold text-slate-700 uppercase tracking-widest">Edit</span>
      </div>
    </template>

    <div class="min-h-screen bg-slate-50/60 px-5 lg:px-8 py-6" style="font-family: 'Plus Jakarta Sans', sans-serif;">

      <!-- PAGE HEADER -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
        <div>
          <h1 class="text-[18px] font-bold text-slate-900 tracking-tight">Edit Kartu Keluarga</h1>
          <p class="text-[12px] text-slate-500 mt-0.5">
            Perbarui data KK <span class="font-mono font-bold text-slate-700">{{ kartuKeluarga.no_kk }}</span>
          </p>
        </div>
        <div class="flex items-center gap-2 self-start sm:self-auto">
          <Link :href="route('kartu-keluarga.show', kartuKeluarga.id)"
            class="inline-flex items-center gap-2 px-3.5 py-2 rounded-lg border border-slate-200 bg-white text-slate-600 text-[12px] font-semibold shadow-sm hover:bg-slate-50 hover:border-slate-300 transition-all">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round">
              <path d="M19 12H5M12 19l-7-7 7-7" />
            </svg>
            Kembali
          </Link>
        </div>
      </div>

      <!-- TOAST -->
      <Transition enter-active-class="transition-all duration-300 ease-out" enter-from-class="opacity-0 translate-y-2"
        enter-to-class="opacity-100 translate-y-0" leave-active-class="transition-all duration-200 ease-in"
        leave-from-class="opacity-100" leave-to-class="opacity-0">
        <div v-if="notif.show"
          class="fixed top-5 right-5 z-50 px-4 py-3 rounded-xl shadow-lg text-white text-[12.5px] font-semibold flex items-center gap-2.5 max-w-xs"
          :class="notif.type === 'success' ? 'bg-emerald-500' : 'bg-rose-500'">
          <svg v-if="notif.type === 'success'" width="14" height="14" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="20 6 9 17 4 12" />
          </svg>
          <svg v-else width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
            stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
          </svg>
          {{ notif.message }}
        </div>
      </Transition>

      <!-- ERROR SERVER BANNER -->
      <div v-if="form.errors.server" class="mb-4 p-4 bg-rose-50 border border-rose-200 rounded-xl">
        <div class="flex items-start gap-2.5">
          <svg class="shrink-0 mt-0.5 text-rose-500" width="16" height="16" viewBox="0 0 24 24" fill="none"
            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10" />
            <line x1="12" y1="8" x2="12" y2="12" />
            <line x1="12" y1="16" x2="12.01" y2="16" />
          </svg>
          <div>
            <p class="text-[12px] font-bold text-rose-700">Terjadi Kesalahan Server</p>
            <p class="text-[11.5px] text-rose-600 mt-0.5">{{ form.errors.server }}</p>
          </div>
        </div>
      </div>

      <!-- FORM -->
      <form @submit.prevent="submit" class="space-y-4">

        <!-- SECTION 1: IDENTITAS KK -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
          <div class="flex items-center gap-3 px-5 py-3.5 border-b border-slate-100 bg-slate-50/70">
            <div class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center shrink-0">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                <rect x="2" y="7" width="20" height="14" rx="2.5" stroke="#4f46e5" stroke-width="1.8" />
                <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2" stroke="#4f46e5" stroke-width="1.8"
                  stroke-linecap="round" />
              </svg>
            </div>
            <div>
              <p class="text-[12.5px] font-bold text-slate-800">Identitas Kartu Keluarga</p>
              <p class="text-[11px] text-slate-400">Nomor unik 16 digit yang tertera pada KK fisik</p>
            </div>
          </div>
          <div class="px-5 py-5">
            <div class="max-w-xs">
              <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Nomor KK <span
                  class="text-rose-500">*</span></label>
              <input v-model="form.no_kk" type="text" maxlength="16" placeholder="0000 0000 0000 0000"
                class="w-full h-10 px-3 font-mono tracking-widest text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300 placeholder:font-normal"
                :class="{ 'border-rose-300 bg-rose-50 focus:border-rose-400 focus:ring-rose-100': form.errors.no_kk }" />
              <p v-if="form.errors.no_kk" class="mt-1 text-[11px] text-rose-500 font-medium">{{ form.errors.no_kk }}</p>
              <p class="mt-1.5 text-[11px] text-slate-400">Terdiri dari 16 digit angka.</p>
            </div>
          </div>
        </div>

        <!-- SECTION 2: ALAMAT -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
          <div class="flex items-center gap-3 px-5 py-3.5 border-b border-slate-100 bg-slate-50/70">
            <div class="w-8 h-8 rounded-lg bg-sky-50 flex items-center justify-center shrink-0">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z" stroke="#0284c7"
                  stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                <circle cx="12" cy="9" r="2.5" stroke="#0284c7" stroke-width="1.8" />
              </svg>
            </div>
            <div>
              <p class="text-[12.5px] font-bold text-slate-800">Alamat Domisili</p>
              <p class="text-[11px] text-slate-400">Alamat tempat tinggal sesuai dokumen KK</p>
            </div>
          </div>
          <div class="px-5 py-5 space-y-4">
            <div>
              <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Alamat Lengkap <span
                  class="text-rose-500">*</span></label>
              <textarea v-model="form.alamat" rows="2" placeholder="Nama jalan, nomor rumah, gang, blok, dll."
                class="w-full px-3 py-2.5 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none resize-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300"
                :class="{ 'border-rose-300 bg-rose-50': form.errors.alamat }"></textarea>
              <p v-if="form.errors.alamat" class="mt-1 text-[11px] text-rose-500 font-medium">{{ form.errors.alamat }}
              </p>
            </div>
            <div class="grid grid-cols-12 gap-3">
              <div class="col-span-6 sm:col-span-2">
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">RT <span
                    class="text-rose-500">*</span></label>
                <input v-model="form.rt" type="text" maxlength="5" placeholder="001"
                  class="w-full h-10 px-3 font-mono text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300"
                  :class="{ 'border-rose-300 bg-rose-50': form.errors.rt }" />
                <p v-if="form.errors.rt" class="mt-1 text-[11px] text-rose-500 font-medium">{{ form.errors.rt }}</p>
              </div>
              <div class="col-span-6 sm:col-span-2">
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">RW <span
                    class="text-rose-500">*</span></label>
                <input v-model="form.rw" type="text" maxlength="5" placeholder="001"
                  class="w-full h-10 px-3 font-mono text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300"
                  :class="{ 'border-rose-300 bg-rose-50': form.errors.rw }" />
                <p v-if="form.errors.rw" class="mt-1 text-[11px] text-rose-500 font-medium">{{ form.errors.rw }}</p>
              </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Kelurahan / Desa <span
                    class="text-rose-500">*</span></label>
                <input v-model="form.kelurahan" type="text" placeholder="Nama kelurahan / desa"
                  class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300"
                  :class="{ 'border-rose-300 bg-rose-50': form.errors.kelurahan }" />
                <p v-if="form.errors.kelurahan" class="mt-1 text-[11px] text-rose-500 font-medium">{{
                  form.errors.kelurahan
                  }}</p>
              </div>
              <div>
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Kecamatan <span
                    class="text-rose-500">*</span></label>
                <input v-model="form.kecamatan" type="text" placeholder="Nama kecamatan"
                  class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300"
                  :class="{ 'border-rose-300 bg-rose-50': form.errors.kecamatan }" />
                <p v-if="form.errors.kecamatan" class="mt-1 text-[11px] text-rose-500 font-medium">{{
                  form.errors.kecamatan
                  }}</p>
              </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
              <div>
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Kota / Kabupaten <span
                    class="text-rose-500">*</span></label>
                <input v-model="form.kota" type="text" placeholder="Nama kota / kabupaten"
                  class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300"
                  :class="{ 'border-rose-300 bg-rose-50': form.errors.kota }" />
                <p v-if="form.errors.kota" class="mt-1 text-[11px] text-rose-500 font-medium">{{ form.errors.kota }}</p>
              </div>
              <div>
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Provinsi <span
                    class="text-rose-500">*</span></label>
                <input v-model="form.provinsi" type="text" placeholder="Nama provinsi"
                  class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300"
                  :class="{ 'border-rose-300 bg-rose-50': form.errors.provinsi }" />
                <p v-if="form.errors.provinsi" class="mt-1 text-[11px] text-rose-500 font-medium">{{
                  form.errors.provinsi }}
                </p>
              </div>
            </div>
          </div>
        </div>

        <!-- SECTION 3: ANGGOTA KELUARGA -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
          <div class="flex items-center gap-3 px-5 py-3.5 border-b border-slate-100 bg-slate-50/70">
            <div class="w-8 h-8 rounded-lg bg-emerald-50 flex items-center justify-center shrink-0">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
                <path
                  d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 7a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"
                  stroke="#059669" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
              </svg>
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-2">
                <p class="text-[12.5px] font-bold text-slate-800">Anggota Keluarga</p>
                <span v-if="form.anggota.length > 0"
                  class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-100 text-[10px] font-bold">
                  {{ form.anggota.length }} jiwa
                </span>
              </div>
              <p class="text-[11px] text-slate-400">Data seluruh anggota yang tercantum dalam KK</p>
            </div>
            <button type="button" @click="tambahAnggota"
              class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-[#0d1b3e] text-white text-[11.5px] font-bold rounded-lg hover:bg-[#162447] transition-all shadow-sm shrink-0">
              <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19" />
                <line x1="5" y1="12" x2="19" y2="12" />
              </svg>
              Tambah Anggota
            </button>
          </div>

          <!-- Warning -->
          <div v-if="form.anggota.length > 0 && !sudahAdaKepala" class="mx-5 mt-4">
            <div class="flex items-start gap-2.5 bg-amber-50 border border-amber-200 rounded-xl px-4 py-3">
              <svg class="shrink-0 mt-0.5 text-amber-500" width="14" height="14" viewBox="0 0 24 24" fill="none"
                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z" />
                <line x1="12" y1="9" x2="12" y2="13" />
                <line x1="12" y1="17" x2="12.01" y2="17" />
              </svg>
              <p class="text-[11.5px] text-amber-700 font-medium">
                Pastikan salah satu anggota memiliki status <strong>Kepala Keluarga</strong> sebelum menyimpan.
              </p>
            </div>
          </div>

          <!-- Daftar Anggota -->
          <div v-if="form.anggota.length > 0" class="divide-y divide-slate-100 mt-2">
            <div v-for="(anggota, idx) in form.anggota" :key="anggota._key" class="px-5 py-5 space-y-4">

              <!-- Avatar + Hapus -->
              <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                  <div class="w-9 h-9 rounded-xl flex items-center justify-center text-[11px] font-extrabold shrink-0"
                    :class="avatarBg(anggota.nama)">
                    {{ anggota.nama ? anggota.nama.slice(0, 2).toUpperCase() : (idx + 1) }}
                  </div>
                  <div>
                    <div class="flex items-center gap-2">
                      <p class="text-[13px] font-bold text-slate-800 leading-tight">{{ anggota.nama || `Anggota ${idx +
                        1}`
                        }}</p>
                      <span v-if="!anggota.id"
                        class="px-1.5 py-0.5 rounded bg-sky-50 text-sky-600 border border-sky-100 text-[9px] font-bold uppercase tracking-wide">Baru</span>
                    </div>
                    <p class="text-[11px] text-slate-400 mt-0.5">
                      {{ anggota.status_keluarga || 'Status belum dipilih' }}
                      <template v-if="hitungUmur(anggota.tanggal_lahir) !== null">
                        <span class="mx-1 text-slate-300">·</span>{{ hitungUmur(anggota.tanggal_lahir) }} tahun
                      </template>
                    </p>
                  </div>
                </div>
                <button type="button" @click="hapusAnggota(idx)"
                  class="p-2 rounded-lg text-slate-400 hover:text-rose-500 hover:bg-rose-50 transition-all">
                  <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M3 6h18M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                    <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                  </svg>
                </button>
              </div>

              <!-- Identitas -->
              <div class="flex items-center gap-2"><span
                  class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Identitas</span>
                <div class="flex-1 h-px bg-slate-100"></div>
              </div>

              <div class="grid grid-cols-12 gap-3">
                <div class="col-span-12 sm:col-span-4">
                  <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">NIK <span
                      class="text-rose-500">*</span></label>
                  <input v-model="anggota.nik" type="text" maxlength="16" placeholder="16 digit NIK"
                    class="w-full h-10 px-3 font-mono text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300 placeholder:font-normal"
                    :class="{ 'border-rose-300 bg-rose-50': form.errors[`anggota.${idx}.nik`] }" />
                  <p v-if="form.errors[`anggota.${idx}.nik`]" class="mt-1 text-[11px] text-rose-500 font-medium">{{
                    form.errors[`anggota.${idx}.nik`] }}</p>
                </div>
                <div class="col-span-12 sm:col-span-8">
                  <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Nama Lengkap <span
                      class="text-rose-500">*</span></label>
                  <input v-model="anggota.nama" type="text" placeholder="Nama sesuai dokumen"
                    class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300"
                    :class="{ 'border-rose-300 bg-rose-50': form.errors[`anggota.${idx}.nama`] }" />
                  <p v-if="form.errors[`anggota.${idx}.nama`]" class="mt-1 text-[11px] text-rose-500 font-medium">{{
                    form.errors[`anggota.${idx}.nama`] }}</p>
                </div>
              </div>

              <div class="grid grid-cols-12 gap-3">
                <div class="col-span-6 sm:col-span-3">
                  <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Jenis Kelamin <span
                      class="text-rose-500">*</span></label>
                  <select v-model="anggota.jenis_kelamin"
                    class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 appearance-none cursor-pointer"
                    :class="{ 'border-rose-300 bg-rose-50': form.errors[`anggota.${idx}.jenis_kelamin`] }">
                    <option value="" disabled>Pilih</option>
                    <option value="L">Laki-laki</option>
                    <option value="P">Perempuan</option>
                  </select>
                </div>
                <div class="col-span-6 sm:col-span-2">
                  <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Gol. Darah</label>
                  <select v-model="anggota.golongan_darah"
                    class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 appearance-none cursor-pointer">
                    <option value="">—</option>
                    <option v-for="g in golDarahOpts" :key="g" :value="g">{{ g }}</option>
                  </select>
                </div>
                <div class="col-span-12 sm:col-span-4">
                  <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Tempat Lahir</label>
                  <input v-model="anggota.tempat_lahir" type="text" placeholder="Kota kelahiran"
                    class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300" />
                </div>
                <div class="col-span-12 sm:col-span-3">
                  <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Tanggal Lahir</label>
                  <input v-model="anggota.tanggal_lahir" type="date"
                    class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100" />
                </div>
              </div>

              <!-- Data Lainnya -->
              <div class="flex items-center gap-2"><span
                  class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Data Lainnya</span>
                <div class="flex-1 h-px bg-slate-100"></div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div>
                  <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Agama</label>
                  <select v-model="anggota.agama"
                    class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 appearance-none cursor-pointer">
                    <option value="">— Pilih —</option>
                    <option v-for="a in agamaOpts" :key="a" :value="a">{{ a }}</option>
                  </select>
                </div>
                <div>
                  <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Pendidikan</label>
                  <select v-model="anggota.pendidikan"
                    class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 appearance-none cursor-pointer">
                    <option value="">— Pilih —</option>
                    <option v-for="p in pendidikanOpts" :key="p" :value="p">{{ p }}</option>
                  </select>
                </div>
                <div>
                  <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Pekerjaan</label>
                  <input v-model="anggota.pekerjaan" type="text" placeholder="Contoh: Wiraswasta"
                    class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300" />
                </div>
              </div>

              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Status Perkawinan</label>
                  <select v-model="anggota.status_perkawinan"
                    class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 appearance-none cursor-pointer">
                    <option value="">— Pilih —</option>
                    <option v-for="s in perkawinanOpts" :key="s" :value="s">{{ s }}</option>
                  </select>
                </div>
                <div>
                  <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Status Keluarga <span
                      class="text-rose-500">*</span></label>
                  <select v-model="anggota.status_keluarga"
                    class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 appearance-none cursor-pointer"
                    :class="{ 'border-rose-300 bg-rose-50': form.errors[`anggota.${idx}.status_keluarga`] }">
                    <option value="" disabled>— Pilih —</option>
                    <option v-for="s in statusOpts" :key="s" :value="s"
                      :disabled="s === 'Kepala Keluarga' && sudahAdaKepala && anggota.status_keluarga !== 'Kepala Keluarga'">
                      {{ s }}
                    </option>
                  </select>
                  <p v-if="form.errors[`anggota.${idx}.status_keluarga`]"
                    class="mt-1 text-[11px] text-rose-500 font-medium">{{ form.errors[`anggota.${idx}.status_keluarga`]
                    }}
                  </p>
                </div>
              </div>

              <!-- ← TAMBAHAN: Nama Ayah & Nama Ibu -->
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                  <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Nama Ayah</label>
                  <input v-model="anggota.nama_ayah" type="text" placeholder="Nama ayah kandung"
                    class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300" />
                </div>
                <div>
                  <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Nama Ibu</label>
                  <input v-model="anggota.nama_ibu" type="text" placeholder="Nama ibu kandung"
                    class="w-full h-10 px-3 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300" />
                </div>
              </div>

              <!-- ← TAMBAHAN: Alamat per anggota -->
              <div>
                <label class="block text-[11.5px] font-semibold text-slate-600 mb-1.5">Alamat (jika berbeda dengan
                  KK)</label>
                <textarea v-model="anggota.alamat" rows="2" placeholder="Kosongkan jika sama dengan alamat KK"
                  class="w-full px-3 py-2.5 text-[13px] text-slate-900 bg-white border border-slate-200 rounded-lg outline-none resize-none transition focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 placeholder:text-slate-300"></textarea>
              </div>

              <!-- Status Hidup -->
              <div class="flex items-center gap-3">
                <label class="relative inline-flex items-center cursor-pointer">
                  <input type="checkbox" v-model="anggota.is_alive" class="sr-only peer" />
                  <div
                    class="w-9 h-5 bg-slate-200 peer-focus:outline-none peer-focus:ring-2 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-slate-300 after:border after:rounded-full after:h-4 after:w-4 after:transition-all peer-checked:bg-emerald-500">
                  </div>
                </label>
                <span class="text-[12px] font-semibold text-slate-600">{{ anggota.is_alive ? 'Masih Hidup' : 'SudahMeninggal' }}</span>
              </div>

            </div>
          </div>

          <!-- Empty -->
          <div v-if="form.anggota.length === 0" class="py-16 flex flex-col items-center">
            <div
              class="w-14 h-14 rounded-2xl bg-slate-50 border border-slate-100 flex items-center justify-center mb-4">
              <svg class="text-slate-300" width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="1.5">
                <path
                  d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 7a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
              </svg>
            </div>
            <p class="text-[13px] font-bold text-slate-600">Belum ada anggota keluarga</p>
            <p class="text-[11.5px] text-slate-400 mt-1">Klik <strong class="text-slate-600">"Tambah Anggota"</strong>
              untuk
              mulai menambahkan.</p>
          </div>
        </div>

        <!-- TOMBOL SUBMIT -->
        <div class="flex items-center justify-between pb-6">
          <Link :href="route('kartu-keluarga.show', kartuKeluarga.id)"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-lg border border-slate-200 bg-white text-slate-600 text-[12.5px] font-semibold hover:bg-slate-50 transition-all shadow-sm">
            Batal
          </Link>
          <button type="submit" :disabled="form.processing"
            class="inline-flex items-center gap-2 px-5 py-2.5 bg-[#0d1b3e] text-white text-[13px] font-bold rounded-lg hover:bg-[#162447] disabled:opacity-60 disabled:cursor-not-allowed transition-all shadow-sm">
            <svg v-if="form.processing" class="animate-spin" width="14" height="14" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2">
              <path d="M21 12a9 9 0 1 1-6.219-8.56" />
            </svg>
            <svg v-else width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
              stroke-linecap="round" stroke-linejoin="round">
              <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v14a2 2 0 0 1-2 2z" />
              <polyline points="17 21 17 13 7 13 7 21" />
              <polyline points="7 3 7 8 15 8" />
            </svg>
            {{ form.processing ? 'Menyimpan...' : 'Simpan Perubahan' }}
          </button>
        </div>

      </form>
    </div>
  </AuthenticatedLayout>
</template>