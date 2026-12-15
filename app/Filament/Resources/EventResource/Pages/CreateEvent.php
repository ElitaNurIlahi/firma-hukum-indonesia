<?php

namespace App\Filament\Resources\EventResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\EventResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEvent extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = EventResource::class;
}
