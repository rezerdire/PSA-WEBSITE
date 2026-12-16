<x-layouts.app title="Chapter Presidents | Philippine Society of Anesthesiologists">
    <div data-leadership-motion class="mx-auto w-[min(1200px,calc(100%-2rem))] pb-20 pt-32 sm:pb-28 sm:pt-36">
        <header data-leadership-heading class="border-b border-[var(--line)] pb-8 sm:flex sm:items-end sm:justify-between sm:gap-8">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[.16em] text-[var(--accent)]">PSA chapters</p>
                <h1 class="mt-4 text-[clamp(2.8rem,7vw,5.5rem)] leading-[.92] font-semibold tracking-[-.06em]">Chapter Presidents</h1>
            </div>
            <div class="mt-6 sm:text-right">
                <span class="inline-flex rounded-full border border-[var(--accent)] px-4 py-2 text-sm font-semibold tracking-[.04em]">{{ $term?->name ?? 'Current term' }}</span>
                <p class="mt-3 max-w-sm text-sm leading-relaxed text-[var(--muted)] sm:ml-auto">{{ $term?->status === 'archived' ? 'Historical chapter leadership.' : 'A regional directory of chapter leadership across Luzon, Visayas, and Mindanao.' }}</p>
            </div>
        </header>

        @if ($terms->isNotEmpty())
            <nav aria-label="Chapter leadership terms" class="mt-6 flex flex-wrap items-center gap-2">
                @foreach ($terms as $availableTerm)
                    <a href="{{ route('chapter-presidents', ['term' => $availableTerm->id]) }}" class="inline-flex min-h-11 items-center rounded-full border px-4 py-2 text-sm font-semibold transition focus-visible:outline-offset-4 {{ $availableTerm->id === $term?->id ? 'border-[var(--accent)] bg-[var(--accent)] text-[var(--surface)]' : 'border-[var(--line)] text-[var(--muted)] hover:border-[var(--accent)] hover:text-[var(--accent)]' }}" @if ($availableTerm->id === $term?->id) aria-current="page" @endif>{{ $availableTerm->name }}{{ $availableTerm->status === 'archived' ? ' · archive' : '' }}</a>
                @endforeach
            </nav>
        @endif

        @if (count($regions) === 0)
            <section class="mt-10 rounded-lg border border-[var(--line)] bg-[var(--soft)] p-8" aria-labelledby="chapter-president-empty-title">
                <h2 id="chapter-president-empty-title" class="text-xl font-semibold">Chapter Presidents information is being prepared.</h2>
                <p class="mt-2 max-w-xl leading-relaxed text-[var(--muted)]">Approved chapter folders and profile pictures will appear here once they are available.</p>
            </section>
        @else
            <div class="mt-10 grid gap-14">
                @foreach ($regions as $region)
                    <section aria-labelledby="{{ str($region['name'])->slug() }}-chapter-presidents-title">
                        <div class="flex items-center gap-4 border-b border-[var(--line)] pb-4">
                            <h2 id="{{ str($region['name'])->slug() }}-chapter-presidents-title" class="text-[clamp(1.9rem,4vw,3rem)] font-semibold uppercase tracking-[-.05em]">{{ $region['name'] }}</h2>
                            <span class="h-px flex-1 bg-[var(--line)]"></span>
                        </div>

                        @if ($region['leader'])
                            <div data-leadership-stagger class="mx-auto mt-7 max-w-sm">
                                <x-chapter-president-card :profile="$region['leader']" label="{{ $region['name'] }} Regional Director" :show-location="false" />
                            </div>
                            @if ($region['chapters'] !== [])
                                <div class="mx-auto h-8 w-px bg-[var(--line)]"></div>
                            @endif
                        @endif

                        @if ($region['chapters'] !== [])
                            <div class="border-t border-[var(--line)] pt-6">
                                <p class="text-center text-xs font-semibold uppercase tracking-[.16em] text-[var(--muted)]">Chapters</p>
                                <ul data-leadership-stagger class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                                    @foreach ($region['chapters'] as $chapter)
                                        <li>
                                            <x-chapter-president-card :profile="$chapter" label="Chapter President" compact />
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </section>
                @endforeach
            </div>
        @endif
    </div>
</x-layouts.app>
