<x-layouts.app :title="'Conventions '.$year.' | Philippine Society of Anesthesiologists'">
    <div class="mx-auto w-[min(1280px,calc(100%-2rem))] pb-20 pt-32 sm:pb-28 sm:pt-36">
        <header class="relative overflow-hidden rounded-lg border border-[var(--line)] bg-[var(--surface)] px-6 py-8 sm:px-10 sm:py-10">
            <div class="pointer-events-none absolute -right-20 -top-28 h-64 w-64 rounded-full bg-[var(--accent)]/10 blur-3xl" aria-hidden="true"></div>
            <div class="relative flex flex-col gap-8 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[.2em] text-[var(--accent)]">PSA conventions</p>
                    <h1 class="mt-4 text-[clamp(3rem,8vw,6.5rem)] leading-[.88] font-semibold tracking-[-.07em]">Conventions</h1>
                    <p class="mt-5 max-w-xl text-base leading-relaxed text-[var(--muted)] sm:text-lg">Browse the Midyear and Annual Convention program for each year, including dates, venues, official posters, and delegate portals.</p>
                </div>
                <nav aria-label="Convention years" class="relative flex flex-wrap gap-2 sm:justify-end">
                    @foreach ($years as $availableYear)
                        <a href="{{ route('conventions.year', ['year' => $availableYear]) }}" class="inline-flex min-h-11 items-center rounded-full border px-5 py-2 text-sm font-semibold transition hover:-translate-y-0.5 focus-visible:outline-offset-4 {{ (int) $availableYear === (int) $year ? 'border-[var(--accent)] bg-[var(--accent)] text-[var(--surface)]' : 'border-[var(--line)] text-[var(--muted)] hover:border-[var(--accent)] hover:text-[var(--accent)]' }}" @if ((int) $availableYear === (int) $year) aria-current="page" @endif>{{ $availableYear }}</a>
                    @endforeach
                </nav>
            </div>
        </header>

        <section class="mt-12" aria-labelledby="convention-year-title">
            <div class="flex flex-col gap-3 border-b border-[var(--line)] pb-6 sm:flex-row sm:items-end sm:justify-between sm:gap-8">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[.18em] text-[var(--accent)]">{{ $year }} program calendar</p>
                    <h2 id="convention-year-title" class="mt-2 text-3xl font-semibold tracking-[-.04em] sm:text-4xl">Midyear and Annual Convention</h2>
                </div>
                <p class="max-w-sm text-sm leading-relaxed text-[var(--muted)] sm:text-right">Choose a convention to view its official materials and member services.</p>
            </div>

            <div class="mt-6 grid gap-5 lg:grid-cols-2">
                <article class="group flex flex-col overflow-hidden rounded-lg border border-[var(--line)] bg-[var(--surface)] shadow-[0_18px_45px_rgba(31,67,105,.08)] transition-transform hover:-translate-y-1">
                    @if ($midyear['poster'])
                        <a href="{{ $midyear['route'] ?: asset($midyear['poster']['path']) }}" class="block border-b border-[var(--line)] bg-[var(--soft)] focus-visible:outline-offset-[-4px]" aria-label="Open {{ $midyear['title'] }}">
                            <img class="block aspect-[4/3] w-full object-contain object-center" src="{{ asset($midyear['poster']['path']) }}" alt="{{ $midyear['poster']['alt'] }}" width="{{ $midyear['poster']['width'] }}" height="{{ $midyear['poster']['height'] }}" loading="lazy" decoding="async">
                        </a>
                    @endif
                    <div class="flex flex-1 flex-col p-7 sm:p-8">
                        <p class="text-xs font-semibold uppercase tracking-[.18em] text-[var(--accent)]">Midyear Convention</p>
                        <h3 class="mt-3 text-3xl font-semibold leading-tight tracking-[-.04em]">{{ $midyear['title'] }}</h3>
                        <p class="mt-4 leading-relaxed text-[var(--muted)]">{{ $midyear['description'] }}</p>
                        @if ($midyear['dates'])
                            <div class="mt-6 grid gap-3 border-t border-[var(--line)] pt-5 text-sm sm:grid-cols-2">
                                <div><p class="font-semibold text-[var(--ink)]">Dates</p><p class="mt-1 text-[var(--muted)]">{{ $midyear['dates'] }}</p></div>
                                <div><p class="font-semibold text-[var(--ink)]">Location</p><p class="mt-1 text-[var(--muted)]">{{ $midyear['venue'] }}, {{ $midyear['location'] }}</p></div>
                            </div>
                        @endif
                        @if ($midyear['route'])
                            <a href="{{ $midyear['route'] }}" class="group/link mt-7 inline-flex min-h-11 w-fit items-center gap-3 rounded-sm bg-[#152d4d] px-4 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#28537a] focus-visible:outline-offset-4">Open evaluation portal <span aria-hidden="true" class="text-lg transition-transform group-hover/link:translate-x-1">→</span></a>
                        @else
                            <span class="mt-7 text-sm font-semibold uppercase tracking-[.12em] text-[var(--muted)]">{{ $midyear['status'] }}</span>
                        @endif
                    </div>
                </article>

                <article class="group flex flex-col overflow-hidden rounded-lg border border-[var(--line)] bg-[var(--surface)] shadow-[0_18px_45px_rgba(31,67,105,.08)] transition-transform hover:-translate-y-1">
                    @if ($annual['poster'])
                        <a href="{{ $annual['route'] ?: asset($annual['poster']['path']) }}" class="block border-b border-[var(--line)] bg-[#101d3a] focus-visible:outline-offset-[-4px]" aria-label="Open {{ $annual['title'] }}">
                            <img class="block aspect-[4/3] w-full object-contain object-center" src="{{ asset($annual['poster']['path']) }}" alt="{{ $annual['poster']['alt'] }}" width="{{ $annual['poster']['width'] }}" height="{{ $annual['poster']['height'] }}" loading="lazy" decoding="async">
                        </a>
                    @endif
                    <div class="flex flex-1 flex-col p-7 sm:p-8">
                        <p class="text-xs font-semibold uppercase tracking-[.18em] text-[var(--accent)]">Annual Convention</p>
                        <h3 class="mt-3 text-3xl font-semibold leading-tight tracking-[-.04em]">{{ $annual['title'] }}</h3>
                        <p class="mt-4 leading-relaxed text-[var(--muted)]">{{ $annual['description'] }}</p>
                        @if ($annual['dates'])
                            <div class="mt-6 grid gap-3 border-t border-[var(--line)] pt-5 text-sm sm:grid-cols-2">
                                <div><p class="font-semibold text-[var(--ink)]">Dates</p><p class="mt-1 text-[var(--muted)]">{{ $annual['dates'] }}</p></div>
                                <div><p class="font-semibold text-[var(--ink)]">Location</p><p class="mt-1 text-[var(--muted)]">{{ $annual['venue'] }}, {{ $annual['location'] }}</p></div>
                            </div>
                        @endif
                        @if ($annual['route'])
                            <a href="{{ $annual['route'] }}" class="group/link mt-7 inline-flex min-h-11 w-fit items-center gap-3 rounded-sm bg-[#152d4d] px-4 py-3 text-sm font-semibold text-white transition-colors hover:bg-[#28537a] focus-visible:outline-offset-4">Open convention portal <span aria-hidden="true" class="text-lg transition-transform group-hover/link:translate-x-1">→</span></a>
                        @else
                            <span class="mt-7 text-sm font-semibold uppercase tracking-[.12em] text-[var(--muted)]">Information coming soon</span>
                        @endif
                    </div>
                </article>
            </div>
        </section>
    </div>
</x-layouts.app>
