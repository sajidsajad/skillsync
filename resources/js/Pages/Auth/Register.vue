<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({
    name: '',
    email: '',
    role: 'client', // Default role
    password: '',
    password_confirmation: '',
});

const submit = () => {
    form.post(route('register'), {
        onFinish: () => form.reset('password', 'password_confirmation'),
    });
};
</script>

<template>
    <GuestLayout>
        <Head title="Register" />

        <form @submit.prevent="submit" class="space-y-4">
            <div class="grid grid-cols-2 gap-4 mb-6">
                <button 
                    type="button"
                    @click="form.role = 'client'"
                    :class="form.role === 'client' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-gray-600 border-gray-200'"
                    class="py-3 border-2 rounded-xl text-sm font-bold transition duration-200"
                >
                    🏢 I'm a Client
                </button>
                <button 
                    type="button"
                    @click="form.role = 'freelancer'"
                    :class="form.role === 'freelancer' ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-white text-gray-600 border-gray-200'"
                    class="py-3 border-2 rounded-xl text-sm font-bold transition duration-200"
                >
                    💻 I'm a Freelancer
                </button>
            </div>
            <InputError :message="form.errors.role" />

            <div>
                <InputLabel for="name" value="Full Name" />
                <TextInput
                    id="name"
                    type="text"
                    class="mt-1 block w-full focus:ring-emerald-500"
                    v-model="form.name"
                    required
                    autofocus
                />
                <InputError class="mt-2" :message="form.errors.name" />
            </div>

            <div class="mt-4">
                <InputLabel for="email" value="Email Address" />
                <TextInput
                    id="email"
                    type="email"
                    class="mt-1 block w-full focus:ring-emerald-500"
                    v-model="form.email"
                    required
                />
                <InputError class="mt-2" :message="form.errors.email" />
            </div>

            <div class="grid grid-cols-2 gap-4 mt-4">
                <div>
                    <InputLabel for="password" value="Password" />
                    <TextInput
                        id="password"
                        type="password"
                        class="mt-1 block w-full focus:ring-emerald-500"
                        v-model="form.password"
                        required
                    />
                </div>
                <div>
                    <InputLabel for="password_confirmation" value="Confirm" />
                    <TextInput
                        id="password_confirmation"
                        type="password"
                        class="mt-1 block w-full focus:ring-emerald-500"
                        v-model="form.password_confirmation"
                        required
                    />
                </div>
            </div>
            <InputError class="mt-2" :message="form.errors.password" />

            <div class="mt-8">
                <button
                    class="w-full bg-emerald-600 text-white py-3 rounded-lg font-bold hover:bg-emerald-700 transition shadow-lg shadow-emerald-200"
                    :disabled="form.processing"
                >
                    Create Account
                </button>
            </div>

            <div class="flex items-center justify-center mt-4 text-sm">
                <span class="text-gray-600">Already a member?</span>
                <Link :href="route('login')" class="ms-2 font-bold text-emerald-600 hover:text-emerald-700">
                    Log in here
                </Link>
            </div>
        </form>
    </GuestLayout>
</template>