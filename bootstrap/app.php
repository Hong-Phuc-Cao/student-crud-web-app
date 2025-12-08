<?php
declare(strict_types=1);

use StudentCRUDApp\Src\Core\Router;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$pdo = require __DIR__ . '/../config/database.php';

$router = new Router($pdo);

require __DIR__ . '/../config/routes.php';

return [
    'db'     => $pdo,
    'router' => $router,
];
