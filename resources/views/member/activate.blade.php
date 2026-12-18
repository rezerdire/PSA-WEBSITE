<x-layouts.member title="Activate member account">
    <div class="mx-auto max-w-md rounded-3xl border border-[var(--line)] bg-[var(--surface)] p-6 shadow-[var(--shadow)] sm:p-8">
        <p class="text-sm font-semibold uppercase tracking-[.14em] text-[var(--accent)]">Verified ownership</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-[-.03em]">Activate your member account</h1>
        <p class="mt-3 text-[var(--muted)]">Use the email already recorded on your approved PSA membership record. We will send a verification code before portal access is enabled.</p>
        @if ($errors->any())<div class="mt-5 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800" role="alert">{{ $errors->first() }}</div>@endif
        <form method="post" action="{{ route('member.activate.store') }}" class="mt-6 grid gap-5">@csrf
            <label class="grid gap-2 text-sm font-semibold">Official member email<input name="email" type="email" value="{{ old('email') }}" autocomplete="email" required class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 text-base font-normal"></label>
            <label class="grid gap-2 text-sm font-semibold">Create password<input name="password" type="password" autocomplete="new-password" required class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 text-base font-normal"></label>
            <label class="grid gap-2 text-sm font-semibold">Confirm password<input name="password_confirmation" type="password" autocomplete="new-password" required class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 text-base font-normal"></label>
            <button class="min-h-12 rounded-xl bg-[var(--accent)] px-5 py-3 font-semibold text-white hover:opacity-90">Start activation</button>
        </form>
        <p class="mt-6 text-sm text-[var(--muted)]">Email does not match? Contact the PSA Secretariat or request an administrator review.</p>
    </div>
</x-layouts.member>
