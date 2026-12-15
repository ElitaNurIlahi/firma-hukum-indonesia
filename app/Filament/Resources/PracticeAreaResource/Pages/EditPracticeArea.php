<?php

namespace App\Filament\Resources\PracticeAreaResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\PracticeAreaResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPracticeArea extends EditRecord
{
    use HandlesCmsForms;

    protected static string $resource = PracticeAreaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
