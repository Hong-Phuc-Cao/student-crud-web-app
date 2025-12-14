<?php
declare(strict_types=1);

namespace StudentCRUDApp\Src\Models;

use PDO;
use PDOException;
use RuntimeException;

class Student
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;

        $this->db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $this->db->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
    }
    public function getAllStudents(): array
    {
        $sql = 'select s.*, c.class_code, cr.course_name, m.major_name
            from students s
            join classes c on s.class_id = c.class_id
            left join courses cr on c.course_id = cr.course_id
            left join majors m on c.major_id = m.major_id
            ORDER BY student_id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute();

        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        if (!$rows) {
            return [];
        }

        foreach ($rows as &$row) {
            if (isset($row['student_avatar']) && $row['student_avatar'] !== null && $row['student_avatar'] != '') {
                $binary = $row['student_avatar'];
                if (is_resource($binary)) {
                    $binary = stream_get_contents($binary);
                }

                if ($binary != false && $binary != null && $binary != '') {
                    $mime = $this->detectMime($binary);
                    $row['student_avatar_mime'] = $mime;
                    $row['student_avatar'] = base64_encode($binary);
                } else {
                    $row['student_avatar_mime'] = null;
                    $row['student_avatar'] = null;
                }
            } else {
                $row['student_avatar_mime'] = null;
                $row['student_avatar'] = null;
            }
        }
        unset($row);

        return $rows;
    }

    public function getStudentById(int $id): ?array
    {
        $sql = 'SELECT student_id, student_code, student_name, student_email, student_phone, class_id, student_avatar
                FROM students
                WHERE student_id = :id
                LIMIT 1';

        $stmt = $this->db->prepare($sql);
        $stmt->execute([':id' => $id]);

        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$row) {
            return null;
        }

        if (isset($row['student_avatar']) && $row['student_avatar'] !== null && $row['student_avatar'] !== '') {
            $binary = $row['student_avatar'];
            if (is_resource($binary)) {
                $binary = stream_get_contents($binary);
            }
            if ($binary !== false && $binary !== null && $binary !== '') {
                $mime = $this->detectMime($binary);
                $row['student_avatar_mime'] = $mime;
                $row['student_avatar'] = base64_encode($binary);
            } else {
                $row['student_avatar_mime'] = null;
                $row['student_avatar'] = null;
            }
        } else {
            $row['student_avatar_mime'] = null;
            $row['student_avatar'] = null;
        }

        return $row;
    }

public function createStudent(array $data): int
{
    $sql = 'INSERT INTO students (
                student_code, 
                student_name, 
                student_email, 
                student_phone, 
                student_avatar,
                class_id
            ) VALUES (
                :student_code, 
                :student_name, 
                :student_email, 
                :student_phone, 
                :student_avatar,
                :class_id
            ) RETURNING student_id';

    $stmt = $this->db->prepare($sql);

    $stmt->bindValue(':student_code', $data['student_code']);
    $stmt->bindValue(':student_name', $data['student_name']);
    $stmt->bindValue(':student_email', $data['student_email']);
    $stmt->bindValue(':student_phone', $data['student_phone']);
    $stmt->bindValue(':class_id', (int)$data['class_id'], PDO::PARAM_INT);

    if (!empty($data['student_avatar'])) {
        $stmt->bindValue(':student_avatar', $data['student_avatar'], PDO::PARAM_LOB);
    } else {
        $stmt->bindValue(':student_avatar', null, PDO::PARAM_NULL);
    }

    $stmt->execute();
    return (int)$stmt->fetchColumn();
}
public function updateStudent(int $id, array $data): bool
{
    if (array_key_exists('student_avatar', $data) && $data['student_avatar'] !== null) {

        $sql = 'UPDATE students SET 
                    student_code = :student_code,
                    student_name = :student_name,
                    student_email = :student_email,
                    student_phone = :student_phone,
                    student_avatar = :student_avatar,
                    class_id = :class_id
                WHERE student_id = :id';

        $stmt = $this->db->prepare($sql);

        $stmt->bindValue(':student_code', $data['student_code']);
        $stmt->bindValue(':student_name', $data['student_name']);
        $stmt->bindValue(':student_email', $data['student_email']);
        $stmt->bindValue(':student_phone', $data['student_phone']);
        $stmt->bindValue(':class_id', (int)$data['class_id'], PDO::PARAM_INT);
        $stmt->bindValue(':id', $id, PDO::PARAM_INT);

        $stmt->bindValue(':student_avatar', $data['student_avatar'], PDO::PARAM_LOB);

        return $stmt->execute();
    }

    $sql = 'UPDATE students SET 
                student_code = :student_code,
                student_name = :student_name,
                student_email = :student_email,
                student_phone = :student_phone,
                class_id = :class_id
            WHERE student_id = :id';

    $stmt = $this->db->prepare($sql);
    return $stmt->execute([
        ':student_code' => $data['student_code'],
        ':student_name' => $data['student_name'],
        ':student_email' => $data['student_email'],
        ':student_phone' => $data['student_phone'],
        ':class_id'     => (int)$data['class_id'],
        ':id'           => $id,
    ]);
}


    public function deleteStudent(int $id): bool
    {
        $sql = 'DELETE FROM students WHERE student_id = :id';
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    private function detectMime(string $binary): string
    {
        if (class_exists('finfo')) {
            try {
                $finfo = new \finfo(FILEINFO_MIME_TYPE);
                $detected = $finfo->buffer($binary);
                if ($detected) {
                    return $detected;
                }
            } catch (\Throwable $e) {
                // ignore và fallback
            }
        }

        if (function_exists('getimagesizefromstring')) {
            $info = @getimagesizefromstring($binary);
            if ($info && isset($info['mime'])) {
                return $info['mime'];
            }
        }
        return 'application/octet-stream';
    }

    public function existsByStudentCode(string $studentCode): bool
    {
        $sql = "SELECT 1 FROM students WHERE student_code = :code LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['code' => $studentCode]);

        return (bool) $stmt->fetchColumn();
    }

    public function existsByStudentEmail(string $email): bool
    {
        $sql = "SELECT 1 FROM students WHERE student_email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['email' => $email]);

        return (bool) $stmt->fetchColumn();
    }

    public function existsByStudentPhone(string $phone): bool
    {
        $sql = "SELECT 1 FROM students WHERE student_phone = :phone LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['phone' => $phone]);

        return (bool) $stmt->fetchColumn();
    }
    // Functs for UPDATE
    // The below functs check if the user put a new UNIQUE attribute that has already exist

    public function existsStudentCodeExceptId(string $code, int $id): bool
    {
        $sql = "SELECT 1 FROM students 
                WHERE student_code = :code AND student_id != :id 
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'code' => $code,
            'id'   => $id
        ]);

        return (bool) $stmt->fetchColumn();
    }

    public function existsStudentEmailExceptId(string $email, int $id): bool
    {
        $sql = "SELECT 1 FROM students 
                WHERE student_email = :email AND student_id != :id 
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'email' => $email,
            'id'    => $id
        ]);

        return (bool) $stmt->fetchColumn();
    }

    public function existsStudentPhoneExceptId(string $phone, int $id): bool
    {
        $sql = "SELECT 1 FROM students 
                WHERE student_phone = :phone AND student_id != :id 
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'phone' => $phone,
            'id'    => $id
        ]);

        return (bool) $stmt->fetchColumn();
    }

}
