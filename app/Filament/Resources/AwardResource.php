<?php

namespace App\Filament\Resources;

use App\Models\Award;

class AwardResource extends CmsResource
{
    protected static ?string $model = Award::class;

    protected static string $permissionIdentifier = 'award';

    protected static ?string $navigationGroup = 'Website content';

    protected static ?string $navigationIcon = 'heroicon-o-trophy';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['name', 'issuer', 'award_year', 'status'];

    protected static array $selectOptions = ['status' => ['archived' => 'Archived', 'published' => 'Published', 'draft' => 'Draft']];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];

    protected static array $requiredFields = ['issuer', 'award_year'];
}
