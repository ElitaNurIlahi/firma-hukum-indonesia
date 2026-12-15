<?php

namespace App\Filament\Resources;

use App\Models\NavigationItem;

class NavigationItemResource extends CmsResource
{
    protected static ?string $model = NavigationItem::class;

    protected static string $permissionIdentifier = 'navigation_item';

    protected static ?string $navigationGroup = 'Site configuration';

    protected static ?string $navigationIcon = 'heroicon-o-bars-3';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['label', 'placement', 'is_enabled', 'sort_order'];

    protected static array $selectOptions = ['placement' => ['header' => 'Header', 'footer' => 'Footer']];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];

    protected static array $requiredFields = ['label'];
}
