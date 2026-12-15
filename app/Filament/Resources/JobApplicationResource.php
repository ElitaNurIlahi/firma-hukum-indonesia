<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Actions\SensitiveCsvExportAction;
use App\Models\JobApplication;

class JobApplicationResource extends CmsResource
{
    protected static ?string $model = JobApplication::class;

    protected static string $permissionIdentifier = 'job_application';

    protected static ?string $navigationGroup = 'Careers';

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static bool $readOnly = false;

    protected static bool $allowCreate = false;

    protected static array $tableFields = ['job_id', 'status', 'submitted_at'];

    protected static array $selectOptions = ['status' => ['reviewing' => 'Reviewing', 'interview' => 'Interview', 'rejected' => 'Rejected', 'hired' => 'Hired', 'submitted' => 'Submitted']];

    protected static array $mediaCollections = ['application_documents' => 'private'];

    protected static array $manyToManyFields = [];

    protected static array $requiredFields = ['job_id', 'email', 'submitted_at'];

    protected static function extraHeaderActions(): array
    {
        return [
            SensitiveCsvExportAction::make(
                'export_job_application',
                'job-applications.csv',
                JobApplication::class,
                ['name', 'email', 'phone', 'job_id', 'status', 'submitted_at'],
            ),
        ];
    }
}
