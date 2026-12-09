import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';

Alpine.data('siteNavigation', () => ({
    init() {
        this.mobile = window.matchMedia('(max-width: 900px)');
        this.sync = () => { this.$el.open = !this.mobile.matches; };
        this.sync();
        this.mobile.addEventListener('change', this.sync);
    },
    destroy() {
        this.mobile.removeEventListener('change', this.sync);
    },
    follow(event) {
        if (this.mobile.matches && event.target.closest('a')) this.$el.open = false;
    },
    escape(event) {
        const dropdown = event.target.closest('.nav-dropdown[open]');
        if (dropdown) {
            dropdown.open = false;
            dropdown.querySelector('summary').focus();
        } else if (this.mobile.matches && this.$el.open) {
            this.$el.open = false;
            this.$el.querySelector('summary').focus();
        }
    },
}));

Alpine.store('theme', {
    dark: document.documentElement.dataset.theme === 'dark',
    toggle() {
        const theme = this.dark ? 'light' : 'dark';
        this.dark = theme === 'dark';
        document.documentElement.dataset.theme = theme;
        try { localStorage.setItem('psa-theme', theme); } catch {}
    },
});

Alpine.data('posterViewer', () => ({
    src: '',
    alt: '',
    opener: null,
    open(event) {
        this.opener = event.currentTarget;
        this.src = this.opener.href;
        this.alt = this.opener.dataset.posterAlt;
        this.$nextTick(() => this.$refs.dialog.showModal());
    },
    restoreFocus() {
        this.opener?.focus();
        this.src = '';
    },
}));

Livewire.start();

const hero = document.querySelector('.cinematic-hero');
if (hero) {
    import('./cinematic-hero.js').then(({ initCinematicHero }) => initCinematicHero(hero)).catch(() => {
        // The poster and content remain available if animation cannot load.
    });
}

if (document.querySelector('[data-home-reveal]')) {
    import('./home-motion.js').then(({ initHomeMotion }) => initHomeMotion()).catch(() => {
        // Content remains visible without the optional motion.
    });
}
