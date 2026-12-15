<?php

namespace App\Filament\Resources\Concerns;

use App\Models\User;
use Illuminate\Validation\ValidationException;

trait HandlesCmsForms
{
    protected array $pendingCmsRoles = [];

    protected array $pendingCmsRelationships = [];

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $resource = static::getResource();
        $record = $this->getRecord();

        foreach ($resource::getTranslatableFields() as $field) {
            $data[$field] = $record->getTranslations($field);
        }

        if ($record instanceof User) {
            $data['roles'] = $record->roles->pluck('name')->all();
            unset($data['password']);
        }

        foreach ($resource::getManyToManyFields() as $field) {
            $data[$field] = $record->{$field}()->pluck(
                $record->{$field}()->getRelated()->getQualifiedKeyName(),
            )->all();
        }

        return $data;
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        return $this->prepareCmsFormData($data, true);
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        return $this->prepareCmsFormData($data);
    }

    protected function afterCreate(): void
    {
        $this->syncCmsRoles();
    }

    protected function afterSave(): void
    {
        $this->syncCmsRoles();
    }

    private function syncCmsRoles(): void
    {
        if ($this->getRecord() instanceof User && $this->pendingCmsRoles !== []) {
            $this->getRecord()->syncRoles($this->pendingCmsRoles);
        }

        foreach ($this->pendingCmsRelationships as $relationship => $recordIds) {
            $this->getRecord()->{$relationship}()->sync($recordIds);
        }
    }

    private function prepareCmsFormData(array $data, bool $isCreating = false): array
    {
        $resource = static::getResource();
        $publicationPermission = $resource::getPublicationPermission();

        if (
            $publicationPermission !== null
            && ($data['status'] ?? null) === 'published'
            && ! auth()->user()?->can($publicationPermission)
        ) {
            throw ValidationException::withMessages([
                'data.status' => 'Anda tidak memiliki izin untuk menerbitkan konten ini.',
            ]);
        }

        // Public queries need a publication date; publishing without one means "now".
        if (($data['status'] ?? null) === 'published' && array_key_exists('published_at', $data) && blank($data['published_at'])) {
            $data['published_at'] = now();
        }

        $this->pendingCmsRoles = $data['roles'] ?? [];
        unset($data['roles']);

        if (
            $resource::getPermissionIdentifier() === 'insight'
            && auth()->user()?->can('update_own_insight')
            && ! auth()->user()?->can('update_insight')
        ) {
            $data['author_id'] = $isCreating ? auth()->id() : $this->getRecord()->author_id;
        }

        $this->pendingCmsRelationships = [];
        foreach ($resource::getManyToManyFields() as $field) {
            $this->pendingCmsRelationships[$field] = $data[$field] ?? [];
            unset($data[$field]);
        }

        return $data;
    }
}
