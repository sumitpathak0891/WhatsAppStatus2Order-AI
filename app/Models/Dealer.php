<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Dealer extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'name', 'phone', 'whatsapp_number', 'email',
        'address', 'city', 'state', 'pincode', 'gst_number', 'is_active',
        'bank_account_name', 'bank_account_number', 'bank_ifsc', 'bank_name', 'notes',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(DealerNotification::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }
}
