<x-filament-widgets::widget>
    <h2 class="adm-panel-title">Konten</h2>
    <table class="adm-content">
        <thead>
            <tr>
                <th scope="col">Jenis</th>
                <th scope="col">Terbit</th>
                <th scope="col">Draf</th>
                <th scope="col">Contoh</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rows as $row)
                <tr>
                    <th scope="row"><a href="{{ $row['url'] }}">{{ $row['label'] }}</a></th>
                    @foreach (['published', 'drafts', 'samples'] as $column)
                        <td @if (! $row[$column]) data-zero @endif>{{ $row[$column] }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</x-filament-widgets::widget>
