<?php

namespace App\Filament\Resources\BookingResource\Pages;

use App\Filament\Resources\BookingResource;
use App\Filament\Resources\Concerns\HandlesCmsForms;
use Filament\Resources\Pages\CreateRecord;

class CreateBooking extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = BookingResource::class;
}
