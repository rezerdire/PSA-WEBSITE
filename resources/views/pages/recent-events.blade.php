<x-layouts.app title="Recent Events | Philippine Society of Anesthesiologists">
    <div class="mx-auto w-[min(1200px,calc(100%-2rem))] pb-20 pt-32 sm:pb-28 sm:pt-36">
        <header class="border-b border-[var(--line)] pb-8 sm:flex sm:items-end sm:justify-between sm:gap-8" data-home-reveal>
            <div>
                <h1 class="text-balance text-[clamp(2.8rem,7vw,5.5rem)] leading-[.92] font-semibold tracking-[-.06em]">Recent events</h1>
            </div>
            <p class="mt-6 max-w-sm text-sm leading-relaxed text-[var(--muted)] sm:mt-0 sm:text-right">Stay current with PSA programs, academic activities, and opportunities to connect with the profession.</p>
        </header>

        <section class="mt-12 grid gap-8 lg:grid-cols-[minmax(0,.8fr)_minmax(0,1.2fr)]" aria-labelledby="featured-event-title">
            <a href="{{ asset('assets/recent-events-poster/InterestingCase.webp') }}" target="_blank" rel="noopener" aria-label="View full announcement poster" class="group overflow-hidden rounded-md border border-[var(--line)] bg-[var(--soft)] shadow-[0_12px_34px_rgba(31,67,105,.08)] transition hover:-translate-y-0.5 hover:shadow-[var(--shadow)] focus-visible:outline-offset-4" data-home-reveal>
                <img src="{{ asset('assets/recent-events-poster/InterestingCase.webp') }}" width="1023" height="1537" loading="eager" decoding="async" alt="PSA Interesting Case Competition 2026 call for entries poster" class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-[1.015]">
            </a>
            <div class="flex flex-col justify-center" data-home-reveal>
                <p class="text-sm font-semibold uppercase tracking-[.16em] text-[var(--accent)]">Featured announcement</p>
                <h2 id="featured-event-title" class="mt-4 max-w-2xl text-balance text-[clamp(2.2rem,5vw,4.5rem)] leading-[1.02] font-semibold tracking-[-.05em]">PSA Interesting Case Competition 2026</h2>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-[var(--muted)]">Call for entries. Submit your case report by August 28, 2026, and share your experience with the PSA community.</p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ asset('assets/recent-events-poster/InterestingCase.webp') }}" target="_blank" rel="noopener" class="inline-flex min-h-12 items-center gap-3 rounded-full bg-[var(--ink)] px-5 py-3 font-semibold text-[var(--surface)] transition hover:-translate-y-0.5 hover:shadow-[var(--shadow)] focus-visible:outline-offset-4">View announcement <svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.7" viewBox="0 0 24 24"><path d="M5 19 19 5M8 5h11v11"/></svg></a>
                    <a href="mailto:psainc_sec@yahoo.com" class="inline-flex min-h-12 items-center rounded-full border border-[var(--line)] px-5 py-3 font-semibold text-[var(--ink)] transition hover:-translate-y-0.5 hover:bg-[var(--soft)] focus-visible:outline-offset-4">Email your entry</a>
                </div>
            </div>
        </section>

        <section class="mt-20" aria-labelledby="events-list-title">
            <div class="flex flex-wrap items-end justify-between gap-5 border-b border-[var(--line)] pb-6">
                <div>
                    <h2 id="events-list-title" class="text-3xl font-semibold tracking-[-.04em]">Programs and activities</h2>
                    <p class="mt-2 text-[var(--muted)]">Published PSA events and announcements.</p>
                </div>
                <a href="{{ route('home') }}#featured-events-title" class="inline-flex min-h-11 items-center gap-2 font-semibold text-[var(--accent)] underline underline-offset-4">Back to home <svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.7" viewBox="0 0 24 24"><path d="M5 19 19 5M8 5h11v11"/></svg></a>
            </div>

            @if ($events->isEmpty())
                <div class="mt-8 rounded-md border border-dashed border-[var(--line)] p-10 text-center text-[var(--muted)]">
                    <p>New PSA activities will appear here soon.</p>
                </div>
            @else
                <div class="mt-2 divide-y divide-[var(--line)]">
                    @foreach ($events as $event)
                        <article class="grid gap-6 py-8 sm:grid-cols-[minmax(0,1fr)_minmax(10rem,14rem)] sm:items-start" data-home-reveal>
                            <div>
                                <p class="text-sm font-semibold uppercase tracking-[.14em] text-[var(--accent)]">{{ $event->category }}@if ($event->is_featured) · Featured @endif</p>
                                <h3 class="mt-3 text-2xl font-semibold tracking-[-.03em]">{{ $event->title }}</h3>
                                @if ($event->event_date || $event->location)
                                    <p class="mt-3 text-sm font-semibold text-[var(--muted)]">
                                        @if ($event->event_date)<time datetime="{{ $event->event_date->format('Y-m-d') }}">{{ $event->event_date->format('F j, Y') }}</time>@endif
                                        @if ($event->event_date && $event->location) · @endif
                                        {{ $event->location }}
                                    </p>
                                @endif
                                @if ($event->deadline)
                                    <p class="mt-2 text-sm text-[var(--muted)]">Deadline: <time datetime="{{ $event->deadline->format('Y-m-d') }}">{{ $event->deadline->format('F j, Y') }}</time></p>
                                @endif
                                @if ($event->description)
                                    <p class="mt-4 max-w-2xl whitespace-pre-line leading-relaxed text-[var(--muted)]">{{ $event->description }}</p>
                                @endif
                                @if ($event->cta_label && $event->cta_url)
                                    <a href="{{ $event->cta_url }}" class="mt-5 inline-flex min-h-11 items-center gap-2 font-semibold text-[var(--accent)] underline underline-offset-4">{{ $event->cta_label }} <svg class="h-4 w-4" aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.7" viewBox="0 0 24 24"><path d="M5 19 19 5M8 5h11v11"/></svg></a>
                                @endif
                            </div>
                            @if ($event->poster_path)
                                <a href="{{ route('events.poster', ['event' => $event, 'variant' => 'original']) }}" target="_blank" rel="noopener" aria-label="View poster for {{ $event->title }}" class="group overflow-hidden rounded-md border border-[var(--line)] bg-[var(--soft)] p-2 transition hover:-translate-y-0.5 hover:shadow-[var(--shadow)] focus-visible:outline-offset-4">
                                    <img src="{{ route('events.poster', ['event' => $event, 'variant' => 'display']) }}" alt="{{ $event->poster_alt }}" width="{{ $event->poster_width }}" height="{{ $event->poster_height }}" loading="lazy" decoding="async" class="max-h-64 w-full object-contain transition-transform duration-500 group-hover:scale-[1.02]">
                                </a>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-layouts.app>
