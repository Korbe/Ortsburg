<script setup>
import { Link } from '@inertiajs/vue3';
import Edelweiss from './Edelweiss.vue';

defineProps({ title: { type: String, required: true } });
</script>

<template>
    <div class="wood grid min-h-screen place-items-center px-5 py-12">
        <div class="w-full max-w-md">
            <Link href="/" class="mb-8 flex flex-col items-center text-center">
                <Edelweiss class="size-14" />
                <span class="mt-2 font-caps text-sm tracking-[0.35em] text-parchment-200">Gasthaus</span>
                <span class="gold-text font-gothic text-5xl font-extrabold">Ortsburg</span>
            </Link>
            <div class="frame space-y-5 px-8 py-10">
                <h1 class="text-center font-caps text-2xl text-wood-700">{{ title }}</h1>
                <slot />
            </div>
        </div>
    </div>
</template>
