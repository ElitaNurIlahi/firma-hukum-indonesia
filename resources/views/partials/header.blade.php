@php
    $currentLocale = app()->getLocale();
@endphp
<header
    x-data="siteHeader('{{ $theme }}')"
    x-on:scroll.window.passive="onScroll()"
    :class="classes()"
    class="fixed inset-x-0 top-0 z-50 border-b transition-[background-color,color,border-color,transform] duration-500 ease-[var(--ease-editorial)]"
    data-theme="{{ $theme }}"
>
    <div class="shell flex h-[var(--spacing-header)] items-center gap-4 lg:gap-8">
        {{-- Brand --}}
        <a href="{{ route('home') }}" class="group flex shrink-0 items-center gap-3" aria-label="{{ $brandName }} — {{ __('portal.a11y.home') }}">
            <span class="grid size-9 place-items-center rounded-full border border-current/40 font-display text-xl leading-none transition-colors group-hover:border-current">F</span>
            <span class="hidden text-[0.95rem] font-semibold tracking-[-0.02em] sm:block">{{ $brandName }}</span>
        </a>

        {{-- Quick search (Cmd/Ctrl + K) --}}
        <button
            type="button"
            x-on:click="$store.ui.openSearch()"
            class="ml-auto hidden h-11 w-full max-w-sm items-center gap-3 rounded-full border border-current/20 px-4 text-left text-sm opacity-90 transition hover:border-current/50 hover:opacity-100 lg:flex"
            aria-label="{{ __('portal.a11y.open_search') }}"
            aria-keyshortcuts="Control+K Meta+K"
        >
            <x-glyph name="search" />
            <span class="truncate opacity-70">{{ __('portal.header.search') }}</span>
            <span class="ml-auto flex gap-1"><span class="kbd" x-text="$store.ui.modKey">Ctrl</span><span class="kbd">K</span></span>
        </button>

        <div class="ml-auto flex items-center gap-1 sm:gap-3 lg:ml-0">
            <button type="button" x-on:click="$store.ui.openSearch()" class="grid size-11 place-items-center rounded-full lg:hidden" aria-label="{{ __('portal.a11y.open_search') }}">
                <x-glyph name="search" :size="18" />
            </button>

            {{-- Language switcher --}}
            <nav class="meta flex items-center text-[0.72rem] tracking-[0.12em]" aria-label="{{ __('portal.a11y.language') }}">
                @foreach (LaravelLocalization::getSupportedLocales() as $code => $properties)
                    @if ($code === $currentLocale)
                        <span aria-current="true" class="px-1.5 py-2 font-semibold">{{ strtoupper($code) }}</span>
                    @else
                        <a href="{{ LaravelLocalization::getLocalizedURL($code, null, [], true) }}" hreflang="{{ $code }}" lang="{{ $code }}" class="px-1.5 py-2 opacity-55 transition-opacity hover:opacity-100">
                            {{ strtoupper($code) }}<span class="sr-only"> — {{ $properties['native'] }}</span>
                        </a>
                    @endif
                    @unless ($loop->last)
                        <span class="opacity-30" aria-hidden="true">/</span>
                    @endunless
                @endforeach
            </nav>

            <a href="{{ route('clinic.index') }}#ajukan" class="btn btn-crimson hidden min-h-10 px-4 text-[0.8rem] md:inline-flex">
                {{ __('portal.header.consult') }}
            </a>

            {{-- Full-screen menu toggle --}}
            <button
                type="button"
                x-on:click="$store.ui.toggleMenu()"
                :aria-expanded="$store.ui.menuOpen.toString()"
                aria-controls="mega-menu"
                class="group flex h-11 items-center gap-3 rounded-full pl-3 pr-1 text-sm font-semibold"
            >
                <span class="hidden sm:inline" x-text="$store.ui.menuOpen ? @js(__('portal.header.close')) : @js(__('portal.header.menu'))">{{ __('portal.header.menu') }}</span>
                <span class="relative grid size-10 place-items-center rounded-full border border-current/30 transition-colors group-hover:border-current">
                    <span class="sr-only" x-text="$store.ui.menuOpen ? @js(__('portal.a11y.close_menu')) : @js(__('portal.a11y.open_menu'))">{{ __('portal.a11y.open_menu') }}</span>
                    <span class="absolute h-px w-4 bg-current transition-transform duration-500 ease-[var(--ease-editorial)]" :class="$store.ui.menuOpen ? 'rotate-45' : '-translate-y-[3px]'"></span>
                    <span class="absolute h-px w-4 bg-current transition-transform duration-500 ease-[var(--ease-editorial)]" :class="$store.ui.menuOpen ? '-rotate-45' : 'translate-y-[3px]'"></span>
                </span>
            </button>
        </div>
    </div>
</header>
