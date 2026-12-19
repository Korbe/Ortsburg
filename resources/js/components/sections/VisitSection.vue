<script setup>
import { computed } from 'vue';
import { DAY_NAMES, formatHour } from '../../lib/format';
import SectionTitle from '../SectionTitle.vue';

const props = defineProps({
    gasthaus: { type: Object, required: true },
    today: { type: Number, required: true },
});

const week = computed(() =>
    [1, 2, 3, 4, 5, 6, 7].map((d) => {
        const h = props.gasthaus.openingHours[d];
        return { day: d, name: DAY_NAMES[d], hours: h ? `${formatHour(h[0])} – ${formatHour(h[1])} Uhr` : 'Ruhetag', closed: !h };
    }),
);
</script>

<template>
    <section id="besuch" class="wood relative py-24 sm:py-28">
        <div class="mx-auto max-w-6xl px-5 sm:px-8">
            <SectionTitle kicker="Kehr ein bei uns" title="Anfahrt & Öffnungszeiten" tone="light" />

            <div class="grid gap-8 lg:grid-cols-2">
                <div class="frame reveal px-7 py-9 sm:px-10">
                    <h3 class="font-gothic text-4xl font-extrabold text-wood-700">Öffnungszeiten</h3>
                    <ul class="mt-5 divide-y divide-wood-600/15">
                        <li
                            v-for="d in week"
                            :key="d.day"
                            class="flex items-center justify-between rounded-md px-3 py-2.5"
                            :class="[d.day === today ? 'bg-forest-600/12 font-bold' : '', d.closed ? 'text-wood-500 italic' : 'text-wood-900']"
                        >
                            <span>
                                {{ d.name }}
                                <span v-if="d.day === today" class="ml-2 rounded-full bg-forest-600 px-2 py-0.5 align-middle font-caps text-xs text-parchment-50 not-italic">heute</span>
                            </span>
                            <span class="tabular-nums">{{ d.hours }}</span>
                        </li>
                    </ul>
                    <p class="mt-5 text-sm text-wood-600 italic">Küche bis kurz vor Sperrstunde – für größere Gruppen bitten wir um Reservierung.</p>
                </div>

                <div class="frame reveal flex flex-col px-7 py-9 sm:px-10">
                    <h3 class="font-gothic text-4xl font-extrabold text-wood-700">So findest du uns</h3>
                    <address class="mt-5 space-y-5 text-lg not-italic text-wood-900">
                        <div class="flex gap-4">
                            <svg class="mt-1 size-6 shrink-0 text-forest-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z" /><circle cx="12" cy="9.5" r="2.5" /></svg>
                            <div>
                                <p class="font-bold">{{ gasthaus.name }}</p>
                                <p>{{ gasthaus.contact.street }}</p>
                                <p>{{ gasthaus.contact.zip }} {{ gasthaus.contact.city }}</p>
                                <p class="text-wood-600">{{ gasthaus.contact.region }}, {{ gasthaus.contact.country }}</p>
                            </div>
                        </div>
                        <div class="flex gap-4">
                            <svg class="mt-1 size-6 shrink-0 text-forest-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2" /></svg>
                            <a :href="`tel:${gasthaus.contact.phone_link}`" class="font-bold underline decoration-gold-500/50 underline-offset-4 hover:text-forest-600">{{ gasthaus.contact.phone }}</a>
                        </div>
                        <div class="flex gap-4">
                            <svg class="mt-1 size-6 shrink-0 text-forest-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" /><path d="m3 7 9 6 9-6" /></svg>
                            <a :href="`mailto:${gasthaus.contact.email}`" class="break-all underline decoration-gold-500/50 underline-offset-4 hover:text-forest-600">{{ gasthaus.contact.email }}</a>
                        </div>
                    </address>
                    <div class="mt-auto flex flex-col gap-3 pt-8 sm:flex-row">
                        <a :href="gasthaus.contact.maps_url" target="_blank" rel="noopener" class="btn-forest">Route planen</a>
                        <a href="#reservieren" class="btn-gold">Tisch reservieren</a>
                    </div>
                </div>
            </div>
        </div>
    </section>
</template>
