<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\BookingResource;
use App\Filament\Resources\ConsultationResource;
use App\Filament\Resources\ContactMessageResource;
use App\Filament\Resources\JobApplicationResource;
use Filament\Widgets\Widget;

class PendingWork extends Widget
{
    /** Resource => [label, status that still needs a reply] */
    private const QUEUES = [
        ConsultationResource::class => ['Konsultasi baru', 'new'],
        ContactMessageResource::class => ['Pesan baru', 'new'],
        BookingResource::class => ['Booking menunggu', 'pending'],
        JobApplicationResource::class => ['Lamaran baru', 'submitted'],
    ];

    protected static ?int $sort = 1;

    protected static string $view = 'filament.widgets.pending-work';

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return self::visibleQueues() !== [];
    }

    protected function getViewData(): array
    {
        $queues = [];
        foreach (self::visibleQueues() as $resource => [$label, $status]) {
            $queues[] = [
                'label' => $label,
                'count' => $resource::getEloquentQuery()->withoutTrashed()->where('status', $status)->count(),
                'url' => $resource::getUrl('index'),
            ];
        }

        return ['queues' => $queues];
    }

    /**
     * @return array<class-string, array{string, string}>
     */
    private static function visibleQueues(): array
    {
        return array_filter(self::QUEUES, fn (string $resource): bool => $resource::canViewAny(), ARRAY_FILTER_USE_KEY);
    }
}
