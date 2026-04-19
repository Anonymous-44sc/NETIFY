<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Carbon\Carbon;

class Article extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'content',
        'image',
        'promo_code',
        'promo_discount_percent',
        'promo_max_uses',
        'is_active',
        'is_featured',
        'status',
        'publish_from',
        'publish_to',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_featured' => 'boolean',
        'publish_from' => 'date',
        'publish_to' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }
        });

        static::updating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->title);
            }
        });
    }

    /**
     * Get the computed status based on publish dates.
     * - Before publish_from: coming_soon
     * - Between publish_from and publish_to: published
     * - After publish_to: draft (private)
     */
    public function getComputedStatusAttribute(): string
    {
        $now = Carbon::today();

        if ($this->publish_from && $now->lt($this->publish_from)) {
            return 'coming_soon';
        }

        if ($this->publish_from && $this->publish_to) {
            if ($now->gte($this->publish_from) && $now->lte($this->publish_to)) {
                return 'published';
            }
        }

        if ($this->publish_to && $now->gt($this->publish_to)) {
            return 'draft'; // expired = private
        }

        // Fallback to stored status if no dates set
        return $this->status ?? 'draft';
    }

    /**
     * Check if article is currently accessible (published).
     */
    public function isAccessible(): bool
    {
        return $this->computed_status === 'published' && $this->is_active;
    }

    // Removed package() relation

    public function scopeIsFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeComingSoon($query)
    {
        return $query->where('status', 'coming_soon');
    }
}
