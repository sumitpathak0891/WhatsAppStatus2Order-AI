<?php

namespace App\Services;

use App\Repositories\Contracts\SettingRepositoryInterface;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class SettingService
{
    public function __construct(
        private readonly SettingRepositoryInterface $repo
    ) {}

    public function get(string $group, string $key, mixed $default = null, ?int $userId = null): mixed
    {
        $uid = $userId ?? Auth::id();

        if (! $uid) {
            return $default;
        }

        return Cache::remember(
            "settings.{$uid}.{$group}.{$key}",
            now()->addMinutes(30),
            fn () => $this->repo->get($uid, $group, $key, $default)
        );
    }

    public function set(string $group, string $key, mixed $value, array $options = [], ?int $userId = null): void
    {
        $uid = $userId ?? Auth::id();
        $this->repo->set($uid, $group, $key, $value, $options);
        Cache::forget("settings.{$uid}.{$group}.{$key}");
        Cache::forget("settings.{$uid}.{$group}");
    }

    public function getGroup(string $group, ?int $userId = null): array
    {
        $uid = $userId ?? Auth::id();

        if (! $uid) {
            return [];
        }

        return Cache::remember(
            "settings.{$uid}.{$group}",
            now()->addMinutes(30),
            fn () => $this->repo->getGroup($uid, $group)
        );
    }

    public function saveGroup(string $group, array $data, ?int $userId = null): void
    {
        $uid = $userId ?? Auth::id();
        $this->repo->setGroup($uid, $group, $data);
        $this->flushGroupCache($group, $uid);
    }

    public function isEnabled(string $group, ?int $userId = null): bool
    {
        return (bool) $this->get($group, 'enabled', false, $userId);
    }

    public function flushGroupCache(string $group, ?int $userId = null): void
    {
        $uid = $userId ?? Auth::id();
        Cache::forget("settings.{$uid}.{$group}");
    }

    // ── Typed helpers ─────────────────────────────────────────────────────────

    public function getString(string $group, string $key, string $default = '', ?int $userId = null): string
    {
        return (string) $this->get($group, $key, $default, $userId);
    }

    public function getBool(string $group, string $key, bool $default = false, ?int $userId = null): bool
    {
        return filter_var($this->get($group, $key, $default, $userId), FILTER_VALIDATE_BOOLEAN);
    }
}
