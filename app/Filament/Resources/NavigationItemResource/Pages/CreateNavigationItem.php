<?php

namespace App\Filament\Resources\NavigationItemResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\NavigationItemResource;
use Filament\Resources\Pages\CreateRecord;

class CreateNavigationItem extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = NavigationItemResource::class;
}
