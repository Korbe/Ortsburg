import { computed, onMounted, onUnmounted, ref } from 'vue';
import { DAY_NAMES, formatHour } from '../lib/format';

const TZ = 'Europe/Vienna';
const WEEKDAYS = { Mon: 1, Tue: 2, Wed: 3, Thu: 4, Fri: 5, Sat: 6, Sun: 7 };

/** Aktueller Wochentag (1–7) und Minuten seit Mitternacht in Österreich. */
function nowInVienna() {
    const parts = Object.fromEntries(
        new Intl.DateTimeFormat('en-GB', { timeZone: TZ, weekday: 'short', hour: '2-digit', minute: '2-digit', hourCycle: 'h23' })
            .formatToParts(new Date())
            .map((p) => [p.type, p.value]),
    );
    return { day: WEEKDAYS[parts.weekday], minutes: Number(parts.hour) * 60 + Number(parts.minute) };
}

const toMinutes = (hhmm) => {
    const [h, m] = hhmm.split(':').map(Number);
    return h * 60 + m;
};

/**
 * @param {Record<string, [string, string]>} openingHours ISO-Wochentag => [von, bis]
 */
export function useOpenStatus(openingHours) {
    const now = ref(nowInVienna());
    let timer;
    onMounted(() => (timer = setInterval(() => (now.value = nowInVienna()), 30_000)));
    onUnmounted(() => clearInterval(timer));

    const today = computed(() => now.value.day);

    const status = computed(() => {
        const { day, minutes } = now.value;
        const hours = openingHours[day];

        if (hours && minutes >= toMinutes(hours[0]) && minutes < toMinutes(hours[1])) {
            return { open: true, label: `Jetzt geöffnet · bis ${formatHour(hours[1])} Uhr` };
        }

        // nächste Öffnung suchen (heute später oder an einem der nächsten Tage)
        for (let offset = 0; offset < 8; offset++) {
            const d = ((day - 1 + offset) % 7) + 1;
            const h = openingHours[d];
            if (!h || (offset === 0 && minutes >= toMinutes(h[0]))) continue;
            const when = offset === 0 ? 'heute' : offset === 1 ? 'morgen' : `am ${DAY_NAMES[d]}`;
            return { open: false, label: `Geschlossen · wieder ${when} ab ${formatHour(h[0])} Uhr` };
        }

        return { open: false, label: 'Derzeit geschlossen' };
    });

    return { status, today };
}
