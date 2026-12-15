<?php

namespace App\Filament\Resources;

use App\Models\SeoMetadata;
use Filament\Forms;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class SeoMetadataResource extends CmsResource
{
    protected static ?string $model = SeoMetadata::class;

    protected static string $permissionIdentifier = 'seo_metadata';

    protected static ?string $navigationGroup = 'Site configuration';

    protected static ?string $navigationIcon = 'heroicon-o-magnifying-glass';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['seoable_type', 'seoable_id', 'title', 'robots'];

    protected static array $selectOptions = [];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];

    protected static array $fieldDefaults = ['robots' => 'index,follow'];

    protected static function makeFormField(string $statePath, string $attribute, Model $model): Forms\Components\Field
    {
        // Meta descriptions are plain text, unlike the rich-text `description` of job postings.
        if (in_array($attribute, ['description', 'open_graph_description'], true)) {
            return Forms\Components\Textarea::make($statePath)
                ->label(Str::headline($attribute))
                ->rows(3)
                ->maxLength(500);
        }

        return parent::makeFormField($statePath, $attribute, $model);
    }
}
