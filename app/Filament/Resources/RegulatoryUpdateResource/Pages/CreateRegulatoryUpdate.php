<?php

namespace App\Filament\Resources\RegulatoryUpdateResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\RegulatoryUpdateResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRegulatoryUpdate extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = RegulatoryUpdateResource::class;
}
