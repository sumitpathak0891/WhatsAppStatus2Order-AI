<?php

namespace App\Repositories;

use App\Models\Setting;
use App\Repositories\Contracts\SettingRepositoryInterface;
use Illuminate\Support\Facades\Crypt;

class SettingRepository implements SettingRepositoryInterface
{
    public function get(int $userId, string $group, string $key, mixed $default = null): mixed
    {
        $setting = Setting::where('user_id', $userId)
            ->where('group', $group)
            ->where('key', $key)
            ->first();

        if (! $setting) {
            return $default;
        }

        return $setting->decrypted_value;
    }

    public function set(int $userId, string $group, string $key, mixed $value, array $options = []): void
    {
        $isEncrypted = $options['encrypted'] ?? false;
        $type        = $options['type'] ?? 'string';
        $description = $options['description'] ?? null;

        $stored = ($type === 'json') ? json_encode($value) : (string) $value;

        if ($isEncrypted && $stored !== '') {
            $stored = Crypt::encryptString($stored);
        }

        Setting::updateOrCreate(
            ['user_id' => $userId, 'group' => $group, 'key' => $key],
            [
                'value'        => $stored,
                'type'         => $type,
                'description'  => $description,
                'is_encrypted' => $isEncrypted,
            ]
        );
    }

    public function getGroup(int $userId, string $group): array
    {
        return Setting::where('user_id', $userId)
            ->where('group', $group)
            ->get()
            ->mapWithKeys(fn ($s) => [$s->key => $s->decrypted_value])
            ->toArray();
    }

    public function setGroup(int $userId, string $group, array $data): void
    {
        foreach ($data as $key => $options) {
            $this->set($userId, $group, $key, $options['value'], [
                'encrypted'   => $options['encrypted'] ?? false,
                'type'        => $options['type'] ?? 'string',
                'description' => $options['description'] ?? null,
            ]);
        }
    }

    public function forget(int $userId, string $group, string $key): void
    {
        Setting::where('user_id', $userId)
            ->where('group', $group)
            ->where('key', $key)
            ->delete();
    }

    public function flushGroup(int $userId, string $group): void
    {
        Setting::where('user_id', $userId)->where('group', $group)->delete();
    }
}
