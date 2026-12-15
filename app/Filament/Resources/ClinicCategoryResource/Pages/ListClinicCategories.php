<?php

namespace App\Filament\Resources\ClinicCategoryResource\Pages;

use App\Filament\Resources\ClinicCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListClinicCategories extends ListRecords
{
    protected static string $resource = ClinicCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
