<script setup>
import { ref, watch } from 'vue';
import { usePage } from '@inertiajs/vue3';

const page = usePage();
const show = ref(false);
const message = ref('');
const type = ref('success'); // success or error

// Watcher: Jab bhi flash message aaye, notification dikhaao
watch(() => page.props.flash, (flash) => {
    if (flash.success || flash.error || page.props.errors.error) {
        message.value = flash.success || flash.error || page.props.errors.error;
        type.value = flash.success ? 'success' : 'error';
        show.value = true;

        // 5 seconds baad auto-hide
        setTimeout(() => {
            show.value = false;
        }, 5000);
    }
}, { deep: true, immediate: true });
</script>

<template>
    <Transition
        enter-active-class="transform transition duration-300 ease-out"
        enter-from-class="translate-y-[-20px] opacity-0"
        enter-to-class="translate-y-0 opacity-100"
        leave-active-class="transition duration-200 ease-in"
        leave-from-class="opacity-100"
        leave-to-class="opacity-0"
    >
        <div v-if="show" 
             class="fixed top-6 right-6 z-[100] min-w-[300px] p-4 rounded-2xl shadow-2xl border flex items-center gap-3 backdrop-blur-md"
             :class="type === 'success' ? 'bg-emerald-500/90 text-white border-emerald-400' : 'bg-rose-500/90 text-white border-rose-400'">
            
            <span class="text-xl">{{ type === 'success' ? '✅' : '⚠️' }}</span>
            <p class="font-bold text-sm tracking-tight">{{ message }}</p>
            
            <button @click="show = false" class="ml-auto opacity-70 hover:opacity-100 transition">✕</button>
        </div>
    </Transition>
</template>