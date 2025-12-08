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

    // GET /classes
    public function index(): void
    {
        $classes = $this->classModel->getAllClasses();

        $this->render('classes/index', [
            'title'   => 'Danh sách lớp',
            'classes' => $classes,
        ]);
    }

    // GET /classes/create
    public function create(): void
    {
        // For dropdowns in the form
        $courses = $this->courseModel->getAllCourses();
        $majors  = $this->majorModel->getAllMajors();

        $this->render('classes/create', [
            'title'   => 'Thêm lớp',
            'courses' => $courses,
            'majors'  => $majors,
        ]);
    }

    // POST /classes
    public function store(): void
    {
        $data = [
            'class_code' => trim($_POST['class_code'] ?? ''),
            'course_id'  => (int)($_POST['course_id'] ?? 0),
            'major_id'   => (int)($_POST['major_id'] ?? 0),
        ];

        // Basic validation
        if ($data['class_code'] === '' || $data['course_id'] <= 0 || $data['major_id'] <= 0) {
            // TODO: flash error message
            header('Location: /classes/create');
            exit;
        }

        $this->classModel->createClass($data);

        header('Location: /classes');
        exit;
    }

    // GET /classes/{id}/edit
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

    // POST /classes/{id}/update
    public function update(int $id): void
    {
        $data = [
            'class_code' => trim($_POST['class_code'] ?? ''),
            'course_id'  => (int)($_POST['course_id'] ?? 0),
            'major_id'   => (int)($_POST['major_id'] ?? 0),
        ];

        $this->classModel->updateClass($id, $data);

        header('Location: /classes');
        exit;
    }

    // POST /classes/{id}/delete
    public function delete(int $id): void
    {
        $this->classModel->deleteClass($id);

        header('Location: /classes');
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
