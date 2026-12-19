<script setup>
import { Head, Link, router, usePoll } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import NewReservationDialog from '../../components/admin/NewReservationDialog.vue';
import ReservationCard from '../../components/admin/ReservationCard.vue';
import AdminLayout from '../../layouts/AdminLayout.vue';

const props = defineProps({
    reservations: { type: Object, required: true },
    filters: { type: Object, required: true },
    stats: { type: Object, required: true },
    statuses: { type: Object, required: true },
    maxGuests: Number,
});

// neue Anfragen automatisch nachladen
usePoll(30_000, { only: ['reservations', 'stats', 'pendingCount'] });

const today = new Date().toLocaleDateString('sv-SE', { timeZone: 'Europe/Vienna' });
const dayFmt = new Intl.DateTimeFormat('de-AT', { weekday: 'long', day: 'numeric', month: 'long' });
const dayLabel = (iso) => {
    const d = new Date(`${iso}T12:00:00`);
    const t = new Date(`${today}T12:00:00`);
    const diff = Math.round((d - t) / 86_400_000);
    const prefix = diff === 0 ? 'Heute · ' : diff === 1 ? 'Morgen · ' : '';
    return prefix + dayFmt.format(d);
};

const groups = computed(() => {
    const map = new Map();
    for (const r of props.reservations.data) {
        if (!map.has(r.date)) map.set(r.date, []);
        map.get(r.date).push(r);
    }
    return [...map.entries()].map(([date, items]) => ({
        date,
        items,
        guests: items.filter((r) => ['pending', 'confirmed'].includes(r.status)).reduce((s, r) => s + r.guests, 0),
    }));
});

const tabs = computed(() => [
    { key: 'offen', label: 'Offene Anfragen', count: props.stats.pending },
    { key: 'kommend', label: 'Kommende' },
    { key: 'vergangen', label: 'Vergangene' },
    { key: 'alle', label: 'Alle' },
]);

const go = (params) => router.get('/admin/reservierungen', params, { preserveState: true, preserveScroll: false });
const pickDate = (e) => (e.target.value ? go({ datum: e.target.value }) : go({ ansicht: 'offen' }));

const showNew = ref(false);
const emptyText = {
    offen: 'Keine offenen Anfragen – alles erledigt. 🎉',
    kommend: 'Noch keine kommenden Reservierungen.',
    vergangen: 'Noch keine vergangenen Reservierungen.',
    alle: 'Noch keine Reservierungen.',
};
</script>

<template>
    <Head title="Reservierungen" />
    <AdminLayout>
        <!-- Kennzahlen -->
        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            <button type="button" class="rounded-xl border-2 p-4 text-left transition hover:shadow-md" :class="stats.pending ? 'border-gold-500 bg-gold-400/15' : 'border-wood-600/10 bg-parchment-50'" @click="go({ ansicht: 'offen' })">
                <p class="text-sm text-wood-600">Offene Anfragen</p>
                <p class="mt-1 text-3xl font-extrabold text-wood-900">{{ stats.pending }}</p>
            </button>
            <button type="button" class="rounded-xl border-2 border-wood-600/10 bg-parchment-50 p-4 text-left transition hover:shadow-md" @click="go({ datum: today })">
                <p class="text-sm text-wood-600">Heute</p>
                <p class="mt-1 text-3xl font-extrabold text-wood-900">{{ stats.todayCount }} <span class="text-base font-normal text-wood-600">Tische</span></p>
            </button>
            <div class="rounded-xl border-2 border-wood-600/10 bg-parchment-50 p-4">
                <p class="text-sm text-wood-600">Gäste heute</p>
                <p class="mt-1 text-3xl font-extrabold text-wood-900">{{ stats.todayGuests }}</p>
            </div>
            <div class="rounded-xl border-2 border-wood-600/10 bg-parchment-50 p-4">
                <p class="text-sm text-wood-600">Bestätigte Gäste, 7 Tage</p>
                <p class="mt-1 text-3xl font-extrabold text-wood-900">{{ stats.weekGuests }}</p>
            </div>
        </div>

        <!-- Werkzeugleiste -->
        <div class="mt-8 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
            <nav class="-mx-1 flex gap-1 overflow-x-auto px-1" aria-label="Ansicht">
                <button
                    v-for="t in tabs"
                    :key="t.key"
                    type="button"
                    class="flex shrink-0 items-center gap-2 rounded-full px-4 py-2 text-sm font-bold transition"
                    :class="filters.ansicht === t.key ? 'bg-wood-700 text-parchment-50' : 'text-wood-700 hover:bg-wood-600/10'"
                    @click="go({ ansicht: t.key })"
                >
                    {{ t.label }}
                    <span v-if="t.count" class="rounded-full bg-gold-400 px-2 text-xs text-wood-900">{{ t.count }}</span>
                </button>
            </nav>
            <div class="flex gap-2">
                <label class="flex items-center gap-2 rounded-full border-2 border-wood-600/15 bg-parchment-50 px-3 text-sm text-wood-700" :class="filters.datum ? 'border-forest-500' : ''">
                    <span class="sr-only">Tag anzeigen</span>📅
                    <input type="date" :value="filters.datum ?? ''" class="bg-transparent py-1.5 outline-none" @change="pickDate" />
                </label>
                <button v-if="filters.datum" type="button" class="rounded-full px-3 text-sm text-wood-600 hover:bg-wood-600/10" @click="go({ ansicht: 'offen' })">✕</button>
                <button type="button" class="btn-gold !px-4 !py-2 !text-base whitespace-nowrap" @click="showNew = true">+ Eintragen</button>
            </div>
        </div>

        <!-- Liste -->
        <div class="mt-6 space-y-8">
            <section v-for="g in groups" :key="g.date">
                <header class="sticky top-26 sm:top-16 z-10 -mx-2 mb-3 flex items-baseline justify-between gap-3 bg-parchment-100/95 px-2 py-2 backdrop-blur">
                    <Link :href="`/admin/tag/${g.date}`" class="font-caps text-xl text-wood-800 hover:underline" :class="g.date === today ? 'text-forest-700' : ''">{{ dayLabel(g.date) }} ›</Link>
                    <p class="text-sm whitespace-nowrap text-wood-600">{{ g.items.length }} Res. · <strong>{{ g.guests }}</strong> Gäste</p>
                </header>
                <div class="space-y-3">
                    <ReservationCard v-for="r in g.items" :key="r.id" :reservation="r" :statuses="statuses" :is-past="r.date < today" />
                </div>
            </section>

            <div v-if="!reservations.data.length" class="rounded-xl border-2 border-dashed border-wood-600/20 px-6 py-16 text-center text-wood-600">
                {{ filters.datum ? 'An diesem Tag gibt es keine Reservierungen.' : emptyText[filters.ansicht] }}
            </div>
        </div>

        <!-- Seiten -->
        <nav v-if="reservations.last_page > 1" class="mt-8 flex flex-wrap justify-center gap-1" aria-label="Seiten">
            <template v-for="link in reservations.links" :key="link.label">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    preserve-scroll
                    class="rounded-lg px-3 py-1.5 text-sm"
                    :class="link.active ? 'bg-wood-700 text-parchment-50' : 'text-wood-700 hover:bg-wood-600/10'"
                    v-html="link.label"
                />
            </template>
        </nav>

        <NewReservationDialog v-if="showNew" :max-guests="maxGuests" @close="showNew = false" />
    </AdminLayout>
</template>
