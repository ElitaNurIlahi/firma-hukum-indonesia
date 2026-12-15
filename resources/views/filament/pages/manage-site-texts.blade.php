<x-filament-panels::page>
    <p class="text-sm text-gray-600 dark:text-gray-400">
        Pilih bagian, ubah teksnya, lalu simpan. Kosongkan kolom untuk kembali ke teks bawaan.
    </p>

    <nav class="flex flex-wrap gap-2" aria-label="Bagian situs">
        @foreach ($this->groupLabels() as $key => $label)
            <x-filament::button
                tag="a"
                size="sm"
                :href="\App\Filament\Pages\ManageSiteTexts::getUrl(['bagian' => $key])"
                :color="$key === $group ? 'primary' : 'gray'"
                :aria-current="$key === $group ? 'page' : null"
            >{{ $label }}</x-filament::button>
        @endforeach
    </nav>

    <form wire:submit="save" class="grid gap-y-6">
        {{ $this->form }}

        <div>
            <x-filament::button type="submit">Simpan</x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
