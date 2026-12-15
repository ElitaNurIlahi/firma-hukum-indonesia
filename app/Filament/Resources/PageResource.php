<?php

namespace App\Filament\Resources;

use App\Models\Page;

class PageResource extends CmsResource
{
    protected static ?string $model = Page::class;

    protected static string $permissionIdentifier = 'page';

    protected static ?string $navigationGroup = 'Website content';

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['title', 'slug_id', 'status', 'published_at'];

    protected static array $selectOptions = ['status' => ['archived' => 'Archived', 'published' => 'Published', 'draft' => 'Draft']];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];

    public static function getPublicationPermission(): ?string
    {
        return 'publish_page';
    }
}
