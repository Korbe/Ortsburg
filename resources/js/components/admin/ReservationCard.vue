<script setup>
import { useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import StatusBadge from './StatusBadge.vue';

const props = defineProps({
    reservation: { type: Object, required: true },
    statuses: { type: Object, required: true },
    isPast: Boolean,
});

const r = computed(() => props.reservation);
const transitions = computed(() => props.statuses[r.value.status].transitions);

const actions = {
    confirmed: { label: 'Bestätigen', cls: 'bg-forest-600 text-parchment-50 hover:bg-forest-700', askNote: false },
    declined: { label: 'Ablehnen', cls: 'border border-wine-500/40 text-wine-600 hover:bg-wine-500/10', askNote: true, prompt: 'Grund für die Ablehnung (optional, wird später dem Gast mitgeteilt)', placeholder: 'z. B. Leider sind wir zu dieser Zeit ausgebucht.' },
    cancelled: { label: 'Stornieren', cls: 'border border-wood-600/30 text-wood-700 hover:bg-wood-600/10', askNote: true, prompt: 'Grund für die Stornierung (optional)', placeholder: 'z. B. Gast hat telefonisch abgesagt.' },
    pending: { label: 'Wieder öffnen', cls: 'border border-wood-600/30 text-wood-700 hover:bg-wood-600/10', askNote: false },
};

const statusForm = useForm({ status: '', status_note: '' });
const asking = ref(null);

const run = (to) => {
    if (actions[to].askNote) {
        asking.value = to;
        statusForm.status_note = '';
        return;
    }
    send(to);
};
const send = (to) => {
    statusForm.status = to;
    statusForm.patch(`/admin/reservierungen/${r.value.id}/status`, {
        preserveScroll: true,
        onSuccess: () => (asking.value = null),
    });
};

const noteOpen = ref(false);
const noteForm = useForm({ internal_note: r.value.internal_note ?? '' });
const saveNote = () => noteForm.patch(`/admin/reservierungen/${r.value.id}/notiz`, { preserveScroll: true, onSuccess: () => (noteOpen.value = false) });

const receivedFmt = new Intl.DateTimeFormat('de-AT', { day: 'numeric', month: 'short', hour: '2-digit', minute: '2-digit' });
const sources = { web: 'Online', phone: 'Telefon', walk_in: 'Vor Ort' };
</script>

<template>
    <article
        class="relative rounded-xl border bg-parchment-50 p-4 shadow-sm transition sm:p-5"
        :class="[
            r.status === 'pending' ? 'border-gold-500/60 shadow-gold-500/10' : 'border-wood-600/15',
            ['declined', 'cancelled'].includes(r.status) ? 'opacity-70' : '',
        ]"
    >
        <div class="flex flex-wrap items-start gap-x-5 gap-y-3">
            <!-- Uhrzeit & Personen -->
            <div class="flex w-20 shrink-0 flex-col items-center rounded-lg bg-wood-700 py-2 text-parchment-50">
                <span class="text-2xl leading-none font-extrabold tabular-nums">{{ r.time }}</span>
                <span class="mt-1 text-xs text-parchment-200">{{ r.guests }} {{ r.guests === 1 ? 'Person' : 'Pers.' }}</span>
            </div>

            <!-- Gast -->
            <div class="min-w-0 flex-1 basis-56">
                <div class="flex flex-wrap items-center gap-2">
                    <h3 class="text-lg font-bold text-wood-900">{{ r.name }}</h3>
                    <StatusBadge :status="r.status" :label="statuses[r.status].label" />
                    <span v-if="r.source !== 'web'" class="rounded-full bg-wood-600/10 px-2 py-0.5 text-xs text-wood-600">{{ sources[r.source] }}</span>
                </div>
                <div class="mt-1 flex flex-wrap gap-x-4 gap-y-1 text-sm">
                    <a v-if="r.phone" :href="`tel:${r.phone.replace(/[^0-9+]/g, '')}`" class="font-bold text-forest-700 hover:underline">📞 {{ r.phone }}</a>
                    <a v-if="r.email" :href="`mailto:${r.email}`" class="break-all text-forest-700 hover:underline">✉ {{ r.email }}</a>
                </div>
                <p v-if="r.message" class="mt-2 rounded-md bg-parchment-200/60 px-3 py-2 text-sm text-wood-800 italic">„{{ r.message }}“</p>
                <p v-if="r.status_note" class="mt-2 text-sm text-wood-600"><span class="font-bold">Begründung:</span> {{ r.status_note }}</p>
                <p v-if="r.internal_note && !noteOpen" class="mt-2 text-sm text-wood-700"><span class="font-bold">Interne Notiz:</span> {{ r.internal_note }}</p>
                <p class="mt-2 text-xs text-wood-500">Eingegangen {{ receivedFmt.format(new Date(r.created_at)) }}</p>
            </div>

            <!-- Aktionen -->
            <div class="flex w-full flex-wrap gap-2 sm:w-auto sm:flex-col sm:items-stretch">
                <template v-if="!isPast || r.status === 'pending'">
                    <button
                        v-for="to in transitions"
                        :key="to"
                        type="button"
                        class="rounded-lg px-4 py-2 text-sm font-bold transition disabled:opacity-50"
                        :class="actions[to].cls"
                        :disabled="statusForm.processing"
                        @click="run(to)"
                    >
                        {{ actions[to].label }}
                    </button>
                </template>
                <button type="button" class="rounded-lg px-4 py-2 text-sm text-wood-600 hover:bg-wood-600/10" @click="noteOpen = !noteOpen">
                    {{ r.internal_note ? 'Notiz bearbeiten' : 'Notiz' }}
                </button>
            </div>
        </div>

        <!-- Grund abfragen -->
        <form v-if="asking" class="mt-4 rounded-lg border border-wood-600/20 bg-parchment-100 p-4" @submit.prevent="send(asking)">
            <label class="mb-1 block text-sm font-bold text-wood-700">{{ actions[asking].prompt }}</label>
            <textarea v-model="statusForm.status_note" rows="2" :placeholder="actions[asking].placeholder" class="w-full rounded-lg border-2 border-wood-600/20 bg-parchment-50 px-3 py-2 text-sm outline-none focus:border-forest-500" />
            <p v-if="statusForm.errors.status" class="mt-1 text-sm font-bold text-wine-500">{{ statusForm.errors.status }}</p>
            <div class="mt-3 flex gap-2">
                <button type="submit" class="rounded-lg px-4 py-2 text-sm font-bold" :class="asking === 'declined' ? 'bg-wine-500 text-parchment-50 hover:bg-wine-600' : 'bg-wood-700 text-parchment-50 hover:bg-wood-800'" :disabled="statusForm.processing">
                    {{ actions[asking].label }}
                </button>
                <button type="button" class="rounded-lg px-4 py-2 text-sm text-wood-600 hover:bg-wood-600/10" @click="asking = null">Abbrechen</button>
            </div>
        </form>

        <!-- Interne Notiz -->
        <form v-if="noteOpen" class="mt-4 rounded-lg border border-wood-600/20 bg-parchment-100 p-4" @submit.prevent="saveNote">
            <label class="mb-1 block text-sm font-bold text-wood-700">Interne Notiz (nur für das Team)</label>
            <textarea v-model="noteForm.internal_note" rows="2" placeholder="z. B. Tisch 4, Stammgast, Torte mitgebracht …" class="w-full rounded-lg border-2 border-wood-600/20 bg-parchment-50 px-3 py-2 text-sm outline-none focus:border-forest-500" />
            <div class="mt-3 flex gap-2">
                <button type="submit" class="rounded-lg bg-forest-600 px-4 py-2 text-sm font-bold text-parchment-50 hover:bg-forest-700" :disabled="noteForm.processing">Speichern</button>
                <button type="button" class="rounded-lg px-4 py-2 text-sm text-wood-600 hover:bg-wood-600/10" @click="noteOpen = false">Abbrechen</button>
            </div>
        </form>
    </article>
</template>
