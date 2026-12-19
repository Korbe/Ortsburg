<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    series: { type: Array, required: true },
    period: { type: String, required: true },
});

const metrics = [
    { key: 'visitors', label: 'Besucher' },
    { key: 'views', label: 'Seitenaufrufe' },
    { key: 'clicks', label: 'Klicks' },
];
const metric = ref('visitors');
const metricLabel = computed(() => metrics.find((m) => m.key === metric.value).label);

// Glatte Achse: 0, Mitte, Maximum
const top = computed(() => {
    const max = Math.max(...props.series.map((s) => s[metric.value]), 1);
    const base = 10 ** Math.floor(Math.log10(max));
    return Math.max(2, [1, 2, 4, 6, 10].map((f) => f * base).find((v) => v >= max));
});

const formats = {
    heute: { short: { hour: 'numeric' }, long: { hour: '2-digit', minute: '2-digit' } },
    365: { short: { month: 'short' }, long: { month: 'long', year: 'numeric' } },
    day: { short: { day: 'numeric', month: 'numeric' }, long: { weekday: 'long', day: 'numeric', month: 'long' } },
};
const format = (bucket, size) => new Intl.DateTimeFormat('de-AT', (formats[props.period] ?? formats.day)[size]).format(new Date(bucket));

// höchstens ~7 Beschriftungen, damit auf dem Handy nichts überlappt
const labelEvery = computed(() => Math.ceil(props.series.length / 7));
const active = ref(null);
// Am Rand wandert der Tooltip nach innen, damit er nie übersteht
const tooltipStyle = computed(() => {
    const pos = `${((active.value + 0.5) / props.series.length) * 100}%`;
    return { left: pos, transform: `translateX(-${pos})` };
});
</script>

<template>
    <section class="rounded-xl border-2 border-wood-600/10 bg-parchment-50 p-4 sm:p-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-caps text-xl text-wood-800">{{ metricLabel }} im Verlauf</h2>
            <div class="flex gap-1">
                <button
                    v-for="m in metrics"
                    :key="m.key"
                    type="button"
                    class="rounded-full px-3 py-1 text-sm font-bold transition"
                    :class="metric === m.key ? 'bg-wood-700 text-parchment-50' : 'text-wood-700 hover:bg-wood-600/10'"
                    :aria-pressed="metric === m.key"
                    @click="metric = m.key"
                >
                    {{ m.label }}
                </button>
            </div>
        </div>

        <div class="mt-6 flex gap-3" aria-hidden="true">
            <div class="flex h-48 flex-col justify-between text-right text-xs leading-none text-wood-600 tabular-nums">
                <span class="-translate-y-1/2">{{ top }}</span>
                <span>{{ top / 2 }}</span>
                <span class="translate-y-1/2">0</span>
            </div>
            <div class="relative min-w-0 flex-1">
                <div class="relative h-48" @mouseleave="active = null">
                    <div class="absolute inset-x-0 top-0 border-t border-wood-600/10"></div>
                    <div class="absolute inset-x-0 top-1/2 border-t border-wood-600/10"></div>
                    <div class="absolute inset-x-0 bottom-0 border-t border-wood-600/30"></div>
                    <div class="absolute inset-0 flex gap-0.5">
                        <div v-for="(s, i) in series" :key="s.bucket" class="flex h-full min-w-0 flex-1 items-end justify-center" @mouseenter="active = i" @click="active = i">
                            <div
                                class="w-full max-w-6 rounded-t transition-colors"
                                :class="active === i ? 'bg-forest-700' : 'bg-forest-500'"
                                :style="{ height: `${(s[metric] / top) * 100}%` }"
                            ></div>
                        </div>
                    </div>
                    <div
                        v-if="active !== null && series[active]"
                        class="pointer-events-none absolute bottom-full z-10 mb-1 rounded-lg bg-wood-800 px-3 py-2 text-sm whitespace-nowrap text-parchment-50 shadow-lg"
                        :style="tooltipStyle"
                    >
                        <strong>{{ series[active][metric] }}</strong> {{ metricLabel }}
                        <span class="block text-xs text-parchment-200">{{ format(series[active].bucket, 'long') }}</span>
                    </div>
                </div>
                <div class="mt-2 flex gap-0.5 text-xs text-wood-600">
                    <span v-for="(s, i) in series" :key="s.bucket" class="relative h-4 min-w-0 flex-1">
                        <span v-if="i % labelEvery === 0" class="absolute left-1/2 -translate-x-1/2 whitespace-nowrap">{{ format(s.bucket, 'short') }}</span>
                    </span>
                </div>
            </div>
        </div>

        <details class="mt-4 text-sm text-wood-700">
            <summary class="cursor-pointer font-bold">Als Tabelle anzeigen</summary>
            <table class="mt-3 w-full text-left tabular-nums">
                <thead>
                    <tr class="border-b border-wood-600/20">
                        <th class="py-1.5">Zeitraum</th>
                        <th v-for="m in metrics" :key="m.key" class="py-1.5 text-right">{{ m.label }}</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="s in [...series].reverse()" :key="s.bucket" class="border-b border-wood-600/10">
                        <td class="py-1.5">{{ format(s.bucket, 'long') }}</td>
                        <td v-for="m in metrics" :key="m.key" class="py-1.5 text-right">{{ s[m.key] }}</td>
                    </tr>
                </tbody>
            </table>
        </details>
    </section>
</template>
