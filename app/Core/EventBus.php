<?php

declare(strict_types=1);

namespace App\Core;

final class EventBus
{
    /** @var array<string, callable[]> */
    private array $listeners = [];

    public function subscribe(string $event, callable $listener): void { $this->listeners[$event][] = $listener; }

    public function publish(string $event, array $payload = []): void
    {
        foreach ($this->listeners[$event] ?? [] as $listener) {
            $listener($payload);
        }
    }
}
