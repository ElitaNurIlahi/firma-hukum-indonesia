<?php

namespace App\Filament\Resources\SeoMetadataResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\SeoMetadataResource;
use Filament\Resources\Pages\CreateRecord;

class CreateSeoMetadata extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = SeoMetadataResource::class;
}
