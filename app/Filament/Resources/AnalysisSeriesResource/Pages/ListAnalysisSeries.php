<?php

namespace App\Filament\Resources\AnalysisSeriesResource\Pages;

use App\Filament\Resources\AnalysisSeriesResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListAnalysisSeries extends ListRecords
{
    protected static string $resource = AnalysisSeriesResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
