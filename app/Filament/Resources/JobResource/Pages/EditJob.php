<?php

namespace App\Filament\Resources\JobResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\JobResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditJob extends EditRecord
{
    use HandlesCmsForms;

    protected static string $resource = JobResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
