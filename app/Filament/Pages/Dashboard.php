<?php

namespace App\Filament\Pages;

use App\Filament\Resources\ClinicQuestionResource;
use App\Filament\Resources\EventResource;
use App\Filament\Resources\InsightResource;
use App\Filament\Resources\LegalDocumentResource;
use App\Filament\Resources\PageResource;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Enums\IconPosition;

class Dashboard extends BaseDashboard
{
    private const CREATABLE = [
        InsightResource::class,
        LegalDocumentResource::class,
        ClinicQuestionResource::class,
        EventResource::class,
        PageResource::class,
    ];

    public function getColumns(): array
    {
        return ['lg' => 5];
    }

    public function getSubheading(): string
    {
        return now()->translatedFormat('l, j F Y');
    }

    protected function getHeaderActions(): array
    {
        $create = [];
        foreach (self::CREATABLE as $resource) {
            $create[] = Action::make('create_'.$resource::getPermissionIdentifier())
                ->label($resource::getModelLabel())
                ->url(fn (): string => $resource::getUrl('create'))
                ->visible(fn (): bool => $resource::canCreate());
        }

        return [
            ActionGroup::make($create)
                ->label('Buat konten')
                ->icon('heroicon-m-chevron-down')
                ->iconPosition(IconPosition::After)
                ->button(),
        ];
    }
}
