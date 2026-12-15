<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\BookingResource;
use App\Filament\Resources\ConsultationResource;
use App\Filament\Resources\ContactMessageResource;
use App\Filament\Resources\JobApplicationResource;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PendingWork extends StatsOverviewWidget
{
    /** Resource => [label, status that still needs a reply] */
    private const QUEUES = [
        ConsultationResource::class => ['Konsultasi baru', 'new'],
        ContactMessageResource::class => ['Pesan baru', 'new'],
        BookingResource::class => ['Booking menunggu', 'pending'],
        JobApplicationResource::class => ['Lamaran baru', 'submitted'],
    ];

    protected static ?int $sort = 1;

    protected ?string $heading = 'Perlu ditindaklanjuti';

    public static function canView(): bool
    {
        return self::visibleQueues() !== [];
    }

    protected function getStats(): array
    {
        $stats = [];
        foreach (self::visibleQueues() as $resource => [$label, $status]) {
            $count = $resource::getEloquentQuery()->withoutTrashed()->where('status', $status)->count();
            $stats[] = Stat::make($label, $count)
                ->description($count > 0 ? 'Buka daftar' : 'Tidak ada yang menunggu')
                ->color($count > 0 ? 'warning' : 'gray')
                ->url($resource::getUrl('index'));
        }

        return $stats;
    }

    /**
     * @return array<class-string, array{string, string}>
     */
    private static function visibleQueues(): array
    {
        return array_filter(self::QUEUES, fn (string $resource): bool => $resource::canViewAny(), ARRAY_FILTER_USE_KEY);
    }
}
