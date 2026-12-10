@props(['resource'])
@php($url = isset($resource['route']) ? route($resource['route']) : ($resource['url'] ?? null))

@if (isset($resource['image']))
    <article class="rounded-md border border-[var(--line)] bg-[var(--surface)] p-5 transition-colors hover:border-[var(--accent)]">
        <a href="{{ asset($resource['image']) }}" class="group flex gap-4 rounded-sm focus-visible:outline-offset-4">
            <img src="{{ asset($resource['image']) }}" alt="{{ $resource['image_alt'] }}" width="{{ $resource['image_width'] }}" height="{{ $resource['image_height'] }}" loading="lazy" decoding="async" class="h-auto w-24 shrink-0 self-start rounded-sm border border-[var(--line)] object-contain">
            <span class="min-w-0 flex-1"><span class="block text-lg font-semibold leading-snug">{{ $resource['title'] }}</span><span class="mt-2 block text-base leading-snug text-[var(--muted)]">{{ $resource['description'] }}</span><span class="mt-3 block text-sm font-semibold text-[var(--accent)] underline underline-offset-4">View full poster</span></span>
            <svg class="h-5 w-5 shrink-0 text-[var(--accent)] transition-transform motion-safe:group-hover:translate-x-1" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>
        </a>
        <a href="{{ asset($resource['image']) }}" download class="mt-3 inline-flex min-h-11 items-center rounded-sm text-sm font-semibold text-[var(--accent)] underline underline-offset-4 hover:no-underline">Download poster</a>
    </article>
@else
    @if ($url)
        <a href="{{ $url }}" class="group flex min-h-36 gap-4 rounded-md border border-[var(--line)] bg-[var(--surface)] p-5 transition-colors hover:border-[var(--accent)] hover:bg-[var(--soft)]">
    @else
        <div class="flex min-h-36 gap-4 rounded-md border border-[var(--line)] bg-[var(--surface)] p-5">
    @endif
            <svg class="mt-1 h-6 w-6 shrink-0 text-[var(--accent)]" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                @switch($resource['icon'])
                    @case('program') <path d="M12 6c-2-2-5-2.5-8-2v14c3-.5 6 0 8 2m0-14c2-2 5-2.5 8-2v14c-3-.5-6 0-8 2m0-14v14"/> @break
                    @case('booth') <path d="M3 10h18M5 10v10h14V10M4 4h16l1 6H3l1-6ZM9 20v-6h6v6"/> @break
                @endswitch
            </svg>
            <span class="min-w-0 flex-1"><span class="block text-lg font-semibold leading-snug">{{ $resource['title'] }}</span><span class="mt-2 block text-base leading-snug text-[var(--muted)]">{{ $resource['description'] }}</span>@if (! $url)<span class="mt-3 block text-sm font-semibold text-[var(--muted)]">Not yet available</span>@endif</span>
            @if ($url)<svg class="h-5 w-5 shrink-0 text-[var(--accent)] transition-transform motion-safe:group-hover:translate-x-1" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="M4 12h15m-6-6 6 6-6 6"/></svg>@endif
    @if ($url)
        </a>
    @else
        </div>
    @endif
@endif
