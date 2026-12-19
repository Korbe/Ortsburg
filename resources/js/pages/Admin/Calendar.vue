<script setup>
import { Head, Link, usePoll } from '@inertiajs/vue3';
import { computed } from 'vue';
import AdminLayout from '../../layouts/AdminLayout.vue';

const props = defineProps({
    month: { type: String, required: true }, // YYYY-MM
    days: { type: Array, required: true },
    maxGuestsInMonth: { type: Number, required: true },
});

usePoll(60_000, { only: ['days', 'maxGuestsInMonth', 'pendingCount'] });

const today = new Date().toLocaleDateString('sv-SE', { timeZone: 'Europe/Vienna' });
const thisMonth = today.slice(0, 7);

const shift = (ym, delta) => {
    const [y, m] = ym.split('-').map(Number);
    const d = new Date(Date.UTC(y, m - 1 + delta, 1));
    return `${d.getUTCFullYear()}-${String(d.getUTCMonth() + 1).padStart(2, '0')}`;
};
const title = computed(() =>
    new Intl.DateTimeFormat('de-AT', { month: 'long', year: 'numeric' }).format(new Date(`${props.month}-15T12:00:00`)),
);

const weekdays = ['Mo', 'Di', 'Mi', 'Do', 'Fr', 'Sa', 'So'];

/** Auslastung als Farbintensität 0–4 (relativ zum vollsten Tag im Monat). */
const level = (guests) => (guests === 0 ? 0 : Math.min(4, Math.ceil((guests / props.maxGuestsInMonth) * 4)));
const levelBg = ['', 'bg-forest-500/10', 'bg-forest-500/20', 'bg-forest-500/35', 'bg-forest-500/50'];

const monthTotals = computed(() => {
    const inMonth = props.days.filter((d) => d.inMonth);
    return {
        guests: inMonth.reduce((s, d) => s + d.guests, 0),
        tables: inMonth.reduce((s, d) => s + d.tables, 0),
        pending: inMonth.reduce((s, d) => s + d.pending, 0),
    };
});
</script>

<template>
    <Head title="Kalender" />
    <AdminLayout>
        <!-- Kopf -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <Link :href="`/admin/kalender?monat=${shift(month, -1)}`" class="grid size-10 place-items-center rounded-full border-2 border-wood-600/15 bg-parchment-50 text-xl text-wood-700 hover:border-forest-500" aria-label="Voriger Monat" preserve-scroll>‹</Link>
                <h1 class="min-w-52 text-center font-gothic text-4xl font-extrabold text-wood-700">{{ title }}</h1>
                <Link :href="`/admin/kalender?monat=${shift(month, 1)}`" class="grid size-10 place-items-center rounded-full border-2 border-wood-600/15 bg-parchment-50 text-xl text-wood-700 hover:border-forest-500" aria-label="Nächster Monat" preserve-scroll>›</Link>
                <Link v-if="month !== thisMonth" href="/admin/kalender" class="ml-2 rounded-full px-3 py-1.5 text-sm font-bold text-forest-700 hover:bg-forest-500/10">Heute</Link>
            </div>
            <p class="text-sm text-wood-600">
                Im Monat: <strong class="text-wood-900">{{ monthTotals.guests }}</strong> Gäste ·
                <strong class="text-wood-900">{{ monthTotals.tables }}</strong> Reservierungen
                <template v-if="monthTotals.pending"> · <strong class="text-gold-600">{{ monthTotals.pending }} offen</strong></template>
            </p>
        </div>

        <!-- Raster -->
        <div class="mt-6 overflow-hidden rounded-xl border border-wood-600/15 bg-parchment-50 shadow-sm">
            <div class="grid grid-cols-7 border-b border-wood-600/15 bg-wood-700 text-center font-caps text-sm text-parchment-100">
                <div v-for="(w, i) in weekdays" :key="w" class="py-2" :class="i < 3 ? 'text-parchment-300/60' : ''">{{ w }}</div>
            </div>
            <div class="grid grid-cols-7">
                <Link
                    v-for="d in days"
                    :key="d.date"
                    :href="`/admin/tag/${d.date}`"
                    class="group relative flex min-h-20 flex-col border-r border-b border-wood-600/10 p-1.5 transition hover:z-10 hover:ring-2 hover:ring-forest-500 sm:min-h-28 sm:p-2.5 [&:nth-child(7n)]:border-r-0"
                    :class="[
                        !d.inMonth ? 'opacity-40' : '',
                        d.closed ? 'bg-[repeating-linear-gradient(135deg,rgb(154_51_40/0.08)_0_6px,transparent_6px_12px)]' : !d.isOpeningDay ? 'bg-wood-600/5' : levelBg[level(d.guests)],
                    ]"
                    :aria-label="`${d.date}: ${d.guests} Gäste, ${d.tables} Reservierungen${d.pending ? `, ${d.pending} offen` : ''}${d.closed ? ', gesperrt' : ''}`"
                >
                    <div class="flex items-start justify-between gap-1">
                        <span
                            class="grid size-7 place-items-center rounded-full text-sm font-bold"
                            :class="d.date === today ? 'bg-forest-600 text-parchment-50' : d.isOpeningDay ? 'text-wood-900' : 'text-wood-500'"
                        >
                            {{ Number(d.date.slice(8)) }}
                        </span>
                        <span v-if="d.pending" class="rounded-full bg-gold-400 px-1.5 text-xs leading-5 font-bold text-wood-900" :title="`${d.pending} offene Anfragen`">
                            {{ d.pending }}<span class="hidden sm:inline"> offen</span>
                        </span>
                    </div>

                    <div class="mt-auto">
                        <p v-if="d.closed" class="truncate text-xs font-bold text-wine-600" :title="d.closedReason">🔒 <span class="hidden sm:inline">{{ d.closedReason || 'Gesperrt' }}</span></p>
                        <template v-if="d.guests">
                            <p class="text-lg leading-tight font-extrabold text-wood-900 sm:text-2xl">{{ d.guests }}<span class="ml-0.5 text-xs font-normal text-wood-600 sm:text-sm"> Gäste</span></p>
                            <p class="hidden text-xs text-wood-600 sm:block">{{ d.tables }} {{ d.tables === 1 ? 'Reservierung' : 'Reservierungen' }}</p>
                        </template>
                        <p v-else-if="!d.isOpeningDay && !d.closed" class="hidden text-xs text-wood-500 italic sm:block">Ruhetag</p>
                    </div>
                </Link>
            </div>
        </div>

        <!-- Legende -->
        <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-xs text-wood-600">
            <span class="flex items-center gap-1.5">Auslastung
                <span v-for="l in [1, 2, 3, 4]" :key="l" class="size-4 rounded border border-wood-600/10" :class="levelBg[l]" />
            </span>
            <span class="flex items-center gap-1.5"><span class="rounded-full bg-gold-400 px-1.5 font-bold text-wood-900">2</span> offene Anfragen</span>
            <span class="flex items-center gap-1.5"><span class="size-4 rounded bg-[repeating-linear-gradient(135deg,rgb(154_51_40/0.2)_0_3px,transparent_3px_6px)]" /> gesperrt</span>
            <span>Klick auf einen Tag öffnet die Tagesansicht</span>
        </div>
    </AdminLayout>
</template>
