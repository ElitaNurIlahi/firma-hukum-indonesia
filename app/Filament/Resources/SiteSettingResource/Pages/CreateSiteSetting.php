<?php

namespace App\Filament\Resources\SiteSettingResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\SiteSettingResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSiteSetting extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = SiteSettingResource::class;
}
