<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    project: Object // Ensure backend sends: Project::with(['proposals.freelancer', 'submissions', 'client', 'freelancer', 'escrows'])
});

// Finance logic
const lockedAmount = computed(() => {
    return props.project.escrows?.filter(e => e.status === 'held')
        .reduce((sum, e) => sum + parseFloat(e.amount), 0).toFixed(2) || '0.00';
});

// --- FORMS ---

// 1. Hire Form (Dynamic ID use karega)
const hireForm = useForm({
    project_id: props.project.id,
    freelancer_id: null, 
    amount: 0,
});

// 2. Bid/Proposal Form (For Freelancers)
const bidForm = useForm({
    project_id: props.project.id,
    amount: props.project.budget,
    message: '',
});

// 3. Work Submission Form
const submissionForm = useForm({
    content: '',
    link: '',
    file: null,
});

const releaseForm = useForm({});

// --- ACTIONS ---

const placeBid = () => {
    bidForm.post(route('proposals.store'), {
        onSuccess: () => bidForm.reset(),
    });
};

const hireFreelancer = (bid) => {
    if (confirm(`Hire ${bid.freelancer.name} for $${bid.amount}?`)) {
        hireForm.freelancer_id = bid.freelancer_id;
        hireForm.amount = bid.amount;
        hireForm.post(route('projects.hire'));
    }
};

const submitWork = () => {
    submissionForm.post(route('projects.submit', props.project.id), {
        forceFormData: true,
        onSuccess: () => submissionForm.reset(),
    });
};

const releaseFunds = (escrowId) => {
    if (confirm('Approve work and release funds?')) {
        releaseForm.post(route('escrow.approve', escrowId));
    }
};
</script>

<template>
    <Head :title="project.title" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <div class="space-y-1">
                    <Link :href="route('projects.index')" class="text-emerald-600 text-[10px] font-black uppercase tracking-widest">← Back</Link>
                    <h2 class="font-black text-3xl text-slate-900">{{ project.title }}</h2>
                </div>
                <div :class="project.status === 'open' ? 'bg-emerald-50 text-emerald-700' : 'bg-blue-50 text-blue-700'" 
                     class="px-4 py-2 rounded-xl text-xs font-black uppercase border border-current opacity-70">
                    Status: {{ project.status }}
                </div>
            </div>
        </template>

        <div class="py-12 max-w-7xl mx-auto px-4 grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-2 space-y-8">
                
                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-100">
                    <h3 class="text-xs font-black text-slate-400 uppercase tracking-widest mb-4">Description</h3>
                    <p class="text-slate-600 leading-relaxed whitespace-pre-line">{{ project.description }}</p>
                </div>

                <div v-if="project.status === 'open' && $page.props.auth.user.role === 'client'" class="space-y-4">
                    <h3 class="text-xl font-black text-slate-800">Received Proposals ({{ project.proposals?.length || 0 }})</h3>
                    <div v-for="bid in project.proposals" :key="bid.id" 
                         class="bg-white p-6 rounded-3xl border border-slate-100 flex justify-between items-center group hover:border-emerald-200 transition">
                        <div>
                            <p class="font-black text-slate-800">{{ bid.freelancer.name }}</p>
                            <p class="text-sm text-slate-500 line-clamp-1">{{ bid.message }}</p>
                            <span class="text-emerald-600 font-black text-lg">${{ bid.amount }}</span>
                        </div>
                        <button @click="hireFreelancer(bid)" 
                                class="bg-emerald-600 text-white px-6 py-3 rounded-2xl font-black shadow-lg shadow-emerald-100 hover:bg-emerald-700 transition">
                            Hire & Fund
                        </button>
                    </div>
                    <div v-if="project.proposals?.length === 0" class="p-10 text-center bg-slate-50 rounded-3xl border-2 border-dashed">
                        <p class="text-slate-400 font-bold uppercase text-xs">Waiting for freelancers to bid...</p>
                    </div>
                </div>

                <div v-if="project.status === 'open' && $page.props.auth.user.role === 'freelancer'" 
                     class="bg-white p-8 rounded-[2.5rem] shadow-sm border-2 border-dashed border-emerald-200">
                    <h3 class="text-xl font-black text-emerald-800 mb-6">Apply for this Project</h3>
                    <form @submit.prevent="placeBid" class="space-y-4">
                        <textarea v-model="bidForm.message" placeholder="Why should the client hire you?" class="w-full rounded-2xl border-slate-100 h-32 focus:ring-emerald-500"></textarea>
                        <div class="flex items-center gap-4">
                            <input v-model="bidForm.amount" type="number" class="rounded-xl border-slate-100 flex-1" placeholder="Your Bid Amount">
                            <button class="bg-emerald-600 text-white px-8 py-3 rounded-xl font-black shadow-xl hover:bg-emerald-700 transition">Submit Proposal</button>
                        </div>
                    </form>
                </div>

                <div v-if="project.status === 'hired' && project.freelancer_id === $page.props.auth.user.id" 
                     class="bg-white p-8 rounded-[2.5rem] shadow-sm border-2 border-emerald-500">
                    <h3 class="text-xl font-black text-slate-800 mb-4">Submit Work Proof</h3>
                    <form @submit.prevent="submitWork" class="space-y-4">
                        <textarea v-model="submissionForm.content" placeholder="Work summary..." class="w-full rounded-2xl border-slate-100"></textarea>
                        <input type="file" @input="submissionForm.file = $event.target.files[0]" class="block w-full text-sm text-slate-500">
                        <button class="w-full bg-slate-900 text-white py-4 rounded-2xl font-black">Send for Review</button>
                    </form>
                </div>

                <div v-if="project.status === 'pending_review' && project.client_id === $page.props.auth.user.id" class="space-y-6">
                    <div v-for="sub in project.submissions" :key="sub.id" class="bg-blue-50 p-8 rounded-[2.5rem] border border-blue-100">
                        <h3 class="font-black text-blue-900 mb-2">Review Submission</h3>
                        <p class="text-blue-800 mb-4">{{ sub.content }}</p>
                        <button @click="releaseFunds(project.escrows[0].id)" class="w-full bg-emerald-600 text-white py-4 rounded-2xl font-black shadow-xl">Approve & Pay</button>
                    </div>
                </div>

            </div>

            <div class="space-y-8">
                <div class="bg-slate-900 text-white p-8 rounded-[2.5rem] shadow-2xl">
                    <h3 class="text-[10px] font-black text-emerald-400 uppercase tracking-widest mb-6">Finance Summary</h3>
                    <div class="space-y-4 border-b border-slate-800 pb-6 mb-6">
                        <div class="flex justify-between">
                            <span class="text-slate-400 text-sm">Budget</span>
                            <span class="font-black text-xl">${{ project.budget }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-slate-400 text-sm">Locked in Escrow</span>
                            <span class="font-black text-xl text-emerald-400">${{ lockedAmount }}</span>
                        </div>
                    </div>
                    <div class="text-center text-[10px] font-bold text-slate-500 uppercase tracking-tighter">
                        Funds are secured by SkillSync Escrow System
                    </div>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-slate-50">
                    <h3 class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-6">Team</h3>
                    <div class="space-y-4">
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-lg bg-emerald-100 flex items-center justify-center text-xs">🏢</div>
                            <div><p class="text-[10px] font-black text-slate-400 uppercase leading-none">Client</p><p class="text-sm font-bold text-slate-800">{{ project.client?.name }}</p></div>
                        </div>
                        <div class="flex items-center gap-3">
                            <div class="h-8 w-8 rounded-lg bg-blue-100 flex items-center justify-center text-xs">💻</div>
                            <div><p class="text-[10px] font-black text-slate-400 uppercase leading-none">Freelancer</p><p class="text-sm font-bold text-slate-800">{{ project.freelancer?.name || 'Not Assigned' }}</p></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </AuthenticatedLayout>
</template>