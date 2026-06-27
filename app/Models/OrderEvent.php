<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderEvent extends Model
{
    protected $table = 'order_events';
    protected $fillable = ['order_id','event_type','title','description','metadata','status'];
    protected function casts(): array { return ['metadata' => 'array']; }
    public function order(): BelongsTo { return $this->belongsTo(Order::class); }

    public function getIconAttribute(): string
    {
        return match($this->event_type) {
            'order_created'       => 'bi-cart-check-fill text-success',
            'broker_notified'     => 'bi-whatsapp text-success',
            'vendor_notified'     => 'bi-shop text-info',
            'customer_notified'   => 'bi-person-check-fill text-primary',
            'tracking_generated'  => 'bi-truck text-warning',
            'sheets_updated'      => 'bi-table text-success',
            'n8n_triggered'       => 'bi-diagram-3-fill text-purple',
            default               => 'bi-circle-fill text-secondary',
        };
    }
}
