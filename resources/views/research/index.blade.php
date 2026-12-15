@extends('layouts.site')

@use('App\Support\PortalContent')

@section('title', __('portal.research.title'))

@php
    $payload = $documents->map(fn (array $document): array => PortalContent::preview($document))->values();
    $collectionLabels = collect(PortalContent::COLLECTIONS)->mapWithKeys(fn ($key) => [$key => __('portal.collections.'.$key)]);
@endphp

@section('content')
    <div
        x-data="research({
            documents: @js($payload),
            collection: @js($collection),
            selected: @js($selected['slug'] ?? null),
            question: @js($query),
        })"
        :class="focus ? 'on-dark bg-charcoal text-paper' : 'bg-alabaster'"
        class="min-h-svh pt-[var(--spacing-header)] transition-colors duration-500"
    >
        {{-- Toolbar --}}
        <div class="border-b" :class="focus ? 'border-line-dark' : 'border-line'">
            <div class="shell flex flex-wrap items-end justify-between gap-6 pt-12 pb-0">
                <div>
                    <p class="eyebrow" :class="focus ? 'text-brass' : 'text-crimson'">{{ __('portal.pillars.research.label') }} <span class="badge-pro ml-2">PRO</span></p>
                    <h1 class="headline mt-4">{{ __('portal.research.title') }}</h1>
                    <p class="mt-3 max-w-xl" :class="focus ? 'text-muted-dark' : 'text-muted'">{{ __('portal.research.intro') }}</p>
                </div>
                <div class="flex items-center gap-3 pb-1">
                    @if ($documents->contains('sample', true)) <x-sample-badge /> @endif
                    <button type="button" x-on:click="focus = !focus" :aria-pressed="focus.toString()" class="chip gap-2">
                        <x-glyph name="focus" :size="14" /> {{ __('portal.research.focus') }}
                    </button>
                </div>

                <div class="tabs mt-6 w-full border-b-0" role="tablist" x-ref="tablist" aria-label="{{ __('portal.home.database_title') }}">
                    @foreach ($collectionLabels as $key => $label)
                        <button
                            type="button"
                            role="tab"
                            data-tab="{{ $key }}"
                            :aria-selected="(collection === '{{ $key }}').toString()"
                            :tabindex="collection === '{{ $key }}' ? 0 : -1"
                            x-on:click="setCollection('{{ $key }}')"
                            x-on:keydown.arrow-right.prevent="stepCollection(1)"
                            x-on:keydown.arrow-left.prevent="stepCollection(-1)"
                            :class="focus && 'text-paper/60 hover:text-paper aria-selected:text-paper'"
                            class="tab"
                        >{{ $label }}</button>
                    @endforeach
                    <span class="tab-indicator" :class="focus && '!bg-brass'" aria-hidden="true"></span>
                </div>
            </div>
        </div>

        <div class="shell">
        <div class="grid gap-px lg:grid-cols-12" :class="focus ? 'bg-line-dark' : 'bg-line'">
            {{-- Pane 1: filters + results --}}
            <section x-show="!focus" class="lg:col-span-4 xl:col-span-3" :class="focus ? 'bg-charcoal' : 'bg-alabaster'" aria-label="{{ __('portal.research.filter') }}">
                <div class="grid gap-5 py-8 lg:pr-8">
                    <label class="block">
                        <span class="field-label">{{ __('portal.research.filter_query') }}</span>
                        <input type="search" x-model="filters.q" class="field" autocomplete="off">
                    </label>
                    <div class="grid grid-cols-2 gap-5">
                        <label class="block">
                            <span class="field-label">{{ __('portal.research.filter_year') }}</span>
                            <select x-model="filters.year" class="field cursor-pointer">
                                <option value="">{{ __('portal.research.all') }}</option>
                                <template x-for="year in years" :key="year"><option :value="year" x-text="year"></option></template>
                            </select>
                        </label>
                        <label class="block">
                            <span class="field-label">{{ __('portal.research.filter_status') }}</span>
                            <select x-model="filters.status" class="field cursor-pointer">
                                <option value="">{{ __('portal.research.all') }}</option>
                                <template x-for="status in statuses" :key="status"><option :value="status" x-text="status"></option></template>
                            </select>
                        </label>
                    </div>
                    <p class="meta text-xs text-muted" aria-live="polite" x-text="@js(__('portal.research.results', ['count' => '__COUNT__'])).replace('__COUNT__', filtered.length)"></p>
                </div>

                <ul class="border-t border-line lg:max-h-[calc(100svh-var(--spacing-header)-2rem)] lg:overflow-y-auto" data-lenis-prevent>
                    <template x-for="document in filtered" :key="document.slug">
                        <li class="row-edit lg:pr-4">
                            <button type="button" x-on:click="select(document.slug)" :aria-current="(selectedSlug === document.slug).toString()" class="group relative block w-full py-5 pl-4 text-left">
                                <span class="absolute inset-y-3 left-0 w-0.5 bg-crimson transition-opacity" :class="selectedSlug === document.slug ? 'opacity-100' : 'opacity-0'"></span>
                                <span class="meta block text-xs text-crimson" x-text="document.number"></span>
                                <span class="mt-1.5 block font-medium leading-snug" x-text="document.title"></span>
                                <span class="mt-2 flex gap-3 text-xs text-muted"><span x-text="document.status"></span><span class="meta" x-text="document.year"></span></span>
                            </button>
                        </li>
                    </template>
                    <li x-show="filtered.length === 0" class="py-10 pr-4 text-sm text-muted" x-text="collectionCount === 0 ? @js(__('portal.research.collection_empty')) : @js(__('portal.research.empty'))"></li>
                </ul>
            </section>

            {{-- Pane 2: reader --}}
            <article
                x-ref="reader"
                class="min-h-[60svh] transition-colors"
                :class="[focus ? 'bg-charcoal lg:col-span-12' : 'bg-paper lg:col-span-8 xl:col-span-6']"
                aria-live="polite"
            >
                <div class="mx-auto max-w-[var(--container-read)] px-6 py-12 sm:px-10 lg:py-16">
                    <template x-if="!current">
                        <div class="grid min-h-[40svh] place-items-center text-center" :class="focus ? 'text-muted-dark' : 'text-muted'">
                            <div>
                                <x-glyph name="document" :size="32" class="mx-auto opacity-50" />
                                <p class="mt-4 text-sm">{{ __('portal.research.select') }}</p>
                            </div>
                        </div>
                    </template>
                    <template x-if="current">
                        <div>
                            <p class="meta text-xs" :class="focus ? 'text-muted-dark' : 'text-muted'" x-text="current.kicker"></p>
                            <p class="meta mt-6 text-sm" :class="focus ? 'text-brass' : 'text-crimson'" x-text="current.number"></p>
                            <h2 class="headline mt-4 text-[clamp(1.6rem,2.5vw,2.25rem)]" x-text="current.title"></h2>
                            <dl class="mt-10 grid grid-cols-3 border-y text-sm" :class="focus ? 'border-line-dark' : 'border-line'">
                                <div class="py-4 pr-4">
                                    <dt class="field-label">{{ __('portal.research.filter_type') }}</dt>
                                    <dd class="mt-1 font-medium" x-text="current.type"></dd>
                                </div>
                                <div class="border-x px-4 py-4" :class="focus ? 'border-line-dark' : 'border-line'">
                                    <dt class="field-label">{{ __('portal.research.filter_status') }}</dt>
                                    <dd class="mt-1 font-medium" x-text="current.status"></dd>
                                </div>
                                <div class="py-4 pl-4">
                                    <dt class="field-label">{{ __('portal.research.issued') }}</dt>
                                    <dd class="meta mt-1" x-text="current.issued"></dd>
                                </div>
                            </dl>
                            <h3 class="field-label mt-12">{{ __('portal.research.summary') }}</h3>
                            <p class="mt-4 text-[1.125rem] leading-[1.8]" x-text="current.summary"></p>
                            <a x-show="current.source" :href="current.source" target="_blank" rel="noopener noreferrer" class="group mt-12 inline-flex items-center gap-3 text-sm font-semibold">
                                <span class="link-slide">{{ __('portal.research.source') }}</span> <x-glyph name="arrow-ne" :size="14" class="arrow-diagonal" />
                            </a>
                        </div>
                    </template>
                </div>
            </article>

            {{-- Pane 3: research assistant --}}
            <aside
                id="asisten"
                x-show="!focus"
                class="on-dark bg-obsidian text-paper lg:col-span-12 xl:col-span-3"
                aria-labelledby="assistant-title"
            >
                <div class="flex h-full flex-col px-6 py-8 xl:sticky xl:top-[var(--spacing-header)] xl:max-h-[calc(100svh-var(--spacing-header))]">
                    <h2 id="assistant-title" class="flex items-center gap-3 text-sm font-semibold">
                        <x-glyph name="spark" :size="18" class="text-brass" /> {{ __('portal.research.assistant_title') }}
                    </h2>
                    <p class="mt-2 text-sm text-muted-dark">{{ __('portal.research.assistant_intro') }}</p>

                    <ol class="mt-6 flex-1 space-y-5 overflow-y-auto overscroll-contain pr-1" x-ref="thread" data-lenis-prevent aria-live="polite">
                        <template x-for="(message, index) in messages" :key="index">
                            <li>
                                <template x-if="message.role === 'user'">
                                    <p class="ml-6 bg-graphite px-4 py-3 text-sm leading-relaxed" x-text="message.text"></p>
                                </template>
                                <template x-if="message.role === 'assistant'">
                                    <div class="text-sm leading-relaxed">
                                        <p class="text-paper/80" x-text="message.text"></p>
                                        <ul class="mt-3 space-y-2" x-show="message.results.length">
                                            <template x-for="(result, position) in message.results" :key="result.url + position">
                                                <li>
                                                    <a
                                                        :href="result.url"
                                                        x-on:click="if (result.doc && byslug(result.doc)) { $event.preventDefault(); select(result.doc) }"
                                                        class="group block border border-line-dark p-3 transition-colors hover:border-paper/50"
                                                    >
                                                        <span class="meta block text-[0.6rem] uppercase tracking-[0.1em] text-brass" x-text="result.label"></span>
                                                        <span class="mt-1 block leading-snug" x-text="result.title"></span>
                                                    </a>
                                                </li>
                                            </template>
                                        </ul>
                                    </div>
                                </template>
                            </li>
                        </template>
                        <li x-show="thinking" class="meta text-xs text-muted-dark">{{ __('portal.research.assistant_working') }}</li>
                    </ol>

                    <form x-on:submit.prevent="ask()" class="mt-6 border-t border-line-dark pt-4">
                        <label for="assistant-input" class="sr-only">{{ __('portal.research.assistant_title') }}</label>
                        <div class="flex items-end gap-2">
                            <textarea
                                id="assistant-input"
                                x-model="draft"
                                x-on:keydown.enter="if (!$event.shiftKey) { $event.preventDefault(); ask() }"
                                rows="2"
                                class="field min-h-0 resize-none py-2 text-sm"
                                placeholder="{{ __('portal.home.assistant_placeholder') }}"
                            ></textarea>
                            <button type="submit" class="orb size-10" :disabled="thinking" aria-label="{{ __('portal.home.assistant_submit') }}">
                                <x-glyph name="send" />
                            </button>
                        </div>
                        <p class="mt-3 text-[0.7rem] leading-relaxed text-muted-dark">{{ __('portal.research.assistant_notice') }}</p>
                    </form>
                </div>
            </aside>
        </div>
        </div>
    </div>

    <script>
        window.__researchStrings = @js([
            'answer' => __('portal.research.assistant_answer'),
            'none' => __('portal.research.assistant_none'),
        ]);
    </script>
@endsection
