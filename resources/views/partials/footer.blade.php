<footer class="on-dark relative overflow-hidden bg-obsidian text-paper">
    <div class="shell pt-24 pb-10">
        <div class="grid-editorial gap-y-14">
            <div class="col-span-12 lg:col-span-4">
                <a href="{{ route('home') }}" class="flex items-center gap-3">
                    <span class="grid size-10 place-items-center rounded-full border border-paper/40 font-display text-xl leading-none">F</span>
                    <span class="text-base font-semibold tracking-[-0.02em]">{{ $brandName }}</span>
                </a>
                <p class="mt-6 max-w-xs text-sm leading-relaxed text-muted-dark">{{ __('portal.footer.about') }}</p>

                @if ($office)
                    <address class="mt-10 not-italic text-sm leading-relaxed text-muted-dark">
                        <span class="field-label mb-3">{{ __('portal.footer.office') }}</span>
                        @if ($office->name) <span class="block text-paper">{{ $office->name }}</span> @endif
                        @if ($office->address) <span class="block">{{ $office->address }}</span> @endif
                        <span class="mt-3 flex flex-wrap gap-x-5 gap-y-1">
                            @if ($office->phone)
                                <a class="link-slide text-paper" href="tel:{{ preg_replace('/[^0-9+]/', '', $office->phone) }}">{{ $office->phone }}</a>
                            @endif
                            @if ($office->email)
                                <a class="link-slide text-paper" href="mailto:{{ $office->email }}">{{ $office->email }}</a>
                            @endif
                        </span>
                    </address>
                @endif
            </div>

            <div class="col-span-12 grid grid-cols-2 gap-x-8 gap-y-12 sm:grid-cols-3 lg:col-span-8 xl:grid-cols-5">
                @foreach ($navPillars as $pillar)
                    <div>
                        <h2 class="field-label">{{ $pillar['label'] }}</h2>
                        <ul class="mt-5 grid gap-3 text-sm">
                            @foreach ($pillar['items'] as $item)
                                <li>
                                    <a href="{{ $item['url'] }}" class="link-slide text-paper/80 hover:text-paper">{{ $item['label'] }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach

                <div>
                    <h2 class="field-label">{{ __('portal.footer.corporate') }}</h2>
                    <ul class="mt-5 grid gap-3 text-sm">
                        @foreach ($footerPages as $page)
                            <li><a href="{{ route('pages.show', ['slug' => $page->localizedSlug()]) }}" class="link-slide text-paper/80 hover:text-paper">{{ $page->title }}</a></li>
                        @endforeach
                        @foreach ($footerLinks as $link)
                            <li>
                                @if ($link->url)
                                    <a href="{{ $link->url }}" class="link-slide text-paper/80 hover:text-paper">{{ $link->label }}</a>
                                @else
                                    <span class="text-paper/45">{{ $link->label }}</span>
                                @endif
                            </li>
                        @endforeach
                        @if ($footerPages->isEmpty() && $footerLinks->isEmpty())
                            {{-- Until these pages exist in the CMS, list them without pretending they are links. --}}
                            @foreach (__('portal.footer.corporate_items') as $label)
                                <li class="text-paper/45">{{ $label }}</li>
                            @endforeach
                        @endif
                    </ul>
                </div>
            </div>
        </div>

        {{-- Oversized wordmark --}}
        <p class="pointer-events-none mt-24 select-none whitespace-nowrap font-display text-[clamp(2.2rem,8.2vw,7.8rem)] leading-[0.85] tracking-[-0.03em] text-paper/[0.07]" aria-hidden="true" data-parallax="-8">
            {{ $brandName }}
        </p>

        <div class="hairline mt-8" data-hairline></div>
        <div class="mt-6 flex flex-col gap-3 text-xs text-muted-dark md:flex-row md:items-center md:justify-between">
            <p>&copy; {{ now()->year }} {{ $brandName }}. {{ __('portal.footer.rights') }}</p>
            <p>{{ __('portal.footer.disclaimer') }}</p>
        </div>
    </div>
</footer>
