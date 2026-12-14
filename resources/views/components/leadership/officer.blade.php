@props(['officer', 'variant' => 'default'])

@php($isRegional = $variant === 'regional')

<li class="group/card w-full max-w-[28rem]">
    <a href="#officer-profile-{{ $officer['id'] }}" data-leadership-card class="{{ $isRegional ? 'bg-[var(--card-cool)] border-[var(--card-line)]' : 'bg-[var(--surface)] border-[var(--line)]' }} group block min-h-[16rem] w-full rounded-lg border p-7 text-left shadow-[0_12px_30px_rgba(31,67,105,.06)] transition duration-200 group-hover/card:-translate-y-1 group-hover/card:border-[var(--accent)] group-hover/card:shadow-[var(--shadow)] focus-visible:-translate-y-1 focus-visible:outline-offset-4 motion-reduce:transition-none motion-reduce:group-hover/card:translate-y-0 motion-reduce:focus-visible:translate-y-0" aria-haspopup="dialog" x-on:click.prevent="open($event.currentTarget, @js(collect($officer)->except('children')->all()))">
        <span class="flex items-start gap-4">
            @if ($officer['photo_url'])
                <img class="h-24 w-24 shrink-0 rounded-full bg-[var(--soft)] object-cover object-[center_20%] ring-2 ring-[var(--soft)] ring-offset-2 ring-offset-[var(--surface)]" src="{{ $officer['photo_url'] }}" alt="" width="96" height="96" loading="lazy">
            @else
                <span class="flex h-24 w-24 shrink-0 items-center justify-center rounded-full bg-[var(--soft)] text-3xl font-semibold text-[var(--accent)] ring-2 ring-[var(--soft)] ring-offset-2 ring-offset-[var(--surface)]" aria-hidden="true">{{ str($officer['full_name'])->substr(0, 1) }}</span>
            @endif
            <span class="min-w-0">
                <span class="block min-h-[3.75rem] text-xl font-semibold leading-tight sm:text-2xl">{{ $officer['full_name'] }}</span>
                <span class="mt-3 block text-lg leading-relaxed text-[var(--muted)]">{{ $officer['position'] }}</span>
                @if ($officer['region'])
                    <span class="{{ $isRegional ? 'mt-3 block text-sm font-semibold uppercase tracking-[.12em] text-[var(--accent)]' : 'mt-2 block text-xs font-semibold uppercase tracking-[.12em] text-[var(--muted)]' }}">{{ $officer['region'] }}</span>
                @endif
            </span>
        </span>
        <span class="mt-8 flex justify-end border-t border-[var(--line)] pt-5 text-xs font-semibold uppercase tracking-[.12em] text-[var(--accent)]">
            <span class="inline-flex items-center gap-2">
                <span>View profile</span>
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1 motion-reduce:transition-none" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </span>
        </span>
    </a>
    <noscript>
        <section id="officer-profile-{{ $officer['id'] }}" class="mt-5 border-t border-[var(--line)] pt-5 text-sm leading-relaxed text-[var(--muted)]">
            <h3 class="text-base font-semibold text-[var(--ink)]">{{ $officer['full_name'] }}</h3>
            <p class="mt-1"><strong>{{ $officer['position'] }}</strong>@if ($officer['region']) · {{ $officer['region'] }}@endif</p>
            @if ($officer['credentials'])
                <p class="mt-2"><strong>Credentials:</strong> {{ $officer['credentials'] }}</p>
            @endif
            @if ($officer['specialization'])
                <p class="mt-2"><strong>Specialization:</strong> {{ $officer['specialization'] }}</p>
            @endif
            @if ($officer['affiliation'])
                <p class="mt-2"><strong>Affiliation:</strong> {{ $officer['affiliation'] }}</p>
            @endif
            @if ($officer['biography'])
                <p class="mt-2 whitespace-pre-line">{{ $officer['biography'] }}</p>
            @endif
            @foreach ($officer['sections'] as $section => $items)
                @if (count($items) > 0)
                    <h4 class="mt-4 font-semibold text-[var(--ink)]">{{ str($section)->replace('_', ' ')->title() }}</h4>
                    <ul class="mt-1 list-disc space-y-1 pl-5">
                        @foreach ($items as $item)
                            <li>{{ collect($item)->except(['is_visible', 'sort_order', 'description'])->filter()->values()->join(' · ') }}@if ($item['description'] ?? null) — {{ $item['description'] }}@endif</li>
                        @endforeach
                    </ul>
                @endif
            @endforeach
            @if ($officer['cv_url'])
                <p class="mt-4"><a class="font-semibold text-[var(--accent)] underline decoration-[var(--accent)] underline-offset-4" href="{{ $officer['cv_url'] }}">Open CV</a></p>
            @endif
        </section>
    </noscript>
    @if (count($officer['children']) > 0)
        <ul class="mt-2 grid w-[min(56rem,calc(100vw-4rem))] gap-4 border-l border-[var(--line)] pl-5 sm:-ml-[14rem] sm:grid-cols-2">
            @foreach ($officer['children'] as $child)
                <x-leadership.officer :officer="$child" />
            @endforeach
        </ul>
    @endif
</li>
