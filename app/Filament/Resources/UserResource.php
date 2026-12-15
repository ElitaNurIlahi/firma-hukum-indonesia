<?php

namespace App\Filament\Resources;

use App\Models\User;
use Filament\Forms;
use Spatie\Permission\Models\Role;

class UserResource extends CmsResource
{
    protected static ?string $model = User::class;

    protected static string $permissionIdentifier = 'user';

    protected static ?string $navigationGroup = 'System';

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['name', 'email', 'created_at'];

    protected static array $selectOptions = [];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];

    protected static array $requiredFields = ['email'];

    protected static function extraFormFields(): array
    {
        return [
            Forms\Components\Select::make('roles')
                ->label('Roles')
                ->options(fn (): array => Role::query()->orderBy('name')->pluck('name', 'name')->all())
                ->multiple()
                ->preload()
                ->required(),
        ];
    }
}
