<?php

use App\Core\Request;
use App\Core\Response;
use App\Core\Router;

return static function (Router $router): void {
    $router->get('/', static fn (Request $request, Response $response) => $response->json([
        'name' => 'Healsmind',
        'mode' => 'api-first',
    ]));
};
