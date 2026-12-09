<div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_minmax(20rem,0.85fr)]">
    <section aria-labelledby="manage-events-title" class="min-w-0">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div><p class="text-sm font-semibold text-[var(--accent)]">PSA administration</p><h1 id="manage-events-title" class="mt-2 text-3xl font-semibold sm:text-4xl">Events &amp; programs</h1><p class="mt-3 text-[var(--muted)]">Manage what appears on the homepage.</p></div>
            <button type="button" wire:click="clearForm" class="min-h-11 rounded-full border border-[var(--line)] px-4 font-semibold">New event</button>
        </div>
        @if (session('message')) <p role="status" class="mt-6 rounded-xl bg-[var(--soft)] px-4 py-3">{{ session('message') }}</p> @endif
        <div class="mt-8 space-y-4">
            @forelse ($events as $event)
                <article wire:key="event-{{ $event->id }}" class="rounded-2xl border border-[var(--line)] bg-[var(--surface)] p-5">
                    <div class="flex flex-wrap items-start justify-between gap-3"><div><p class="text-sm font-semibold text-[var(--muted)]">{{ $event->category }} · {{ ucfirst($event->status) }}@if ($event->is_featured) · Featured @endif</p><h2 class="mt-2 text-xl font-semibold">{{ $event->title }}</h2>@if ($event->event_date)<p class="mt-2 text-sm text-[var(--muted)]">{{ $event->event_date->format('F j, Y') }}</p>@endif</div><span class="text-sm text-[var(--muted)]">Order {{ $event->sort_order }}</span></div>
                    <div class="mt-5 flex flex-wrap gap-2 text-sm font-semibold">
                        <button type="button" wire:click="edit({{ $event->id }})" class="min-h-11 rounded-lg bg-[var(--soft)] px-4">Edit</button>
                        @if ($event->status !== 'published')<button type="button" wire:click="setStatus({{ $event->id }}, 'published')" class="min-h-11 rounded-lg border border-[var(--line)] px-4">Publish</button>@else<button type="button" wire:click="setStatus({{ $event->id }}, 'draft')" class="min-h-11 rounded-lg border border-[var(--line)] px-4">Unpublish</button>@endif
                        @if ($event->status !== 'archived')<button type="button" wire:click="setStatus({{ $event->id }}, 'archived')" class="min-h-11 rounded-lg border border-[var(--line)] px-4">Archive</button>@endif
                        <button type="button" wire:click="delete({{ $event->id }})" wire:confirm="Delete this event and its poster? This cannot be undone." class="min-h-11 rounded-lg border border-[var(--line)] px-4">Delete</button>
                    </div>
                </article>
            @empty
                <p class="rounded-2xl border border-[var(--line)] bg-[var(--surface)] p-6 text-[var(--muted)]">No events yet. Create one using the form.</p>
            @endforelse
        </div>
    </section>
    <section aria-labelledby="event-form-title" class="min-w-0 rounded-3xl border border-[var(--line)] bg-[var(--surface)] p-6 shadow-[var(--shadow)] sm:p-8">
        <h2 id="event-form-title" class="text-2xl font-semibold">{{ $editingId ? 'Edit event' : 'Create event' }}</h2>
        <p class="mt-2 text-sm text-[var(--muted)]">Only published events appear on the homepage.</p>
        <form wire:submit="save" class="mt-6 grid gap-5">
            @foreach (['title' => 'Title', 'category' => 'Category', 'location' => 'Location', 'ctaLabel' => 'Button label', 'ctaUrl' => 'Button URL'] as $field => $label)
                <div><label for="event-{{ $field }}" class="mb-2 block font-semibold">{{ $label }}@if (in_array($field, ['title', 'category'])) <span aria-hidden="true">*</span>@endif</label><input id="event-{{ $field }}" wire:model="{{ $field }}" type="{{ $field === 'ctaUrl' ? 'url' : 'text' }}" @if (in_array($field, ['title', 'category'])) required @endif @if ($field === 'ctaUrl') placeholder="https://..." @endif class="w-full rounded-xl border border-[var(--line)] bg-[var(--page)] px-4 py-3">@error($field)<p class="mt-2 text-sm font-semibold text-[var(--ink)]" role="alert">{{ $message }}</p>@enderror</div>
            @endforeach
            <div><label for="event-description" class="mb-2 block font-semibold">Description</label><textarea id="event-description" wire:model="description" rows="4" class="w-full rounded-xl border border-[var(--line)] bg-[var(--page)] px-4 py-3"></textarea>@error('description')<p class="mt-2 text-sm font-semibold text-[var(--ink)]" role="alert">{{ $message }}</p>@enderror</div>
            <div class="grid gap-5 sm:grid-cols-2"><div><label for="event-date" class="mb-2 block font-semibold">Event date</label><input id="event-date" wire:model="eventDate" type="date" class="w-full rounded-xl border border-[var(--line)] bg-[var(--page)] px-4 py-3">@error('eventDate')<p class="mt-2 text-sm font-semibold text-[var(--ink)]" role="alert">{{ $message }}</p>@enderror</div><div><label for="event-deadline" class="mb-2 block font-semibold">Deadline</label><input id="event-deadline" wire:model="deadline" type="date" class="w-full rounded-xl border border-[var(--line)] bg-[var(--page)] px-4 py-3">@error('deadline')<p class="mt-2 text-sm font-semibold text-[var(--ink)]" role="alert">{{ $message }}</p>@enderror</div></div>
            <div><label for="event-poster" class="mb-2 block font-semibold">Poster</label><p id="poster-hint" class="mb-2 text-sm text-[var(--muted)]">JPEG, PNG or WebP; up to 10 MB. Portrait, landscape and square images are supported.</p><input id="event-poster" wire:model="poster" type="file" accept="image/jpeg,image/png,image/webp" aria-describedby="poster-hint" class="block w-full text-sm"><p wire:loading wire:target="poster" role="status" class="mt-2 text-sm">Uploading poster…</p>@error('poster')<p class="mt-2 text-sm font-semibold text-[var(--ink)]" role="alert">{{ $message }}</p>@enderror
                @if ($poster && $poster->isPreviewable())<img src="{{ $poster->temporaryUrl() }}" alt="Selected poster preview" class="mt-4 max-h-64 w-auto max-w-full object-contain">@elseif ($editingEvent?->poster_path)<img src="{{ route('events.poster', ['event' => $editingEvent, 'variant' => 'display']) }}" alt="{{ $editingEvent->poster_alt }}" class="mt-4 max-h-64 w-auto max-w-full object-contain">@endif
            </div>
            <div><label for="event-poster-alt" class="mb-2 block font-semibold">Poster description</label><input id="event-poster-alt" wire:model="posterAlt" type="text" class="w-full rounded-xl border border-[var(--line)] bg-[var(--page)] px-4 py-3"><p class="mt-2 text-sm text-[var(--muted)]">Describe the poster for visitors using a screen reader.</p>@error('posterAlt')<p class="mt-2 text-sm font-semibold text-[var(--ink)]" role="alert">{{ $message }}</p>@enderror</div>
            <div class="grid gap-5 sm:grid-cols-2"><div><label for="event-order" class="mb-2 block font-semibold">Display order</label><input id="event-order" wire:model="sortOrder" type="number" class="w-full rounded-xl border border-[var(--line)] bg-[var(--page)] px-4 py-3">@error('sortOrder')<p class="mt-2 text-sm font-semibold text-[var(--ink)]" role="alert">{{ $message }}</p>@enderror</div><div><label for="event-status" class="mb-2 block font-semibold">Status</label><select id="event-status" wire:model="status" class="w-full rounded-xl border border-[var(--line)] bg-[var(--page)] px-4 py-3"><option value="draft">Draft</option><option value="published">Published</option><option value="archived">Archived</option></select>@error('status')<p class="mt-2 text-sm font-semibold text-[var(--ink)]" role="alert">{{ $message }}</p>@enderror</div></div>
            <label class="flex min-h-11 items-center gap-3 font-semibold"><input type="checkbox" wire:model="featured" class="h-5 w-5"> Feature this event</label>
            <button type="submit" wire:loading.attr="disabled" wire:target="save,poster" class="min-h-12 rounded-xl bg-[var(--ink)] px-5 py-3 font-bold text-[var(--surface)] disabled:opacity-50">Save event</button>
        </form>
    </section>
</div>
