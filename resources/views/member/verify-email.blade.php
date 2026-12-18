<x-layouts.member title="Verify email">
    <div class="mx-auto max-w-lg rounded-3xl border border-[var(--line)] bg-[var(--surface)] p-6 shadow-[var(--shadow)] sm:p-8">
        <p class="text-sm font-semibold uppercase tracking-[.14em] text-[var(--accent)]">One more step</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-[-.03em]">Enter your verification code</h1>
        <p class="mt-4 text-[var(--muted)]">We sent a 6-digit code to {{ auth()->user()->email }}. The code expires in 10 minutes.</p>
        @if (session('status'))<p class="mt-5 rounded-xl bg-[var(--soft)] p-4 text-sm font-semibold" role="status">{{ session('status') }}</p>@endif
        @if ($errors->any())<div class="mt-5 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">{{ $errors->first() }}</div>@endif
        <form method="post" action="{{ route('verification.code') }}" class="mt-6 grid gap-4">
            @csrf
            <label class="grid gap-2 text-sm font-semibold">Verification code<input name="code" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" required class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 text-center text-2xl tracking-[.35em]"></label>
            <button class="min-h-11 rounded-xl bg-[var(--accent)] px-4 py-2 font-semibold text-white hover:opacity-90">Verify code</button>
        </form>
        <form method="post" action="{{ route('verification.send') }}" class="mt-4"><input type="hidden" name="_token" value="{{ csrf_token() }}"><button class="min-h-11 rounded-xl border border-[var(--line)] px-4 py-2 font-semibold hover:bg-[var(--soft)]">Send a new code</button></form>
    </div>
</x-layouts.member>
