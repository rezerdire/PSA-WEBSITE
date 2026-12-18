import { Livewire, Alpine } from '../../vendor/livewire/livewire/dist/livewire.esm';
import Cropper from 'cropperjs';
import 'cropperjs/dist/cropper.css';

document.documentElement.classList.add('js');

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
    toggleMobile(event) {
        if (this.mobile.matches) {
            event.preventDefault();
            this.$store.mobileMenu.toggle(event.currentTarget);
        }
    },
    follow(event) {
        if (this.mobile.matches && event.target.closest('a')) this.$el.open = false;
    },
    openOnHover(event) {
        if (!this.mobile.matches && event.pointerType === 'mouse') event.currentTarget.open = true;
    },
    closeOnLeave(event) {
        const dropdown = event.currentTarget;
        if (!this.mobile.matches && event.pointerType === 'mouse' && !dropdown.contains(document.activeElement)) dropdown.open = false;
    },
    closeOnBlur(event) {
        const dropdown = event.currentTarget;
        if (!this.mobile.matches && !dropdown.contains(event.relatedTarget) && !dropdown.matches(':hover')) dropdown.open = false;
    },
    escape(event) {
        const dropdown = event.target.closest('.nav-dropdown[open]') || this.$el.querySelector('.nav-dropdown[open]:hover');
        if (dropdown) {
            dropdown.open = false;
            if (dropdown.contains(event.target)) dropdown.querySelector('summary').focus();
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

Alpine.store('mobileMenu', {
    open: false,
    opener: null,
    activeGroup: null,
    toggle(opener) {
        if (this.open) {
            this.close();
            return;
        }

        this.opener = opener;
        this.open = true;
    },
    close() {
        this.open = false;
        this.activeGroup = null;
    },
    toggleGroup(group) {
        this.activeGroup = this.activeGroup === group ? null : group;
    },
});

Alpine.data('mobileNavigation', () => ({
    init() {
        this.$watch('$store.mobileMenu.open', (open) => {
            document.body.classList.toggle('overflow-hidden', open);

            if (open) {
                this.$nextTick(() => this.$refs.close?.focus());
            } else {
                this.$nextTick(() => this.$store.mobileMenu.opener?.focus());
            }
        });

        this.sync = () => {
            if (window.matchMedia('(min-width: 901px)').matches) this.$store.mobileMenu.close();
        };
        window.addEventListener('resize', this.sync);
    },
    destroy() {
        document.body.classList.remove('overflow-hidden');
        window.removeEventListener('resize', this.sync);
    },
    focusables() {
        return [...this.$el.querySelectorAll('a[href], button:not([disabled])')].filter((element) => element.offsetParent !== null);
    },
    trapFocus(event) {
        const focusable = this.focusables();
        const first = focusable[0];
        const last = focusable[focusable.length - 1];

        if (!first || !last) return;
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    },
}));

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

Alpine.data('leadershipProfiles', () => ({
    selected: null,
    opener: null,
    closing: false,
    closeTimer: null,
    profileSections: [
        { key: 'education_and_training', label: 'Education and training' },
        { key: 'professional_experience', label: 'Professional experience' },
        { key: 'certifications', label: 'Certifications' },
        { key: 'awards', label: 'Awards and achievements' },
        { key: 'publications', label: 'Research and publications' },
        { key: 'memberships', label: 'Professional memberships' },
    ],
    init() {
        const dialog = this.$refs.dialog;

        if (!dialog) return;

        dialog.addEventListener('cancel', (event) => {
            event.preventDefault();
            this.close();
        });
    },
    sectionItems(key) {
        return this.selected?.sections?.[key] ?? [];
    },
    formatYears(item) {
        if (item.start_year && item.end_year && item.start_year !== item.end_year) {
            return `${item.start_year}–${item.end_year}`;
        }

        return item.start_year || item.end_year || '';
    },
    formatItem(item, sectionKey) {
        const years = this.formatYears(item);
        const values = {
            education_and_training: [item.degree, item.field, item.institution, years],
            professional_experience: [item.title, item.organization, years],
            certifications: [item.name, item.issuer, item.year],
            awards: [item.name, item.issuer, item.year],
            publications: [item.title, item.venue, item.year],
            memberships: [item.organization, item.role, item.year],
        };

        return (values[sectionKey] ?? [])
            .filter(Boolean)
            .join(' · ');
    },
    open(opener, officer) {
        clearTimeout(this.closeTimer);
        this.opener = opener;
        this.selected = officer;
        this.closing = false;
        this.$nextTick(() => {
            this.$refs.dialog.showModal();
            this.$refs.closeButton.focus();
        });
    },
    close() {
        if (this.closing) return;
        this.closing = true;
        this.closeTimer = setTimeout(() => {
            this.$refs.dialog.close();
            this.restoreFocus();
        }, window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 180);
    },
    restoreFocus() {
        this.opener?.focus();
        this.selected = null;
        this.opener = null;
        this.closing = false;
    },
}));

Alpine.data('memberPhotoCropper', () => ({
    sourceUrl: '',
    previewUrl: '',
    committedFile: null,
    committedPreviewUrl: '',
    cropper: null,
    modalOpen: false,
    cropperReady: false,
    imageError: false,
    processing: false,
    zoom: 1,
    rotation: 0,

    choose(event) {
        const file = event.target.files?.[0];
        if (! file) return;

        this.cropper?.destroy();
        this.cropper = null;
        this.cropperReady = false;
        this.imageError = false;
        this.setPrepared(false);
        this.releaseSource();
        this.sourceUrl = URL.createObjectURL(file);
        this.modalOpen = true;
        document.body.classList.add('overflow-hidden');
        this.$nextTick(() => {
            this.mountCropper();
            this.$refs.closeButton?.focus();
        });
    },

    mountCropper() {
        const image = this.$refs.cropImage;
        if (! image) return;

        const initialize = () => {
            if (this.cropper || ! image.naturalWidth) return;

            this.cropper = new Cropper(image, {
            aspectRatio: 1,
            viewMode: 1,
            dragMode: 'move',
            autoCropArea: 0.82,
            responsive: true,
            restore: false,
            background: false,
            guides: false,
            center: true,
            highlight: false,
            cropBoxMovable: false,
            cropBoxResizable: false,
            toggleDragModeOnDblclick: false,
            zoomOnWheel: true,
            wheelZoomRatio: 0.08,
            zoomOnTouch: true,
            rotatable: true,
            zoom: (event) => {
                const ratio = event.detail?.ratio;
                if (typeof ratio === 'number') this.zoom = Math.max(1, Math.min(3, ratio));
            },
                ready: () => {
                    this.cropperReady = true;
                    this.zoom = 1;
                    this.rotation = 0;
                },
            });
        };

        if (image.complete && image.naturalWidth) {
            initialize();
        } else {
            image.addEventListener('load', initialize, { once: true });
        }
    },

    replacePhoto() {
        this.$refs.picker?.click();
    },

    resetCrop() {
        this.cropper?.reset();
        this.zoom = 1;
        this.rotation = 0;
    },

    zoomTo(value) {
        this.zoom = Math.max(1, Math.min(3, Number(value)));
        this.cropper?.zoomTo(this.zoom);
    },

    zoomBy(delta) {
        this.zoomTo(this.zoom + delta);
    },

    rotateBy(degrees) {
        this.rotation = Math.max(-180, Math.min(180, this.rotation + degrees));
        this.cropper?.rotate(degrees);
    },

    setRotation(value) {
        const next = Number(value);
        this.cropper?.rotateTo(next);
        this.rotation = next;
    },

    confirmCrop() {
        if (! this.cropper || this.processing) return;

        this.processing = true;
        this.cropper.getCroppedCanvas({
            width: 1024,
            height: 1024,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
            fillColor: getComputedStyle(document.documentElement).getPropertyValue('--page').trim() || '#f5f8fc',
        }).toBlob((blob) => {
            if (! blob) {
                this.processing = false;
                return;
            }

            const file = new File([blob], 'profile-photo.jpg', { type: 'image/jpeg', lastModified: Date.now() });
            this.committedFile = file;
            if (this.committedPreviewUrl) URL.revokeObjectURL(this.committedPreviewUrl);
            this.committedPreviewUrl = URL.createObjectURL(blob);
            this.previewUrl = this.committedPreviewUrl;
            this.setFile(file);
            this.setPrepared(true);
            this.closeCropper();
        }, 'image/jpeg', 0.94);
    },

    cancelCrop() {
        this.closeCropper();
        if (this.committedFile) {
            this.setFile(this.committedFile);
            this.previewUrl = this.committedPreviewUrl;
            this.setPrepared(true);
        } else {
            this.clearFile();
            this.previewUrl = '';
            this.setPrepared(false);
        }
    },

    closeCropper() {
        this.cropper?.destroy();
        this.cropper = null;
        this.cropperReady = false;
        this.modalOpen = false;
        this.processing = false;
        document.body.classList.remove('overflow-hidden');
        this.releaseSource();
        this.$nextTick(() => this.$refs.picker?.focus());
    },

    clearFile() {
        this.setFile(null);
        if (this.$refs.picker) this.$refs.picker.value = '';
        if (this.committedPreviewUrl) URL.revokeObjectURL(this.committedPreviewUrl);
        this.committedFile = null;
        this.committedPreviewUrl = '';
    },

    resetAfterSave() {
        this.cropper?.destroy();
        this.cropper = null;
        this.cropperReady = false;
        this.modalOpen = false;
        this.processing = false;
        this.releaseSource();
        if (this.committedPreviewUrl) URL.revokeObjectURL(this.committedPreviewUrl);
        this.committedFile = null;
        this.committedPreviewUrl = '';
        this.previewUrl = '';
        if (this.$refs.picker) this.$refs.picker.value = '';
        if (this.$refs.livewireFile) this.$refs.livewireFile.value = '';
        if (this.$refs.prepared) this.$refs.prepared.value = '0';
        document.body.classList.remove('overflow-hidden');
    },

    releaseSource() {
        if (this.sourceUrl) URL.revokeObjectURL(this.sourceUrl);
        this.sourceUrl = '';
    },

    setFile(file) {
        const input = this.$refs.livewireFile;
        if (! input) return;

        const transfer = new DataTransfer();
        if (file) transfer.items.add(file);
        input.files = transfer.files;
        input.dispatchEvent(new Event('change', { bubbles: true }));
    },

    setPrepared(value) {
        const input = this.$refs.prepared;
        if (! input) return;
        input.value = value ? '1' : '0';
        input.dispatchEvent(new Event('input', { bubbles: true }));
    },

    destroy() {
        this.cropper?.destroy();
        this.releaseSource();
        document.body.classList.remove('overflow-hidden');
    },
}));

Livewire.start();
const preloader = document.querySelector('[data-psa-preloader]');
if (preloader) {
    const finishPreloader = () => {
        preloader.classList.add('done');
        preloader.addEventListener('transitionend', () => preloader.remove(), { once: true });
        window.setTimeout(() => preloader.remove(), 550);
    };

    window.addEventListener('load', () => window.setTimeout(finishPreloader, 650), { once: true });
    window.setTimeout(finishPreloader, 4000);
}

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

if (document.querySelector('[data-leadership-motion]')) {
    import('./leadership-motion.js').then(({ initLeadershipMotion }) => initLeadershipMotion()).catch(() => {
        // The chart remains available if animation cannot load.
    });
}
if (document.querySelector('[data-gallery-reveal]')) {
    import('./gallery-motion.js').then(({ initGalleryMotion }) => initGalleryMotion()).catch(() => {
        // Gallery content remains available if the optional motion cannot load.
    });
}
