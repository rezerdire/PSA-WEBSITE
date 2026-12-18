@props(['featuredEvent' => null])

@php
    $navigationGroups = [
        [
            'number' => '03',
            'key' => 'about',
            'label' => 'About PSA',
            'active' => request()->routeIs('office-and-board', 'chapter-presidents'),
            'items' => [
                ['label' => 'Our mission', 'href' => url('/#about')],
                ['label' => 'Officers and Board', 'href' => route('office-and-board')],
                ['label' => 'Subspecialty & SIG', 'href' => '#'],
                ['label' => 'Chapter Presidents', 'href' => route('chapter-presidents')],
                ['label' => 'Legacy', 'href' => '#'],
                ['label' => 'PSA Hymn', 'href' => '#'],
                ['label' => 'Contact us', 'href' => url('/#contact')],
            ],
        ],
        [
            'number' => '04',
            'key' => 'cme',
            'label' => 'CME Activities',
            'active' => request()->routeIs('cme-activities.year', 'conventions.year'),
            'items' => [
                ['label' => 'CME Activities 2026', 'href' => route('cme-activities.year', ['year' => 2026])],
                ['label' => 'Conventions 2026', 'href' => route('conventions.year', ['year' => 2026])],
                ['label' => 'CME Activities 2027', 'href' => route('cme-activities.year', ['year' => 2027])],
            ],
        ],
        [
            'number' => '05',
            'key' => 'explore',
            'label' => 'Explore',
            'active' => request()->routeIs('recent-events'),
            'items' => [
                ['label' => 'Recent events', 'href' => route('recent-events')],
                ['label' => 'Announcements', 'href' => route('announcements.index')],
                ['label' => 'Photo gallery', 'href' => route('gallery')],
            ],
        ],
    ];

    $fallbackConvention = config('convention');
@endphp

<div x-data="mobileNavigation" x-cloak x-show="$store.mobileMenu.open" x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" @keydown.escape.window="$store.mobileMenu.close()" @keydown.tab="trapFocus($event)" class="fixed inset-0 z-[70] overflow-hidden bg-[var(--page)] text-[var(--ink)] min-[901px]:hidden" aria-label="Mobile navigation menu">
    <div class="flex h-full flex-col bg-[radial-gradient(circle_at_top_right,var(--soft),transparent_34%),var(--page)]">
        <div class="flex shrink-0 items-center justify-between border-b border-[var(--line)] px-5 pb-4 pt-[max(1rem,env(safe-area-inset-top))] sm:px-8">
            <div class="flex items-center gap-3">
                <img class="h-9 w-9 shrink-0 object-contain" src="{{ asset('images/branding/psa-logo.png') }}" width="36" height="36" alt="">
                <div>
                    <h2 class="max-w-[14rem] text-[clamp(.95rem,4.2vw,1.1rem)] font-semibold leading-tight tracking-[-.02em]">Philippine Society of Anesthesiologists</h2>
                    <p class="mt-1 text-xs font-semibold uppercase tracking-[.14em] text-[var(--muted)]">PSA navigation</p>
                </div>
            </div>
            <button x-ref="close" type="button" @click="$store.mobileMenu.close()" class="grid h-11 w-11 place-items-center rounded-full border border-[var(--line)] text-[var(--ink)] transition hover:bg-[var(--soft)] focus-visible:outline-offset-2" aria-label="Close menu">
                <svg class="h-5 w-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.8" viewBox="0 0 24 24"><path d="m6 6 12 12M18 6 6 18"/></svg>
            </button>
        </div>

        <div class="min-h-0 flex-1 overflow-y-auto overscroll-contain px-5 py-6 pb-[calc(2rem+env(safe-area-inset-bottom))] sm:px-8">
            <nav aria-label="Mobile primary navigation" class="mx-auto max-w-2xl">
                <a href="{{ url('/') }}" style="--menu-index:0" @click="$store.mobileMenu.close()" @class(['mobile-menu-item group flex min-h-16 items-center gap-4 border-b border-[var(--line)] py-3', 'text-[var(--accent)]' => request()->routeIs('home')])>
                    <span class="w-8 text-xs font-semibold tracking-[.16em] text-[var(--muted)]">01</span>
                    <span class="flex-1 text-[clamp(1.5rem,7vw,2.5rem)] font-semibold tracking-[-.04em]">Home</span>
                    <svg class="h-5 w-5 transition-transform group-hover:translate-x-1" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </a>
                <a href="{{ route('gallery') }}" style="--menu-index:1" @click="$store.mobileMenu.close()" @class(['mobile-menu-item group flex min-h-16 items-center gap-4 border-b border-[var(--line)] py-3', 'text-[var(--accent)]' => request()->routeIs('gallery')])>
                    <span class="w-8 text-xs font-semibold tracking-[.16em] text-[var(--muted)]">02</span>
                    <span class="flex-1 text-[clamp(1.5rem,7vw,2.5rem)] font-semibold tracking-[-.04em]">Photos</span>
                    <svg class="h-5 w-5 transition-transform group-hover:translate-x-1" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="M5 12h14m-6-6 6 6-6 6"/></svg>
                </a>

                @foreach ($navigationGroups as $group)
                    <div class="mobile-menu-item border-b border-[var(--line)]" style="--menu-index:{{ $loop->index + 2 }}">
                        <button type="button" @click="$store.mobileMenu.toggleGroup('{{ $group['key'] }}')" class="group flex min-h-16 w-full items-center gap-4 py-3 text-left" :aria-expanded="$store.mobileMenu.activeGroup === '{{ $group['key'] }}'" aria-controls="mobile-group-{{ $group['key'] }}">
                            <span class="w-8 text-xs font-semibold tracking-[.16em] text-[var(--muted)]">{{ $group['number'] }}</span>
                            <span @class(['flex-1 text-[clamp(1.5rem,7vw,2.5rem)] font-semibold tracking-[-.04em]', 'text-[var(--accent)]' => $group['active']])>{{ $group['label'] }}</span>
                            <svg class="h-5 w-5 transition-transform duration-300" :class="$store.mobileMenu.activeGroup === '{{ $group['key'] }}' ? 'rotate-180' : ''" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg>
                        </button>
                        <div id="mobile-group-{{ $group['key'] }}" x-show="$store.mobileMenu.activeGroup === '{{ $group['key'] }}'" x-transition:enter="transition duration-300 ease-out" x-transition:enter-start="opacity-0 -translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition duration-200 ease-in" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 -translate-y-2" x-cloak class="overflow-hidden pb-3 pl-12">
                            <div class="grid gap-1 border-l border-[var(--accent)]/30 pl-4">
                                @foreach ($group['items'] as $item)
                                    <a href="{{ $item['href'] }}" @click="$store.mobileMenu.close()" class="flex min-h-11 items-center rounded-md px-3 py-2 text-base font-semibold text-[var(--muted)] transition hover:bg-[var(--soft)] hover:text-[var(--ink)] focus-visible:outline-offset-2">{{ $item['label'] }}<svg class="ml-auto h-4 w-4 text-[var(--accent)]" aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.7" viewBox="0 0 24 24"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></a>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endforeach
            </nav>

            <div class="mx-auto mt-8 grid max-w-2xl gap-3 sm:grid-cols-2">
                <a href="{{ route('convention.evaluation') }}" @click="$store.mobileMenu.close()" class="group rounded-2xl border border-[var(--line)] bg-[var(--surface)] p-4 shadow-[var(--shadow)] transition hover:-translate-y-0.5 focus-visible:outline-offset-2">
                    <span class="flex items-center gap-3 text-sm font-semibold text-[var(--accent)]"><svg class="h-5 w-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="M5 4h14v16H5zM8 8h8M8 12h8M8 16h5"/></svg>Certificates <svg class="ml-auto h-4 w-4 transition-transform group-hover:translate-x-1" aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.7" viewBox="0 0 24 24"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span>
                    <span class="mt-2 block text-sm text-[var(--muted)]">Check your convention evaluation and certificate.</span>
                </a>
                <a href="{{ route('convention.show') }}" @click="$store.mobileMenu.close()" class="group rounded-2xl border border-[var(--line)] bg-[var(--surface)] p-4 shadow-[var(--shadow)] transition hover:-translate-y-0.5 focus-visible:outline-offset-2">
                    <span class="flex items-center gap-3 text-sm font-semibold text-[var(--accent)]"><svg class="h-5 w-5" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.7" viewBox="0 0 24 24"><path d="M4 5h16v14H4zM8 9h8M8 13h5"/></svg>Member Portal <svg class="ml-auto h-4 w-4 transition-transform group-hover:translate-x-1" aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.7" viewBox="0 0 24 24"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span>
                    <span class="mt-2 block text-sm text-[var(--muted)]">Open the current convention services hub.</span>
                </a>
            </div>

            @if ($featuredEvent)
                <a href="{{ $featuredEvent->cta_url ?: route('recent-events') }}" @click="$store.mobileMenu.close()" class="group mx-auto mt-8 block max-w-2xl overflow-hidden rounded-2xl bg-[var(--mobile-event)] p-5 text-[var(--mobile-event-on)] shadow-[var(--shadow)] transition hover:-translate-y-0.5 focus-visible:outline-offset-2">
                    <span class="flex items-center justify-between gap-4 text-xs font-semibold uppercase tracking-[.16em] text-[var(--mobile-event-muted)]"><span>{{ $featuredEvent->category ?: 'Featured PSA event' }}</span><span>Featured</span></span>
                    <span class="mt-3 block text-xl font-semibold tracking-[-.025em]">{{ $featuredEvent->title }}</span>
                    @if ($featuredEvent->event_date || $featuredEvent->location)<span class="mt-2 block text-sm text-[var(--mobile-event-muted)]">@if ($featuredEvent->event_date){{ $featuredEvent->event_date->format('F j, Y') }}@endif @if ($featuredEvent->event_date && $featuredEvent->location) · @endif {{ $featuredEvent->location }}</span>@endif
                    <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold">Open event <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.7" viewBox="0 0 24 24"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span>
                </a>
            @else
                <a href="{{ route('convention.show') }}" @click="$store.mobileMenu.close()" class="group mx-auto mt-8 block max-w-2xl overflow-hidden rounded-2xl bg-[var(--mobile-event)] p-5 text-[var(--mobile-event-on)] shadow-[var(--shadow)] transition hover:-translate-y-0.5 focus-visible:outline-offset-2">
                    <span class="text-xs font-semibold uppercase tracking-[.16em] text-[var(--mobile-event-muted)]">{{ $fallbackConvention['edition'] }} {{ $fallbackConvention['year'] }}</span>
                    <span class="mt-3 block text-xl font-semibold tracking-[-.025em]">{{ $fallbackConvention['title'] }}</span>
                    <span class="mt-2 block text-sm text-[var(--mobile-event-muted)]">{{ $fallbackConvention['theme'] }}</span>
                    <span class="mt-5 inline-flex items-center gap-2 text-sm font-semibold">Open convention portal <svg class="h-4 w-4 transition-transform group-hover:translate-x-1" aria-hidden="true" fill="none" stroke="currentColor" stroke-linecap="round" stroke-width="1.7" viewBox="0 0 24 24"><path d="M4 12h15m-6-6 6 6-6 6"/></svg></span>
                </a>
            @endif
        </div>
    </div>
</div>
<nav aria-label="Quick navigation" class="fixed inset-x-0 bottom-0 z-[60] border-t border-[var(--line)] bg-[var(--surface)] px-[max(.5rem,env(safe-area-inset-left))] pb-[env(safe-area-inset-bottom)] pr-[max(.5rem,env(safe-area-inset-right))] text-[var(--ink)] shadow-[0_-8px_28px_rgba(25,64,101,.10)] min-[901px]:hidden">
    <div class="quick-navigation-grid mx-auto grid max-w-lg gap-1 py-1">
        <a class="flex min-h-14 min-w-11 flex-col items-center justify-center gap-1 rounded-xl text-xs font-semibold transition hover:bg-[var(--soft)] focus-visible:outline-offset-[-3px] {{ request()->routeIs('home') ? 'bg-[var(--soft)] text-[var(--accent)]' : '' }}" href="{{ url('/') }}" @click="$store.mobileMenu.close()">
            <svg class="h-5 w-5 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m3 10 9-7 9 7v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 21v-7h6v7"/></svg>
            <span>Home</span>
        </a>
        <a class="flex min-h-14 min-w-11 flex-col items-center justify-center gap-1 rounded-xl text-xs font-semibold transition hover:bg-[var(--soft)] focus-visible:outline-offset-[-3px] {{ request()->routeIs('gallery') ? 'bg-[var(--soft)] text-[var(--accent)]' : '' }}" href="{{ route('gallery') }}" @click="$store.mobileMenu.close()">
            <svg class="h-5 w-5 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><circle cx="8" cy="10" r="1.5"/><path d="m5 18 4-4 3 3 3-4 4 5"/></svg>
            <span>Photos</span>
        </a>
        <a class="flex min-h-14 min-w-11 flex-col items-center justify-center gap-1 rounded-xl text-xs font-semibold transition hover:bg-[var(--soft)] focus-visible:outline-offset-[-3px] {{ request()->routeIs('conventions.year', 'convention.show') ? 'bg-[var(--soft)] text-[var(--accent)]' : '' }}" href="{{ route('conventions.year', ['year' => 2026]) }}" @click="$store.mobileMenu.close()">
            <svg class="h-5 w-5 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18"/></svg>
            <span>Convention</span>
        </a>
        <a class="flex min-h-14 min-w-11 flex-col items-center justify-center gap-1 rounded-xl text-xs font-semibold transition hover:bg-[var(--soft)] focus-visible:outline-offset-[-3px] {{ request()->is('contact') ? 'bg-[var(--soft)] text-[var(--accent)]' : '' }}" href="{{ url('/#contact') }}" @click="$store.mobileMenu.close()">
            <svg class="h-5 w-5 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
            <span>Contact</span>
        </a>
    </div>
</nav>
