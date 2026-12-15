<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class ClinicQuestion extends Model
{
    use HasTranslations;
    use SoftDeletes;

    public $translatable = ['title', 'excerpt', 'content'];

    protected $fillable = [
        'clinic_category_id',
        'legal_document_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'legal_basis',
        'status',
        'published_at',
        'is_sample',
    ];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'is_sample' => 'boolean',
        ];
    }

    public function clinicCategory(): BelongsTo
    {
        return $this->belongsTo(ClinicCategory::class);
    }

    public function legalDocument(): BelongsTo
    {
        return $this->belongsTo(LegalDocument::class);
    }
}
