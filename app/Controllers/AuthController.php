<?php
declare(strict_types=1);

namespace StudentCRUDApp\Src\Controllers;

use StudentCRUDApp\Src\Core\Auth;
use StudentCRUDApp\Src\Core\Csrf;
use StudentCRUDApp\Src\Core\Security;
use StudentCRUDApp\Src\Core\Session;
use PDO;

class AuthController
{
    private Auth $auth;
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db   = $db;
        $this->auth = new Auth($db);
    }

    public function showLoginForm(): void
    {
        require __DIR__ . '/../Views/auth/login.php';
    }

    public function login(): void
    {
        if ($_SERVER['REQUEST_METHOD'] != 'POST') {
            http_response_code(405);
            return;
        }

        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
            http_response_code(400);
            die('Invalid CSRF token');
        }

        $data = Security::sanitizeArray($_POST);
        $email    = $data['student_email'] ?? '';
        $password = $data['student_password'] ?? '';

        if ($this->auth->attempt($email, $password)) {
            Session::flash('success', 'Đăng nhập thành công');
            header('Location: /students');
            exit;
        }

        Session::flash('error', 'Email hoặc mật khẩu không đúng');
        header('Location: /login');
        exit;
    }

    public function showRegisterForm(): void
    {
        if ($this->auth->check()) {
            header('Location: /students');
            exit;
        }

        $stmt = $this->db->query(
            "SELECT class_id, class_code 
             FROM classes 
             ORDER BY class_code"
        );
        $classes = $stmt->fetchAll(PDO::FETCH_ASSOC);

        require __DIR__ . '/../Views/auth/register.php';
    }

    /** Xử lý register */
    public function register(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            return;
        }

        if (!Csrf::verify($_POST['_csrf'] ?? null)) {
            http_response_code(400);
            die('Invalid CSRF token');
        }

        // INPUT VALIDATION + SANITIZE
        $data = Security::sanitizeArray($_POST);

        $code     = $data['student_code'] ?? '';
        $name     = $data['student_name'] ?? '';
        $email    = $data['student_email'] ?? '';
        $phone    = $data['student_phone'] ?? null;
        $classId  = isset($data['class_id']) ? (int)$data['class_id'] : 0;
        $password = $data['student_password'] ?? '';
        $passwordConfirm = $data['student_password_confirm'] ?? '';

        // validate cơ bản
        if ($password == '' || $password !== $passwordConfirm) {
            Session::flash('error', 'Mật khẩu không hợp lệ hoặc không khớp');
            header('Location: /register');
            exit;
        }

        if ($classId <= 0) {
            Session::flash('error', 'Vui lòng chọn lớp');
            header('Location: /register');
            exit;
        }
        $avatarData = null;
        if (isset($_FILES['student_avatar']) &&
            $_FILES['student_avatar']['error'] == UPLOAD_ERR_OK) {

            // kiểm tra kích thước, mime-type nếu muốn chặt chẽ hơn
            $tmpPath = $_FILES['student_avatar']['tmp_name'];
            $avatarData = file_get_contents($tmpPath);
        }

        // gọi Auth::register để ghi vào DB
        $ok = $this->auth->register(
            $code,
            $name,
            $email,
            $phone,
            $avatarData,
            $password,
            $classId,
            'student'
        );

        if (!$ok) {
            Session::flash(
                'error',
                'Không thể tạo tài khoản (có thể trùng mã SV / email / số điện thoại)'
            );
            header('Location: /register');
            exit;
        }

        Session::flash('success', 'Đăng ký thành công, hãy đăng nhập');
        header('Location: /login');
        exit;
    }

    /** Đăng xuất */
    public function logout(): void
    {
        $this->auth->logout();
        header('Location: /login');
        exit;
    }
}
