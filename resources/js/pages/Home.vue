<script setup>
import { Head } from '@inertiajs/vue3';
import Ornament from '../components/Ornament.vue';
import HeroSection from '../components/sections/HeroSection.vue';
import MenuSection from '../components/sections/MenuSection.vue';
import ReservationSection from '../components/sections/ReservationSection.vue';
import RoomsSection from '../components/sections/RoomsSection.vue';
import SpecialsSection from '../components/sections/SpecialsSection.vue';
import VisitSection from '../components/sections/VisitSection.vue';
import { useOpenStatus } from '../composables/useOpenStatus';
import { useReveal } from '../composables/useReveal';
import SiteLayout from '../layouts/SiteLayout.vue';

const props = defineProps({
    gasthaus: { type: Object, required: true },
    menu: { type: Array, required: true },
    specials: { type: Array, required: true },
    drinks: { type: Array, required: true },
    booking: { type: Object, required: true },
});

const { today } = useOpenStatus(props.gasthaus.openingHours);
useReveal();
</script>

<template>
    <Head title="Kärntner Wirtshaus in Vorderberg im Gailtal" />

    <SiteLayout :contact="gasthaus.contact">
        <HeroSection :gasthaus="gasthaus" />

        <!-- Willkommen -->
        <section class="paper relative border-y-4 border-double border-wood-600/40 py-20">
            <div class="reveal mx-auto max-w-3xl px-5 text-center sm:px-8">
                <Ornament />
                <p class="mt-6 font-fell text-2xl leading-relaxed text-wood-800 sm:text-3xl">
                    Griaß eich im Gasthaus Ortsburg! Bei uns gibt's ehrliches Essen, a guates Glasl und Zeit zum Zommsitzn –
                    so wie's im Gailtal immer schon war.
                </p>
                <p class="mt-5 font-caps text-lg tracking-[0.2em] text-wine-500">{{ gasthaus.owner }} & Team</p>
            </div>
        </section>

        <MenuSection :menu="menu" :drinks="drinks" />
        <SpecialsSection :specials="specials" :today="today" />
        <RoomsSection :rooms="gasthaus.rooms" :contact="gasthaus.contact" />
        <ReservationSection :booking="booking" :contact="gasthaus.contact" />
        <VisitSection :gasthaus="gasthaus" :today="today" />
    </SiteLayout>
</template>
