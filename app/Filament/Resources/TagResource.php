<?php

namespace App\Filament\Resources;

use App\Models\Tag;

class TagResource extends CmsResource
{
    protected static ?string $model = Tag::class;

    protected static string $permissionIdentifier = 'tag';

    protected static ?string $navigationGroup = 'Website content';

    protected static ?string $navigationIcon = 'heroicon-o-hashtag';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['name', 'slug_id', 'slug_en'];

    protected static array $selectOptions = [];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];
}
