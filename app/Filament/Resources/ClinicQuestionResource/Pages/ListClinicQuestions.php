<?php

namespace App\Filament\Resources\ClinicQuestionResource\Pages;

use App\Filament\Resources\ClinicQuestionResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListClinicQuestions extends ListRecords
{
    protected static string $resource = ClinicQuestionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
