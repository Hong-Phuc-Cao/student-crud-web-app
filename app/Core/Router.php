<?php
declare(strict_types=1);

namespace StudentCRUDApp\Src\Core;

use PDO;

class Router
{
    private array $routes = [];
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function get(string $path, array $handler): void
    {
        $this->routes['GET'][$path] = $handler;
    }

    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][$path] = $handler;
    }

    public function dispatch(string $uri, string $method): void
    {
        $routesForMethod = $this->routes[$method] ?? [];

        foreach ($routesForMethod as $path => $handler) {
            // very simple match (no {id} support in this minimal example)
            if ($path === $uri) {
                [$controllerClass, $action] = $handler;

                $controller = new $controllerClass($this->db);
                $controller->$action();
                return;
            }
        }

        http_response_code(404);
        echo '404 Not Found';
    }
}
