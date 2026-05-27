<?php

declare(strict_types=1);

namespace App\Core;

final class Cache
{
    /** @var array<string, array{value:mixed, expires_at:int|null}> */
    private array $store = [];

    public function put(string $key, mixed $value, ?int $ttlSeconds = null): void
    {
        $this->store[$key] = [
            'value' => $value,
            'expires_at' => $this->resolveExpiry($ttlSeconds),
        ];
    }

    public function has(string $key): bool
    {
        if (!array_key_exists($key, $this->store)) {
            return false;
        }

        if ($this->isExpired($this->store[$key]['expires_at'])) {
            unset($this->store[$key]);
            return false;
        }

        return true;
    }

    public function get(string $key, mixed $default = null): mixed
    {
        return $this->has($key) ? $this->store[$key]['value'] : $default;
    }

    public function forget(string $key): void
    {
        unset($this->store[$key]);
    }

    public function clear(): void
    {
        $this->store = [];
    }

    private function resolveExpiry(?int $ttlSeconds): ?int
    {
        if ($ttlSeconds === null) {
            return null;
        }

        if ($ttlSeconds <= 0) {
            return time() - 1;
        }

        return time() + $ttlSeconds;
    }

    private function isExpired(?int $expiresAt): bool
    {
        return $expiresAt !== null && $expiresAt <= time();
    }
}
