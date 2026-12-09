<x-layouts.admin>
    <div class="max-w-3xl">
        <h1 class="text-3xl font-semibold tracking-tight">Dashboard</h1>
        <p class="mt-3 max-w-2xl leading-relaxed text-[var(--muted)]">Manage the society's website content from one place.</p>
        <section class="mt-10 rounded-md border border-[var(--line)] bg-[var(--surface)] p-6 sm:p-8" aria-labelledby="dashboard-events-title">
            <h2 id="dashboard-events-title" class="text-xl font-semibold">Events &amp; programs</h2>
            <p class="mt-3 max-w-xl leading-relaxed text-[var(--muted)]">Create and manage the events and announcements shown on the homepage.</p>
            <a href="{{ route('admin.events.index') }}" class="mt-6 inline-flex min-h-11 items-center gap-2 rounded-full bg-[var(--ink)] px-5 py-2 font-semibold text-[var(--surface)]">Manage events <span aria-hidden="true">→</span></a>
        </section>
    </div>
</x-layouts.admin>
