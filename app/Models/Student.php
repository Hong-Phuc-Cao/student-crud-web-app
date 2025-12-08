<?php
declare(strict_types=1);

namespace StudentCRUDApp\Src\Models;

use PDO;

class Student
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAllStudents(): array
    {
        $sql = 'SELECT student_id, student_code, student_name, student_email, student_phone, class_id
                FROM students
                ORDER BY student_id DESC';

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function getStudentByCode(int $code): ?array
    {
        $sql = 'SELECT student_code, student_code, student_name, student_email, student_phone, class_id
                FROM students
                WHERE student_code = :code';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['code' => $code]);

        $student = $stmt->fetch();

        return $student ?: null;
    }

    public function createStudent(array $data): int
    {
        $sql = 'INSERT INTO students (student_code, student_name, student_email, student_phone, class_id)
                VALUES (:student_code, :student_name, :student_email, :student_phone, :class_id)
                RETURNING student_id';

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'student_code' => $data['student_code'],
            'student_name' => $data['student_name'],
            'student_email'        => $data['student_email'],
            'student_phone'        => $data['student_phone'],
            'class_id'     => $data['class_id']
        ]);

        // PostgreSQL: dùng RETURNING student_id
        $newId = $stmt->fetchColumn();

        return (int) $newId;
    }

    public function updateStudent(int $id, array $data): bool
    {
        $sql = 'UPDATE students
                SET student_code = :student_code,
                    student_name = :student_name,
                    student_email        = :student_email,
                    student_phone        = :student_phone,
                    class_id     = :class_id
                WHERE student_id = :id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'student_code' => $data['student_code'],
            'student_name' => $data['student_name'],
            'student_email'        => $data['student_email'],
            'student_phone'        => $data['student_phone'],
            'class_id'     => $data['class_id'],
            'id'           => $id,
        ]);
    }

    public function deleteStudent(int $id): bool
    {
        $sql = 'DELETE FROM students WHERE student_id = :id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }
}
