<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class LegalDocument extends Model
{
    use HasTranslations;
    use SoftDeletes;

    public $translatable = ['title', 'type', 'legal_status', 'summary'];

    protected $fillable = [
        'collection',
        'number',
        'slug',
        'title',
        'type',
        'legal_status',
        'summary',
        'year',
        'issued_at',
        'source_url',
        'status',
        'is_sample',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'issued_at' => 'date',
            'is_sample' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
