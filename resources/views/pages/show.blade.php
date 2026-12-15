@extends('layouts.site')

@use('App\Support\PortalContent')
@use('Illuminate\Support\Str')

@section('title', $page->title)
@section('description', Str::limit(strip_tags((string) $page->excerpt), 160) ?: __('portal.meta.description'))

@section('content')
    <article class="pb-[var(--spacing-section)] pt-[calc(var(--spacing-header)+4rem)]">
        <div class="shell">
            <header class="max-w-4xl">
                <h1 class="headline">{{ $page->title }}</h1>
                @if ($page->excerpt)
                    <p class="lede mt-6 max-w-3xl text-muted">{{ $page->excerpt }}</p>
                @endif
            </header>
            <span class="hairline mt-12" data-hairline></span>
            <div class="prose-edit mt-12 max-w-3xl">{!! PortalContent::article($page->content)['html'] !!}</div>
        </div>
    </article>
@endsection
