<?php

namespace App\Repositories\Contracts;

interface SettingRepositoryInterface
{
    public function get(int $userId, string $group, string $key, mixed $default = null): mixed;

    public function set(int $userId, string $group, string $key, mixed $value, array $options = []): void;

    public function getGroup(int $userId, string $group): array;

    public function setGroup(int $userId, string $group, array $data): void;

    public function forget(int $userId, string $group, string $key): void;

    public function flushGroup(int $userId, string $group): void;
}
