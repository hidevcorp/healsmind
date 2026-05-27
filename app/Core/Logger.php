<?php

declare(strict_types=1);

namespace App\Core;

final class Logger
{
    public function info(string $message, array $context = []): void
    {
        error_log('[INFO] ' . $message . ' ' . json_encode($context));
    }
}
