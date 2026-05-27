<?php

declare(strict_types=1);

namespace App\Core;

final class Cache
{
    private array $store = [];

    public function put(string $key, mixed $value): void { $this->store[$key] = $value; }
    public function get(string $key, mixed $default = null): mixed { return $this->store[$key] ?? $default; }
}
