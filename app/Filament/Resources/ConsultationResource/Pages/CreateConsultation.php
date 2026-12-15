<?php

namespace App\Filament\Resources\ConsultationResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\ConsultationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateConsultation extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = ConsultationResource::class;
}
