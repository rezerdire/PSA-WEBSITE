<x-layouts.app :title="'Conventions '.$year.' | Philippine Society of Anesthesiologists'">
    <div class="mx-auto w-[min(1200px,calc(100%-2rem))] pb-20 pt-32 sm:pb-28 sm:pt-36">
        <header class="border-b border-[var(--line)] pb-8 sm:flex sm:items-end sm:justify-between sm:gap-8">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[.16em] text-[var(--accent)]">PSA conventions</p>
                <h1 class="mt-4 text-[clamp(2.8rem,7vw,5.5rem)] leading-[.92] font-semibold tracking-[-.06em]">Conventions</h1>
            </div>
            <p class="mt-6 max-w-sm text-sm leading-relaxed text-[var(--muted)] sm:mt-0 sm:text-right">Find the PSA Midyear and Annual Convention for each year.</p>
        </header>

        <nav aria-label="Convention years" class="mt-8 flex flex-wrap gap-2">
            @foreach ($years as $availableYear)
                <a href="{{ route('conventions.year', ['year' => $availableYear]) }}" class="inline-flex min-h-11 items-center rounded-full border px-5 py-2 text-sm font-semibold transition focus-visible:outline-offset-4 {{ (int) $availableYear === (int) $year ? 'border-[var(--accent)] bg-[var(--accent)] text-[var(--surface)]' : 'border-[var(--line)] text-[var(--muted)] hover:border-[var(--accent)] hover:text-[var(--accent)]' }}" @if ((int) $availableYear === (int) $year) aria-current="page" @endif>{{ $availableYear }}</a>
            @endforeach
        </nav>

        <section class="mt-14" aria-labelledby="convention-year-title">
            <div class="border-b border-[var(--line)] pb-6">
                <p class="text-sm font-semibold uppercase tracking-[.14em] text-[var(--accent)]">{{ $year }} program calendar</p>
                <h2 id="convention-year-title" class="mt-2 text-3xl font-semibold tracking-[-.04em]">Midyear and Annual Convention</h2>
            </div>

            <div class="mt-8 grid gap-5 lg:grid-cols-2">
                <article class="flex min-h-80 flex-col rounded-lg border border-[var(--line)] bg-[var(--soft)] p-7 sm:p-9">
                    <p class="text-xs font-semibold uppercase tracking-[.16em] text-[var(--accent)]">Midyear Convention</p>
                    <h3 class="mt-4 text-3xl font-semibold tracking-[-.04em]">{{ $midyear['title'] }}</h3>
                    <p class="mt-4 max-w-lg leading-relaxed text-[var(--muted)]">{{ $midyear['description'] }}</p>
                    @if ($midyear['dates'])
                        <p class="mt-6 text-sm font-semibold text-[var(--muted)]">{{ $midyear['dates'] }} · {{ $midyear['venue'] }}, {{ $midyear['location'] }}</p>
                    @endif
                    @if ($midyear['poster'])
                        <img class="mt-6 h-48 w-full rounded-md object-contain object-center" src="{{ asset($midyear['poster']['path']) }}" alt="{{ $midyear['poster']['alt'] }}" width="{{ $midyear['poster']['width'] ?: 1200 }}" height="{{ $midyear['poster']['height'] ?: 1600 }}">
                    @endif
                    @if ($midyear['route'])
                        <a href="{{ $midyear['route'] }}" class="mt-auto inline-flex min-h-11 items-center pt-10 font-semibold text-[var(--accent)] underline underline-offset-4">Open evaluation and certificate portal <span aria-hidden="true" class="ml-2">↗</span></a>
                    @else
                        <span class="mt-auto pt-10 text-sm font-semibold uppercase tracking-[.12em] text-[var(--muted)]">{{ $midyear['status'] }}</span>
                    @endif
                </article>

                <article class="flex min-h-80 flex-col rounded-lg border border-[var(--line)] bg-[var(--surface)] p-7 shadow-[0_12px_30px_rgba(31,67,105,.06)] sm:p-9">
                    <p class="text-xs font-semibold uppercase tracking-[.16em] text-[var(--accent)]">Annual Convention</p>
                    <h3 class="mt-4 text-3xl font-semibold tracking-[-.04em]">{{ $annual['title'] }}</h3>
                    <p class="mt-4 max-w-lg leading-relaxed text-[var(--muted)]">{{ $annual['description'] }}</p>
                    @if ($annual['dates'])
                        <p class="mt-6 text-sm font-semibold text-[var(--muted)]">{{ $annual['dates'] }} · {{ $annual['venue'] }}, {{ $annual['location'] }}</p>
                    @endif
                    @if ($annual['route'])
                        <a href="{{ $annual['route'] }}" class="mt-auto inline-flex min-h-11 items-center pt-10 font-semibold text-[var(--accent)] underline underline-offset-4">Open convention portal <span aria-hidden="true" class="ml-2">↗</span></a>
                    @else
                        <span class="mt-auto pt-10 text-sm font-semibold uppercase tracking-[.12em] text-[var(--muted)]">Information coming soon</span>
                    @endif
                </article>
            </div>
        </section>
    </div>
</x-layouts.app>
