<x-layouts.app :title="'CME Activities '.$year.' | Philippine Society of Anesthesiologists'">
    <div class="mx-auto w-[min(1200px,calc(100%-2rem))] pb-20 pt-32 sm:pb-28 sm:pt-36">
        <header class="border-b border-[var(--line)] pb-8 sm:flex sm:items-end sm:justify-between sm:gap-8">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[.16em] text-[var(--accent)]">Continuing medical education</p>
                <h1 class="mt-4 text-[clamp(2.8rem,7vw,5.5rem)] leading-[.92] font-semibold tracking-[-.06em]">CME Activities</h1>
            </div>
            <p class="mt-6 max-w-sm text-sm leading-relaxed text-[var(--muted)] sm:mt-0 sm:text-right">Explore PSA programs, academic activities, and competitions by year.</p>
        </header>

        <nav aria-label="CME activity years" class="mt-8 flex flex-wrap gap-2">
            @foreach ($years as $availableYear)
                <a href="{{ route('cme-activities.year', ['year' => $availableYear]) }}" class="inline-flex min-h-11 items-center rounded-full border px-5 py-2 text-sm font-semibold transition focus-visible:outline-offset-4 {{ (int) $availableYear === (int) $year ? 'border-[var(--accent)] bg-[var(--accent)] text-[var(--surface)]' : 'border-[var(--line)] text-[var(--muted)] hover:border-[var(--accent)] hover:text-[var(--accent)]' }}" @if ((int) $availableYear === (int) $year) aria-current="page" @endif>{{ $availableYear }}</a>
            @endforeach
        </nav>

        <section class="mt-14" aria-labelledby="cme-year-title">
            <div class="flex flex-wrap items-end justify-between gap-5 border-b border-[var(--line)] pb-6">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[.14em] text-[var(--accent)]">Programs and events</p>
                    <h2 id="cme-year-title" class="mt-2 text-3xl font-semibold tracking-[-.04em]">{{ $year }} activities</h2>
                </div>
                <a href="{{ route('recent-events') }}" class="inline-flex min-h-11 items-center font-semibold text-[var(--accent)] underline underline-offset-4">View recent events <span aria-hidden="true" class="ml-2">↗</span></a>
            </div>

            @if ($events->isEmpty())
                <div class="mt-8 rounded-md border border-dashed border-[var(--line)] p-10 text-center text-[var(--muted)]">
                    <p>No published CME activities are available for {{ $year }} yet.</p>
                </div>
            @else
                <div class="mt-2 divide-y divide-[var(--line)]">
                    @foreach ($events as $event)
                        <article class="grid gap-8 py-8 sm:grid-cols-[minmax(0,1fr)_minmax(12rem,18rem)] sm:items-start">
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
                                    <a href="{{ $event->cta_url }}" class="mt-5 inline-flex min-h-11 items-center font-semibold text-[var(--accent)] underline underline-offset-4">{{ $event->cta_label }} <span aria-hidden="true" class="ml-2">↗</span></a>
                                @endif
                            </div>
                            @if ($event->poster_path)
                                <a href="{{ route('events.poster', ['event' => $event, 'variant' => 'original']) }}" target="_blank" rel="noopener" aria-label="View poster for {{ $event->title }}" class="overflow-hidden rounded-md border border-[var(--line)] bg-[var(--soft)] p-2">
                                    <img src="{{ route('events.poster', ['event' => $event, 'variant' => 'display']) }}" alt="{{ $event->poster_alt ?: $event->title }}" width="{{ $event->poster_width }}" height="{{ $event->poster_height }}" loading="lazy" decoding="async" class="max-h-72 w-full object-contain">
                                </a>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
</x-layouts.app>
