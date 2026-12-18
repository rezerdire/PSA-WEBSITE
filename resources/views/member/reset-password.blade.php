<x-layouts.member title="Set new member password">
    <div class="mx-auto max-w-md rounded-3xl border border-[var(--line)] bg-[var(--surface)] p-6 shadow-[var(--shadow)] sm:p-8">
        <h1 class="text-3xl font-semibold tracking-[-.03em]">Set a new password</h1>
        @if ($errors->any())<div class="mt-5 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-800" role="alert">{{ $errors->first() }}</div>@endif
        <form method="post" action="{{ route('member.password.update') }}" class="mt-6 grid gap-5">@csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <label class="grid gap-2 text-sm font-semibold">Email<input name="email" type="email" value="{{ old('email', $email) }}" autocomplete="email" required class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal"></label>
            <label class="grid gap-2 text-sm font-semibold">New password<input name="password" type="password" autocomplete="new-password" required class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal"></label>
            <label class="grid gap-2 text-sm font-semibold">Confirm password<input name="password_confirmation" type="password" autocomplete="new-password" required class="min-h-12 rounded-xl border border-[var(--line)] bg-[var(--surface)] px-4 font-normal"></label>
            <button class="min-h-12 rounded-xl bg-[var(--accent)] px-5 py-3 font-semibold text-white">Reset password</button>
        </form>
    </div>
</x-layouts.member>
