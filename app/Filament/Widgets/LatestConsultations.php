<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ConsultationResource;
use App\Models\Consultation;
use Filament\Widgets\Widget;

class LatestConsultations extends Widget
{
    protected static ?int $sort = 3;

    protected static string $view = 'filament.widgets.latest-consultations';

    protected int|string|array $columnSpan = ['lg' => 2];

    public static function canView(): bool
    {
        return ConsultationResource::canViewAny();
    }

    protected function getViewData(): array
    {
        return [
            'consultations' => ConsultationResource::getEloquentQuery()
                ->withoutTrashed()
                ->with('practiceArea')
                ->latest()
                ->limit(5)
                ->get(),
        ];
    }

    public function editUrl(Consultation $consultation): ?string
    {
        return ConsultationResource::canEdit($consultation)
            ? ConsultationResource::getUrl('edit', ['record' => $consultation])
            : null;
    }

    public function statusLabel(string $status): string
    {
        return match ($status) {
            'new' => 'Baru',
            'in_progress' => 'Diproses',
            'scheduled' => 'Terjadwal',
            'completed' => 'Selesai',
            'closed' => 'Ditutup',
            default => $status,
        };
    }
}
