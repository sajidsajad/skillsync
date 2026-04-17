<script setup>
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
});
</script>

<template>
    <Head title="Welcome to SkillSync" />

    <div class="min-h-screen bg-slate-50 text-slate-900 selection:bg-emerald-500 selection:text-white">
        <nav class="p-6 max-w-7xl mx-auto flex justify-between items-center">
            <div class="flex items-center gap-2">
                <div class="h-10 w-10 bg-emerald-600 rounded-lg flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-emerald-200">
                    S
                </div>
                <span class="text-2xl font-black tracking-tighter text-slate-800 uppercase">SkillSync</span>
            </div>

            <div v-if="canLogin" class="space-x-4">
                <Link v-if="$page.props.auth.user" :href="route('dashboard')" class="font-semibold text-slate-600 hover:text-emerald-600 transition">
                    Go to Dashboard →
                </Link>

                <template v-else>
                    <Link :href="route('login')" class="font-semibold text-slate-600 hover:text-emerald-600 transition">
                        Log in
                    </Link>
                    <Link v-if="canRegister" :href="route('register')" class="bg-emerald-600 text-white px-6 py-2.5 rounded-full font-bold shadow-md hover:bg-emerald-700 transition">
                        Join Now
                    </Link>
                </template>
            </div>
        </nav>

        <main class="max-w-7xl mx-auto px-6 py-20 text-center">
            <h1 class="text-5xl md:text-7xl font-extrabold text-slate-900 tracking-tight mb-6">
                Manage Freelance Projects <br/>
                <span class="text-emerald-600">Without the Chaos.</span>
            </h1>
            <p class="text-lg text-slate-600 max-w-2xl mx-auto mb-10 leading-relaxed">
                The all-in-one multi-tenant platform for freelancers and clients. 
                Track milestones, secure payments with escrow, and scale your business effortlessly.
            </p>

            <div class="flex justify-center gap-4">
                <Link :href="route('register')" class="bg-slate-900 text-white px-8 py-4 rounded-xl font-bold text-lg hover:bg-slate-800 transition shadow-xl">
                    Get Started for Free
                </Link>
                <button class="border-2 border-slate-200 px-8 py-4 rounded-xl font-bold text-lg hover:bg-white transition">
                    Watch Demo
                </button>
            </div>

            <div class="grid md:grid-cols-3 gap-8 mt-32 text-left">
                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:border-emerald-300 transition duration-300">
                    <div class="h-12 w-12 bg-emerald-100 text-emerald-600 rounded-lg flex items-center justify-center mb-6 text-2xl">🛡️</div>
                    <h3 class="text-xl font-bold mb-3">Escrow Payments</h3>
                    <p class="text-slate-500 text-sm">Secure your funds in our wallet system. Payments are only released when milestones are approved.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:border-emerald-300 transition duration-300">
                    <div class="h-12 w-12 bg-blue-100 text-blue-600 rounded-lg flex items-center justify-center mb-6 text-2xl">🎯</div>
                    <h3 class="text-xl font-bold mb-3">Milestone Tracking</h3>
                    <p class="text-slate-500 text-sm">Break down complex projects into trackable goals. Real-time updates for both clients and freelancers.</p>
                </div>

                <div class="bg-white p-8 rounded-2xl shadow-sm border border-slate-100 hover:border-emerald-300 transition duration-300">
                    <div class="h-12 w-12 bg-purple-100 text-purple-600 rounded-lg flex items-center justify-center mb-6 text-2xl">🏢</div>
                    <h3 class="text-xl font-bold mb-3">Multi-Tenant Isolation</h3>
                    <p class="text-slate-500 text-sm">Complete privacy. Your data is strictly isolated using our custom Laravel Scope architecture.</p>
                </div>
            </div>
        </main>

        <footer class="py-20 text-center text-slate-400 text-sm">
            © 2026 SkillSync Inc. Built with Laravel 12 & Vue.js
        </footer>
    </div>
</template>