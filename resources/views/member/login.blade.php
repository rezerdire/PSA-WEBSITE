<x-layouts.member title="Member sign in">
    <div class="mx-auto max-w-md rounded-3xl border border-[var(--line)] bg-[var(--surface)] p-6 shadow-[var(--shadow)] sm:p-8">
        <p class="text-sm font-semibold uppercase tracking-[.14em] text-[var(--accent)]">Member portal</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-[-.03em]">Sign in to your account</h1>
        <p class="mt-3 text-[var(--muted)]">Use your verified account email. Official membership contact details remain separate from login credentials.</p>
        @if (session('status'))<p class="mt-5 rounded-xl bg-[var(--soft)] p-4 text-sm font-semibold" role="status">{{ session('status') }}</p>@endif
        @if ($errors->any())<div class="mt-5 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800" role="alert">{{ $errors->first() }}</div>@endif
        <form method="post" action="{{ route('member.login.store') }}" class="mt-6 grid gap-5">@csrf
            <label class="grid gap-2 text-sm font-semibold">Email<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 text-base font-normal"></label>
            <label class="grid gap-2 text-sm font-semibold">Password<input name="password" type="password" autocomplete="current-password" required class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 text-base font-normal"></label>
            <label class="flex items-center gap-3 text-sm"><input name="remember" type="checkbox" value="1" class="h-4 w-4"> Remember me</label>
            <button class="min-h-12 rounded-xl bg-[var(--accent)] px-5 py-3 font-semibold text-white hover:opacity-90">Sign in</button>
            <a class="text-center text-sm font-semibold text-[var(--accent)] underline underline-offset-4" href="{{ route('member.password.request') }}">Forgot password?</a>
        </form>
        <p class="mt-6 text-sm text-[var(--muted)]">First time here? <a class="font-semibold text-[var(--accent)] underline underline-offset-4" href="{{ route('member.activate') }}">Activate your member account</a>.</p>
    </div>
</x-layouts.member>
