<?php

namespace App\Filament\Resources\RegulatoryUpdateResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\RegulatoryUpdateResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditRegulatoryUpdate extends EditRecord
{
    use HandlesCmsForms;

    protected static string $resource = RegulatoryUpdateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
