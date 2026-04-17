<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    projects: Object
});

// Helper function for status colors
const getStatusClass = (status) => {
    switch (status) {
        case 'open': return 'bg-emerald-100 text-emerald-700 border-emerald-200';
        case 'hired': return 'bg-blue-100 text-blue-700 border-blue-200';
        case 'pending_review': return 'bg-amber-100 text-amber-700 border-amber-200';
        case 'completed': return 'bg-slate-100 text-slate-600 border-slate-200';
        default: return 'bg-slate-50 text-slate-500 border-slate-100';
    }
};
</script>

<template>
    <Head title="Projects Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div>
                    <h2 class="font-black text-3xl text-slate-900 tracking-tight leading-none">
                        {{ $page.props.auth.user.role === 'client' ? 'Client Dashboard' : 'Marketplace & Jobs' }}
                    </h2>
                    <p class="text-slate-500 text-sm mt-2 font-medium">
                        {{ $page.props.auth.user.role === 'client' 
                            ? 'Manage your projects, hire talent, and track progress.' 
                            : 'Browse open opportunities or manage your active work.' 
                        }}
                    </p>
                </div>

                <div class="flex items-center gap-3">
                    <Link v-if="$page.props.auth.user.role === 'client'" :href="route('projects.create')" 
                        class="group bg-emerald-600 text-white px-6 py-3 rounded-xl font-bold shadow-xl shadow-emerald-200 hover:bg-emerald-700 transition-all active:scale-95 flex items-center gap-2">
                        <span class="text-xl group-hover:rotate-90 transition-transform duration-300">+</span> 
                        Post New Project
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8" v-if="projects.data.length > 0">
                    <div class="bg-white p-6 rounded-[2rem] border border-slate-100 shadow-sm">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Projects</p>
                        <p class="text-3xl font-black text-slate-900">{{ projects.total }}</p>
                    </div>
                    </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-[2.5rem] border border-slate-100">
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-100">
                            <thead class="bg-slate-50/50">
                                <tr>
                                    <th class="px-8 py-5 text-left text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Project Details</th>
                                    
                                    <th v-if="$page.props.auth.user.role === 'client'" class="px-8 py-5 text-left text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Freelancer</th>
                                    <th v-else class="px-8 py-5 text-left text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Client / Tenant</th>

                                    <th class="px-8 py-5 text-left text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Budget</th>
                                    <th class="px-8 py-5 text-left text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Status</th>
                                    <th class="px-8 py-5 text-right text-xs font-black text-slate-400 uppercase tracking-[0.2em]">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-slate-50">
                                <tr v-for="project in projects.data" :key="project.id" class="hover:bg-emerald-50/30 transition-colors group">
                                    <td class="px-8 py-5">
                                        <div class="text-sm font-bold text-slate-900 group-hover:text-emerald-700 transition-colors">{{ project.title }}</div>
                                        <div class="text-xs text-slate-500 mt-1 line-clamp-1 font-medium">{{ project.description }}</div>
                                    </td>

                                    <td class="px-8 py-5 text-sm font-bold text-slate-600">
                                        <div v-if="$page.props.auth.user.role === 'client'" class="flex items-center gap-2">
                                            <div class="h-8 w-8 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xs shadow-sm">💻</div>
                                            <span>{{ project.freelancer ? project.freelancer.name : 'Waiting for Bids...' }}</span>
                                        </div>
                                        <div v-else class="flex items-center gap-2">
                                            <div class="h-8 w-8 rounded-xl bg-purple-100 text-purple-600 flex items-center justify-center text-xs shadow-sm">🏢</div>
                                            <span>{{ project.client.name }}</span>
                                        </div>
                                    </td>

                                    <td class="px-8 py-5 text-sm">
                                        <span class="font-mono font-black text-emerald-600 bg-emerald-50 px-2 py-1 rounded-lg border border-emerald-100">
                                            ${{ project.budget }}
                                        </span>
                                    </td>
                                    
                                    <td class="px-8 py-5 text-sm">
                                        <span class="px-3 py-1 rounded-lg text-[10px] font-black uppercase tracking-widest border shadow-sm"
                                              :class="getStatusClass(project.status)">
                                            {{ project.status.replace('_', ' ') }}
                                        </span>
                                    </td>
                                    
                                    <td class="px-8 py-5 text-right text-sm">
                                        <Link :href="route('projects.show', project.id)" 
                                            class="inline-flex items-center gap-1 text-[10px] font-black text-slate-400 hover:text-emerald-600 uppercase tracking-widest transition-all hover:translate-x-1">
                                            {{ $page.props.auth.user.role === 'client' ? 'Manage' : 'View & Apply' }}
                                            <span class="text-lg">→</span>
                                        </Link>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <div v-if="projects.links && projects.links.length > 3" 
                             class="p-8 bg-slate-50/30 border-t border-slate-50 flex justify-center gap-2">
                            <Link 
                                v-for="(link, index) in projects.links" 
                                :key="index"
                                :href="link.url || '#'"
                                v-html="link.label"
                                class="px-4 py-2 rounded-xl text-xs font-black transition-all"
                                :class="[
                                    link.active 
                                        ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-200' 
                                        : 'bg-white text-slate-400 hover:bg-emerald-50 hover:text-emerald-600 border border-slate-100',
                                    !link.url ? 'opacity-30 cursor-not-allowed' : 'active:scale-95'
                                ]"
                            />
                        </div>
                    </div>

                    <div v-if="projects.data.length === 0" class="text-center py-24 bg-slate-50/20">
                        <div class="text-6xl mb-6 opacity-20">📂</div>
                        <h3 class="text-xl font-black text-slate-800 uppercase tracking-tight">No Projects Found</h3>
                        <p class="text-slate-500 text-sm mb-8 font-medium max-w-xs mx-auto">
                            {{ $page.props.auth.user.role === 'client' 
                                ? "You haven't posted any projects yet. Start by creating one!" 
                                : "There are no open projects available right now. Check back later!" 
                            }}
                        </p>
                        <Link v-if="$page.props.auth.user.role === 'client'" :href="route('projects.create')" 
                              class="bg-emerald-600 text-white px-8 py-4 rounded-2xl font-black shadow-xl shadow-emerald-100 hover:bg-emerald-700 transition-all">
                            Create Your First Project
                        </Link>
                    </div>

                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>