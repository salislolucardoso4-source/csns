<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Portfolio extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'service_id', 'title', 'slug', 'client_name', 'industry', 'summary',
        'challenge', 'solution', 'results', 'tech_stack', 'thumbnail', 'gallery',
        'project_url', 'completed_at', 'is_featured', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'results' => 'array',
            'tech_stack' => 'array',
            'gallery' => 'array',
            'completed_at' => 'date',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }
}
