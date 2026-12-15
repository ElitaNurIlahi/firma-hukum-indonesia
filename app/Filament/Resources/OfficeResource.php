<?php

namespace App\Filament\Resources;

use App\Models\Office;

class OfficeResource extends CmsResource
{
    protected static ?string $model = Office::class;

    protected static string $permissionIdentifier = 'office';

    protected static ?string $navigationGroup = 'Website content';

    protected static ?string $navigationIcon = 'heroicon-o-map-pin';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['name', 'phone', 'is_primary', 'is_active'];

    protected static array $selectOptions = [];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];

    protected static array $requiredFields = ['address'];
}
