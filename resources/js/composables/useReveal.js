import { onMounted, onUnmounted } from 'vue';

/** Blendet alle `.reveal`-Elemente sanft ein, sobald sie in den Viewport scrollen. */
export function useReveal() {
    let observer;

    onMounted(() => {
        const els = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window)) {
            els.forEach((el) => el.classList.add('is-visible'));
            return;
        }
        observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { rootMargin: '0px 0px -8% 0px', threshold: 0.08 },
        );
        els.forEach((el) => observer.observe(el));
    });

    onUnmounted(() => observer?.disconnect());
}
