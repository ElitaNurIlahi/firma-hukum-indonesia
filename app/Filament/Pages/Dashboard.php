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

class Dashboard extends BaseDashboard
{
    private const CREATABLE = [
        InsightResource::class,
        LegalDocumentResource::class,
        ClinicQuestionResource::class,
        EventResource::class,
        PageResource::class,
    ];

    public function getSubheading(): string
    {
        return 'Halo, '.auth()->user()->name.'. Ini ringkasan situs hari ini.';
    }

    protected function getHeaderActions(): array
    {
        $create = [];
        foreach (self::CREATABLE as $resource) {
            $create[] = Action::make('create_'.$resource::getPermissionIdentifier())
                ->label($resource::getModelLabel())
                ->icon($resource::getNavigationIcon())
                ->url(fn (): string => $resource::getUrl('create'))
                ->visible(fn (): bool => $resource::canCreate());
        }

        return [
            Action::make('view_site')
                ->label('Lihat situs')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->color('gray')
                ->url(url('/'), shouldOpenInNewTab: true),
            ActionGroup::make($create)
                ->label('Buat konten')
                ->icon('heroicon-o-plus')
                ->button(),
        ];
    }
}
