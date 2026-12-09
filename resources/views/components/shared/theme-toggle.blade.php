<button x-data type="button" @click="$store.theme.toggle()" :aria-pressed="$store.theme.dark.toString()" aria-label="Dark mode"
    class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full text-[var(--ink)] hover:bg-[var(--soft)]">
    <svg x-show="!$store.theme.dark" class="h-5 w-5 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24"><path d="M20.3 15.6A8.5 8.5 0 0 1 8.4 3.7 8.5 8.5 0 1 0 20.3 15.6Z"/></svg>
    <svg x-show="$store.theme.dark" style="display: none" class="h-5 w-5 fill-none stroke-current stroke-[1.8]" aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M2 12h2m16 0h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
</button>
