<script setup>
import { onMounted, onUnmounted, ref } from 'vue';
import MenuList from '../MenuList.vue';
import SectionTitle from '../SectionTitle.vue';

defineProps({
    menu: { type: Array, required: true },
    drinks: { type: Array, required: true },
});

const tab = ref('speisen');
const lightbox = ref(null);

const onKey = (e) => e.key === 'Escape' && (lightbox.value = null);
onMounted(() => window.addEventListener('keydown', onKey));
onUnmounted(() => window.removeEventListener('keydown', onKey));
</script>

<template>
    <section id="speisekarte" class="paper relative py-24 sm:py-28">
        <div class="mx-auto max-w-7xl px-5 sm:px-8">
            <SectionTitle kicker="Was auf den Tisch kommt" title="Unsere Speisekarte">
                Ehrliche Kärntner und österreichische Küche – frisch gekocht und mit Liebe angerichtet.
            </SectionTitle>

            <div class="reveal mb-12 flex justify-center">
                <div class="inline-flex rounded-full bg-wood-700/10 p-1.5 shadow-inner" role="tablist" aria-label="Karte wählen">
                    <button
                        v-for="t in [
                            { key: 'speisen', label: 'Speisen' },
                            { key: 'getraenke', label: 'Getränke' },
                        ]"
                        :key="t.key"
                        type="button"
                        role="tab"
                        :data-stat="`tab-${t.key}`"
                        :aria-selected="tab === t.key"
                        class="rounded-full px-7 py-2.5 font-caps text-xl transition"
                        :class="tab === t.key ? 'bg-linear-to-b from-forest-500 to-forest-700 text-parchment-50 shadow-md' : 'text-wood-700 hover:text-wood-900'"
                        @click="tab = t.key"
                    >
                        {{ t.label }}
                    </button>
                </div>
            </div>

            <div v-show="tab === 'speisen'" role="tabpanel" class="grid gap-8 md:grid-cols-2">
                <article v-for="cat in menu" :key="cat.title" class="frame reveal flex flex-col px-6 pt-12 pb-6 sm:px-10">
                    <h3 class="absolute -top-5 left-1/2 -translate-x-1/2 whitespace-nowrap">
                        <span class="ribbon text-2xl sm:text-3xl">{{ cat.title }}</span>
                    </h3>
                    <MenuList :items="cat.items" />
                    <img
                        v-if="cat.image"
                        :src="`/images/${cat.image}.jpg`"
                        :alt="''"
                        loading="lazy"
                        class="mx-auto mt-auto max-h-44 w-auto pt-4 vignette"
                    />
                </article>
            </div>

            <div v-show="tab === 'getraenke'" role="tabpanel" class="grid gap-8 md:grid-cols-2">
                <article
                    v-for="cat in drinks"
                    :key="cat.title"
                    class="frame flex flex-col px-6 pt-12 pb-6 sm:px-10"
                    :class="cat.items.length > 6 ? 'md:row-span-2' : ''"
                >
                    <h3 class="absolute -top-5 left-1/2 -translate-x-1/2 whitespace-nowrap">
                        <span class="ribbon text-2xl sm:text-3xl">{{ cat.title }}</span>
                    </h3>
                    <MenuList :items="cat.items" compact />
                    <img
                        v-if="cat.image"
                        :src="`/images/${cat.image}.jpg`"
                        alt=""
                        loading="lazy"
                        class="mx-auto mt-auto max-h-40 w-auto pt-4 vignette"
                    />
                </article>
            </div>

            <div class="reveal mt-14 flex flex-col items-center gap-3 text-center">
                <p class="text-wood-600 italic">Lieber die gedruckte Karte ansehen?</p>
                <div class="flex flex-wrap justify-center gap-3">
                    <button type="button" class="btn-forest" data-stat="original-speisekarte" @click="lightbox = 'speisekarte'">Speisekarte (Original)</button>
                    <button type="button" class="btn-forest" data-stat="original-getraenkekarte" @click="lightbox = 'getraenkekarte'">Getränkekarte (Original)</button>
                </div>
                <p class="mt-2 text-sm text-wood-500">Alle Preise in Euro inkl. MwSt. · Infos zu Allergenen bekommst du gerne bei unserem Service.</p>
            </div>
        </div>

        <Teleport to="body">
            <Transition enter-from-class="opacity-0" enter-active-class="transition duration-200" leave-to-class="opacity-0" leave-active-class="transition duration-150">
                <div
                    v-if="lightbox"
                    class="fixed inset-0 z-50 grid place-items-center overflow-y-auto bg-wood-900/90 p-4 backdrop-blur-sm"
                    role="dialog"
                    aria-modal="true"
                    aria-label="Originalkarte"
                    @click.self="lightbox = null"
                >
                    <button type="button" class="fixed top-4 right-4 grid size-12 place-items-center rounded-full bg-parchment-100 text-wood-900 shadow-lg" aria-label="Schließen" @click="lightbox = null">
                        <svg class="size-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round"><path d="M6 6l12 12M18 6 6 18" /></svg>
                    </button>
                    <img :src="`/images/${lightbox}.jpg`" :alt="lightbox === 'speisekarte' ? 'Gedruckte Speisekarte' : 'Gedruckte Getränkekarte'" class="max-h-[92vh] w-auto rounded-lg shadow-2xl" />
                </div>
            </Transition>
        </Teleport>
    </section>
</template>
