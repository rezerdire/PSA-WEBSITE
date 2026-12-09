@if ($events->isNotEmpty())
    @php($lead = $events->first())
    <section class="bg-[var(--section-cool)] py-20 text-[var(--ink)] sm:py-28" aria-labelledby="featured-events-title" x-data="posterViewer">
        <div class="mx-auto w-[min(1200px,calc(100%-2rem))]">
            <div data-home-reveal class="mb-10 flex flex-wrap items-end justify-between gap-5 border-b border-[var(--card-line)] pb-7">
                <div><h2 id="featured-events-title" class="text-[clamp(2.5rem,5vw,4.75rem)] leading-[1.05] font-semibold tracking-[-.04em]">Events &amp; programs.</h2><p class="mt-4 max-w-2xl text-lg text-[var(--muted)]">Discover opportunities to learn, connect and participate.</p></div>
                <a href="https://www.psa-inc.org/Recent-Events-List" class="inline-flex min-h-11 items-center font-semibold text-[var(--accent)] underline underline-offset-4">View recent events <span aria-hidden="true" class="ml-2">↗</span></a>
            </div>
            <article data-home-reveal @class(['grid items-center gap-8 lg:gap-14', 'lg:grid-cols-[minmax(0,1.05fr)_minmax(0,.95fr)]' => ! $lead->poster_path || $lead->poster_width <= $lead->poster_height])>
                @if ($lead->poster_path)
                    <a href="{{ route('events.poster', ['event' => $lead, 'variant' => 'original']) }}" @click.prevent="open($event)" data-poster-alt="{{ $lead->poster_alt }}" aria-label="View full poster: {{ $lead->title }}" class="flex min-h-44 items-center justify-center rounded-3xl border border-[var(--card-line)] bg-[var(--surface)] p-4 sm:p-6">
                        <img src="{{ route('events.poster', ['event' => $lead, 'variant' => 'display']) }}" alt="{{ $lead->poster_alt }}" width="{{ $lead->poster_width }}" height="{{ $lead->poster_height }}" loading="lazy" decoding="async" class="max-h-[38rem] w-auto max-w-full rounded-lg object-contain">
                    </a>
                @endif
                <div @class(['lg:col-span-2' => ! $lead->poster_path])>
                    <p class="text-sm font-semibold text-[var(--accent)]">{{ $lead->category }}@if ($lead->is_featured) · Featured @endif</p>
                    <h3 class="mt-4 max-w-2xl text-[clamp(2rem,4vw,3.75rem)] leading-[1.08] font-semibold tracking-[-.035em] text-balance">{{ $lead->title }}</h3>
                    @if ($lead->event_date || $lead->location)<p class="mt-5 font-semibold text-[var(--muted)]">@if ($lead->event_date)<time datetime="{{ $lead->event_date->format('Y-m-d') }}">{{ $lead->event_date->format('F j, Y') }}</time>@endif @if ($lead->event_date && $lead->location) · @endif {{ $lead->location }}</p>@endif
                    @if ($lead->deadline)<p class="mt-2 text-sm text-[var(--muted)]">Deadline: <time datetime="{{ $lead->deadline->format('Y-m-d') }}">{{ $lead->deadline->format('F j, Y') }}</time></p>@endif
                    @if ($lead->description)<p class="mt-6 max-w-xl whitespace-pre-line text-base leading-relaxed text-[var(--muted)]">{{ $lead->description }}</p>@endif
                    @if ($lead->cta_label && $lead->cta_url)<a href="{{ $lead->cta_url }}" class="mt-7 inline-flex min-h-12 items-center gap-3 rounded-full bg-[var(--ink)] px-5 py-3 font-semibold text-[var(--surface)]">{{ $lead->cta_label }} <span aria-hidden="true">↗</span></a>@endif
                </div>
            </article>
            @if ($events->count() > 1)
                <div class="mt-14 border-t border-[var(--card-line)]" aria-label="More events and announcements">
                    @foreach ($events->skip(1) as $event)
                        <article data-home-reveal class="grid gap-5 border-b border-[var(--card-line)] py-7 sm:grid-cols-[minmax(0,1fr)_auto] sm:items-start">
                            <div class="min-w-0"><p class="text-sm font-semibold text-[var(--accent)]">{{ $event->category }}@if ($event->is_featured) · Featured @endif</p><h3 class="mt-2 text-2xl font-semibold">{{ $event->title }}</h3>
                                @if ($event->event_date || $event->location)<p class="mt-2 text-sm font-semibold text-[var(--muted)]">@if ($event->event_date)<time datetime="{{ $event->event_date->format('Y-m-d') }}">{{ $event->event_date->format('F j, Y') }}</time>@endif @if ($event->event_date && $event->location) · @endif {{ $event->location }}</p>@endif
                                @if ($event->deadline)<p class="mt-2 text-sm text-[var(--muted)]">Deadline: <time datetime="{{ $event->deadline->format('Y-m-d') }}">{{ $event->deadline->format('F j, Y') }}</time></p>@endif
                                @if ($event->description)<p class="mt-3 max-w-2xl whitespace-pre-line leading-relaxed text-[var(--muted)]">{{ $event->description }}</p>@endif
                                @if ($event->cta_label && $event->cta_url)<a href="{{ $event->cta_url }}" class="mt-4 inline-flex min-h-11 items-center font-semibold text-[var(--accent)] underline underline-offset-4">{{ $event->cta_label }} <span aria-hidden="true" class="ml-2">↗</span></a>@endif
                            </div>
                            @if ($event->poster_path)<a href="{{ route('events.poster', ['event' => $event, 'variant' => 'original']) }}" @click.prevent="open($event)" data-poster-alt="{{ $event->poster_alt }}" aria-label="View full poster: {{ $event->title }}" class="flex max-w-[12rem] items-center justify-center rounded-xl border border-[var(--card-line)] bg-[var(--surface)] p-2"><img src="{{ route('events.poster', ['event' => $event, 'variant' => 'display']) }}" alt="{{ $event->poster_alt }}" width="{{ $event->poster_width }}" height="{{ $event->poster_height }}" loading="lazy" decoding="async" class="max-h-48 w-auto max-w-full object-contain"></a>@endif
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
        <dialog x-ref="dialog" @close="restoreFocus()" @click.self="$refs.dialog.close()" aria-label="Full event poster" class="m-auto max-h-[calc(100dvh-2rem)] max-w-[calc(100vw-2rem)] rounded-2xl bg-[var(--surface)] p-4 text-[var(--ink)] shadow-2xl backdrop:bg-black/75">
            <div class="mb-3 flex justify-end"><button type="button" @click="$refs.dialog.close()" class="min-h-11 rounded-full border border-[var(--line)] px-5 font-semibold">Close poster</button></div>
            <img :src="src" :alt="alt" class="max-h-[calc(100dvh-8rem)] w-auto max-w-full object-contain">
        </dialog>
    </section>
@endif
