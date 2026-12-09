<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    public const LOCATIONS = [
        'header' => 'Main Navigation (Header)',
        'footer' => 'Footer Menu Column',
        'footer_bottom' => 'Footer Bottom Bar',
    ];

    protected $fillable = ['name', 'slug', 'location', 'items', 'status'];

    protected function casts(): array
    {
        return [
            'items' => 'array',
        ];
    }
}
