<?php

namespace App\Filament\Resources\LegalDocumentResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\LegalDocumentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLegalDocument extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = LegalDocumentResource::class;
}
