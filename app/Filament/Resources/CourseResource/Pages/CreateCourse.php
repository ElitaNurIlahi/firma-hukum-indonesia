<?php

namespace App\Filament\Resources\CourseResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\CourseResource;
use Filament\Resources\Pages\CreateRecord;

class CreateCourse extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = CourseResource::class;
}
