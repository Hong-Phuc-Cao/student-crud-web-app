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

    // public function getAllStudents(): array
    // {
    //     $sql = 'select s.*, c.class_code, cr.course_name, m.major_name
    //             from students s
    //             join classes c on s.class_id = c.class_id
    //             left join courses cr on c.course_id = cr.course_id
    //             left join majors m on c.major_id = m.major_id
    //             ORDER BY student_id DESC';

    //     $stmt = $this->db->query($sql);

    //     $stmt->fetchAll(PDO::FETCH_ASSOC);


    // }
public function getAllStudents(): array
{
    $sql = 'select s.*, c.class_code, cr.course_name, m.major_name
            from students s
            join classes c on s.class_id = c.class_id
            left join courses cr on c.course_id = cr.course_id
            left join majors m on c.major_id = m.major_id
            ORDER BY student_id DESC';

    $stmt = $this->db->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Nếu cần dùng finfo để detect mime
    $finfo = new \finfo(FILEINFO_MIME_TYPE);

    foreach ($rows as &$row) {
        if (!empty($row['student_avatar'])) {
            $avatar = $row['student_avatar'];

            // nếu là resource (stream), đọc nội dung
            if (is_resource($avatar)) {
                $binary = stream_get_contents($avatar);
                // đóng resource nếu cần
                // fclose($avatar); // chỉ khi bạn chắc chắn resource cần đóng
            } else {
                // đã là binary string
                $binary = $avatar;
            }

            if ($binary !== false && $binary !== null && $binary !== '') {
                // detect mime (an toàn hơn dùng một default)
                $mime = $finfo->buffer($binary) ?: 'image/jpeg';
                $row['student_avatar_mime'] = $mime;
                // thay student's avatar bằng dạng base64 để view dùng trực tiếp
                $row['student_avatar'] = base64_encode($binary);
            } else {
                // trống -> unset để view dùng default
                $row['student_avatar'] = null;
                $row['student_avatar_mime'] = null;
            }
        }
    }
    unset($row);

    return $rows;
}

    public function getStudentById(int $id): ?array
    {
        $sql = 'SELECT student_id, student_code, student_name, student_email, student_phone, class_id
                FROM students
                WHERE student_id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $student = $stmt->fetch();

        return $student ?: null;
    }

    public function createStudent(array $data): int
    {
        $sql = 'INSERT INTO students (
                    student_code, 
                    student_name, 
                    student_email, 
                    student_phone, 
                    student_avatar,
                    class_id)
                VALUES (
                    :student_code, 
                    :student_name, 
                    :student_email, 
                    :student_phone, 
                    :student_avatar,
                    :class_id)
                RETURNING student_id';

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'student_code' => $data['student_code'],
            'student_name' => $data['student_name'],
            'student_email' => $data['student_email'],
            'student_phone' => $data['student_phone'],
            'student_avatar' => $data['student_avatar'],
            'class_id' => $data['class_id']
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
