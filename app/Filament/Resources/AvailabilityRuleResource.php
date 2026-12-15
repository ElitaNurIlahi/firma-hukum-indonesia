<?php

namespace App\Filament\Resources;

use App\Models\AvailabilityRule;

class AvailabilityRuleResource extends CmsResource
{
    protected static ?string $model = AvailabilityRule::class;

    protected static string $permissionIdentifier = 'availability_rule';

    protected static ?string $navigationGroup = 'Client operations';

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['lawyer_id', 'weekday', 'starts_at', 'ends_at', 'is_active'];

    protected static array $selectOptions = [];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];

    protected static array $requiredFields = ['weekday', 'starts_at', 'ends_at'];

    protected static array $fieldDefaults = ['slot_duration_minutes' => 30, 'capacity' => 1, 'is_active' => true];
}
