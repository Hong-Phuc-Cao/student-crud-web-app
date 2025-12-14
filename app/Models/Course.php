<?php
declare(strict_types=1);

namespace StudentCRUDApp\Src\Models;

use PDO;
use PDOException;

class Course
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAllCourses(): array
    {
        $sql = 'SELECT course_id, course_name, course_code
                FROM courses
                ORDER BY course_id DESC';

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll();
    }

    public function getCourseById(int $course_id): ?array
    {
        $sql = 'SELECT course_id, course_name, course_code
                FROM courses
                WHERE course_id = :course_id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['course_id' => $course_id]);

        $course = $stmt->fetch();

        return $course ?: null;
    }

    public function createCourse(array $data): int
    {
        $sql = 'INSERT INTO courses (course_code, course_name)
                VALUES (:course_code, :course_name)
                RETURNING course_id';

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            ':course_code' => $data['course_code'],
            ':course_name' => $data['course_name']
        ]);

        // PostgreSQL: dùng RETURNING course_id
        $newId = $stmt->fetchColumn();

        return (int) $newId;
    }

    public function updateCourse(int $course_id, array $data): bool
    {
        $sql = 'UPDATE courses
                SET course_code = :course_code,
                    course_name = :course_name
                WHERE course_id = :course_id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'course_code' => $data['course_code'],
            'course_name' => $data['course_name'],
            'course_id'   => $course_id
        ]);
    }

    public function deleteCourse(int $course_id): bool
    {
        $sql = 'DELETE FROM courses WHERE course_id = :course_id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['course_id' => $course_id]);
    }

    public function existsByCourseCode(string $courseCode): bool
    {
        $sql = "SELECT 1 FROM courses WHERE course_code = :code LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['code' => $courseCode]);

        return (bool) $stmt->fetchColumn();
    }
    
    /**
     * Check course_code exists, excluding current course
     */
    public function existsCourseCodeExceptId(string $courseCode, int $courseId): bool
    {
        $sql = "SELECT 1 FROM courses 
                WHERE course_code = :code AND course_id != :id 
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'code' => $courseCode,
            'id'   => $courseId
        ]);

        return (bool) $stmt->fetchColumn();
    }
    
}
