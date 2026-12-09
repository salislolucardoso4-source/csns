<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CmsRecord extends Model
{
    public const MODULES = [
        'pages' => ['label' => 'Pages', 'singular' => 'Page', 'subtitle_label' => 'Template / Path'],
        'blog' => ['label' => 'Blog Posts', 'singular' => 'Post', 'subtitle_label' => 'Category / Author'],
        'payments' => ['label' => 'Payments', 'singular' => 'Payment', 'subtitle_label' => 'Amount & Method'],
        'careers' => ['label' => 'Careers', 'singular' => 'Job Vacancy', 'subtitle_label' => 'Location & Type'],
        'teams' => ['label' => 'Teams', 'singular' => 'Team Member', 'subtitle_label' => 'Position / Role'],
        'announcements' => ['label' => 'Announcements', 'singular' => 'Announcement', 'subtitle_label' => 'Target / Period'],
        'faqs' => ['label' => 'FAQs', 'singular' => 'FAQ', 'subtitle_label' => 'Category'],
        'newsletters' => ['label' => 'Newsletters', 'singular' => 'Subscriber', 'subtitle_label' => 'Email Address'],
        'locations' => ['label' => 'Locations', 'singular' => 'Location', 'subtitle_label' => 'Country / City'],
    ];

    protected $fillable = [
        'module', 'title', 'slug', 'subtitle', 'content', 'meta', 'thumbnail', 'status', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'meta' => 'array',
        ];
    }
}
