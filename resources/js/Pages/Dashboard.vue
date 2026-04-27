<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

const today = new Date();
const greeting = today.getHours() < 11 ? 'Selamat pagi' : today.getHours() < 15 ? 'Selamat siang' : today.getHours() < 18 ? 'Selamat sore' : 'Selamat malam';
const dateStr = today.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });

const activities = [
    { type: 'surat', name: 'Budi Santoso', desc: 'Pengajuan Surat Keterangan Domisili', time: '10 mnt lalu', status: 'pending' },
    { type: 'warga', name: 'Dewi Rahayu', desc: 'Pendataan warga baru masuk', time: '1 jam lalu', status: 'done' },
    { type: 'iuran', name: 'Ahmad Fauzi', desc: 'Pembayaran iuran keamanan April', time: '2 jam lalu', status: 'done' },
    { type: 'surat', name: 'Siti Nurhaliza', desc: 'Pengajuan Surat Pengantar SKCK', time: '3 jam lalu', status: 'done' },
    { type: 'warga', name: 'Roni Kusuma', desc: 'Perubahan data kepala keluarga', time: 'Kemarin', status: 'done' },
];

const pengumuman = [
    { title: 'Kerja Bakti Minggu Pagi', date: '27 Apr 2025', tag: 'Kegiatan', tagColor: 'blue' },
    { title: 'Posyandu Balita & Lansia', date: '30 Apr 2025', tag: 'Kesehatan', tagColor: 'sky' },
    { title: 'Rapat Koordinasi RT-RW', date: '3 Mei 2025', tag: 'Rapat', tagColor: 'indigo' },
    { title: 'Pembayaran Iuran Mei 2025', date: '1–10 Mei 2025', tag: 'Keuangan', tagColor: 'violet' },
];

const iuranData = [65, 80, 55, 90, 72, 88, 60, 95, 78, 85, 70, 92];
const bulan = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
const maxVal = Math.max(...iuranData);

const visible = ref(false);
onMounted(() => setTimeout(() => visible.value = true, 50));

const tagClass = (color) => ({
    blue: 'bg-blue-50 text-blue-600',
    sky: 'bg-sky-50 text-sky-600',
    indigo: 'bg-indigo-50 text-indigo-600',
    violet: 'bg-violet-50 text-violet-600',
}[color]);

const tagBarClass = (color) => ({
    blue: 'bg-blue-400',
    sky: 'bg-sky-400',
    indigo: 'bg-indigo-400',
    violet: 'bg-violet-400',
}[color]);
</script>

<template>

    <Head title="Dashboard — SiWarga RT 05" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-[14px] font-semibold text-slate-700">Dashboard</h2>
        </template>

        <div class="p-5 lg:p-6" style="font-family: 'Plus Jakarta Sans', sans-serif;">
            <div class="space-y-5">

                <!-- ── GREETING + QUICK ACTIONS ── -->
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4"
                    :class="visible ? 'animate-fade-up' : 'opacity-0'">
                    <div>
                        <p class="text-[11.5px] text-slate-400 font-medium mb-0.5">{{ dateStr }}</p>
                        <h1 class="text-[22px] font-bold text-slate-800 leading-tight"
                            style="font-family: 'Instrument Serif', serif;">
                            {{ greeting }}, Pak Ketua 👋
                        </h1>
                        <p class="text-[12px] text-slate-400 mt-0.5">Berikut ringkasan data RT 05 hari ini.</p>
                    </div>
                    <button
                        class="flex items-center gap-2 px-4 py-2 bg-[#0d1b3e] rounded-xl text-white shrink-0 hover:bg-[#0a1630] transition-colors">
                        <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                            <circle cx="8" cy="8" r="6" stroke="white" stroke-width="1.4" />
                            <path d="M8 5v3.5l2 1.5" stroke="white" stroke-width="1.4" stroke-linecap="round" />
                        </svg>
                        <span class="text-[12.5px] font-semibold">Lihat Laporan</span>
                    </button>
                </div>

                <!-- ── STATS CARDS ── -->
                <div class="grid grid-cols-2 lg:grid-cols-4 gap-3" :class="visible ? 'animate-fade-up' : 'opacity-0'"
                    style="animation-delay:0.06s;">

                    <!-- Warga -->
                    <div
                        class="bg-white rounded-xl ring-1 ring-slate-100 p-4 hover:shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                        <div class="flex items-start justify-between mb-3">
                            <div class="w-9 h-9 rounded-lg bg-blue-50 flex items-center justify-center">
                                <svg width="16" height="16" viewBox="0 0 20 20" fill="none">
                                    <path d="M10 10a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm-7 8c0-4 3.134-6 7-6s7 2 7 6"
                                        stroke="#2563eb" stroke-width="1.5" stroke-linecap="round" />
                                </svg>
                            </div>
                            <span
                                class="text-[10px] font-bold text-blue-600 bg-blue-50 px-1.5 py-0.5 rounded-full">+3</span>
                        </div>
                        <p class="text-[26px] font-bold text-slate-800 leading-none mb-0.5">148</p>
                        <p class="text-[12px] font-medium text-slate-500">Total Warga</p>
                        <p class="text-[10.5px] text-slate-300 mt-0.5">Bulan ini bertambah 3</p>
                    </div>

                    <!-- KK -->
                    <div
                        class="bg-white rounded-xl ring-1 ring-slate-100 p-4 hover:shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                        <div class="flex items-start justify-between mb-3">
                            <div class="w-9 h-9 rounded-lg bg-indigo-50 flex items-center justify-center">
                                <svg width="16" height="16" viewBox="0 0 20 20" fill="none">
                                    <path d="M3 10L10 3l7 7v7a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1v-7z" stroke="#4f46e5"
                                        stroke-width="1.5" fill="none" />
                                    <path d="M8 17v-5h4v5" stroke="#4f46e5" stroke-width="1.5" stroke-linecap="round" />
                                </svg>
                            </div>
                            <span
                                class="text-[10px] font-bold text-indigo-600 bg-indigo-50 px-1.5 py-0.5 rounded-full">+2</span>
                        </div>
                        <p class="text-[26px] font-bold text-slate-800 leading-none mb-0.5">52</p>
                        <p class="text-[12px] font-medium text-slate-500">Kartu Keluarga</p>
                        <p class="text-[10.5px] text-slate-300 mt-0.5">2 KK baru terdaftar</p>
                    </div>

                    <!-- Surat -->
                    <div
                        class="bg-white rounded-xl ring-1 ring-slate-100 p-4 hover:shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                        <div class="flex items-start justify-between mb-3">
                            <div class="w-9 h-9 rounded-lg bg-sky-50 flex items-center justify-center">
                                <svg width="16" height="16" viewBox="0 0 20 20" fill="none">
                                    <rect x="3" y="2" width="14" height="16" rx="2" stroke="#0284c7"
                                        stroke-width="1.5" />
                                    <path d="M7 7h6M7 10h6M7 13h4" stroke="#0284c7" stroke-width="1.4"
                                        stroke-linecap="round" />
                                </svg>
                            </div>
                            <span class="text-[10px] font-bold text-amber-600 bg-amber-50 px-1.5 py-0.5 rounded-full">1
                                pending</span>
                        </div>
                        <p class="text-[26px] font-bold text-slate-800 leading-none mb-0.5">14</p>
                        <p class="text-[12px] font-medium text-slate-500">Surat Terbit</p>
                        <p class="text-[10.5px] text-slate-300 mt-0.5">April 2025</p>
                    </div>

                    <!-- Iuran -->
                    <div
                        class="bg-[#0d1b3e] rounded-xl p-4 hover:shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                        <div class="flex items-start justify-between mb-3">
                            <div class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center">
                                <svg width="16" height="16" viewBox="0 0 20 20" fill="none">
                                    <circle cx="10" cy="10" r="7" stroke="white" stroke-width="1.5" />
                                    <path
                                        d="M10 7v6M8 8.5c0-.83.67-1.5 2-1.5s2 .5 2 1.5-1 1.5-2 1.5-2 .67-2 1.5S9 13 10 13s2-.5 2-1.5"
                                        stroke="white" stroke-width="1.3" stroke-linecap="round" />
                                </svg>
                            </div>
                            <span
                                class="text-[10px] font-bold text-sky-300 bg-white/10 px-1.5 py-0.5 rounded-full">78%</span>
                        </div>
                        <p class="text-[24px] font-bold text-white leading-none mb-0.5">Rp 2,6jt</p>
                        <p class="text-[12px] font-medium text-sky-300/80">Iuran Terkumpul</p>
                        <p class="text-[10.5px] text-white/30 mt-0.5">Target Rp 3,25jt · Apr</p>
                    </div>
                </div>

                <!-- ── MAIN GRID ── -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">

                    <!-- LEFT (2/3) -->
                    <div class="lg:col-span-2 space-y-4">

                        <!-- Bar chart iuran -->
                        <div class="bg-white rounded-xl ring-1 ring-slate-100 p-5"
                            :class="visible ? 'animate-fade-up' : 'opacity-0'" style="animation-delay:0.12s;">
                            <div class="flex items-center justify-between mb-5">
                                <div>
                                    <p class="text-[14px] font-bold text-slate-800">Rekapitulasi Iuran</p>
                                    <p class="text-[11.5px] text-slate-400 mt-0.5">Persentase terkumpul per bulan · 2025
                                    </p>
                                </div>
                                <div
                                    class="flex items-center gap-1 px-3 py-1.5 rounded-lg bg-slate-50 ring-1 ring-slate-200 text-[11.5px] font-semibold text-slate-500">
                                    2025
                                </div>
                            </div>

                            <div class="flex items-end gap-1.5 h-32">
                                <div v-for="(val, i) in iuranData" :key="i"
                                    class="flex-1 flex flex-col items-center gap-1">
                                    <div class="w-full rounded-md transition-all duration-500 cursor-pointer hover:opacity-75"
                                        :style="{
                                            height: (val / maxVal * 100) + 'px',
                                            background: i === 3 ? '#0d1b3e' : '#e8edf8',
                                            transitionDelay: (i * 35) + 'ms'
                                        }" />
                                    <span class="text-[8.5px] text-slate-400"
                                        :class="i === 3 ? 'font-bold text-[#0d1b3e]' : ''">
                                        {{ bulan[i] }}
                                    </span>
                                </div>
                            </div>

                            <div class="flex items-center gap-4 mt-4 pt-3.5 border-t border-slate-50">
                                <div class="flex items-center gap-1.5">
                                    <div class="w-2.5 h-2.5 rounded bg-[#0d1b3e]"></div>
                                    <span class="text-[10.5px] text-slate-400">Bulan ini</span>
                                </div>
                                <div class="flex items-center gap-1.5">
                                    <div class="w-2.5 h-2.5 rounded bg-[#e8edf8]"></div>
                                    <span class="text-[10.5px] text-slate-400">Bulan lain</span>
                                </div>
                                <div class="ml-auto text-[10.5px] text-slate-400">
                                    Rata-rata <span class="font-bold text-slate-600">77%</span>
                                </div>
                            </div>
                        </div>

                        <!-- Aktivitas -->
                        <div class="bg-white rounded-xl ring-1 ring-slate-100 p-5"
                            :class="visible ? 'animate-fade-up' : 'opacity-0'" style="animation-delay:0.18s;">
                            <div class="flex items-center justify-between mb-4">
                                <div>
                                    <p class="text-[14px] font-bold text-slate-800">Aktivitas Terbaru</p>
                                    <p class="text-[11.5px] text-slate-400 mt-0.5">Log transaksi & perubahan data hari
                                        ini</p>
                                </div>
                                <button class="text-[11.5px] font-semibold text-[#0d1b3e] hover:underline">Lihat
                                    semua</button>
                            </div>

                            <div class="divide-y divide-slate-50">
                                <div v-for="(act, i) in activities" :key="i"
                                    class="flex items-center gap-3.5 py-2.5 hover:bg-slate-50 -mx-1 px-1 rounded-lg transition-colors cursor-pointer">
                                    <!-- Icon -->
                                    <div class="shrink-0 w-8 h-8 rounded-lg flex items-center justify-center"
                                        :class="act.type === 'surat' ? 'bg-sky-50' : act.type === 'iuran' ? 'bg-indigo-50' : 'bg-blue-50'">
                                        <svg v-if="act.type === 'warga'" width="14" height="14" viewBox="0 0 16 16"
                                            fill="none">
                                            <path
                                                d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm-5 6c0-2.761 2.239-4 5-4s5 1.239 5 4"
                                                stroke="#2563eb" stroke-width="1.3" stroke-linecap="round" />
                                        </svg>
                                        <svg v-else-if="act.type === 'surat'" width="14" height="14" viewBox="0 0 16 16"
                                            fill="none">
                                            <rect x="2.5" y="1.5" width="11" height="13" rx="1.5" stroke="#0284c7"
                                                stroke-width="1.3" />
                                            <path d="M5 6h6M5 8.5h6M5 11h3.5" stroke="#0284c7" stroke-width="1.2"
                                                stroke-linecap="round" />
                                        </svg>
                                        <svg v-else width="14" height="14" viewBox="0 0 16 16" fill="none">
                                            <circle cx="8" cy="8" r="5.5" stroke="#4f46e5" stroke-width="1.3" />
                                            <path
                                                d="M8 5.5v5M6.5 6.5C6.5 6 7.1 5.5 8 5.5s1.5.4 1.5 1-.7 1-1.5 1-1.5.4-1.5 1 .6 1 1.5 1 1.5-.4 1.5-1"
                                                stroke="#4f46e5" stroke-width="1.2" stroke-linecap="round" />
                                        </svg>
                                    </div>

                                    <!-- Text -->
                                    <div class="flex-1 min-w-0">
                                        <p class="text-[12.5px] font-semibold text-slate-700 truncate">{{ act.name }}
                                        </p>
                                        <p class="text-[11.5px] text-slate-400 truncate">{{ act.desc }}</p>
                                    </div>

                                    <!-- Right -->
                                    <div class="shrink-0 text-right">
                                        <span v-if="act.status === 'pending'"
                                            class="inline-block text-[9.5px] font-bold text-amber-700 bg-amber-50 px-1.5 py-0.5 rounded-full">
                                            Pending
                                        </span>
                                        <span v-else
                                            class="inline-block text-[9.5px] font-bold text-emerald-700 bg-emerald-50 px-1.5 py-0.5 rounded-full">
                                            Selesai
                                        </span>
                                        <p class="text-[10.5px] text-slate-300 mt-0.5">{{ act.time }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT (1/3) -->
                    <div class="space-y-4">

                        <!-- Quick actions -->
                        <div class="bg-white rounded-xl ring-1 ring-slate-100 p-5"
                            :class="visible ? 'animate-fade-up' : 'opacity-0'" style="animation-delay:0.09s;">
                            <p class="text-[14px] font-bold text-slate-800 mb-3.5">Aksi Cepat</p>
                            <div class="grid grid-cols-2 gap-2.5">
                                <!-- Tambah Warga -->
                                <button
                                    class="flex flex-col items-center gap-2 p-3.5 rounded-xl bg-blue-50 hover:bg-blue-100 transition-colors group">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-blue-100 group-hover:bg-blue-200 flex items-center justify-center transition-colors">
                                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none">
                                            <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm-4 6c0-2.5 2-4 4-4"
                                                stroke="#2563eb" stroke-width="1.4" stroke-linecap="round" />
                                            <path d="M12 10v4M10 12h4" stroke="#2563eb" stroke-width="1.4"
                                                stroke-linecap="round" />
                                        </svg>
                                    </div>
                                    <span
                                        class="text-[11.5px] font-semibold text-blue-700 text-center leading-tight">Tambah<br>Warga</span>
                                </button>

                                <!-- Buat Surat -->
                                <button
                                    class="flex flex-col items-center gap-2 p-3.5 rounded-xl bg-sky-50 hover:bg-sky-100 transition-colors group">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-sky-100 group-hover:bg-sky-200 flex items-center justify-center transition-colors">
                                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none">
                                            <rect x="2.5" y="1.5" width="11" height="13" rx="1.5" stroke="#0284c7"
                                                stroke-width="1.4" />
                                            <path d="M5 6h6M5 8.5h6M5 11h3.5" stroke="#0284c7" stroke-width="1.3"
                                                stroke-linecap="round" />
                                        </svg>
                                    </div>
                                    <span
                                        class="text-[11.5px] font-semibold text-sky-700 text-center leading-tight">Buat<br>Surat</span>
                                </button>

                                <!-- Catat Iuran -->
                                <button
                                    class="flex flex-col items-center gap-2 p-3.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 transition-colors group">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-indigo-100 group-hover:bg-indigo-200 flex items-center justify-center transition-colors">
                                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none">
                                            <circle cx="8" cy="8" r="5.5" stroke="#4f46e5" stroke-width="1.4" />
                                            <path
                                                d="M8 5v6M6.5 6C6.5 5.4 7.2 5 8 5s1.5.3 1.5 1-.7 1-1.5 1-1.5.3-1.5 1 .7 1 1.5 1 1.5-.3 1.5-1"
                                                stroke="#4f46e5" stroke-width="1.2" stroke-linecap="round" />
                                        </svg>
                                    </div>
                                    <span
                                        class="text-[11.5px] font-semibold text-indigo-700 text-center leading-tight">Catat<br>Iuran</span>
                                </button>

                                <!-- Pengumuman -->
                                <button
                                    class="flex flex-col items-center gap-2 p-3.5 rounded-xl bg-violet-50 hover:bg-violet-100 transition-colors group">
                                    <div
                                        class="w-8 h-8 rounded-lg bg-violet-100 group-hover:bg-violet-200 flex items-center justify-center transition-colors">
                                        <svg width="15" height="15" viewBox="0 0 16 16" fill="none">
                                            <path
                                                d="M8 2C5.24 2 3 4.24 3 7c0 1.86 1.01 3.48 2.5 4.35V13h5v-1.65C11.99 10.48 13 8.86 13 7c0-2.76-2.24-5-5-5z"
                                                stroke="#7c3aed" stroke-width="1.4" fill="none" />
                                            <path d="M6 13h4" stroke="#7c3aed" stroke-width="1.3"
                                                stroke-linecap="round" />
                                        </svg>
                                    </div>
                                    <span
                                        class="text-[11.5px] font-semibold text-violet-700 text-center leading-tight">Pengumuman<br>Baru</span>
                                </button>
                            </div>
                        </div>

                        <!-- Agenda -->
                        <div class="bg-white rounded-xl ring-1 ring-slate-100 p-5"
                            :class="visible ? 'animate-fade-up' : 'opacity-0'" style="animation-delay:0.15s;">
                            <div class="flex items-center justify-between mb-3.5">
                                <p class="text-[14px] font-bold text-slate-800">Agenda & Pengumuman</p>
                                <button
                                    class="text-[11.5px] font-semibold text-[#0d1b3e] hover:underline">Semua</button>
                            </div>
                            <div class="space-y-1">
                                <div v-for="(p, i) in pengumuman" :key="i"
                                    class="flex items-start gap-3 px-2 py-2.5 rounded-lg hover:bg-slate-50 transition-colors cursor-pointer group -mx-1">
                                    <div class="w-0.5 self-stretch rounded-full shrink-0 mt-0.5"
                                        :class="tagBarClass(p.tagColor)"></div>
                                    <div class="flex-1 min-w-0">
                                        <p
                                            class="text-[12.5px] font-semibold text-slate-700 leading-snug group-hover:text-[#0d1b3e] transition-colors">
                                            {{ p.title }}
                                        </p>
                                        <div class="flex items-center gap-2 mt-1">
                                            <span class="text-[9.5px] font-bold px-1.5 py-0.5 rounded-full"
                                                :class="tagClass(p.tagColor)">
                                                {{ p.tag }}
                                            </span>
                                            <span class="text-[10.5px] text-slate-300">{{ p.date }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Progress iuran -->
                        <div class="bg-[#0d1b3e] rounded-xl p-5" :class="visible ? 'animate-fade-up' : 'opacity-0'"
                            style="animation-delay:0.21s;">
                            <div class="flex items-center justify-between mb-0.5">
                                <p class="text-[13.5px] font-bold text-white">Iuran April 2025</p>
                                <span class="text-[12px] font-bold text-sky-400">78%</span>
                            </div>
                            <p class="text-[10.5px] text-white/35 mb-3.5">Rp 2.600.000 dari Rp 3.250.000</p>

                            <div class="h-1.5 bg-white/10 rounded-full overflow-hidden mb-4">
                                <div class="h-full bg-sky-400 rounded-full transition-all duration-1000"
                                    :style="{ width: visible ? '78%' : '0%' }" />
                            </div>

                            <div class="grid grid-cols-2 gap-2.5">
                                <div class="bg-white/[0.07] rounded-lg px-3 py-2.5">
                                    <p class="text-[20px] font-bold text-white leading-none">40</p>
                                    <p class="text-[9.5px] text-white/35 mt-0.5 uppercase tracking-wide">Sudah bayar</p>
                                </div>
                                <div class="bg-white/[0.07] rounded-lg px-3 py-2.5">
                                    <p class="text-[20px] font-bold text-amber-300 leading-none">12</p>
                                    <p class="text-[9.5px] text-white/35 mt-0.5 uppercase tracking-wide">Belum bayar</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Instrument+Serif:ital@0;1&display=swap');

@keyframes fade-up {
    from {
        opacity: 0;
        transform: translateY(12px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-up {
    animation: fade-up 0.45s cubic-bezier(0.22, 1, 0.36, 1) both;
}
</style>