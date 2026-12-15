<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Lawyer extends Model implements HasMedia
{
    use HasTranslations;
    use InteractsWithMedia;
    use SoftDeletes;

    public $translatable = ['name', 'position', 'bio', 'education', 'experience', 'memberships', 'languages'];

    protected $fillable = [
        'name',
        'slug_id',
        'slug_en',
        'position',
        'bio',
        'education',
        'experience',
        'memberships',
        'languages',
        'public_email',
        'public_phone',
        'accepts_direct_booking',
        'status',
        'published_at',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'accepts_direct_booking' => 'boolean',
            'published_at' => 'datetime',
            'sort_order' => 'integer',
        ];
    }

    public function practiceAreas(): BelongsToMany
    {
        return $this->belongsToMany(PracticeArea::class);
    }

    public function insights(): BelongsToMany
    {
        return $this->belongsToMany(Insight::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function availabilityRules(): HasMany
    {
        return $this->hasMany(AvailabilityRule::class);
    }

    public function availabilityExceptions(): HasMany
    {
        return $this->hasMany(AvailabilityException::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('photo')->useDisk('public')->singleFile();
    }
}
