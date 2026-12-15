<?php

namespace App\Filament\Resources\TagResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\TagResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTag extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = TagResource::class;
}
