import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initCinematicHero(hero) {
    const video = hero.querySelector('.cinematic-video');
    const stages = [...hero.querySelectorAll('.cinematic-stage')];
    const media = gsap.matchMedia();
    let disposed = false;
    let failed = false;
    let targetTime = 0;
    let timeline;
    let seekTimer;

    function watchSeek() {
        if (seekTimer) return;
        seekTimer = setTimeout(() => {
            seekTimer = undefined;
            if (video.seeking || Math.abs(video.currentTime - targetTime) > 0.15) onError();
        }, 3000);
    }
    function seek() {
        if (failed || !Number.isFinite(video.duration) || video.duration <= 0) return;
        if (video.seeking) {
            watchSeek();
            return;
        }
        const target = Math.min(video.duration - 0.04, Math.max(0, targetTime));
        if (Math.abs(video.currentTime - target) <= 0.015) return;
        video.currentTime = target;
        watchSeek();
    }
    function onSeeked() {
        clearTimeout(seekTimer);
        seekTimer = undefined;
        seek();
    }
    function setStage(active) {
        stages.forEach((stage, index) => {
            const hidden = index !== active;
            stage.inert = hidden;
            if (hidden) stage.setAttribute('aria-hidden', 'true');
            else stage.removeAttribute('aria-hidden');
        });
    }
    function restore() {
        hero.classList.remove('is-enhanced');
        stages.forEach((stage) => {
            stage.inert = false;
            stage.removeAttribute('aria-hidden');
        });
        gsap.set(stages, { clearProps: 'all' });
    }
    function onError() {
        failed = true;
        clearTimeout(seekTimer);
        seekTimer = undefined;
        hero.classList.add('is-fallback');
        media.revert();
        restore();
    }
    function setup() {
        if (disposed || !Number.isFinite(video.duration) || video.duration <= 0) return;
        media.add('(prefers-reduced-motion: no-preference)', () => {
            hero.classList.add('is-enhanced');
            gsap.set(stages[1], { autoAlpha: 0, y: 18 });
            gsap.set(stages[2], { autoAlpha: 0, y: 18 });
            setStage(0);
            timeline = gsap.timeline({
                scrollTrigger: {
                    trigger: hero,
                    start: 'clamp(top top)',
                    end: () => `+=${window.innerHeight * (window.matchMedia('(max-width: 600px)').matches ? 1.2 : 2)}`,
                    pin: true,
                    scrub: 0.35,
                    refreshPriority: 1,
                    invalidateOnRefresh: true,
                },
                onUpdate() {
                    const progress = timeline.progress();
                    targetTime = progress * video.duration;
                    seek();
                    setStage(progress < 0.3 ? 0 : progress < 0.65 ? 1 : 2);
                },
            });
            timeline.to(stages[0], { autoAlpha: 0, y: -18, duration: 0.08 }, 0.22)
                .to(stages[1], { autoAlpha: 1, y: 0, duration: 0.08 }, 0.3)
                .to(stages[1], { autoAlpha: 0, y: -18, duration: 0.08 }, 0.57)
                .to(stages[2], { autoAlpha: 1, y: 0, duration: 0.08 }, 0.65)
                .to({}, { duration: 0.27 }, 0.73);
            ScrollTrigger.refresh();
            return () => {
                timeline = null;
                video.pause();
                targetTime = 0;
                seek();
                restore();
            };
        });
    }
    video.addEventListener('seeked', onSeeked);
    video.addEventListener('error', onError);
    video.addEventListener('loadedmetadata', setup, { once: true });
    if (video.readyState >= 1) {
        video.removeEventListener('loadedmetadata', setup);
        setup();
    }
    window.addEventListener('pagehide', (event) => {
        if (event.persisted) return;
        disposed = true;
        media.revert();
        clearTimeout(seekTimer);
        video.removeEventListener('seeked', onSeeked);
        video.removeEventListener('error', onError);
        video.removeEventListener('loadedmetadata', setup);
    }, { once: true });
}
