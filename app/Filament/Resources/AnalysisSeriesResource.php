<?php

namespace App\Filament\Resources;

use App\Models\AnalysisSeries;

class AnalysisSeriesResource extends CmsResource
{
    protected static ?string $model = AnalysisSeries::class;

    protected static string $permissionIdentifier = 'analysis_series';

    protected static ?string $navigationGroup = 'Legal portal';

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?int $navigationSort = 7;

    protected static array $tableFields = ['title', 'status', 'sort_order'];

    protected static array $selectOptions = ['status' => ['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Arsip']];

    protected static array $requiredFields = ['summary'];
}
