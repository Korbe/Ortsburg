<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import SectionTitle from '../SectionTitle.vue';

const props = defineProps({
    booking: { type: Object, required: true },
    contact: { type: Object, required: true },
});

const page = usePage();
const dates = computed(() => Object.keys(props.booking.calendar));

const form = useForm({
    date: dates.value[0] ?? '',
    time: '',
    guests: 2,
    name: '',
    phone: '',
    email: '',
    message: '',
    privacy: false,
    website: '', // Honeypot
});

const slots = computed(() => props.booking.calendar[form.date] ?? []);
const slotGroups = computed(() => {
    const groups = [
        { label: 'Mittag', test: (t) => t < '14:00' },
        { label: 'Nachmittag', test: (t) => t >= '14:00' && t < '17:00' },
        { label: 'Abend', test: (t) => t >= '17:00' },
    ];
    return groups.map((g) => ({ label: g.label, slots: slots.value.filter(g.test) })).filter((g) => g.slots.length);
});

// gewählte Uhrzeit verwerfen, wenn es sie am neuen Tag nicht gibt
watch(
    () => form.date,
    () => {
        if (!slots.value.includes(form.time)) form.time = '';
    },
);

const dayFmt = new Intl.DateTimeFormat('de-AT', { weekday: 'short' });
const dateFmt = new Intl.DateTimeFormat('de-AT', { day: 'numeric', month: 'short' });
const longFmt = new Intl.DateTimeFormat('de-AT', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
const parse = (iso) => new Date(`${iso}T12:00:00`);
const formatLong = (iso) => longFmt.format(parse(iso));

const success = ref(null);
const submit = () => {
    form.post('/reservierung', {
        preserveScroll: true,
        onSuccess: () => {
            success.value = page.flash?.reservation ?? { name: form.name, date: form.date, time: form.time, guests: form.guests };
            form.reset();
            form.date = dates.value[0] ?? '';
        },
    });
};

const scroller = ref(null);
const scrollDates = (dir) => scroller.value?.scrollBy({ left: dir * 320, behavior: 'smooth' });
</script>

<template>
    <section id="reservieren" class="paper relative py-24 sm:py-28">
        <div class="mx-auto max-w-6xl px-5 sm:px-8">
            <SectionTitle kicker="Wir halten dir einen Platz frei" title="Tisch reservieren">
                Wähle Tag, Uhrzeit und Personenanzahl – wir bestätigen deine Reservierung so schnell wie möglich.
            </SectionTitle>

            <div class="frame reveal overflow-hidden">
                <!-- Erfolgsmeldung -->
                <div v-if="success" class="px-6 py-16 text-center sm:px-12" role="status" aria-live="polite">
                    <div class="mx-auto grid size-20 place-items-center rounded-full bg-linear-to-b from-forest-500 to-forest-700 text-parchment-50 shadow-lg ring-4 ring-parchment-200">
                        <svg class="size-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m5 12.5 4.5 4.5L19 7.5" /></svg>
                    </div>
                    <h3 class="mt-6 font-gothic text-4xl font-extrabold text-wood-700">Vergelt's Gott, {{ success.name }}!</h3>
                    <p class="mx-auto mt-3 max-w-xl text-lg text-wood-800">
                        Deine Anfrage für <strong>{{ success.guests }} {{ success.guests === 1 ? 'Person' : 'Personen' }}</strong> am
                        <strong>{{ formatLong(success.date) }}</strong> um <strong>{{ success.time }} Uhr</strong> ist bei uns eingegangen.
                    </p>
                    <p class="mx-auto mt-2 max-w-xl text-wood-600 italic">
                        Die Reservierung ist erst gültig, wenn wir sie bestätigt haben – wir melden uns bei dir.
                    </p>
                    <button type="button" class="btn-forest mt-8" @click="success = null">Weitere Reservierung</button>
                </div>

                <form v-else class="grid grid-cols-1 lg:grid-cols-[minmax(0,1fr)_22rem]" novalidate @submit.prevent="submit">
                    <div class="min-w-0 space-y-9 px-6 py-10 sm:px-10">
                        <!-- 1. Tag -->
                        <fieldset class="min-w-0">
                            <legend class="flex items-center gap-3 font-caps text-2xl text-wood-700">
                                <span class="grid size-8 place-items-center rounded-full bg-forest-600 font-serif text-base font-bold text-parchment-50">1</span>
                                Tag wählen
                            </legend>
                            <p class="mt-1 text-sm text-wood-600 italic">Geöffnet Donnerstag bis Sonntag</p>

                            <div v-if="dates.length" class="relative mt-4">
                                <div ref="scroller" class="-mx-1 flex snap-x gap-2.5 overflow-x-auto px-1 pt-1 pb-3 [scrollbar-width:thin]">
                                    <label
                                        v-for="d in dates"
                                        :key="d"
                                        class="relative flex w-20 shrink-0 cursor-pointer snap-start flex-col items-center rounded-xl border-2 px-2 py-2.5 text-center transition has-focus-visible:outline-2 has-focus-visible:outline-gold-500"
                                        :class="form.date === d ? 'border-forest-600 bg-forest-600 text-parchment-50 shadow-md' : 'border-wood-600/25 bg-parchment-50/60 text-wood-800 hover:border-forest-500'"
                                    >
                                        <input v-model="form.date" type="radio" name="date" :value="d" class="sr-only" />
                                        <span class="font-caps text-sm">{{ dayFmt.format(parse(d)) }}</span>
                                        <span class="text-lg leading-tight font-bold">{{ parse(d).getDate() }}.</span>
                                        <span class="text-xs">{{ dateFmt.format(parse(d)).split(' ').pop() }}</span>
                                    </label>
                                </div>
                                <div class="mt-1 hidden justify-end gap-2 sm:flex">
                                    <button type="button" class="grid size-8 place-items-center rounded-full border border-wood-600/30 text-wood-700 hover:bg-wood-600/10" aria-label="Frühere Tage" @click="scrollDates(-1)">‹</button>
                                    <button type="button" class="grid size-8 place-items-center rounded-full border border-wood-600/30 text-wood-700 hover:bg-wood-600/10" aria-label="Spätere Tage" @click="scrollDates(1)">›</button>
                                </div>
                            </div>
                            <p v-else class="mt-4 text-wood-700">Derzeit ist online keine Reservierung möglich – bitte ruf uns an.</p>
                            <p v-if="form.errors.date" class="mt-2 text-sm font-bold text-wine-500">{{ form.errors.date }}</p>
                        </fieldset>

                        <!-- 2. Uhrzeit -->
                        <fieldset v-if="form.date" class="min-w-0">
                            <legend class="flex items-center gap-3 font-caps text-2xl text-wood-700">
                                <span class="grid size-8 place-items-center rounded-full bg-forest-600 font-serif text-base font-bold text-parchment-50">2</span>
                                Uhrzeit wählen
                            </legend>
                            <p class="mt-1 text-sm text-wood-600 italic">{{ formatLong(form.date) }}</p>

                            <div v-for="group in slotGroups" :key="group.label" class="mt-4">
                                <p class="mb-2 font-caps text-sm tracking-widest text-wood-500">{{ group.label }}</p>
                                <div class="grid grid-cols-4 gap-2 sm:grid-cols-6 xl:grid-cols-7">
                                    <label
                                        v-for="t in group.slots"
                                        :key="t"
                                        class="relative cursor-pointer rounded-lg border-2 py-2 text-center font-bold tabular-nums transition has-focus-visible:outline-2 has-focus-visible:outline-gold-500"
                                        :class="form.time === t ? 'border-forest-600 bg-forest-600 text-parchment-50 shadow-md' : 'border-wood-600/25 bg-parchment-50/60 text-wood-800 hover:border-forest-500'"
                                    >
                                        <input v-model="form.time" type="radio" name="time" :value="t" class="sr-only" />
                                        {{ t }}
                                    </label>
                                </div>
                            </div>
                            <p v-if="form.errors.time" class="mt-2 text-sm font-bold text-wine-500">{{ form.errors.time }}</p>
                        </fieldset>

                        <!-- 3. Personen -->
                        <fieldset class="min-w-0">
                            <legend class="flex items-center gap-3 font-caps text-2xl text-wood-700">
                                <span class="grid size-8 place-items-center rounded-full bg-forest-600 font-serif text-base font-bold text-parchment-50">3</span>
                                Wie viele seid ihr?
                            </legend>
                            <div class="mt-4 flex items-center gap-4">
                                <button type="button" class="grid size-12 place-items-center rounded-full border-2 border-wood-600/30 text-2xl text-wood-700 hover:border-forest-500 disabled:opacity-40" :disabled="form.guests <= 1" aria-label="Eine Person weniger" @click="form.guests--">−</button>
                                <output class="min-w-28 text-center text-2xl font-bold text-wood-900" aria-live="polite">{{ form.guests }} {{ form.guests === 1 ? 'Person' : 'Personen' }}</output>
                                <button type="button" class="grid size-12 place-items-center rounded-full border-2 border-wood-600/30 text-2xl text-wood-700 hover:border-forest-500 disabled:opacity-40" :disabled="form.guests >= booking.maxGuests" aria-label="Eine Person mehr" @click="form.guests++">+</button>
                            </div>
                            <p class="mt-2 text-sm text-wood-600 italic">
                                Mehr als {{ booking.maxGuests }} Personen oder eine Feier im Festsaal? Ruf uns bitte an:
                                <a :href="`tel:${contact.phone_link}`" class="font-bold not-italic underline">{{ contact.phone }}</a>
                            </p>
                            <p v-if="form.errors.guests" class="mt-2 text-sm font-bold text-wine-500">{{ form.errors.guests }}</p>
                        </fieldset>
                    </div>

                    <!-- 4. Kontaktdaten -->
                    <div class="space-y-4 border-t-2 border-dashed border-wood-600/25 bg-parchment-200/40 px-6 py-10 sm:px-8 lg:border-t-0 lg:border-l-2">
                        <p class="flex items-center gap-3 font-caps text-2xl text-wood-700">
                            <span class="grid size-8 place-items-center rounded-full bg-forest-600 font-serif text-base font-bold text-parchment-50">4</span>
                            Deine Daten
                        </p>

                        <div v-for="field in [
                            { key: 'name', label: 'Name', type: 'text', autocomplete: 'name' },
                            { key: 'phone', label: 'Telefon', type: 'tel', autocomplete: 'tel' },
                            { key: 'email', label: 'E-Mail', type: 'email', autocomplete: 'email' },
                        ]" :key="field.key">
                            <label :for="`r-${field.key}`" class="mb-1 block text-sm font-bold text-wood-700">{{ field.label }}</label>
                            <input
                                :id="`r-${field.key}`"
                                v-model="form[field.key]"
                                :type="field.type"
                                :autocomplete="field.autocomplete"
                                required
                                class="w-full rounded-lg border-2 bg-parchment-50 px-3.5 py-2.5 text-wood-900 outline-none focus:border-forest-500 focus:ring-2 focus:ring-forest-500/25"
                                :class="form.errors[field.key] ? 'border-wine-500' : 'border-wood-600/25'"
                                :aria-invalid="!!form.errors[field.key]"
                            />
                            <p v-if="form.errors[field.key]" class="mt-1 text-sm font-bold text-wine-500">{{ form.errors[field.key] }}</p>
                        </div>

                        <div>
                            <label for="r-message" class="mb-1 block text-sm font-bold text-wood-700">Anmerkung <span class="font-normal text-wood-500">(optional)</span></label>
                            <textarea
                                id="r-message"
                                v-model="form.message"
                                rows="3"
                                placeholder="z. B. Kinderstuhl, Terrasse, Geburtstag …"
                                class="w-full rounded-lg border-2 border-wood-600/25 bg-parchment-50 px-3.5 py-2.5 text-wood-900 outline-none placeholder:text-wood-500/60 focus:border-forest-500 focus:ring-2 focus:ring-forest-500/25"
                            />
                            <p v-if="form.errors.message" class="mt-1 text-sm font-bold text-wine-500">{{ form.errors.message }}</p>
                        </div>

                        <!-- Honeypot: für Menschen unsichtbar -->
                        <div class="absolute -left-[9999px]" aria-hidden="true">
                            <label>Website <input v-model="form.website" type="text" tabindex="-1" autocomplete="off" /></label>
                        </div>

                        <label class="flex items-start gap-3 text-sm text-wood-700">
                            <input v-model="form.privacy" type="checkbox" class="mt-0.5 size-5 shrink-0 accent-forest-600" />
                            <span>Ich bin einverstanden, dass meine Angaben zur Bearbeitung der Reservierung gespeichert werden. <a href="/datenschutz#reservierung" target="_blank" class="underline">Datenschutz</a></span>
                        </label>
                        <p v-if="form.errors.privacy" class="-mt-2 text-sm font-bold text-wine-500">{{ form.errors.privacy }}</p>

                        <div class="rounded-lg bg-parchment-50/70 p-3 text-sm text-wood-700" aria-live="polite">
                            <template v-if="form.date && form.time">
                                <strong>{{ formatLong(form.date) }}</strong>, {{ form.time }} Uhr · {{ form.guests }} {{ form.guests === 1 ? 'Person' : 'Personen' }}
                            </template>
                            <template v-else><span class="italic">Bitte Tag und Uhrzeit wählen.</span></template>
                        </div>

                        <button type="submit" class="btn-gold w-full" :disabled="form.processing || !form.date || !form.time" :class="{ 'opacity-60': form.processing || !form.date || !form.time }">
                            {{ form.processing ? 'Wird gesendet …' : 'Reservierung anfragen' }}
                        </button>
                        <p v-if="form.hasErrors && !Object.keys(form.errors).some((k) => ['name', 'phone', 'email', 'message', 'privacy', 'date', 'time', 'guests'].includes(k))" class="text-sm font-bold text-wine-500">
                            Etwas ist schiefgelaufen – bitte versuch es noch einmal oder ruf uns an.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </section>
</template>
