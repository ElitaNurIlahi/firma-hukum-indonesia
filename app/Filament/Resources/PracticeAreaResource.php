<?php

namespace App\Filament\Resources;

use App\Models\PracticeArea;

class PracticeAreaResource extends CmsResource
{
    protected static ?string $model = PracticeArea::class;

    protected static string $permissionIdentifier = 'practice_area';

    protected static ?string $navigationGroup = 'Website content';

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['name', 'status', 'sort_order'];

    protected static array $selectOptions = ['status' => ['archived' => 'Archived', 'published' => 'Published', 'draft' => 'Draft']];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];

    public static function getPublicationPermission(): ?string
    {
        return 'publish_practice_area';
    }
}
