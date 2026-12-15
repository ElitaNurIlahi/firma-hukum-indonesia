<?php

namespace App\Filament\Resources\AvailabilityRuleResource\Pages;

use App\Filament\Resources\AvailabilityRuleResource;
use App\Filament\Resources\Concerns\HandlesCmsForms;
use Filament\Resources\Pages\CreateRecord;

class CreateAvailabilityRule extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = AvailabilityRuleResource::class;
}
