<script setup>
import { Head, Link, router, useForm, usePoll } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import NewReservationDialog from '../../components/admin/NewReservationDialog.vue';
import ReservationCard from '../../components/admin/ReservationCard.vue';
import AdminLayout from '../../layouts/AdminLayout.vue';

const props = defineProps({
    date: { type: String, required: true },
    prev: String,
    next: String,
    isOpeningDay: Boolean,
    isPast: Boolean,
    closed: Object,
    timeline: { type: Array, required: true },
    totals: { type: Object, required: true },
    statuses: { type: Object, required: true },
});

usePoll(30_000, { only: ['timeline', 'totals', 'closed', 'pendingCount'] });

const today = new Date().toLocaleDateString('sv-SE', { timeZone: 'Europe/Vienna' });
const title = computed(() =>
    new Intl.DateTimeFormat('de-AT', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }).format(new Date(`${props.date}T12:00:00`)),
);

const maxSlotGuests = computed(() => Math.max(1, ...props.timeline.map((s) => s.guests)));
const onlyBooked = ref(false);
const rows = computed(() => (onlyBooked.value ? props.timeline.filter((s) => s.reservations.length) : props.timeline));

const label = (t) => (t < '14:00' ? 'Mittag' : t < '17:00' ? 'Nachmittag' : 'Abend');
const showLabel = (i) => i === 0 || label(rows.value[i].time) !== label(rows.value[i - 1].time);

// Tag sperren / freigeben
const lockForm = useForm({ date: props.date, reason: '' });
const lockOpen = ref(false);
const lock = () => lockForm.post('/admin/sperrtage', { preserveScroll: true, onSuccess: () => (lockOpen.value = false) });
const unlock = () => router.delete(`/admin/sperrtage/${props.date}`, { preserveScroll: true });

// Eintragen
const newAt = ref(null);
</script>

<template>
    <Head :title="title" />
    <AdminLayout>
        <!-- Kopf -->
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <Link :href="`/admin/kalender?monat=${date.slice(0, 7)}`" class="text-sm font-bold text-forest-700 hover:underline">‹ Kalender</Link>
                <div class="mt-1 flex items-center gap-2">
                    <Link :href="`/admin/tag/${prev}`" class="grid size-9 place-items-center rounded-full border-2 border-wood-600/15 bg-parchment-50 text-lg text-wood-700 hover:border-forest-500" aria-label="Vorheriger Tag">‹</Link>
                    <h1 class="font-gothic text-3xl font-extrabold text-wood-700 sm:text-4xl">{{ title }}</h1>
                    <Link :href="`/admin/tag/${next}`" class="grid size-9 place-items-center rounded-full border-2 border-wood-600/15 bg-parchment-50 text-lg text-wood-700 hover:border-forest-500" aria-label="Nächster Tag">›</Link>
                    <Link v-if="date !== today" :href="`/admin/tag/${today}`" class="ml-1 rounded-full px-3 py-1 text-sm font-bold text-forest-700 hover:bg-forest-500/10">Heute</Link>
                </div>
            </div>
            <button v-if="!isPast" type="button" class="btn-gold !px-4 !py-2 !text-base" @click="newAt = '18:00'">+ Eintragen</button>
        </div>

        <!-- Kennzahlen -->
        <div class="mt-6 grid grid-cols-2 gap-3 lg:grid-cols-4">
            <div class="rounded-xl border-2 border-wood-600/10 bg-parchment-50 p-4">
                <p class="text-sm text-wood-600">Gäste gesamt</p>
                <p class="mt-1 text-3xl font-extrabold text-wood-900">{{ totals.guests }}</p>
            </div>
            <div class="rounded-xl border-2 border-wood-600/10 bg-parchment-50 p-4">
                <p class="text-sm text-wood-600">davon bestätigt</p>
                <p class="mt-1 text-3xl font-extrabold text-forest-700">{{ totals.confirmedGuests }}</p>
            </div>
            <div class="rounded-xl border-2 border-wood-600/10 bg-parchment-50 p-4">
                <p class="text-sm text-wood-600">Reservierungen</p>
                <p class="mt-1 text-3xl font-extrabold text-wood-900">{{ totals.tables }}</p>
            </div>
            <div class="rounded-xl border-2 p-4" :class="totals.pending ? 'border-gold-500 bg-gold-400/15' : 'border-wood-600/10 bg-parchment-50'">
                <p class="text-sm text-wood-600">Offene Anfragen</p>
                <p class="mt-1 text-3xl font-extrabold text-wood-900">{{ totals.pending }}</p>
            </div>
        </div>

        <!-- Sperre -->
        <div v-if="closed" class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-xl border-2 border-wine-500/40 bg-wine-500/8 p-4">
            <div>
                <p class="font-bold text-wine-600">🔒 Online-Reservierung für diesen Tag gesperrt</p>
                <p v-if="closed.reason" class="text-sm text-wood-700">Grund: {{ closed.reason }}</p>
                <p class="text-sm text-wood-600">Gäste sehen den Tag nicht im Reservierungsformular. Eintragen im Dashboard ist weiterhin möglich.</p>
            </div>
            <button v-if="!isPast" type="button" class="rounded-lg border border-wood-600/30 bg-parchment-50 px-4 py-2 text-sm font-bold text-wood-700 hover:bg-parchment-100" @click="unlock">Wieder freigeben</button>
        </div>
        <div v-else-if="isOpeningDay && !isPast" class="mt-6">
            <button v-if="!lockOpen" type="button" class="text-sm font-bold text-wine-600 hover:underline" @click="lockOpen = true">🔒 Tag für Online-Reservierungen sperren …</button>
            <form v-else class="rounded-xl border-2 border-wine-500/30 bg-parchment-50 p-4" @submit.prevent="lock">
                <label class="mb-1 block text-sm font-bold text-wood-700">Grund (nur intern sichtbar, optional)</label>
                <input v-model="lockForm.reason" type="text" maxlength="150" placeholder="z. B. Hochzeit im Festsaal, Betriebsurlaub …" class="w-full rounded-lg border-2 border-wood-600/20 bg-parchment-50 px-3 py-2 outline-none focus:border-forest-500" />
                <p v-if="totals.tables" class="mt-2 text-sm text-wood-700">
                    ⚠ An diesem Tag gibt es bereits {{ totals.tables }} {{ totals.tables === 1 ? 'Reservierung' : 'Reservierungen' }} – diese bleiben bestehen und müssen bei Bedarf einzeln storniert werden.
                </p>
                <p v-if="lockForm.errors.date" class="mt-1 text-sm font-bold text-wine-500">{{ lockForm.errors.date }}</p>
                <div class="mt-3 flex gap-2">
                    <button type="submit" class="rounded-lg bg-wine-500 px-4 py-2 text-sm font-bold text-parchment-50 hover:bg-wine-600" :disabled="lockForm.processing">Tag sperren</button>
                    <button type="button" class="rounded-lg px-4 py-2 text-sm text-wood-600 hover:bg-wood-600/10" @click="lockOpen = false">Abbrechen</button>
                </div>
            </form>
        </div>

        <!-- Zeitleiste -->
        <div class="mt-8">
            <div class="mb-3 flex items-center justify-between">
                <h2 class="font-caps text-2xl text-wood-800">Ablauf</h2>
                <label v-if="timeline.length" class="flex items-center gap-2 text-sm text-wood-700">
                    <input v-model="onlyBooked" type="checkbox" class="size-4 accent-forest-600" /> nur belegte Zeiten
                </label>
            </div>

            <div v-if="!timeline.length" class="rounded-xl border-2 border-dashed border-wood-600/20 px-6 py-14 text-center text-wood-600">
                {{ isOpeningDay ? 'Keine Reservierungen.' : 'Ruhetag – keine Reservierungen.' }}
            </div>
            <div v-else-if="!rows.length" class="rounded-xl border-2 border-dashed border-wood-600/20 px-6 py-14 text-center text-wood-600">
                Noch keine Reservierungen an diesem Tag.
            </div>

            <ol v-else class="space-y-1">
                <li v-for="(slot, i) in rows" :key="slot.time">
                    <p v-if="showLabel(i)" class="mt-5 mb-2 font-caps text-sm tracking-widest text-wood-500">{{ label(slot.time) }}</p>
                    <div class="grid grid-cols-[4.5rem_1fr] gap-3 sm:grid-cols-[7rem_1fr]">
                        <!-- Uhrzeit + Auslastungsbalken -->
                        <div class="pt-2">
                            <p class="font-bold text-wood-900 tabular-nums" :class="slot.reservations.length ? 'text-lg' : 'text-sm text-wood-500'">{{ slot.time }}</p>
                            <template v-if="slot.guests">
                                <div class="mt-1 h-1.5 w-full rounded-full bg-wood-600/10">
                                    <div class="h-full rounded-full bg-forest-500" :style="{ width: `${(slot.guests / maxSlotGuests) * 100}%` }" />
                                </div>
                                <p class="mt-0.5 text-xs text-wood-600">{{ slot.guests }} Gäste</p>
                            </template>
                        </div>

                        <div class="min-w-0 border-l-2 pl-3" :class="slot.reservations.length ? 'border-forest-500/40 pb-3' : 'border-wood-600/10'">
                            <div v-if="slot.reservations.length" class="space-y-2 pt-1">
                                <ReservationCard v-for="r in slot.reservations" :key="r.id" :reservation="r" :statuses="statuses" :is-past="isPast" />
                            </div>
                            <button
                                v-else-if="!isPast"
                                type="button"
                                class="w-full rounded-lg py-2 text-left text-sm text-wood-500/70 hover:bg-forest-500/5 hover:text-forest-700"
                                @click="newAt = slot.time"
                            >
                                + frei
                            </button>
                            <div v-else class="py-2" />
                        </div>
                    </div>
                </li>
            </ol>
        </div>

        <NewReservationDialog v-if="newAt" :initial-date="date" :initial-time="newAt" @close="newAt = null" />
    </AdminLayout>
</template>
