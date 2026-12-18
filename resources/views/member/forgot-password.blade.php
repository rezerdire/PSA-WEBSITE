<x-layouts.member title="Reset member password">
    <div class="mx-auto max-w-md rounded-3xl border border-[var(--line)] bg-[var(--surface)] p-6 shadow-[var(--shadow)] sm:p-8">
        <h1 class="text-3xl font-semibold tracking-[-.03em]">Reset your password</h1>
        <p class="mt-3 text-[var(--muted)]">Enter your member account email and we will send a reset link if it matches an account.</p>
        @if (session('status'))<p class="mt-5 rounded-xl bg-[var(--soft)] p-4 text-sm font-semibold" role="status">{{ session('status') }}</p>@endif
        @if ($errors->any())<div class="mt-5 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800" role="alert">{{ $errors->first() }}</div>@endif
        <form method="post" action="{{ route('member.password.email') }}" class="mt-6 grid gap-5">@csrf
            <label class="grid gap-2 text-sm font-semibold">Email<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal"></label>
            <button class="min-h-12 rounded-xl bg-[var(--accent)] px-5 py-3 font-semibold text-white">Send reset link</button>
        </form>
    </div>
</x-layouts.member>
