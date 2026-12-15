<?php

namespace App\Filament\Resources\AccessibilitySettingResource\Pages;

use App\Filament\Resources\AccessibilitySettingResource;
use App\Filament\Resources\Concerns\HandlesCmsForms;
use Filament\Resources\Pages\CreateRecord;

class CreateAccessibilitySetting extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = AccessibilitySettingResource::class;
}
