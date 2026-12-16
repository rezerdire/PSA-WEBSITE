<nav aria-label="Quick navigation" class="fixed inset-x-0 bottom-0 z-[60] border-t border-[var(--line)] bg-[var(--surface)] px-[max(.5rem,env(safe-area-inset-left))] pb-[env(safe-area-inset-bottom)] pr-[max(.5rem,env(safe-area-inset-right))] text-[var(--ink)] shadow-[0_-8px_28px_rgba(25,64,101,.10)] min-[901px]:hidden">
    <div class="mx-auto grid max-w-lg grid-cols-4 gap-1 py-1">
        <a class="flex min-h-14 min-w-11 flex-col items-center justify-center gap-1 rounded-xl text-xs font-semibold hover:bg-[var(--soft)] focus-visible:outline-offset-[-3px]" href="{{ url('/') }}">
            <svg class="h-5 w-5 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><path d="m3 10 9-7 9 7v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><path d="M9 21v-7h6v7"/></svg>
            <span>Home</span>
        </a>
        <a class="flex min-h-14 min-w-11 flex-col items-center justify-center gap-1 rounded-xl text-xs font-semibold hover:bg-[var(--soft)] focus-visible:outline-offset-[-3px]" href="{{ url('/#about') }}">
            <svg class="h-5 w-5 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 11v5m0-8h.01"/></svg>
            <span>About</span>
        </a>

        <a class="flex min-h-14 min-w-11 flex-col items-center justify-center gap-1 rounded-xl text-xs font-semibold hover:bg-[var(--soft)] focus-visible:outline-offset-[-3px]" href="{{ route('conventions.year', ['year' => 2026]) }}" @if(request()->routeIs('conventions.year')) aria-current="page" @endif>
            <svg class="h-5 w-5 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18"/></svg>
            <span>Convention</span>
        </a>
        <a class="flex min-h-14 min-w-11 flex-col items-center justify-center gap-1 rounded-xl text-xs font-semibold hover:bg-[var(--soft)] focus-visible:outline-offset-[-3px]" href="{{ url('/#contact') }}">
            <svg class="h-5 w-5 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m4 7 8 6 8-6"/></svg>
            <span>Contact</span>
        </a>
    </div>
</nav>
