<?php

namespace App\Filament\Resources\ContactMessageResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\ContactMessageResource;
use Filament\Resources\Pages\CreateRecord;

class CreateContactMessage extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = ContactMessageResource::class;
}
