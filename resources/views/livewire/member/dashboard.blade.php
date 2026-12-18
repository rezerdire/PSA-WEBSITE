<div class="grid gap-6 sm:gap-8">
    <section class="relative isolate overflow-hidden rounded-[1.75rem] bg-[var(--accent)] px-6 py-7 text-white shadow-[var(--shadow)] sm:px-8 sm:py-9" aria-labelledby="dashboard-heading">
        <div class="pointer-events-none absolute -right-20 -top-24 -z-10 h-64 w-64 rounded-full border-[28px] border-white/10"></div>
        <div class="pointer-events-none absolute -bottom-32 right-16 -z-10 h-64 w-64 rounded-full border-[18px] border-white/5"></div>
        <div class="relative flex flex-col gap-8 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-2xl">
                <div class="flex items-center gap-3 text-sm font-semibold text-white/75">
                    @if ($member->approvedPhoto)
                        <img src="{{ route('member.photo', ['member' => $member]) }}" alt="{{ $member->displayName() }} profile photo" width="36" height="36" class="h-9 w-9 rounded-full border border-white/20 object-cover object-top">
                    @else
                        <span class="grid h-9 w-9 place-items-center rounded-full bg-white/15 text-xs font-bold">{{ str($member->first_name)->substr(0, 1)->upper() }}{{ str($member->last_name)->substr(0, 1)->upper() }}</span>
                    @endif
                    <span>Member workspace</span>
                </div>
                <p class="mt-7 text-xs font-bold uppercase tracking-[.18em] text-white/65">Philippine Society of Anesthesiologists</p>
                <h1 id="dashboard-heading" class="mt-2 text-3xl font-semibold tracking-[-.035em] sm:text-4xl">Welcome, {{ $member->first_name }}.</h1>
                <p class="mt-3 max-w-xl text-sm leading-6 text-white/78 sm:text-base">Keep your member profile current while official PSA records remain protected and reviewable.</p>
            </div>
            <div class="flex flex-col items-stretch gap-3 sm:flex-row sm:flex-wrap sm:items-center">
                <span class="inline-flex min-h-10 items-center gap-2 rounded-full bg-white/12 px-3.5 py-2 text-sm font-semibold text-white"><span class="h-2 w-2 rounded-full bg-emerald-300"></span>{{ ucfirst((string) ($member->membership_status ?: 'Active')) }}</span>
                <span class="rounded-full border border-white/20 px-3.5 py-2 font-mono text-xs font-semibold tracking-wide text-white/85">PSA ID {{ $member->member_id_no }}</span>
                <a href="{{ route('member.settings', ['section' => 'personal']) }}" wire:navigate class="inline-flex min-h-11 w-full items-center justify-center rounded-xl bg-white px-4 py-2.5 sm:w-auto text-sm font-bold text-[var(--accent)] transition-transform hover:-translate-y-0.5 hover:bg-white/90 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)] focus-visible:ring-offset-2 focus-visible:ring-offset-[var(--accent)]">Manage profile <span class="ml-2 text-base" aria-hidden="true">→</span></a>
            </div>
        </div>
    </section>

    @if ($pendingRequest)
        <div class="flex items-start gap-3 rounded-2xl border border-amber-300 bg-amber-50 px-4 py-4 text-sm text-amber-950" role="status">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-amber-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M12 8v4m0 4h.01" stroke-linecap="round"/><path d="M10.3 4.7 2.9 17.5A1.7 1.7 0 0 0 4.4 20h15.2a1.7 1.7 0 0 0 1.5-2.5L13.7 4.7a2 2 0 0 0-3.4 0Z"/></svg>
            <p><strong>Profile changes pending review.</strong> Approved values remain unchanged until a reviewer decides each field.</p>
        </div>
    @endif

    <div class="grid items-start gap-6 lg:grid-cols-[minmax(0,1.15fr)_minmax(18rem,.85fr)] lg:gap-8">
        <section class="rounded-2xl border border-[var(--line)] bg-[var(--surface)] p-5 shadow-sm sm:p-8" aria-labelledby="membership-heading">
            <div class="flex flex-col items-start gap-3 border-b border-[var(--line)] pb-5 sm:flex-row sm:justify-between sm:gap-4"><div><p class="text-xs font-bold uppercase tracking-[.16em] text-[var(--accent)]">Official record</p><h2 id="membership-heading" class="mt-2 text-xl font-semibold tracking-[-.02em]">Membership at a glance</h2></div><a href="{{ route('member.settings', ['section' => 'membership']) }}" wire:navigate class="rounded-lg px-2 py-1 text-sm font-semibold text-[var(--accent)] hover:bg-[var(--soft)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)]">View details<span class="ml-1" aria-hidden="true">↗</span></a></div>
            <dl class="mt-7 grid gap-x-8 gap-y-7 sm:grid-cols-2">
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Legal name</dt><dd class="mt-1.5 text-base font-semibold">{{ $member->displayName() }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Membership status</dt><dd class="mt-1.5 text-base font-semibold">{{ $member->membership_status ?: 'Pending source confirmation' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">PRC details</dt><dd class="mt-1.5 text-base font-semibold">{{ $member->prc_license_no ?: 'On file with PSA' }}</dd></div>
                <div><dt class="text-xs font-semibold uppercase tracking-wide text-[var(--muted)]">Chapter</dt><dd class="mt-1.5 text-base font-semibold">{{ $member->chapter?->name ?: 'Not recorded' }}</dd></div>
            </dl>
        </section>

        <section class="rounded-2xl border border-[var(--line)] bg-[var(--surface)] p-5 shadow-sm sm:p-8" aria-labelledby="history-heading">
            <div class="flex flex-col items-start gap-3 border-b border-[var(--line)] pb-5 sm:flex-row sm:justify-between sm:gap-4"><div><p class="text-xs font-bold uppercase tracking-[.16em] text-[var(--accent)]">Requests</p><h2 id="history-heading" class="mt-2 text-xl font-semibold tracking-[-.02em]">Update history</h2></div><a href="{{ route('member.settings', ['section' => 'contact']) }}" wire:navigate class="rounded-lg px-2 py-1 text-sm font-semibold text-[var(--accent)] hover:bg-[var(--soft)] focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-[var(--focus)]">Edit profile<span class="ml-1" aria-hidden="true">→</span></a></div>
            <div class="mt-5 grid gap-2">@forelse ($history as $request)<div class="flex items-center justify-between gap-3 rounded-xl bg-[var(--soft)] px-3.5 py-3 text-sm"><div class="min-w-0"><p class="font-semibold">{{ ucfirst($request->status) }} <span class="font-normal text-[var(--muted)]">· {{ $request->items->count() }} field(s)</span></p><p class="mt-0.5 text-xs text-[var(--muted)]">Submitted {{ $request->created_at->format('M j, Y') }}</p></div><span class="h-2 w-2 shrink-0 rounded-full {{ $request->status === 'approved' ? 'bg-emerald-500' : ($request->status === 'rejected' ? 'bg-red-500' : 'bg-amber-500') }}" aria-hidden="true"></span></div>@empty<p class="rounded-xl bg-[var(--soft)] px-3.5 py-4 text-sm text-[var(--muted)]">No profile updates submitted yet.</p>@endforelse</div>
        </section>
    </div>
</div>
