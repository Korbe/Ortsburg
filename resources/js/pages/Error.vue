<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import SiteLayout from '../layouts/SiteLayout.vue';

const props = defineProps({
    status: { type: Number, required: true },
    contact: { type: Object, required: true },
});

const copy = computed(
    () =>
        ({
            404: {
                title: 'Hoppala – do is nix!',
                text: 'Diese Seite gibt’s bei uns leider nicht (mehr). Vielleicht hat sie sich in der Gaststube verlaufen – oder sie war so gut wie der Kaiserschmarrn am Sonntag: schnell weg.',
            },
            403: {
                title: 'Do kummst net eini',
                text: 'Für diesen Bereich fehlt die Berechtigung. Falls Sie zum Team gehören, melden Sie sich bitte an.',
            },
            500: {
                title: 'Do is wos ångebrennt',
                text: 'In unserer Küche ist gerade etwas schiefgegangen. Bitte versuchen Sie es in ein paar Minuten noch einmal.',
            },
            503: {
                title: 'Kurz zua',
                text: 'Wir räumen gerade ein bisserl auf. In wenigen Minuten sind wir wieder für Sie da.',
            },
        })[props.status] ?? { title: 'Da hat was nicht geklappt', text: 'Bitte versuchen Sie es noch einmal.' },
);
</script>

<template>
    <Head :title="`${status} – ${copy.title}`" />
    <SiteLayout :contact="contact" solid-header>
        <section class="wood relative isolate flex min-h-[calc(100vh-5rem)] items-center overflow-hidden px-5 pt-28 pb-20">
            <div class="pointer-events-none absolute inset-x-0 top-20 -z-10 mx-auto h-[30rem] max-w-3xl rounded-full bg-gold-400/15 blur-3xl" aria-hidden="true" />

            <div class="mx-auto w-full max-w-2xl text-center">
                <!-- Das Wirtshausschild hängt schief an zwei Ketten -->
                <div class="sign mx-auto w-64 sm:w-80" aria-hidden="true">
                    <div class="flex justify-between px-[31%]">
                        <span class="chain" />
                        <span class="chain" />
                    </div>
                    <img src="/images/logo-ortsburg.webp?v=4" alt="" class="relative z-10 -mt-8 block w-full drop-shadow-[0_18px_24px_rgba(0,0,0,0.5)]" />
                </div>

                <p class="gold-text mt-8 font-gothic text-8xl leading-none font-extrabold sm:text-9xl">{{ status }}</p>
                <h1 class="mt-4 font-fell text-3xl text-parchment-50 sm:text-4xl">{{ copy.title }}</h1>
                <p class="mx-auto mt-4 max-w-lg text-lg text-parchment-200">{{ copy.text }}</p>

                <div class="mt-9 flex flex-col items-center justify-center gap-4 sm:flex-row">
                    <Link v-if="status === 403" href="/login" class="btn-gold w-full sm:w-auto">Anmelden</Link>
                    <Link href="/" class="w-full sm:w-auto" :class="status === 403 ? 'btn-ghost' : 'btn-gold'">Zur Startseite</Link>
                    <a v-if="status !== 403" href="/#speisekarte" class="btn-ghost w-full sm:w-auto">Zur Speisekarte</a>
                </div>

                <p class="mt-10 text-sm text-parchment-300/80">
                    Lieber persönlich? Rufen Sie uns an:
                    <a :href="`tel:${contact.phone_link}`" class="font-bold text-gold-400 hover:underline">{{ contact.phone }}</a>
                </p>
            </div>
        </section>
    </SiteLayout>
</template>

<style scoped>
.sign {
    transform-origin: 50% 0;
    animation: swing 5s ease-in-out infinite;
}
.chain {
    display: block;
    width: 6px;
    height: 5.5rem;
    border-radius: 3px;
    background: repeating-linear-gradient(180deg, #e9c477 0 7px, #6e4418 7px 9px);
    box-shadow: 0 2px 4px rgb(0 0 0 / 0.4);
}
@keyframes swing {
    0%,
    100% {
        transform: rotate(-4deg);
    }
    50% {
        transform: rotate(-1.5deg);
    }
}
@media (prefers-reduced-motion: reduce) {
    .sign {
        animation: none;
        transform: rotate(-3deg);
    }
}
</style>
