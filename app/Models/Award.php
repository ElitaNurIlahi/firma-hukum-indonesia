<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Translatable\HasTranslations;

class Award extends Model implements HasMedia
{
    use HasTranslations;
    use InteractsWithMedia;
    use SoftDeletes;

    public $translatable = ['name', 'issuer'];

    protected $fillable = [
        'name',
        'issuer',
        'award_year',
        'source_url',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'award_year' => 'integer',
            'sort_order' => 'integer',
        ];
    }
}
