<?php

namespace App\Models;

use App\Traits\AutoSortOrderById;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Slider extends Model
{
    use HasFactory, AutoSortOrderById;

    protected $fillable = [
        'theme',
        'tag',
        'title_line1',
        'title_line2',
        'title_line3',
        'subtitle',
        'description',
        'cta_text',
        'cta_url',
        'cta2_text',
        'cta2_url',
        'badge_text',
        'tags_json',
        'image',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'tags_json' => 'array',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope only active slides.
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope slides belonging to a specific theme or global ('all').
     */
    public function scopeForTheme(Builder $query, string $theme): Builder
    {
        return $query->whereIn('theme', [$theme, 'all']);
    }

    /**
     * Resolve absolute display URL for the slide image.
     */
    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null;
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        return asset(ltrim($this->image, '/'));
    }
}
