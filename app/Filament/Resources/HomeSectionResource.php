<?php

namespace App\Filament\Resources;

use App\Models\HomeSection;

class HomeSectionResource extends CmsResource
{
    protected static ?string $model = HomeSection::class;

    protected static string $permissionIdentifier = 'home_section';

    protected static ?string $navigationGroup = 'Website content';

    protected static ?string $navigationIcon = 'heroicon-o-squares-2x2';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['block_type', 'is_enabled', 'sort_order'];

    protected static array $selectOptions = [];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];
}
