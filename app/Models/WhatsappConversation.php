<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsappConversation extends Model
{
    protected $fillable = [
        'user_id', 'product_id', 'order_id', 'customer_phone',
        'customer_whatsapp_id', 'stage', 'collected_data',
        'conversation_history', 'last_activity_at',
    ];

    protected function casts(): array
    {
        return [
            'collected_data' => 'array',
            'conversation_history' => 'array',
            'last_activity_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
