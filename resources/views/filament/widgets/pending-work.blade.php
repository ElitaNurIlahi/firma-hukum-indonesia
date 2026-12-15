<x-filament-widgets::widget>
    <nav class="adm-queue" style="--queues: {{ count($queues) }}" aria-label="Perlu ditindaklanjuti">
        @foreach ($queues as $queue)
            <a href="{{ $queue['url'] }}">
                <span class="adm-queue-count" @if ($queue['count'] > 0) data-waiting @endif>{{ $queue['count'] }}</span>
                <span class="adm-queue-label">{{ $queue['label'] }}</span>
            </a>
        @endforeach
    </nav>
</x-filament-widgets::widget>
