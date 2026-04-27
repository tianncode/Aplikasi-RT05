<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import InputError from '@/Components/InputError.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({
    canResetPassword: { type: Boolean },
    status: { type: String },
});

const form = useForm({
    email: '',
    password: '',
    remember: false,
});

const submit = () => {
    form.post(route('login'), {
        onFinish: () => form.reset('password'),
    });
};
</script>

<template>

    <Head title="Masuk — SiWarga RT 05" />

    <div class="flex min-h-screen bg-slate-100" style="font-family: 'Plus Jakarta Sans', sans-serif;">

        <!-- ═══════════════════════════
             LEFT PANEL
        ════════════════════════════ -->
        <div class="relative hidden lg:flex flex-col w-[52%] bg-[#0c2d6b] overflow-hidden select-none">

            <!-- Dot grid background -->
            <div class="absolute inset-0 opacity-[0.12]"
                style="background-image: radial-gradient(circle, rgba(255,255,255,0.7) 1px, transparent 1px); background-size: 28px 28px;">
            </div>

            <!-- Glow orbs -->
            <div
                class="absolute top-[-80px] right-[-80px] w-[360px] h-[360px] rounded-full bg-blue-500/20 animate-orb-slow">
            </div>
            <div class="absolute bottom-[-60px] left-[-40px] w-[280px] h-[280px] rounded-full bg-indigo-600/20 animate-orb-slow"
                style="animation-delay: 2s;"></div>
            <div class="absolute top-[40%] left-[55%] w-[180px] h-[180px] rounded-full bg-sky-400/10 animate-orb-slow"
                style="animation-delay: 4s;"></div>

            <!-- Content -->
            <div class="relative z-10 flex flex-col h-full px-12 py-10">

                <!-- Brand header -->
                <div class="flex items-center justify-between animate-fade-up" style="animation-delay: 0.1s;">
                    <div class="flex items-center gap-3">
                        <div
                            class="w-10 h-10 rounded-xl bg-white/15 ring-1 ring-white/20 flex items-center justify-center">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z" stroke="white"
                                    stroke-width="1.5" fill="none" />
                                <path d="M9 21V12h6v9" stroke="white" stroke-width="1.5" stroke-linecap="round" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-white font-bold text-[15px] leading-tight">SiWarga</p>
                            <p class="text-blue-300/70 text-[10px] leading-tight tracking-[0.15em] uppercase">Rukun
                                Tetangga 05</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 px-3 py-1.5 rounded-full bg-white/10 ring-1 ring-white/15">
                        <span class="w-1.5 h-1.5 rounded-full bg-sky-400 animate-pulse"></span>
                        <span class="text-[10px] text-white/60 tracking-widest uppercase">Live</span>
                    </div>
                </div>

                <!-- Hero text -->
                <div class="mt-auto mb-6 animate-fade-up" style="animation-delay: 0.2s;">
                    <div
                        class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-blue-400/20 ring-1 ring-blue-300/25 mb-6">
                        <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
                            <path d="M6 1l1.5 3H11l-2.7 2 1 3.2L6 7.4l-3.3 1.8 1-3.2L1 4h3.5L6 1z" fill="#93c5fd" />
                        </svg>
                        <span class="text-[11px] text-blue-200/80 tracking-wide">Portal Resmi RT 05 · RW 15</span>
                    </div>

                    <h1 class="text-[46px] font-bold leading-[1.1] text-white mb-4"
                        style="font-family: 'Instrument Serif', serif;">
                        Sistem Informasi<br>
                        <span class="text-sky-300">Warga RT 05</span>
                    </h1>

                    <p class="text-[14px] leading-[1.85] text-white/50 max-w-[340px]">
                        Platform administrasi digital terpadu untuk pengelolaan data warga, surat keterangan, laporan
                        keuangan, dan pengumuman lingkungan.
                    </p>
                </div>

                <!-- Stats row -->
                <div class="grid grid-cols-4 gap-3 mb-8 animate-fade-up" style="animation-delay: 0.3s;">
                    <div
                        class="rounded-2xl bg-white/[0.07] ring-1 ring-white/10 px-4 py-3.5 hover:bg-white/[0.12] transition-colors duration-200">
                        <p class="text-[22px] font-bold text-white leading-none mb-1">148</p>
                        <p class="text-[10px] text-white/40 uppercase tracking-widest leading-tight">Warga</p>
                    </div>
                    <div
                        class="rounded-2xl bg-white/[0.07] ring-1 ring-white/10 px-4 py-3.5 hover:bg-white/[0.12] transition-colors duration-200">
                        <p class="text-[22px] font-bold text-sky-300 leading-none mb-1">52</p>
                        <p class="text-[10px] text-white/40 uppercase tracking-widest leading-tight">KK</p>
                    </div>
                    <div
                        class="rounded-2xl bg-white/[0.07] ring-1 ring-white/10 px-4 py-3.5 hover:bg-white/[0.12] transition-colors duration-200">
                        <p class="text-[22px] font-bold text-white leading-none mb-1">24<span
                                class="text-[14px] font-medium">/7</span></p>
                        <p class="text-[10px] text-white/40 uppercase tracking-widest leading-tight">Akses</p>
                    </div>
                    <div
                        class="rounded-2xl bg-white/[0.07] ring-1 ring-white/10 px-4 py-3.5 hover:bg-white/[0.12] transition-colors duration-200">
                        <p class="text-[22px] font-bold text-indigo-300 leading-none mb-1">RW 15</p>
                        <p class="text-[10px] text-white/40 uppercase tracking-widest leading-tight">Wilayah</p>
                    </div>
                </div>

                <!-- Feature list -->
                <div class="space-y-2.5 mb-auto animate-fade-up" style="animation-delay: 0.4s;">
                    <p class="text-[10px] text-white/30 uppercase tracking-[0.2em] mb-3">Fitur tersedia</p>

                    <div class="flex items-center gap-3 group">
                        <div
                            class="w-7 h-7 rounded-lg bg-blue-500/25 ring-1 ring-blue-400/20 flex items-center justify-center shrink-0">
                            <svg width="13" height="13" viewBox="0 0 16 16" fill="none">
                                <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6zm-6 7c0-3.314 2.686-5 6-5s6 1.686 6 5"
                                    stroke="#93c5fd" stroke-width="1.3" stroke-linecap="round" />
                            </svg>
                        </div>
                        <p class="text-[13px] text-white/60 group-hover:text-white/90 transition-colors">Data &
                            administrasi kependudukan</p>
                    </div>

                    <div class="flex items-center gap-3 group">
                        <div
                            class="w-7 h-7 rounded-lg bg-blue-500/25 ring-1 ring-blue-400/20 flex items-center justify-center shrink-0">
                            <svg width="13" height="13" viewBox="0 0 16 16" fill="none">
                                <rect x="2" y="2" width="12" height="12" rx="2" stroke="#93c5fd" stroke-width="1.3" />
                                <path d="M5 8h6M5 5.5h4M5 10.5h3" stroke="#93c5fd" stroke-width="1.3"
                                    stroke-linecap="round" />
                            </svg>
                        </div>
                        <p class="text-[13px] text-white/60 group-hover:text-white/90 transition-colors">Penerbitan
                            surat keterangan</p>
                    </div>

                    <div class="flex items-center gap-3 group">
                        <div
                            class="w-7 h-7 rounded-lg bg-blue-500/25 ring-1 ring-blue-400/20 flex items-center justify-center shrink-0">
                            <svg width="13" height="13" viewBox="0 0 16 16" fill="none">
                                <path d="M2 11V5l6-3 6 3v6l-6 3-6-3z" stroke="#93c5fd" stroke-width="1.3"
                                    stroke-linejoin="round" />
                                <path d="M8 14V8M2 5l6 3 6-3" stroke="#93c5fd" stroke-width="1.3" />
                            </svg>
                        </div>
                        <p class="text-[13px] text-white/60 group-hover:text-white/90 transition-colors">Iuran bulanan &
                            laporan keuangan</p>
                    </div>

                    <div class="flex items-center gap-3 group">
                        <div
                            class="w-7 h-7 rounded-lg bg-blue-500/25 ring-1 ring-blue-400/20 flex items-center justify-center shrink-0">
                            <svg width="13" height="13" viewBox="0 0 16 16" fill="none">
                                <path d="M3 2h10a1 1 0 0 1 1 1v10a1 1 0 0 1-1 1H3a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1z"
                                    stroke="#93c5fd" stroke-width="1.3" />
                                <path d="M5 6h6M5 9h4" stroke="#93c5fd" stroke-width="1.3" stroke-linecap="round" />
                                <circle cx="11.5" cy="11.5" r="2.5" fill="#0c2d6b" stroke="#93c5fd"
                                    stroke-width="1.2" />
                                <path d="M11.5 10.5v1.5l.8.8" stroke="#93c5fd" stroke-width="1"
                                    stroke-linecap="round" />
                            </svg>
                        </div>
                        <p class="text-[13px] text-white/60 group-hover:text-white/90 transition-colors">Pengumuman &
                            agenda kegiatan</p>
                    </div>
                </div>

                <!-- Footer -->
                <div class="mt-10 pt-6 border-t border-white/[0.08] flex items-center justify-between animate-fade-up"
                    style="animation-delay: 0.5s;">
                    <p class="text-[11px] text-white/25 leading-relaxed">
                        Kel. Babakan Surabaya · Kec. Kiaracondong · Kota Bandung
                    </p>
                    <p class="text-[11px] text-white/20">v2.4.1</p>
                </div>
            </div>
        </div>


        <!-- ═══════════════════════════
             RIGHT PANEL
        ════════════════════════════ -->
        <div class="flex flex-1 flex-col items-center justify-center px-6 py-12 lg:px-16">

            <!-- Mobile brand -->
            <div class="flex lg:hidden items-center gap-2.5 mb-10 animate-fade-up">
                <div class="w-9 h-9 rounded-xl bg-[#0c2d6b] flex items-center justify-center">
                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none">
                        <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z" stroke="white"
                            stroke-width="1.5" fill="none" />
                        <path d="M9 21V12h6v9" stroke="white" stroke-width="1.5" stroke-linecap="round" />
                    </svg>
                </div>
                <span class="font-bold text-[#0c2d6b] text-[16px]">SiWarga RT 05</span>
            </div>

            <!-- Form container -->
            <div class="w-full max-w-[420px] animate-fade-up" style="animation-delay: 0.15s;">

                <!-- Header -->
                <div class="mb-8">
                    <h2 class="text-[32px] font-bold text-slate-900 leading-tight mb-2"
                        style="font-family: 'Instrument Serif', serif;">
                        Selamat datang kembali
                    </h2>
                    <p class="text-[14px] text-slate-400">Masuk menggunakan akun pengurus RT 05</p>
                </div>

                <!-- Status alert -->
                <div v-if="status"
                    class="flex items-center gap-3 bg-blue-50 border border-blue-200 rounded-2xl px-4 py-3 mb-6 animate-fade-up">
                    <svg width="16" height="16" class="text-blue-600 shrink-0" fill="none" viewBox="0 0 16 16">
                        <circle cx="8" cy="8" r="6.5" stroke="currentColor" stroke-width="1.3" />
                        <path d="M8 5v3.5M8 10.5v.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" />
                    </svg>
                    <p class="text-[13px] text-blue-700">{{ status }}</p>
                </div>

                <!-- Form card -->
                <div class="bg-white rounded-3xl shadow-[0_4px_32px_rgba(12,45,107,0.08)] ring-1 ring-slate-100 p-8">
                    <form @submit.prevent="submit" class="space-y-5">

                        <!-- Email -->
                        <div class="space-y-2">
                            <label for="email"
                                class="block text-[12px] font-bold text-slate-500 uppercase tracking-[0.1em]">
                                Email
                            </label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" class="text-slate-300">
                                        <path d="M2 4.5l6 4.5 6-4.5M2 4h12v8H2V4z" stroke="currentColor"
                                            stroke-width="1.3" stroke-linejoin="round" />
                                    </svg>
                                </div>
                                <input id="email" type="email" v-model="form.email" placeholder="pengurus@rt05.id"
                                    required autofocus autocomplete="username"
                                    class="w-full pl-11 pr-4 py-3 text-[14px] text-slate-800 bg-slate-50 border border-slate-200 rounded-xl outline-none placeholder:text-slate-300 transition-all duration-200 focus:bg-white focus:border-[#0c2d6b] focus:ring-4 focus:ring-blue-500/8"
                                    :class="form.errors.email ? '!border-red-300 !bg-red-50 focus:!ring-red-500/10' : ''" />
                            </div>
                            <InputError :message="form.errors.email" class="text-[12px]" />
                        </div>

                        <!-- Password -->
                        <div class="space-y-2">
                            <div class="flex items-center justify-between">
                                <label for="password"
                                    class="block text-[12px] font-bold text-slate-500 uppercase tracking-[0.1em]">
                                    Kata Sandi
                                </label>
                                <Link v-if="canResetPassword" :href="route('password.request')"
                                    class="text-[12px] text-[#0c2d6b]/70 font-semibold hover:text-[#0c2d6b] transition-colors">
                                    Lupa kata sandi?
                                </Link>
                            </div>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-4 flex items-center">
                                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none" class="text-slate-300">
                                        <rect x="2" y="7.5" width="12" height="7" rx="1.5" stroke="currentColor"
                                            stroke-width="1.3" />
                                        <path d="M5 7.5V5a3 3 0 0 1 6 0v2.5" stroke="currentColor" stroke-width="1.3"
                                            stroke-linecap="round" />
                                    </svg>
                                </div>
                                <input id="password" type="password" v-model="form.password" placeholder="••••••••"
                                    required autocomplete="current-password"
                                    class="w-full pl-11 pr-4 py-3 text-[14px] text-slate-800 bg-slate-50 border border-slate-200 rounded-xl outline-none placeholder:text-slate-300 transition-all duration-200 focus:bg-white focus:border-[#0c2d6b] focus:ring-4 focus:ring-blue-500/8"
                                    :class="form.errors.password ? '!border-red-300 !bg-red-50 focus:!ring-red-500/10' : ''" />
                            </div>
                            <InputError :message="form.errors.password" class="text-[12px]" />
                        </div>

                        <!-- Divider -->
                        <div class="h-px bg-slate-100"></div>

                        <!-- Remember me -->
                        <label for="remember" class="flex items-center gap-3 cursor-pointer group">
                            <Checkbox id="remember" name="remember" v-model:checked="form.remember"
                                class="w-4 h-4 rounded accent-[#0c2d6b] cursor-pointer" />
                            <span class="text-[13px] text-slate-500 group-hover:text-slate-700 transition-colors">
                                Ingat saya di perangkat ini
                            </span>
                        </label>

                        <!-- Submit -->
                        <button type="submit" :disabled="form.processing"
                            class="relative w-full py-3.5 flex items-center justify-center gap-2.5 bg-[#0c2d6b] hover:bg-[#0a2558] active:scale-[0.985] text-white text-[14px] font-bold tracking-wide rounded-xl transition-all duration-150 disabled:opacity-60 disabled:cursor-not-allowed overflow-hidden group">
                            <!-- Shine sweep -->
                            <span
                                class="absolute inset-0 bg-gradient-to-r from-transparent via-white/10 to-transparent -translate-x-full group-hover:translate-x-full transition-transform duration-700 ease-in-out pointer-events-none"></span>

                            <template v-if="!form.processing">
                                <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                                    <path d="M2 8h12M9 4l4 4-4 4" stroke="white" stroke-width="1.6"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                Masuk ke Portal
                            </template>
                            <span v-else
                                class="w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin"></span>
                        </button>
                    </form>
                </div>

                <!-- Info pills row -->
                <div class="mt-6 flex items-center justify-center gap-3 flex-wrap">
                    <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white ring-1 ring-slate-200">
                        <div class="w-1.5 h-1.5 rounded-full bg-sky-500 animate-pulse"></div>
                        <span class="text-[11px] text-slate-400">Sistem online</span>
                    </div>
                    <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white ring-1 ring-slate-200">
                        <svg width="11" height="11" viewBox="0 0 12 12" fill="none">
                            <path d="M6 1a5 5 0 1 1 0 10A5 5 0 0 1 6 1zm0 2v4l2.5 1.5" stroke="#94a3b8"
                                stroke-width="1.2" stroke-linecap="round" />
                        </svg>
                        <span class="text-[11px] text-slate-400">Pembaruan 08:00 WIB</span>
                    </div>
                    <div class="flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-white ring-1 ring-slate-200">
                        <svg width="11" height="11" viewBox="0 0 12 12" fill="none">
                            <rect x="1.5" y="3.5" width="9" height="7" rx="1" stroke="#94a3b8" stroke-width="1.1" />
                            <path d="M4 3.5V2.5a2 2 0 0 1 4 0v1" stroke="#94a3b8" stroke-width="1.1"
                                stroke-linecap="round" />
                        </svg>
                        <span class="text-[11px] text-slate-400">Koneksi aman</span>
                    </div>
                </div>

                <!-- Help note -->
                <p class="mt-5 text-center text-[12px] text-slate-300 leading-relaxed">
                    Kendala akses? Hubungi Ketua RT atau<br>administrator <span
                        class="text-slate-400 font-medium">rizqiaakbr@gmail.com</span>
                </p>
            </div>
        </div>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Instrument+Serif:ital@0;1&display=swap');

@keyframes fade-up {
    from {
        opacity: 0;
        transform: translateY(16px);
    }

    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes orb-slow {

    0%,
    100% {
        transform: translate(0, 0) scale(1);
    }

    50% {
        transform: translate(12px, -16px) scale(1.06);
    }
}

.animate-fade-up {
    animation: fade-up 0.55s cubic-bezier(0.22, 1, 0.36, 1) both;
}

.animate-orb-slow {
    animation: orb-slow 10s ease-in-out infinite;
}
</style>