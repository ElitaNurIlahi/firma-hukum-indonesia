<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Actions\RecordConsentAction;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;

class TestimonialResource extends CmsResource
{
    protected static ?string $model = Testimonial::class;

    protected static string $permissionIdentifier = 'testimonial';

    protected static ?string $navigationGroup = 'Website content';

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-right';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['person_name', 'client_id', 'consent_at', 'status', 'sort_order'];

    protected static array $selectOptions = ['status' => ['archived' => 'Archived', 'published' => 'Published', 'draft' => 'Draft']];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];

    protected static array $requiredFields = ['quote'];

    protected static function extraTableActions(): array
    {
        return array_merge(parent::extraTableActions(), [
            RecordConsentAction::make()
                ->authorize(fn (Model $record): bool => static::canEdit($record)),
        ]);
    }
}
