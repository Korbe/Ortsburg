<script setup>
import { Link, router, usePage } from '@inertiajs/vue3';
import { onMounted, onUnmounted, ref } from 'vue';
import Edelweiss from '../components/Edelweiss.vue';

const page = usePage();

const nav = [
    { href: '/admin/kalender', label: 'Kalender', active: () => page.url.startsWith('/admin/kalender') || page.url.startsWith('/admin/tag') },
    {
        href: '/admin/reservierungen',
        label: 'Anfragen',
        active: () => page.url.startsWith('/admin/reservierungen'),
        get badge() {
            return page.props.pendingCount;
        },
    },
    { href: '/admin/statistik', label: 'Statistik', active: () => page.url.startsWith('/admin/statistik') },
];
const toast = ref(null);
let timer;

const showToast = (msg) => {
    toast.value = msg;
    clearTimeout(timer);
    timer = setTimeout(() => (toast.value = null), 3500);
};

let off;
onMounted(() => {
    if (page.flash?.toast) showToast(page.flash.toast);
    off = router.on('flash', (event) => event.detail.flash?.toast && showToast(event.detail.flash.toast));
});
onUnmounted(() => off?.());
</script>

<template>
    <div class="min-h-screen bg-parchment-100">
        <header class="wood sticky top-0 z-30 shadow-lg shadow-black/20">
            <div class="mx-auto flex h-26 max-w-7xl flex-wrap content-center items-center justify-between gap-x-4 gap-y-1.5 px-4 sm:h-16 sm:flex-nowrap sm:px-6">
                <div class="contents sm:flex sm:items-center sm:gap-8">
                    <Link href="/admin/kalender" class="flex items-center gap-2.5">
                        <Edelweiss class="size-8" />
                        <span class="hidden leading-none sm:block">
                            <span class="gold-text block font-gothic text-2xl font-extrabold">Ortsburg</span>
                            <span class="block font-caps text-[0.7rem] tracking-[0.25em] text-parchment-300">Dashboard</span>
                        </span>
                    </Link>
                    <nav class="order-last -mx-1 flex w-full gap-1 sm:order-none sm:mx-0 sm:w-auto" aria-label="Dashboard">
                        <Link
                            v-for="item in nav"
                            :key="item.href"
                            :href="item.href"
                            class="flex items-center gap-1.5 rounded-full px-3 py-1.5 text-sm font-bold transition sm:px-4"
                            :class="item.active() ? 'bg-parchment-100 text-wood-900' : 'text-parchment-200 hover:bg-parchment-100/10'"
                        >
                            {{ item.label }}
                            <span v-if="item.badge" class="rounded-full bg-gold-400 px-1.5 text-xs leading-5 text-wood-900">{{ item.badge }}</span>
                        </Link>
                    </nav>
                </div>
                <div class="flex items-center gap-2 text-sm text-parchment-200 sm:gap-4">
                    <a href="/" target="_blank" class="hidden rounded-full px-3 py-1.5 hover:bg-parchment-100/10 sm:inline">Website ↗</a>
                    <Link
                        href="/admin/konto"
                        class="flex items-center gap-1.5 rounded-full px-3 py-1.5 hover:bg-parchment-100/10"
                        :class="page.url.startsWith('/admin/konto') ? 'bg-parchment-100/15' : ''"
                        title="Mein Konto – Passwort ändern"
                    >
                        <span aria-hidden="true">👤</span>
                        <span class="hidden md:inline">{{ page.props.auth?.user?.name }}</span>
                        <span class="md:hidden">Konto</span>
                    </Link>
                    <Link href="/logout" method="post" as="button" class="rounded-full border border-parchment-200/30 px-3 py-1.5 hover:bg-parchment-100/10">Abmelden</Link>
                </div>
            </div>
        </header>

        <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6">
            <slot />
        </main>

        <Transition enter-from-class="opacity-0 translate-y-3" enter-active-class="transition duration-200" leave-to-class="opacity-0" leave-active-class="transition duration-300">
            <div v-if="toast" class="fixed bottom-5 left-1/2 z-50 -translate-x-1/2 rounded-full bg-forest-700 px-5 py-3 text-parchment-50 shadow-xl" role="status">
                ✓ {{ toast }}
            </div>
        </Transition>
    </div>
</template>
