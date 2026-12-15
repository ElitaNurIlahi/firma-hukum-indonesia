<div
    x-data
    x-show="$store.ui.drawerOpen"
    x-cloak
    x-on:keydown.escape.window="$store.ui.closeDrawer()"
    class="fixed inset-0 z-[55]"
    role="dialog"
    aria-modal="true"
    aria-labelledby="drawer-title"
    data-lenis-prevent
>
    <div
        x-show="$store.ui.drawerOpen"
        x-transition.opacity.duration.400ms
        x-on:click="$store.ui.closeDrawer()"
        class="scrim absolute inset-0"
        aria-hidden="true"
    ></div>

    <aside
        x-show="$store.ui.drawerOpen"
        x-trap.noscroll="$store.ui.drawerOpen"
        x-transition:enter="transition duration-700 ease-[var(--ease-editorial)]"
        x-transition:enter-start="translate-x-full"
        x-transition:enter-end="translate-x-0"
        x-transition:leave="transition duration-400 ease-[var(--ease-editorial)]"
        x-transition:leave-start="translate-x-0"
        x-transition:leave-end="translate-x-full"
        class="absolute inset-y-0 right-0 flex w-full max-w-xl flex-col bg-paper text-ink"
    >
        <template x-if="$store.ui.drawerItem">
            <div class="flex h-full flex-col">
                <div class="flex items-center justify-between border-b border-line px-6 py-4 sm:px-10">
                    <span class="eyebrow text-crimson">{{ __('portal.drawer.preview') }}</span>
                    <button type="button" x-on:click="$store.ui.closeDrawer()" class="grid size-10 place-items-center rounded-full border border-line transition hover:border-ink" aria-label="{{ __('portal.a11y.close') }}">
                        <x-glyph name="close" />
                    </button>
                </div>

                <div class="flex-1 overflow-y-auto overscroll-contain px-6 py-10 sm:px-10">
                    <p class="mono text-xs text-muted" x-text="$store.ui.drawerItem.kicker"></p>
                    <p class="mono mt-6 text-sm text-crimson" x-text="$store.ui.drawerItem.number"></p>
                    <h2 id="drawer-title" class="title-serif mt-3" x-text="$store.ui.drawerItem.title"></h2>

                    <dl class="mt-8 grid grid-cols-2 border-y border-line text-sm">
                        <div class="border-r border-line py-4 pr-4">
                            <dt class="field-label">{{ __('portal.research.filter_status') }}</dt>
                            <dd class="mt-1 font-medium" x-text="$store.ui.drawerItem.status"></dd>
                        </div>
                        <div class="py-4 pl-4">
                            <dt class="field-label">{{ __('portal.research.issued') }}</dt>
                            <dd class="mono mt-1" x-text="$store.ui.drawerItem.issued"></dd>
                        </div>
                    </dl>

                    <h3 class="field-label mt-10">{{ __('portal.research.summary') }}</h3>
                    <p class="mt-3 text-[1.05rem] leading-relaxed" x-text="$store.ui.drawerItem.summary"></p>
                </div>

                <div class="flex flex-wrap items-center gap-3 border-t border-line px-6 py-5 sm:px-10">
                    <a :href="$store.ui.drawerItem.url" class="btn btn-ink">
                        {{ __('portal.drawer.open_full') }} <x-glyph name="arrow-ne" class="arrow" />
                    </a>
                    <a x-show="$store.ui.drawerItem.source" :href="$store.ui.drawerItem.source" target="_blank" rel="noopener noreferrer" class="btn btn-ghost">
                        {{ __('portal.research.source') }}
                    </a>
                </div>
            </div>
        </template>
    </aside>
</div>
