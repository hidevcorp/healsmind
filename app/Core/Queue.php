<?php

declare(strict_types=1);

namespace App\Core;

use RuntimeException;

final class Queue
{
    /** @var list<array{job:string,payload:array<string,mixed>,queued_at:string}> */
    private array $jobs = [];

    public function dispatch(string $job, array $payload = []): void
    {
        if ($job === '') {
            throw new RuntimeException('Queue job name must not be empty');
        }

        $this->jobs[] = [
            'job' => $job,
            'payload' => $payload,
            'queued_at' => gmdate(DATE_ATOM),
        ];
    }

    /** @return list<array{job:string,payload:array<string,mixed>,queued_at:string}> */
    public function drain(): array
    {
        $jobs = $this->jobs;
        $this->jobs = [];

        return $jobs;
    }

    public function size(): int
    {
        return count($this->jobs);
    }
}
