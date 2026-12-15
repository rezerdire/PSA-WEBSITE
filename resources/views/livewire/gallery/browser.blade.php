<div
    x-data="{
        filtersOpen: false,
        lastOpenerId: null,
        rememberOpener(event) {
            this.lastOpenerId = event.currentTarget.id;
        },
        focusDialog() {
            this.$nextTick(() => this.$refs.closeButton?.focus());
        },
        closeDialog() {
            const openerId = this.lastOpenerId;
            $wire.closePhoto().then(() => {
                window.setTimeout(() => document.getElementById(openerId)?.focus(), 0);
            });
        },
        trapFocus(event) {
            const focusable = [...this.$el.querySelectorAll('button, a[href]')];
            const first = focusable[0];
            const last = focusable[focusable.length - 1];

            if (event.shiftKey && document.activeElement === first) {
                event.preventDefault();
                last?.focus();
            } else if (! event.shiftKey && document.activeElement === last) {
                event.preventDefault();
                first?.focus();
            }
        }
    }"
    @keydown.escape.window="if ($wire.activePhotoId) closeDialog()"
    class="space-y-10"
>
    <div class="space-y-4" data-gallery-reveal>
    <div class="flex items-center justify-between gap-4 sm:hidden" data-gallery-reveal>
        <p class="text-sm font-semibold text-[var(--ink)]">Refine the gallery</p>
        <button type="button" x-on:click="filtersOpen = ! filtersOpen" class="min-h-11 rounded-sm border border-[var(--line)] bg-[var(--surface)] px-4 text-sm font-semibold text-[var(--ink)] hover:border-[var(--accent)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--accent)]" :aria-expanded="filtersOpen.toString()" aria-controls="gallery-filters">
            <span x-text="filtersOpen ? 'Hide filters' : 'Filter gallery'"></span>
        </button>
    </div>

        <div id="gallery-filters" x-bind:style="filtersOpen ? 'display: grid' : ''" class="hidden gap-4 rounded-md border border-[var(--line)] bg-[var(--surface)] p-4 sm:grid sm:grid-cols-2 sm:border-0 sm:bg-transparent sm:p-0 lg:grid-cols-4" data-gallery-reveal>
            <div>
                <label for="gallery-album" class="mb-2 block text-xs font-semibold uppercase tracking-[.14em] text-[var(--muted)]">Album</label>
                <select id="gallery-album" wire:model.live="albumId" class="min-h-12 w-full rounded-sm border border-[var(--line)] bg-[var(--surface)] px-4 text-sm text-[var(--ink)] focus:border-[var(--accent)] focus:outline-none">
                    <option value="">All albums</option>
                    @foreach ($albums as $album)
                        <option value="{{ $album->id }}">{{ $album->title }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="gallery-year" class="mb-2 block text-xs font-semibold uppercase tracking-[.14em] text-[var(--muted)]">Year</label>
                <select id="gallery-year" wire:model.live="year" class="min-h-12 w-full rounded-sm border border-[var(--line)] bg-[var(--surface)] px-4 text-sm text-[var(--ink)] focus:border-[var(--accent)] focus:outline-none">
                    <option value="">All years</option>
                    @foreach ($years as $availableYear)
                        <option value="{{ $availableYear }}">{{ $availableYear }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="gallery-day" class="mb-2 block text-xs font-semibold uppercase tracking-[.14em] text-[var(--muted)]">Event day</label>
                <select id="gallery-day" wire:model.live="dayId" @disabled($days->isEmpty()) class="min-h-12 w-full rounded-sm border border-[var(--line)] bg-[var(--surface)] px-4 text-sm text-[var(--ink)] focus:border-[var(--accent)] focus:outline-none disabled:cursor-not-allowed disabled:opacity-60">
                    <option value="">{{ $days->isEmpty() ? 'Choose an album first' : 'All days' }}</option>
                    @foreach ($days as $day)
                        <option value="{{ $day->id }}">{{ $day->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="gallery-category" class="mb-2 block text-xs font-semibold uppercase tracking-[.14em] text-[var(--muted)]">Category</label>
                <select id="gallery-category" wire:model.live="categoryId" @disabled($categories->isEmpty()) class="min-h-12 w-full rounded-sm border border-[var(--line)] bg-[var(--surface)] px-4 text-sm text-[var(--ink)] focus:border-[var(--accent)] focus:outline-none disabled:cursor-not-allowed disabled:opacity-60">
                    <option value="">{{ $categories->isEmpty() ? 'Choose an album first' : 'All categories' }}</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-between gap-3 text-sm text-[var(--muted)]" aria-live="polite">
        <span wire:loading>Updating gallery…</span>
        <span wire:loading.remove>Showing {{ $photos->firstItem() ?? 0 }}–{{ $photos->lastItem() ?? 0 }} of {{ $photos->total() }} {{ $photos->total() === 1 ? 'photo' : 'photos' }}</span>
        @if (! $albumId)
            <span>Choose an album to filter by day or category.</span>
        @endif
        @if ($albumId || $year || $dayId || $categoryId)
            <button type="button" wire:click="clearFilters" class="font-semibold text-[var(--accent)] underline decoration-[var(--accent)] underline-offset-4 hover:text-[var(--ink)]">Clear filters</button>
        @endif
    </div>

    @if ($albums->isNotEmpty() && ! $albumId)
        <section data-gallery-reveal aria-labelledby="gallery-albums-heading">
            <div class="mb-4 flex items-end justify-between gap-4">
                <div>
                    <h2 id="gallery-albums-heading" class="text-2xl font-semibold tracking-[-.03em] text-[var(--ink)]">Browse albums</h2>
                    <p class="mt-1 text-sm text-[var(--muted)]">{{ $albums->count() }} published {{ $albums->count() === 1 ? 'album' : 'albums' }}</p>
                </div>
            </div>
            <div class="grid max-w-6xl gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($albums as $album)
                    <button type="button" wire:click="$set('albumId', {{ $album->id }})" class="group overflow-hidden rounded-md border border-[var(--line)] bg-[var(--surface)] text-left transition duration-300 hover:-translate-y-1 hover:border-[var(--accent)] focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--accent)]">
                        @if ($album->coverPhoto)
                            <img src="{{ $album->coverPhoto->url('thumbnail') }}" alt="{{ $album->title }}" class="aspect-[16/9] w-full object-cover transition duration-500 group-hover:scale-105" loading="lazy">
                        @else
                            <div class="flex aspect-[16/9] items-center justify-center bg-[var(--soft)] text-xs uppercase tracking-[.16em] text-[var(--muted)]">No cover yet</div>
                        @endif
                        <span class="block p-4">
                            <span class="flex items-start justify-between gap-3">
                                <span class="block text-sm font-semibold text-[var(--ink)]">{{ $album->title }}</span>
                                @if ($album->year)
                                    <span class="shrink-0 text-xs font-semibold tabular-nums text-[var(--accent)]">{{ $album->year }}</span>
                                @endif
                            </span>
                            <span class="mt-1 block text-xs uppercase tracking-[.14em] text-[var(--muted)]">{{ $album->photos_count }} photos</span>
                        </span>
                    </button>
                @endforeach
            </div>
        </section>
    @elseif ($albumId && $selectedAlbum)
        <div class="flex flex-wrap items-center justify-between gap-4 rounded-md border border-[var(--line)] bg-[var(--soft)] px-5 py-4" data-gallery-reveal>
            <div>
                <p class="text-xs font-semibold uppercase tracking-[.14em] text-[var(--muted)]">Selected album</p>
                <h2 class="mt-1 text-xl font-semibold tracking-[-.02em] text-[var(--ink)]">{{ $selectedAlbum->title }}</h2>
            </div>
            <button type="button" wire:click="clearFilters" class="rounded-sm border border-[var(--line)] bg-[var(--surface)] px-4 py-2 text-sm font-semibold text-[var(--ink)] hover:border-[var(--accent)]">Browse all albums</button>
        </div>
    @endif

    <div wire:loading.class="opacity-60" class="grid grid-cols-1 items-start gap-4 sm:grid-cols-2 lg:grid-cols-3" data-gallery-reveal>
        @forelse ($photos as $photo)
            <button id="gallery-photo-{{ $photo->id }}" type="button" wire:click="openPhoto({{ $photo->id }})" x-on:click="rememberOpener($event)" wire:key="gallery-photo-{{ $photo->id }}" class="group relative block w-full overflow-hidden rounded-md border border-[var(--line)] bg-[var(--soft)] text-left focus:outline-none focus-visible:ring-2 focus-visible:ring-[var(--accent)]">
                <img src="{{ $photo->url('thumbnail') }}" alt="{{ $photo->alt_text ?: $photo->title ?: $photo->original_filename }}" class="block h-auto w-full transition duration-500 group-hover:scale-[1.02]" loading="lazy">
                <span class="pointer-events-none absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/75 to-transparent p-4 pt-12 text-sm font-medium text-white opacity-100 transition sm:opacity-0 sm:group-hover:opacity-100 sm:group-focus-visible:opacity-100">
                    <span class="block truncate">{{ $photo->title ?: $photo->original_filename }}</span>
                    @if ($photo->day || $photo->category)
                        <span class="mt-1 block text-xs font-normal text-white/75">{{ $photo->day?->name }}{{ $photo->day && $photo->category ? ' · ' : '' }}{{ $photo->category?->name }}</span>
                    @endif
                </span>
            </button>
        @empty
            <div class="col-span-full rounded-md border border-dashed border-[var(--line)] p-12 text-center text-sm text-[var(--muted)]">
                <p>No published photos match these filters.</p>
                @if ($albumId || $year || $dayId || $categoryId)
                    <button type="button" wire:click="clearFilters" class="mt-4 font-semibold text-[var(--accent)] underline underline-offset-4">Clear filters</button>
                @endif
            </div>
        @endforelse
    </div>

    @if ($photos->hasPages())
        @php
            $startPage = max(1, $photos->currentPage() - 1);
            $endPage = min($photos->lastPage(), $photos->currentPage() + 1);
        @endphp
        <nav class="grid grid-cols-3 items-center gap-3 border-t border-[var(--line)] pt-5 sm:flex sm:flex-wrap sm:justify-between sm:gap-4" aria-label="Gallery pages">
            <button type="button" wire:click="previousPage" wire:loading.attr="disabled" @disabled($photos->onFirstPage()) class="min-h-11 rounded-sm border border-[var(--line)] px-3 text-sm font-semibold text-[var(--ink)] transition hover:border-[var(--accent)] disabled:cursor-not-allowed disabled:opacity-40 sm:px-4">Previous</button>
            <div class="flex min-w-0 items-center justify-center gap-1 overflow-x-auto" aria-label="Page selection">
                @if ($startPage > 1)
                    <button type="button" wire:click="gotoPage(1)" class="hidden h-10 min-w-10 place-items-center rounded-sm px-3 text-sm text-[var(--muted)] hover:bg-[var(--soft)] hover:text-[var(--ink)] sm:grid">1</button>
                    @if ($startPage > 2)
                        <span class="hidden px-1 text-[var(--muted)] sm:inline" aria-hidden="true">…</span>
                    @endif
                @endif
                @for ($page = $startPage; $page <= $endPage; $page++)
                    <button type="button" wire:click="gotoPage({{ $page }})" @if ($page === $photos->currentPage()) aria-current="page" @endif class="{{ $page === $photos->currentPage() ? 'bg-[var(--ink)] text-[var(--page)] grid' : 'text-[var(--muted)] hover:bg-[var(--soft)] hover:text-[var(--ink)] hidden sm:grid' }} h-10 min-w-10 place-items-center rounded-sm px-3 text-sm font-semibold">{{ $page }}</button>
                @endfor
                @if ($endPage < $photos->lastPage())
                    @if ($endPage < $photos->lastPage() - 1)
                        <span class="hidden px-1 text-[var(--muted)] sm:inline" aria-hidden="true">…</span>
                    @endif
                    <button type="button" wire:click="gotoPage({{ $photos->lastPage() }})" class="hidden h-10 min-w-10 place-items-center rounded-sm px-3 text-sm text-[var(--muted)] hover:bg-[var(--soft)] hover:text-[var(--ink)] sm:grid">{{ $photos->lastPage() }}</button>
                @endif
            </div>
            <button type="button" wire:click="nextPage" wire:loading.attr="disabled" @disabled(! $photos->hasMorePages()) class="min-h-11 rounded-sm border border-[var(--line)] px-3 text-sm font-semibold text-[var(--ink)] transition hover:border-[var(--accent)] disabled:cursor-not-allowed disabled:opacity-40 sm:px-4">Next</button>
            <span class="col-span-3 w-full text-center text-xs font-semibold uppercase tracking-[.12em] text-[var(--muted)] sm:order-last sm:w-auto">Page {{ $photos->currentPage() }} of {{ $photos->lastPage() }}</span>
        </nav>
    @endif

    @if ($activePhoto)
        <div wire:key="gallery-lightbox-{{ $activePhoto->id }}" x-init="focusDialog()" @keydown.arrow-right.prevent="$wire.nextPhoto()" @keydown.arrow-left.prevent="$wire.previousPhoto()" @keydown.tab="trapFocus($event)" role="dialog" aria-modal="true" aria-label="Photo preview" tabindex="-1" class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 p-4" x-on:click.self="closeDialog">
            <button type="button" x-ref="closeButton" x-on:click="closeDialog" class="absolute right-4 top-4 grid h-11 w-11 place-items-center rounded-full border border-white/25 text-2xl text-white hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Close preview">&times;</button>
            <button type="button" wire:click="previousPhoto" class="absolute left-3 top-1/2 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full border border-white/25 text-2xl text-white hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Previous photo">&larr;</button>
            <figure class="flex max-h-full max-w-6xl flex-col items-center gap-4">
                <img src="{{ $activePhoto->url('display') }}" alt="{{ $activePhoto->alt_text ?: $activePhoto->title ?: $activePhoto->original_filename }}" class="max-h-[78vh] max-w-full object-contain" loading="eager">
                <figcaption class="flex w-full flex-wrap items-center justify-between gap-4 text-sm text-white">
                    <span class="min-w-0">
                        <span class="block truncate">{{ $activePhoto->title ?: $activePhoto->original_filename }}</span>
                        @if ($activePhoto->day || $activePhoto->category)
                            <span class="mt-1 block text-xs text-white/70">{{ $activePhoto->day?->name }}{{ $activePhoto->day && $activePhoto->category ? ' · ' : '' }}{{ $activePhoto->category?->name }}</span>
                        @endif
                    </span>
                    <span class="text-xs text-white/65">Arrow keys to browse · Esc to close</span>
                    <a href="{{ route('gallery.photos.download', $activePhoto) }}" class="shrink-0 rounded-sm border border-white/25 px-3 py-2 hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white">Download</a>
                </figcaption>
            </figure>
            <button type="button" wire:click="nextPhoto" class="absolute right-3 top-1/2 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full border border-white/25 text-2xl text-white hover:bg-white/10 focus:outline-none focus-visible:ring-2 focus-visible:ring-white" aria-label="Next photo">&rarr;</button>
        </div>
    @endif
</div>
