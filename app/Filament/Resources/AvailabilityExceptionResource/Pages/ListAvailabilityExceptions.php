<?php

namespace App\Filament\Resources\AvailabilityExceptionResource\Pages;

use App\Filament\Resources\AvailabilityExceptionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAvailabilityExceptions extends ListRecords
{
    protected static string $resource = AvailabilityExceptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
