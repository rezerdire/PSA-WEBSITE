<x-layouts.app title="Photo Gallery | Philippine Society of Anesthesiologists">
    <main class="mx-auto w-[min(1440px,calc(100%-2rem))] pb-20 pt-32 sm:pb-28 sm:pt-36">
        <header class="max-w-3xl" data-gallery-reveal>
            <h1 class="text-[clamp(2.5rem,6vw,5.5rem)] font-semibold leading-[.95] tracking-[-.06em] text-[var(--ink)]">Photo Gallery</h1>
            <p class="mt-6 max-w-2xl text-lg leading-relaxed text-[var(--muted)]">Explore moments from the Philippine Society of Anesthesiologists community, from scientific gatherings to the people who make each event matter.</p>
        </header>

        <section class="mt-12" aria-label="Browse photo gallery">
            <livewire:gallery.browser />
        </section>
    </main>
</x-layouts.app>
