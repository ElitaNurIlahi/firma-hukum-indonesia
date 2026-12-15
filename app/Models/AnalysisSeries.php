<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Translatable\HasTranslations;

class AnalysisSeries extends Model
{
    use HasTranslations;
    use SoftDeletes;

    public $translatable = ['title', 'summary'];

    protected $table = 'analysis_series';

    protected $fillable = [
        'title',
        'summary',
        'status',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'sort_order' => 'integer',
        ];
    }
}
