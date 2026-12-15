<?php

namespace App\Filament\Resources;

use App\Models\SiteSetting;

class SiteSettingResource extends CmsResource
{
    protected static ?string $model = SiteSetting::class;

    protected static string $permissionIdentifier = 'site_setting';

    protected static ?string $navigationGroup = 'Site configuration';

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['key', 'value', 'updated_at'];

    protected static array $selectOptions = [];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];
}
