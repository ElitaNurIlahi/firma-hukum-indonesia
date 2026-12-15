<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Actions\SensitiveCsvExportAction;
use App\Models\Booking;

class BookingResource extends CmsResource
{
    protected static ?string $model = Booking::class;

    protected static string $permissionIdentifier = 'booking';

    protected static ?string $navigationGroup = 'Client operations';

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static bool $readOnly = false;

    protected static bool $allowCreate = false;

    protected static array $tableFields = ['type', 'starts_at', 'status', 'created_at'];

    protected static array $selectOptions = ['status' => ['cancelled' => 'Cancelled', 'pending' => 'Pending', 'completed' => 'Completed', 'confirmed' => 'Confirmed'], 'meeting_mode' => ['online' => 'Online', 'phone' => 'Phone', 'in_person' => 'In person'], 'type' => ['direct' => 'Direct', 'general' => 'General']];

    protected static array $mediaCollections = ['case_documents' => 'private'];

    protected static array $manyToManyFields = [];

    protected static array $requiredFields = ['email'];

    protected static array $fieldDefaults = ['timezone' => 'Asia/Jakarta'];

    protected static function extraHeaderActions(): array
    {
        return [
            SensitiveCsvExportAction::make(
                'export_booking',
                'bookings.csv',
                Booking::class,
                ['name', 'email', 'phone', 'type', 'meeting_mode', 'starts_at', 'status', 'created_at'],
            ),
        ];
    }
}
