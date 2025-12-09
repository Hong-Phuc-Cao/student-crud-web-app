<?php
declare(strict_types=1);

namespace StudentCRUDApp\Src\Core;

use PDO;
use PDOException;

class Auth
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
        Session::start();
    }

    public function attempt(string $email, string $password): bool
    {
        $sql = "SELECT 
                    student_id,
                    student_code,
                    student_name,
                    student_email,
                    student_role,
                    student_password
                FROM students
                WHERE student_email = :email
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':email' => $email]);
        $student = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$student) {
            return false;
        }

        if (!password_verify($password, $student['student_password'])) {
            return false;
        }

        Session::put('user', [
            'id'          => (int) $student['student_id'],
            'code'        => $student['student_code'],
            'name'        => $student['student_name'],
            'email'       => $student['student_email'],
            'role'        => $student['student_role'] ?? 'student',
        ]);

        return true;
    }

    public function register(
        string $code,
        string $name,
        string $email,
        ?string $phone,
        ?string $avatarData,
        string $password,
        int $classId,
        string $role = 'student'
    ): bool {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO students(
                    student_code,
                    student_name,
                    student_email,
                    student_phone,
                    student_avatar,
                    student_role,
                    student_password,
                    class_id
                ) VALUES (
                    :code,
                    :name,
                    :email,
                    :phone,
                    :avatar,
                    :role,
                    :password,
                    :class_id
                )";

        $stmt = $this->db->prepare($sql);

        try {
            // bind theo tên để đảm bảo đúng kiểu
            $stmt->bindValue(':code',     $code);
            $stmt->bindValue(':name',     $name);
            $stmt->bindValue(':email',    $email);
            $stmt->bindValue(':phone',    $phone);
            $stmt->bindValue(':role',     $role);
            $stmt->bindValue(':password', $hash);
            $stmt->bindValue(':class_id', $classId, PDO::PARAM_INT);

            if ($avatarData !== null) {
                // BYTEA
                $stmt->bindValue(':avatar', $avatarData, PDO::PARAM_LOB);
            } else {
                $stmt->bindValue(':avatar', null, PDO::PARAM_NULL);
            }

            return $stmt->execute();
        } catch (PDOException $e) {
            return false;
        }
    }

    public function user(): ?array
    {
        return Session::get('user');
    }

    public function check(): bool
    {
        return $this->user() !== null;
    }

    public function logout(): void
    {
        Session::forget('user');
        Session::destroy();
    }

    public function canAccessStudent(int $studentId): bool
    {
        $user = $this->user();
        if (!$user) {
            return false;
        }

        if (($user['role'] ?? 'student') == 'admin') {
            return true;
        }

        return $user['id'] == $studentId;
    }
}
