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
use Filament\Widgets\Widget;

class ContentSummary extends Widget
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

    protected static ?int $sort = 2;

    protected static string $view = 'filament.widgets.content-summary';

    protected int|string|array $columnSpan = ['lg' => 3];

    public static function canView(): bool
    {
        return self::visibleResources() !== [];
    }

    protected function getViewData(): array
    {
        return ['rows' => array_map(function (string $resource): array {
            $query = $resource::getEloquentQuery()->withoutTrashed();
            $published = (clone $query)->where('status', 'published');
            $hasSamples = in_array('is_sample', (new ($resource::getModel()))->getFillable(), true);

            return [
                'label' => $resource::getModelLabel(),
                'url' => $resource::getUrl('index'),
                'published' => $published->count(),
                'drafts' => (clone $query)->where('status', 'draft')->count(),
                'samples' => $hasSamples ? (clone $published)->where('is_sample', true)->count() : 0,
            ];
        }, self::visibleResources())];
    }

    /**
     * @return list<class-string>
     */
    private static function visibleResources(): array
    {
        return array_values(array_filter(self::RESOURCES, fn (string $resource): bool => $resource::canViewAny()));
    }
}
