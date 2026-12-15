<x-layouts.app :title="$announcement->title . ' | Philippine Society of Anesthesiologists'">
    <article class="mx-auto w-[min(960px,calc(100%-2rem))] pb-20 pt-32 sm:pb-28 sm:pt-36">
        <header class="border-b border-[var(--line)] pb-10" data-home-reveal>
            <a href="{{ route('announcements.index') }}" class="inline-flex min-h-11 items-center font-semibold text-[var(--accent)] underline decoration-[var(--accent)] underline-offset-4 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--accent)]">← All announcements</a>
            <div class="mt-10 flex flex-wrap items-center gap-x-3 gap-y-2 text-xs font-semibold uppercase tracking-[.14em] text-[var(--accent)]">
                <span>{{ $announcement->category }}</span>
                @if ($announcement->priority === 'urgent')<span class="rounded-full border border-[var(--accent)] px-2 py-1 tracking-[.1em]">Urgent</span>@endif
                @if ($announcement->is_featured)<span>Featured</span>@endif
            </div>
            <h1 class="mt-5 max-w-4xl break-words text-[clamp(2.8rem,7vw,5.5rem)] leading-[.92] font-semibold tracking-[-.06em] text-balance">{{ $announcement->title }}</h1>
            <p class="mt-6 text-sm text-[var(--muted)]"><time datetime="{{ $announcement->published_at?->toDateString() }}">{{ $announcement->published_at?->format('F j, Y') ?: 'PSA update' }}</time></p>
        </header>

        @if ($announcement->photo_path)
            <div class="mt-10 flex items-center justify-center rounded-md border border-[var(--line)] bg-[var(--soft)] p-4 sm:p-8" data-home-reveal>
                <img src="{{ route('announcements.photo', ['announcement' => $announcement, 'variant' => 'original']) }}" alt="{{ $announcement->photo_alt ?: $announcement->title }}" width="{{ $announcement->photo_width }}" height="{{ $announcement->photo_height }}" decoding="async" class="max-h-[44rem] w-full object-contain">
            </div>
        @endif

        <div class="mt-10 grid gap-10 lg:grid-cols-[minmax(0,1fr)_16rem]" data-home-reveal>
            <div class="max-w-[70ch] text-lg leading-[1.85] text-[var(--ink)] [&_a]:text-[var(--accent)] [&_a]:underline [&_a]:underline-offset-4 [&_h2]:mt-10 [&_h2]:text-3xl [&_h2]:font-semibold [&_h3]:mt-8 [&_h3]:text-2xl [&_h3]:font-semibold [&_li]:ml-6 [&_li]:list-disc [&_p+p]:mt-6">
                {!! $announcement->body !!}
            </div>
            @if ($announcement->cta_label && $announcement->cta_url)
                <aside class="self-start rounded-md border border-[var(--line)] bg-[var(--soft)] p-6">
                    <p class="text-sm leading-relaxed text-[var(--muted)]">Continue with this announcement.</p>
                    <a href="{{ $announcement->cta_url }}" class="mt-5 inline-flex min-h-11 items-center font-semibold text-[var(--accent)] underline decoration-[var(--accent)] underline-offset-4 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--accent)]">{{ $announcement->cta_label }} <span aria-hidden="true" class="ml-2">↗</span></a>
                </aside>
            @endif
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="border-t border-[var(--line)] bg-[var(--soft)] py-20 sm:py-28" aria-labelledby="related-announcements-title">
            <div class="mx-auto w-[min(1200px,calc(100%-2rem))]">
                <h2 id="related-announcements-title" class="text-3xl font-semibold tracking-[-.04em]">More announcements.</h2>
                <div class="mt-8 grid gap-5 md:grid-cols-3">
                    @foreach ($related as $item)
                        <x-announcement-card :announcement="$item" variant="compact" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
</x-layouts.app>
