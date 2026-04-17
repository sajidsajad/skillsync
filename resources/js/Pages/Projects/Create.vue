<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { useForm, Head, Link } from '@inertiajs/vue3';

const form = useForm({
    title: '',
    description: '',
    budget: '',
});

const submit = () => {
    form.post(route('projects.store'));
};
</script>

<template>
    <Head title="Post Project" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-black text-3xl text-slate-900 tracking-tight">Create New Project</h2>
            <p class="text-slate-500 text-sm mt-1">Fill in the details to find the best freelancer for your task.</p>
        </template>

        <div class="py-12 max-w-3xl mx-auto">
            <div class="bg-white p-8 shadow-2xl shadow-slate-200 sm:rounded-2xl border border-slate-100">
                <form @submit.prevent="submit" class="space-y-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Project Title</label>
                        <input v-model="form.title" type="text" 
                               class="w-full border-slate-200 rounded-xl shadow-sm focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all p-3"
                               placeholder="e.g. Build a Laravel SaaS Dashboard" required>
                        <p v-if="form.errors.title" class="text-red-500 text-xs mt-1">{{ form.errors.title }}</p>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Detailed Description</label>
                        <textarea v-model="form.description" rows="5"
                                  class="w-full border-slate-200 rounded-xl shadow-sm focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all p-3"
                                  placeholder="Describe the scope of work..."></textarea>
                        <p v-if="form.errors.description" class="text-red-500 text-xs mt-1">{{ form.errors.description }}</p>
                    </div>

                    <div class="w-full md:w-1/2">
                        <label class="block text-sm font-bold text-slate-700 mb-2">Budget ($)</label>
                        <div class="relative">
                            <span class="absolute left-4 top-3 text-slate-400 font-bold">$</span>
                            <input v-model="form.budget" type="number" 
                                   class="w-full border-slate-200 rounded-xl shadow-sm focus:ring-4 focus:ring-emerald-500/10 focus:border-emerald-500 transition-all pl-8 p-3"
                                   placeholder="0.00" required>
                        </div>
                        <p v-if="form.errors.budget" class="text-red-500 text-xs mt-1">{{ form.errors.budget }}</p>
                    </div>

                    <hr class="border-slate-100" />

                    <div class="flex items-center justify-between pt-4">
                        <Link :href="route('projects.index')" class="text-slate-400 hover:text-slate-600 font-bold text-sm">
                            Cancel & Go Back
                        </Link>
                        <button type="submit" :disabled="form.processing"
                                class="bg-emerald-600 text-white px-8 py-3 rounded-xl font-bold shadow-lg shadow-emerald-200 hover:bg-emerald-700 transition active:scale-95 disabled:opacity-50">
                            {{ form.processing ? 'Saving...' : 'Post Project Now' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </AuthenticatedLayout>
</template>