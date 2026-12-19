<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import StatsChart from '../../components/admin/StatsChart.vue';
import StatsList from '../../components/admin/StatsList.vue';
import AdminLayout from '../../layouts/AdminLayout.vue';

const props = defineProps({
    period: { type: String, required: true },
    ownBrowserOptedOut: Boolean,
    totals: { type: Object, required: true },
    series: { type: Array, required: true },
    pages: { type: Array, required: true },
    sections: { type: Array, required: true },
    clicks: { type: Array, required: true },
    sources: { type: Array, required: true },
    devices: { type: Array, required: true },
    browsers: { type: Array, required: true },
    languages: { type: Array, required: true },
    recent: { type: Array, required: true },
});

const periods = [
    { key: 'heute', label: 'Heute' },
    { key: '7', label: '7 Tage' },
    { key: '30', label: '30 Tage' },
    { key: '365', label: '1 Jahr' },
];

const tiles = computed(() => [
    { label: 'Besucher', value: props.totals.visitors },
    { label: 'Seitenaufrufe', value: props.totals.views },
    { label: 'Klicks', value: props.totals.clicks },
    { label: 'Online-Reservierungen', value: props.totals.reservations },
]);

const languageNames = new Intl.DisplayNames('de-AT', { type: 'language' });
const languageName = (code) => {
    try {
        return languageNames.of(code);
    } catch {
        return code;
    }
};
const DIRECT = 'Direkt / unbekannt';
const sourceRows = computed(() => props.sources.map((s) => ({ ...s, label: s.label ?? DIRECT })));
const languageRows = computed(() => props.languages.map((l) => ({ ...l, label: languageName(l.label) })));

const visitFmt = new Intl.DateTimeFormat('de-AT', { weekday: 'short', day: 'numeric', month: 'numeric' });
const visitTime = (iso) => {
    const d = new Date(iso);
    return `${visitFmt.format(d)}, ${d.getHours()}–${d.getHours() + 1} Uhr`;
};
const join = (items) => items.map((i) => (i.count > 1 ? `${i.label} (${i.count}×)` : i.label)).join(', ');
</script>

<template>
    <Head title="Statistik" />
    <AdminLayout>
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h1 class="font-caps text-3xl text-wood-800">Statistik</h1>
            <nav class="flex gap-1" aria-label="Zeitraum">
                <Link
                    v-for="p in periods"
                    :key="p.key"
                    :href="`/admin/statistik?zeitraum=${p.key}`"
                    preserve-scroll
                    class="rounded-full px-3 py-2 text-sm font-bold transition sm:px-4"
                    :class="period === p.key ? 'bg-wood-700 text-parchment-50' : 'text-wood-700 hover:bg-wood-600/10'"
                    :aria-current="period === p.key ? 'page' : undefined"
                >
                    {{ p.label }}
                </Link>
            </nav>
        </div>

        <p v-if="ownBrowserOptedOut" class="mt-6 rounded-xl border-2 border-gold-500 bg-gold-400/15 p-4 text-wood-900" role="status">
            <strong>Besuche mit diesem Browser werden nicht gezählt – auch nicht nach dem Abmelden.</strong>
            Hier ist „Do Not Track“ oder „Global Privacy Control“ eingeschaltet, oder eine Erweiterung sendet dieses Signal.
        </p>

        <div class="mt-6 grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div v-for="t in tiles" :key="t.label" class="rounded-xl border-2 border-wood-600/10 bg-parchment-50 p-4">
                <p class="text-sm text-wood-600">{{ t.label }}</p>
                <p class="mt-1 text-3xl font-extrabold text-wood-900">{{ t.value.toLocaleString('de-AT') }}</p>
            </div>
        </div>

        <StatsChart class="mt-6" :series="series" :period="period" />

        <div class="mt-6 grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            <StatsList title="Was angesehen wurde" hint="Abschnitte der Startseite" :rows="sections" />
            <StatsList title="Was angeklickt wurde" hint="Anzahl der Klicks" :rows="clicks" />
            <StatsList title="Woher die Besucher kommen" hint="Verweisende Website" :rows="sourceRows" />
            <StatsList title="Seiten" hint="Anzahl der Aufrufe" :rows="pages" />
            <StatsList title="Geräte" hint="Besucher" :rows="devices" />
            <StatsList title="Browser" hint="Besucher" :rows="browsers" />
        </div>

        <section class="mt-8">
            <h2 class="font-caps text-2xl text-wood-800">Letzte Besucher</h2>
            <p class="text-sm text-wood-600">Besucher bleiben anonym: Namen und genaue Orte sind nicht bekannt.</p>
            <ul v-if="recent.length" class="mt-4 space-y-3">
                <li v-for="v in recent" :key="v.id" class="rounded-xl border-2 border-wood-600/10 bg-parchment-50 p-4">
                    <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                        <p class="font-bold text-wood-900">{{ v.device }} · {{ v.browser }} · {{ v.os }}</p>
                        <p class="text-sm text-wood-600">{{ visitTime(v.at) }}</p>
                    </div>
                    <dl class="mt-2 grid gap-x-6 gap-y-1 text-sm sm:grid-cols-[auto_1fr]">
                        <dt class="text-wood-600">Kam von</dt>
                        <dd>{{ v.referrer ?? DIRECT }}<template v-if="v.language"> · Sprache: {{ languageName(v.language) }}</template></dd>
                        <template v-if="v.pages.length"><dt class="text-wood-600">Seiten</dt><dd>{{ join(v.pages) }}</dd></template>
                        <template v-if="v.sections.length"><dt class="text-wood-600">Angesehen</dt><dd>{{ join(v.sections) }}</dd></template>
                        <template v-if="v.clicks.length"><dt class="text-wood-600">Angeklickt</dt><dd>{{ join(v.clicks) }}</dd></template>
                    </dl>
                </li>
            </ul>
            <p v-else class="mt-4 rounded-xl border-2 border-dashed border-wood-600/20 px-6 py-12 text-center text-wood-600">Noch keine Besucher in diesem Zeitraum.</p>
        </section>

        <StatsList v-if="languageRows.length" class="mt-8" title="Sprachen" hint="Spracheinstellung im Browser, Besucher" :rows="languageRows" />

        <p class="mt-8 text-sm text-wood-600">
            Wer an mehreren Tagen kommt, zählt an jedem Tag als neuer Besucher. Nicht gezählt werden Suchmaschinen und Bots, deine eigenen Aufrufe, solange du
            angemeldet bist, und Besucher, die im Browser „Do Not Track“ eingeschaltet haben.
        </p>
    </AdminLayout>
</template>
