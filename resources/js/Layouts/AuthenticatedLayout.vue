<script setup>
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import NavLink from '@/Components/NavLink.vue';
import { Link } from '@inertiajs/vue3';
import GlobalNotification from '@/Components/GlobalNotification.vue';

const isUserMenuOpen = ref(false);
</script>

<template>
    <div class="flex h-screen bg-slate-50 font-sans relative">
        <GlobalNotification />

        <aside class="w-64 bg-slate-900 text-white hidden md:flex flex-col shadow-2xl z-20">
            <div class="p-6 flex items-center gap-3 border-b border-slate-800">
                <ApplicationLogo class="block h-9 w-auto fill-current text-emerald-400" />
                <span class="text-xl font-black tracking-tighter text-white uppercase">SkillSync</span>
            </div>

            <nav class="flex-1 px-4 py-8 space-y-2 overflow-y-auto">
                <NavLink :href="route('dashboard')" :active="route().current('dashboard')" class="sidebar-link">
                    <span class="text-lg mr-3">📊</span> Dashboard
                </NavLink>

                <NavLink :href="route('projects.index')" :active="route().current('projects.*')" class="sidebar-link">
                    <span class="text-lg mr-3">⚔️</span> Projects
                </NavLink>

                <div class="pt-6 text-[10px] font-bold text-slate-500 uppercase tracking-[0.2em] px-4 mb-2">Finance</div>
                
                <NavLink :href="route('wallet.index')" :active="route().current('wallet.*')" class="sidebar-link">
                    <span class="text-lg mr-3">💰</span> Wallet
                </NavLink>
                
               <NavLink :href="route('transactions.index')" :active="route().current('transactions.index')" class="sidebar-link">
                    <span class="text-lg mr-3">📜</span> Transactions
                </NavLink>
            </nav>

            <div class="p-5 border-t border-slate-800 bg-slate-950/20">
                <div class="flex items-center gap-3 px-2">
                    <div class="h-10 w-10 rounded-xl bg-emerald-600 flex items-center justify-center text-white font-black shadow-lg shadow-emerald-900/40">
                        {{ $page.props.auth.user.name.charAt(0).toUpperCase() }}
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-sm font-bold text-white truncate">{{ $page.props.auth.user.name }}</p>
                        <p class="text-[10px] text-emerald-400 font-bold uppercase tracking-wider">{{ $page.props.auth.user.role }}</p>
                    </div>
                </div>
            </div>
        </aside>

        <div class="flex-1 flex flex-col overflow-hidden">
            <header class="bg-white border-b border-emerald-100 z-10 py-3 px-8 shadow-sm" v-if="$slots.header">
                <div class="flex justify-between items-center">
                    <div class="text-slate-800">
                        <slot name="header" />
                    </div>
                    
                    <div class="flex items-center gap-6">
                        <div class="hidden sm:flex items-center gap-1.5 text-[10px] font-black text-emerald-600 bg-emerald-50 px-3 py-1.5 rounded-full border border-emerald-100 uppercase tracking-widest">
                            <span class="h-2 w-2 rounded-full bg-emerald-500 animate-pulse"></span>
                            Online
                        </div>

                        <div class="relative">
                            <button @click="isUserMenuOpen = !isUserMenuOpen" 
                                    class="flex items-center gap-2 p-1.5 rounded-xl hover:bg-emerald-50 transition-all border border-transparent hover:border-emerald-100 group">
                                <div class="h-8 w-8 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs font-bold shadow-md shadow-emerald-200 group-hover:bg-emerald-700">
                                    {{ $page.props.auth.user.name.charAt(0).toUpperCase() }}
                                </div>
                                <span class="text-xs font-bold text-slate-600 group-hover:text-emerald-700 transition-colors">My Account</span>
                                <span class="text-emerald-400 text-[10px] transition-transform duration-300" :class="{'rotate-180': isUserMenuOpen}">▼</span>
                            </button>

                            <div v-if="isUserMenuOpen" 
                                 @click.away="isUserMenuOpen = false"
                                 class="absolute right-0 mt-3 w-56 bg-white rounded-2xl shadow-2xl border border-emerald-50 py-2 z-50 overflow-hidden animate-in fade-in slide-in-from-top-2">
                                
                                <div class="px-5 py-3 bg-emerald-50/50 border-b border-emerald-50 mb-1">
                                    <p class="text-[10px] font-black text-emerald-600 uppercase tracking-widest">Logged in as</p>
                                    <p class="text-xs font-bold text-slate-800 truncate">{{ $page.props.auth.user.email }}</p>
                                </div>

                                <Link :href="route('profile.edit')" class="flex items-center px-5 py-3 text-xs font-bold text-slate-600 hover:bg-emerald-50 hover:text-emerald-700 transition group">
                                    <span class="mr-3 opacity-70 group-hover:opacity-100">⚙️</span> Profile Settings
                                </Link>

                                <Link :href="route('logout')" method="post" as="button" class="w-full text-left flex items-center px-5 py-3 text-xs font-bold text-rose-500 hover:bg-rose-50 transition group">
                                    <span class="mr-3 opacity-70 group-hover:opacity-100">🚪</span> Logout Account
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <main class="flex-1 overflow-y-auto p-8 bg-slate-50/50">
                <slot />
            </main>
        </div>
    </div>
</template>

<style scoped>
.sidebar-link {
    @apply flex items-center px-4 py-3 text-slate-400 hover:bg-slate-800 hover:text-emerald-400 rounded-xl transition-all duration-300 border-none text-sm font-medium;
}

:deep(.sidebar-link.active) {
    @apply bg-emerald-600 text-white font-bold shadow-xl shadow-emerald-900/30 ring-1 ring-emerald-500/50;
}
</style>