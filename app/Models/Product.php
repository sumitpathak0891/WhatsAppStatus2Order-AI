<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    const CATEGORIES = [
        'Sarees',
        'Kurtis & Salwar Suits',
        'Lehengas & Ethnic Wear',
        'Jewellery',
        'Bangles & Accessories',
        'Footwear',
        'Cosmetics & Makeup',
        'Skincare & Beauty',
        'Kitchen & Cookware',
        'Home Decor',
        'Kids & Baby',
        'Electronics & Gadgets',
        'Food & Snacks',
        'Health & Wellness',
        'Bags & Purses',
        'Watches & Accessories',
        'Furniture',
        'Books & Stationery',
        'Others',
    ];

    protected $fillable = [
        'user_id', 'dealer_id', 'name', 'slug', 'category', 'description',
        'ai_description', 'seo_description', 'ai_tags', 'ai_faqs',
        'price', 'compare_price', 'ai_suggested_price', 'cost_price', 'stock', 'sku',
        'brand', 'color', 'size', 'material', 'weight',
        'status', 'public_token', 'whatsapp_link', 'views',
        'share_count', 'whatsapp_click_count',
    ];

    protected function casts(): array
    {
        return [
            'ai_tags'              => 'array',
            'ai_faqs'              => 'array',
            'price'                => 'decimal:2',
            'compare_price'        => 'decimal:2',
            'ai_suggested_price'   => 'decimal:2',
            'cost_price'           => 'decimal:2',
        ];
    }

    // ── Relationships ─────────────────────────────────────────────────────────

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function dealer(): BelongsTo
    {
        return $this->belongsTo(Dealer::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('sort_order');
    }

    public function primaryImage(): HasOne
    {
        return $this->hasOne(ProductImage::class)->where('is_primary', true);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    // ── Scopes ────────────────────────────────────────────────────────────────

    public function scopeForUser(Builder $query, ?int $userId = null): Builder
    {
        return $query->where('user_id', $userId ?? auth()->id());
    }

    // ── Accessors ─────────────────────────────────────────────────────────────

    public function getPublicUrlAttribute(): string
    {
        return route('product.show', $this->public_token ?? $this->slug);
    }

    public function getShareUrlAttribute(): string
    {
        return route('products.share', $this->id);
    }

    public function getDiscountPercentAttribute(): ?int
    {
        if ($this->compare_price && $this->compare_price > $this->price) {
            return (int) round((($this->compare_price - $this->price) / $this->compare_price) * 100);
        }
        return null;
    }

    public function getWhatsAppBuyLinkAttribute(): string
    {
        return $this->whatsapp_link ?? '';
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'active'       => '<span class="badge bg-success">Active</span>',
            'draft'        => '<span class="badge bg-secondary">Draft</span>',
            'inactive'     => '<span class="badge bg-warning text-dark">Inactive</span>',
            'out_of_stock' => '<span class="badge bg-danger">Out of Stock</span>',
            default        => '<span class="badge bg-light text-dark">' . e($this->status) . '</span>',
        };
    }

    public function getStockBadgeAttribute(): string
    {
        if ($this->stock <= 0) {
            return '<span class="badge bg-danger">0</span>';
        }
        if ($this->stock <= 5) {
            return '<span class="badge bg-warning text-dark">' . $this->stock . '</span>';
        }
        return '<span class="badge bg-success">' . $this->stock . '</span>';
    }
}
