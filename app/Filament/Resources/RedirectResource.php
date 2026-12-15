<?php

namespace App\Filament\Resources;

use App\Models\Redirect;

class RedirectResource extends CmsResource
{
    protected static ?string $model = Redirect::class;

    protected static string $permissionIdentifier = 'redirect';

    protected static ?string $navigationGroup = 'Site configuration';

    protected static ?string $navigationIcon = 'heroicon-o-arrow-uturn-right';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['from_path', 'to_path', 'status_code', 'is_active'];

    protected static array $selectOptions = ['status_code' => [301 => '301 (permanent)', 302 => '302 (temporary)']];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];

    protected static array $requiredFields = ['to_path'];

    protected static array $fieldDefaults = ['status_code' => 301, 'is_active' => true];
}
