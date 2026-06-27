<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Crypt;

class Setting extends Model
{
    protected $fillable = [
        'user_id', 'group', 'key', 'value', 'type', 'description', 'is_encrypted',
    ];

    protected function casts(): array
    {
        return ['is_encrypted' => 'boolean'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getDecryptedValueAttribute(): mixed
    {
        if ($this->is_encrypted && $this->value) {
            try {
                $raw = Crypt::decryptString($this->value);
            } catch (\Exception) {
                $raw = $this->value;
            }
        } else {
            $raw = $this->value;
        }

        return match ($this->type) {
            'boolean' => filter_var($raw, FILTER_VALIDATE_BOOLEAN),
            'integer' => (int) $raw,
            'json'    => json_decode($raw, true),
            default   => $raw,
        };
    }

    public function getMaskedValueAttribute(): string
    {
        if (! $this->is_encrypted || ! $this->value) {
            return $this->value ?? '';
        }

        try {
            $raw = Crypt::decryptString($this->value);
        } catch (\Exception) {
            $raw = $this->value;
        }

        if (strlen($raw) <= 8) {
            return str_repeat('*', strlen($raw));
        }

        return substr($raw, 0, 6) . str_repeat('*', 20) . substr($raw, -4);
    }
}
