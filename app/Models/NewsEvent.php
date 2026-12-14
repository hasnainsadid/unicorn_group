<?php

namespace App\Models;

use Database\Factories\NewsEventFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NewsEvent extends Model
{
    /** @use HasFactory<NewsEventFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'type',
        'summary',
        'body',
        'image',
        'event_date',
        'published_at',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'published_at' => 'datetime',
            'is_published' => 'boolean',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }
}
