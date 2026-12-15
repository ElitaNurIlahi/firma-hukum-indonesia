<?php

namespace App\Filament\Resources;

use App\Models\LegalDocument;

class LegalDocumentResource extends CmsResource
{
    protected static ?string $model = LegalDocument::class;

    protected static string $permissionIdentifier = 'legal_document';

    protected static ?string $navigationGroup = 'Legal portal';

    protected static ?string $navigationIcon = 'heroicon-o-scale';

    protected static ?int $navigationSort = 1;

    protected static array $tableFields = ['number', 'title', 'collection', 'year', 'status', 'is_sample'];

    protected static array $selectOptions = ['collection' => ['regulations' => 'Peraturan', 'decisions' => 'Putusan', 'precedents' => 'Yurisprudensi', 'regional' => 'Peraturan daerah', 'consolidated' => 'Konsolidasi'], 'status' => ['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Arsip']];

    protected static array $requiredFields = ['number', 'type', 'legal_status', 'summary', 'year', 'issued_at'];
}
