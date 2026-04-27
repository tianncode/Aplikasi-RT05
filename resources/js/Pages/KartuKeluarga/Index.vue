<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
  kartuKeluarga: Object,
  filters: Object,
  stats: {
    type: Object,
    default: () => ({ total_kk: 0, total_jiwa: 0, rata_anggota: 0 }),
  },
});

const search = ref(props.filters?.search ?? '');
const showDelete = ref(false);
const selected = ref(null);

let timeout;
watch(search, (val) => {
  clearTimeout(timeout);
  timeout = setTimeout(() => {
    router.get(route('kartu-keluarga.index'), { search: val }, {
      preserveState: true,
      replace: true,
    });
  }, 400);
});

const openDelete = (item) => {
  selected.value = item;
  showDelete.value = true;
};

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

const avatarColor = (nama) => {
  const c = [
    'bg-slate-100 text-slate-700',
    'bg-indigo-50 text-indigo-700',
    'bg-blue-50 text-blue-700',
    'bg-emerald-50 text-emerald-700',
    'bg-violet-50 text-violet-700',
  ];
  return c[(nama?.charCodeAt(0) ?? 0) % c.length];
};
</script>

<template>
  <AuthenticatedLayout>

    <Head title="Kartu Keluarga" />

    <template #header>
      <div class="flex items-center gap-2">
        <span class="text-[11px] font-medium text-slate-400 uppercase tracking-widest">Dashboard</span>
        <span class="text-slate-300">/</span>
        <span class="text-[11px] font-bold text-slate-700 uppercase tracking-widest">Kartu Keluarga</span>
      </div>
    </template>

    <div class="px-5 lg:px-6 py-5 space-y-5" style="font-family: 'Plus Jakarta Sans', sans-serif;">

      <!-- ── PAGE HEADER ── -->
      <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div>
          <h1 class="text-[18px] font-bold text-slate-900 tracking-tight">Data Kartu Keluarga</h1>
          <p class="text-[11.5px] text-slate-500 mt-0.5">
            {{ kartuKeluarga.total?.toLocaleString('id') ?? 0 }} KK terdaftar dalam sistem.
          </p>
        </div>

        <Link :href="route('kartu-keluarga.create')"
          class="inline-flex items-center gap-1.5 bg-[#0d1b3e] text-white text-[11.5px] font-bold px-3.5 py-1.5 rounded-md hover:bg-[#0a1630] transition-all">
          <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"
            stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19" />
            <line x1="5" y1="12" x2="19" y2="12" />
          </svg>
          Tambah KK
        </Link>
      </div>

      <!-- ── STAT CARDS ── -->
      <div class="grid grid-cols-2 lg:grid-cols-3 gap-3">

        <div
          class="bg-white border border-slate-200 rounded-md p-3.5 flex items-center gap-3 hover:border-slate-300 transition-colors">
          <div class="w-8 h-8 rounded-md bg-indigo-50 flex items-center justify-center shrink-0">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
              <rect x="2" y="7" width="20" height="14" rx="2" stroke="#4f46e5" stroke-width="1.5" />
              <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2" stroke="#4f46e5" stroke-width="1.5"
                stroke-linecap="round" />
              <line x1="12" y1="12" x2="12" y2="16" stroke="#4f46e5" stroke-width="1.5" stroke-linecap="round" />
              <line x1="10" y1="14" x2="14" y2="14" stroke="#4f46e5" stroke-width="1.5" stroke-linecap="round" />
            </svg>
          </div>
          <div class="min-w-0">
            <p class="text-[10.5px] font-semibold text-slate-500 leading-none mb-1">Total KK</p>
            <div class="flex items-baseline gap-1">
              <span class="text-[20px] font-black text-slate-900 leading-none">
                {{ stats.total_kk?.toLocaleString('id') ?? kartuKeluarga.total?.toLocaleString('id') ?? 0 }}
              </span>
              <span class="text-[10px] text-slate-400 font-medium">KK</span>
            </div>
          </div>
        </div>

        <div
          class="bg-white border border-slate-200 rounded-md p-3.5 flex items-center gap-3 hover:border-slate-300 transition-colors">
          <div class="w-8 h-8 rounded-md bg-blue-50 flex items-center justify-center shrink-0">
            <svg width="14" height="14" viewBox="0 0 20 20" fill="none">
              <path d="M10 10a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm-7 8c0-4 3.134-6 7-6s7 2 7 6" stroke="#2563eb"
                stroke-width="1.5" stroke-linecap="round" />
            </svg>
          </div>
          <div class="min-w-0">
            <p class="text-[10.5px] font-semibold text-slate-500 leading-none mb-1">Total Jiwa</p>
            <div class="flex items-baseline gap-1">
              <span class="text-[20px] font-black text-slate-900 leading-none">
                {{ stats.total_jiwa?.toLocaleString('id') ?? 0 }}
              </span>
              <span class="text-[10px] text-slate-400 font-medium">jiwa</span>
            </div>
          </div>
        </div>

        <div class="bg-[#0d1b3e] rounded-md p-3.5 flex items-center gap-3 col-span-2 lg:col-span-1">
          <div class="w-8 h-8 rounded-md bg-white/10 flex items-center justify-center shrink-0">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none">
              <path
                d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 7a4 4 0 1 0 0-8 4 4 0 0 0 0 8zM23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"
                stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
          </div>
          <div class="min-w-0">
            <p class="text-[10.5px] font-semibold text-sky-300 leading-none mb-1">Rata-rata Anggota</p>
            <div class="flex items-baseline gap-1">
              <span class="text-[20px] font-black text-white leading-none">
                {{ stats.rata_anggota ?? 0 }}
              </span>
              <span class="text-[10px] text-white/40 font-medium">jiwa/KK</span>
            </div>
          </div>
        </div>

      </div>

      <!-- ── TABLE ── -->
      <div class="bg-white border border-slate-200 rounded-md overflow-hidden">

        <!-- Search bar -->
        <div class="flex items-center px-4 py-3 border-b border-slate-100">
          <div class="relative flex-1 w-full group">
            <svg
              class="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-slate-600 transition-colors"
              width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
              <circle cx="11" cy="11" r="8" />
              <path d="m21 21-4.3-4.3" />
            </svg>
            <input v-model="search" type="text" placeholder="Cari nomor KK atau kepala keluarga…"
              class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-md text-[12px] text-slate-800 placeholder:text-slate-400 focus:bg-white focus:ring-1 focus:ring-slate-300 focus:border-slate-300 transition-all outline-none" />
          </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
          <table class="w-full whitespace-nowrap">
            <thead>
              <tr class="border-b border-slate-100 bg-slate-50">
                <th
                  class="px-4 lg:px-5 py-2.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest">
                  No. KK / Kepala</th>
                <th
                  class="px-4 py-2.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest hidden md:table-cell">
                  Alamat</th>
                <th
                  class="px-4 py-2.5 text-left text-[10px] font-bold text-slate-500 uppercase tracking-widest hidden lg:table-cell">
                  Wilayah</th>
                <th
                  class="px-4 py-2.5 text-center text-[10px] font-bold text-slate-500 uppercase tracking-widest hidden sm:table-cell">
                  Anggota</th>
                <th class="px-4 lg:px-5 py-2.5 w-24"></th>
              </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">

              <tr v-if="kartuKeluarga.data?.length === 0">
                <td colspan="5" class="py-16 text-center">
                  <div class="inline-flex items-center justify-center w-12 h-12 bg-slate-50 rounded-md mb-3">
                    <svg class="text-slate-300" width="22" height="22" viewBox="0 0 24 24" fill="none"
                      stroke="currentColor" stroke-width="1.5">
                      <rect x="2" y="7" width="20" height="14" rx="2" />
                      <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2" />
                    </svg>
                  </div>
                  <p class="text-[13px] font-bold text-slate-700">Data Tidak Ditemukan</p>
                  <p class="text-[11.5px] text-slate-500 max-w-xs mx-auto mt-1">Coba ubah kata kunci pencarian.</p>
                </td>
              </tr>

              <tr v-for="item in kartuKeluarga.data" :key="item.id"
                class="group hover:bg-slate-50/70 transition-colors">

                <!-- No KK + Kepala -->
                <td class="px-4 lg:px-5 py-2.5">
                  <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-md flex items-center justify-center font-bold text-[10px] shrink-0"
                      :class="avatarColor(item.kepala_keluarga?.nama)">
                      KK
                    </div>
                    <div>
                      <p class="font-mono font-bold text-[12.5px] text-slate-900 leading-none mb-0.5">
                        {{ item.no_kk }}
                      </p>
                      <p class="text-[10.5px] text-slate-500">
                        {{ item.kepala_keluarga?.nama ?? 'Belum ada kepala keluarga' }}
                      </p>
                    </div>
                  </div>
                </td>

                <!-- Alamat -->
                <td class="px-4 py-2.5 hidden md:table-cell">
                  <p class="text-[12px] text-slate-800 truncate max-w-[200px]">{{ item.alamat }}</p>
                  <p class="text-[10.5px] text-slate-500">RT {{ item.rt }} / RW {{ item.rw }}</p>
                </td>

                <!-- Wilayah -->
                <td class="px-4 py-2.5 hidden lg:table-cell">
                  <p class="text-[12px] text-slate-800">{{ item.kelurahan }}</p>
                  <p class="text-[10.5px] text-slate-500">{{ item.kecamatan }}, {{ item.kota }}</p>
                </td>

                <!-- Anggota -->
                <td class="px-4 py-2.5 text-center hidden sm:table-cell">
                  <span
                    class="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-black uppercase tracking-widest border bg-blue-50 text-blue-700 border-blue-100">
                    {{ item.anggota_count ?? item.anggota?.length ?? 0 }} jiwa
                  </span>
                </td>

                <!-- Actions -->
                <td class="px-4 lg:px-5 py-2.5 text-right">
                  <div class="flex items-center justify-end gap-0.5">
                    <Link :href="route('kartu-keluarga.show', item.id)"
                      class="p-1.5 text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 rounded transition-all"
                      title="Detail">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z" />
                        <circle cx="12" cy="12" r="3" />
                      </svg>
                    </Link>
                    <Link :href="route('kartu-keluarga.edit', item.id)"
                      class="p-1.5 text-slate-400 hover:text-amber-500 hover:bg-amber-50 rounded transition-all"
                      title="Edit">
                      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <path d="M17 3a2.85 2.83 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5Z" />
                        <path d="m15 5 4 4" />
                      </svg>
                    </Link>
                    <button @click="openDelete(item)"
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
            </tbody>
          </table>
        </div>

        <!-- Pagination -->
        <div v-if="kartuKeluarga.last_page > 1"
          class="px-4 lg:px-5 py-3 border-t border-slate-100 flex items-center justify-between">
          <span class="text-[11px] font-semibold text-slate-500">
            {{ kartuKeluarga.from ?? 0 }}–{{ kartuKeluarga.to ?? 0 }}
            <span class="mx-1 text-slate-300">/</span>
            <span class="text-slate-800 font-bold">{{ kartuKeluarga.total }}</span> KK
          </span>
          <div class="flex items-center gap-0.5">
            <Link v-for="link in kartuKeluarga.links" :key="link.label" :href="link.url ?? '#'" v-html="link.label"
              :class="[
                'px-3 py-1.5 rounded text-[11px] font-bold transition-all',
                link.active ? 'bg-[#0d1b3e] text-white' : 'text-slate-600 hover:bg-slate-100',
                !link.url && 'opacity-25 pointer-events-none',
              ]" />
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
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap');

.overflow-x-auto::-webkit-scrollbar {
  height: 4px;
}

.overflow-x-auto::-webkit-scrollbar-thumb {
  background: #e2e8f0;
  border-radius: 4px;
}
</style>