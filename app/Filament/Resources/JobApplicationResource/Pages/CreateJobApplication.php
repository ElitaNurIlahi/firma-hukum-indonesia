<?php

namespace App\Filament\Resources\JobApplicationResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\JobApplicationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateJobApplication extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = JobApplicationResource::class;
}
