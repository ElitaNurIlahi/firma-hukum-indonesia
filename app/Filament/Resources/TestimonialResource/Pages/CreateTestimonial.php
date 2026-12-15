<?php

namespace App\Filament\Resources\TestimonialResource\Pages;

use App\Filament\Resources\Concerns\HandlesCmsForms;
use App\Filament\Resources\TestimonialResource;
use Filament\Resources\Pages\CreateRecord;

class CreateTestimonial extends CreateRecord
{
    use HandlesCmsForms;

    protected static string $resource = TestimonialResource::class;
}
