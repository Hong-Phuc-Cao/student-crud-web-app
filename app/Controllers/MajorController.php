<?php
declare(strict_types=1);

namespace StudentCRUDApp\Src\Controllers;

use PDO;
use StudentCRUDApp\Src\Models\Major;

class MajorController
{
    private Major $majorModel;

    public function __construct(PDO $db)
    {
        $this->majorModel = new Major($db);
    }

    public function index(): void
    {
        $majors = $this->majorModel->getAllMajors();

        $this->render('majors/index', [
            'title'  => 'Danh sách ngành học',
            'majors' => $majors,
        ]);
    }


    public function create(): void
    {
        $this->render('majors/create', [
            'title' => 'Thêm ngành học',
        ]);
    }

    public function store(): void
    {
        $data = [
            'major_code' => trim($_POST['major_code'] ?? ''),
            'major_name' => trim($_POST['major_name'] ?? ''),
        ];

        if ($data['major_code'] === '' || $data['major_name'] === '') {
            // TODO: flash error message
            header('Location: /majors/create');
            exit;
        }
        if ($this->majorModel->existsByMajorCode($data['major_code'])) {
            $_SESSION['error'] = 'Ngành học đã tồn tại';
            header('Location: /majors/create');
            exit;
        }

        $this->majorModel->createMajor($data);

        header('Location: /majors');
        exit;
    }

    public function edit(int $id): void
    {
        $major = $this->majorModel->getMajorById($id);

        if (!$major) {
            http_response_code(404);
            echo 'Major not found';
            return;
        }

        $this->render('majors/edit', [
            'title' => 'Sửa thông tin ngành học',
            'major' => $major,
        ]);
    }

    // POST /majors/{id}/update
    public function update(int $id): void
    {
        $data = [
            'major_code' => trim($_POST['major_code'] ?? ''),
            'major_name' => trim($_POST['major_name'] ?? ''),
        ];
        if ($this->majorModel->existsMajorCodeExceptId($data['major_code'], $id)) {
            $_SESSION['error'] = 'Mã ngành đã tồn tại';
            header("Location: /majors/{$id}/edit");
            exit;
        } 
        $this->majorModel->updateMajor($id, $data);

        header('Location: /majors');
        exit;
    }

    // POST /majors/{id}/delete
    public function delete(int $id): void
    {
        $this->majorModel->deleteMajor($id);

        header('Location: /majors');
        exit;
    }

    /**
     * Simple render helper.
     * Looks for: app/Views/<view>.php
     * Wraps with: app/Views/layouts/main.php
     */
    private function render(string $view, array $params = []): void
    {
        extract($params);

        $viewFile = __DIR__ . '/../Views/' . $view . '.php';
        $layout   = __DIR__ . '/../Views/layouts/main.php';

        ob_start();
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            echo "View not found: " . $viewFile;
        }
        $content = ob_get_clean();

        require $layout;
    }
}
