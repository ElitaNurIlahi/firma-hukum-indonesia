<?php

namespace App\Filament\Resources;

use App\Models\Category;

class CategoryResource extends CmsResource
{
    protected static ?string $model = Category::class;

    protected static string $permissionIdentifier = 'category';

    protected static ?string $navigationGroup = 'Website content';

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['name', 'slug_id', 'slug_en'];

    protected static array $selectOptions = [];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];
}
