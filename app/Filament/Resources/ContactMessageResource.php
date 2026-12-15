<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Actions\SensitiveCsvExportAction;
use App\Models\ContactMessage;
use Filament\Tables;
use Illuminate\Database\Eloquent\Model;

class ContactMessageResource extends CmsResource
{
    protected static ?string $model = ContactMessage::class;

    protected static string $permissionIdentifier = 'contact_message';

    protected static ?string $navigationGroup = 'Client operations';

    protected static ?string $navigationIcon = 'heroicon-o-inbox';

    protected static bool $readOnly = false;

    protected static array $tableFields = ['status', 'handled_by', 'read_at', 'created_at'];

    protected static array $selectOptions = ['status' => ['resolved' => 'Resolved', 'new' => 'New', 'in_progress' => 'In progress']];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];

    protected static array $requiredFields = ['email', 'message'];

    protected static function extraHeaderActions(): array
    {
        return [
            SensitiveCsvExportAction::make(
                'export_contact_message',
                'contact-messages.csv',
                ContactMessage::class,
                ['name', 'email', 'phone', 'status', 'created_at'],
            ),
        ];
    }

    protected static function extraTableActions(): array
    {
        return [
            Tables\Actions\Action::make('markRead')
                ->label('Mark read')
                ->icon('heroicon-o-check')
                ->visible(fn (ContactMessage $record): bool => $record->read_at === null)
                ->action(fn (ContactMessage $record): bool => $record->forceFill(['read_at' => now()])->save())
                ->authorize(fn (Model $record): bool => static::canEdit($record)),
        ];
    }
}
