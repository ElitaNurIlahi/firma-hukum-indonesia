@extends('layouts.site')

@section('title', __('portal.clinic.title'))

@section('content')
    <section class="pt-[calc(var(--spacing-header)+4rem)]">
        <div class="shell">
            <div class="grid-editorial gap-y-6">
                <div class="col-span-12 lg:col-span-8">
                    <p class="eyebrow text-crimson">{{ __('portal.pillars.insights.label') }}</p>
                    <h1 class="display mt-6">
                        <span class="mask-line"><span>{{ __('portal.clinic.title') }}</span></span>
                    </h1>
                </div>
                <p class="lede col-span-12 text-muted lg:col-span-4 lg:self-end">{{ __('portal.clinic.intro') }}</p>
            </div>

            {{-- Category filter (16 categories) --}}
            <nav class="scrollbar-none mt-14 flex gap-2 overflow-x-auto border-y border-line py-4" aria-label="{{ __('portal.clinic.title') }}">
                <a href="{{ route('clinic.index') }}" class="chip" aria-current="{{ $category === null ? 'true' : 'false' }}">{{ __('portal.clinic.all') }}</a>
                @foreach ($categories as $slug => $label)
                    <a href="{{ route('clinic.index', ['category' => $slug]) }}" class="chip" aria-current="{{ $category === $slug ? 'true' : 'false' }}">{{ $label }}</a>
                @endforeach
            </nav>
        </div>
    </section>

    <section class="pb-[var(--spacing-section)] pt-10">
        <div class="shell grid-editorial gap-y-16">
            {{-- Questions --}}
            <div class="col-span-12 lg:col-span-7">
                <div class="flex items-center justify-between">
                    <p class="meta text-xs text-muted">{{ $questions->count() }} / {{ $category ? $categories[$category] : __('portal.clinic.all') }}</p>
                    @if ($questions->contains('sample', true)) <x-sample-badge class="text-muted" /> @endif
                </div>
                <ul class="mt-4 border-t border-line" data-stagger>
                    @forelse ($questions as $question)
                        <li class="row-edit" data-stagger-item>
                            <a href="{{ route('clinic.show', ['slug' => $question['slug']]) }}" class="group block py-8">
                                <span class="flex items-center gap-4 text-xs">
                                    <span class="meta uppercase tracking-[0.1em] text-crimson">{{ $question['category_label'] }}</span>
                                    <span class="meta text-muted">{{ $question['date']->translatedFormat('j M Y') }}</span>
                                </span>
                                <span class="mt-3 flex items-start gap-4">
                                    <span class="flex-1 font-display text-[1.45rem] leading-[1.3] tracking-[-0.01em]"><span class="link-slide">{{ $question['title'] }}</span></span>
                                    <x-glyph name="arrow-ne" class="arrow-diagonal mt-2" />
                                </span>
                                <span class="mt-3 block max-w-2xl leading-relaxed text-muted">{{ $question['excerpt'] }}</span>
                            </a>
                        </li>
                    @empty
                        <li class="py-12 text-muted">{{ __('portal.clinic.empty') }}</li>
                    @endforelse
                </ul>
            </div>

            {{-- Ask a question — stored as a consultation in the CMS --}}
            <aside id="ajukan" class="col-span-12 lg:col-span-4 lg:col-start-9">
                <div class="on-dark bg-obsidian p-8 text-paper lg:sticky lg:top-[calc(var(--spacing-header)+2rem)]">
                    <h2 class="title">{{ __('portal.clinic.ask_title') }}</h2>
                    <p class="mt-3 text-sm leading-relaxed text-muted-dark">{{ __('portal.clinic.ask_copy') }}</p>

                    @if (session('clinic_sent'))
                        <p class="mt-6 border border-brass/60 p-4 text-sm text-paper" role="status">{{ __('portal.clinic.sent') }}</p>
                    @endif

                    <form method="post" action="{{ route('clinic.ask') }}" class="mt-6 grid gap-5" novalidate>
                        @csrf
                        @foreach ([['name', 'text', 'name'], ['email', 'email', 'email'], ['phone', 'tel', 'tel']] as [$field, $type, $autocomplete])
                            <label class="block">
                                <span class="field-label">{{ __('portal.clinic.'.$field) }}</span>
                                <input
                                    name="{{ $field }}"
                                    type="{{ $type }}"
                                    value="{{ old($field) }}"
                                    autocomplete="{{ $autocomplete }}"
                                    class="field"
                                    @if ($field !== 'phone') required @endif
                                    @error($field) aria-invalid="true" aria-describedby="{{ $field }}-error" @enderror
                                >
                                @error($field) <span id="{{ $field }}-error" class="mt-1 block text-xs text-brass-soft">{{ $message }}</span> @enderror
                            </label>
                        @endforeach

                        <label class="block">
                            <span class="field-label">{{ __('portal.clinic.category') }}</span>
                            <select name="category" class="field cursor-pointer" required @error('category') aria-invalid="true" aria-describedby="category-error" @enderror>
                                @foreach ($categories as $slug => $label)
                                    <option value="{{ $slug }}" class="text-ink" @selected(old('category', $category) === $slug)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('category') <span id="category-error" class="mt-1 block text-xs text-brass-soft">{{ $message }}</span> @enderror
                        </label>

                        <label class="block">
                            <span class="field-label">{{ __('portal.clinic.question') }}</span>
                            <textarea name="question" rows="5" required minlength="20" class="field resize-y" @error('question') aria-invalid="true" aria-describedby="question-error" @enderror>{{ old('question') }}</textarea>
                            @error('question') <span id="question-error" class="mt-1 block text-xs text-brass-soft">{{ $message }}</span> @enderror
                        </label>

                        <label class="flex items-start gap-3 text-xs leading-relaxed text-muted-dark">
                            <input type="checkbox" name="consent" value="1" required class="mt-0.5 size-4 accent-brass" @checked(old('consent'))>
                            <span>{{ __('portal.clinic.consent') }}</span>
                        </label>
                        @error('consent') <span class="-mt-3 block text-xs text-brass-soft">{{ $message }}</span> @enderror

                        <button type="submit" class="btn btn-light mt-2 w-full">{{ __('portal.clinic.submit') }} <x-glyph name="arrow-right" class="arrow" /></button>
                        <p class="text-[0.7rem] leading-relaxed text-muted-dark">{{ __('portal.clinic.disclaimer') }}</p>
                    </form>
                </div>
            </aside>
        </div>
    </section>
@endsection
