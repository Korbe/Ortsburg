import { usePage } from '@inertiajs/vue3';
import { onMounted, onUnmounted } from 'vue';

const SECTIONS = ['speisekarte', 'specials', 'raeume', 'reservieren', 'besuch'];

/** Ordnet einen Klick einem Namen aus config/statistik.php zu. */
const clickTarget = (el) => {
    if (el.dataset.stat) return el.dataset.stat;
    const href = el.getAttribute('href') ?? '';
    if (href.startsWith('tel:')) return 'telefon';
    if (href.startsWith('mailto:')) return 'email';
    if (href.includes('google.com/maps')) return 'route';
    const id = href.match(/^\/?#(.+)$/)?.[1];
    return SECTIONS.includes(id) ? id : null;
};

/**
 * Meldet angesehene Abschnitte und Klicks an den eigenen Server.
 * Speichert nichts im Browser und schickt keine Cookies mit.
 */
export function useStats() {
    const page = usePage();
    const timers = new Map();
    let observer;

    const enabled = () => !page.props.auth?.user && !navigator.globalPrivacyControl && navigator.doNotTrack !== '1';

    const send = (type, target) => {
        if (!enabled()) return;
        fetch('/statistik', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
            body: JSON.stringify({ type, target }),
            credentials: 'omit',
            keepalive: true, // auch wenn der Klick die Seite verlässt
        }).catch(() => {});
    };

    const onClick = (event) => {
        const el = event.target.closest?.('a, [data-stat]');
        const target = el && clickTarget(el);
        if (target) send('click', target);
    };

    onMounted(() => {
        document.addEventListener('click', onClick, true);

        if (!('IntersectionObserver' in window)) return;
        // Ein Abschnitt gilt als angesehen, wenn er 1,5 Sekunden in der Bildschirmmitte war
        observer = new IntersectionObserver(
            (entries) => {
                for (const { target, isIntersecting } of entries) {
                    clearTimeout(timers.get(target.id));
                    if (!isIntersecting) continue;
                    timers.set(
                        target.id,
                        setTimeout(() => {
                            observer.unobserve(target);
                            send('section', target.id);
                        }, 1500),
                    );
                }
            },
            { rootMargin: '-45% 0px -45% 0px' },
        );
        SECTIONS.forEach((id) => {
            const el = document.getElementById(id);
            if (el) observer.observe(el);
        });
    });

    onUnmounted(() => {
        document.removeEventListener('click', onClick, true);
        observer?.disconnect();
        timers.forEach(clearTimeout);
    });
}
