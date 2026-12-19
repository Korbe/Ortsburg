<script setup>
import { useOpenStatus } from '../../composables/useOpenStatus';

const props = defineProps({ gasthaus: { type: Object, required: true } });
const { status } = useOpenStatus(props.gasthaus.openingHours);
</script>

<template>
    <section class="wood relative isolate overflow-hidden pt-28 pb-24 sm:pt-32 lg:pb-32">
        <!-- Lichtschein hinter dem Schild -->
        <div class="pointer-events-none absolute inset-x-0 top-10 -z-10 mx-auto h-[36rem] max-w-5xl rounded-full bg-gold-400/20 blur-3xl" aria-hidden="true" />

        <div class="mx-auto max-w-6xl px-5 sm:px-8">
            <!-- Das Wirtshausschild: Logo aus der Speisekarte, freigestellt mit weichem Rand -->
            <div class="animate-rise relative mx-auto max-w-3xl">
                <img
                    src="/images/logo-ortsburg.webp?v=4"
                    alt="Logo Gasthaus Ortsburg Vorderberg mit Edelweiß"
                    class="block w-full drop-shadow-[0_24px_40px_rgba(0,0,0,0.55)]"
                    width="1800"
                    height="870"
                    fetchpriority="high"
                />

                <!-- Siegel „Neu eröffnet“ -->
                <div
                    class="absolute -right-1 -bottom-16 grid size-20 rotate-12 place-items-center rounded-full border-4 border-double border-parchment-200 bg-linear-to-b from-wine-500 to-wine-600 text-center text-parchment-50 shadow-xl shadow-black/40 sm:-right-6 sm:-bottom-10 sm:size-32"
                    aria-hidden="true"
                >
                    <div class="leading-tight">
                        <p class="font-caps text-[0.55rem] tracking-[0.15em] sm:text-xs sm:tracking-[0.2em]">Neu eröffnet</p>
                        <p class="font-gothic text-2xl font-extrabold sm:text-4xl">{{ gasthaus.since }}</p>
                    </div>
                </div>
            </div>

            <div class="animate-rise mx-auto mt-14 max-w-3xl text-center [animation-delay:150ms]">
                <h1 class="font-fell text-4xl leading-tight text-parchment-50 sm:text-5xl lg:text-6xl">
                    Kärntner Wirtshausküche <span class="block italic text-gold-400">mitten im Gailtal</span>
                </h1>
                <p class="mx-auto mt-6 max-w-2xl text-lg text-parchment-200 sm:text-xl">
                    Kasnudeln wie von der Oma, ein ordentliches Schnitzel und ein frisch gezapftes Bier –
                    im Gasthaus Ortsburg in Vorderberg wird gekocht, wie man es in Kärnten mag.
                    Mit großem Festsaal, gemütlicher Gaststube und Sonnenterrasse.
                </p>

                <div class="mt-9 flex flex-col items-center justify-center gap-4 sm:flex-row">
                    <a href="#speisekarte" class="btn-gold w-full sm:w-auto">Zur Speisekarte</a>
                    <a href="#reservieren" class="btn-ghost w-full sm:w-auto">Tisch reservieren</a>
                </div>

                <p class="mt-8 inline-flex items-center gap-2.5 rounded-full border border-parchment-100/15 bg-black/20 px-4 py-2 text-parchment-100">
                    <span class="relative flex size-2.5">
                        <span v-if="status.open" class="absolute inline-flex size-full animate-ping rounded-full bg-emerald-400 opacity-60" />
                        <span class="relative inline-flex size-2.5 rounded-full" :class="status.open ? 'bg-emerald-400' : 'bg-wine-500'" />
                    </span>
                    {{ status.label }}
                </p>
            </div>
        </div>
    </section>
</template>
