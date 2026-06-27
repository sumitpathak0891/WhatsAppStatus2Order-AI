<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tracking extends Model
{
    protected $table = 'tracking';

    protected $fillable = [
        'order_id', 'awb_code', 'courier_name', 'courier_company_id',
        'status', 'status_description', 'current_location',
        'estimated_delivery', 'tracking_history',
    ];

    protected function casts(): array
    {
        return [
            'tracking_history' => 'array',
            'estimated_delivery' => 'datetime',
        ];
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
