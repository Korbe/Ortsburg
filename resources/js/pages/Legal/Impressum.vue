<script setup>
import { Head } from '@inertiajs/vue3';
import { computed } from 'vue';
import SiteLayout from '../../layouts/SiteLayout.vue';

const props = defineProps({ gasthaus: { type: Object, required: true } });

const legal = computed(() => props.gasthaus.legal ?? {});
</script>

<template>
    <Head title="Impressum" />
    <SiteLayout :contact="gasthaus.contact" solid-header>
        <section class="paper py-32">
            <article class="frame mx-auto max-w-3xl px-8 py-12 sm:px-12">
                <h1 class="font-gothic text-5xl font-extrabold text-wood-700">Impressum</h1>
                <p class="mt-2 text-sm text-wood-500 italic">Informationspflicht laut § 5 ECG, § 14 UGB, § 63 GewO und Offenlegungspflicht laut § 25 MedienG</p>

                <div class="legal mt-10 space-y-8 text-wood-900">
                    <section>
                        <h2>Diensteanbieter</h2>
                        <p>{{ legal.firmenname ?? gasthaus.owner }}</p>
                        <p>{{ gasthaus.name }}</p>
                        <p>{{ gasthaus.contact.street }}</p>
                        <p>{{ gasthaus.contact.zip }} {{ gasthaus.contact.city }}, Kärnten</p>
                        <p>{{ gasthaus.contact.country }}</p>
                    </section>

                    <section>
                        <h2>Kontakt</h2>
                        <p>E-Mail: <a :href="`mailto:${gasthaus.contact.email}`">{{ gasthaus.contact.email }}</a></p>
                        <p>Telefon: <a :href="`tel:${gasthaus.contact.phone_link}`">{{ gasthaus.contact.phone }}</a></p>
                    </section>

                    <section>
                        <h2>Rechtsform</h2>
                        <p v-if="legal.rechtsform">{{ legal.rechtsform }}</p>
                        <p v-else class="todo">[noch zu ergänzen]</p>
                    </section>

                    <section>
                        <h2>Tätigkeitsbereich bzw. Unternehmensgegenstand</h2>
                        <p v-if="legal.taetigkeit">{{ legal.taetigkeit }}</p>
                        <p v-else class="todo">[noch zu ergänzen]</p>
                    </section>

                    <section>
                        <h2>Kammer/Berufsverband – Zugehörigkeit</h2>
                        <p v-if="legal.kammer">{{ legal.kammer }}</p>
                        <p v-else class="todo">[noch zu ergänzen]</p>
                    </section>

                    <section>
                        <h2>Umsatzsteuer-Identifikationsnummer (UID)</h2>
                        <p v-if="legal.uid">{{ legal.uid }}</p>
                        <p v-else class="todo">[noch zu ergänzen]</p>
                    </section>

                    <section v-if="legal.gln">
                        <h2>GLN (Global Location Number)</h2>
                        <p>{{ legal.gln }}</p>
                    </section>

                    <section>
                        <h2>GISA-Zahl</h2>
                        <template v-if="legal.gisa?.length">
                            <p v-for="nr in legal.gisa" :key="nr">{{ nr }}</p>
                        </template>
                        <p v-else class="todo">[noch zu ergänzen]</p>
                    </section>

                    <section>
                        <h2>Aufsichtsbehörde gem. ECG (E-Commerce-Gesetz)</h2>
                        <p v-if="legal.behoerde">{{ legal.behoerde }}</p>
                        <p v-else class="todo">[noch zu ergänzen]</p>
                    </section>

                    <section>
                        <h2>Bildrechte</h2>
                        <p v-if="legal.bildrechte">{{ legal.bildrechte }}</p>
                        <p v-else class="todo">[noch zu ergänzen]</p>
                    </section>

                    <section>
                        <h2>Haftung für Inhalte</h2>
                        <p>Die Inhalte dieser Website wurden mit größtmöglicher Sorgfalt erstellt. Dennoch kann keine Gewähr für die Richtigkeit, Vollständigkeit oder Aktualität der bereitgestellten Informationen übernommen werden. Das gilt insbesondere für Speisekarte, Preise und Öffnungszeiten – Änderungen und Irrtümer vorbehalten.</p>
                        <p>Diese Website enthält Verlinkungen zu externen Diensten und Plattformen, etwa Google Maps. Für die Inhalte dieser externen Websites sind ausschließlich die jeweiligen Betreiber verantwortlich. Auf deren Inhalte und zukünftige Änderungen besteht kein Einfluss, weshalb hierfür keine Haftung übernommen wird.</p>
                    </section>

                    <section>
                        <h2>Haftung für Links</h2>
                        <p>Diese Website enthält Links zu externen Websites Dritter, auf deren Inhalte kein Einfluss besteht. Für diese Inhalte wird keine Haftung übernommen.</p>
                    </section>

                    <section>
                        <h2>Urheberrecht</h2>
                        <p>Die auf dieser Website erstellten Inhalte und Werke unterliegen dem Urheberrecht. Beiträge Dritter sind entsprechend gekennzeichnet.</p>
                    </section>

                    <section>
                        <h2>KI-generierte Inhalte</h2>
                        <p>Für die Erstellung und Optimierung von Inhalten, Texten, Bildern, Code sowie internen Arbeitsprozessen können auf dieser Website und im Unternehmen Technologien der Künstlichen Intelligenz (KI) eingesetzt werden.</p>
                        <p>Trotz sorgfältiger Prüfung aller veröffentlichten Inhalte kann nicht ausgeschlossen werden, dass durch KI-generierte oder KI-unterstützte Inhalte Fehler, Ungenauigkeiten oder unvollständige Informationen entstehen. Sämtliche Inhalte werden nach bestem Wissen bereitgestellt, jedoch ohne Gewähr für deren Richtigkeit, Vollständigkeit oder Aktualität.</p>
                        <p>Eine Haftung für Schäden, die direkt oder indirekt aus der Nutzung von KI-generierten oder KI-unterstützten Inhalten entstehen, ist – soweit gesetzlich zulässig – ausgeschlossen.</p>
                    </section>
                </div>
            </article>
        </section>
    </SiteLayout>
</template>

<style scoped>
@reference '../../../css/app.css';

.legal h2 {
    @apply mb-2 font-caps text-xl text-wood-700;
}
.legal section > p + p {
    @apply mt-2;
}
.legal a {
    @apply underline decoration-gold-500 underline-offset-2 hover:text-wine-600;
}
.todo {
    @apply inline-block rounded border-2 border-dashed border-wine-500/50 bg-wine-500/5 px-2 py-0.5 text-wine-600 italic;
}
</style>
