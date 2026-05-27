<?php

declare(strict_types=1);

namespace App\Core;

final class Request
{
    public function __construct(
        public readonly string $method,
        public readonly string $path,
        public readonly array $query,
        public readonly array $headers,
        public readonly array $body,
        public readonly array $server,
    ) {
    }

    public static function capture(): self
    {
        $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
        $method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
        $rawBody = file_get_contents('php://input') ?: '';
        $body = json_decode($rawBody, true);

        return new self(
            $method,
            $path,
            $_GET,
            function_exists('getallheaders') ? getallheaders() : [],
            is_array($body) ? $body : $_POST,
            $_SERVER,
        );
    }
}
