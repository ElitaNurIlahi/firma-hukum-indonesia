{{-- Reading progress + share/copy rail shared by long-form pages. --}}
<div class="fixed inset-x-0 top-[var(--spacing-header)] z-40 h-0.5 bg-transparent" aria-hidden="true">
    <div class="h-full origin-left bg-crimson" x-data="readingProgress()" :style="`transform: scaleX(${progress})`"></div>
</div>

<div x-data="{ copied: false }" class="flex items-center gap-2">
    <span class="field-label mr-2">{{ __('portal.article.share') }}</span>
    <a class="grid size-10 place-items-center rounded-full border border-line text-xs font-semibold transition hover:border-ink" href="https://www.linkedin.com/sharing/share-offsite/?url={{ urlencode(url()->current()) }}" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">in</a>
    <a class="grid size-10 place-items-center rounded-full border border-line text-xs font-semibold transition hover:border-ink" href="https://wa.me/?text={{ urlencode($shareTitle.' '.url()->current()) }}" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">wa</a>
    <button
        type="button"
        class="grid size-10 place-items-center rounded-full border border-line transition hover:border-ink"
        x-on:click="navigator.clipboard?.writeText(window.location.href).then(() => { copied = true; setTimeout(() => copied = false, 2000) })"
        aria-label="{{ __('portal.article.copy_link') }}"
    >
        <x-glyph name="link" :size="15" />
    </button>
    <span x-show="copied" x-transition.opacity class="mono text-xs text-muted" role="status">{{ __('portal.article.copied') }}</span>
</div>
