import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export function initCinematicHero(hero) {
    const video = hero.querySelector('.cinematic-video');
    const toggle = hero.querySelector('[data-cinematic-toggle]');
    const toggleLabel = toggle?.querySelector('[data-cinematic-toggle-label]');
    const pauseIcon = toggle?.querySelector('[data-cinematic-pause]');
    const playIcon = toggle?.querySelector('[data-cinematic-play]');
    const stages = [...hero.querySelectorAll('.cinematic-stage')];
    const media = gsap.matchMedia();
    let disposed = false;
    let failed = false;
    let timeline;
    let activeStage = -1;

    function updateVideoControl(paused) {
        if (!toggle) return;

        toggle.dataset.paused = paused ? 'true' : 'false';
        toggle.setAttribute('aria-label', paused ? 'Play ambient video' : 'Pause ambient video');
        toggle.setAttribute('aria-pressed', String(paused));
        toggleLabel.textContent = paused ? 'Play video' : 'Pause video';
        pauseIcon.classList.toggle('hidden', paused);
        playIcon.classList.toggle('hidden', !paused);
    }

    function setStage(active) {
        if (activeStage === active) return;

        activeStage = active;
        stages.forEach((stage, index) => {
            const hidden = index !== active;
            stage.inert = hidden;
            if (hidden) stage.setAttribute('aria-hidden', 'true');
            else stage.removeAttribute('aria-hidden');
        });
    }

    function restore() {
        hero.classList.remove('is-enhanced');
        activeStage = -1;
        stages.forEach((stage) => {
            stage.inert = false;
            stage.removeAttribute('aria-hidden');
        });
        gsap.set(stages, { clearProps: 'all' });
    }

    function onError() {
        failed = true;
        hero.classList.add('is-fallback');
        media.revert();
        video.pause();
        toggle.hidden = true;
        restore();
    }

    function toggleVideo() {
        if (video.paused) {
            video.play().catch(() => onError());
            return;
        }

        video.pause();
    }

    function setup() {
        if (disposed || !Number.isFinite(video.duration) || video.duration <= 0) return;

        video.addEventListener('play', () => updateVideoControl(false));
        video.addEventListener('pause', () => updateVideoControl(true));
        toggle?.addEventListener('click', toggleVideo);
        updateVideoControl(video.paused);
        video.play().catch(() => onError());

        media.add('(prefers-reduced-motion: no-preference)', () => {
            if (failed) return;

            hero.classList.add('is-enhanced');
            gsap.set(stages.slice(1), { autoAlpha: 0, y: 18 });
            setStage(0);
            timeline = gsap.timeline({
                scrollTrigger: {
                    trigger: hero,
                    start: 'clamp(top top)',
                    end: () => `+=${window.innerHeight * (window.matchMedia('(max-width: 600px)').matches ? 1.2 : 2)}`,
                    pin: true,
                    scrub: window.matchMedia('(max-width: 600px)').matches ? true : 0.55,
                    refreshPriority: 1,
                    invalidateOnRefresh: true,
                },
                onUpdate() {
                    setStage(timeline.progress() < 0.45 ? 0 : 1);
                },
            });
            timeline.to(stages[0], { autoAlpha: 0, y: -18, duration: 0.16 }, 0.34)
                .to(stages[1], { autoAlpha: 1, y: 0, duration: 0.16 }, 0.43)
                .to({}, { duration: 0.57 }, 0.53);
            ScrollTrigger.refresh();

            return () => {
                timeline = null;
                video.pause();
                restore();
            };
        });
    }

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
        video.removeEventListener('error', onError);
        video.removeEventListener('loadedmetadata', setup);
        toggle?.removeEventListener('click', toggleVideo);
    }, { once: true });
}
