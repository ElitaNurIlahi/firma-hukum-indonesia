@extends('layouts.site')

@use('App\Support\PortalContent')
@use('Illuminate\Support\Str')

@section('title', $insight->title)
@section('description', Str::limit(strip_tags((string) $insight->excerpt), 160))

@php
    // RichEditor HTML can come from lower-privileged authors: always sanitize before output.
    $body = Str::sanitizeHtml((string) $insight->content);
    $minutes = PortalContent::readingMinutes($body);
    $isEnglish = app()->getLocale() === 'en';
@endphp

@section('content')
    <article class="pt-[calc(var(--spacing-header)+3.5rem)]">
        <header class="shell">
            <a href="{{ route('home') }}#wawasan" class="group inline-flex items-center gap-2 text-sm text-muted transition-colors hover:text-ink">
                <x-glyph name="arrow-left" :size="14" class="transition-transform group-hover:-translate-x-1" /> {{ __('portal.article.back') }}
            </a>

            <div class="mt-12 max-w-5xl">
                <p class="flex flex-wrap items-center gap-4 text-xs">
                    @if ($insight->category)
                        <span class="meta uppercase tracking-[0.1em] text-crimson">{{ $insight->category->name }}</span>
                    @endif
                    <span class="meta text-muted">{{ __('portal.article.published') }} {{ $insight->published_at->translatedFormat('j F Y') }}</span>
                    <span class="meta text-muted">{{ __('portal.article.minutes', ['count' => $minutes]) }}</span>
                </p>
                <h1 class="headline mt-6">{{ $insight->title }}</h1>
                @if ($insight->excerpt)
                    <p class="lede mt-8 max-w-3xl text-muted">{{ $insight->excerpt }}</p>
                @endif
            </div>
        </header>

        <div class="shell mt-14">
            <div class="cover-type aspect-[21/8] min-h-56" data-clip>
                @if ($cover = $insight->getFirstMediaUrl('cover'))
                    <img src="{{ $cover }}" alt="" class="absolute inset-0 size-full object-cover">
                @else
                <div class="absolute inset-0 flex items-end justify-between p-8 sm:p-12" data-clip-inner>
                    <span class="meta text-xs text-brass">{{ $insight->category?->name }}</span>
                    <span class="font-display text-[clamp(6rem,16vw,14rem)] leading-[0.7] text-paper/10" aria-hidden="true">§</span>
                </div>
                @endif
            </div>
        </div>

        <div class="shell grid-editorial gap-y-12 py-16">
            <aside class="col-span-12 lg:col-span-3">
                <div class="grid gap-10 lg:sticky lg:top-[calc(var(--spacing-header)+2.5rem)]">
                    @if ($insight->lawyers->isNotEmpty())
                        <div>
                            <p class="field-label">{{ __('portal.article.authors') }}</p>
                            <ul class="mt-3 grid gap-3">
                                @foreach ($insight->lawyers as $lawyer)
                                    <li>
                                        <span class="block font-medium">{{ $lawyer->name }}</span>
                                        <span class="text-sm text-muted">{{ $lawyer->position }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    @include('partials.article-meta', ['shareTitle' => $insight->title])
                </div>
            </aside>

            <div class="prose-edit col-span-12 lg:col-span-7 lg:col-start-5">
                {!! $body !!}
            </div>
        </div>

        @if ($related->isNotEmpty())
            <section class="border-t border-line bg-paper py-[var(--spacing-section)]" aria-labelledby="related-title">
                <div class="shell">
                    <h2 id="related-title" class="title">{{ __('portal.article.related') }}</h2>
                    <ul class="mt-10 grid gap-px border border-line bg-line md:grid-cols-3" data-stagger>
                        @foreach ($related as $item)
                            <li class="bg-paper" data-stagger-item>
                                <a href="{{ route('insights.show', ['slug' => $isEnglish ? $item->slug_en : $item->slug_id]) }}" class="group flex h-full flex-col justify-between gap-10 p-7 transition-colors hover:bg-alabaster">
                                    <span class="meta text-xs text-muted">{{ $item->published_at->translatedFormat('j M Y') }}</span>
                                    <span class="flex items-start gap-3">
                                        <span class="flex-1 font-display text-xl leading-tight"><span class="link-slide">{{ $item->title }}</span></span>
                                        <x-glyph name="arrow-ne" :size="14" class="arrow-diagonal mt-2" />
                                    </span>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </section>
        @endif
    </article>
@endsection
