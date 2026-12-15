<div>
@if ($videos->isNotEmpty() && $selected)
    @php
        $videoWidth = max(1, $selected->video_width ?: 16);
        $videoHeight = max(1, $selected->video_height ?: 9);
        $videoRatio = $videoWidth / $videoHeight;
        $videoIsPortrait = $videoRatio < .9;
        $videoIsSquare = $videoRatio >= .9 && $videoRatio <= 1.1;
    @endphp

    <section class="home-section bg-[var(--section-cool)] text-[var(--ink)]" aria-labelledby="{{ $archive ? 'event-highlights-page-title' : 'event-highlights-title' }}">
        <div class="mx-auto w-[min(1200px,calc(100%-2rem))]">
            <div data-home-reveal class="mb-10 flex flex-wrap items-end justify-between gap-5 border-b border-[var(--card-line)] pb-7">
                <div>
                    <p class="mt-4 max-w-2xl text-lg text-[var(--muted)]">Watch moments from PSA programs, conventions, and professional gatherings.</p>
                    @if ($archive)
                        <h1 id="event-highlights-page-title" class="text-[clamp(2.5rem,5vw,4.75rem)] leading-[1.05] font-semibold tracking-[-.04em]">Event highlights.</h1>
                    @else
                        <h2 id="event-highlights-title" class="text-[clamp(2.5rem,5vw,4.75rem)] leading-[1.05] font-semibold tracking-[-.04em]">Event highlights.</h2>
                    @endif
                @unless ($archive)
                    <a href="{{ route('event-highlights.index') }}" class="inline-flex min-h-11 items-center font-semibold text-[var(--accent)] underline decoration-[var(--accent)] underline-offset-4 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--accent)]">View all highlights <span aria-hidden="true" class="ml-2">↗</span></a>
                @endunless
            </div>

            <article data-home-reveal @class([
                'grid items-center gap-8 lg:gap-14',
                'lg:grid-cols-[minmax(0,.72fr)_minmax(0,1.28fr)]' => $videoIsPortrait,
                'lg:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]' => $videoIsSquare,
                'lg:grid-cols-[minmax(0,1.2fr)_minmax(0,.8fr)]' => ! $videoIsPortrait && ! $videoIsSquare,
            ])>
                <div class="flex min-h-56 items-center justify-center overflow-hidden rounded-md border border-[var(--card-line)] bg-[var(--surface)] p-3 sm:p-6" style="aspect-ratio: {{ $videoRatio }}; max-height: 38rem;">
                    <video wire:key="featured-event-video-{{ $selected->id }}" controls preload="metadata" playsinline class="max-h-full w-full object-contain" poster="{{ $selected->video_poster_path ? route('events.video', ['event' => $selected, 'variant' => 'poster']) : ($selected->poster_path ? route('events.poster', ['event' => $selected, 'variant' => 'display']) : '') }}">
                        <source src="{{ route('events.video', ['event' => $selected, 'variant' => 'video']) }}">
                        Your browser does not support embedded video playback.
                    </video>
                </div>
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[.14em] text-[var(--accent)]">{{ $selected->category }}@if ($selected->is_featured) · Featured @endif</p>
                    <h2 class="mt-4 max-w-2xl text-[clamp(2rem,4vw,3.75rem)] leading-[1.08] font-semibold tracking-[-.035em] text-balance">{{ $selected->title }}</h2>
                    @if ($selected->event_date || $selected->location)
                        <p class="mt-5 font-semibold text-[var(--muted)]">
                            @if ($selected->event_date)<time datetime="{{ $selected->event_date->format('Y-m-d') }}">{{ $selected->event_date->format('F j, Y') }}</time>@endif
                            @if ($selected->event_date && $selected->location) · @endif
                            {{ $selected->location }}
                        </p>
                    @endif
                    @if ($selected->description)
                        <p class="mt-6 max-w-xl whitespace-pre-line text-base leading-relaxed text-[var(--muted)]">{{ $selected->description }}</p>
                    @endif
                </div>
            </article>

            @if ($videos->count() > 1)
                <div class="mt-12" data-home-reveal>
                    <div class="mb-4 flex items-center justify-between gap-4">
                        <h2 class="text-sm font-semibold uppercase tracking-[.14em] text-[var(--muted)]">More highlights</h2>
                        @if (! $archive)<span class="text-xs text-[var(--muted)]">{{ $videos->count() }} available</span>@endif
                    </div>
                    <div class="flex snap-x gap-4 overflow-x-auto pb-3">
                        @foreach ($videos as $video)
                            <button type="button" wire:key="event-highlight-{{ $video->id }}" wire:click="selectVideo({{ $video->id }})" @class([
                                'group min-w-64 snap-start overflow-hidden rounded-md border bg-[var(--surface)] text-left transition duration-300 hover:-translate-y-1 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--accent)] sm:min-w-72',
                                'border-[var(--accent)] ring-2 ring-[var(--accent)]/30' => $video->id === $selected->id,
                                'border-[var(--card-line)] hover:border-[var(--accent)]' => $video->id !== $selected->id,
                            ])>
                                <div class="flex w-full items-center justify-center overflow-hidden bg-[var(--soft)]" style="aspect-ratio: {{ max(1, $video->video_width ?: 16) }} / {{ max(1, $video->video_height ?: 9) }}; max-height: 13rem;">
                                    @if ($video->video_poster_path)
                                        <img src="{{ route('events.video', ['event' => $video, 'variant' => 'poster']) }}" alt="{{ $video->video_alt ?: $video->title }}" loading="lazy" decoding="async" class="h-full w-full object-contain transition duration-500 group-hover:scale-105">
                                    @elseif ($video->poster_path)
                                        <img src="{{ route('events.poster', ['event' => $video, 'variant' => 'display']) }}" alt="{{ $video->poster_alt ?: $video->title }}" loading="lazy" decoding="async" class="h-full w-full object-contain transition duration-500 group-hover:scale-105">
                                    @else
                                        <span class="text-xs font-semibold uppercase tracking-[.14em] text-[var(--muted)]">Play highlight</span>
                                    @endif
                                </div>
                                <span class="block p-4">
                                    <span class="block truncate text-sm font-semibold">{{ $video->title }}</span>
                                    <span class="mt-1 block text-xs text-[var(--muted)]">{{ $video->event_date?->format('F j, Y') ?: 'PSA highlight' }}</span>
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            @if ($archive && $videos->hasPages())
                <nav class="mt-10" aria-label="Event highlights pagination">{{ $videos->links() }}</nav>
            @endif
        </div>
    </section>
@endif
</div>
