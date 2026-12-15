<?php

namespace App\Filament\Resources\Actions;

use Filament\Forms\Components\FileUpload;
use Filament\Tables\Actions\Action;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class RecordConsentAction
{
    public static function make(): Action
    {
        return Action::make('recordConsent')
            ->label('Record consent')
            ->icon('heroicon-o-shield-check')
            ->form([
                FileUpload::make('evidence')
                    ->label('Written consent evidence')
                    ->disk('private')
                    ->directory('filament-upload-staging')
                    ->visibility('private')
                    ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/png'])
                    ->maxSize(10240)
                    ->required(),
            ])
            ->action(function (Model $record, array $data): void {
                $record->addMediaFromDisk($data['evidence'], 'private')
                    ->toMediaCollection('consent_evidence', 'private');
                Storage::disk('private')->delete($data['evidence']);
                $record->forceFill(['consent_at' => now()])->save();
            });
    }
}
