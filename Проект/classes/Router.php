<?php

class Router
{
    private array $getRoutes = [];
    private array $postRoutes = [];

    public function get(string $path, callable $handler): void
    {
        $this->getRoutes[$path] = $handler;
    }

    public function post(string $path, callable $handler): void
    {
        $this->postRoutes[$path] = $handler;
    }

    public function dispatch(string $uri, string $method): void
    {
        $path = parse_url($uri, PHP_URL_PATH) ?: '/';
        $routes = strtoupper($method) === 'POST' ? $this->postRoutes : $this->getRoutes;

        if (isset($routes[$path])) {
            call_user_func($routes[$path]);
            return;
        }

        http_response_code(404);
        echo '404 - Страница не найдена';
    }
}
