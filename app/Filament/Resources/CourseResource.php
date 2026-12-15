<?php

namespace App\Filament\Resources;

use App\Models\Course;

class CourseResource extends CmsResource
{
    protected static ?string $model = Course::class;

    protected static string $permissionIdentifier = 'course';

    protected static ?string $navigationGroup = 'Legal portal';

    protected static ?string $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?int $navigationSort = 6;

    protected static array $tableFields = ['title', 'topic', 'level', 'modules', 'status', 'is_sample'];

    protected static array $selectOptions = ['status' => ['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Arsip']];

    protected static array $requiredFields = ['topic', 'level'];

    protected static array $fieldDefaults = ['modules' => 1];
}
