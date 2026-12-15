<?php

namespace App\Filament\Resources;

use App\Models\ClinicCategory;
use Illuminate\Database\Eloquent\Model;

class ClinicCategoryResource extends CmsResource
{
    protected static ?string $model = ClinicCategory::class;

    protected static string $permissionIdentifier = 'clinic_category';

    protected static ?string $navigationGroup = 'Legal portal';

    protected static ?string $navigationIcon = 'heroicon-o-folder';

    protected static ?int $navigationSort = 4;

    protected static array $tableFields = ['name', 'slug', 'sort_order'];

    protected static array $selectOptions = [];

    /** Questions need their category; move or delete them first. */
    public static function canDelete(Model $record): bool
    {
        return parent::canDelete($record) && ! $record->questions()->withTrashed()->exists();
    }

    public static function canDeleteAny(): bool
    {
        return false;
    }
}
