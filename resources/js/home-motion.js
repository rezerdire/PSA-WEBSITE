import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initHomeMotion() {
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

        gsap.utils.toArray('[data-home-editorial]').forEach((section) => {
            gsap.timeline({ scrollTrigger: entrance(section), defaults: { ease: 'power3.out' } })
                .from(section.querySelectorAll('[data-home-line]'), {
                    yPercent: 40, opacity: 0.65, duration: 0.8, stagger: 0.12,
                })
                .from(section.querySelectorAll('[data-home-copy]'), {
                    y: 20, opacity: 0.7, duration: 0.65, stagger: 0.1,
                }, '-=0.5');
        });

        gsap.utils.toArray('[data-home-reveal]').forEach((element) => {
            const direction = element.dataset.homeReveal;
            gsap.from(element, {
                x: conditions.desktop ? (direction === 'left' ? -28 : direction === 'right' ? 28 : 0) : 0,
                y: direction ? 12 : 24,
                opacity: 0.7,
                duration: 0.7,
                ease: 'power3.out',
                scrollTrigger: entrance(element),
            });
        });

        gsap.utils.toArray('[data-home-stagger]').forEach((list) => {
            gsap.from(list.children, {
                y: 16, opacity: 0.7, duration: 0.6, stagger: 0.08, ease: 'power3.out',
                scrollTrigger: entrance(list),
            });
        });

        gsap.utils.toArray('[data-home-grid]').forEach((grid) => {
            if (conditions.desktop) {
                gsap.from(grid.children, {
                    x: (index) => index === 0 ? -22 : 22,
                    y: 16, opacity: 0.7, duration: 0.7, stagger: 0.1, ease: 'power3.out',
                    scrollTrigger: entrance(grid),
                });
            } else {
                gsap.utils.toArray(grid.children).forEach((item) => {
                    gsap.from(item, {
                        y: 22, opacity: 0.7, duration: 0.65, ease: 'power3.out',
                        scrollTrigger: entrance(item),
                    });
                });
            }
        });

        gsap.utils.toArray('[data-home-image]').forEach((frame) => {
            gsap.fromTo(frame, { clipPath: 'inset(0 0 15% 0 round 1.5rem)' }, {
                clipPath: 'inset(0 0 0% 0 round 1.5rem)',
                duration: 0.85,
                ease: 'power3.out',
                scrollTrigger: entrance(frame),
            });
            const image = frame.querySelector('img');
            if (image) {
                gsap.fromTo(image, { scale: 1.08, yPercent: 2 }, {
                    scale: 1.02,
                    yPercent: -2,
                    ease: 'none',
                    scrollTrigger: { trigger: frame, start: 'top bottom', end: 'bottom top', scrub: 0.5 },
                });
            }
        });
    });
    window.addEventListener('pagehide', (event) => {
        if (!event.persisted) media.revert();
    }, { once: true });
}
