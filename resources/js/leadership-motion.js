import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initLeadershipMotion() {
    const media = gsap.matchMedia();

    media.add({
        motion: '(prefers-reduced-motion: no-preference)',
        desktop: '(min-width: 768px)',
    }, ({ conditions }) => {
        if (!conditions.motion) return;

        const entrance = (trigger) => ({
            trigger,
            start: 'top 88%',
            toggleActions: 'play none none reverse',
        });

        gsap.utils.toArray('[data-leadership-motion] [data-leadership-heading]').forEach((heading) => {
            gsap.from(heading, {
                y: 24,
                opacity: 0.7,
                duration: 0.7,
                ease: 'power3.out',
                scrollTrigger: entrance(heading),
            });
        });

        gsap.utils.toArray('[data-leadership-motion] [data-leadership-stagger]').forEach((list) => {
            gsap.from(list.children, {
                y: 16,
                opacity: 0.7,
                duration: 0.6,
                stagger: 0.08,
                ease: 'power3.out',
                scrollTrigger: entrance(list),
            });
        });
    });

    window.addEventListener('pagehide', (event) => {
        if (!event.persisted) media.revert();
    }, { once: true });
}
