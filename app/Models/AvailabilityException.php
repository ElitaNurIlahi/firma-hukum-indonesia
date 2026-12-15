<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Spatie\Translatable\HasTranslations;

class AvailabilityException extends Model
{
    use HasTranslations;

    public $translatable = ['label'];

    protected $fillable = [
        'lawyer_id',
        'exception_date',
        'starts_at',
        'ends_at',
        'is_available',
        'label',
    ];

    protected function casts(): array
    {
        return [
            'exception_date' => 'date',
            'is_available' => 'boolean',
        ];
    }

    public function lawyer(): BelongsTo
    {
        return $this->belongsTo(Lawyer::class);
    }
}
