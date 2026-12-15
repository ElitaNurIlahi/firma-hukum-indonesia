@extends('layouts.site')

@use('App\Support\PortalContent')
@use('Illuminate\Support\Carbon')

@section('title', $question['title'])
@section('description', $question['excerpt'])

@php
    $bodyText = collect($question['body'])->flatten()->implode(' ');
    $minutes = PortalContent::readingMinutes($question['title'].' '.$bodyText);
@endphp

@section('content')
    <article class="pt-[calc(var(--spacing-header)+3.5rem)]">
        <header class="shell">
            <a href="{{ route('clinic.index') }}" class="group inline-flex items-center gap-2 text-sm text-muted transition-colors hover:text-ink">
                <x-glyph name="arrow-left" :size="14" class="transition-transform group-hover:-translate-x-1" /> {{ __('portal.clinic.back') }}
            </a>

            <div class="mt-12 grid-editorial gap-y-8">
                <div class="col-span-12 lg:col-span-9">
                    <p class="flex flex-wrap items-center gap-4 text-xs">
                        <a href="{{ route('clinic.index', ['category' => $question['category']]) }}" class="mono uppercase tracking-[0.1em] text-crimson">{{ $categories[$question['category']] }}</a>
                        <span class="mono text-muted">{{ Carbon::parse($question['date'])->translatedFormat('j F Y') }}</span>
                        <span class="mono text-muted">{{ __('portal.article.minutes', ['count' => $minutes]) }}</span>
                        <x-sample-badge class="text-muted" />
                    </p>
                    <h1 class="headline mt-6">{{ $question['title'] }}</h1>
                    <p class="lede mt-8 max-w-3xl text-muted">{{ $question['excerpt'] }}</p>
                </div>
            </div>
            <span class="hairline mt-14" data-hairline></span>
        </header>

        <div class="shell grid-editorial gap-y-12 py-14">
            {{-- Sticky rail --}}
            <aside class="col-span-12 lg:col-span-3">
                <div class="grid gap-10 lg:sticky lg:top-[calc(var(--spacing-header)+2.5rem)]">
                    <div>
                        <p class="field-label">{{ __('portal.clinic.answered_by') }}</p>
                        <p class="mt-2 font-medium">{{ $brandName ?? config('app.name') }}</p>
                    </div>

                    <nav aria-label="{{ __('portal.article.contents') }}" class="hidden lg:block">
                        <p class="field-label">{{ __('portal.article.contents') }}</p>
                        <ol class="mt-3 grid gap-2 text-sm">
                            @foreach ($question['body'] as [$heading])
                                <li><a href="#bagian-{{ $loop->iteration }}" class="link-slide text-muted hover:text-ink">{{ $heading }}</a></li>
                            @endforeach
                        </ol>
                    </nav>

                    @include('partials.article-meta', ['shareTitle' => $question['title']])
                </div>
            </aside>

            {{-- Body --}}
            <div class="col-span-12 lg:col-span-7 lg:col-start-5">
                <div class="prose-edit">
                    @foreach ($question['body'] as [$heading, $paragraph])
                        @unless ($loop->first)
                            <h2 id="bagian-{{ $loop->iteration }}" class="scroll-mt-32">{{ $heading }}</h2>
                        @else
                            <h2 id="bagian-{{ $loop->iteration }}" class="!mt-0 scroll-mt-32">{{ $heading }}</h2>
                        @endunless
                        <p>{{ $paragraph }}</p>
                    @endforeach
                </div>

                {{-- Legal basis --}}
                <section class="mt-16 border-t-2 border-ink pt-6" aria-labelledby="basis-title">
                    <h2 id="basis-title" class="field-label">{{ __('portal.clinic.legal_basis') }}</h2>
                    <ul class="mt-4">
                        @foreach ($question['basis'] as $basis)
                            <li class="mono border-b border-line py-3 text-sm">{{ $basis }}</li>
                        @endforeach
                    </ul>
                    @if ($document)
                        <button type="button" x-data x-on:click="$store.ui.openDrawer(@js(PortalContent::preview($document)))" class="group mt-6 inline-flex items-center gap-3 text-sm font-semibold">
                            <x-glyph name="document" />
                            <span class="link-slide">{{ $document['number'] }} — {{ __('portal.drawer.preview') }}</span>
                        </button>
                    @endif
                </section>

                <p class="mt-12 border-l-2 border-crimson pl-5 text-sm leading-relaxed text-muted">{{ __('portal.clinic.disclaimer') }}</p>
            </div>
        </div>

        {{-- Related questions --}}
        <section class="border-t border-line bg-paper py-[var(--spacing-section)]" aria-labelledby="related-title">
            <div class="shell">
                <div class="flex flex-wrap items-end justify-between gap-6">
                    <h2 id="related-title" class="title-serif">{{ __('portal.clinic.related') }}</h2>
                    <a href="{{ route('clinic.index') }}#ajukan" class="btn btn-crimson">{{ __('portal.clinic.ask_title') }} <x-glyph name="arrow-right" class="arrow" /></a>
                </div>
                <ul class="mt-10 grid gap-px border border-line bg-line md:grid-cols-3" data-stagger>
                    @foreach ($related as $item)
                        <li class="bg-paper" data-stagger-item>
                            <a href="{{ route('clinic.show', ['slug' => $item['slug']]) }}" class="group flex h-full flex-col justify-between gap-10 p-7 transition-colors hover:bg-alabaster">
                                <span class="mono text-[0.65rem] uppercase tracking-[0.1em] text-crimson">{{ $categories[$item['category']] }}</span>
                                <span class="flex items-start gap-3">
                                    <span class="flex-1 font-serif text-2xl leading-tight"><span class="link-slide">{{ $item['title'] }}</span></span>
                                    <x-glyph name="arrow-ne" :size="14" class="arrow-diagonal mt-2" />
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    </article>
@endsection
