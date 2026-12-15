@php
    $pillarKeys = array_keys($navPillars);
@endphp
<div
    id="mega-menu"
    x-data="{ active: @js($pillarKeys[0]), open: null }"
    x-show="$store.ui.menuOpen"
    x-cloak
    x-on:keydown.escape.window="$store.ui.closeMenu()"
    x-transition:enter="overlay-enter"
    x-transition:enter-start="[clip-path:inset(0_0_100%_0)]"
    x-transition:enter-end="[clip-path:inset(0_0_0_0)]"
    x-transition:leave="overlay-enter"
    x-transition:leave-start="[clip-path:inset(0_0_0_0)]"
    x-transition:leave-end="[clip-path:inset(0_0_100%_0)]"
    class="on-dark fixed inset-0 z-40 overflow-y-auto overscroll-contain bg-obsidian text-paper"
    role="dialog"
    aria-modal="true"
    aria-label="{{ __('portal.a11y.main_nav') }}"
    data-lenis-prevent
>
    <nav class="shell flex min-h-full flex-col pb-10 pt-[calc(var(--spacing-header)+2.5rem)]" aria-label="{{ __('portal.a11y.main_nav') }}">
        <div class="grid-editorial flex-1 gap-y-10">
            {{-- Left: the four pillars --}}
            <ol class="col-span-12 lg:col-span-6 xl:col-span-5">
                @foreach ($navPillars as $key => $pillar)
                    <li
                        class="border-b border-line-dark transition-[opacity,transform] duration-700 ease-[var(--ease-editorial)]"
                        :class="$store.ui.menuOpen ? 'opacity-100 translate-y-0' : 'opacity-0 translate-y-8'"
                        style="transition-delay: {{ 180 + $loop->index * 70 }}ms"
                    >
                        {{-- Desktop: hover/focus previews the pillar on the right --}}
                        <button
                            type="button"
                            x-on:mouseenter="active = '{{ $key }}'"
                            x-on:focus="active = '{{ $key }}'"
                            x-on:click="active = '{{ $key }}'; open = open === '{{ $key }}' ? null : '{{ $key }}'"
                            :aria-expanded="(open === '{{ $key }}').toString()"
                            class="group flex w-full items-baseline gap-5 py-5 text-left lg:py-6"
                        >
                            <span class="meta w-8 text-xs text-brass">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            <span
                                class="font-display text-[clamp(1.6rem,3.2vw,2.9rem)] leading-none tracking-[-0.02em] transition-[color,transform] duration-500 ease-[var(--ease-editorial)]"
                                :class="active === '{{ $key }}' ? 'text-paper lg:translate-x-3' : 'text-paper/45'"
                            >{{ $pillar['label'] }}</span>
                            <x-glyph name="plus" :size="20" class="ml-auto self-center transition-transform duration-500 lg:hidden" x-bind:class="open === '{{ $key }}' && 'rotate-45'" />
                        </button>

                        {{-- Mobile: accordion --}}
                        <div x-show="open === '{{ $key }}'" x-collapse class="lg:hidden">
                            <ul class="grid gap-1 pb-6 pl-[3.25rem]">
                                @foreach ($pillar['items'] as $item)
                                    <li>
                                        <a href="{{ $item['url'] }}" x-on:click="$store.ui.closeMenu()" class="flex items-center gap-3 py-2 text-[0.95rem] text-paper/80 hover:text-paper">
                                            {{ $item['label'] }}
                                            @if ($item['pro']) <span class="badge-pro">PRO</span> @endif
                                            @if ($item['soon']) <span class="badge-soon">{{ __('portal.status.soon') }}</span> @endif
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    </li>
                @endforeach
            </ol>

            {{-- Right: interactive preview of the active pillar --}}
            <div class="relative col-span-12 hidden min-h-[34rem] lg:col-span-6 lg:col-start-7 lg:block">
                @foreach ($navPillars as $key => $pillar)
                    <section
                        x-show="active === '{{ $key }}'"
                        x-transition:enter="transition duration-500 ease-[var(--ease-editorial)]"
                        x-transition:enter-start="opacity-0 translate-y-3"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        class="absolute inset-x-0 top-0"
                        aria-label="{{ $pillar['label'] }}"
                        @if (! $loop->first) x-cloak @endif
                    >
                        <p class="max-w-md text-lg leading-relaxed text-paper/70">{{ $pillar['summary'] }}</p>
                        <ul class="mt-10 grid grid-cols-2 border-t border-line-dark">
                            @foreach ($pillar['items'] as $item)
                                <li class="border-b border-line-dark odd:border-r odd:pr-6 even:pl-6">
                                    <a href="{{ $item['url'] }}" x-on:click="$store.ui.closeMenu()" class="group block py-6">
                                        <span class="flex items-center gap-2 text-[0.95rem] font-semibold">
                                            <span class="link-slide">{{ $item['label'] }}</span>
                                            @if ($item['pro']) <span class="badge-pro">PRO</span> @endif
                                            @if ($item['soon']) <span class="badge-soon">{{ __('portal.status.soon') }}</span> @endif
                                            <x-glyph name="arrow-ne" :size="14" class="arrow-diagonal ml-auto text-brass" />
                                        </span>
                                        <span class="mt-2 block text-sm leading-relaxed text-paper/55">{{ $item['description'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </section>
                @endforeach
            </div>
        </div>

        {{-- Footer strip of the overlay --}}
        <div
            class="mt-12 flex flex-wrap items-end justify-between gap-6 border-t border-line-dark pt-6 text-sm text-paper/60 transition-opacity duration-700"
            :class="$store.ui.menuOpen ? 'opacity-100' : 'opacity-0'"
            style="transition-delay: 520ms"
        >
            <div>
                @if ($office?->email)
                    <a href="mailto:{{ $office->email }}" class="link-slide text-paper">{{ $office->email }}</a>
                @endif
                @if ($office?->phone)
                    <span class="mx-3 opacity-40">/</span>
                    <a href="tel:{{ preg_replace('/[^0-9+]/', '', $office->phone) }}" class="link-slide text-paper">{{ $office->phone }}</a>
                @endif
            </div>
            <button type="button" x-on:click="$store.ui.closeMenu(); $store.ui.openSearch()" class="flex items-center gap-3 text-paper">
                <x-glyph name="search" /> {{ __('portal.header.search_short') }}
                <span class="flex gap-1"><span class="kbd" x-text="$store.ui.modKey">Ctrl</span><span class="kbd">K</span></span>
            </button>
        </div>
    </nav>
</div>
