<?php

namespace App\Filament\Resources\AwardResource\Pages;

use App\Filament\Resources\AwardResource;
use App\Filament\Resources\Concerns\HandlesCmsForms;
use Filament\Resources\Pages\CreateRecord;

class CreateAward extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = AwardResource::class;
}
