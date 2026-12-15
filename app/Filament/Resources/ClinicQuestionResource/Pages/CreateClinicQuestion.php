<?php

namespace App\Filament\Resources\ClinicQuestionResource\Pages;

use App\Filament\Resources\ClinicQuestionResource;
use App\Filament\Resources\Concerns\HandlesCmsForms;
use Filament\Resources\Pages\CreateRecord;

class CreateClinicQuestion extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = ClinicQuestionResource::class;
}
