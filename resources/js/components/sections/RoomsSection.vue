<script setup>
import SectionTitle from '../SectionTitle.vue';

defineProps({
    rooms: { type: Array, required: true },
    contact: { type: Object, required: true },
});

// Einfache Strich-Icons im Stil der Speisekarte
const icons = {
    festsaal: 'M4 20V9l8-5 8 5v11M9 20v-6h6v6M2 20h20M8 10h.01M16 10h.01',
    gaststube: 'M3 10h18M5 10v10M19 10v10M8 6c0-1.5 1-2 2-2s2 .5 2 2M12 6c0-1.5 1-2 2-2s2 .5 2 2M9 14h6',
    terrasse: 'M12 3v2M12 19v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M3 12h2M19 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8z',
};
</script>

<template>
    <section id="raeume" class="paper relative py-24 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <SectionTitle kicker="Platz für jede Runde" title="Festsaal, Stube & Terrasse">
                Vom gemütlichen Mittagessen bis zur großen Hochzeit – bei uns findet jede Gesellschaft ihren Platz.
            </SectionTitle>

            <div class="grid gap-8 md:grid-cols-3">
                <article v-for="(room, i) in rooms" :key="room.key" class="frame reveal flex flex-col items-center p-8 text-center" :style="{ transitionDelay: `${i * 100}ms` }">
                    <div class="grid size-20 place-items-center rounded-full bg-linear-to-b from-forest-500 to-forest-700 text-parchment-50 shadow-lg ring-4 ring-parchment-200">
                        <svg class="size-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path :d="icons[room.key]" />
                        </svg>
                    </div>
                    <h3 class="mt-6 font-gothic text-4xl font-extrabold text-wood-700">{{ room.title }}</h3>
                    <p class="mt-3 leading-relaxed text-wood-700">{{ room.text }}</p>
                </article>
            </div>

            <div class="frame reveal mt-12 flex flex-col items-center gap-6 overflow-hidden px-8 py-10 text-center md:flex-row md:text-left">
                <div class="flex-1">
                    <p class="font-caps tracking-[0.2em] text-wine-500">Feiern im Gailtal</p>
                    <h3 class="font-fell text-3xl text-wood-800 sm:text-4xl">Hochzeit, Taufe oder Vereinsfest geplant?</h3>
                    <p class="mt-2 text-wood-600">Ruf uns an oder schreib uns – Thomas Perschon stellt dir gerne ein Angebot für deine Feier zusammen.</p>
                </div>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <a :href="`tel:${contact.phone_link}`" class="btn-forest">Anrufen</a>
                    <a :href="`mailto:${contact.email}?subject=${encodeURIComponent('Anfrage Feier im Gasthaus Ortsburg')}`" class="btn-gold">Anfrage per E-Mail</a>
                </div>
            </div>
        </div>
    </section>
</template>
