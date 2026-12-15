<x-layouts.app title="Announcements | Philippine Society of Anesthesiologists">
    <div class="mx-auto w-[min(1200px,calc(100%-2rem))] pb-20 pt-32 sm:pb-28 sm:pt-36">
        <header class="flex flex-wrap items-end justify-between gap-6 border-b border-[var(--line)] pb-8" data-home-reveal>
            <div>
                <h1 class="text-[clamp(2.8rem,7vw,5.5rem)] leading-[.92] font-semibold tracking-[-.06em]">Announcements</h1>
                <p class="mt-5 max-w-2xl text-lg leading-relaxed text-[var(--muted)]">Society notices, member updates, and important information from PSA.</p>
            </div>
            <a href="{{ route('home') }}#announcements-title" class="inline-flex min-h-11 items-center font-semibold text-[var(--accent)] underline decoration-[var(--accent)] underline-offset-4 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--accent)]">Back to home <span aria-hidden="true" class="ml-2">↗</span></a>
        </header>

        @if ($announcements->isEmpty())
            <div class="mt-12 rounded-md border border-dashed border-[var(--line)] p-10 text-center text-[var(--muted)]">
                <p>New PSA announcements will appear here soon.</p>
            </div>
        @else
            <div class="mt-12 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($announcements as $announcement)
                    <div data-home-reveal>
                        <x-announcement-card :announcement="$announcement" :variant="$loop->first ? 'featured' : 'standard'" />
                    </div>
                @endforeach
            </div>

            <nav class="mt-12" aria-label="Announcements pagination">
                {{ $announcements->links() }}
            </nav>
        @endif
    </div>
</x-layouts.app>
