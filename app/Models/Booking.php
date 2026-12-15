<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Booking extends Model implements HasMedia
{
    use InteractsWithMedia;
    use SoftDeletes;

    protected $fillable = [
        'type',
        'lawyer_id',
        'handled_by',
        'practice_area_id',
        'name',
        'email',
        'phone',
        'meeting_mode',
        'starts_at',
        'preferred_slots',
        'timezone',
        'case_summary',
        'internal_notes',
        'status',
        'consent_at',
        'confirmed_at',
    ];

    protected function casts(): array
    {
        return [
            'name' => 'encrypted',
            'email' => 'encrypted',
            'phone' => 'encrypted',
            'case_summary' => 'encrypted',
            'internal_notes' => 'encrypted',
            'preferred_slots' => 'array',
            'starts_at' => 'datetime',
            'consent_at' => 'datetime',
            'confirmed_at' => 'datetime',
        ];
    }

    public function lawyer(): BelongsTo
    {
        return $this->belongsTo(Lawyer::class);
    }

    public function handledBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'handled_by');
    }

    public function practiceArea(): BelongsTo
    {
        return $this->belongsTo(PracticeArea::class);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('case_documents')->useDisk('private');
    }
}
