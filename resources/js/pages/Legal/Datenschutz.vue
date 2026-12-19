<script setup>
import { Head } from '@inertiajs/vue3';
import SiteLayout from '../../layouts/SiteLayout.vue';

defineProps({ gasthaus: { type: Object, required: true } });

// Namen und Laufzeiten müssen zu config/session.php (APP_NAME, SESSION_LIFETIME) passen.
const cookies = [
    {
        name: 'gasthaus-ortsburg-session',
        purpose: 'Ordnet Ihre Seitenaufrufe einer Sitzung zu, damit Formulare und Rückmeldungen funktionieren.',
        duration: '2 Stunden ab dem letzten Seitenaufruf',
    },
    {
        name: 'XSRF-TOKEN',
        purpose: 'Schützt Formulare wie die Online-Reservierung vor gefälschten Anfragen.',
        duration: '2 Stunden ab dem letzten Seitenaufruf',
    },
    {
        name: 'remember_web_…',
        purpose: 'Hält Mitarbeiter des Gasthauses im internen Bereich angemeldet. Wird nur beim Login mit „Angemeldet bleiben“ gesetzt, nicht bei Gästen.',
        duration: 'bis zu 400 Tage oder bis zur Abmeldung',
    },
];
</script>

<template>
    <Head title="Datenschutz" />
    <SiteLayout :contact="gasthaus.contact" solid-header>
        <section class="paper py-32">
            <article class="frame mx-auto max-w-3xl space-y-5 px-8 py-12 text-wood-900 sm:px-12">
                <h1 class="font-gothic text-5xl font-extrabold text-wood-700">Datenschutz</h1>
                <h2 class="font-caps text-2xl text-wood-700">Verantwortlicher</h2>
                <p>{{ gasthaus.name }}, {{ gasthaus.owner }}, {{ gasthaus.contact.street }}, {{ gasthaus.contact.zip }} {{ gasthaus.contact.city }} · {{ gasthaus.contact.email }}</p>
                <h2 id="cookies" class="scroll-mt-28 font-caps text-2xl text-wood-700">Cookies</h2>
                <p>
                    Diese Website verwendet <strong>keine Analyse- oder Werbe-Cookies</strong>. Schriftarten werden lokal von unserem Server geladen,
                    es werden keine Daten an Google Fonts o. Ä. übertragen. Wir setzen ausschließlich technisch notwendige Cookies ein:
                </p>
                <dl class="divide-y divide-parchment-300 border-y border-parchment-300">
                    <div v-for="cookie in cookies" :key="cookie.name" class="py-4">
                        <dt class="font-bold break-words">{{ cookie.name }}</dt>
                        <dd>{{ cookie.purpose }}</dd>
                        <dd class="text-wood-600"><strong>Speicherdauer:</strong> {{ cookie.duration }}</dd>
                    </div>
                </dl>
                <p>
                    Zu jeder Sitzung speichern wir auf unserem Server außerdem IP-Adresse, Browserkennung und den Zeitpunkt der letzten Aktivität.
                    Abgelaufene Sitzungen werden regelmäßig automatisch gelöscht. Im Sitzungsspeicher Ihres Browsers (sessionStorage) können zusätzlich
                    technische Daten zur Seitennavigation abgelegt werden; sie werden beim Schließen des Tabs entfernt.
                </p>
                <p>
                    <strong>Rechtsgrundlage:</strong> Für technisch notwendige Cookies ist keine Einwilligung erforderlich (§ 165 Abs. 3 TKG 2021).
                    Die damit verbundene Verarbeitung erfolgt aufgrund unseres berechtigten Interesses an einem sicheren und funktionierenden
                    Betrieb der Website (Art. 6 Abs. 1 lit. f DSGVO). Sie können Cookies in Ihrem Browser jederzeit löschen oder blockieren;
                    die Online-Reservierung funktioniert dann möglicherweise nicht mehr.
                </p>
                <h2 id="statistik" class="scroll-mt-28 font-caps text-2xl text-wood-700">Besucherstatistik</h2>
                <p>
                    Um zu sehen, wie unsere Website genutzt wird, führen wir eine eigene Statistik auf unserem Server.
                    Wir verwenden dafür <strong>keine Cookies, keine fremden Analysedienste</strong> und speichern nichts auf Ihrem Gerät.
                    Ausgewertet wird nur, was Ihr Browser bei einer Anfrage mitschickt, sowie welche Bereiche Sie ansehen und anklicken:
                </p>
                <ul class="list-disc space-y-1 pl-6">
                    <li>aufgerufene Seiten, angesehene Abschnitte der Startseite und Klicks auf bestimmte Schaltflächen und Links (z. B. Telefonnummer, Route, Speisekarte)</li>
                    <li>Datum und Uhrzeit, gerundet auf die volle Stunde</li>
                    <li>Domain der Website, von der Sie zu uns gekommen sind</li>
                    <li>Geräteart, Browser, Betriebssystem und eingestellte Sprache</li>
                    <li>eine Tageskennung, um Aufrufe desselben Tages zusammenzufassen</li>
                </ul>
                <p>
                    <strong>Tageskennung:</strong> Sie wird aus IP-Adresse, Browserkennung und einem zufälligen Schlüssel berechnet. IP-Adresse und vollständige
                    Browserkennung werden in der Statistik nicht gespeichert. Der Schlüssel gilt nur bis Mitternacht und wird danach verworfen.
                    Ein Wiedererkennen über mehrere Tage ist damit nicht möglich. Wir führen die Statistik nicht mit Reservierungen
                    oder anderen Daten zusammen und geben sie nicht weiter.
                </p>
                <p>
                    <strong>Rechtsgrundlage und Speicherdauer:</strong> Die Verarbeitung erfolgt aufgrund unseres berechtigten Interesses an der Verbesserung
                    unseres Angebots (Art. 6 Abs. 1 lit. f DSGVO). Die Einträge werden nach 12 Monaten gelöscht.
                </p>
                <p>
                    <strong>Widerspruch:</strong> Sie können der Erfassung jederzeit widersprechen, indem Sie in Ihrem Browser „Do Not Track“ oder
                    „Global Privacy Control“ aktivieren. Ihr Besuch wird dann nicht gezählt.
                </p>
                <h2 class="font-caps text-2xl text-wood-700">Server-Logfiles</h2>
                <p>Beim Aufruf der Website speichert der Webserver automatisch technische Zugriffsdaten (IP-Adresse, Zeitpunkt, aufgerufene Seite, Browser) zur Gewährleistung der Sicherheit (Art. 6 Abs. 1 lit. f DSGVO).</p>
                <h2 class="font-caps text-2xl text-wood-700">Kontaktaufnahme</h2>
                <p>Wenn Sie uns per E-Mail oder Telefon kontaktieren, verarbeiten wir Ihre Angaben ausschließlich zur Bearbeitung Ihrer Anfrage bzw. Reservierung.</p>
                <h2 id="reservierung" class="scroll-mt-28 font-caps text-2xl text-wood-700">Online-Tischreservierung</h2>
                <p>
                    Wenn Sie über das Reservierungsformular auf dieser Website einen Tisch anfragen, verarbeiten wir folgende Daten:
                </p>
                <ul class="list-disc space-y-1 pl-6">
                    <li>gewünschtes Datum, Uhrzeit und Anzahl der Personen</li>
                    <li>Name, E-Mail-Adresse und Telefonnummer</li>
                    <li>freiwillig: Ihre Nachricht an uns (z. B. Anlass, Kinderstuhl, Unverträglichkeiten)</li>
                </ul>
                <p>
                    <strong>Zweck:</strong> Wir verwenden diese Angaben ausschließlich, um Ihre Reservierung zu bearbeiten, Ihnen einen Tisch freizuhalten
                    und Sie bei Rückfragen, zur Bestätigung oder bei Änderungen per E-Mail oder Telefon zu kontaktieren.
                    Zur Organisation können wir interne Notizen zu Ihrer Reservierung hinterlegen.
                </p>
                <p>
                    <strong>Rechtsgrundlage:</strong> Die Verarbeitung ist zur Durchführung vorvertraglicher Maßnahmen auf Ihre Anfrage erforderlich
                    (Art. 6 Abs. 1 lit. b DSGVO). Geben Sie in Ihrer Nachricht freiwillig Gesundheitsdaten an (z. B. Allergien oder Unverträglichkeiten),
                    verarbeiten wir diese nur auf Grundlage Ihrer ausdrücklichen Einwilligung (Art. 9 Abs. 2 lit. a DSGVO), um darauf eingehen zu können.
                    Diese Einwilligung können Sie jederzeit widerrufen.
                </p>
                <p>
                    <strong>Empfänger:</strong> Ihre Daten werden nicht an Dritte weitergegeben, nicht für Werbung verwendet und nicht verkauft.
                    Zugriff haben ausschließlich der Inhaber und berechtigte Mitarbeiter des Gasthauses. Die Daten werden auf dem Server unseres
                    Webhosting-Anbieters innerhalb der EU gespeichert, der als Auftragsverarbeiter für uns tätig ist.
                </p>
                <p>
                    <strong>Speicherdauer:</strong> Wir speichern Ihre Reservierungsdaten nur so lange, wie es für die Abwicklung erforderlich ist,
                    und löschen sie spätestens 6 Monate nach dem Reservierungstermin, sofern keine gesetzlichen Aufbewahrungspflichten entgegenstehen.
                </p>
                <p>
                    <strong>Schutz vor Missbrauch:</strong> Um automatisierte Spam-Anfragen abzuwehren, begrenzen wir die Anzahl der Anfragen pro
                    IP-Adresse kurzfristig (berechtigtes Interesse, Art. 6 Abs. 1 lit. f DSGVO). Dafür werden keine Daten dauerhaft gespeichert.
                </p>
                <p>
                    Ohne Name und Kontaktdaten können wir Ihre Reservierung leider nicht bearbeiten – Sie können aber jederzeit auch telefonisch reservieren.
                </p>
                <h2 class="font-caps text-2xl text-wood-700">Google Maps</h2>
                <p>Der Link „Route planen“ führt zu Google Maps. Erst beim Klick werden Daten an Google übermittelt.</p>
                <h2 class="font-caps text-2xl text-wood-700">Ihre Rechte</h2>
                <p>Ihnen stehen die Rechte auf Auskunft, Berichtigung, Löschung, Einschränkung, Datenübertragbarkeit und Widerspruch zu. Beschwerden richten Sie an die Österreichische Datenschutzbehörde (www.dsb.gv.at).</p>
            </article>
        </section>
    </SiteLayout>
</template>
