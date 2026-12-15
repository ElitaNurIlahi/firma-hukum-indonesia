<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\PageResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePage extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = PageResource::class;
}
