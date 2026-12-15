<?php

namespace App\Filament\Resources\AvailabilityExceptionResource\Pages;

use App\Filament\Resources\AvailabilityExceptionResource;
use App\Filament\Resources\Concerns\HandlesCmsForms;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAvailabilityException extends EditRecord
{
    use HandlesCmsForms;

    protected static string $resource = AvailabilityExceptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
