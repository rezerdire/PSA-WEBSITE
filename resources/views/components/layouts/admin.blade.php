<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>PSA administration</title>
    <x-shared.theme-initializer />
    @livewireScriptConfig
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[var(--page)] text-[var(--ink)]">
    <a href="#admin-main" class="sr-only fixed left-4 top-4 z-[100] bg-[var(--surface)] px-4 py-3 text-[var(--ink)] focus:not-sr-only">Skip to main content</a>
    <aside class="fixed inset-y-0 left-0 hidden w-64 flex-col border-r border-[var(--line)] bg-[var(--surface)] px-4 py-6 lg:flex">
        <a href="{{ route('admin.dashboard') }}" class="mb-10 flex items-center gap-3 px-2">
            <img src="{{ asset('images/psa-logo.png') }}" width="44" height="44" alt="" class="h-11 w-11 object-contain">
            <span class="text-sm leading-tight"><strong class="block text-base">PSA</strong>Administration</span>
        </a>
        <x-navigation.admin />
        <a href="{{ route('home') }}" class="mt-auto flex min-h-11 items-center rounded-xl px-4 text-sm font-semibold text-[var(--muted)] hover:bg-[var(--soft)]">View public site <span class="ml-2" aria-hidden="true">↗</span></a>
    </aside>
    <div class="min-w-0 lg:pl-64">
        <header class="relative z-30 border-b border-[var(--line)] bg-[var(--surface)]">
            <div class="mx-auto flex min-h-[72px] max-w-7xl items-center gap-0 px-2 min-[400px]:gap-2 min-[400px]:px-4 sm:px-6 lg:px-10">
                <a href="{{ route('admin.dashboard') }}" class="mr-auto flex min-h-11 shrink-0 items-center gap-2 font-semibold whitespace-nowrap lg:hidden"><img src="{{ asset('images/psa-logo.png') }}" width="36" height="36" alt="" class="h-9 w-9 object-contain"><span>PSA <span class="max-[400px]:hidden">Admin</span></span></a>
                <p class="mr-auto hidden text-sm font-semibold text-[var(--muted)] lg:block">Administration</p>
                <details x-data @keydown.escape.stop="$el.open = false; $el.querySelector('summary').focus()" @click.outside="$el.open = false" class="lg:hidden">
                    <summary class="flex min-h-11 cursor-pointer list-none items-center gap-2 rounded-full px-3 text-sm font-semibold hover:bg-[var(--soft)]">Menu <svg class="h-5 w-5 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24"><path d="M4 8h16M4 16h16"/></svg></summary>
                    <div class="absolute right-4 top-[calc(100%+.5rem)] w-64 max-w-[calc(100vw-2rem)] rounded-md border border-[var(--line)] bg-[var(--surface)] p-2 shadow-[var(--shadow)]"><x-navigation.admin /><a href="{{ route('home') }}" class="mt-1 flex min-h-11 items-center rounded-xl px-4 text-sm font-semibold text-[var(--muted)] hover:bg-[var(--soft)]">View public site <span class="ml-2" aria-hidden="true">↗</span></a></div>
                </details>
                <x-shared.theme-toggle />
                <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="min-h-11 rounded-full border border-[var(--line)] px-4 text-sm font-semibold whitespace-nowrap hover:bg-[var(--soft)]" type="submit">Sign out</button></form>
            </div>
        </header>
        <main id="admin-main" class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-10">{{ $slot }}</main>
    </div>
</body>
</html>
