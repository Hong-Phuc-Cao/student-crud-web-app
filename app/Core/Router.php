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
        $this->routes['GET'][] = ['path' => $path, 'handler' => $handler];
    }

    public function post(string $path, array $handler): void
    {
        $this->routes['POST'][] = ['path' => $path, 'handler' => $handler];
    }

    public function dispatch(string $uri, string $method): void
    {
        $routes = $this->routes[$method] ?? [];

        foreach ($routes as $route) {
            $pattern = preg_replace('#\{([a-zA-Z_][a-zA-Z0-9_]*)\}#', '([0-9]+)', $route['path']);
            $pattern = '#^' . $pattern . '$#';

            if (preg_match($pattern, $uri, $matches)) {

                array_shift($matches); // remove full match
                
                $matches = array_map('intval', $matches);

                [$controllerClass, $action] = $route['handler'];

                $controller = new $controllerClass($this->db);

                $controller->$action(...$matches);
                return;
            }
        }

        http_response_code(404);
        echo '404 Not Found';
    }
}
