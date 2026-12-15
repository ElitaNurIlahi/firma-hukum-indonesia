<?php

namespace App\Filament\Resources;

use App\Models\Insight;
use App\Models\Lawyer;
use App\Models\PracticeArea;
use App\Models\Tag;
use Filament\Forms;

class InsightResource extends CmsResource
{
    protected static ?string $model = Insight::class;

    protected static string $permissionIdentifier = 'insight';

    protected static ?string $navigationGroup = 'Website content';

    protected static ?string $navigationIcon = 'heroicon-o-newspaper';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['title', 'category_id', 'author_id', 'status', 'is_featured'];

    protected static array $selectOptions = ['status' => ['archived' => 'Arsip', 'published' => 'Terbit', 'draft' => 'Draf']];

    protected static array $mediaCollections = ['cover' => 'public'];

    protected static array $manyToManyFields = ['tags', 'practiceAreas', 'lawyers'];

    public static function getPublicationPermission(): ?string
    {
        return 'publish_insight';
    }

    protected static function extraFormFields(): array
    {
        return [
            Forms\Components\Select::make('tags')
                ->label('Tags')
                ->options(fn (): array => static::relatedOptions(Tag::class))
                ->multiple()
                ->searchable()
                ->preload(),
            Forms\Components\Select::make('practiceAreas')
                ->label('Practice areas')
                ->options(fn (): array => static::relatedOptions(PracticeArea::class))
                ->multiple()
                ->searchable()
                ->preload(),
            Forms\Components\Select::make('lawyers')
                ->label('Lawyers')
                ->options(fn (): array => static::relatedOptions(Lawyer::class))
                ->multiple()
                ->searchable()
                ->preload(),
        ];
    }
}
