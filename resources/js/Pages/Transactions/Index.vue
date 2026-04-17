<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    transactions: Object,
});

const formatDate = (date) => new Date(date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
</script>

<template>
    <Head title="All Transactions" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-black text-3xl text-slate-900 tracking-tight">Transaction History</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
                    <table class="w-full text-left">
                        <thead class="bg-slate-50/50 text-[10px] font-black uppercase text-slate-400 tracking-widest">
                            <tr>
                                <th class="px-8 py-4">Activity</th>
                                <th class="px-8 py-4">Status</th>
                                <th class="px-8 py-4 text-right">Amount</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <tr v-for="tx in transactions.data" :key="tx.id" class="hover:bg-slate-50/50 transition">
                                <td class="px-8 py-6">
                                    <p class="font-bold text-slate-800 text-sm">{{ tx.description }}</p>
                                    <p class="text-[10px] text-slate-400 mt-1 uppercase font-bold">{{ formatDate(tx.created_at) }}</p>
                                </td>
                                <td class="px-8 py-6">
                                    <span :class="tx.type === 'credit' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700'" class="px-3 py-1 rounded-full text-[10px] font-black uppercase border border-current">
                                        {{ tx.type }}
                                    </span>
                                </td>
                                <td class="px-8 py-6 text-right font-black" :class="tx.type === 'credit' ? 'text-emerald-600' : 'text-rose-600'">
                                    {{ tx.type === 'credit' ? '+' : '-' }}${{ tx.amount }}
                                </td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="p-8 bg-slate-50/50 border-t border-slate-50 flex justify-center gap-2">
                        <Link 
                            v-for="link in transactions.links" 
                            :key="link.label"
                            :href="link.url || '#'"
                            v-html="link.label"
                            class="px-4 py-2 rounded-lg text-sm font-bold transition"
                            :class="[
                                link.active ? 'bg-emerald-600 text-white shadow-lg' : 'bg-white text-slate-600 hover:bg-slate-100',
                                !link.url ? 'opacity-50 cursor-not-allowed' : ''
                            ]"
                        />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>