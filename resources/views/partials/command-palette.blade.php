<div
    x-data="commandPalette({ emptyTemplate: @js(__('portal.search.empty')) })"
    x-show="$store.ui.searchOpen"
    x-cloak
    x-on:keydown.escape.prevent.stop="$store.ui.closeSearch()"
    class="fixed inset-0 z-[60] flex items-start justify-center px-4 pt-[12vh]"
    role="dialog"
    aria-modal="true"
    aria-labelledby="palette-title"
    data-lenis-prevent
>
    <div
        x-show="$store.ui.searchOpen"
        x-transition.opacity.duration.300ms
        x-on:click="$store.ui.closeSearch()"
        class="scrim absolute inset-0"
        aria-hidden="true"
    ></div>

    <div
        x-show="$store.ui.searchOpen"
        x-trap.noscroll="$store.ui.searchOpen"
        x-transition:enter="transition duration-500 ease-[var(--ease-editorial)]"
        x-transition:enter-start="opacity-0 -translate-y-4 scale-[0.98]"
        x-transition:enter-end="opacity-100 translate-y-0 scale-100"
        x-transition:leave="transition duration-200 ease-out"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        class="relative flex max-h-[76vh] w-full max-w-3xl flex-col overflow-hidden border border-line bg-paper text-ink"
    >
        <h2 id="palette-title" class="sr-only">{{ __('portal.search.title') }}</h2>

        {{-- Input --}}
        <div class="flex items-center gap-4 border-b border-line px-5">
            <x-glyph name="search" :size="20" class="text-muted" />
            <input
                x-ref="input"
                x-model="query"
                x-on:input.debounce.180ms="search()"
                x-on:keydown.arrow-down.prevent="move(1)"
                x-on:keydown.arrow-up.prevent="move(-1)"
                x-on:keydown.enter.prevent="go()"
                type="search"
                role="combobox"
                aria-controls="palette-results"
                aria-autocomplete="list"
                :aria-expanded="(results.length > 0).toString()"
                :aria-activedescendant="results.length ? 'palette-option-' + active : null"
                class="h-16 w-full bg-transparent font-display font-medium text-xl outline-none placeholder:text-muted/70"
                placeholder="{{ __('portal.search.placeholder') }}"
                autocomplete="off"
                spellcheck="false"
            >
            <span x-show="loading" class="size-4 animate-spin rounded-full border border-muted border-t-transparent" aria-hidden="true"></span>
            <button type="button" x-on:click="$store.ui.closeSearch()" class="kbd shrink-0 px-2 text-muted" aria-label="{{ __('portal.a11y.close') }}">Esc</button>
        </div>

        {{-- Scope filter --}}
        <div class="scrollbar-none flex gap-2 overflow-x-auto border-b border-line px-5 py-3" role="group" aria-label="{{ __('portal.research.filter') }}">
            @foreach (\App\Http\Controllers\SearchController::SCOPES as $scope)
                <button type="button" class="chip min-h-8 py-1 text-xs" :aria-pressed="(scope === '{{ $scope }}').toString()" x-on:click="setScope('{{ $scope }}')">
                    {{ __('portal.search.scopes.'.$scope) }}
                </button>
            @endforeach
        </div>

        {{-- Results --}}
        <div class="min-h-40 overflow-y-auto overscroll-contain" aria-live="polite">
            <p x-show="!query.trim()" class="px-5 py-10 text-center text-sm text-muted">{{ __('portal.search.start') }}</p>
            <p x-show="query.trim() && !loading && searched && results.length === 0" class="px-5 py-10 text-center text-sm text-muted" x-text="emptyText"></p>

            <ul id="palette-results" role="listbox" x-show="results.length" aria-label="{{ __('portal.search.title') }}">
                <template x-for="(result, index) in results" :key="result.url + index">
                    <li
                        :id="'palette-option-' + index"
                        role="option"
                        :aria-selected="(index === active).toString()"
                        x-on:mouseenter="active = index"
                        x-on:click="go(index)"
                        :class="index === active ? 'bg-alabaster' : ''"
                        class="group flex cursor-pointer items-start gap-4 border-b border-line px-5 py-4 last:border-b-0"
                    >
                        <span class="meta mt-1 w-24 shrink-0 text-[0.65rem] uppercase tracking-[0.1em] text-crimson" x-text="result.label"></span>
                        <span class="min-w-0 flex-1">
                            <span class="block font-medium leading-snug" x-text="result.title"></span>
                            <span class="mt-1 block truncate text-sm text-muted" x-text="result.excerpt"></span>
                        </span>
                        <span class="meta hidden shrink-0 text-[0.65rem] text-muted sm:block" x-text="result.meta"></span>
                        <x-glyph name="arrow-ne" :size="14" class="mt-1 text-muted transition-transform group-hover:-translate-y-0.5 group-hover:translate-x-0.5" />
                    </li>
                </template>
            </ul>
        </div>

        <div class="meta flex items-center gap-5 border-t border-line bg-alabaster px-5 py-3 text-[0.65rem] text-muted">
            <span class="flex items-center gap-1.5"><span class="kbd">↑</span><span class="kbd">↓</span> {{ __('portal.search.navigate') }}</span>
            <span class="flex items-center gap-1.5"><span class="kbd">↵</span> {{ __('portal.search.open') }}</span>
            <span class="ml-auto hidden sm:block">{{ __('portal.search.hint') }} <span class="kbd" x-text="$store.ui.modKey">Ctrl</span> <span class="kbd">K</span> {{ __('portal.search.hint_suffix') }}</span>
        </div>
    </div>
</div>
