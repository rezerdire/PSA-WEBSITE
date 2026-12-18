@props(['title' => 'Member portal', 'active' => null])
@php
    $memberUser = auth()->user();
    $memberRecord = $memberUser?->member;
    $memberPhoto = $memberRecord?->approvedPhoto;
    $initials = $memberUser
        ? collect(explode(' ', trim((string) $memberUser->name)))->filter()->take(2)->map(fn (string $part): string => str($part)->substr(0, 1)->upper())->implode('')
        : '';
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>{{ $title }} · Philippine Society of Anesthesiologists</title>
    <x-shared.theme-initializer />
    @livewireStyles
    @livewireScriptConfig
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden bg-[var(--page)] text-[var(--ink)] antialiased">
    @auth
        <div x-data="{ sidebarOpen: false, sidebarCollapsed: false, profileOpen: false }" class="min-h-screen lg:flex">
            <div x-cloak x-show="sidebarOpen" x-transition.opacity class="fixed inset-0 z-40 bg-slate-950/35 lg:hidden" aria-hidden="true" @click="sidebarOpen = false"></div>

            <aside
                class="fixed inset-y-0 left-0 z-50 flex w-[min(270px,calc(100vw-1rem))] -translate-x-full flex-col border-r border-[var(--line)] bg-[var(--surface)] transition-[width,transform] duration-200 ease-out lg:static lg:translate-x-0"
                :class="[sidebarOpen ? 'translate-x-0' : '-translate-x-full', sidebarCollapsed ? 'lg:w-[88px]' : 'lg:w-[270px]']"
                aria-label="Member portal navigation"
            >
                <div class="flex h-[76px] items-center justify-between border-b border-[var(--line)] px-5">
                    <a href="{{ route('member.dashboard') }}" class="flex min-w-0 items-center gap-3" @click="sidebarOpen = false">
                        <img src="{{ asset('images/branding/psa-logo.png') }}" alt="PSA" width="40" height="40" class="h-10 w-10 shrink-0 object-contain">
                        <span x-show="!sidebarCollapsed" x-transition.opacity class="min-w-0 text-sm font-semibold tracking-[-.01em]">PSA Members</span>
                    </a>
                    <button type="button" class="rounded-lg p-2 text-[var(--muted)] hover:bg-[var(--soft)] lg:hidden" aria-label="Close navigation" @click="sidebarOpen = false">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m6 6 12 12M18 6 6 18" stroke-linecap="round"/></svg>
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto px-3 py-6">
                    <p x-show="!sidebarCollapsed" class="px-3 pb-3 text-[10px] font-bold uppercase tracking-[.18em] text-[var(--muted)]">Workspace</p>
                    <nav class="grid gap-1" aria-label="Workspace modules">
                        <a href="{{ route('member.dashboard') }}" @click="sidebarOpen = false" @class([
                            'group flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-semibold transition-colors',
                            'bg-[var(--soft)] text-[var(--accent)]' => $active === 'dashboard',
                            'text-[var(--muted)] hover:bg-[var(--soft)] hover:text-[var(--ink)]' => $active !== 'dashboard',
                        ]) aria-current="{{ $active === 'dashboard' ? 'page' : 'false' }}">
                            <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7"><path d="m4 10 8-6 8 6v9a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-9Z"/><path d="M9 20v-6h6v6"/></svg>
                            <span x-show="!sidebarCollapsed" x-transition.opacity>Dashboard</span>
                        </a>
                        <a href="{{ route('member.settings') }}" @click="sidebarOpen = false" @class([
                            'group flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-semibold transition-colors',
                            'bg-[var(--soft)] text-[var(--accent)]' => $active === 'settings',
                            'text-[var(--muted)] hover:bg-[var(--soft)] hover:text-[var(--ink)]' => $active !== 'settings',
                        ]) aria-current="{{ $active === 'settings' ? 'page' : 'false' }}">
                            <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M12 3v2M12 19v2M4.22 4.22l1.42 1.42M18.36 18.36l1.42 1.42M3 12h2M19 12h2M4.22 19.78l1.42-1.42M18.36 5.64l1.42-1.42"/><circle cx="12" cy="12" r="3.5"/><circle cx="12" cy="12" r="8"/></svg>
                            <span x-show="!sidebarCollapsed" x-transition.opacity>Account settings</span>
                        </a>
                    </nav>
                </div>

                <div class="border-t border-[var(--line)] p-3">
                    <button type="button" class="hidden min-h-10 w-full items-center justify-center rounded-xl text-[var(--muted)] hover:bg-[var(--soft)] lg:flex" :aria-label="sidebarCollapsed ? 'Expand navigation' : 'Collapse navigation'" @click="sidebarCollapsed = !sidebarCollapsed">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m14 7-5 5 5 5" stroke-linecap="round" stroke-linejoin="round"/><path d="M20 5v14" stroke-linecap="round"/></svg>
                        <span x-show="!sidebarCollapsed" class="ml-2 text-xs font-semibold">Collapse</span>
                    </button>
                </div>
            </aside>

            <div class="min-w-0 flex-1">
                <header class="sticky top-0 z-30 border-b border-[var(--line)] bg-[var(--surface)]/95 backdrop-blur">
                    <div class="flex min-h-[68px] items-center justify-between gap-3 px-3 sm:min-h-[76px] sm:gap-4 sm:px-6 lg:px-10">
                        <div class="flex min-w-0 items-center gap-3">
                            <button type="button" class="rounded-xl border border-[var(--line)] p-2.5 text-[var(--muted)] hover:bg-[var(--soft)] lg:hidden" aria-label="Open navigation" @click="sidebarOpen = true">
                                <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M4 7h16M4 12h16M4 17h16" stroke-linecap="round"/></svg>
                            </button>
                            <div class="min-w-0">
                                <p class="truncate text-lg font-semibold tracking-[-.02em]">{{ $title }}</p>
                                <p class="hidden text-xs text-[var(--muted)] sm:block">Philippine Society of Anesthesiologists</p>
                            </div>
                        </div>
                        <div class="relative shrink-0" @click.outside="profileOpen = false">
                            <button type="button" class="flex items-center gap-3 rounded-xl p-1.5 pr-2 text-left hover:bg-[var(--soft)]" aria-haspopup="menu" :aria-expanded="profileOpen" @click="profileOpen = !profileOpen">
                                @if ($memberPhoto)
                                    <img src="{{ route('member.photo', ['member' => $memberRecord]) }}" alt="{{ $memberUser->name }} profile photo" width="40" height="40" class="h-10 w-10 rounded-full object-cover object-top">
                                @else
                                    <span class="grid h-10 w-10 place-items-center rounded-full bg-[var(--accent)] text-sm font-bold text-white">{{ $initials }}</span>
                                @endif
                                <span class="hidden max-w-40 sm:block"><span class="block truncate text-sm font-semibold">{{ $memberUser->name }}</span><span class="block truncate text-xs text-[var(--muted)]">{{ $memberUser->email }}</span></span>
                                <svg viewBox="0 0 24 24" class="hidden h-4 w-4 text-[var(--muted)] sm:block" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m6 9 6 6 6-6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <div x-cloak x-show="profileOpen" x-transition.origin.top.right class="absolute right-0 top-14 z-50 w-60 rounded-2xl border border-[var(--line)] bg-[var(--surface)] p-2 shadow-[var(--shadow)]" role="menu">
                                <a href="{{ route('member.settings') }}" class="flex min-h-11 items-center gap-3 rounded-xl px-3 text-sm font-semibold hover:bg-[var(--soft)]" role="menuitem" @click="profileOpen = false">
                                    <svg viewBox="0 0 24 24" class="h-4 w-4 text-[var(--muted)]" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="8" r="3"/><path d="M5 20a7 7 0 0 1 14 0"/></svg> Account settings
                                </a>
                                <form method="post" action="{{ route('member.logout') }}">@csrf<button class="flex min-h-11 w-full items-center gap-3 rounded-xl px-3 text-left text-sm font-semibold text-[var(--muted)] hover:bg-[var(--soft)] hover:text-[var(--ink)]" role="menuitem">
                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M10 5H5v14h5M14 8l4 4-4 4M18 12H9" stroke-linecap="round" stroke-linejoin="round"/></svg> Log out
                                </button></form>
                            </div>
                        </div>
                    </div>
                </header>
                <main class="mx-auto w-full max-w-[1440px] px-3 pb-28 pt-6 sm:px-6 sm:pb-28 sm:pt-10 lg:px-10 lg:py-12">{{ $slot }}</main>
                <nav class="fixed inset-x-0 bottom-0 z-40 border-t border-[var(--line)] bg-[var(--surface)]/95 px-3 pb-[env(safe-area-inset-bottom)] shadow-[0_-10px_30px_rgba(16,46,74,.08)] backdrop-blur lg:hidden" aria-label="Mobile navigation">
                    <div class="mx-auto grid max-w-md grid-cols-2 gap-2">
                        <a href="{{ route('member.dashboard') }}" wire:navigate @class([
                            'flex min-h-16 flex-col items-center justify-center gap-1 rounded-xl px-3 py-2 text-xs font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)]',
                            'bg-[var(--soft)] text-[var(--accent)]' => $active === 'dashboard',
                            'text-[var(--muted)] hover:bg-[var(--soft)] hover:text-[var(--ink)]' => $active !== 'dashboard',
                        ]) @if ($active === 'dashboard') aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="m4 10 8-6 8 6v9a1 1 0 0 1-1 1H5a1 1 0 0 1-1-1v-9Z"/><path d="M9 20v-6h6v6"/></svg>
                            <span>Home</span>
                        </a>
                        <a href="{{ route('member.settings') }}" wire:navigate @class([
                            'flex min-h-16 flex-col items-center justify-center gap-1 rounded-xl px-3 py-2 text-xs font-semibold transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)]',
                            'bg-[var(--soft)] text-[var(--accent)]' => $active === 'settings',
                            'text-[var(--muted)] hover:bg-[var(--soft)] hover:text-[var(--ink)]' => $active !== 'settings',
                        ]) @if ($active === 'settings') aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="3.5"/><path d="M12 3v2M12 19v2M4.2 4.2l1.4 1.4M18.4 18.4l1.4 1.4M3 12h2M19 12h2M4.2 19.8l1.4-1.4M18.4 5.6l1.4-1.4"/><circle cx="12" cy="12" r="8"/></svg>
                            <span>Settings</span>
                        </a>
                    </div>
                </nav>
            </div>
        </div>
    @else
        <header class="border-b border-[var(--line)] bg-[var(--surface)]">
            <div class="mx-auto flex min-h-16 w-[min(1100px,calc(100%-2rem))] items-center justify-between gap-4">
                <a href="{{ url('/') }}" class="flex items-center gap-3 font-semibold"><img src="{{ asset('images/branding/psa-logo.png') }}" alt="PSA" width="40" height="40" class="h-10 w-10 object-contain"><span class="text-sm">PSA Member Portal</span></a>
                <a href="{{ route('member.login') }}" class="min-h-11 rounded-lg px-4 py-2 text-sm font-semibold hover:bg-[var(--soft)]">Member sign in</a>
            </div>
        </header>
        <main class="mx-auto w-[min(1100px,calc(100%-2rem))] py-10 sm:py-16">{{ $slot }}</main>
    @endauth
</body>
</html>
