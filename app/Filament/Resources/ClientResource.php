<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Actions\RecordConsentAction;
use App\Models\Client;
use Illuminate\Database\Eloquent\Model;

class ClientResource extends CmsResource
{
    protected static ?string $model = Client::class;

    protected static string $permissionIdentifier = 'client';

    protected static ?string $navigationGroup = 'Website content';

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['name', 'display_mode', 'consent_at', 'is_active', 'sort_order'];

    protected static array $selectOptions = ['display_mode' => ['name_and_logo' => 'Name and logo', 'logo_only' => 'Logo only', 'name_only' => 'Name only']];

    protected static array $mediaCollections = ['logo' => 'public'];

    protected static array $manyToManyFields = [];

    protected static function extraTableActions(): array
    {
        return array_merge(parent::extraTableActions(), [
            RecordConsentAction::make()
                ->authorize(fn (Model $record): bool => static::canEdit($record)),
        ]);
    }
}
