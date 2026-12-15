<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Course extends Model
{
    use HasTranslations;
    use SoftDeletes;

    public $translatable = ['title', 'topic', 'level'];

    protected $fillable = [
        'title',
        'topic',
        'level',
        'modules',
        'registration_url',
        'status',
        'is_sample',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'modules' => 'integer',
            'is_sample' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
