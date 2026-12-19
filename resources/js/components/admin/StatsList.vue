<script setup>
import { computed } from 'vue';

const props = defineProps({
    title: { type: String, required: true },
    hint: String,
    rows: { type: Array, required: true },
    empty: { type: String, default: 'Noch keine Daten in diesem Zeitraum.' },
});

const max = computed(() => Math.max(...props.rows.map((r) => r.total), 1));
</script>

<template>
    <section class="rounded-xl border-2 border-wood-600/10 bg-parchment-50 p-4 sm:p-5">
        <h2 class="font-caps text-xl text-wood-800">{{ title }}</h2>
        <p v-if="hint" class="text-sm text-wood-600">{{ hint }}</p>
        <ul v-if="rows.length" class="mt-4 space-y-3">
            <li v-for="row in rows" :key="row.label" :title="row.visitors ? `${row.visitors} verschiedene Besucher` : undefined">
                <div class="flex items-baseline justify-between gap-3">
                    <span class="min-w-0 break-words">{{ row.label }}</span>
                    <strong class="tabular-nums">{{ row.total }}</strong>
                </div>
                <div class="mt-1 h-2 rounded-r bg-wood-600/10">
                    <div class="h-full rounded-r bg-forest-500" :style="{ width: `${(row.total / max) * 100}%` }"></div>
                </div>
            </li>
        </ul>
        <p v-else class="mt-4 text-wood-600 italic">{{ empty }}</p>
    </section>
</template>
