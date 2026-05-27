<?php

declare(strict_types=1);

namespace App\Core;

final class Response
{
    public function json(mixed $data, int $status = 200, ?string $message = 'OK', ?array $errors = null, array $meta = []): never
    {
        http_response_code($status);
        header('Content-Type: application/json');

        echo json_encode([
            'success' => $status < 400,
            'message' => $message,
            'data' => $data,
            'errors' => $errors,
            'meta' => $meta,
        ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        exit;
    }
}
