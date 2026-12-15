<?php

namespace App\Filament\Resources;

use App\Models\Lawyer;

class LawyerResource extends CmsResource
{
    protected static ?string $model = Lawyer::class;

    protected static string $permissionIdentifier = 'lawyer';

    protected static ?string $navigationGroup = 'Website content';

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['name', 'position', 'status', 'accepts_direct_booking'];

    protected static array $selectOptions = ['status' => ['archived' => 'Arsip', 'published' => 'Terbit', 'draft' => 'Draf']];

    protected static array $mediaCollections = ['photo' => 'public'];

    protected static array $manyToManyFields = [];

    public static function getPublicationPermission(): ?string
    {
        return 'publish_lawyer';
    }
}
