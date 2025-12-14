<?php
declare(strict_types=1);

namespace StudentCRUDApp\Src\Controllers;

use PDO;
use StudentCRUDApp\Src\Models\Course;

class CourseController
{
    private Course $courseModel;

    public function __construct(PDO $db)
    {
        $this->courseModel = new Course($db);
    }

    public function index(): void
    {
        $courses = $this->courseModel->getAllCourses();

        $this->render('courses/index', [
            'title'    =>'Danh sách khóa',
            'courses' => $courses,
        ]);
    }
    //  create() is for showing the create page only, store() is for INSERT into DB
    public function create(): void
    {
        $this->render('courses/create', [
            'title' => 'Thêm khóa',
        ]);
    }

    // POST /courses
    public function store(): void
    {
        $data = [
            'course_code' => trim($_POST['course_code'] ?? ''),
            'course_name' => trim($_POST['course_name'] ?? ''),
        ];

        if ($data['course_code'] === '' || $data['course_code'] === '') {
            header('Location: /courses/create');
            exit;
        }

        if ($this->courseModel->existsByCourseCode($data['course_code'])) {
            $_SESSION['error'] = 'Mã khóa đã tồn tại';
            header('Location: /courses/create');
            exit;
        }

        $this->courseModel->createCourse($data);

        header('Location: /courses');
        exit;
    }

    public function edit(int $id): void
    {
        $course = $this->courseModel->getCourseById($id);

        if (!$course) {
            http_response_code(404);
            echo 'Course not found';
            return;
        }

        $this->render('courses/edit', [
            'title'   => 'Edit Course',
            'course' => $course,
        ]);
    }

    public function update(int $id): void
    {
        $data = [
            'course_code' => trim($_POST['course_code'] ?? ''),
            'course_name' => trim($_POST['course_name'] ?? ''),
        ];

        if ($this->courseModel->existsCourseCodeExceptId($data['course_code'], $id)) {
            $_SESSION['error'] = 'Mã khóa đã tồn tại';
            header("Location: /courses/{$id}/edit");
            exit;
        }    

        $this->courseModel->updateCourse($id, $data);

        header('Location: /courses');
        exit;
    }

    public function delete(int $id): void
    {
        $this->courseModel->deleteCourse($id);

        header('Location: /courses');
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
