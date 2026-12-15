<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Testimonial extends Model implements HasMedia
{
    use HasTranslations;
    use InteractsWithMedia;
    use SoftDeletes;

    public $translatable = ['quote', 'person_name', 'person_role'];

    protected $fillable = [
        'client_id',
        'quote',
        'person_name',
        'person_role',
        'consent_at',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'consent_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    public function scopeDisplayable(Builder $query): Builder
    {
        return $query->where('status', 'published')
            ->whereNotNull('consent_at')
            ->where(function (Builder $query): void {
                $query->whereNull('client_id')
                    ->orWhereHas('client', function (Builder $clientQuery): void {
                        $clientQuery->where('is_active', true)
                            ->whereNotNull('consent_at');
                    });
            });
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('consent_evidence')->useDisk('private')->singleFile();
    }
}
