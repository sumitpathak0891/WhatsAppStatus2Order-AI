<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WhatsAppLog extends Model
{
    protected $table = 'whatsapp_logs';
    protected $fillable = [
        'user_id','order_id','recipient_phone','recipient_name',
        'recipient_type','message_body','status','provider','response',
    ];
    protected function casts(): array { return ['response' => 'array']; }
    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function order(): BelongsTo { return $this->belongsTo(Order::class); }
}
