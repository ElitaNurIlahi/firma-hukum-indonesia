<?php

namespace App\Filament\Resources\AvailabilityExceptionResource\Pages;

use App\Filament\Resources\AvailabilityExceptionResource;
use App\Filament\Resources\Concerns\HandlesCmsForms;
use Filament\Resources\Pages\CreateRecord;

class CreateAvailabilityException extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = AvailabilityExceptionResource::class;
}
