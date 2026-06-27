<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class ProductCollection extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'product_collections';

    protected $fillable = [
        'user_id','name','slug','public_token','description','banner','status','views','shares',
    ];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class, 'collection_items', 'collection_id', 'product_id')
                    ->withPivot('sort_order')
                    ->orderByPivot('sort_order')
                    ->withTimestamps();
    }

    public function getPublicUrlAttribute(): string
    {
        return route('collection.show', $this->slug);
    }

    public static function generateToken(): string
    {
        do { $token = Str::random(12); }
        while (static::where('public_token', $token)->exists());
        return $token;
    }

    public static function generateSlug(string $name): string
    {
        $slug = Str::slug($name);
        $count = static::where('slug', 'like', "$slug%")->count();
        return $count ? "$slug-$count" : $slug;
    }

    public function getStatusBadgeAttribute(): string
    {
        return $this->status === 'active'
            ? '<span class="badge bg-success">Active</span>'
            : '<span class="badge bg-secondary">Draft</span>';
    }
}
