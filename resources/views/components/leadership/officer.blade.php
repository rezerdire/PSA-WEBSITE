@props(['officer', 'variant' => 'default'])

@php($isRegional = $variant === 'regional')
@php($hasChildren = count($officer['children']) > 0)

<li class="{{ $hasChildren ? 'sm:col-span-2 sm:mx-auto sm:w-full sm:max-w-[58rem]' : '' }} flex w-full max-w-[28rem] flex-col">
    <button type="button" data-leadership-card class="{{ $isRegional ? 'bg-[var(--card-cool)] border-[var(--card-line)]' : 'bg-[var(--surface)] border-[var(--line)]' }} {{ $hasChildren ? 'sm:mx-auto sm:max-w-[28rem]' : '' }} group flex h-full min-h-[16rem] w-full flex-col rounded-lg border p-7 text-left shadow-[0_12px_30px_rgba(31,67,105,.06)] transition duration-200 hover:-translate-y-1 hover:border-[var(--accent)] hover:shadow-[var(--shadow)] focus-visible:-translate-y-1 focus-visible:outline-offset-4 motion-reduce:transition-none motion-reduce:hover:translate-y-0 motion-reduce:focus-visible:translate-y-0" aria-haspopup="dialog" x-on:click="open($event.currentTarget, @js(collect($officer)->except('children')->all()))">
        <span class="flex flex-1 items-start gap-4">
            @if ($officer['photo_url'])
                <img class="h-24 w-24 shrink-0 rounded-full bg-[var(--soft)] object-cover object-top ring-2 ring-[var(--soft)] ring-offset-2 ring-offset-[var(--surface)]" src="{{ $officer['photo_url'] }}" alt="" width="96" height="96" loading="lazy">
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
                <svg class="h-4 w-4 transition-transform group-hover:translate-x-1 motion-reduce:transition-none motion-reduce:group-hover:translate-x-0" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
            </span>
        </span>
    </button>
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
        </section>
    </noscript>
    @if ($hasChildren)
        <ul class="mt-2 grid w-full max-w-full gap-4 border-l border-[var(--line)] pl-5 sm:w-full sm:max-w-[58rem] sm:grid-cols-2">
            @foreach ($officer['children'] as $child)
                <x-leadership.officer :officer="$child" />
            @endforeach
        </ul>
    @endif
</li>
