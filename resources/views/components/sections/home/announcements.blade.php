@php
    $count = $announcements->count();
    $visibleAnnouncements = $announcements->take(5);
    $hasMoreAnnouncements = $count > 5;
@endphp

@if ($count > 0)
    <section class="home-section bg-[var(--surface)] text-[var(--ink)]" aria-labelledby="announcements-title">
        <div class="mx-auto w-[min(1200px,calc(100%-2rem))]">
            <div data-home-reveal class="mb-10 flex flex-wrap items-end justify-between gap-5 border-b border-[var(--line)] pb-7">
                <div>
                    <h2 id="announcements-title" class="text-[clamp(2.5rem,5vw,4.75rem)] leading-[1.05] font-semibold tracking-[-.04em]">Announcements.</h2>
                    <p class="mt-4 max-w-2xl text-lg text-[var(--muted)]">Important updates from the Philippine Society of Anesthesiologists.</p>
                </div>
                <a href="{{ route('announcements.index') }}" class="inline-flex min-h-11 items-center font-semibold text-[var(--accent)] underline decoration-[var(--accent)] underline-offset-4 transition-colors hover:text-[var(--ink)] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--accent)]">Browse archive <span aria-hidden="true" class="ml-2">↗</span></a>
            </div>

            @if ($count === 1)
                <div data-home-reveal>
                    <x-announcement-card :announcement="$visibleAnnouncements->first()" variant="featured" />
                </div>
            @elseif ($count === 2)
                <div class="grid gap-5 md:grid-cols-2" data-home-reveal>
                    @foreach ($visibleAnnouncements as $announcement)
                        <x-announcement-card :announcement="$announcement" variant="featured" />
                    @endforeach
                </div>
            @else
                <div class="grid gap-5 md:grid-cols-6" data-home-reveal>
                    @foreach ($visibleAnnouncements as $announcement)
                        <div class="md:col-span-2 {{ $loop->first ? 'md:col-span-4 md:row-span-2' : '' }}">
                            <x-announcement-card :announcement="$announcement" :variant="$loop->first ? 'featured' : ($loop->iteration === 2 ? 'compact' : 'standard')" />
                        </div>
                    @endforeach
                </div>
            @endif

            @if ($hasMoreAnnouncements)
                <div class="mt-8 flex justify-center" data-home-reveal>
                    <a href="{{ route('announcements.index') }}" class="inline-flex min-h-12 items-center justify-center rounded-full bg-[var(--ink)] px-6 py-3 font-semibold text-[var(--surface)] transition hover:bg-[var(--accent)] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--accent)]">View all announcements <span aria-hidden="true" class="ml-3">↗</span></a>
                </div>
            @endif
        </div>
    </section>
@endif
