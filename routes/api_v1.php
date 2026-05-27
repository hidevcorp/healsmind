<?php

use App\Core\Request;
use App\Core\Response;
use App\Core\Router;

return static function (Router $router): void {
    $router->get('/health', static fn (Request $request, Response $response) => $response->json([
        'service' => 'healsmind-api',
        'status' => 'up',
        'timestamp' => gmdate(DATE_ATOM),
    ]));

    $router->post('/login', static function (Request $request, Response $response) {
        $response->json(['token' => 'replace-with-real-jwt'], 200, 'Login initiated');
    });
};
