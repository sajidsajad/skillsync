<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    stats: Object,
    activities: Array
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h2 class="font-black text-3xl text-slate-900 tracking-tight leading-none uppercase">
                        Welcome Back, {{ $page.props.auth.user.name.split(' ')[0] }}!
                    </h2>
                    <p class="text-slate-500 text-sm mt-2 font-medium">
                        Here's what's happening with your <span class="text-emerald-600 font-bold uppercase">{{ $page.props.auth.user.role }}</span> account today.
                    </p>
                </div>
                
                <Link v-if="$page.props.auth.user.role === 'client'" 
                    :href="route('projects.create')" 
                    class="bg-emerald-600 text-white px-8 py-3 rounded-2xl font-black shadow-xl shadow-emerald-100 hover:bg-emerald-700 transition-all active:scale-95">
                    + POST NEW PROJECT
                </Link>
                <Link v-else 
                    :href="route('projects.index')" 
                    class="bg-slate-900 text-white px-8 py-3 rounded-2xl font-black shadow-xl shadow-slate-200 hover:bg-slate-800 transition-all active:scale-95">
                    FIND WORK
                </Link>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-emerald-50 transition-all duration-500 group">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">
                                    {{ $page.props.auth.user.role === 'client' ? 'Active Projects' : 'Active Jobs' }}
                                </p>
                                <h4 class="text-4xl font-black text-slate-900 leading-none">
                                    {{ $page.props.auth.user.role === 'client' ? stats.active_projects : stats.active_jobs }}
                                </h4>
                            </div>
                            <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl group-hover:scale-110 transition-transform">
                                💼
                            </div>
                        </div>
                    </div>

                    <div class="bg-slate-900 p-8 rounded-[2.5rem] shadow-2xl shadow-slate-200 relative overflow-hidden group">
                        <div class="absolute -right-4 -top-4 h-24 w-24 bg-emerald-500/10 rounded-full blur-2xl"></div>
                        
                        <div class="relative z-10 flex justify-between items-start">
                            <div>
                                <p class="text-[10px] font-black text-emerald-400 uppercase tracking-[0.2em] mb-1">
                                    {{ $page.props.auth.user.role === 'client' ? 'Total Investment' : 'Total Earnings' }}
                                </p>
                                <h4 class="text-4xl font-black text-white leading-none">
                                    ${{ $page.props.auth.user.role === 'client' ? stats.total_spent : stats.total_earnings }}
                                </h4>
                            </div>
                            <div class="h-12 w-12 rounded-2xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center text-xl">
                                💰
                            </div>
                        </div>
                    </div>

                    <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm hover:shadow-xl hover:shadow-emerald-50 transition-all duration-500 group">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-1">
                                    {{ $page.props.auth.user.role === 'client' ? 'Reviews Pending' : 'Proposals Sent' }}
                                </p>
                                <h4 class="text-4xl font-black text-slate-900 leading-none">
                                    {{ $page.props.auth.user.role === 'client' ? stats.pending_reviews : stats.proposals_sent }}
                                </h4>
                            </div>
                            <div class="h-12 w-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl group-hover:rotate-12 transition-transform">
                                {{ $page.props.auth.user.role === 'client' ? '📝' : '📨' }}
                            </div>
                        </div>
                    </div>

                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                    <div class="bg-white p-10 rounded-[3rem] border border-slate-100 shadow-sm">
                        <h3 class="font-black text-xl text-slate-900 mb-8 uppercase tracking-tight flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                            Recent Activity
                        </h3>

                        <div class="space-y-8">
                            <div v-for="(activity, index) in activities" :key="index" 
                                class="flex items-start gap-4 group cursor-pointer relative">
                                
                                <div v-if="index !== activities.length - 1" 
                                    class="absolute left-[7px] top-6 w-[2px] h-full bg-slate-50"></div>

                                <div class="mt-1.5 h-3.5 w-3.5 rounded-full border-2 border-white shadow-sm transition-all duration-500 group-hover:scale-125 z-10"
                                    :class="{
                                        'bg-emerald-500 shadow-emerald-200': activity.type === 'proposal' || activity.type === 'payment',
                                        'bg-blue-500 shadow-blue-200': activity.type === 'work' || activity.type === 'hired',
                                        'bg-amber-500 shadow-amber-200': activity.type === 'alert'
                                    }">
                                </div>

                                <div class="flex-1">
                                    <p class="text-sm font-bold text-slate-700 group-hover:text-emerald-700 transition-colors duration-300">
                                        {{ activity.text }}
                                    </p>
                                    <p class="text-[10px] text-slate-400 font-black uppercase tracking-widest mt-1">
                                        {{ activity.time }}
                                    </p>
                                </div>
                            </div>

                            <div v-if="activities.length === 0" class="py-4 text-center">
                                <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">No activity yet</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-emerald-600 p-10 rounded-[3rem] text-white relative flex flex-col justify-between">
                        <div>
                            <h3 class="font-black text-2xl mb-2">Need Help, {{ $page.props.auth.user.name.split(' ')[0] }}?</h3>
                            <p class="text-emerald-100 text-sm font-medium">Check out our premium guides on how to scale your business using SkillSync.</p>
                        </div>
                        <button class="mt-8 bg-white text-emerald-600 px-6 py-3 rounded-xl font-black text-xs uppercase self-start shadow-lg">
                            Read Documentation
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </AuthenticatedLayout>
</template>