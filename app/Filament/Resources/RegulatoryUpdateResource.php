<?php

namespace App\Filament\Resources;

use App\Models\RegulatoryUpdate;

class RegulatoryUpdateResource extends CmsResource
{
    protected static ?string $model = RegulatoryUpdate::class;

    protected static string $permissionIdentifier = 'regulatory_update';

    protected static ?string $navigationGroup = 'Legal portal';

    protected static ?string $navigationIcon = 'heroicon-o-bell-alert';

    protected static ?int $navigationSort = 2;

    protected static array $tableFields = ['title', 'impact', 'legal_document_id', 'status', 'is_sample'];

    protected static array $selectOptions = ['impact' => ['high' => 'Tinggi', 'mid' => 'Sedang', 'low' => 'Rendah'], 'status' => ['draft' => 'Draf', 'published' => 'Terbit', 'archived' => 'Arsip']];

    protected static array $requiredFields = ['area'];
}
