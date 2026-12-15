<?php

namespace App\Filament\Resources\ContentRevisionResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\ContentRevisionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditContentRevision extends EditRecord
{
    use HandlesCmsForms;

    protected static string $resource = ContentRevisionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
