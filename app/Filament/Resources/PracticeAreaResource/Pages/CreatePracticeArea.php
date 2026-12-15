<?php

namespace App\Filament\Resources\PracticeAreaResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\PracticeAreaResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePracticeArea extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = PracticeAreaResource::class;
}
