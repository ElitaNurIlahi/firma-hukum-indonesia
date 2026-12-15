<x-filament-widgets::widget class="adm-aside-panel">
    <h2 class="adm-panel-title">Konsultasi terbaru</h2>
    @if ($consultations->isEmpty())
        <p class="adm-empty">Belum ada konsultasi. Pertanyaan dari formulir Klinik Hukum akan muncul di sini.</p>
    @else
        <ul class="adm-consult">
            @foreach ($consultations as $consultation)
                @php $url = $this->editUrl($consultation); @endphp
                <li>
                    <{{ $url ? 'a' : 'div' }} @if ($url) href="{{ $url }}" @endif>
                        <strong>{{ $consultation->practiceArea?->name ?? 'Klinik hukum / umum' }}</strong>
                        <span @if ($consultation->status === 'new') data-new @endif>{{ $this->statusLabel($consultation->status) }}</span>
                        <small>No. {{ $consultation->id }}, {{ $consultation->created_at->diffForHumans() }}</small>
                    </{{ $url ? 'a' : 'div' }}>
                </li>
            @endforeach
        </ul>
    @endif
</x-filament-widgets::widget>
