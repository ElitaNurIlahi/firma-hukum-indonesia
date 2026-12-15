<?php

namespace App\Filament\Resources;

use App\Models\SeoMetadata;

class SeoMetadataResource extends CmsResource
{
    protected static ?string $model = SeoMetadata::class;

    protected static string $permissionIdentifier = 'seo_metadata';

    protected static ?string $navigationGroup = 'Site configuration';

    protected static ?string $navigationIcon = 'heroicon-o-magnifying-glass';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['seoable_type', 'seoable_id', 'title', 'robots'];

    protected static array $selectOptions = [];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];
}
