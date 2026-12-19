<script setup>
import { useForm } from '@inertiajs/vue3';
import { onMounted, onUnmounted } from 'vue';

const props = defineProps({ maxGuests: Number, initialDate: String, initialTime: String });
const emit = defineEmits(['close']);

const today = new Date().toLocaleDateString('sv-SE', { timeZone: 'Europe/Vienna' }); // YYYY-MM-DD
const times = [];
for (let m = 8 * 60; m <= 23 * 60 + 30; m += 30) times.push(`${String(Math.floor(m / 60)).padStart(2, '0')}:${String(m % 60).padStart(2, '0')}`);

const form = useForm({
    date: props.initialDate && props.initialDate >= today ? props.initialDate : today,
    time: props.initialTime ?? '18:00',
    guests: 2,
    name: '',
    phone: '',
    email: '',
    message: '',
    internal_note: '',
    source: 'phone',
});

const submit = () => form.post('/admin/reservierungen', { preserveScroll: true, onSuccess: () => emit('close') });

const onKey = (e) => e.key === 'Escape' && emit('close');
onMounted(() => window.addEventListener('keydown', onKey));
onUnmounted(() => window.removeEventListener('keydown', onKey));

const input = 'w-full rounded-lg border-2 border-wood-600/20 bg-parchment-50 px-3 py-2 outline-none focus:border-forest-500';
</script>

<template>
    <div class="fixed inset-0 z-40 flex items-end justify-center bg-wood-900/60 backdrop-blur-sm sm:items-center sm:p-4" @click.self="emit('close')">
        <form class="max-h-[92vh] w-full max-w-lg overflow-y-auto rounded-t-2xl bg-parchment-100 p-6 shadow-2xl sm:rounded-2xl" role="dialog" aria-modal="true" aria-labelledby="new-res-title" @submit.prevent="submit">
            <div class="flex items-center justify-between">
                <h2 id="new-res-title" class="font-gothic text-3xl font-extrabold text-wood-700">Reservierung eintragen</h2>
                <button type="button" class="grid size-9 place-items-center rounded-full text-wood-600 hover:bg-wood-600/10" aria-label="Schließen" @click="emit('close')">✕</button>
            </div>
            <p class="mt-1 text-sm text-wood-600">Für telefonische oder persönliche Reservierungen – wird direkt als bestätigt gespeichert.</p>

            <div class="mt-5 grid grid-cols-2 gap-3">
                <div class="col-span-2 flex gap-2" role="radiogroup" aria-label="Art der Reservierung">
                    <label v-for="s in [{ v: 'phone', l: '📞 Telefon' }, { v: 'walk_in', l: '🚶 Vor Ort' }]" :key="s.v" class="relative flex-1">
                        <input v-model="form.source" type="radio" name="source" :value="s.v" class="peer sr-only" />
                        <span class="block cursor-pointer rounded-lg border-2 border-wood-600/20 py-2 text-center text-sm font-bold text-wood-700 peer-checked:border-forest-600 peer-checked:bg-forest-600 peer-checked:text-parchment-50 peer-focus-visible:outline-2 peer-focus-visible:outline-gold-500">{{ s.l }}</span>
                    </label>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-bold text-wood-700">Datum</label>
                    <input v-model="form.date" type="date" :min="today" required :class="input" />
                    <p v-if="form.errors.date" class="mt-1 text-xs font-bold text-wine-500">{{ form.errors.date }}</p>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-bold text-wood-700">Uhrzeit</label>
                    <select v-model="form.time" :class="input">
                        <option v-for="t in times" :key="t" :value="t">{{ t }}</option>
                    </select>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-bold text-wood-700">Personen</label>
                    <input v-model.number="form.guests" type="number" min="1" max="500" required :class="input" />
                    <p v-if="form.errors.guests" class="mt-1 text-xs font-bold text-wine-500">{{ form.errors.guests }}</p>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-bold text-wood-700">Name</label>
                    <input v-model="form.name" type="text" required :class="input" />
                    <p v-if="form.errors.name" class="mt-1 text-xs font-bold text-wine-500">{{ form.errors.name }}</p>
                </div>
                <div>
                    <label class="mb-1 block text-sm font-bold text-wood-700">Telefon <span class="font-normal text-wood-500">(opt.)</span></label>
                    <input v-model="form.phone" type="tel" :class="input" />
                </div>
                <div>
                    <label class="mb-1 block text-sm font-bold text-wood-700">E-Mail <span class="font-normal text-wood-500">(opt.)</span></label>
                    <input v-model="form.email" type="email" :class="input" />
                    <p v-if="form.errors.email" class="mt-1 text-xs font-bold text-wine-500">{{ form.errors.email }}</p>
                </div>
                <div class="col-span-2">
                    <label class="mb-1 block text-sm font-bold text-wood-700">Wunsch des Gastes <span class="font-normal text-wood-500">(opt.)</span></label>
                    <input v-model="form.message" type="text" :class="input" />
                </div>
                <div class="col-span-2">
                    <label class="mb-1 block text-sm font-bold text-wood-700">Interne Notiz <span class="font-normal text-wood-500">(opt.)</span></label>
                    <input v-model="form.internal_note" type="text" placeholder="z. B. Tisch 4" :class="input" />
                </div>
            </div>

            <div class="mt-6 flex gap-3">
                <button type="submit" class="btn-forest flex-1" :disabled="form.processing">Eintragen</button>
                <button type="button" class="rounded-full px-5 text-wood-600 hover:bg-wood-600/10" @click="emit('close')">Abbrechen</button>
            </div>
        </form>
    </div>
</template>
