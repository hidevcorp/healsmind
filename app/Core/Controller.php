<?php

declare(strict_types=1);

namespace App\Core;

abstract class Controller
{
    protected function ok(Response $response, mixed $data = [], string $message = 'OK', array $meta = []): never
    {
        $response->json($data, 200, $message, null, $meta);
    }
}
