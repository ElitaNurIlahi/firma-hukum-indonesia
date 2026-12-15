<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Actions\SensitiveCsvExportAction;
use App\Models\NewsletterSubscriber;

class NewsletterSubscriberResource extends CmsResource
{
    protected static ?string $model = NewsletterSubscriber::class;

    protected static string $permissionIdentifier = 'newsletter_subscriber';

    protected static ?string $navigationGroup = 'Client operations';

    protected static ?string $navigationIcon = 'heroicon-o-envelope';

    protected static bool $readOnly = false;

    protected static bool $allowCreate = false;

    protected static array $hiddenFields = [
        'consent_at',
        'created_by',
        'email',
        'email_hash',
        'confirmation_token_hash',
        'updated_by',
    ];

    protected static array $tableFields = ['status', 'locale', 'created_at'];

    protected static array $selectOptions = ['status' => ['pending' => 'Pending', 'unsubscribed' => 'Unsubscribed', 'confirmed' => 'Confirmed']];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];

    protected static function extraHeaderActions(): array
    {
        return [
            SensitiveCsvExportAction::make(
                'export_newsletter_subscriber',
                'newsletter-subscribers.csv',
                NewsletterSubscriber::class,
                ['email', 'locale', 'status', 'consent_at', 'confirmed_at', 'unsubscribed_at'],
            ),
        ];
    }
}
