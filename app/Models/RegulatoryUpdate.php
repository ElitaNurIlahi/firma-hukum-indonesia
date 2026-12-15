<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class RegulatoryUpdate extends Model
{
    use HasTranslations;
    use SoftDeletes;

    public $translatable = ['title', 'area'];

    protected $fillable = [
        'legal_document_id',
        'title',
        'area',
        'impact',
        'status',
        'is_sample',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_sample' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function legalDocument(): BelongsTo
    {
        return $this->belongsTo(LegalDocument::class);
    }
}
