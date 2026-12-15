<?php

namespace App\Filament\Resources\AnalysisSeriesResource\Pages;

use App\Filament\Resources\AnalysisSeriesResource;
use App\Filament\Resources\Concerns\HandlesCmsForms;
use Filament\Resources\Pages\CreateRecord;

class CreateAnalysisSeries extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = AnalysisSeriesResource::class;
}
