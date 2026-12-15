<?php

namespace App\Filament\Resources\ClinicQuestionResource\Pages;

use App\Filament\Resources\ClinicQuestionResource;
use App\Filament\Resources\Concerns\HandlesCmsForms;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditClinicQuestion extends EditRecord
{
    use HandlesCmsForms;

    protected static string $resource = ClinicQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
