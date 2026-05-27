<?php

declare(strict_types=1);

use App\Core\Auth;
use App\Core\DB;
use App\Core\Request;
use App\Core\Response;
use App\Core\Router;

require_once dirname(__DIR__) . '/app/Core/bootstrap.php';

$config = require dirname(__DIR__) . '/config/app.php';
$dbConfig = require dirname(__DIR__) . '/config/db.php';

DB::init($dbConfig);

$router = new Router('/api/v1');
$router->group('/auth', require dirname(__DIR__) . '/routes/api_v1.php');
$router->group('', require dirname(__DIR__) . '/routes/web.php');

$request = Request::capture();
$response = new Response();

$auth = new Auth();
$router->middleware(fn (Request $req, callable $next) => $auth->handleCors($req, $next));

$router->dispatch($request, $response);
