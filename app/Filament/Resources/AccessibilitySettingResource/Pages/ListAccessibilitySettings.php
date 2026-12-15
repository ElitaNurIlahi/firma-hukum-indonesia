<?php

namespace App\Filament\Resources\AccessibilitySettingResource\Pages;

use App\Filament\Resources\AccessibilitySettingResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAccessibilitySettings extends ListRecords
{
    protected static string $resource = AccessibilitySettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
