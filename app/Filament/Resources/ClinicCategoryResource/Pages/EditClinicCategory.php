<?php

namespace App\Filament\Resources\ClinicCategoryResource\Pages;

use App\Filament\Resources\ClinicCategoryResource;
use App\Filament\Resources\Concerns\HandlesCmsForms;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditClinicCategory extends EditRecord
{
    use HandlesCmsForms;

    protected static string $resource = ClinicCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
