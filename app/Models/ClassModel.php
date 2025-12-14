<?php
declare(strict_types=1);

namespace StudentCRUDApp\Src\Models;

use PDO;

class ClassModel
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAllClasses(): array
    {
        $sql = 'SELECT c.*, major_name, course_name
                FROM classes c
                JOIN majors m ON m.major_id = c.major_id
                JOIN courses cr ON cr.course_id = c.course_id
                ORDER BY class_id DESC';

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function getClassById(int $id): ?array
    {
        $sql = 'SELECT class_id, class_code, course_id, major_id
                FROM classes
                WHERE class_id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $class = $stmt->fetch();

        return $class ?: null;
    }

    public function createClass(array $data): int
    {
        $sql = 'INSERT INTO classes (class_code, course_id, major_id)
                VALUES (:class_code, :course_id, :major_id)
                RETURNING class_id';

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'class_code' => $data['class_code'],
            'course_id'  => $data['course_id'],
            'major_id'   => $data['major_id'],
        ]);

        $newId = $stmt->fetchColumn();

        return (int) $newId;
    }

    public function updateClass(int $id, array $data): bool
    {
        $sql = 'UPDATE classes
                SET class_code = :class_code,
                    course_id  = :course_id,
                    major_id   = :major_id
                WHERE class_id = :id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'class_code' => $data['class_code'],
            'course_id'  => $data['course_id'] ?? null,
            'major_id'   => $data['major_id'],
            'id'         => $id,
        ]);
    }

    public function deleteClass(int $id): bool
    {
        $sql = 'DELETE FROM classes WHERE class_id = :id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }

    public function existsByClassCode(string $classCode): bool
    {
        $sql = "SELECT 1 FROM classes WHERE class_code = :code LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['code' => $classCode]);

        return (bool) $stmt->fetchColumn();
    }

    public function existsClassCodeExceptId(string $classCode, int $classId): bool
    {
        $sql = "SELECT 1 FROM classes
                WHERE class_code = :code AND class_id != :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'code' => $classCode,
            'id'   => $classId
        ]);

        return (bool) $stmt->fetchColumn();
    }
}