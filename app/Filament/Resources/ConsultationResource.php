<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Actions\SensitiveCsvExportAction;
use App\Models\Consultation;

class ConsultationResource extends CmsResource
{
    protected static ?string $model = Consultation::class;

    protected static string $permissionIdentifier = 'consultation';

    protected static ?string $navigationGroup = 'Client operations';

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-bottom-center-text';

    protected static bool $readOnly = false;

    protected static bool $allowCreate = false;

    protected static array $tableFields = ['practice_area_id', 'status', 'created_at'];

    protected static array $selectOptions = ['meeting_mode' => ['online' => 'Online', 'phone' => 'Phone', 'in_person' => 'In person'], 'status' => ['new' => 'New', 'completed' => 'Completed', 'in_progress' => 'In progress', 'closed' => 'Closed', 'scheduled' => 'Scheduled']];

    protected static array $mediaCollections = ['case_documents' => 'private'];

    protected static array $manyToManyFields = [];

    protected static array $requiredFields = ['email', 'case_summary'];

    protected static function extraHeaderActions(): array
    {
        return [
            SensitiveCsvExportAction::make(
                'export_consultation',
                'consultations.csv',
                Consultation::class,
                ['name', 'email', 'phone', 'meeting_mode', 'status', 'created_at'],
            ),
        ];
    }
}
