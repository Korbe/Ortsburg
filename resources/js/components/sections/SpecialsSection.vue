<script setup>
import MenuList from '../MenuList.vue';
import SectionTitle from '../SectionTitle.vue';

defineProps({
    specials: { type: Array, required: true },
    today: { type: Number, required: true },
});
</script>

<template>
    <section id="specials" class="wood relative py-24 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <SectionTitle kicker="Jedes Wochenende" title="Unsere Specials" tone="light">
                Freitags Fisch, samstags Backhendl, sonntags der Schweinsbraten – so gehört sich das.
            </SectionTitle>

            <div class="grid gap-8 lg:grid-cols-3">
                <article
                    v-for="(day, i) in specials"
                    :key="day.day"
                    class="frame reveal flex flex-col px-6 pt-12 pb-6 sm:px-8"
                    :class="today === day.iso_day ? 'ring-4 ring-gold-400 ring-offset-4 ring-offset-wood-800' : ''"
                    :style="{ transitionDelay: `${i * 100}ms` }"
                >
                    <h3 class="absolute -top-5 left-6">
                        <span class="ribbon ribbon-wine text-2xl">{{ day.day }}</span>
                    </h3>
                    <span
                        v-if="today === day.iso_day"
                        class="absolute -top-3 right-5 rounded-full bg-gold-400 px-3 py-1 font-caps text-sm text-wood-900 shadow"
                    >
                        Heute!
                    </span>
                    <MenuList :items="day.items" />
                    <img :src="`/images/${day.image}.jpg`" alt="" loading="lazy" class="mx-auto mt-auto max-h-36 w-auto pt-4 vignette" />
                </article>
            </div>
        </div>
    </section>
</template>
