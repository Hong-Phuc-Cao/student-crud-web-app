<?php
declare(strict_types=1);

namespace StudentCRUDApp\Src\Controllers;

use PDO;
use StudentCRUDApp\Src\Models\Student;

class StudentController
{
    private Student $studentModel;

    public function __construct(PDO $db)
    {
        $this->studentModel = new Student($db);
    }

    public function index(): void
    {
        $students = $this->studentModel->getAllStudents();

        $this->render('students/index', [
            'title'    => 'Danh sách sinh viên',
            'students' => $students,
        ]);
    }

    public function create(): void
    {
        $this->render('students/create', [
            'title' => 'Thêm sinh viên',
        ]);
    }

    // POST /students
    public function store(): void
    {
        $data = [
            'student_code' => trim($_POST['student_code'] ?? ''),
            'student_name' => trim($_POST['student_name'] ?? ''),
            'student_email'        => trim($_POST['student_email'] ?? ''),
            'student_phone'        => trim($_POST['student_phone'] ?? ''),
            'class_id'     => (int)($_POST['class_id'] ?? 0),
        ];

        if ($data['student_code'] === '' || $data['student_name'] === '') {
            header('Location: /students/create');
            exit;
        }

        $this->studentModel->createStudent($data);

        header('Location: /students');
        exit;
    }

    public function edit(int $id): void
    {
        $student = $this->studentModel->getStudentById($id);

        if (!$student) {
            http_response_code(404);
            echo 'Student not found';
            return;
        }

        $this->render('students/edit', [
            'title'   => 'Sửa thông tin sinh viên',
            'student' => $student,
        ]);
    }

    public function update(int $id): void
    {
        $data = [
            'student_code' => trim($_POST['student_code'] ?? ''),
            'student_name' => trim($_POST['student_name'] ?? ''),
            'student_email'        => trim($_POST['student_email'] ?? ''),
            'student_phone'        => trim($_POST['student_phone'] ?? ''),
            'class_id'     => (int)($_POST['class_id'] ?? 0),
        ];

        $this->studentModel->updateStudent($id, $data);

        header('Location: /students');
        exit;
    }

    public function delete(int $id): void
    {
        $this->studentModel->deleteStudent($id);

        header('Location: /students');
        exit;
    }

    /**
     * Simple render helper.
     * Looks for: src/Views/<view>.php
     * Wraps with: src/Views/layouts/main.php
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
