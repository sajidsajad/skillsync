<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import axios from 'axios';

const props = defineProps({
    wallet: Object,
    transactions: Object,
});

// Modal & Loading State
const isModalOpen = ref(false);
const processing = ref(false);

// Inertia Form for Amount
const form = useForm({
    amount: '',
});

// --- LATEST STRIPE REDIRECT LOGIC (2026 Standard) ---
const handlePayment = async () => {
    if (!form.amount || form.amount < 5) {
        alert("Bhai, kam se kam $5 deposit karo!");
        return;
    }

    processing.value = true;

    try {
        // 1. Backend se Stripe Session URL mangwana
        const response = await axios.post(route('stripe.session'), {
            amount: form.amount
        });

        // 2. Seedha Stripe ke hosted URL par redirect karna
        if (response.data.url) {
            window.location.href = response.data.url;
        } else {
            throw new Error("Stripe URL missing from response.");
        }

    } catch (err) {
        console.error("Payment Error:", err);
        alert("Payment process shuru nahi ho paya. Console check karein.");
        processing.value = false;
    }
};

// Date Formatter
const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        month: 'short', day: 'numeric', year: 'numeric'
    });
};
</script>

<template>
    <Head title="SkillSync Wallet" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <div>
                    <h2 class="font-black text-3xl text-slate-900 tracking-tight">Wallet & Finance</h2>
                    <p class="text-slate-500 text-sm mt-2 font-medium">Manage your balance and track secure transactions.</p>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
                
                <div class="relative overflow-hidden bg-emerald-600 rounded-[2.5rem] p-10 text-white shadow-2xl shadow-emerald-200">
                    <div class="absolute -right-20 -top-20 h-64 w-64 bg-emerald-500 rounded-full opacity-40"></div>
                    
                    <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-8">
                        <div>
                            <p class="text-emerald-100 text-xs font-black uppercase tracking-[0.2em] mb-4">Available Funds</p>
                            <h3 class="text-7xl font-black tracking-tighter">
                                <span class="text-3xl font-medium text-emerald-200 mr-1">$</span>{{ wallet ? wallet.balance : '0.00' }}
                            </h3>
                        </div>

                        <button @click="isModalOpen = true" 
                                class="bg-white text-emerald-600 px-10 py-4 rounded-2xl font-black shadow-xl hover:bg-emerald-50 transition active:scale-95">
                            + Add Money
                        </button>
                    </div>
                </div>

                <div class="bg-white rounded-[2rem] border border-slate-100 shadow-sm overflow-hidden">
                    <div class="p-8 border-b border-slate-50">
                        <h4 class="text-lg font-black text-slate-800 uppercase tracking-tight">Recent Activity</h4>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left">
                            <thead class="bg-slate-50/50 text-[10px] font-black uppercase text-slate-400 tracking-widest">
                                <tr>
                                    <th class="px-8 py-4">Description</th>
                                    <th class="px-8 py-4">Type</th>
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
                                        <span :class="tx.type === 'credit' 
                                                ? 'bg-emerald-100 text-emerald-700 border-emerald-200' 
                                                : 'bg-rose-100 text-rose-700 border-rose-200'" 
                                            class="px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-tighter border">
                                            {{ tx.type }}
                                        </span>
                                    </td>
                                    <td class="px-8 py-6 text-right">
                                        <span :class="tx.type === 'credit' ? 'text-emerald-600' : 'text-rose-600'" 
                                            class="text-xl font-black tracking-tight">
                                            {{ tx.type === 'credit' ? '+' : '-' }}${{ tx.amount }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div v-if="transactions.data.length === 0" class="text-center py-20 text-slate-300 italic font-bold">
                        No transactions found.
                    </div>
                </div>
            </div>
        </div>

        <div v-if="isModalOpen" class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-md p-4">
            <div class="bg-white w-full max-w-md rounded-[2.5rem] p-10 shadow-2xl animate-in fade-in zoom-in duration-300">
                <h3 class="text-2xl font-black text-slate-800 mb-2">Recharge Wallet</h3>
                <p class="text-slate-500 text-sm mb-8 font-medium">Safe & secure checkout via Stripe.</p>

                <div class="space-y-6">
                    <div>
                        <label class="block text-[10px] font-black text-slate-400 uppercase tracking-[0.2em] mb-3">Deposit Amount ($)</label>
                        <div class="relative">
                            <span class="absolute left-5 top-4 text-2xl font-black text-slate-300">$</span>
                            <input v-model="form.amount" type="number" step="0.01" 
                                   class="w-full border-slate-100 bg-slate-50 rounded-2xl pl-10 p-5 text-3xl font-black text-slate-800 focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all"
                                   placeholder="0.00" />
                        </div>
                    </div>

                    <div class="flex flex-col gap-3 pt-4">
                        <button @click.prevent="handlePayment" :disabled="processing"
                                class="w-full bg-emerald-600 text-white py-5 rounded-2xl font-black shadow-xl hover:bg-emerald-700 transition active:scale-95 disabled:opacity-50">
                            {{ processing ? 'Connecting to Stripe...' : 'Proceed to Payment' }}
                        </button>
                        <button @click="isModalOpen = false" class="text-slate-400 font-bold text-sm hover:text-slate-600 py-2">
                            Go Back
                        </button>
                    </div>
                    
                    <div class="pt-4 border-t border-slate-50 flex justify-center items-center gap-2 opacity-40 grayscale">
                        <span class="text-[10px] font-black uppercase tracking-widest">Powered by Stripe</span>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>