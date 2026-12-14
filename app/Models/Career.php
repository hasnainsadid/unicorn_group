<?php

namespace App\Models;

use Database\Factories\CareerFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Career extends Model
{
    /** @use HasFactory<CareerFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'employment_type',
        'location',
        'deadline',
        'summary',
        'responsibilities',
        'requirements',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function scopeOpen(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where(function (Builder $query): void {
                $query->whereNull('deadline')->orWhereDate('deadline', '>=', today());
            })
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}
