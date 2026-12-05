<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tool extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'icon',
        'short_description',
        'meta_title',
        'meta_description',
        'primary_keyword',
        'secondary_keyword',
        'h1_title',
        'h2_subtitle',
        'aeo_paragraph',
        'conversion_steps',
        'faqs',
        'outbound_links',
        'featured_image',
        'featured_image_alt',
        'is_active',
        'sort_order',
        'usage_count',
    ];

    protected $casts = [
        'conversion_steps' => 'array',
        'faqs' => 'array',
        'outbound_links' => 'array',
        'is_active' => 'boolean',
    ];

    public function conversions(): HasMany
    {
        return $this->hasMany(ToolConversion::class);
    }

    /**
     * Get related tools in the same category for inbound internal linking.
     */
    public function relatedTools(int $limit = 4)
    {
        return self::where('category', $this->category)
            ->where('id', '!=', $this->id)
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->limit($limit)
            ->get();
    }
}
