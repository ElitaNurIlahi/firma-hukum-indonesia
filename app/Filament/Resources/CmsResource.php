<?php

namespace App\Filament\Resources;

use App\Models\CaseStudy;
use App\Models\Insight;
use App\Models\Job;
use App\Models\Lawyer;
use App\Models\Page;
use App\Models\PracticeArea;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

abstract class CmsResource extends Resource
{
    protected static string $permissionIdentifier = '';

    protected static bool $readOnly = false;

    protected static bool $allowCreate = true;

    protected static array $tableFields = [];

    protected static array $hiddenFields = [
        'scheduled_at',
        'consent_at',
        'created_by',
        'email_hash',
        'confirmation_token_hash',
        'updated_by',
    ];

    protected static array $selectOptions = [];

    protected static array $mediaCollections = [];

    protected static array $manyToManyFields = [];

    /** Fields this resource cannot be saved without, on top of the shared ones in makeFormField(). */
    protected static array $requiredFields = [];

    /** Initial values for the create form; mirrors the column defaults in the migrations. */
    protected static array $fieldDefaults = [];

    public static function form(Form $form): Form
    {
        $model = new (static::getModel());
        $fillable = $model->getFillable();
        $translatable = static::getTranslatableFields();
        $translations = ['id' => [], 'en' => []];
        $fields = [];

        foreach ($fillable as $field) {
            if (in_array($field, static::$hiddenFields, true)) {
                continue;
            }

            if (in_array($field, $translatable, true)) {
                foreach (array_keys($translations) as $locale) {
                    $translations[$locale][] = static::configuredFormField("{$field}.{$locale}", $field, $model);
                }

                continue;
            }

            $fields[] = static::configuredFormField($field, $field, $model);
        }

        $schema = $fields;
        if ($translations['id'] !== [] || $translations['en'] !== []) {
            array_unshift($schema, Forms\Components\Tabs::make('Translations')
                ->tabs([
                    Forms\Components\Tabs\Tab::make('Bahasa Indonesia')->schema($translations['id']),
                    Forms\Components\Tabs\Tab::make('English')->schema($translations['en']),
                ])
                ->columnSpanFull());
        }

        return $form->schema(array_merge($schema, static::extraFormFields()))->columns(2);
    }

    public static function table(Table $table): Table
    {
        $columns = [];
        $model = new (static::getModel());

        foreach (static::$tableFields as $field) {
            $columnName = static::tableColumnName($model, $field);
            $isBooleanColumn = in_array($field, ['is_active', 'is_enabled', 'is_featured', 'is_primary', 'is_anonymized', 'is_available', 'is_sample', 'accepts_direct_booking'], true);
            $column = $isBooleanColumn
                ? Tables\Columns\IconColumn::make($columnName)
                : Tables\Columns\TextColumn::make($columnName);

            $column
                ->label(static::fieldLabel($field))
                ->toggleable()
                ->searchable();

            if (in_array($field, static::getTranslatableFields(), true)) {
                $column->formatStateUsing(fn ($state, Model $record): string => $record->getTranslation($field, 'id'));
            } elseif (in_array($field, ['value', 'structured_data'], true)) {
                $column->formatStateUsing(fn ($state): string => is_array($state)
                    ? json_encode($state, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES)
                    : (string) $state)
                    ->limit(80);
            } elseif ($field === 'status') {
                $column->badge()
                    ->formatStateUsing(fn (?string $state): string => (static::$selectOptions['status'] ?? static::statusOptions())[$state] ?? (string) $state)
                    ->color(fn (?string $state): string => match ($state) {
                        'published', 'confirmed', 'hired', 'resolved' => 'success',
                        'draft', 'pending', 'submitted', 'new' => 'warning',
                        'cancelled', 'rejected', 'unsubscribed' => 'danger',
                        default => 'gray',
                    });
            } elseif (isset(static::$selectOptions[$field])) {
                $column->formatStateUsing(fn (mixed $state): string => (string) (static::$selectOptions[$field][$state] ?? $state));
            } elseif ($isBooleanColumn) {
                $column->boolean();
            }

            $columns[] = $column;
        }

        if ($columns === []) {
            $columns[] = Tables\Columns\TextColumn::make('id')->sortable();
        }

        $filters = [];
        if (static::usesSoftDeletes()) {
            $filters[] = Tables\Filters\TrashedFilter::make();
        }

        return $table
            ->columns($columns)
            ->filters($filters)
            ->headerActions(static::extraHeaderActions())
            ->actions(array_merge(
                static::$readOnly ? [] : [Tables\Actions\EditAction::make()],
                static::extraTableActions(),
            ))
            ->bulkActions(static::$readOnly ? [] : [
                Tables\Actions\BulkActionGroup::make(array_filter([
                    Tables\Actions\DeleteBulkAction::make(),
                    static::usesSoftDeletes() ? Tables\Actions\RestoreBulkAction::make() : null,
                ])),
            ]);
    }

    public static function getPages(): array
    {
        $modelName = class_basename(static::getModel());
        $pagesNamespace = static::class.'\\Pages';
        $listClass = $pagesNamespace.'\\List'.Str::pluralStudly($modelName);
        if (! class_exists($listClass)) {
            $listClass = $pagesNamespace.'\\List'.$modelName;
        }
        $createClass = $pagesNamespace.'\\Create'.$modelName;
        $editClass = $pagesNamespace.'\\Edit'.$modelName;

        $pages = ['index' => $listClass::route('/')];
        if (! static::$readOnly) {
            if (static::$allowCreate) {
                $pages['create'] = $createClass::route('/create');
            }
            $pages['edit'] = $editClass::route('/{record}/edit');
        }

        return $pages;
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (static::usesSoftDeletes()) {
            $query->withoutGlobalScopes([SoftDeletingScope::class]);
        }

        if (
            static::$permissionIdentifier === 'insight'
            && auth()->user()?->can('update_own_insight')
            && ! auth()->user()?->can('update_insight')
        ) {
            $query->where('author_id', auth()->id());
        }

        $relations = [];
        $model = new (static::getModel());
        foreach (static::$tableFields as $field) {
            $relation = static::relationMethodForField($field);
            if ($relation !== null && method_exists($model, $relation)) {
                $relations[] = $relation;
            }
        }

        if ($relations !== []) {
            $query->with(array_values(array_unique($relations)));
        }

        return $query;
    }

    public static function canViewAny(): bool
    {
        return static::userCan('view_any');
    }

    public static function canView(Model $record): bool
    {
        return static::userCan('view', $record);
    }

    public static function canCreate(): bool
    {
        return ! static::$readOnly && static::$allowCreate && static::userCan('create');
    }

    public static function getModelLabel(): string
    {
        $key = 'cms.resources.'.static::$permissionIdentifier;

        return Lang::has($key) ? __($key) : parent::getModelLabel();
    }

    public static function getPluralModelLabel(): string
    {
        return static::getModelLabel();
    }

    public static function getNavigationGroup(): ?string
    {
        return __('cms.groups.'.static::$navigationGroup);
    }

    protected static function fieldLabel(string $field): string
    {
        $key = 'cms.fields.'.$field;

        return Lang::has($key) ? __($key) : Str::headline($field);
    }

    public static function getPermissionIdentifier(): string
    {
        return static::$permissionIdentifier;
    }

    public static function canEdit(Model $record): bool
    {
        if (static::$readOnly) {
            return false;
        }

        if (static::userCan('update', $record)) {
            return true;
        }

        return static::$permissionIdentifier === 'insight'
            && auth()->user()?->can('update_own_insight')
            && $record->author_id === auth()->id();
    }

    public static function canDelete(Model $record): bool
    {
        return ! static::$readOnly && static::userCan('delete', $record);
    }

    public static function canDeleteAny(): bool
    {
        return ! static::$readOnly && static::userCan('delete_any');
    }

    public static function canRestore(Model $record): bool
    {
        return ! static::$readOnly && static::userCan('restore', $record);
    }

    public static function canRestoreAny(): bool
    {
        return ! static::$readOnly && static::userCan('restore_any');
    }

    public static function canForceDelete(Model $record): bool
    {
        return false;
    }

    public static function canForceDeleteAny(): bool
    {
        return false;
    }

    public static function getTranslatableFields(): array
    {
        $model = new (static::getModel());

        return property_exists($model, 'translatable') ? $model->translatable : [];
    }

    public static function getPublicationPermission(): ?string
    {
        return null;
    }

    public static function getManyToManyFields(): array
    {
        return static::$manyToManyFields;
    }

    protected static function extraFormFields(): array
    {
        return [];
    }

    protected static function extraTableActions(): array
    {
        $actions = [];

        foreach (static::$mediaCollections as $collection => $disk) {
            $isImageCollection = in_array($collection, ['logo', 'photo', 'cover'], true);
            $actions[] = Tables\Actions\Action::make('upload_'.$collection)
                ->label('Unggah '.Str::lcfirst(static::fieldLabel($collection)))
                ->icon('heroicon-o-paper-clip')
                ->form([
                    Forms\Components\FileUpload::make('files')
                        ->label('File')
                        ->multiple(! $isImageCollection)
                        ->disk($disk)
                        ->directory('filament-upload-staging')
                        ->visibility($disk === 'private' ? 'private' : 'public')
                        ->acceptedFileTypes($isImageCollection
                            ? ['image/jpeg', 'image/png', 'image/webp']
                            : ['application/pdf', 'image/jpeg', 'image/png', 'image/webp'])
                        ->maxSize(10240)
                        ->required(),
                ])
                ->action(function (Model $record, array $data) use ($collection, $disk): void {
                    $paths = is_array($data['files']) ? $data['files'] : [$data['files']];
                    foreach ($paths as $path) {
                        $record->addMediaFromDisk($path, $disk)
                            ->toMediaCollection($collection, $disk);
                        Storage::disk($disk)->delete($path);
                    }
                })
                ->authorize(fn (Model $record): bool => static::canEdit($record))
                ->visible(fn (Model $record): bool => method_exists($record, 'addMedia'));
        }

        return $actions;
    }

    protected static function extraHeaderActions(): array
    {
        return [];
    }

    protected static function usesSoftDeletes(): bool
    {
        return in_array(SoftDeletes::class, class_uses_recursive(static::getModel()), true);
    }

    /**
     * Columns with a database default are NOT NULL, so a blank input must fail validation
     * rather than reach the database as null.
     */
    private static function configuredFormField(string $statePath, string $attribute, Model $model): Forms\Components\Field
    {
        $field = static::makeFormField($statePath, $attribute, $model);
        $defaults = static::$fieldDefaults + ['sort_order' => 0];
        $hasDefault = array_key_exists($attribute, $defaults);

        if ($hasDefault) {
            $field->default($defaults[$attribute]);
        }

        if (
            in_array($attribute, static::$requiredFields, true)
            || ($hasDefault && ! $field instanceof Forms\Components\Toggle)
        ) {
            $field->required();
        }

        if (Lang::has('cms.hints.'.$attribute)) {
            $field->helperText(__('cms.hints.'.$attribute));
        }

        return $field;
    }

    protected static function makeFormField(string $statePath, string $attribute, Model $model): Forms\Components\Field
    {
        $label = static::fieldLabel($attribute);

        if ($attribute === 'password') {
            return Forms\Components\TextInput::make($statePath)
                ->label($label)
                ->password()
                ->required(fn (string $operation): bool => $operation === 'create')
                ->dehydrated(fn (?string $state): bool => filled($state))
                ->maxLength(255);
        }

        if ($attribute === 'status') {
            return Forms\Components\Select::make($statePath)
                ->label($label)
                ->options(static::availableStatusOptions())
                ->required()
                ->native(false);
        }

        if ($attribute === 'seoable_type') {
            return Forms\Components\Select::make($statePath)
                ->label('Content type')
                ->options([
                    Page::class => 'Page',
                    PracticeArea::class => 'Practice area',
                    Lawyer::class => 'Lawyer',
                    CaseStudy::class => 'Case study',
                    Insight::class => 'Insight',
                    Job::class => 'Job posting',
                ])
                ->live()
                ->required()
                ->native(false)
                ->afterStateUpdated(fn (Forms\Set $set): mixed => $set('seoable_id', null));
        }

        if ($attribute === 'seoable_id') {
            return Forms\Components\Select::make($statePath)
                ->label('Content record')
                ->options(fn (Forms\Get $get): array => static::seoableOptions($get('seoable_type')))
                ->visible(fn (Forms\Get $get): bool => filled($get('seoable_type')))
                ->searchable()
                ->required()
                ->rules(fn (Forms\Get $get, ?Model $record): array => [
                    Rule::unique('seo_metadata', 'seoable_id')
                        ->where('seoable_type', $get('seoable_type'))
                        ->ignore($record?->getKey()),
                ]);
        }

        if (isset(static::$selectOptions[$attribute])) {
            return Forms\Components\Select::make($statePath)
                ->label($label)
                ->options(static::$selectOptions[$attribute])
                ->searchable()
                ->native(false)
                ->required();
        }

        if (static::relationMethodForField($attribute) !== null) {
            return static::makeRelationshipField($statePath, $attribute, $model);
        }

        $casts = $model->getCasts();
        if (in_array($casts[$attribute] ?? null, ['boolean', 'bool'], true)
            || in_array($attribute, ['is_active', 'is_enabled', 'is_featured', 'is_anonymized', 'accepts_direct_booking'], true)) {
            return Forms\Components\Toggle::make($statePath)->label($label);
        }

        if (in_array($attribute, ['value', 'settings', 'preferred_slots', 'structured_data'], true)
            && ($casts[$attribute] ?? null) === 'array') {
            return Forms\Components\KeyValue::make($statePath)
                ->label($label)
                ->columnSpanFull();
        }

        if (str_ends_with($attribute, '_url') || in_array($attribute, ['website', 'canonical_url', 'directions_url'], true)) {
            return Forms\Components\TextInput::make($statePath)
                ->label($label)
                ->url()
                ->maxLength(2048);
        }

        if (in_array($attribute, ['email', 'public_email'], true)) {
            $input = Forms\Components\TextInput::make($statePath)->label($label)->email()->maxLength(255);

            if ($attribute === 'email' && static::$permissionIdentifier === 'user') {
                $input->unique(ignoreRecord: true);
            }

            return $input;
        }

        if (in_array($attribute, ['latitude', 'longitude'], true)) {
            return Forms\Components\TextInput::make($statePath)
                ->label($label)
                ->numeric();
        }

        if (in_array($attribute, ['sort_order', 'capacity', 'slot_duration_minutes', 'weekday', 'award_year', 'modules', 'year'], true)) {
            $input = Forms\Components\TextInput::make($statePath)
                ->label($label)
                ->numeric()
                ->minValue(0);

            if ($attribute === 'weekday') {
                $input->maxValue(6);
            } elseif (in_array($attribute, ['capacity', 'slot_duration_minutes', 'modules'], true)) {
                $input->minValue(1);
            }

            return $input;
        }

        if (
            in_array($attribute, ['starts_at', 'ends_at'], true)
            && ! str_contains($casts[$attribute] ?? '', 'datetime')
        ) {
            return Forms\Components\TimePicker::make($statePath)->label($label)->seconds(false);
        }

        if (in_array($attribute, ['valid_from', 'valid_until', 'exception_date', 'issued_at'], true)) {
            return Forms\Components\DatePicker::make($statePath)->label($label);
        }

        if (str_ends_with($attribute, '_at')) {
            return Forms\Components\DateTimePicker::make($statePath)
                ->label($label)
                ->seconds(false);
        }

        if (in_array($attribute, ['content', 'description'], true)) {
            return Forms\Components\RichEditor::make($statePath)
                ->label($label)
                ->required()
                ->columnSpanFull();
        }

        if (in_array($attribute, [
            'message',
            'case_summary',
            'internal_notes',
            'cover_letter',
            'snapshot',
            'bio',
            'education',
            'experience',
            'memberships',
            'languages',
            'requirements',
            'services',
            'faqs',
            'address',
            'opening_hours',
            'excerpt',
            'summary',
            'quote',
            'person_role',
            'legal_basis',
        ], true)) {
            return Forms\Components\Textarea::make($statePath)
                ->label($label)
                ->rows(4)
                ->columnSpanFull();
        }

        $input = Forms\Components\TextInput::make($statePath)
            ->label($label)
            ->maxLength(255);

        if (in_array($attribute, ['slug', 'slug_id', 'slug_en', 'from_path', 'key'], true)) {
            $input->unique(ignoreRecord: true)->required();
        }

        if (in_array($attribute, ['slug', 'slug_id', 'slug_en'], true)) {
            $input->regex('/^[a-z0-9]+(?:-[a-z0-9]+)*$/')
                ->validationMessages(['regex' => 'Gunakan huruf kecil, angka, dan tanda hubung saja.']);
        }

        if (in_array($attribute, ['name', 'title', 'slug_id', 'slug_en', 'block_type', 'position', 'person_name', 'quote', 'key'], true)) {
            $input->required();
        }

        return $input;
    }

    protected static function makeRelationshipField(string $statePath, string $attribute, Model $model): Forms\Components\Field
    {
        $relationMethod = static::relationMethodForField($attribute);

        if ($relationMethod === null || ! method_exists($model, $relationMethod)) {
            return Forms\Components\Hidden::make($statePath);
        }

        $relatedModel = $model->{$relationMethod}()->getRelated();
        $records = $relatedModel->newQuery()->limit(500)->get();

        return Forms\Components\Select::make($statePath)
            ->label(static::fieldLabel($attribute))
            ->options($records->mapWithKeys(fn (Model $record): array => [
                $record->getKey() => static::relatedRecordLabel($record),
            ])->all())
            ->searchable()
            ->preload()
            ->nullable();
    }

    protected static function relatedRecordLabel(Model $record): string
    {
        foreach (['name', 'title', 'label', 'email'] as $attribute) {
            if (! array_key_exists($attribute, $record->getAttributes())) {
                continue;
            }

            if (method_exists($record, 'getTranslation') && in_array($attribute, static::getTranslatableFieldsFor($record), true)) {
                return $record->getTranslation($attribute, 'id');
            }

            $value = $record->getAttribute($attribute);
            if (is_string($value) && $value !== '') {
                return $value;
            }
        }

        return class_basename($record).' #'.$record->getKey();
    }

    private static function relationMethodForField(string $field): ?string
    {
        // slug_id is the Indonesian slug, not a foreign key.
        if (
            $field === 'slug_id'
            || (! str_ends_with($field, '_id') && ! in_array($field, ['handled_by', 'assigned_to', 'reviewed_by', 'updated_by', 'created_by'], true))
        ) {
            return null;
        }

        return match ($field) {
            'handled_by' => 'handledBy',
            'assigned_to' => 'assignedTo',
            'reviewed_by' => 'reviewedBy',
            'updated_by' => 'updatedBy',
            'created_by' => 'createdBy',
            default => Str::camel($field === 'parent_id' ? 'parent' : Str::beforeLast($field, '_id')),
        };
    }

    private static function tableColumnName(Model $model, string $field): string
    {
        $relation = static::relationMethodForField($field);
        if ($relation === null || ! method_exists($model, $relation)) {
            return $field;
        }

        $relationship = $model->{$relation}();
        if ($relationship instanceof MorphTo) {
            return $field;
        }

        $relatedModel = $relationship->getRelated();
        foreach (['name', 'title', 'label', 'email'] as $attribute) {
            if ($relatedModel->isFillable($attribute)) {
                return $relation.'.'.$attribute;
            }
        }

        return $field;
    }

    protected static function relatedOptions(string $modelClass, string $attribute = 'name'): array
    {
        return $modelClass::query()->limit(500)->get()->mapWithKeys(fn (Model $record): array => [
            $record->getKey() => static::relatedRecordLabel($record),
        ])->all();
    }

    protected static function getTranslatableFieldsFor(Model $record): array
    {
        return property_exists($record, 'translatable') ? $record->translatable : [];
    }

    protected static function statusOptions(): array
    {
        return [
            'draft' => 'Draf',
            'published' => 'Terbit',
            'archived' => 'Arsip',
            'new' => 'New',
            'pending' => 'Pending',
            'confirmed' => 'Confirmed',
            'in_progress' => 'In progress',
            'completed' => 'Completed',
            'resolved' => 'Resolved',
            'submitted' => 'Submitted',
            'reviewing' => 'Reviewing',
            'interview' => 'Interview',
            'rejected' => 'Rejected',
            'hired' => 'Hired',
            'unsubscribed' => 'Unsubscribed',
        ];
    }

    protected static function availableStatusOptions(): array
    {
        $options = static::$selectOptions['status'] ?? static::statusOptions();
        $publicationPermission = static::getPublicationPermission();

        if ($publicationPermission !== null && ! auth()->user()?->can($publicationPermission)) {
            unset($options['published']);
        }

        return $options;
    }

    private static function seoableOptions(?string $modelClass): array
    {
        $allowedModels = [
            Page::class,
            PracticeArea::class,
            Lawyer::class,
            CaseStudy::class,
            Insight::class,
            Job::class,
        ];

        if (! in_array($modelClass, $allowedModels, true)) {
            return [];
        }

        $model = new $modelClass;

        return $model->newQuery()->limit(500)->get()->mapWithKeys(fn (Model $record): array => [
            $record->getKey() => static::relatedRecordLabel($record),
        ])->all();
    }

    private static function userCan(string $ability, ?Model $record = null): bool
    {
        $permission = $ability.'_'.static::$permissionIdentifier;

        return auth()->user()?->can($permission, $record) ?? false;
    }
}
