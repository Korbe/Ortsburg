<script setup>
import Edelweiss from './Edelweiss.vue';

defineProps({ tone: { type: String, default: 'dark' } });
</script>

<template>
    <div class="flex items-center justify-center gap-3" aria-hidden="true">
        <svg viewBox="0 0 120 20" class="h-4 w-24 sm:w-32" :class="tone === 'light' ? 'text-gold-400' : 'text-wood-600'">
            <path d="M118 10 H40 C30 10 26 3 18 3 C10 3 8 10 13 13 C17 16 22 12 19 9" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
            <circle cx="4" cy="10" r="2.2" fill="currentColor" />
        </svg>
        <Edelweiss class="size-9 shrink-0" />
        <svg viewBox="0 0 120 20" class="h-4 w-24 -scale-x-100 sm:w-32" :class="tone === 'light' ? 'text-gold-400' : 'text-wood-600'">
            <path d="M118 10 H40 C30 10 26 3 18 3 C10 3 8 10 13 13 C17 16 22 12 19 9" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" />
            <circle cx="4" cy="10" r="2.2" fill="currentColor" />
        </svg>
    </div>
</template>
