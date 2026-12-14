@props(['profile', 'label', 'compact' => false, 'showLocation' => true])

<div class="group/card h-full">
    <article data-leadership-card class="h-full overflow-hidden rounded-lg border border-[var(--line)] bg-[var(--surface)] shadow-[0_12px_30px_rgba(31,67,105,.06)] transition duration-200 group-hover/card:-translate-y-1 group-hover/card:border-[var(--accent)] group-hover/card:shadow-[var(--shadow)] motion-reduce:transition-none motion-reduce:group-hover/card:translate-y-0">
        <div class="flex {{ $compact ? 'min-h-48' : 'min-h-64' }} items-center justify-center bg-[var(--soft)] p-6">
            @if ($profile['image_url'])
                <img class="{{ $compact ? 'h-32 w-32' : 'h-44 w-44' }} rounded-full object-cover object-[center_20%] ring-4 ring-[var(--surface)]" src="{{ $profile['image_url'] }}" alt="{{ $profile['president_name'] ?? $label }}">
            @else
                <div class="flex {{ $compact ? 'h-32 w-32' : 'h-44 w-44' }} items-center justify-center rounded-full border border-dashed border-[var(--line)] text-center text-sm font-semibold uppercase tracking-[.12em] text-[var(--muted)]" aria-label="Chapter president photo pending">Photo pending</div>
            @endif
        </div>
        <div class="p-6 {{ $compact ? '' : 'sm:p-8' }}">
            <p class="text-xs font-semibold uppercase tracking-[.14em] text-[var(--accent)]">{{ $label }}</p>
            <h3 class="mt-3 {{ $compact ? 'min-h-[3.5rem] text-xl' : 'text-2xl' }} font-semibold leading-tight uppercase tracking-[.02em]">{{ $profile['president_name'] ?? 'Chapter President' }}</h3>
            @if ($showLocation && $profile['chapter_name'])
                <p class="mt-4 border-t border-[var(--line)] pt-4 text-sm leading-relaxed uppercase tracking-[.08em] text-[var(--muted)]">{{ $profile['chapter_name'] }}</p>
            @endif
        </div>
    </article>
</div>
