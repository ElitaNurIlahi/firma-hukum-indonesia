<?php

namespace App\Filament\Resources\LawyerResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\LawyerResource;
use Filament\Resources\Pages\CreateRecord;

class CreateLawyer extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = LawyerResource::class;
}
