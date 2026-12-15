<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ClinicQuestionResource;
use App\Filament\Resources\CourseResource;
use App\Filament\Resources\EventResource;
use App\Filament\Resources\InsightResource;
use App\Filament\Resources\LawyerResource;
use App\Filament\Resources\LegalDocumentResource;
use App\Filament\Resources\PageResource;
use App\Filament\Resources\PracticeAreaResource;
use App\Filament\Resources\RegulatoryUpdateResource;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContentSummary extends StatsOverviewWidget
{
    private const RESOURCES = [
        InsightResource::class,
        LegalDocumentResource::class,
        ClinicQuestionResource::class,
        RegulatoryUpdateResource::class,
        EventResource::class,
        CourseResource::class,
        LawyerResource::class,
        PracticeAreaResource::class,
        PageResource::class,
    ];

    protected static ?int $sort = 3;

    protected ?string $heading = 'Konten terbit';

    public static function canView(): bool
    {
        return self::visibleResources() !== [];
    }

    protected function getColumns(): int
    {
        return 3;
    }

    protected function getStats(): array
    {
        return array_map(function (string $resource): Stat {
            $query = $resource::getEloquentQuery()->withoutTrashed();
            $drafts = (clone $query)->where('status', 'draft')->count();
            $published = (clone $query)->where('status', 'published');
            $samples = in_array('is_sample', (new ($resource::getModel()))->getFillable(), true)
                ? (clone $published)->where('is_sample', true)->count()
                : 0;

            $notes = array_filter([
                $drafts > 0 ? "$drafts draf" : null,
                $samples > 0 ? "$samples data contoh" : null,
            ]);

            return Stat::make($resource::getModelLabel(), $published->count())
                ->icon($resource::getNavigationIcon())
                ->description($notes === [] ? 'Tidak ada draf' : implode(' · ', $notes))
                ->color($samples > 0 ? 'warning' : 'gray')
                ->url($resource::getUrl('index'));
        }, self::visibleResources());
    }

    /**
     * @return list<class-string>
     */
    private static function visibleResources(): array
    {
        return array_values(array_filter(self::RESOURCES, fn (string $resource): bool => $resource::canViewAny()));
    }
}
