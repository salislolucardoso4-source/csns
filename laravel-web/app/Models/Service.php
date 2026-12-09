<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name', 'slug', 'pillar', 'icon', 'short_description', 'description',
        'workflow', 'deliverables', 'thumbnail', 'sort_order', 'is_featured', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'workflow' => 'array',
            'deliverables' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class);
    }
}
