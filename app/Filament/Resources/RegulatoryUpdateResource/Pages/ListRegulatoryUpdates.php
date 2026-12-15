<?php

namespace App\Filament\Resources\RegulatoryUpdateResource\Pages;

use App\Filament\Resources\RegulatoryUpdateResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListRegulatoryUpdates extends ListRecords
{
    protected static string $resource = RegulatoryUpdateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
