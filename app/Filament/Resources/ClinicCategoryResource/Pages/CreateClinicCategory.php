<?php

namespace App\Filament\Resources\ClinicCategoryResource\Pages;

use App\Filament\Resources\ClinicCategoryResource;
use App\Filament\Resources\Concerns\HandlesCmsForms;
use Filament\Resources\Pages\CreateRecord;

class CreateClinicCategory extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = ClinicCategoryResource::class;
}
