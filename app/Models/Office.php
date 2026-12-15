<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class Office extends Model
{
    use HasTranslations;
    use SoftDeletes;

    public $translatable = ['name', 'address', 'opening_hours'];

    protected $fillable = [
        'name',
        'address',
        'opening_hours',
        'phone',
        'whatsapp',
        'email',
        'directions_url',
        'latitude',
        'longitude',
        'is_primary',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_primary' => 'boolean',
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }
}
