<?php

declare(strict_types=1);

namespace App\Core;

final class Router
{
    private array $routes = [];
    private array $middlewares = [];

    public function __construct(private readonly string $basePath = '')
    {
    }

    public function middleware(callable $middleware): void
    {
        $this->middlewares[] = $middleware;
    }

    public function add(string $method, string $path, callable $handler): void
    {
        $fullPath = rtrim($this->basePath . '/' . ltrim($path, '/'), '/');
        $this->routes[$method][$fullPath === '' ? '/' : $fullPath] = $handler;
    }

    public function get(string $path, callable $handler): void { $this->add('GET', $path, $handler); }
    public function post(string $path, callable $handler): void { $this->add('POST', $path, $handler); }

    public function group(string $prefix, callable $register): void
    {
        $group = new self($this->basePath . $prefix);
        $register($group);
        $this->routes = array_replace_recursive($this->routes, $group->routes);
    }

    public function dispatch(Request $request, Response $response): void
    {
        $handler = $this->routes[$request->method][$request->path] ?? null;

        if ($handler === null) {
            $response->json([], 404, 'Not Found');
        }

        $pipeline = array_reduce(
            array_reverse($this->middlewares),
            static fn (callable $next, callable $mw) => static fn (Request $req) => $mw($req, $next),
            static fn (Request $req) => $handler($req, $response),
        );

        $pipeline($request);
    }
}
