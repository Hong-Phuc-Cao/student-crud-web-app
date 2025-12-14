<?php
declare(strict_types=1);

namespace StudentCRUDApp\Src\Controllers;

use PDO;
use StudentCRUDApp\Src\Models\ClassModel;
use StudentCRUDApp\Src\Models\Course;
use StudentCRUDApp\Src\Models\Major;

class ClassController
{
    private ClassModel $classModel;
    private Course $courseModel;
    private Major $majorModel;

    public function __construct(PDO $db)
    {
        $this->classModel  = new ClassModel($db);
        $this->courseModel = new Course($db);
        $this->majorModel  = new Major($db);
    }

    public function index(): void
    {
        $classes = $this->classModel->getAllClasses();

        $this->render('classes/index', [
            'title'   => 'Danh sách lớp',
            'classes' => $classes,
        ]);
    }

    public function create(): void
    {
        $courses = $this->courseModel->getAllCourses();
        $majors  = $this->majorModel->getAllMajors();

        $this->render('classes/create', [
            'title'   => 'Thêm lớp',
            'courses' => $courses,
            'majors'  => $majors,
        ]);
    }

    public function store(): void
    {
        $data = [
            'class_code' => trim($_POST['class_code'] ?? ''),
            'course_id'  => (int)($_POST['course_id'] ?? 0),
            'major_id'   => (int)($_POST['major_id'] ?? 0),
        ];

        if ($data['class_code'] == '' || $data['course_id'] <= 0 || $data['major_id'] <= 0) {
            header('Location: /classes/create');
            exit;
        }
        if ($this->classModel->existsByClassCode($data['class_code'])) {
            $_SESSION['error'] = 'Mã lớp đã tồn tại';
            header('Location: /classes/create');
            exit;
        }
        $this->classModel->createClass($data);

        header('Location: /classes');
        exit;
    }

    public function edit(int $id): void
    {
        $class = $this->classModel->getClassById($id);

        if (!$class) {
            http_response_code(404);
            echo 'Class not found';
            return;
        }

        $courses = $this->courseModel->getAllCourses();
        $majors  = $this->majorModel->getAllMajors();

        $this->render('classes/edit', [
            'title'   => 'Sửa thông tin lớp',
            'class'   => $class,
            'courses' => $courses,
            'majors'  => $majors,
        ]);
    }

    public function update(int $id): void
    {
        $data = [
            'class_code' => trim($_POST['class_code'] ?? ''),
            'course_id'  => (int)($_POST['course_id'] ?? 0),
            'major_id'   => (int)($_POST['major_id'] ?? 0),
        ];

        if ($this->classModel->existsClassCodeExceptId($data['class_code'], $id)) {
            $_SESSION['error'] = 'Mã lớp đã tồn tại';
            header("Location: /classes/{$id}/edit");
            exit;
        }

        $this->classModel->updateClass($id, $data);

        header('Location: /classes');
        exit;
    }

    public function delete(int $id): void
    {
        $this->classModel->deleteClass($id);

        header('Location: /classes');
        exit;
    }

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
