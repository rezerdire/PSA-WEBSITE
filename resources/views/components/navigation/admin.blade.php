<nav aria-label="Administration" class="grid gap-1 text-sm font-semibold">
    <a href="{{ route('admin.dashboard') }}" @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif @class(['flex min-h-11 items-center gap-3 rounded-xl px-4', 'bg-[var(--soft)] text-[var(--accent)]' => request()->routeIs('admin.dashboard'), 'text-[var(--muted)] hover:bg-[var(--soft)]' => ! request()->routeIs('admin.dashboard')])>
        <svg class="h-5 w-5 shrink-0 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/><rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/></svg>
        Dashboard
    </a>
    <a href="{{ route('admin.events.index') }}" @if (request()->routeIs('admin.events.*')) aria-current="page" @endif @class(['flex min-h-11 items-center gap-3 rounded-xl px-4', 'bg-[var(--soft)] text-[var(--accent)]' => request()->routeIs('admin.events.*'), 'text-[var(--muted)] hover:bg-[var(--soft)]' => ! request()->routeIs('admin.events.*')])>
        <svg class="h-5 w-5 shrink-0 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4m10-4v4M3 10h18"/></svg>
        Events &amp; programs
    </a>
</nav>
