<?php

namespace App\Filament\Resources;

use App\Models\AvailabilityException;

class AvailabilityExceptionResource extends CmsResource
{
    protected static ?string $model = AvailabilityException::class;

    protected static string $permissionIdentifier = 'availability_exception';

    protected static ?string $navigationGroup = 'Client operations';

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['lawyer_id', 'exception_date', 'is_available'];

    protected static array $selectOptions = [];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];

    protected static array $requiredFields = ['exception_date'];
}
