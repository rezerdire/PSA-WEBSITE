<header class="site-header sticky top-[max(.6rem,env(safe-area-inset-top))] z-50 mx-auto mt-4 -mb-24 w-[min(1200px,calc(100%-2rem))] max-[600px]:w-[calc(100%-1rem-env(safe-area-inset-left)-env(safe-area-inset-right))]">
    <div class="flex min-h-[68px] items-center gap-3 rounded-3xl border border-white/65 bg-[var(--nav)] p-2 text-[var(--ink)] shadow-[0_8px_28px_rgba(25,64,101,.12)] backdrop-blur-xl">
        <a class="mr-auto flex items-center gap-2 text-[.7rem] leading-tight whitespace-nowrap" href="{{ url('/') }}" aria-label="Philippine Society of Anesthesiologists home">
            <img class="h-10 w-10 shrink-0 object-contain min-[901px]:h-12 min-[901px]:w-12" src="{{ asset('images/branding/psa-logo.png') }}" width="48" height="48" alt="">
            <span class="max-[390px]:hidden">Philippine Society of<br><strong class="text-sm">Anesthesiologists</strong></span>
        </a>
        <details class="navigation group" x-data="siteNavigation" @click="follow($event)" @keydown.escape.window="escape($event)" open>
            <summary x-ref="menuTrigger" @click="toggleMobile($event)" class="menu-toggle group/menu flex min-h-11 cursor-pointer list-none items-center gap-3 rounded-md px-3 text-sm font-bold hover:bg-[var(--soft)] group-open:bg-[var(--soft)] min-[901px]:hidden" :aria-expanded="$store.mobileMenu.open.toString()">
                <span>Menu</span>
                <span class="relative grid h-5 w-5 place-items-center" aria-hidden="true">
                    <span class="absolute h-px w-5 origin-center bg-current transition-transform duration-300" :class="$store.mobileMenu.open ? 'rotate-45' : '-translate-y-1.5'"></span>
                    <span class="absolute h-px w-5 bg-current transition-opacity duration-200" :class="$store.mobileMenu.open ? 'opacity-0' : 'opacity-100'"></span>
                    <span class="absolute h-px w-5 origin-center bg-current transition-transform duration-300" :class="$store.mobileMenu.open ? '-rotate-45' : 'translate-y-1.5'"></span>
                </span>
            </summary>
            <nav class="absolute inset-x-0 top-[calc(100%+.6rem)] hidden max-h-[calc(100vh-100px)] flex-col gap-1 overflow-auto overscroll-contain rounded-md border border-[var(--line)] bg-[var(--surface)] p-4 text-sm font-semibold shadow-[var(--shadow)] group-open:flex min-[901px]:static min-[901px]:flex min-[901px]:max-h-none min-[901px]:flex-row min-[901px]:items-center min-[901px]:overflow-visible min-[901px]:border-0 min-[901px]:bg-transparent min-[901px]:p-0 min-[901px]:shadow-none" aria-label="Main navigation">
                <a class="flex min-h-11 items-center rounded-md px-4 py-3 hover:bg-[var(--soft)] {{ request()->routeIs('home') ? 'bg-[var(--soft)]' : '' }}" href="{{ url('/') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Home</a>
                <a class="flex min-h-11 items-center rounded-md px-4 py-3 hover:bg-[var(--soft)] {{ request()->routeIs('gallery') ? 'bg-[var(--soft)]' : '' }}" href="{{ route('gallery') }}" @if(request()->routeIs('gallery')) aria-current="page" @endif>Photos</a>

                <details class="nav-dropdown group/dropdown relative" @pointerenter="openOnHover($event)" @pointerleave="closeOnLeave($event)" @focusout="closeOnBlur($event)">
                    <summary class="flex min-h-11 cursor-pointer list-none items-center gap-1 rounded-md px-4 py-3 hover:bg-[var(--soft)] group-open/dropdown:bg-[var(--soft)]">About <svg class="h-4 w-4 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></summary>
                    <div class="rounded-md bg-[var(--soft)] p-2 [&_a]:block [&_a]:rounded-lg [&_a]:p-3 [&_a:hover]:bg-[var(--surface)] min-[901px]:absolute min-[901px]:right-0 min-[901px]:top-full min-[901px]:w-56 min-[901px]:border min-[901px]:border-[var(--line)] min-[901px]:bg-[var(--surface)] min-[901px]:shadow-[var(--shadow)]">
                        <a href="{{ url('/#about') }}">Our mission</a>
                        <a href="{{ route('office-and-board') }}">Officers and Board</a>
                        <a href="#">Subspecialty & SIG</a>
                        <a href="{{ route('chapter-presidents') }}">Chapter Presidents</a>
                        <a href="#">Legacy</a>
                        <a href="#">PSA Hymn</a>
                        <a href="{{ url('/#contact') }}">Contact us</a>
                    </div>
                </details>

                  <details class="nav-dropdown group/dropdown relative" @pointerenter="openOnHover($event)" @pointerleave="closeOnLeave($event)" @focusout="closeOnBlur($event)">
                    <summary class="flex min-h-11 cursor-pointer list-none items-center gap-1 rounded-md px-4 py-3 hover:bg-[var(--soft)] group-open/dropdown:bg-[var(--soft)]">CME Activities <svg class="h-4 w-4 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></summary>
                    <div class="rounded-md bg-[var(--soft)] p-2 [&_a]:block [&_a]:rounded-lg [&_a]:p-3 [&_a:hover]:bg-[var(--surface)] min-[901px]:absolute min-[901px]:right-0 min-[901px]:top-full min-[901px]:w-56 min-[901px]:border min-[901px]:border-[var(--line)] min-[901px]:bg-[var(--surface)] min-[901px]:shadow-[var(--shadow)]">
                        <a href="{{ route('cme-activities.year', ['year' => 2026]) }}" @if(request()->routeIs('cme-activities.year') && request()->route('year') === '2026') aria-current="page" @endif>CME Activities 2026</a>
                        <a href="{{ route('conventions.year', ['year' => 2026]) }}" @if(request()->routeIs('conventions.year')) aria-current="page" @endif>Conventions 2026</a>
                        <a href="{{ route('cme-activities.year', ['year' => 2027]) }}" @if(request()->routeIs('cme-activities.year') && request()->route('year') === '2027') aria-current="page" @endif>CME Activities 2027</a>
                    </div>
                </details>

                <details class="nav-dropdown group/dropdown relative" @pointerenter="openOnHover($event)" @pointerleave="closeOnLeave($event)" @focusout="closeOnBlur($event)">
                    <summary class="flex min-h-11 cursor-pointer list-none items-center gap-1 rounded-md px-4 py-3 hover:bg-[var(--soft)] group-open/dropdown:bg-[var(--soft)]">Explore <svg class="h-4 w-4 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></summary>
                    <div class="rounded-md bg-[var(--soft)] p-2 [&_a]:block [&_a]:rounded-lg [&_a]:p-3 [&_a:hover]:bg-[var(--surface)] min-[901px]:absolute min-[901px]:right-0 min-[901px]:top-full min-[901px]:w-56 min-[901px]:border min-[901px]:border-[var(--line)] min-[901px]:bg-[var(--surface)] min-[901px]:shadow-[var(--shadow)]">
                        <a href="{{ route('recent-events') }}">Recent events</a>
                    </div>
                </details>
            </nav>
        </details>
        <x-shared.theme-toggle />
    </div>
</header>
