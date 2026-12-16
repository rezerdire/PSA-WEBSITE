<x-layouts.app title="Officers and Board | Philippine Society of Anesthesiologists">
    <div class="mx-auto w-[min(1200px,calc(100%-2rem))] pb-20 pt-32 sm:pb-28 sm:pt-36">
        <h1 class="sr-only">Officers and Board</h1>
        <div x-data="leadershipProfiles" data-leadership-motion class="mt-16">
            <section aria-labelledby="leadership-title">
                <div data-leadership-heading class="grid gap-6 border-b border-[var(--line)] pb-8 sm:grid-cols-[1fr_auto] sm:items-end">
                    <h2 id="leadership-title" class="text-left text-[clamp(2.5rem,6vw,5rem)] leading-[.95] font-semibold tracking-[-.06em]">
                        <span class="block">Officers and Board</span>
                    </h2>
                    <div class="sm:text-right">
                        <span class="inline-flex rounded-full border border-[var(--accent)] px-4 py-2 text-sm font-semibold tracking-[.04em]">{{ $term?->name ?? 'Current term' }}</span>
                        <p class="mt-3 max-w-[20rem] text-sm leading-relaxed text-[var(--muted)] sm:ml-auto">{{ $term?->status === 'archived' ? 'Historical leadership record.' : 'The society’s current national and regional leadership.' }}</p>
                    </div>
                </div>
                @if ($terms->isNotEmpty())
                    <nav aria-label="Leadership terms" class="mt-6 flex flex-wrap items-center gap-2">
                        @foreach ($terms as $availableTerm)
                            <a href="{{ route('office-and-board', ['term' => $availableTerm->id]) }}" class="inline-flex min-h-11 items-center rounded-full border px-4 py-2 text-sm font-semibold transition focus-visible:outline-offset-4 {{ $availableTerm->id === $term?->id ? 'border-[var(--accent)] bg-[var(--accent)] text-[var(--surface)]' : 'border-[var(--line)] text-[var(--muted)] hover:border-[var(--accent)] hover:text-[var(--accent)]' }}" @if ($availableTerm->id === $term?->id) aria-current="page" @endif>{{ $availableTerm->name }}{{ $availableTerm->status === 'archived' ? ' · archive' : '' }}</a>
                        @endforeach
                    </nav>
                @endif
                @if ($categories->isNotEmpty())
                    <nav aria-label="Leadership sections" class="mt-6 flex flex-wrap gap-2">
                        @foreach ($categories as $category)
                            <a href="#category-{{ str($category['name'])->slug() }}" class="inline-flex min-h-11 items-center rounded-full border border-[var(--line)] px-4 py-2 text-sm font-semibold text-[var(--muted)] transition hover:border-[var(--accent)] hover:text-[var(--accent)] focus-visible:outline-offset-4">{{ $category['name'] === 'PSA Executive Officer' ? 'Executive Office' : $category['name'] }}</a>
                        @endforeach
                    </nav>
                @endif

                @if ($categories->isEmpty())
                    <div class="mt-8 rounded-md border border-[var(--line)] bg-[var(--soft)] p-8">
                        <p class="text-lg font-semibold">Leadership information is being prepared.</p>
                        <p class="mt-2 max-w-xl leading-relaxed text-[var(--muted)]">The next published leadership term will appear here once it has been approved.</p>
                        <a class="mt-5 inline-flex font-semibold text-[var(--accent)] underline decoration-[var(--accent)] underline-offset-4" href="mailto:psainc_sec@yahoo.com">Contact the PSA secretariat</a>
                    </div>
                @else
                    <div class="mt-10 grid gap-12">
                        @foreach ($categories as $category)
                            @php($isBoard = $category['name'] === 'Board of Directors')
                            @php($isRegional = $category['name'] === 'Regional Directors')
                            @php($isEditorialCategory = $isBoard || $isRegional)
                            @php($categoryId = 'category-'.str($category['name'])->slug())
                            <section id="{{ $categoryId }}" aria-labelledby="{{ $categoryId }}-title" class="{{ $isBoard ? 'rounded-lg border border-[var(--line)] bg-[var(--soft)] p-5 sm:p-8' : ($isRegional ? 'rounded-lg border border-[var(--card-line)] bg-[var(--section-cool)] p-5 sm:p-8' : 'pt-2') }}">
                                <div class="{{ $isEditorialCategory ? 'border-b border-[var(--line)] pb-5' : 'flex items-center gap-4 border-b border-[var(--line)] pb-4' }}">
                                    <h3 id="{{ $categoryId }}-title" class="{{ $isEditorialCategory ? 'text-[clamp(1.75rem,3vw,2.5rem)] font-semibold tracking-[-.04em]' : 'text-[clamp(1.75rem,3vw,2.5rem)] font-semibold tracking-[-.04em]' }}">{{ $category['name'] === 'PSA Executive Officer' ? 'Executive Office' : $category['name'] }}</h3>
                                    @if (! $isEditorialCategory)
                                        <span class="h-px flex-1 bg-[var(--line)]"></span>
                                    @endif
                                </div>
                                <div class="{{ $isEditorialCategory ? 'mt-7' : 'mt-6 rounded-md pb-5' }}">
                                    <ul data-leadership-stagger class="{{ $isRegional || $isBoard ? 'grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3' : 'grid grid-cols-1 gap-4 sm:grid-cols-2' }} min-w-full items-stretch justify-center">
                                        @foreach ($category['officers'] as $officer)
                                            <x-leadership.officer :officer="$officer" :variant="$isRegional ? 'regional' : 'default'" />
                                        @endforeach
                                    </ul>
                                </div>
                            </section>
                        @endforeach
                    </div>
                @endif
            </section>

            <dialog x-ref="dialog" aria-labelledby="profile-name" aria-describedby="profile-dialog-description" class="m-auto h-[min(760px,calc(100dvh-2rem))] max-h-[calc(100dvh-2rem)] w-[min(880px,calc(100%-2rem))] overflow-hidden rounded-lg border border-[var(--line)] bg-[var(--surface)] p-0 text-[var(--ink)] shadow-[var(--profile-shadow)] backdrop:bg-[var(--profile-backdrop)] max-[600px]:m-0 max-[600px]:h-dvh max-[600px]:max-h-none max-[600px]:w-screen max-[600px]:max-w-none max-[600px]:rounded-none">
                <p id="profile-dialog-description" class="sr-only">Professional profile for the selected PSA leadership officer.</p>
                <div x-show="selected && !closing" x-transition:enter="motion-reduce:transition-none transition duration-200 ease-out" x-transition:enter-start="motion-reduce:transform-none motion-reduce:opacity-100 translate-y-3 opacity-0 scale-[.98]" x-transition:enter-end="motion-reduce:transform-none motion-reduce:opacity-100 translate-y-0 opacity-100 scale-100" x-transition:leave="motion-reduce:transition-none transition duration-150 ease-in" x-transition:leave-start="motion-reduce:transform-none translate-y-0 opacity-100 scale-100" x-transition:leave-end="motion-reduce:transform-none translate-y-3 opacity-0 scale-[.98]" class="grid h-full min-h-0 grid-rows-[auto_minmax(0,1fr)] max-md:block max-md:overflow-y-auto md:grid-cols-[.72fr_1.28fr] md:grid-rows-1">
                    <div class="max-md:max-h-none max-md:overflow-visible bg-[var(--profile-surface)] p-7 text-[var(--profile-on)] sm:p-10">
                        <div class="flex items-start justify-between gap-5">
                            <p class="text-xs font-semibold uppercase tracking-[.16em] text-[var(--profile-muted)]">PSA leadership profile</p>
                            <button type="button" x-ref="closeButton" class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-full border border-[var(--profile-border)] text-2xl leading-none text-[var(--profile-on)] transition hover:bg-[var(--profile-hover)] focus-visible:outline-offset-4" aria-label="Close profile" x-on:click="close()">×</button>
                        </div>
                        <div class="mt-8 md:mt-24">
                            <div class="flex h-24 w-24 items-center justify-center overflow-hidden rounded-full bg-[var(--profile-soft)] text-3xl font-semibold ring-2 ring-[var(--profile-border)] ring-offset-4 ring-offset-[var(--profile-surface)] sm:h-40 sm:w-40 sm:text-5xl">
                                <template x-if="selected?.photo_url">
                                    <img class="h-full w-full object-cover object-top" :src="selected.photo_url" :alt="selected.full_name">
                                </template>
                                <span x-show="!selected?.photo_url" aria-hidden="true" x-text="selected?.full_name?.charAt(0)"></span>
                            </div>
                            <h2 id="profile-name" class="mt-7 text-[clamp(2rem,5vw,3.5rem)] leading-[1.02] font-semibold tracking-[-.04em]" x-text="selected?.full_name"></h2>
                            <p class="mt-2 text-lg leading-relaxed text-[var(--profile-muted)]" x-show="selected?.credentials" x-text="selected?.credentials"></p>
                            <p class="mt-3 text-base leading-relaxed text-[var(--profile-muted)]" x-text="selected?.position"></p>
                            <p class="mt-6 text-xs font-semibold uppercase tracking-[.16em] text-[var(--profile-muted)]" x-show="selected?.region" x-text="selected?.region"></p>
                        </div>
                    </div>
                    <div class="flex min-h-0 flex-col p-7 sm:p-10">
                        <div class="mb-8 flex items-center justify-between gap-4 border-b border-[var(--line)] pb-4">
                            <p class="text-sm font-semibold uppercase tracking-[.14em] text-[var(--muted)]">Professional profile</p>
                            <span class="text-xs text-[var(--muted)]" x-text="selected?.leadership_term"></span>
                        </div>
                        <div class="min-h-0 flex-1 overflow-y-auto max-md:overflow-visible">
                            <dl class="grid gap-4 border-b border-[var(--line)] pb-7 sm:grid-cols-2" x-show="selected?.specialization || selected?.affiliation">
                                <div x-show="selected?.specialization">
                                    <dt class="text-xs font-semibold uppercase tracking-[.12em] text-[var(--muted)]">Specialization</dt>
                                    <dd class="mt-1 leading-relaxed" x-text="selected?.specialization"></dd>
                                </div>
                                <div x-show="selected?.affiliation">
                                    <dt class="text-xs font-semibold uppercase tracking-[.12em] text-[var(--muted)]">Hospital or institution</dt>
                                    <dd class="mt-1 leading-relaxed" x-text="selected?.affiliation"></dd>
                                </div>
                            </dl>
                            <section class="mt-7" aria-labelledby="profile-bio-title" x-show="selected?.biography">
                                <h3 id="profile-bio-title" class="text-xs font-semibold uppercase tracking-[.12em] text-[var(--muted)]">Biography</h3>
                                <p id="profile-bio" class="mt-3 max-w-prose whitespace-pre-line text-base leading-[1.8] text-[var(--muted)]" x-text="selected?.biography"></p>
                            </section>
                            <template x-for="section in profileSections" :key="section.key">
                                <section class="mt-7" x-show="sectionItems(section.key).length">
                                    <h3 class="text-xs font-semibold uppercase tracking-[.12em] text-[var(--muted)]" x-text="section.label"></h3>
                                    <ul class="mt-3 grid gap-3">
                                        <template x-for="item in sectionItems(section.key)" :key="JSON.stringify(item)">
                                            <li class="border-l-2 border-[var(--accent)] pl-4">
                                                <p class="leading-relaxed" x-text="formatItem(item, section.key)"></p>
                                                <p class="mt-1 text-sm leading-relaxed text-[var(--muted)]" x-show="item.description" x-text="item.description"></p>
                                            </li>
                                        </template>
                                    </ul>
                                </section>
                            </template>
                            <p class="mt-7 max-w-prose text-base leading-[1.8] text-[var(--muted)]" x-show="!selected?.biography && !selected?.specialization && !selected?.affiliation && !profileSections.some((section) => sectionItems(section.key).length)">Additional profile details will be added as they are approved. <a class="font-semibold text-[var(--accent)] underline decoration-[var(--accent)] underline-offset-4" href="mailto:psainc_sec@yahoo.com">Contact the PSA secretariat</a> for verified information.</p>
                        </div>
                        <div class="sticky bottom-0 mt-8 flex flex-wrap justify-end gap-3 border-t border-[var(--line)] bg-[var(--surface)] pt-5">
                            <button type="button" class="inline-flex min-h-11 items-center rounded-sm bg-[var(--ink)] px-5 py-3 text-sm font-semibold text-[var(--surface)] transition hover:opacity-85 focus-visible:outline-offset-4" x-on:click="close()">Close profile</button>
                        </div>
                    </div>
                </div>
            </dialog>
        </div>

    </div>
</x-layouts.app>
