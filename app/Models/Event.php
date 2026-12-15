<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Event extends Model
{
    use HasTranslations;
    use SoftDeletes;

    public $translatable = ['title', 'format', 'location'];

    protected $fillable = [
        'title',
        'format',
        'location',
        'starts_at',
        'registration_url',
        'status',
        'is_sample',
    ];

    protected function casts(): array
    {
        return [
            'starts_at' => 'datetime',
            'is_sample' => 'boolean',
        ];
    }
}
