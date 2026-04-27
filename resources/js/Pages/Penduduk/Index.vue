<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch, computed } from 'vue';

const props = defineProps({
  penduduk: Object,
  filters: Object,
  stats: {
    type: Object,
    default: () => ({ laki: 0, perempuan: 0, aktif: 0 }),
  },
});

const search = ref(props.filters?.search ?? '');
const filterJK = ref(props.filters?.jenis_kelamin ?? '');
const filterStatus = ref(props.filters?.status_keluarga ?? '');
const filterAgama = ref(props.filters?.agama ?? '');
const filterHidup = ref(props.filters?.is_alive ?? '');
const filterUmurMin = ref(props.filters?.umur_min ?? '');
const filterUmurMax = ref(props.filters?.umur_max ?? '');
const showFilter = ref(false);
const showExport = ref(false);

const activeFilterCount = computed(() =>
  [filterJK.value, filterStatus.value, filterAgama.value,
  filterHidup.value, filterUmurMin.value, filterUmurMax.value]
    .filter(Boolean).length
);

const sendFilters = () => {
  router.get(route('penduduk.index'), {
    search: search.value,
    jenis_kelamin: filterJK.value,
    status_keluarga: filterStatus.value,
    agama: filterAgama.value,
    is_alive: filterHidup.value,
    umur_min: filterUmurMin.value,
    umur_max: filterUmurMax.value,
  }, { preserveState: true, replace: true });
};

let timeout;
watch(search, () => { clearTimeout(timeout); timeout = setTimeout(sendFilters, 400); });
watch([filterJK, filterStatus, filterAgama, filterHidup, filterUmurMin, filterUmurMax], sendFilters);

const resetFilters = () => {
  search.value = ''; filterJK.value = ''; filterStatus.value = '';
  filterAgama.value = ''; filterHidup.value = '';
  filterUmurMin.value = ''; filterUmurMax.value = '';
};

const hitungUmur = (tgl) => {
  if (!tgl) return null;
  const today = new Date();
  const lahir = new Date(tgl);
  let umur = today.getFullYear() - lahir.getFullYear();
  const belumUltah = today.getMonth() < lahir.getMonth() ||
    (today.getMonth() === lahir.getMonth() && today.getDate() < lahir.getDate());
  if (belumUltah) umur--;
  return umur;
};

const avatarColor = (nama) => {
  const c = [
    'bg-slate-100 text-slate-700',
    'bg-blue-50 text-blue-700',
    'bg-indigo-50 text-indigo-700',
    'bg-emerald-50 text-emerald-700',
    'bg-rose-50 text-rose-700',
  ];
  return c[(nama?.charCodeAt(0) ?? 0) % c.length];
};

const jkBadge = (jk) => jk === 'L'
  ? 'bg-blue-50 text-blue-700 border border-blue-100'
  : 'bg-pink-50 text-pink-700 border border-pink-100';

const umurKategori = (umur) => {
  if (umur === null) return { label: '—', class: 'text-slate-400' };
  if (umur < 5) return { label: `${umur} thn`, class: 'text-indigo-700 font-semibold' };
  if (umur < 18) return { label: `${umur} thn`, class: 'text-blue-700 font-semibold' };
  if (umur < 60) return { label: `${umur} thn`, class: 'text-slate-800 font-semibold' };
  return { label: `${umur} thn`, class: 'text-orange-700 font-semibold' };
};

const hapus = (id) => {
  if (confirm('Yakin ingin menghapus data penduduk ini?'))
    router.delete(route('penduduk.destroy', id));
};

const doExport = (format) => {
  const params = new URLSearchParams({
    search: search.value, jenis_kelamin: filterJK.value,
    status_keluarga: filterStatus.value, agama: filterAgama.value,
    is_alive: filterHidup.value, umur_min: filterUmurMin.value,
    umur_max: filterUmurMax.value, format,
  }).toString();
  window.open(`/penduduk/export?${params}`, '_blank');
  showExport.value = false;
};

const statusOpts = ['Kepala Keluarga', 'Suami', 'Istri', 'Anak', 'Menantu', 'Cucu', 'Orang Tua', 'Mertua', 'Famili Lain', 'Pembantu', 'Lainnya'];
const statusFilterOptions = [['', 'Semua'], ...statusOpts.map(s => [s, s])];
const agamaOpts = ['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'];
</script>

<template>
  <AuthenticatedLayout>

    <Head title="Data Warga" />

    <template #header>
      <div class="flex items-center gap-2">
        <span class="text-[11px] font-medium text-slate-400 uppercase tracking-widest">Dashboard</span>
        <span class="text-slate-300">/</span>
        <span class="text-[11px] font-bold text-slate-700 uppercase tracking-widest">Data Warga</span>
      </div>
    </template>

    <div class="px-5 lg:px-6 py-5 space-y-5" style="font-family: 'Plus Jakarta Sans', sans-serif;">

      <!-- ── PAGE HEADER ── -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div>
          <h1 class="text-[18px] font-bold text-slate-900 tracking-tight">Data Penduduk</h1>
          <p class="text-[11.5px] text-slate-500 mt-0.5">
            {{ penduduk.total?.toLocaleString('id') ?? 0 }} warga terdaftar dalam sistem.
          </p>
        </div>

        <div class="flex items-center gap-2">
          <div class="relative">
            <button @click="showExport = !showExport"
              class="inline-flex items-center gap-1.5 bg-white border border-slate-200 text-slate-700 text-[11.5px] font-semibold px-3 py-1.5 rounded-md hover:bg-slate-50 transition-all">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4" />
                <polyline points="7 10 12 15 17 10" />
                <line x1="12" y1="15" x2="12" y2="3" />
              </svg>
              Export
            </button>
            <transition enter-active-class="transition duration-150 ease-out" enter-from-class="opacity-0 scale-95"
              enter-to-class="opacity-100 scale-100" leave-active-class="transition duration-100 ease-in"
              leave-from-class="opacity-100 scale-100" leave-to-class="opacity-0 scale-95">
              <div v-if="showExport"
                class="absolute right-0 mt-2 w-44 bg-white rounded-md border border-slate-100 shadow-lg z-50 py-1">
                <button
                  v-for="fmt in [['xlsx', 'Excel (.xlsx)', 'text-emerald-700 bg-emerald-50'], ['pdf', 'PDF', 'text-rose-700 bg-rose-50'], ['csv', 'CSV', 'text-blue-700 bg-blue-50']]"
                  @click="doExport(fmt[0])"
                  class="w-full flex items-center gap-2.5 px-3 py-2 hover:bg-slate-50 transition-colors">
                  <span :class="fmt[2]"
                    class="w-6 h-6 rounded flex items-center justify-center text-[8.5px] font-black">{{
                      fmt[0].toUpperCase() }}</span>
                  <span class="text-[11.5px] font-semibold text-slate-700">{{ fmt[1] }}</span>
                </button>
              </div>
            </transition>
          </div>

          <Link :href="route('penduduk.create')"
            class="inline-flex items-center gap-1.5 bg-[#0d1b3e] text-white text-[11.5px] font-bold px-3.5 py-1.5 rounded-md hover:bg-[#0a1630] transition-all">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
              stroke-linecap="round" stroke-linejoin="round">
              <line x1="12" y1="5" x2="12" y2="19" />
              <line x1="5" y1="12" x2="19" y2="12" />
            </svg>
            Tambah Warga
          </Link>
        </div>
      </div>

      <!-- ── STAT CARDS ── -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">

        <div
          class="bg-white border border-slate-200 rounded-md p-3.5 flex items-center gap-3 hover:border-slate-300 transition-colors">
          <div class="w-8 h-8 rounded-md bg-blue-50 flex items-center justify-center shrink-0">
            <svg width="14" height="14" viewBox="0 0 20 20" fill="none">
              <path d="M10 10a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm-7 8c0-4 3.134-6 7-6s7 2 7 6" stroke="#2563eb"
                stroke-width="1.5" stroke-linecap="round" />
            </svg>
          </div>
          <div class="min-w-0">
            <p class="text-[10.5px] font-semibold text-slate-500 leading-none mb-1">Total Warga</p>
            <div class="flex items-baseline gap-1">
              <span class="text-[20px] font-black text-slate-900 leading-none">{{ penduduk.total?.toLocaleString('id')
                ?? 0
              }}</span>
              <span class="text-[10px] text-slate-400 font-medium">jiwa</span>
            </div>
          </div>
        </div>

        <div
          class="bg-white border border-slate-200 rounded-md p-3.5 flex items-center gap-3 hover:border-slate-300 transition-colors">
          <div class="w-8 h-8 rounded-md bg-sky-50 flex items-center justify-center shrink-0">
            <svg width="14" height="14" viewBox="0 0 20 20" fill="none">
              <circle cx="9" cy="7" r="4" stroke="#0284c7" stroke-width="1.5" />
              <path d="M3 18c0-3 2.5-5 6-5" stroke="#0284c7" stroke-width="1.5" stroke-linecap="round" />
              <path d="M15 3h3m0 0v3m0-3-4 4" stroke="#0284c7" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
            </svg>
          </div>
          <div class="min-w-0">
            <p class="text-[10.5px] font-semibold text-slate-500 leading-none mb-1">Laki-laki</p>
            <div class="flex items-baseline gap-1">
              <span class="text-[20px] font-black text-slate-900 leading-none">{{ stats.laki?.toLocaleString('id') ?? 0
              }}</span>
              <span class="text-[10px] text-slate-400 font-medium">jiwa</span>
            </div>
          </div>
        </div>

        <div
          class="bg-white border border-slate-200 rounded-md p-3.5 flex items-center gap-3 hover:border-slate-300 transition-colors">
          <div class="w-8 h-8 rounded-md bg-pink-50 flex items-center justify-center shrink-0">
            <svg width="14" height="14" viewBox="0 0 20 20" fill="none">
              <circle cx="10" cy="7" r="4" stroke="#db2777" stroke-width="1.5" />
              <path d="M10 11v6m-2-2h4" stroke="#db2777" stroke-width="1.5" stroke-linecap="round" />
            </svg>
          </div>
          <div class="min-w-0">
            <p class="text-[10.5px] font-semibold text-slate-500 leading-none mb-1">Perempuan</p>
            <div class="flex items-baseline gap-1">
              <span class="text-[20px] font-black text-slate-900 leading-none">{{ stats.perempuan?.toLocaleString('id')
                ?? 0
              }}</span>
              <span class="text-[10px] text-slate-400 font-medium">jiwa</span>
            </div>
          </div>
        </div>

        <div class="bg-[#0d1b3e] rounded-md p-3.5 flex items-center gap-3">
          <div class="w-8 h-8 rounded-md bg-white/10 flex items-center justify-center shrink-0">
            <svg width="14" height="14" viewBox="0 0 20 20" fill="none">
              <path d="M10 10a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm-7 8c0-4 3.134-6 7-6s7 2 7 6" stroke="white"
                stroke-width="1.5" stroke-linecap="round" />
            </svg>
          </div>
          <div class="min-w-0">
            <p class="text-[10.5px] font-semibold text-sky-300 leading-none mb-1">Warga Aktif</p>
            <div class="flex items-baseline gap-1">
              <span class="text-[20px] font-black text-white leading-none">{{ stats.aktif?.toLocaleString('id') ?? 0
              }}</span>
              <span class="text-[10px] text-white/40 font-medium">jiwa</span>
            </div>
          </div>
        </div>
      </div>

      <!-- ── TABLE ── -->
      <div class="bg-white border border-slate-200 rounded-md overflow-hidden">

        <!-- Search + Filter bar -->
        <div class="flex flex-col sm:flex-row gap-2.5 items-center px-4 py-3 border-b border-slate-100">
          <div class="relative flex-1 w-full group">
            <svg
              class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-slate-600 transition-colors"
              width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="11" cy="11" r="8" />
              <path d="m21 21-4.3-4.3" />
            </svg>
            <input v-model="search" type="text" placeholder="Cari NIK, Nama, atau Tempat Lahir…"
              class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-md text-[12px] text-slate-800 placeholder:text-slate-400 focus:bg-white focus:ring-1 focus:ring-slate-300 focus:border-slate-300 transition-all outline-none" />
          </div>

          <div class="flex items-center gap-2 shrink-0">
            <button @click="showFilter = !showFilter"
              :class="activeFilterCount > 0 ? 'bg-[#0d1b3e] text-white border-[#0d1b3e]' : 'bg-white border-slate-200 text-slate-700 hover:bg-slate-50'"
              class="flex items-center gap-1.5 px-3 py-2 rounded-md border text-[11.5px] font-semibold transition-all">
              <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                stroke-linecap="round" stroke-linejoin="round">
                <line x1="4" y1="21" x2="4" y2="14" />
                <line x1="4" y1="10" x2="4" y2="3" />
                <line x1="12" y1="21" x2="12" y2="12" />
                <line x1="12" y1="8" x2="12" y2="3" />
                <line x1="20" y1="21" x2="20" y2="16" />
                <line x1="20" y1="12" x2="20" y2="3" />
                <line x1="1" y1="14" x2="7" y2="14" />
                <line x1="9" y1="8" x2="15" y2="8" />
                <line x1="17" y1="16" x2="23" y2="16" />
              </svg>
              Filter
              <span v-if="activeFilterCount > 0"
                class="flex items-center justify-center w-4 h-4 bg-sky-400 text-[9px] rounded font-black text-white">
                {{ activeFilterCount }}
              </span>
            </button>
            <button v-if="activeFilterCount > 0" @click="resetFilters"
              class="text-[11px] font-semibold text-slate-500 hover:text-rose-500 transition-colors">
              Reset
            </button>
          </div>
        </div>

        <!-- Filter panel -->
        <transition enter-active-class="transition duration-200 ease-out" enter-from-class="opacity-0 -translate-y-2"
          enter-to-class="opacity-100 translate-y-0" leave-active-class="transition duration-150 ease-in"
          leave-from-class="opacity-100 translate-y-0" leave-to-class="opacity-0 -translate-y-2">
          <div v-if="showFilter"
            class="px-4 py-4 bg-slate-50 border-b border-slate-100 grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
              <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Jenis
                Kelamin</label>
              <select v-model="filterJK"
                class="w-full rounded-md border-slate-200 text-[12px] font-medium text-slate-800 py-1.5 focus:ring-1 focus:ring-slate-300">
                <option value="">Semua</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
              </select>
            </div>
            <div>
              <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Status
                Keluarga</label>
              <select v-model="filterStatus"
                class="w-full rounded-md border-slate-200 text-[12px] font-medium text-slate-800 py-1.5 focus:ring-1 focus:ring-slate-300">
                <option v-for="opt in statusFilterOptions" :key="opt[0]" :value="opt[0]">{{ opt[1] }}</option>
              </select>
            </div>
            <div>
              <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Agama</label>
              <select v-model="filterAgama"
                class="w-full rounded-md border-slate-200 text-[12px] font-medium text-slate-800 py-1.5 focus:ring-1 focus:ring-slate-300">
                <option value="">Semua</option>
                <option v-for="a in agamaOpts" :key="a" :value="a">{{ a }}</option>
              </select>
            </div>
            <div>
              <label class="block text-[10px] font-bold text-slate-500 uppercase tracking-widest mb-1.5">Rentang
                Umur</label>
              <div class="flex items-center gap-2">
                <input v-model="filterUmurMin" type="number" placeholder="Min"
                  class="w-full rounded-md border-slate-200 text-[12px] text-slate-800 py-1.5 focus:ring-1 focus:ring-slate-300" />
                <span class="text-slate-400 text-sm">–</span>
                <input v-model="filterUmurMax" type="number" placeholder="Max"
                  class="w-full rounded-md border-slate-200 text-[12px] text-slate-800 py-1.5 focus:ring-1 focus:ring-slate-300" />
              </div>
            </div>
          </div>
        </transition>

        <!-- Table -->
        <div class="overflow-x-auto">
          <table class="w-full whitespace-nowrap">
            <thead>
              <tr class="border-b border-slate-100 bg-slate-50">
                <th
                  class="px-4 lg:px-5 py-2.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                  Penduduk</th>
                <th
                  class="px-4 py-2.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest hidden md:table-cell">
                  NIK</th>
                <th
                  class="px-4 py-2.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest hidden sm:table-cell">
                  Umur</th>
                <th
                  class="px-4 py-2.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest hidden lg:table-cell">
                  J.K</th>
                <th
                  class="px-4 py-2.5 text-center text-[10px] font-bold text-slate-500 uppercase tracking-widest hidden xl:table-cell">
                  Status</th>
                <th class="px-4 lg:px-5 py-2.5 w-24"></th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
              <tr v-for="item in penduduk.data" :key="item.id" class="group hover:bg-slate-50/70 transition-colors">

                <td class="px-4 lg:px-5 py-2.5">
                  <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-md flex items-center justify-center font-bold text-[11px] shrink-0"
                      :class="avatarColor(item.nama)">
                      {{ item.nama?.slice(0, 2).toUpperCase() }}
                    </div>
                    <div>
                      <p class="text-[12.5px] font-bold text-slate-900 leading-none mb-0.5">{{ item.nama }}</p>
                      <div class="flex items-center gap-1.5">
                        <span class="text-[10.5px] text-slate-500">{{ item.status_keluarga }}</span>
                        <span v-if="item.pekerjaan" class="w-0.5 h-0.5 bg-slate-300 rounded-full inline-block"></span>
                        <span class="text-[10.5px] text-slate-600">{{ item.pekerjaan }}</span>
                      </div>
                    </div>
                  </div>
                </td>

                <td class="px-4 py-2.5 hidden md:table-cell">
                  <span class="font-mono text-[11px] text-slate-600 tracking-wider">{{ item.nik }}</span>
                </td>

                <td class="px-4 py-2.5 hidden sm:table-cell">
                  <span class="text-[12px]" :class="umurKategori(hitungUmur(item.tanggal_lahir)).class">
                    {{ umurKategori(hitungUmur(item.tanggal_lahir)).label }}
                  </span>
                </td>

                <td class="px-4 py-2.5 hidden lg:table-cell">
                  <span class="text-[10px] font-bold px-2 py-0.5 rounded inline-block"
                    :class="jkBadge(item.jenis_kelamin)">
                    {{ item.jenis_kelamin === 'L' ? 'L' : 'P' }}
                  </span>
                </td>

                <td class="px-4 py-2.5 hidden xl:table-cell text-center">
                  <span
                    class="inline-flex items-center gap-1.5 px-2 py-0.5 rounded text-[9.5px] font-black uppercase tracking-widest border"
                    :class="item.is_alive ? 'bg-emerald-50 text-emerald-700 border-emerald-100' : 'bg-slate-50 text-slate-500 border-slate-200'">
                    <span class="w-1 h-1 rounded-full"
                      :class="item.is_alive ? 'bg-emerald-500 animate-pulse' : 'bg-slate-300'"></span>
                    {{ item.is_alive ? 'Hidup' : 'Meninggal' }}
                  </span>
                </td>

                <td class="px-4 lg:px-5 py-2.5 text-right">
                  <div class="flex items-center justify-end gap-0.5">
                    <Link :href="route('penduduk.show', item.id)"
                      class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded transition-all"
                      title="Detail">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                        <circle cx="12" cy="12" r="3" />
                      </svg>
                    </Link>
                    <Link :href="route('penduduk.edit', item.id)"
                      class="p-1.5 text-slate-400 hover:text-amber-500 hover:bg-amber-50 rounded transition-all"
                      title="Edit">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                        <path d="m15 5 4 4" />
                      </svg>
                    </Link>
                    <button @click="hapus(item.id)"
                      class="p-1.5 text-slate-400 hover:text-rose-500 hover:bg-rose-50 rounded transition-all"
                      title="Hapus">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M3 6h18" />
                        <path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6" />
                        <path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2" />
                        <line x1="10" y1="11" x2="10" y2="17" />
                        <line x1="14" y1="11" x2="14" y2="17" />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>

              <tr v-if="penduduk.data?.length === 0">
                <td colspan="6" class="py-16 text-center">
                  <div class="inline-flex items-center justify-center w-12 h-12 bg-slate-50 rounded-md mb-3">
                    <svg class="text-slate-300" width="22" height="22" viewBox="0 0 24 24" fill="none"
                      stroke="currentColor" stroke-width="1.5">
                      <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2" />
                      <circle cx="9" cy="7" r="4" />
                    </svg>
                  </div>
                  <p class="text-[13px] font-bold text-slate-700">Data Tidak Ditemukan</p>
                  <p class="text-[11.5px] text-slate-500 max-w-xs mx-auto mt-1">Coba ganti filter atau kata kunci
                    pencarian.
                  </p>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div class="px-4 lg:px-5 py-3 border-t border-slate-100 flex items-center justify-between">
          <span class="text-[11px] font-semibold text-slate-500">
            {{ penduduk.from ?? 0 }}–{{ penduduk.to ?? 0 }}
            <span class="mx-1 text-slate-300">/</span>
            <span class="text-slate-800 font-bold">{{ penduduk.total }}</span> jiwa
          </span>
          <div class="flex items-center gap-0.5">
            <Link v-for="link in penduduk.links" :key="link.label" :href="link.url ?? '#'" v-html="link.label" :class="[
              'px-3 py-1.5 rounded text-[11px] font-bold transition-all',
              link.active ? 'bg-[#0d1b3e] text-white' : 'text-slate-600 hover:bg-slate-100',
              !link.url && 'opacity-25 pointer-events-none',
            ]" />
          </div>
        </div>
      </div>
    </div>

    <div v-if="showExport" class="fixed inset-0 z-40" @click="showExport = false"></div>
  </AuthenticatedLayout>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

.overflow-x-auto::-webkit-scrollbar {
  height: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #e2e8f0;
  border-radius: 4px;
}
</style>