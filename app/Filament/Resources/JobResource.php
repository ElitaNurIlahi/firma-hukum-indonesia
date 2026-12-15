<?php

namespace App\Filament\Resources;

use App\Models\Job;

class JobResource extends CmsResource
{
    protected static ?string $model = Job::class;

    protected static string $permissionIdentifier = 'job';

    protected static ?string $navigationGroup = 'Careers';

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['title', 'status', 'closes_at'];

    protected static array $selectOptions = ['employment_type' => ['contract' => 'Contract', 'internship' => 'Internship', 'full_time' => 'Full time', 'part_time' => 'Part time'], 'status' => ['archived' => 'Archived', 'published' => 'Published', 'draft' => 'Draft']];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];

    public static function getPublicationPermission(): ?string
    {
        return 'publish_job';
    }
}
