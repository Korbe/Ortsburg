<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { onMounted, onUnmounted, ref } from 'vue';
import Edelweiss from '../components/Edelweiss.vue';
import { useStats } from '../composables/useStats';

const props = defineProps({
    contact: { type: Object, required: true },
    solidHeader: Boolean,
});

const page = usePage();
useStats();

const nav = [
    { href: '/#speisekarte', label: 'Speisekarte' },
    { href: '/#specials', label: 'Wochen-Specials' },
    { href: '/#raeume', label: 'Festsaal & Terrasse' },
    { href: '/#besuch', label: 'Anfahrt & Zeiten' },
];

const scrolled = ref(props.solidHeader);
const menuOpen = ref(false);
const onScroll = () => (scrolled.value = props.solidHeader || window.scrollY > 40);

onMounted(() => {
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
});
onUnmounted(() => window.removeEventListener('scroll', onScroll));
</script>

<template>
    <div class="min-h-screen">
        <a href="#inhalt" class="sr-only focus:not-sr-only focus:fixed focus:top-2 focus:left-2 focus:z-50 focus:rounded focus:bg-parchment-50 focus:px-4 focus:py-2">
            Zum Inhalt springen
        </a>

        <header
            class="fixed inset-x-0 top-0 z-40 transition-all duration-300"
            :class="scrolled || menuOpen ? 'bg-wood-900/90 shadow-lg shadow-black/30 backdrop-blur-md' : 'bg-transparent'"
        >
            <div class="mx-auto flex h-18 max-w-7xl items-center justify-between gap-6 px-5 sm:px-8">
                <Link href="/" class="group flex items-center gap-2.5" aria-label="Gasthaus Ortsburg – Startseite">
                    <Edelweiss class="size-9 transition-transform duration-500 group-hover:rotate-45" />
                    <span class="leading-none">
                        <span class="block font-caps text-[0.7rem] tracking-[0.35em] text-parchment-200">Gasthaus</span>
                        <span class="gold-text block font-gothic text-3xl font-extrabold">Ortsburg</span>
                    </span>
                </Link>

                <nav class="hidden items-center gap-7 xl:flex" aria-label="Hauptnavigation">
                    <a
                        v-for="item in nav"
                        :key="item.href"
                        :href="item.href"
                        class="font-caps text-lg tracking-wide whitespace-nowrap text-parchment-100 transition hover:text-gold-400"
                    >
                        {{ item.label }}
                    </a>
                    <a href="/#reservieren" class="btn-gold !px-5 !py-2 !text-base whitespace-nowrap">
                        <svg class="size-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M6.6 10.8a15.1 15.1 0 0 0 6.6 6.6l2.2-2.2a1 1 0 0 1 1-.25 11.4 11.4 0 0 0 3.6.57 1 1 0 0 1 1 1V20a1 1 0 0 1-1 1A17 17 0 0 1 3 4a1 1 0 0 1 1-1h3.5a1 1 0 0 1 1 1c0 1.25.2 2.45.57 3.57a1 1 0 0 1-.25 1z" /></svg>
                        Tisch reservieren
                    </a>
                </nav>

                <button
                    type="button"
                    class="grid size-11 place-items-center rounded-full text-parchment-100 xl:hidden"
                    :aria-expanded="menuOpen"
                    aria-controls="mobile-nav"
                    aria-label="Menü öffnen"
                    @click="menuOpen = !menuOpen"
                >
                    <svg class="size-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
                        <path v-if="!menuOpen" d="M4 7h16M4 12h16M4 17h16" />
                        <path v-else d="M6 6l12 12M18 6 6 18" />
                    </svg>
                </button>
            </div>

            <Transition
                enter-from-class="opacity-0 -translate-y-2"
                enter-active-class="transition duration-200"
                leave-to-class="opacity-0 -translate-y-2"
                leave-active-class="transition duration-150"
            >
                <nav v-if="menuOpen" id="mobile-nav" class="border-t border-parchment-100/10 px-5 pt-2 pb-6 xl:hidden" aria-label="Mobile Navigation">
                    <a
                        v-for="item in nav"
                        :key="item.href"
                        :href="item.href"
                        class="block border-b border-parchment-100/10 py-3.5 font-caps text-xl text-parchment-100"
                        @click="menuOpen = false"
                    >
                        {{ item.label }}
                    </a>
                    <a href="/#reservieren" class="btn-gold mt-5 w-full" @click="menuOpen = false">Tisch reservieren</a>
                    <a :href="`tel:${contact.phone_link}`" class="btn-ghost mt-3 w-full">Anrufen: {{ contact.phone }}</a>
                </nav>
            </Transition>
        </header>

        <main id="inhalt">
            <slot />
        </main>

        <footer class="wood relative text-parchment-200">
            <div class="gingham h-6 w-full opacity-90 shadow-[inset_0_-6px_8px_-4px_rgba(0,0,0,0.4)]" aria-hidden="true" />
            <div class="mx-auto grid max-w-7xl gap-10 px-5 py-14 sm:px-8 md:grid-cols-3">
                <div>
                    <p class="font-caps text-sm tracking-[0.35em] text-parchment-300">Gasthaus</p>
                    <p class="gold-text font-gothic text-5xl font-extrabold">Ortsburg</p>
                    <p class="font-caps tracking-[0.3em] text-parchment-300">Vorderberg</p>
                    <p class="mt-4 max-w-xs text-parchment-300/80 italic">Kärntner Wirtshausküche im Gailtal – mit Herz, Handwerk und Zeit zum Zusammensitzen.</p>
                </div>
                <div>
                    <h3 class="font-caps text-xl text-gold-400">Kontakt</h3>
                    <address class="mt-3 space-y-1 not-italic">
                        <p>{{ contact.street }}, {{ contact.zip }} {{ contact.city }}</p>
                        <p>{{ contact.region }}, {{ contact.country }}</p>
                        <p><a :href="`tel:${contact.phone_link}`" class="hover:text-gold-400">{{ contact.phone }}</a></p>
                        <p><a :href="`mailto:${contact.email}`" class="hover:text-gold-400">{{ contact.email }}</a></p>
                    </address>
                </div>
                <div>
                    <h3 class="font-caps text-xl text-gold-400">Öffnungszeiten</h3>
                    <p class="mt-3">Donnerstag – Sonntag<br />10:00 – 24:00 Uhr</p>
                    <p class="mt-1 text-parchment-300/70 italic">Montag – Mittwoch Ruhetag</p>
                </div>
            </div>
            <div class="border-t border-parchment-100/10">
                <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-5 py-5 text-sm text-parchment-300/70 sm:flex-row sm:px-8">
                    <p>© {{ new Date().getFullYear() }} Gasthaus Ortsburg · Inh. Thomas Perschon</p>
                    <nav class="flex gap-6" aria-label="Rechtliches">
                        <Link href="/impressum" class="hover:text-gold-400">Impressum</Link>
                        <Link href="/datenschutz" class="hover:text-gold-400">Datenschutz</Link>
                        <Link v-if="page.props.auth?.user" href="/admin/kalender" class="hover:text-gold-400">🔑 Dashboard</Link>
                        <Link v-else href="/login" class="hover:text-gold-400">🔑 Anmelden</Link>
                    </nav>
                </div>
            </div>
            <div class="border-t border-parchment-100/10 px-5 py-5 text-center text-sm text-parchment-300/70">
                Entwickelt mit ❤️ von
                <a href="https://korbitsch.at" target="_blank" rel="noopener" class="font-bold text-parchment-200 hover:text-gold-400">Ing. Korbitsch Lukas</a>
            </div>
        </footer>
    </div>
</template>
