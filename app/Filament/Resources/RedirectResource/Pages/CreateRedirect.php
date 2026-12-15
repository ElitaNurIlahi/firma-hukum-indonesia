<?php

namespace App\Filament\Resources\RedirectResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\RedirectResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRedirect extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = RedirectResource::class;
}
