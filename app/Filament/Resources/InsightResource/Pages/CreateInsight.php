<?php

namespace App\Filament\Resources\InsightResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\InsightResource;
use Filament\Resources\Pages\CreateRecord;

class CreateInsight extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = InsightResource::class;
}
