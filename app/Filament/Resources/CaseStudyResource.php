<?php

namespace App\Filament\Resources;

use App\Models\CaseStudy;

class CaseStudyResource extends CmsResource
{
    protected static ?string $model = CaseStudy::class;

    protected static string $permissionIdentifier = 'case_study';

    protected static ?string $navigationGroup = 'Website content';

    protected static ?string $navigationIcon = 'heroicon-o-folder-open';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['title', 'is_anonymized', 'status'];

    protected static array $selectOptions = ['status' => ['archived' => 'Archived', 'published' => 'Published', 'draft' => 'Draft']];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];

    protected static array $fieldDefaults = ['is_anonymized' => true];

    public static function getPublicationPermission(): ?string
    {
        return 'publish_case_study';
    }
}
