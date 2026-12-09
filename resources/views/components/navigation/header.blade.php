<header class="site-header sticky top-[max(.6rem,env(safe-area-inset-top))] z-50 mx-auto mt-4 -mb-24 w-[min(1200px,calc(100%-2rem))] max-[600px]:w-[calc(100%-1rem-env(safe-area-inset-left)-env(safe-area-inset-right))]">
    <div class="flex min-h-[68px] items-center gap-3 rounded-md border border-white/65 bg-[var(--nav)] p-2 text-[var(--ink)] shadow-[0_8px_28px_rgba(25,64,101,.12)] backdrop-blur-xl">
        <a class="mr-auto flex items-center gap-2 text-[.7rem] leading-tight whitespace-nowrap" href="{{ url('/') }}" aria-label="Philippine Society of Anesthesiologists home">
            <img class="h-10 w-10 shrink-0 object-contain min-[901px]:h-12 min-[901px]:w-12" src="{{ asset('images/psa-logo.png') }}" width="48" height="48" alt="">
            <span class="m  ax-[390px]:hidden">Philippine Society of<br><strong class="text-sm">Anesthesiologists</strong></span>
        </a>
        <details class="navigation group" x-data="siteNavigation" @click="follow($event)" @keydown.escape.window="escape($event)" open>
            <summary class="menu-toggle flex min-h-11 cursor-pointer list-none items-center gap-2 rounded-md px-3 text-sm font-bold hover:bg-[var(--soft)] group-open:bg-[var(--soft)] min-[901px]:hidden">Menu <svg class="h-[18px] w-[18px] fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24"><path d="M4 8h16M4 16h16"/></svg></summary>
            <nav class="absolute inset-x-0 top-[calc(100%+.6rem)] hidden max-h-[calc(100vh-100px)] flex-col gap-1 overflow-auto overscroll-contain rounded-md border border-[var(--line)] bg-[var(--surface)] p-4 text-sm font-semibold shadow-[var(--shadow)] group-open:flex min-[901px]:static min-[901px]:flex min-[901px]:max-h-none min-[901px]:flex-row min-[901px]:items-center min-[901px]:overflow-visible min-[901px]:border-0 min-[901px]:bg-transparent min-[901px]:p-0 min-[901px]:shadow-none" aria-label="Main navigation">
                <a class="flex min-h-11 items-center rounded-md bg-[var(--soft)] px-4 py-3" href="{{ url('/') }}" aria-current="page">Home</a>
                <a class="flex min-h-11 items-center rounded-md px-4 py-3 hover:bg-[var(--soft)]" href="#" aria-current="page">Photos</a>

                <details class="nav-dropdown group/dropdown relative" @pointerenter="openOnHover($event)" @pointerleave="closeOnLeave($event)" @focusout="closeOnBlur($event)">
                    <summary class="flex min-h-11 cursor-pointer list-none items-center gap-1 rounded-md px-4 py-3 hover:bg-[var(--soft)] group-open/dropdown:bg-[var(--soft)]">About <svg class="h-4 w-4 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></summary>
                    <div class="rounded-md bg-[var(--soft)] p-2 [&_a]:block [&_a]:rounded-lg [&_a]:p-3 [&_a:hover]:bg-[var(--surface)] min-[901px]:absolute min-[901px]:right-0 min-[901px]:top-full min-[901px]:w-56 min-[901px]:border min-[901px]:border-[var(--line)] min-[901px]:bg-[var(--surface)] min-[901px]:shadow-[var(--shadow)]">
                        <a href="#about">Our mission</a>
                        <a href="#">Officers and board</a>
                        <a href="#">Subspecialty & SIG</a>
                        <a href="#">Chapter Presidents</a>
                        <a href="#">Legacy</a>
                        <a href="#">PSA Hymn</a>
                        <a href="#contact">Contact us</a>
                    </div>
                </details>

                  <details class="nav-dropdown group/dropdown relative" @pointerenter="openOnHover($event)" @pointerleave="closeOnLeave($event)" @focusout="closeOnBlur($event)">
                    <summary class="flex min-h-11 cursor-pointer list-none items-center gap-1 rounded-md px-4 py-3 hover:bg-[var(--soft)] group-open/dropdown:bg-[var(--soft)]">CME Activities <svg class="h-4 w-4 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></summary>
                    <div class="rounded-md bg-[var(--soft)] p-2 [&_a]:block [&_a]:rounded-lg [&_a]:p-3 [&_a:hover]:bg-[var(--surface)] min-[901px]:absolute min-[901px]:right-0 min-[901px]:top-full min-[901px]:w-56 min-[901px]:border min-[901px]:border-[var(--line)] min-[901px]:bg-[var(--surface)] min-[901px]:shadow-[var(--shadow)]">
                        <a href="#">Conventions 2026</a>
                        <a href="#">Tagisan ng Talino 2026</a>
                        <a href="#">Research Forum 2026</a>
                        <a href="#">Interesting Case 2026</a>
                    </div>
                </details>

                <details class="nav-dropdown group/dropdown relative" @pointerenter="openOnHover($event)" @pointerleave="closeOnLeave($event)" @focusout="closeOnBlur($event)">
                    <summary class="flex min-h-11 cursor-pointer list-none items-center gap-1 rounded-md px-4 py-3 hover:bg-[var(--soft)] group-open/dropdown:bg-[var(--soft)]">Explore <svg class="h-4 w-4 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></svg></summary>
                    <div class="rounded-md bg-[var(--soft)] p-2 [&_a]:block [&_a]:rounded-lg [&_a]:p-3 [&_a:hover]:bg-[var(--surface)] min-[901px]:absolute min-[901px]:right-0 min-[901px]:top-full min-[901px]:w-56 min-[901px]:border min-[901px]:border-[var(--line)] min-[901px]:bg-[var(--surface)] min-[901px]:shadow-[var(--shadow)]">
                        <a href="#">Recent events</a>
                    </div>
                </details>
            </nav>
        </details>
        <button x-data type="button" @click="$store.theme.toggle()" :aria-pressed="$store.theme.dark.toString()" aria-label="Dark mode"
            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-[var(--ink)] hover:bg-[var(--soft)]">
            <svg x-show="!$store.theme.dark" class="h-5 w-5 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24"><path d="M20.3 15.6A8.5 8.5 0 0 1 8.4 3.7 8.5 8.5 0 1 0 20.3 15.6Z"/></svg>
            <svg x-show="$store.theme.dark" style="display: none" class="h-5 w-5 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
        </button>
    </div>
</header>
