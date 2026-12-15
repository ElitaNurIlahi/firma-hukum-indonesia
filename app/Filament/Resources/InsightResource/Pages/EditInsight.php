<?php

namespace App\Filament\Resources\InsightResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\InsightResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditInsight extends EditRecord
{
    use HandlesCmsForms;

    protected static string $resource = InsightResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
