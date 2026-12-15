<?php

namespace App\Filament\Resources\OfficeResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\OfficeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateOffice extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = OfficeResource::class;
}
