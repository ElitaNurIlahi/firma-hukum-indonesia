<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Spatie\Translatable\HasTranslations;

class SeoMetadata extends Model
{
    use HasTranslations;

    public $translatable = ['title', 'description', 'open_graph_title', 'open_graph_description'];

    protected $fillable = [
        'seoable_type',
        'seoable_id',
        'title',
        'description',
        'canonical_url',
        'open_graph_title',
        'open_graph_description',
        'robots',
        'structured_data',
    ];

    protected function casts(): array
    {
        return ['structured_data' => 'array'];
    }

    public function seoable(): MorphTo
    {
        return $this->morphTo();
    }
}
