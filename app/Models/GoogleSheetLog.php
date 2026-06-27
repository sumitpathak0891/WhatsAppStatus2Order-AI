<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class GoogleSheetLog extends Model
{
    protected $fillable = [
        'user_id', 'sheet_name', 'row_id', 'action',
        'data', 'status', 'error_message', 'synced_at',
    ];

    protected function casts(): array
    {
        return [
            'data' => 'array',
            'synced_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
