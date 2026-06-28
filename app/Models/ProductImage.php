<?php

namespace App\Models;

use App\Services\UploadService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductImage extends Model
{
    protected $fillable = [
        'product_id', 'path', 'thumbnail_path', 'original_name',
        'mime_type', 'size', 'is_primary', 'sort_order',
    ];

    protected function casts(): array
    {
        return ['is_primary' => 'boolean'];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function getUrlAttribute(): string
    {
        return app(UploadService::class)->imageUrl($this->path);
    }

    public function getThumbnailUrlAttribute(): string
    {
        return app(UploadService::class)->imageUrl($this->thumbnail_path ?: $this->path);
    }
}
