<?php

namespace App\Filament\Resources;

use App\Models\ClinicQuestion;

class ClinicQuestionResource extends CmsResource
{
    protected static ?string $model = ClinicQuestion::class;

    protected static string $permissionIdentifier = 'clinic_question';

    protected static ?string $navigationGroup = 'Legal portal';

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';

    protected static ?int $navigationSort = 3;

    protected static array $tableFields = ['title', 'clinic_category_id', 'status', 'published_at', 'is_sample'];

    protected static array $selectOptions = ['status' => ['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Arsip']];

    protected static array $requiredFields = ['clinic_category_id', 'excerpt'];
}
