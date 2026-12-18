@props(['title' => 'Philippine Society of Anesthesiologists', 'featuredEvent' => null])
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="description" content="The Philippine Society of Anesthesiologists brings anesthesiologists together in the pursuit of safe, quality anesthesia care.">
    <title>{{ $title }}</title>
    <x-shared.theme-initializer />
    @livewireScriptConfig
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="mobile-safe-bottom">
    <x-shared.preloader />
    <a class="fixed left-4 top-4 z-[100] bg-[var(--surface)] px-4 py-3 text-[var(--ink)] sr-only focus:not-sr-only" href="#main">Skip to main content</a>
    <x-navigation.header />
    <main id="main" class="page-surface">{{ $slot }}</main>
    <x-shared.footer />
    <x-navigation.mobile :featured-event="$featuredEvent" />
</body>
</html>
