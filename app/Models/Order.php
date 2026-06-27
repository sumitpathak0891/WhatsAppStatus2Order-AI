<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_number', 'user_id', 'customer_id', 'dealer_id',
        'collection_id', 'tracking_number', 'customer_name', 'customer_phone',
        'subtotal', 'shipping_charge', 'discount', 'total',
        'payment_method', 'payment_status', 'status',
        'shipping_address', 'shipping_city', 'shipping_state',
        'shipping_pincode', 'shipping_landmark', 'source',
        'shiprocket_order_id', 'shiprocket_shipment_id', 'notes',
        'confirmed_at', 'shipped_at', 'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'subtotal' => 'decimal:2',
            'shipping_charge' => 'decimal:2',
            'discount' => 'decimal:2',
            'total' => 'decimal:2',
            'confirmed_at' => 'datetime',
            'shipped_at' => 'datetime',
            'delivered_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function dealer(): BelongsTo
    {
        return $this->belongsTo(Dealer::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function tracking(): HasOne
    {
        return $this->hasOne(Tracking::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function dealerNotifications(): HasMany
    {
        return $this->hasMany(DealerNotification::class);
    }

    public static function generateOrderNumber(): string
    {
        $seq = (static::withTrashed()->max('id') ?? 0) + 1;
        return 'WS' . date('y') . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    public function collection(): BelongsTo { return $this->belongsTo(ProductCollection::class); }
    public function events(): HasMany { return $this->hasMany(OrderEvent::class)->orderBy('created_at'); }

    public function getStatusBadgeAttribute(): string
    {
        return match($this->status) {
            'pending'          => 'warning',
            'confirmed'        => 'info',
            'processing'       => 'primary',
            'packed'           => 'secondary',
            'shipped'          => 'info',
            'out_for_delivery' => 'warning',
            'delivered'        => 'success',
            'cancelled'        => 'danger',
            'returned'         => 'dark',
            default            => 'secondary',
        };
    }
}
