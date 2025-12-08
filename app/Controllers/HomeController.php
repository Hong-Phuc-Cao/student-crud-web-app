<?php
declare(strict_types=1);

namespace StudentCRUDApp\Src\Controllers;

use PDO;

class HomeController
{
    public function __construct(PDO $db)
    {
        // Not needed yet, but keep for consistency
    }

    public function index(): void
    {
        $title = "Dashboard";

        $content = "<p class='text-slate-700'>Welcome! Choose a section from the navigation bar.</p>";

        // render() is in StudentController only — so add a small render method here too
        $this->render("home/index", ["title" => $title]);
    }

    private function render(string $view, array $params = []): void
    {
        extract($params);

        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        $layout   = __DIR__ . '/../Views/layouts/main.php';

        ob_start();
        if (file_exists($viewFile)) require $viewFile;
        else echo "View not found: $viewFile";

        $content = ob_get_clean();

        require $layout;
    }
}
