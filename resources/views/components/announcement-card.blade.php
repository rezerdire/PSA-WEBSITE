@props(['announcement', 'variant' => 'compact'])

@php
    $featured = $variant === 'featured';
    $compact = $variant === 'compact';
@endphp

<article class="group flex h-full flex-col overflow-hidden rounded-md border border-[var(--line)] bg-[var(--soft)] transition duration-300 ease-out hover:-translate-y-1 hover:border-[var(--accent)] hover:shadow-[0_18px_45px_-30px_var(--ink)] {{ $featured && $announcement->photo_path ? 'lg:flex-row' : '' }}">
    @if ($announcement->photo_path)
        <a href="{{ route('announcements.show', $announcement) }}" aria-label="Read {{ $announcement->title }}" class="flex items-center justify-center bg-[var(--surface)] p-3 {{ $featured ? 'min-h-64 sm:min-h-80 lg:min-h-full lg:w-[42%] lg:shrink-0' : 'min-h-48 sm:min-h-56' }}">
            <img src="{{ route('announcements.photo', ['announcement' => $announcement, 'variant' => 'display']) }}" alt="{{ $announcement->photo_alt ?: $announcement->title }}" width="{{ $announcement->photo_width }}" height="{{ $announcement->photo_height }}" loading="lazy" decoding="async" class="max-h-[28rem] w-full object-contain transition duration-500 group-hover:scale-[1.015]">
        </a>
    @endif

    <div class="flex flex-1 flex-col gap-5 p-6 sm:p-8 {{ $featured && $announcement->photo_path ? 'lg:w-[58%]' : '' }}">
        <div class="flex flex-wrap items-center gap-x-3 gap-y-2 text-xs font-semibold uppercase tracking-[.14em] text-[var(--accent)]">
            <span>{{ $announcement->category }}</span>
            @if ($announcement->priority === 'urgent')
                <span aria-label="Urgent announcement" class="rounded-full border border-[var(--accent)] px-2 py-1 tracking-[.1em]">Urgent</span>
            @endif
            @if ($announcement->is_featured)
                <span>Featured</span>
            @endif
        </div>

        <div class="flex flex-1 flex-col">
            <h3 class="{{ $featured ? 'text-3xl sm:text-4xl' : 'text-2xl' }} break-words text-balance font-semibold leading-tight tracking-[-.035em]">
                <a href="{{ route('announcements.show', $announcement) }}" class="transition-colors hover:text-[var(--accent)] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--accent)]">{{ $announcement->title }}</a>
            </h3>
            <p class="mt-4 {{ $compact ? 'line-clamp-3' : '' }} whitespace-pre-line leading-relaxed text-[var(--muted)]">{{ $announcement->summary ?: $announcement->body }}</p>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-[var(--line)] pt-5 text-sm">
            <time datetime="{{ $announcement->published_at?->toDateString() }}" class="text-[var(--muted)]">{{ $announcement->published_at?->format('F j, Y') ?: 'PSA update' }}</time>
            <a href="{{ route('announcements.show', $announcement) }}" class="inline-flex min-h-11 items-center gap-2 font-semibold text-[var(--accent)] underline decoration-[var(--accent)] underline-offset-4 transition-colors hover:text-[var(--ink)] focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[var(--accent)]">Read more <span aria-hidden="true" class="transition-transform duration-300 group-hover:translate-x-1">↗</span></a>
        </div>
    </div>
</article>
