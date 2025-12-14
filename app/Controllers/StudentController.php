<?php
declare(strict_types=1);

namespace StudentCRUDApp\Src\Controllers;

use PDO;
use StudentCRUDApp\Src\Models\Student;
use StudentCRUDApp\Src\Models\ClassModel;

class StudentController
{
    private Student $studentModel;
    private ClassModel $classModel;

    public function __construct(PDO $db)
    {
        $this->studentModel = new Student($db);
        $this->classModel = new ClassModel($db);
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
        $classes = $this->classModel->getAllClasses();

        $this->render('students/create', [
            'title' => 'Thêm sinh viên',
            'classes' =>  $classes
        ]);
    }

    public function store(): void
    {
        $avatarData = null;

        if (!empty($_FILES['student_avatar']['tmp_name']) && is_uploaded_file($_FILES['student_avatar']['tmp_name'])) {
            $avatarData = file_get_contents($_FILES['student_avatar']['tmp_name']);
            error_log("Avatar size: " . strlen($avatarData));
        } else {
            error_log("No file uploaded OR upload failed.");
        }

        $data = [
            'student_code' => trim($_POST['student_code'] ?? ''),
            'student_name' => trim($_POST['student_name'] ?? ''),
            'student_email' => trim($_POST['student_email'] ?? ''),
            'student_phone' => trim($_POST['student_phone'] ?? ''),
            'student_avatar' => $avatarData,
            'class_id'     => (int)($_POST['class_id'] ?? 0),
        ];

        if ($data['student_code'] == '' || $data['student_name'] === '') {
            header('Location: /students/create');
            exit;
        }

        $errors = [];

        if ($this->studentModel->existsByStudentCode($data['student_code'])) {
            $errors[] = 'MSSV đã tồn tại';
        }

        if ($this->studentModel->existsByStudentEmail($data['student_email'])) {
            $errors[] = 'Email đã tồn tại';
        }

        if ($this->studentModel->existsByStudentPhone($data['student_phone'])) {
            $errors[] = 'SDT đã tồn tại';
        }

        if (!empty($errors)) {
            // Join multiple errors into ONE string
            $_SESSION['error'] = implode('. ', $errors);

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
        $classes = $this->classModel->getAllClasses();
        if (!$student) {
            http_response_code(404);
            echo 'Student not found';
            return;
        }

        $this->render('students/edit', [
            'title'   => 'Sửa thông tin sinh viên',
            'student' => $student,
            'classes' =>  $classes

        ]);
    }

    public function update(int $id): void
    {
        $data = [
            'student_code' => trim($_POST['student_code'] ?? ''),
            'student_name' => trim($_POST['student_name'] ?? ''),
            'student_email'=> trim($_POST['student_email'] ?? ''),
            'student_phone'=> trim($_POST['student_phone'] ?? ''),
            'class_id'     => (int)($_POST['class_id'] ?? 0),
        ];

        if (!empty($_FILES['student_avatar']['tmp_name']) && is_uploaded_file($_FILES['student_avatar']['tmp_name'])) {
            $avatarData = file_get_contents($_FILES['student_avatar']['tmp_name']);
            if ($avatarData !== false && strlen($avatarData) > 0) {
                $data['student_avatar'] = $avatarData;
            }
        }
        $errors = [];

        if ($this->studentModel->existsStudentCodeExceptId($data['student_code'], $id)) {
            $errors[] = 'MSSV đã tồn tại';
        }

        if ($this->studentModel->existsStudentEmailExceptId($data['student_email'], $id)) {
            $errors[] = 'Email đã tồn tại';
        }

        if ($this->studentModel->existsStudentPhoneExceptId($data['student_phone'], $id)) {
            $errors[] = 'SDT đã tồn tại';
        }

        if (!empty($errors)) {
            $_SESSION['error'] = implode('. ', $errors);

            header("Location: /students/{$id}/edit");
            exit;
        }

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
