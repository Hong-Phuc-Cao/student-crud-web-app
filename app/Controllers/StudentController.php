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
        // var_dump(array_map(function($s){
        // return [
        //     'id' => $s['student_id'] ?? null,
        //     'has_avatar' => !empty($s['student_avatar']),
        //     'type' => gettype($s['student_avatar']),
        //     'mime' => $s['student_avatar_mime'] ?? null,
        // ];
        // }, $students));
        // exit;

        foreach ($students as $s) {
            var_dump($s['student_avatar']);
            echo "<hr>";
        }
        exit;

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

    // POST /students
    public function store(): void
{
    $avatarData = null;

    // --- KIỂM TRA FILE UPLOAD ---
    if (!empty($_FILES['student_avatar']['tmp_name']) && is_uploaded_file($_FILES['student_avatar']['tmp_name'])) {

        // Đọc file thành nhị phân
        $avatarData = file_get_contents($_FILES['student_avatar']['tmp_name']);

        // Debug 1: kích thước file
        error_log("Avatar size: " . strlen($avatarData));

        // Debug 2: 20 bytes đầu tiên dạng hex
        error_log("Avatar hex sample: " . bin2hex(substr($avatarData, 0, 20)));

        // Debug 3: MIME type (nếu có ext-fileinfo)
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime  = $finfo->buffer($avatarData);
        error_log("Avatar MIME: " . $mime);

        if (strlen($avatarData) === 0) {
            error_log("ERROR: avatarData is EMPTY!");
        }

    } else {
        error_log("No file uploaded OR upload failed.");
    }

    // Chuẩn bị dữ liệu INSERT vào DB
    $data = [
        'student_code' => trim($_POST['student_code'] ?? ''),
        'student_name' => trim($_POST['student_name'] ?? ''),
        'student_email' => trim($_POST['student_email'] ?? ''),
        'student_phone' => trim($_POST['student_phone'] ?? ''),
        'student_avatar' => $avatarData,       // ------------------> FIX ở đây
        'class_id'     => (int)($_POST['class_id'] ?? 0),
    ];

    // Debug toàn bộ payload
    error_log("Insert payload: " . print_r([
        'code' => $data['student_code'],
        'name' => $data['student_name'],
        'avatar_is_null' => $data['student_avatar'] === null,
        'avatar_length' => $data['student_avatar'] ? strlen($data['student_avatar']) : 0,
    ], true));

    // Validate đơn giản
    if ($data['student_code'] == '' || $data['student_name'] === '') {
        header('Location: /students/create');
        exit;
    }

    // Insert vào DB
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
