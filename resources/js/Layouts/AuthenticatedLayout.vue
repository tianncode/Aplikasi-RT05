<script setup>
import { ref, computed } from 'vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link, usePage } from '@inertiajs/vue3';

const showingMobileMenu = ref(false)
const sidebarCollapsed = ref(false)
const page = usePage()

// 🔒 aman kalau user belum ke-load
const user = computed(() => page.props.auth?.user ?? {})

// 🔒 aman kalau nama kosong / undefined
const initials = computed(() => {
    if (!user.value?.name) return 'U'

    return user.value.name
        .split(' ')
        .slice(0, 2)
        .map(n => n[0])
        .join('')
        .toUpperCase()
})

const navItems = [
    {
        label: 'Dashboard',
        route: 'dashboard',
        icon: `<path d="M3 9.5L10 3l7 6.5V19a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z" stroke="currentColor" stroke-width="1.5" fill="none"/><path d="M8 20v-6h4v6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>`,
    },
    {
        label: 'Data Warga',
        route: 'penduduk.index',
        icon: `<path d="M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8zm-6 8c0-3.5 2.686-5 6-5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/><path d="M16 14v6M13 17h6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>`,
    },
    {
        label: 'Kartu Keluarga',
        route: 'kartu-keluarga.index',
        icon: `<rect x="2" y="4" width="20" height="15" rx="2" stroke="currentColor" stroke-width="1.5" fill="none"/><path d="M8 10a2 2 0 1 0 0-4 2 2 0 0 0 0 4zm-3 4c0-1.66 1.34-2.5 3-2.5s3 .84 3 2.5" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/><path d="M15 8h4M15 12h3" stroke="currentColor" stroke-width="1.4" stroke-linecap="round"/>`,
    }
];

const navGroups = [
    { label: 'Menu Utama', items: navItems.slice(0, 2) },
    { label: 'Administrasi', items: navItems.slice(2, 5) },
];
</script>

<template>
    <div class="flex h-screen overflow-hidden bg-[#f5f6fa]" style="font-family: 'Plus Jakarta Sans', sans-serif;">

        <!-- ════════════════════════════
             SIDEBAR (desktop)
        ═════════════════════════════ -->
        <aside class="hidden lg:flex flex-col bg-[#0d1b3e] transition-all duration-300 shrink-0 relative h-screen"
            :class="sidebarCollapsed ? 'w-[64px]' : 'w-[220px]'">

            <!-- Brand -->
            <div class="flex items-center gap-3 h-[60px] px-4 shrink-0 border-b border-white/[0.06]">
                <div class="w-8 h-8 rounded-lg bg-sky-500 flex items-center justify-center shrink-0 shadow-sm">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                        <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z" stroke="white"
                            stroke-width="1.8" fill="none" />
                        <path d="M9 21V13h6v8" stroke="white" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </div>
                <transition name="fade-slide">
                    <div v-if="!sidebarCollapsed" class="overflow-hidden">
                        <p class="text-white font-bold text-[13.5px] leading-tight whitespace-nowrap">SiWarga</p>
                        <p class="text-white/30 text-[10px] tracking-[0.12em] uppercase leading-tight">RT 05 · RW 02</p>
                    </div>
                </transition>
            </div>

            <!-- Nav -->
            <nav class="flex-1 overflow-y-auto py-4 px-2.5 space-y-5">
                <div v-for="group in navGroups" :key="group.label">

                    <!-- Group label -->
                    <template v-if="!sidebarCollapsed">
                        <transition name="fade-slide">
                            <p class="text-[9.5px] font-bold text-white/20 uppercase tracking-[0.2em] px-2.5 mb-1.5">
                                {{ group.label }}
                            </p>
                        </transition>
                    </template>

                    <template v-else>
                        <div class="h-px bg-white/[0.06] mx-2 mb-2"></div>
                    </template>

                    <!-- Menu items -->
                    <div class="space-y-0.5">
                        <Link v-for="item in group.items" :key="item.label" :href="route(item.route)"
                            class="flex items-center gap-3 py-2 rounded-lg transition-all duration-150 group relative"
                            :class="[
                                sidebarCollapsed ? 'px-2 justify-center' : 'px-2.5',
                                route().current(item.route)
                                    ? 'bg-white/10 text-white'
                                    : 'text-white/40 hover:bg-white/[0.06] hover:text-white/80'
                            ]">

                            <!-- Left accent bar -->
                            <span v-if="route().current(item.route.replace('.index', '.*'))"
                                class="absolute left-0 inset-y-1 w-0.5 bg-sky-400 rounded-full"></span>

                            <!-- Icon -->
                            <svg width="17" height="17" viewBox="0 0 24 24" fill="none"
                                class="shrink-0 transition-colors" :class="$page.url.startsWith('/' + item.route.split('.')[0])
                                    ? 'text-sky-400'
                                    : 'text-white/35 group-hover:text-white/70'" v-html="item.icon"></svg>

                            <!-- Label -->
                            <transition name="fade-slide">
                                <span v-if="!sidebarCollapsed" class="text-[12.5px] font-medium leading-none truncate">
                                    {{ item.label }}
                                </span>
                            </transition>

                            <!-- Tooltip collapsed -->
                            <div v-if="sidebarCollapsed"
                                class="absolute left-full ml-3 px-2.5 py-1.5 bg-slate-900 text-white text-[11.5px] font-medium rounded-lg whitespace-nowrap opacity-0 pointer-events-none group-hover:opacity-100 transition-opacity duration-150 z-50 shadow-lg">
                                {{ item.label }}
                                <span
                                    class="absolute top-1/2 -translate-y-1/2 -left-1 w-2 h-2 bg-slate-900 rotate-45"></span>
                            </div>

                        </Link>
                    </div>
                </div>
            </nav>

            <!-- User section -->
            <div class="px-2.5 pb-4 pt-3 border-t border-white/[0.06] shrink-0">
                <Dropdown align="top-right" width="52">
                    <template #trigger>
                        <button
                            class="w-full flex items-center gap-3 px-2.5 py-2 rounded-lg hover:bg-white/[0.06] transition-colors group"
                            :class="sidebarCollapsed ? 'justify-center' : ''">
                            <div
                                class="w-7 h-7 rounded-full bg-sky-500/20 ring-1 ring-sky-500/30 flex items-center justify-center shrink-0">
                                <span class="text-[10px] font-bold text-sky-300">{{ initials }}</span>
                            </div>
                            <transition name="fade-slide">
                                <div v-if="!sidebarCollapsed" class="flex-1 min-w-0 text-left">
                                    <p class="text-[12px] font-semibold text-white/80 truncate leading-tight">{{
                                        user.name }}</p>
                                    <p class="text-[10px] text-white/30 truncate leading-tight mt-0.5">Pengurus RT 05
                                    </p>
                                </div>
                            </transition>
                        </button>
                    </template>
                    <template #content>
                        <div class="px-4 py-3 border-b border-slate-100">
                            <p class="text-[13px] font-semibold text-slate-800">{{ user.name }}</p>
                            <p class="text-[11px] text-slate-400 truncate">{{ user.email }}</p>
                        </div>
                        <DropdownLink :href="route('profile.edit')">
                            <div class="flex items-center gap-2.5">
                                <svg width="14" height="14" viewBox="0 0 16 16" fill="none" class="text-slate-400">
                                    <circle cx="8" cy="5.5" r="2.5" stroke="currentColor" stroke-width="1.3" />
                                    <path d="M3 14c0-2.761 2.239-4 5-4s5 1.239 5 4" stroke="currentColor"
                                        stroke-width="1.3" stroke-linecap="round" />
                                </svg>
                                Profil Saya
                            </div>
                        </DropdownLink>
                        <DropdownLink :href="route('logout')" method="post" as="button">
                            <div class="flex items-center gap-2.5 text-red-500">
                                <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                                    <path d="M6 2H3a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3M10 11l3-3-3-3M13 8H6"
                                        stroke="currentColor" stroke-width="1.3" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                Keluar
                            </div>
                        </DropdownLink>
                    </template>
                </Dropdown>
            </div>
        </aside>

        <!-- ════════════════════════════
             MAIN AREA
        ═════════════════════════════ -->
        <div class="flex flex-col flex-1 min-w-0 h-screen">

            <!-- TOP NAVBAR -->
            <header
                class="h-[60px] bg-white border-b border-slate-100/80 flex items-center px-4 sm:px-5 gap-3 shrink-0 z-20">

                <!-- Collapse toggle (desktop) -->
                <button @click="sidebarCollapsed = !sidebarCollapsed"
                    class="hidden lg:flex w-8 h-8 items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all">
                    <svg width="15" height="15" viewBox="0 0 16 16" fill="none">
                        <path d="M2 4h12M2 8h12M2 12h12" stroke="currentColor" stroke-width="1.5"
                            stroke-linecap="round" />
                    </svg>
                </button>

                <!-- Mobile hamburger + brand -->
                <div class="flex items-center gap-3 lg:hidden">
                    <button @click="showingMobileMenu = !showingMobileMenu"
                        class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:bg-slate-100 transition-all">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
                            <path d="M2 4h12M2 8h12M2 12h12" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" />
                        </svg>
                    </button>
                    <div class="flex items-center gap-2">
                        <div class="w-7 h-7 rounded-lg bg-sky-500 flex items-center justify-center">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none">
                                <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z" stroke="white"
                                    stroke-width="1.8" fill="none" />
                                <path d="M9 21V13h6v8" stroke="white" stroke-width="1.8" stroke-linecap="round" />
                            </svg>
                        </div>
                        <span class="font-bold text-slate-800 text-[13.5px]">SiWarga RT 05</span>
                    </div>
                </div>

                <!-- Page title slot -->
                <div v-if="$slots.header" class="hidden sm:block flex-1">
                    <slot name="header" />
                </div>
                <div v-else class="flex-1"></div>

                <!-- Right actions -->
                <div class="flex items-center gap-1.5">

                    <!-- Notif -->
                    <button
                        class="relative w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-all">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
                            <path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9" stroke="currentColor"
                                stroke-width="1.5" fill="none" stroke-linecap="round" />
                            <path d="M13.73 21a2 2 0 0 1-3.46 0" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" />
                        </svg>
                        <span
                            class="absolute top-1.5 right-1.5 w-1.5 h-1.5 bg-red-500 rounded-full ring-1 ring-white"></span>
                    </button>

                    <div class="w-px h-5 bg-slate-100 mx-1"></div>

                    <!-- User -->
                    <Dropdown align="right" width="52">
                        <template #trigger>
                            <button
                                class="flex items-center gap-2 pl-0.5 pr-2 py-1 rounded-xl hover:bg-slate-100 transition-all group">
                                <div class="w-7 h-7 rounded-full bg-[#0d1b3e] flex items-center justify-center">
                                    <span class="text-[10px] font-bold text-sky-300">{{ initials }}</span>
                                </div>
                                <div class="hidden sm:block text-left">
                                    <p class="text-[12.5px] font-semibold text-slate-700 leading-tight">{{ user.name }}
                                    </p>
                                    <p class="text-[10px] text-slate-400 leading-tight">Pengurus RT 05</p>
                                </div>
                                <svg width="12" height="12" viewBox="0 0 16 16" fill="none"
                                    class="hidden sm:block text-slate-300">
                                    <path d="M4 6l4 4 4-4" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        </template>
                        <template #content>
                            <div class="px-4 py-3 border-b border-slate-100">
                                <p class="text-[13px] font-semibold text-slate-800">{{ user.name }}</p>
                                <p class="text-[11px] text-slate-400 truncate">{{ user.email }}</p>
                            </div>
                            <DropdownLink :href="route('profile.edit')">
                                <div class="flex items-center gap-2.5">
                                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none" class="text-slate-400">
                                        <circle cx="8" cy="5.5" r="2.5" stroke="currentColor" stroke-width="1.3" />
                                        <path d="M3 14c0-2.761 2.239-4 5-4s5 1.239 5 4" stroke="currentColor"
                                            stroke-width="1.3" stroke-linecap="round" />
                                    </svg>
                                    Profil Saya
                                </div>
                            </DropdownLink>
                            <DropdownLink :href="route('logout')" method="post" as="button">
                                <div class="flex items-center gap-2.5 text-red-500">
                                    <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
                                        <path d="M6 2H3a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h3M10 11l3-3-3-3M13 8H6"
                                            stroke="currentColor" stroke-width="1.3" stroke-linecap="round"
                                            stroke-linejoin="round" />
                                    </svg>
                                    Keluar
                                </div>
                            </DropdownLink>
                        </template>
                    </Dropdown>
                </div>
            </header>

            <!-- Mobile page title -->
            <div v-if="$slots.header" class="sm:hidden px-4 py-3 bg-white border-b border-slate-100">
                <slot name="header" />
            </div>

            <!-- PAGE CONTENT -->
            <main class="flex-1 overflow-y-auto">
                <slot />
            </main>

            <!-- Footer -->
            <footer class="px-5 py-3.5 border-t border-slate-100 bg-white">
                <div class="flex items-center justify-between">
                    <p class="text-[11px] text-slate-300">SiWarga RT 05 · RW 02 · Kecamatan Kiaracondong · Kota Bandung</p>
                    <p class="text-[11px] text-slate-300">v2.4.1 &mdash; &copy; 2025</p>
                </div>
            </footer>
        </div>

        <!-- ════════════════════════════
             MOBILE DRAWER
        ═════════════════════════════ -->
        <transition name="drawer">
            <div v-if="showingMobileMenu" class="fixed inset-0 z-50 lg:hidden flex">
                <div class="absolute inset-0 bg-black/50 backdrop-blur-sm" @click="showingMobileMenu = false"></div>
                <div class="relative w-[260px] bg-[#0d1b3e] flex flex-col h-full shadow-2xl">

                    <!-- Header -->
                    <div class="flex items-center justify-between px-4 h-[60px] border-b border-white/[0.06]">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-lg bg-sky-500 flex items-center justify-center">
                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none">
                                    <path d="M3 9.5L12 3l9 6.5V20a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V9.5z" stroke="white"
                                        stroke-width="1.8" fill="none" />
                                    <path d="M9 21V13h6v8" stroke="white" stroke-width="1.8" stroke-linecap="round" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-white font-bold text-[13.5px] leading-tight">SiWarga</p>
                                <p class="text-white/30 text-[10px] tracking-widest uppercase leading-tight">RT 05 · RW
                                    02</p>
                            </div>
                        </div>
                        <button @click="showingMobileMenu = false"
                            class="w-7 h-7 flex items-center justify-center rounded-lg text-white/40 hover:text-white hover:bg-white/10 transition-all">
                            <svg width="13" height="13" viewBox="0 0 14 14" fill="none">
                                <path d="M1 1l12 12M13 1L1 13" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" />
                            </svg>
                        </button>
                    </div>

                    <!-- Nav -->
                    <nav class="flex-1 overflow-y-auto py-4 px-2.5 space-y-5">
                        <div v-for="group in navGroups" :key="group.label">
                            <p class="text-[9.5px] font-bold text-white/20 uppercase tracking-[0.2em] px-2.5 mb-1.5">
                                {{ group.label }}
                            </p>
                            <div class="space-y-0.5">
                                <Link v-for="item in group.items" :key="item.label" :href="route(item.route)"
                                    @click="showingMobileMenu = false"
                                    class="flex items-center gap-3 px-2.5 py-2.5 rounded-lg transition-all group relative"
                                    :class="route().current(item.route)
                                        ? 'bg-white/10 text-white'
                                        : 'text-white/40 hover:bg-white/[0.06] hover:text-white/80'">
                                    <span v-if="route().current(item.route)"
                                        class="absolute left-0 inset-y-1.5 w-0.5 bg-sky-400 rounded-full" />
                                    <svg width="17" height="17" viewBox="0 0 24 24" fill="none" class="shrink-0"
                                        :class="route().current(item.route) ? 'text-sky-400' : 'text-white/35 group-hover:text-white/70'"
                                        v-html="item.icon" />
                                    <span class="text-[13px] font-medium">{{ item.label }}</span>
                                </Link>
                            </div>
                        </div>
                    </nav>

                    <!-- User -->
                    <div class="px-2.5 pb-5 pt-3 border-t border-white/[0.06]">
                        <div class="flex items-center gap-3 px-2.5 py-2.5 rounded-lg">
                            <div
                                class="w-8 h-8 rounded-full bg-sky-500/20 ring-1 ring-sky-500/30 flex items-center justify-center shrink-0">
                                <span class="text-[11px] font-bold text-sky-300">{{ initials }}</span>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-[12px] font-semibold text-white/80 truncate leading-tight">{{ user.name
                                }}</p>
                                <p class="text-[10px] text-white/30 leading-tight mt-0.5">{{ user.email }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </transition>
    </div>
</template>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap');

.fade-slide-enter-active,
.fade-slide-leave-active {
    transition: opacity 0.18s ease, transform 0.18s ease;
}

.fade-slide-enter-from,
.fade-slide-leave-to {
    opacity: 0;
    transform: translateX(-5px);
}

.drawer-enter-active,
.drawer-leave-active {
    transition: opacity 0.22s ease;
}

.drawer-enter-from,
.drawer-leave-to {
    opacity: 0;
}

.drawer-enter-active .relative,
.drawer-leave-active .relative {
    transition: transform 0.22s ease;
}

.drawer-enter-from .relative,
.drawer-leave-to .relative {
    transform: translateX(-100%);
}
</style>