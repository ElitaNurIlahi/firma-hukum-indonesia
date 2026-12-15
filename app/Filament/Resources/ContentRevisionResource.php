<?php

namespace App\Filament\Resources;

use App\Models\ContentRevision;

class ContentRevisionResource extends CmsResource
{
    protected static ?string $model = ContentRevision::class;

    protected static string $permissionIdentifier = 'content_revision';

    protected static ?string $navigationGroup = 'System';

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static bool $readOnly = true;

    protected static array $tableFields = ['revisionable_type', 'revisionable_id', 'version', 'created_by', 'created_at'];

    protected static array $selectOptions = [];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];
}
