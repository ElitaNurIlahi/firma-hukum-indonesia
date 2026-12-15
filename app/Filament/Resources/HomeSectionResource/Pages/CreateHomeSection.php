<?php

namespace App\Filament\Resources\HomeSectionResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\HomeSectionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateHomeSection extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = HomeSectionResource::class;
}
