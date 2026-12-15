<?php

namespace App\Filament\Resources\AnalysisSeriesResource\Pages;

use App\Filament\Resources\AnalysisSeriesResource;
use App\Filament\Resources\Concerns\HandlesCmsForms;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditAnalysisSeries extends EditRecord
{
    use HandlesCmsForms;

    protected static string $resource = AnalysisSeriesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
