<?php

declare(strict_types=1);

namespace App\Core;

final class Queue
{
    public function dispatch(string $job, array $payload = []): void
    {
        // Hook for Redis/SQS worker integration.
    }
}
