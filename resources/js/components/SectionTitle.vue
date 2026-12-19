<script setup>
import Ornament from './Ornament.vue';

defineProps({
    kicker: String,
    title: { type: String, required: true },
    tone: { type: String, default: 'dark' },
});
</script>

<template>
    <header class="reveal mx-auto mb-12 max-w-2xl text-center">
        <p v-if="kicker" class="font-caps text-lg tracking-[0.25em]" :class="tone === 'light' ? 'text-gold-400' : 'text-wood-500'">
            {{ kicker }}
        </p>
        <h2
            class="mt-1 font-gothic text-5xl leading-none font-extrabold sm:text-6xl"
            :class="tone === 'light' ? 'gold-text' : 'text-wood-700'"
        >
            {{ title }}
        </h2>
        <Ornament class="mt-4" :tone="tone" />
        <div v-if="$slots.default" class="mt-5 text-lg" :class="tone === 'light' ? 'text-parchment-200' : 'text-wood-700'">
            <slot />
        </div>
    </header>
</template>
