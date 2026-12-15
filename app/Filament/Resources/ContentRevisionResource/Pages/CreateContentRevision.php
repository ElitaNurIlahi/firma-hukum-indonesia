<?php

namespace App\Filament\Resources\ContentRevisionResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\ContentRevisionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateContentRevision extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = ContentRevisionResource::class;
}
