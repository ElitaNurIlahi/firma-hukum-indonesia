<?php

namespace App\Filament\Resources\AccessibilitySettingResource\Pages;

use App\Filament\Resources\AccessibilitySettingResource;
use App\Filament\Resources\Concerns\HandlesCmsForms;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAccessibilitySetting extends EditRecord
{
    use HandlesCmsForms;

    protected static string $resource = AccessibilitySettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
