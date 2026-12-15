<?php

namespace App\Filament\Resources;

use App\Models\Event;

class EventResource extends CmsResource
{
    protected static ?string $model = Event::class;

    protected static string $permissionIdentifier = 'event';

    protected static ?string $navigationGroup = 'Legal portal';

    protected static ?string $navigationIcon = 'heroicon-o-calendar';

    protected static ?int $navigationSort = 5;

    protected static array $tableFields = ['title', 'format', 'starts_at', 'status', 'is_sample'];

    protected static array $selectOptions = ['status' => ['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Arsip']];

    protected static array $requiredFields = ['format', 'starts_at'];
}
