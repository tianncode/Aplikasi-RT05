<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref } from 'vue';

const props = defineProps({
  kartuKeluarga: Object,
});

const showDeleteModal = ref(false);
const deleteTarget = ref(null);

const loading = ref(false)

function confirmDelete() {
  loading.value = true
  router.delete(route('kartu-keluarga.destroy', selected.value.id), {
    onFinish: () => {
      loading.value = false
      showDelete.value = false
    },
  })
}


const cancelDelete = () => {
  showDeleteModal.value = false;
  deleteTarget.value = null;
};

const executeDelete = () => {
  if (deleteTarget.value === null) {
    router.delete(route('kartu-keluarga.destroy', props.kartuKeluarga.id), {
      onSuccess: () => { showDeleteModal.value = false; }
    });
  } else {
    const anggotaId = props.kartuKeluarga.anggota[deleteTarget.value].id;
    router.delete(route('anggota.destroy', anggotaId), {
      preserveScroll: true,
      onSuccess: () => { showDeleteModal.value = false; deleteTarget.value = null; }
    });
  }
};

const hitungUmur = (tgl) => {
  if (!tgl) return null;
  const today = new Date(), lahir = new Date(tgl);
  let umur = today.getFullYear() - lahir.getFullYear();
  if (today.getMonth() < lahir.getMonth() ||
    (today.getMonth() === lahir.getMonth() && today.getDate() < lahir.getDate())) umur--;
  return umur >= 0 ? umur : null;
};

const formatTanggal = (tgl) => {
  if (!tgl) return '—';
  return new Date(tgl).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
};

const getInitials = (nama) => {
  if (!nama) return '?';
  return nama.split(' ').slice(0, 2).map(n => n[0]).join('').toUpperCase();
};

const avatarColor = (idx) => {
  const colors = [
    ['#e0e7ff', '#4f46e5'],
    ['#dcfce7', '#16a34a'],
    ['#fef3c7', '#d97706'],
    ['#fce7f3', '#db2777'],
    ['#e0f2fe', '#0284c7'],
    ['#f3e8ff', '#9333ea'],
  ];
  return colors[idx % colors.length];
};

const printDoc = () => window.print();

const kepalaKeluarga = props.kartuKeluarga.anggota?.find(a => a.status_keluarga === 'Kepala Keluarga');
</script>

<template>
  <AuthenticatedLayout>

    <Head :title="`Kartu Keluarga - ${kartuKeluarga.no_kk}`" />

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
        <span class="text-[11px] font-bold text-slate-700 uppercase tracking-widest">Detail</span>
      </div>
    </template>

    <div class="min-h-screen bg-slate-50 py-4 px-2 sm:px-3 lg:px-4" style="font-family: 'Plus Jakarta Sans',
      sans-serif;">
      <div class="w-full px-6 lg:px-10">

        <!-- TOP BAR -->
        <div class="flex items-center justify-between mb-6 no-print">
          <Link :href="route('kartu-keluarga.index')"
            class="inline-flex items-center gap-2 text-slate-500 hover:text-slate-800 text-[13px] font-semibold transition-colors">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
              stroke-linecap="round" stroke-linejoin="round">
              <path d="M19 12H5M12 19l-7-7 7-7" />
            </svg>
            Kembali
          </Link>
          <div class="flex items-center gap-2">
            <button @click="printDoc"
              class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-slate-200 text-slate-600 text-[12.5px] font-semibold shadow-sm hover:bg-slate-50 transition-all">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <polyline points="6 9 6 2 18 2 18 9" />
                <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2" />
                <rect x="6" y="14" width="12" height="8" />
              </svg>
              Cetak
            </button>
            <Link :href="route('kartu-keluarga.edit', kartuKeluarga.id)"
              class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-indigo-600 text-white text-[12.5px] font-semibold shadow-sm hover:bg-indigo-700 transition-all">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                <path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z" />
              </svg>
              Edit KK
            </Link>
            <button @click="confirmDelete(null)"
              class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white border border-rose-200 text-rose-500 text-[12.5px] font-semibold shadow-sm hover:bg-rose-50 transition-all">
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 6h18M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
              </svg>
              Hapus
            </button>
          </div>
        </div>

        <!-- HERO CARD -->
        <div class="rounded-2xl overflow-hidden mb-5 shadow-sm border border-slate-200 bg-white">
          <div class="px-7 py-6 flex items-center gap-6">
            <div
              class="shrink-0 w-14 h-14 rounded-2xl flex items-center justify-center text-3xl shadow-sm border border-slate-100 bg-slate-50">
              🇮🇩
            </div>
            <div class="flex-1 min-w-0">
              <div class="flex items-center gap-3">
                <span class="text-[10.5px] font-bold text-slate-400 uppercase tracking-widest">Kartu Keluarga</span>
                <span class="h-1 w-1 rounded-full bg-slate-300"></span>
                <span class="text-[10.5px] font-bold text-slate-400 uppercase tracking-widest">Republik Indonesia</span>
              </div>
              <p class="text-[24px] font-black text-slate-900 font-mono tracking-[0.1em] mt-1 leading-none">
                {{ kartuKeluarga.no_kk }}
              </p>
              <p class="text-[13px] text-slate-500 mt-1.5">
                Kepala Keluarga: <span class="font-bold text-slate-800">{{ kepalaKeluarga?.nama || '—' }}</span>
              </p>
            </div>
            <div class="shrink-0 px-6 py-4 rounded-2xl bg-indigo-50 border border-indigo-100 text-center">
              <p class="text-[28px] font-black text-indigo-700 leading-none">{{ kartuKeluarga.anggota?.length || 0 }}
              </p>
              <p class="text-[10px] font-bold text-indigo-400 uppercase tracking-wide mt-1">Anggota</p>
            </div>
          </div>
        </div>

        <!-- INFO ROW -->
        <div class="grid grid-cols-3 gap-5 mb-5">

          <!-- Alamat -->
          <div class="col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
            <div class="flex items-center gap-2.5 mb-4">
              <div class="w-7 h-7 rounded-lg bg-sky-100 flex items-center justify-center">
                <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#0284c7" stroke-width="2.5"
                  stroke-linecap="round" stroke-linejoin="round">
                  <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z" />
                  <circle cx="12" cy="10" r="3" />
                </svg>
              </div>
              <h2 class="text-[13px] font-bold text-slate-700">Alamat Domisili</h2>
            </div>
            <p class="text-[15px] font-bold text-slate-800 leading-snug mb-4">{{ kartuKeluarga.alamat }}</p>
            <div class="grid grid-cols-2 gap-2.5">
              <div v-for="(item, i) in [
                { label: 'RT / RW', value: `${kartuKeluarga.rt} / ${kartuKeluarga.rw}` },
                { label: 'Kelurahan / Desa', value: kartuKeluarga.kelurahan },
                { label: 'Kecamatan', value: kartuKeluarga.kecamatan },
                { label: 'Kota / Kabupaten', value: kartuKeluarga.kota },
                { label: 'Provinsi', value: kartuKeluarga.provinsi },
              ]" :key="i" class="bg-slate-50 rounded-xl px-4 py-3 border border-slate-100">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">{{ item.label }}</p>
                <p class="text-[13px] font-bold text-slate-800 mt-0.5">{{ item.value || '—' }}</p>
              </div>
            </div>
          </div>

          <!-- Right column -->
          <div class="flex flex-col gap-4">
            <!-- Kepala Keluarga -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
              <div class="flex items-center gap-2.5 mb-3">
                <div class="w-7 h-7 rounded-lg bg-amber-100 flex items-center justify-center">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#d97706" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                    <circle cx="12" cy="7" r="4" />
                  </svg>
                </div>
                <h2 class="text-[13px] font-bold text-slate-700">Kepala Keluarga</h2>
              </div>
              <div v-if="kepalaKeluarga" class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl flex items-center justify-center font-black text-[12px] shrink-0"
                  :style="`background: ${avatarColor(0)[0]}; color: ${avatarColor(0)[1]}`">
                  {{ getInitials(kepalaKeluarga.nama) }}
                </div>
                <div>
                  <p class="text-[14px] font-bold text-slate-900 leading-tight">{{ kepalaKeluarga.nama }}</p>
                  <p class="text-[11px] text-slate-400 font-mono mt-0.5">{{ kepalaKeluarga.nik || '—' }}</p>
                </div>
              </div>
              <p v-else class="text-[13px] text-slate-400 italic">Belum ditentukan</p>
            </div>

            <!-- Komposisi JK -->
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
              <div class="flex items-center gap-2.5 mb-3">
                <div class="w-7 h-7 rounded-lg bg-violet-100 flex items-center justify-center">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#7c3aed" stroke-width="2.5"
                    stroke-linecap="round" stroke-linejoin="round">
                    <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                    <circle cx="9" cy="7" r="4" />
                    <path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                  </svg>
                </div>
                <h2 class="text-[13px] font-bold text-slate-700">Komposisi</h2>
              </div>
              <div class="flex gap-3">
                <div class="flex-1 rounded-xl bg-blue-50 border border-blue-100 py-3 text-center">
                  <p class="text-[22px] font-black text-blue-700 leading-none">{{kartuKeluarga.anggota?.filter(a =>
                    a.jenis_kelamin === 'L').length || 0}}</p>
                  <p class="text-[10px] font-bold text-blue-400 uppercase tracking-wide mt-1">Laki-laki</p>
                </div>
                <div class="flex-1 rounded-xl bg-rose-50 border border-rose-100 py-3 text-center">
                  <p class="text-[22px] font-black text-rose-500 leading-none">{{kartuKeluarga.anggota?.filter(a =>
                    a.jenis_kelamin === 'P').length || 0}}</p>
                  <p class="text-[10px] font-bold text-rose-400 uppercase tracking-wide mt-1">Perempuan</p>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- ANGGOTA TABLE CARD -->
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

          <div class="px-6 py-4 border-b border-slate-100 flex items-center gap-3">
            <div class="w-7 h-7 rounded-lg bg-emerald-100 flex items-center justify-center">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="#059669" stroke-width="2.5"
                stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="3" width="18" height="18" rx="2" />
                <path d="M3 9h18M9 21V9" />
              </svg>
            </div>
            <h2 class="text-[13px] font-bold text-slate-700">Data Anggota Keluarga</h2>
            <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[11px] font-bold">{{
              kartuKeluarga.anggota?.length || 0 }} jiwa</span>
          </div>

          <div v-if="!kartuKeluarga.anggota?.length" class="py-16 text-center">
            <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center mx-auto mb-3">
              <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="#94a3b8" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                <circle cx="9" cy="7" r="4" />
              </svg>
            </div>
            <p class="text-[13px] text-slate-400 font-medium">Belum ada anggota keluarga tercatat.</p>
          </div>

          <div v-else class="overflow-x-auto">
            <table class="w-full">
              <thead>
                <tr class="border-b border-slate-100 bg-slate-50/80">
                  <th class="th-cell w-10 text-center">#</th>
                  <th class="th-cell">Nama &amp; NIK</th>
                  <th class="th-cell text-center">JK</th>
                  <th class="th-cell">Tempat, Tgl Lahir</th>
                  <th class="th-cell text-center">Gol. Darah</th>
                  <th class="th-cell">Agama</th>
                  <th class="th-cell">Pendidikan</th>
                  <th class="th-cell">Pekerjaan</th>
                  <th class="th-cell">Status Kawin</th>
                  <th class="th-cell">Hub. Keluarga</th>
                  <th class="th-cell no-print w-10"></th>
                </tr>
              </thead>
              <tbody>
                <tr v-for="(anggota, idx) in kartuKeluarga.anggota" :key="anggota.id"
                  class="border-b border-slate-50 hover:bg-slate-50/60 transition-colors group">

                  <td class="td-cell text-center">
                    <span class="text-[12px] font-bold text-slate-400">{{ idx + 1 }}</span>
                  </td>

                  <td class="td-cell">
                    <div class="flex items-center gap-3">
                      <div class="w-9 h-9 rounded-xl flex items-center justify-center font-black text-[11px] shrink-0"
                        :style="`background: ${avatarColor(idx)[0]}; color: ${avatarColor(idx)[1]}`">
                        {{ getInitials(anggota.nama) }}
                      </div>
                      <div>
                        <div class="flex items-center gap-1.5">
                          <span class="text-[13px] font-bold text-slate-900">{{ anggota.nama }}</span>
                          <span v-if="!anggota.is_alive"
                            class="text-[9px] font-bold px-1.5 py-0.5 bg-slate-200 text-slate-500 rounded-full uppercase">Alm.</span>
                        </div>
                        <p class="text-[11px] text-slate-400 font-mono mt-0.5">{{ anggota.nik || 'NIK belum diisi' }}
                        </p>
                      </div>
                    </div>
                  </td>

                  <td class="td-cell text-center">
                    <span
                      :class="['inline-flex items-center justify-center w-7 h-7 rounded-lg text-[11px] font-black', anggota.jenis_kelamin === 'L' ? 'bg-blue-100 text-blue-700' : 'bg-rose-100 text-rose-600']">
                      {{ anggota.jenis_kelamin || '—' }}
                    </span>
                  </td>

                  <td class="td-cell">
                    <p class="text-[12.5px] font-semibold text-slate-700">{{ anggota.tempat_lahir || '—' }}</p>
                    <p class="text-[11px] text-slate-400 mt-0.5">{{ formatTanggal(anggota.tanggal_lahir) }}</p>
                    <p v-if="hitungUmur(anggota.tanggal_lahir) !== null" class="text-[10px] text-slate-400 mt-0.5">{{
                      hitungUmur(anggota.tanggal_lahir) }} tahun</p>
                  </td>

                  <td class="td-cell text-center">
                    <span
                      class="inline-flex items-center justify-center w-8 h-8 rounded-lg bg-red-50 border border-red-100 text-[12px] font-black text-red-500">
                      {{ anggota.golongan_darah || '—' }}
                    </span>
                  </td>

                  <td class="td-cell"><span class="text-[12.5px] text-slate-700">{{ anggota.agama || '—' }}</span></td>
                  <td class="td-cell"><span class="text-[12.5px] text-slate-700">{{ anggota.pendidikan || '—' }}</span>
                  </td>
                  <td class="td-cell"><span class="text-[12.5px] text-slate-700">{{ anggota.pekerjaan || '—' }}</span>
                  </td>
                  <td class="td-cell"><span class="text-[12.5px] text-slate-700">{{ anggota.status_perkawinan || '—'
                      }}</span></td>

                  <td class="td-cell">
                    <span
                      :class="['inline-block px-2.5 py-1 rounded-lg text-[11px] font-bold', anggota.status_keluarga === 'Kepala Keluarga' ? 'bg-amber-100 text-amber-700' : 'bg-slate-100 text-slate-600']">
                      {{ anggota.status_keluarga || '—' }}
                    </span>
                  </td>

                  <td class="td-cell text-center no-print">
                    <button @click="confirmDelete(idx)"
                      class="p-1.5 rounded-lg text-slate-300 hover:text-rose-500 hover:bg-rose-50 transition-all opacity-0 group-hover:opacity-100">
                      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                      </svg>
                    </button>
                  </td>

                </tr>
              </tbody>
            </table>
          </div>

          <div class="px-6 py-3 bg-slate-50/60 border-t border-slate-100 flex items-center justify-between">
            <p class="text-[11.5px] text-slate-400">
              Total <span class="font-bold text-slate-700">{{ kartuKeluarga.anggota?.length || 0 }} anggota</span>
              keluarga
            </p>
            <p class="text-[11px] text-slate-400 font-mono no-print">
              KK: {{ kartuKeluarga.no_kk }} &middot; {{ new Date().toLocaleDateString('id-ID', {
                day: 'numeric', month:
                  'long', year: 'numeric'
              }) }}
            </p>
          </div>
        </div>

      </div>
    </div>

    <!-- ── MODAL DELETE ── -->
    <transition enter-active-class="transition duration-150 ease-out" enter-from-class="opacity-0"
      enter-to-class="opacity-100" leave-active-class="transition duration-100 ease-in" leave-from-class="opacity-100"
      leave-to-class="opacity-0">
      <div v-if="showDelete" class="fixed inset-0 z-50 flex items-center justify-center">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm" @click="showDelete = false"></div>
        <div class="relative bg-white rounded-xl shadow-2xl p-5 w-full max-w-sm space-y-4 mx-4 border border-slate-100">
          <div class="flex items-center gap-3">
            <div class="w-9 h-9 rounded-lg bg-rose-50 flex items-center justify-center shrink-0">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ef4444" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 6h18M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
              </svg>
            </div>
            <div>
              <h3 class="font-bold text-slate-900 text-[14px]">Hapus Kartu Keluarga</h3>
              <p class="text-[11.5px] text-slate-500">Tindakan ini tidak dapat dibatalkan.</p>
            </div>
          </div>
          <p class="text-[12px] text-slate-600 bg-slate-50 rounded-md px-3 py-2.5">
            Yakin ingin menghapus KK dengan nomor
            <span class="font-mono font-bold text-slate-900">{{ selected?.no_kk }}</span>?
          </p>
          <div class="flex justify-end gap-2">
            <button @click="showDelete = false" :disabled="loading"
              class="px-4 py-2 text-[12px] font-semibold bg-slate-100 text-slate-700 rounded-md hover:bg-slate-200 transition-colors disabled:opacity-60 disabled:cursor-not-allowed">
              Batal
            </button>
            <button @click="confirmDelete" :disabled="loading"
              class="px-4 py-2 text-[12px] font-bold bg-rose-500 text-white rounded-md hover:bg-rose-600 transition-colors disabled:opacity-60 disabled:cursor-not-allowed flex items-center gap-1.5">
              <svg v-if="loading" class="animate-spin w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                stroke-width="2.5">
                <path
                  d="M12 2v4M12 18v4M4.93 4.93l2.83 2.83M16.24 16.24l2.83 2.83M2 12h4M18 12h4M4.93 19.07l2.83-2.83M16.24 7.76l2.83-2.83" />
              </svg>
              {{ loading ? 'Menghapus...' : 'Hapus' }}
            </button>
          </div>
        </div>
      </div>
    </transition>

  </AuthenticatedLayout>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800;900&display=swap');

.th-cell {
  padding: 10px 14px;
  font-size: 10.5px;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.07em;
  color: #94a3b8;
  text-align: left;
  white-space: nowrap;
}

.td-cell {
  padding: 13px 14px;
  vertical-align: middle;
}

@media print {
  .no-print {
    display: none !important;
  }
}
</style>