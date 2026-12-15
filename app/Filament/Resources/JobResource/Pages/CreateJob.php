<?php

namespace App\Filament\Resources\JobResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\JobResource;
use Filament\Resources\Pages\CreateRecord;

class CreateJob extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = JobResource::class;
}
