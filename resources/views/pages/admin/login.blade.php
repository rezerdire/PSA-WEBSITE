<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>Administrator sign in · PSA</title>
    <x-shared.theme-initializer />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireScriptConfig
</head>
<body class="grid min-h-screen place-items-center bg-[var(--page)] px-4 py-12 text-[var(--ink)]">
    <main class="w-full max-w-md rounded-md border border-[var(--line)] bg-[var(--surface)] p-7 shadow-[var(--shadow)] sm:p-10">
        <a href="{{ route('home') }}" class="text-sm font-semibold text-[var(--accent)]">← Philippine Society of Anesthesiologists</a>
        <h1 class="mt-8 text-3xl font-semibold">Administrator sign in</h1>
        <p class="mt-3 text-[var(--muted)]">Sign in to manage events and announcements.</p>
        <form method="POST" action="{{ route('admin.login.store') }}" class="mt-8 grid gap-5">
            @csrf
            <div><label for="email" class="mb-2 block font-semibold">Email</label><input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="username" required class="w-full rounded-xl border border-[var(--line)] bg-[var(--page)] px-4 py-3">@error('email')<p class="mt-2 text-sm font-semibold text-[var(--ink)]" role="alert">{{ $message }}</p>@enderror</div>
            <div><label for="password" class="mb-2 block font-semibold">Password</label><input id="password" name="password" type="password" autocomplete="current-password" required class="w-full rounded-xl border border-[var(--line)] bg-[var(--page)] px-4 py-3">@error('password')<p class="mt-2 text-sm font-semibold text-[var(--ink)]" role="alert">{{ $message }}</p>@enderror</div>
            <button type="submit" class="min-h-12 rounded-xl bg-[var(--ink)] px-5 py-3 font-bold text-[var(--surface)]">Sign in</button>
        </form>
    </main>
</body>
</html>
