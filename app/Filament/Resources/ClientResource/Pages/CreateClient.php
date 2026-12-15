<?php

namespace App\Filament\Resources\ClientResource\Pages;

use App\Filament\Resources\ClientResource;
use App\Filament\Resources\Concerns\HandlesCmsForms;
use Filament\Resources\Pages\CreateRecord;

class CreateClient extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = ClientResource::class;
}
