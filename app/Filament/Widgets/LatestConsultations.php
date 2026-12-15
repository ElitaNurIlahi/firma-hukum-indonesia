<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\ConsultationResource;
use App\Models\Consultation;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestConsultations extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return ConsultationResource::canViewAny();
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Konsultasi terbaru')
            ->query(ConsultationResource::getEloquentQuery()->withoutTrashed()->latest()->limit(5))
            ->paginated(false)
            ->columns([
                TextColumn::make('id')->label('No.')->prefix('#'),
                TextColumn::make('practiceArea.name')->label('Area praktik')->placeholder('Klinik hukum / umum'),
                TextColumn::make('status')
                    ->badge()
                    ->color(fn (string $state): string => $state === 'new' ? 'warning' : 'gray')
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'new' => 'Baru',
                        'in_progress' => 'Diproses',
                        'scheduled' => 'Terjadwal',
                        'completed' => 'Selesai',
                        'closed' => 'Ditutup',
                        default => $state,
                    }),
                TextColumn::make('created_at')->label('Masuk')->since(),
            ])
            ->recordUrl(fn (Consultation $record): ?string => ConsultationResource::canEdit($record)
                ? ConsultationResource::getUrl('edit', ['record' => $record])
                : null)
            ->emptyStateHeading('Belum ada konsultasi')
            ->emptyStateDescription('Pertanyaan dari formulir Klinik Hukum akan muncul di sini.');
    }
}
