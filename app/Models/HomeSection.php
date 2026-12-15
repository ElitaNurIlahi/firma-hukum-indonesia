<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class HomeSection extends Model
{
    use HasTranslations;
    use SoftDeletes;

    public $translatable = ['content'];

    protected $fillable = [
        'block_type',
        'content',
        'settings',
        'sort_order',
        'is_enabled',
    ];

    protected function casts(): array
    {
        return [
            'settings' => 'array',
            'sort_order' => 'integer',
            'is_enabled' => 'boolean',
        ];
    }
}
