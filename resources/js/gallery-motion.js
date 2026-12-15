import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initGalleryMotion() {
    const media = gsap.matchMedia();

    media.add('(prefers-reduced-motion: no-preference)', () => {
        gsap.utils.toArray('[data-gallery-reveal]').forEach((element) => {
            gsap.from(element, {
                y: 18,
                opacity: 0.7,
                duration: 0.65,
                ease: 'power3.out',
                scrollTrigger: {
                    trigger: element,
                    start: 'top 90%',
                    toggleActions: 'play none none reverse',
                },
            });
        });
    });

    window.addEventListener('pagehide', (event) => {
        if (!event.persisted) media.revert();
    }, { once: true });
}
