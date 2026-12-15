@extends('layouts.site')

@section('header_theme', 'dark')

@use('App\Support\PortalContent')

@php
    $regulations = $documents->where('collection', 'regulations');
    $solutionKeys = array_keys(__('portal.pillars.solutions.items'));
@endphp

@section('content')
    {{-- =========================================================
         HERO — full-bleed, dark, masked headline
    ========================================================== --}}
    <section class="on-dark relative isolate flex min-h-svh flex-col overflow-hidden bg-obsidian text-paper">
        <div class="pointer-events-none absolute inset-0 -z-10" aria-hidden="true">
            <div class="absolute inset-0 bg-[radial-gradient(80%_60%_at_78%_18%,rgb(197_160_89/0.16),transparent_60%),radial-gradient(60%_50%_at_10%_90%,rgb(158_27_50/0.14),transparent_60%)]"></div>
            <svg data-parallax="14" class="absolute -right-[8%] top-[8%] h-[118%] w-auto opacity-[0.22]" viewBox="0 0 640 760" fill="none" stroke="currentColor" stroke-width="0.8">
                <path d="M40 210 320 60l280 150"/>
                <path d="M70 210h500M58 226h524"/>
                @foreach ([110, 190, 270, 350, 430, 510] as $x)
                    <path d="M{{ $x }} 240v420M{{ $x + 20 }} 240v420"/>
                    <path d="M{{ $x - 6 }} 240h32M{{ $x - 6 }} 660h32"/>
                @endforeach
                <path d="M40 676h560M24 700h592M8 724h624"/>
                <circle cx="320" cy="150" r="34"/>
                <path d="M320 116v68M286 150h68"/>
            </svg>
            <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-obsidian to-transparent"></div>
        </div>

        <div class="shell flex flex-1 flex-col justify-end pb-14 pt-[calc(var(--spacing-header)+4rem)] sm:pb-20">
            <p class="eyebrow fade-up text-brass" style="--delay: 150ms">{{ __('portal.home.hero_eyebrow') }}</p>

            <h1 class="display mt-8 max-w-[14ch]">
                @foreach (__('portal.home.hero_lines') as $line)
                    <span class="mask-line" style="--line: {{ $loop->index }}"><span>@if ($loop->last)<em class="text-brass-soft">{{ $line }}</em>@else{{ $line }}@endif</span></span>
                @endforeach
            </h1>

            <div class="mt-10 grid gap-10 md:grid-cols-12 md:items-end">
                <p class="lede fade-up max-w-xl text-paper/70 md:col-span-6" style="--delay: 700ms">{{ __('portal.home.hero_copy') }}</p>
                <div class="fade-up flex flex-wrap items-center gap-4 md:col-span-6 md:justify-end" style="--delay: 820ms">
                    <a href="{{ route('research') }}" class="btn btn-light" data-magnetic>
                        {{ __('portal.home.hero_cta') }} <x-glyph name="arrow-ne" class="arrow" />
                    </a>
                    <a href="{{ route('clinic.index') }}#ajukan" class="btn btn-ghost text-paper">
                        {{ __('portal.home.hero_secondary') }}
                    </a>
                </div>
            </div>
        </div>

        {{-- Latest regulations ticker --}}
        <div class="fade-up border-t border-line-dark" style="--delay: 950ms">
            <div class="shell flex items-center gap-6 py-4">
                <span class="meta hidden shrink-0 text-[0.65rem] uppercase tracking-[0.14em] text-brass sm:block">{{ __('portal.home.ticker_label') }}</span>
                <div class="ticker-wrap relative min-w-0 flex-1 overflow-hidden [mask-image:linear-gradient(90deg,transparent,black_6%,black_94%,transparent)]">
                    <ul class="ticker">
                        @foreach ([0, 1] as $copy)
                            @foreach ($regulations as $document)
                                <li class="shrink-0 pr-12" @if ($copy === 1) aria-hidden="true" @endif>
                                    <button type="button" @if ($copy === 1) tabindex="-1" @endif x-data x-on:click="$store.ui.openDrawer(@js(PortalContent::preview($document)))" class="flex items-center gap-3 text-sm text-paper/70 transition-colors hover:text-paper">
                                        <span class="meta text-xs text-paper/45">{{ $document['number'] }}</span>
                                        <span class="max-w-[38ch] truncate">{{ $document['title'] }}</span>
                                    </button>
                                </li>
                            @endforeach
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================
         01 — RESEARCH & INTELLIGENCE
    ========================================================== --}}
    <section id="riset" class="section" aria-labelledby="riset-title">
        <div class="shell">
            <div class="grid-editorial gap-y-8">
                <div class="col-span-12 lg:col-span-7">
                    <p class="eyebrow text-crimson">{{ __('portal.home.research_eyebrow') }}</p>
                    <h2 id="riset-title" class="headline mt-6" data-reveal>{{ __('portal.home.research_title') }}</h2>
                </div>
                <p class="lede col-span-12 text-muted lg:col-span-4 lg:col-start-9 lg:self-end">{{ __('portal.home.research_copy') }}</p>
            </div>

            {{-- AI research assistant prompt bar --}}
            <form action="{{ route('research') }}#asisten" method="get" class="on-dark mt-14 bg-charcoal p-6 text-paper sm:p-10" data-clip>
                <div class="flex items-center justify-between gap-4">
                    <label for="home-assistant" class="flex items-center gap-3 text-sm font-semibold">
                        <x-glyph name="spark" :size="18" class="text-brass" /> {{ __('portal.home.assistant_label') }}
                    </label>
                    <span class="badge-pro">PRO</span>
                </div>
                <div class="mt-6 flex flex-col gap-4 border-b border-line-dark pb-4 sm:flex-row sm:items-end">
                    <input id="home-assistant" name="q" type="text" required minlength="3" class="w-full bg-transparent font-display font-medium text-[clamp(1.2rem,2.2vw,1.75rem)] leading-tight outline-none placeholder:text-paper/35" placeholder="{{ __('portal.home.assistant_placeholder') }}">
                    <button type="submit" class="btn btn-light shrink-0" data-magnetic>
                        {{ __('portal.home.assistant_submit') }} <x-glyph name="arrow-right" class="arrow" />
                    </button>
                </div>
                <div class="mt-5 flex flex-wrap gap-2">
                    @foreach (__('portal.home.assistant_suggestions') as $suggestion)
                        <a href="{{ route('research', ['q' => $suggestion]) }}#asisten" class="chip text-paper/75">{{ $suggestion }}</a>
                    @endforeach
                </div>
            </form>

            {{-- Legal database tabs --}}
            <div class="mt-24" x-data="tabs('regulations')">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <div>
                        <h3 class="title flex items-center gap-3">{{ __('portal.home.database_title') }} @if ($documents->contains('sample', true)) <x-sample-badge class="text-muted" /> @endif</h3>
                        <p class="mt-3 max-w-lg text-muted">{{ __('portal.home.database_copy') }}</p>
                    </div>
                    <a href="{{ route('research') }}" class="group flex items-center gap-3 text-sm font-semibold">
                        <span class="link-slide">{{ __('portal.home.database_open') }}</span>
                        <span class="orb size-11" data-magnetic><x-glyph name="arrow-ne" /></span>
                    </a>
                </div>

                <div class="tabs mt-10" role="tablist" x-ref="tablist" aria-label="{{ __('portal.home.database_title') }}">
                    @foreach (PortalContent::COLLECTIONS as $collection)
                        <button
                            type="button"
                            role="tab"
                            id="tab-{{ $collection }}"
                            aria-controls="panel-{{ $collection }}"
                            :aria-selected="(active === '{{ $collection }}').toString()"
                            :tabindex="active === '{{ $collection }}' ? 0 : -1"
                            x-on:click="select('{{ $collection }}')"
                            x-on:keydown.arrow-right.prevent="step(1)"
                            x-on:keydown.arrow-left.prevent="step(-1)"
                            data-tab="{{ $collection }}"
                            class="tab"
                        >
                            {{ __('portal.collections.'.$collection) }}
                            <span class="meta ml-1 text-[0.65rem] text-muted">{{ $documents->where('collection', $collection)->count() }}</span>
                        </button>
                    @endforeach
                    <span class="tab-indicator" aria-hidden="true"></span>
                </div>

                @foreach (PortalContent::COLLECTIONS as $collection)
                    @php $items = $documents->where('collection', $collection); @endphp
                    <div id="panel-{{ $collection }}" role="tabpanel" aria-labelledby="tab-{{ $collection }}" x-show="active === '{{ $collection }}'" @if (! $loop->first) x-cloak @endif>
                        @if ($items->isEmpty())
                            <p class="border-b border-line py-12 text-muted">{{ __('portal.research.collection_empty') }}</p>
                        @else
                            <ul data-stagger>
                                @foreach ($items as $document)
                                    <li class="row-edit" data-stagger-item>
                                        <button type="button" x-on:click="$store.ui.openDrawer(@js(PortalContent::preview($document)))" class="group grid w-full grid-cols-12 items-baseline gap-x-4 gap-y-2 py-6 text-left">
                                            <span class="meta col-span-12 text-xs text-crimson md:col-span-3">{{ $document['number'] }}</span>
                                            <span class="col-span-12 text-[1.05rem] font-medium leading-snug md:col-span-6"><span class="link-slide">{{ $document['title'] }}</span></span>
                                            <span class="col-span-6 text-sm text-muted md:col-span-2">{{ $document['status'] }}</span>
                                            <span class="col-span-6 flex items-center justify-end gap-3 md:col-span-1">
                                                <span class="meta text-xs text-muted">{{ $document['year'] }}</span>
                                                <x-glyph name="arrow-ne" :size="14" class="arrow-diagonal" />
                                            </span>
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                @endforeach
            </div>

            {{-- Analysis + Regulatory intelligence --}}
            <div class="mt-28 grid-editorial gap-y-20">
                <div id="analisis" class="col-span-12 lg:col-span-5">
                    <h3 class="title flex items-center gap-3">{{ __('portal.home.analysis_title') }} <span class="badge-pro text-crimson [border-color:currentColor]">PRO</span></h3>
                    <p class="mt-3 text-muted">{{ __('portal.home.analysis_copy') }}</p>
                    <span class="hairline mt-8" data-hairline></span>
                    <ol data-stagger>
                        @foreach ($analysisSeries as $series)
                            <li class="border-b border-line py-6" data-stagger-item>
                                <div class="flex items-baseline gap-4">
                                    <span class="meta text-xs text-muted">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                    <div class="flex-1">
                                        <p class="font-display text-xl leading-tight">{{ $series['title'] }}</p>
                                        <p class="mt-2 text-sm text-muted">{{ $series['copy'] }}</p>
                                    </div>
                                    <span class="meta text-[0.65rem] text-muted">ID · EN</span>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </div>

                <div id="intelijen" class="col-span-12 lg:col-span-6 lg:col-start-7">
                    <h3 class="title flex flex-wrap items-center gap-3">{{ __('portal.home.intel_title') }} <span class="badge-pro text-crimson [border-color:currentColor]">PRO</span> @if ($intelligence->contains('sample', true)) <x-sample-badge class="text-muted" /> @endif</h3>
                    <p class="mt-3 text-muted">{{ __('portal.home.intel_copy') }}</p>
                    <span class="hairline mt-8" data-hairline></span>
                    <ul data-stagger>
                        @forelse ($intelligence as $item)
                            <li class="row-edit" data-stagger-item>
                                <button type="button" @if ($item['document']) x-on:click="$store.ui.openDrawer(@js(PortalContent::preview($item['document'])))" x-data @else disabled @endif class="group block w-full py-6 text-left">
                                    <span class="flex flex-wrap items-center justify-between gap-3">
                                        <x-impact :level="$item['impact']" />
                                        <span class="meta text-[0.65rem] uppercase tracking-[0.1em] text-muted">{{ $item['area'] }}</span>
                                    </span>
                                    <span class="mt-3 flex items-start gap-4">
                                        <span class="flex-1 text-[1.05rem] font-medium leading-snug"><span @class(['link-slide' => $item['document']])>{{ $item['title'] }}</span></span>
                                        @if ($item['document']) <x-glyph name="arrow-ne" :size="14" class="arrow-diagonal mt-1.5" /> @endif
                                    </span>
                                </button>
                            </li>
                        @empty
                            <li class="py-8 text-sm text-muted">{{ __('portal.home.intel_empty') }}</li>
                        @endforelse
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================
         02 — SOLUTIONS & SERVICES (bento)
    ========================================================== --}}
    <section id="layanan" class="on-dark section bg-charcoal text-paper" aria-labelledby="layanan-title">
        <div class="shell">
            <div class="grid-editorial gap-y-8">
                <div class="col-span-12 lg:col-span-8">
                    <p class="eyebrow text-brass">{{ __('portal.home.solutions_eyebrow') }}</p>
                    <h2 id="layanan-title" class="headline mt-6" data-reveal>{{ __('portal.home.solutions_title') }}</h2>
                </div>
            </div>

            @php
                // Asymmetric bento: wide, tall, and regular tiles.
                $spans = ['lg:col-span-7 lg:row-span-2', 'lg:col-span-5', 'lg:col-span-5', 'lg:col-span-4', 'lg:col-span-4', 'lg:col-span-4'];
            @endphp
            <ul class="mt-16 grid grid-cols-1 gap-px bg-line-dark sm:grid-cols-2 lg:grid-cols-12" data-stagger>
                @foreach ($solutionKeys as $key)
                    @php [$label, $description] = __("portal.pillars.solutions.items.$key"); @endphp
                    <li class="{{ $spans[$loop->index] ?? 'lg:col-span-4' }} bg-charcoal" data-stagger-item>
                        <a href="{{ $key === 'consultation' ? route('clinic.index').'#ajukan' : '#kontak' }}" class="group flex h-full min-h-64 flex-col justify-between p-8 transition-colors duration-500 hover:bg-graphite {{ $loop->first ? 'lg:min-h-[34rem] lg:p-12' : '' }}">
                            <span class="flex items-start justify-between">
                                <span class="meta text-xs text-brass">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="orb size-11"><x-glyph name="arrow-ne" /></span>
                            </span>
                            <span>
                                <span class="block font-display leading-[1.05] tracking-[-0.02em] {{ $loop->first ? 'text-[clamp(1.9rem,3vw,2.9rem)]' : 'text-2xl' }}">{{ $label }}</span>
                                <span class="mt-4 block max-w-sm text-sm leading-relaxed text-muted-dark">{{ $description }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>

            {{-- Practice areas (CMS) --}}
            <div class="mt-28 grid-editorial gap-y-10">
                <div class="col-span-12 lg:col-span-4">
                    <h3 class="title">{{ __('portal.home.practice_title') }}</h3>
                </div>
                <div class="col-span-12 lg:col-span-8">
                    @if ($practiceAreas->isNotEmpty())
                        <span class="hairline" data-hairline></span>
                        <ul data-stagger>
                            @foreach ($practiceAreas as $practiceArea)
                                <li class="row-edit" data-stagger-item>
                                    <a href="{{ route('clinic.index') }}#ajukan" class="group grid grid-cols-12 items-baseline gap-4 py-7">
                                        <span class="meta col-span-2 text-xs text-brass sm:col-span-1">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="col-span-10 sm:col-span-5">
                                            <span class="font-display text-xl leading-tight sm:text-2xl"><span class="link-slide">{{ $practiceArea->name }}</span></span>
                                        </span>
                                        @if ($practiceArea->summary)
                                            <span class="col-span-10 col-start-3 text-sm leading-relaxed text-muted-dark sm:col-span-5 sm:col-start-auto">{{ $practiceArea->summary }}</span>
                                        @endif
                                        <x-glyph name="arrow-ne" class="arrow-diagonal col-span-1 hidden justify-self-end sm:block" />
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="border border-dashed border-line-dark p-8 text-sm text-muted-dark">{{ __('portal.home.practice_empty') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- =========================================================
         03 — LEGAL INSIGHTS
    ========================================================== --}}
    <section id="wawasan" class="section bg-paper" aria-labelledby="wawasan-title">
        <div class="shell">
            <div class="flex flex-wrap items-end justify-between gap-8">
                <div>
                    <p class="eyebrow text-crimson">{{ __('portal.home.insights_eyebrow') }}</p>
                    <h2 id="wawasan-title" class="headline mt-6" data-reveal>{{ __('portal.home.insights_title') }}</h2>
                </div>
            </div>

            {{-- Channel index --}}
            <div class="scrollbar-none mt-12 flex items-center gap-6 overflow-x-auto border-y border-line py-4 text-sm">
                @foreach (__('portal.home.channels') as $channel)
                    <span class="shrink-0 {{ $loop->first ? 'font-semibold text-ink' : 'text-muted' }}">{{ $channel }}</span>
                @endforeach
            </div>

            {{-- Insights from the CMS --}}
            @if ($insights->isNotEmpty())
                @php $lead = $insights->first(); $rest = $insights->slice(1); @endphp
                <div class="mt-14 grid-editorial gap-y-12">
                    <article class="group col-span-12 lg:col-span-7">
                        <a href="{{ route('insights.show', ['slug' => app()->getLocale() === 'en' ? $lead->slug_en : $lead->slug_id]) }}" class="block">
                            <div class="cover-type aspect-[16/10] overflow-hidden" data-clip>
                                @if ($cover = $lead->getFirstMediaUrl('cover'))
                                    <img src="{{ $cover }}" alt="" class="absolute inset-0 size-full object-cover">
                                @else
                                <div class="absolute inset-0 flex flex-col justify-between p-8" data-clip-inner>
                                    <span class="meta text-xs text-brass">{{ $lead->category?->name ?? __('portal.pillars.insights.items.news.0') }}</span>
                                    <span class="font-display text-[clamp(5rem,12vw,10rem)] leading-none text-paper/15">§</span>
                                </div>
                                @endif
                            </div>
                            <p class="meta mt-6 text-xs text-muted">{{ $lead->published_at->translatedFormat('j F Y') }}</p>
                            <h3 class="title mt-3"><span class="link-slide">{{ $lead->title }}</span></h3>
                            @if ($lead->excerpt)
                                <p class="mt-4 max-w-2xl leading-relaxed text-muted">{{ $lead->excerpt }}</p>
                            @endif
                        </a>
                    </article>

                    <ul class="col-span-12 lg:col-span-4 lg:col-start-9" data-stagger>
                        @foreach ($rest as $insight)
                            <li class="row-edit first:border-t first:border-line" data-stagger-item>
                                <a href="{{ route('insights.show', ['slug' => app()->getLocale() === 'en' ? $insight->slug_en : $insight->slug_id]) }}" class="group block py-6">
                                    <span class="meta text-xs text-muted">{{ $insight->published_at->translatedFormat('j M Y') }}@if ($insight->category) · {{ $insight->category->name }}@endif</span>
                                    <span class="mt-2 flex items-start gap-3">
                                        <span class="flex-1 font-display text-xl leading-tight"><span class="link-slide">{{ $insight->title }}</span></span>
                                        <x-glyph name="arrow-ne" :size="14" class="arrow-diagonal mt-2" />
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @else
                <p class="mt-14 border border-dashed border-line p-8 text-sm text-muted">{{ __('portal.home.insights_empty') }}</p>
            @endif

            {{-- Legal clinic --}}
            <div class="mt-28 grid-editorial gap-y-10">
                <div class="col-span-12 lg:col-span-4">
                    <h3 class="title flex items-center gap-3">{{ __('portal.home.clinic_title') }} @if ($clinicQuestions->contains('sample', true)) <x-sample-badge class="text-muted" /> @endif</h3>
                    <p class="mt-3 text-muted">{{ __('portal.home.clinic_copy') }}</p>
                    <div class="mt-8 flex flex-wrap gap-2">
                        @foreach (array_slice($clinicCategories, 0, 8, true) as $slug => $label)
                            <a href="{{ route('clinic.index', ['category' => $slug]) }}" class="chip">{{ $label }}</a>
                        @endforeach
                        @if (count($clinicCategories) > 8)
                            <a href="{{ route('clinic.index') }}" class="chip border-ink">+{{ count($clinicCategories) - 8 }}</a>
                        @endif
                    </div>
                </div>
                <ul class="col-span-12 lg:col-span-7 lg:col-start-6" data-stagger>
                    @foreach ($clinicQuestions as $question)
                        <li class="row-edit first:border-t first:border-line" data-stagger-item>
                            <a href="{{ route('clinic.show', ['slug' => $question['slug']]) }}" class="group grid grid-cols-12 gap-4 py-6">
                                <span class="meta col-span-12 text-[0.65rem] uppercase tracking-[0.1em] text-crimson sm:col-span-3">{{ $question['category_label'] }}</span>
                                <span class="col-span-11 sm:col-span-8">
                                    <span class="block text-[1.05rem] font-medium leading-snug"><span class="link-slide">{{ $question['title'] }}</span></span>
                                    <span class="mt-2 block text-sm leading-relaxed text-muted">{{ $question['excerpt'] }}</span>
                                </span>
                                <x-glyph name="arrow-ne" :size="14" class="arrow-diagonal col-span-1 mt-1.5 justify-self-end" />
                            </a>
                        </li>
                    @endforeach
                    <li class="pt-8">
                        <a href="{{ route('clinic.index') }}" class="btn btn-ink">{{ __('portal.home.clinic_all') }} <x-glyph name="arrow-right" class="arrow" /></a>
                    </li>
                </ul>
            </div>

            {{-- Insight index: journals, stream, data privacy hub, infographics --}}
            <div id="indeks" class="mt-28">
                <h3 class="field-label">{{ __('portal.home.library_title') }}</h3>
                <ul class="mt-6 grid gap-px border border-line bg-line sm:grid-cols-2 lg:grid-cols-4" data-stagger>
                    @foreach (['journal', 'stream', 'privacy', 'infographics'] as $key)
                        @php
                            [$label, $description] = __("portal.pillars.insights.items.$key");
                            $item = collect($navPillars['insights']['items'])->firstWhere('key', $key);
                        @endphp
                        <li class="bg-paper" data-stagger-item>
                            @if ($item['soon'])
                                <div class="flex h-full min-h-52 flex-col justify-between p-7">
                                    <span class="badge-soon self-start">{{ __('portal.status.soon') }}</span>
                                    <span>
                                        <span class="block font-display text-xl text-ink/60">{{ $label }}</span>
                                        <span class="mt-2 block text-sm text-muted">{{ $description }}</span>
                                    </span>
                                </div>
                            @else
                                <a href="{{ $item['url'] }}" class="group flex h-full min-h-52 flex-col justify-between p-7 transition-colors hover:bg-alabaster">
                                    <x-glyph name="arrow-ne" class="arrow-diagonal self-end" />
                                    <span>
                                        <span class="block font-display text-xl"><span class="link-slide">{{ $label }}</span></span>
                                        <span class="mt-2 block text-sm text-muted">{{ $description }}</span>
                                    </span>
                                </a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </section>

    {{-- =========================================================
         04 — EVENTS, LEARNING & FIRM
    ========================================================== --}}
    <section id="acara" class="section" aria-labelledby="acara-title">
        <div class="shell">
            <p class="eyebrow text-crimson">{{ __('portal.home.firm_eyebrow') }}</p>
            <h2 id="acara-title" class="headline mt-6 max-w-4xl" data-reveal>{{ __('portal.home.firm_title') }}</h2>

            <div class="mt-16 grid-editorial gap-y-16">
                {{-- Events --}}
                <div class="col-span-12 lg:col-span-6">
                    <h3 class="title flex items-center gap-3">{{ __('portal.home.events_title') }} @if ($events->contains('sample', true)) <x-sample-badge class="text-muted" /> @endif</h3>
                    <span class="hairline mt-8" data-hairline></span>
                    <ul data-stagger>
                        @forelse ($events as $event)
                            <li class="row-edit flex items-center gap-6 py-6" data-stagger-item>
                                <span class="w-16 shrink-0 text-center">
                                    <span class="block font-display text-3xl leading-none">{{ $event['date']->format('d') }}</span>
                                    <span class="meta mt-1 block text-[0.65rem] uppercase text-muted">{{ $event['date']->translatedFormat('M Y') }}</span>
                                </span>
                                <span class="flex-1">
                                    <span class="meta block text-[0.65rem] uppercase tracking-[0.1em] text-crimson">{{ $event['format'] }}</span>
                                    <span class="mt-1 block font-medium leading-snug">{{ $event['title'] }}</span>
                                    <span class="meta mt-1 block text-xs text-muted">{{ $event['date']->format('H.i') }} WIB {{ $event['location'] ? '· '.$event['location'] : '' }}</span>
                                </span>
                                @if ($event['url'])
                                    <a href="{{ $event['url'] }}" target="_blank" rel="noopener noreferrer" class="link-slide shrink-0 text-sm font-semibold">{{ __('portal.home.register') }}</a>
                                @endif
                            </li>
                        @empty
                            <li class="py-8 text-sm text-muted">{{ __('portal.home.events_empty') }}</li>
                        @endforelse
                    </ul>
                </div>

                {{-- Online courses --}}
                <div id="kelas" class="col-span-12 lg:col-span-5 lg:col-start-8">
                    <h3 class="title flex items-center gap-3">{{ __('portal.home.courses_title') }} @if ($courses->contains('sample', true)) <x-sample-badge class="text-muted" /> @endif</h3>
                    <ul class="mt-8 grid gap-4" data-stagger>
                        @forelse ($courses as $course)
                            <li class="card-edit p-6" data-stagger-item>
                                <div class="flex items-center justify-between text-xs">
                                    <span class="meta uppercase tracking-[0.1em] text-muted">{{ $course['topic'] }}</span>
                                    <span class="meta text-muted">{{ __('portal.home.modules', ['count' => $course['modules']]) }} · {{ $course['level'] }}</span>
                                </div>
                                <p class="mt-4 font-display text-xl leading-tight">{{ $course['title'] }}</p>
                                @if ($course['url'])
                                    <a href="{{ $course['url'] }}" target="_blank" rel="noopener noreferrer" class="link-slide mt-4 inline-block text-sm font-semibold">{{ __('portal.home.register') }}</a>
                                @endif
                            </li>
                        @empty
                            <li class="text-sm text-muted">{{ __('portal.home.courses_empty') }}</li>
                        @endforelse
                    </ul>
                </div>
            </div>

            {{-- Advocate professional education band --}}
            <div id="pkpa" class="on-dark mt-24 grid gap-10 bg-obsidian p-8 text-paper sm:p-14 lg:grid-cols-12" data-clip>
                <div class="lg:col-span-7">
                    <x-glyph name="scale" :size="28" class="text-brass" />
                    <h3 class="headline mt-6 text-[clamp(1.6rem,2.8vw,2.6rem)]">{{ __('portal.home.advocate_title') }}</h3>
                </div>
                <div class="flex flex-col justify-end gap-8 lg:col-span-5">
                    <p class="leading-relaxed text-muted-dark">{{ __('portal.home.advocate_copy') }}</p>
                    <a href="#kontak" class="btn btn-light self-start" data-magnetic>{{ __('portal.home.advocate_cta') }} <x-glyph name="arrow-ne" class="arrow" /></a>
                </div>
            </div>

            <div class="mt-28 grid-editorial gap-y-16">
                {{-- Awards (CMS, verified only) --}}
                <div id="penghargaan" class="col-span-12 lg:col-span-5">
                    <h3 class="title">{{ __('portal.home.awards_title') }}</h3>
                    <span class="hairline mt-8" data-hairline></span>
                    @forelse ($awards as $award)
                        <div class="row-edit grid grid-cols-[4rem_1fr] gap-4 py-5">
                            <span class="meta text-sm text-crimson">{{ $award->award_year }}</span>
                            <div>
                                @if ($award->source_url)
                                    <a href="{{ $award->source_url }}" target="_blank" rel="noopener noreferrer" class="link-slide font-medium">{{ $award->name }}</a>
                                @else
                                    <span class="font-medium">{{ $award->name }}</span>
                                @endif
                                <p class="mt-1 text-sm text-muted">{{ $award->issuer }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="py-8 text-sm text-muted">{{ __('portal.home.awards_empty') }}</p>
                    @endforelse
                </div>

                {{-- Practice leaders (CMS) --}}
                <div id="praktisi" class="col-span-12 lg:col-span-6 lg:col-start-7">
                    <h3 class="title">{{ __('portal.home.people_title') }}</h3>
                    @if ($lawyers->isNotEmpty())
                        <ul class="mt-8 grid gap-4 sm:grid-cols-2" data-stagger>
                            @foreach ($lawyers as $lawyer)
                                @php
                                    $initials = collect(explode(' ', (string) $lawyer->name))->filter()->take(2)->map(fn ($part) => mb_substr($part, 0, 1))->implode('');
                                @endphp
                                <li class="card-edit group p-6" data-stagger-item>
                                    @if ($photo = $lawyer->getFirstMediaUrl('photo'))
                                        <img src="{{ $photo }}" alt="" loading="lazy" class="size-20 rounded-full object-cover">
                                    @else
                                        <span class="grid size-14 place-items-center rounded-full bg-obsidian font-display text-xl text-paper">{{ $initials }}</span>
                                    @endif
                                    <p class="mt-6 font-display text-xl leading-tight">{{ $lawyer->name }}</p>
                                    <p class="mt-1 text-sm text-muted">{{ $lawyer->position }}</p>
                                </li>
                            @endforeach
                        </ul>
                    @else
                        <p class="mt-8 border border-dashed border-line p-8 text-sm text-muted">{{ __('portal.home.people_empty') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Testimonials (CMS, consented only) --}}
    @if ($testimonials->isNotEmpty())
        <section class="section border-t border-line bg-paper" aria-labelledby="testimonials-title">
            <div class="shell">
                <h2 id="testimonials-title" class="headline max-w-3xl" data-reveal>{{ __('portal.home.testimonials_title') }}</h2>
                <div class="mt-14 grid gap-px border border-line bg-line md:grid-cols-3" data-stagger>
                    @foreach ($testimonials as $testimonial)
                        <figure class="flex flex-col justify-between bg-paper p-8" data-stagger-item>
                            <blockquote class="font-display font-medium text-xl leading-snug">“{{ $testimonial->quote }}”</blockquote>
                            <figcaption class="mt-10 text-sm">
                                <span class="block font-semibold">{{ $testimonial->person_name }}</span>
                                @if ($testimonial->person_role)
                                    <span class="text-muted">{{ $testimonial->person_role }}</span>
                                @endif
                            </figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- =========================================================
         CONTACT
    ========================================================== --}}
    <section id="kontak" class="on-dark section relative overflow-hidden bg-obsidian text-paper" aria-labelledby="kontak-title">
        <div class="shell grid-editorial gap-y-12">
            <div class="col-span-12 lg:col-span-8">
                <p class="eyebrow text-brass">{{ __('portal.home.contact_eyebrow') }}</p>
                <h2 id="kontak-title" class="display mt-8 text-[clamp(2rem,4.4vw,4.25rem)]" data-reveal>{{ __('portal.home.contact_title') }}</h2>
            </div>
            <div class="col-span-12 flex flex-col justify-end gap-8 lg:col-span-4">
                @if ($office)
                    <address class="not-italic leading-relaxed text-muted-dark">
                        @if ($office->name) <span class="block text-paper">{{ $office->name }}</span> @endif
                        @if ($office->address) <span class="block">{{ $office->address }}</span> @endif
                    </address>
                @else
                    <p class="text-sm text-muted-dark">{{ __('portal.home.contact_empty') }}</p>
                @endif
                <a href="{{ route('clinic.index') }}#ajukan" class="group flex items-center gap-5 text-lg font-semibold">
                    <span class="orb size-16" data-magnetic><x-glyph name="arrow-ne" :size="20" /></span>
                    <span class="link-slide">{{ __('portal.home.contact_cta') }}</span>
                </a>
            </div>
        </div>
    </section>
@endsection
