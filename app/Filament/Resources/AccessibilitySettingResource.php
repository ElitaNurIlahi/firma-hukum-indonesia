<?php

namespace App\Filament\Resources;

use App\Models\AccessibilitySetting;

class AccessibilitySettingResource extends CmsResource
{
    protected static ?string $model = AccessibilitySetting::class;

    protected static string $permissionIdentifier = 'accessibility_setting';

    protected static ?string $navigationGroup = 'Site configuration';

    protected static ?string $navigationIcon = 'heroicon-o-eye';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['key', 'value', 'updated_at'];

    protected static array $selectOptions = [];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];
}
