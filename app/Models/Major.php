<?php
declare(strict_types=1);

namespace StudentCRUDApp\Src\Models;

use PDO;

class Major
{
    private PDO $db;

    public function __construct(PDO $db)
    {
        $this->db = $db;
    }

    public function getAllMajors(): array
    {
        $sql = 'SELECT major_id, major_code, major_name
                FROM majors
                ORDER BY major_id DESC';

        $stmt = $this->db->query($sql);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getMajorById(int $id): ?array
    {
        $sql = 'SELECT major_id, major_code, major_name
                FROM majors
                WHERE major_id = :id';

        $stmt = $this->db->prepare($sql);
        $stmt->execute(['id' => $id]);

        $major = $stmt->fetch(PDO::FETCH_ASSOC);

        return $major ?: null;
    }

    public function createMajor(array $data): int
    {
        $sql = 'INSERT INTO majors (major_code, major_name)
                VALUES (:major_code, :major_name)
                RETURNING major_id';

        $stmt = $this->db->prepare($sql);

        $stmt->execute([
            'major_code' => $data['major_code'],
            'major_name' => $data['major_name'],
        ]);

        // PostgreSQL: RETURNING major_id
        $newId = $stmt->fetchColumn();

        return (int) $newId;
    }

    public function updateMajor(int $id, array $data): bool
    {
        $sql = 'UPDATE majors
                SET major_code = :major_code,
                    major_name = :major_name
                WHERE major_id = :id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute([
            'major_code' => $data['major_code'],
            'major_name' => $data['major_name'],
            'id'         => $id,
        ]);
    }

    public function deleteMajor(int $id): bool
    {
        $sql = 'DELETE FROM majors WHERE major_id = :id';

        $stmt = $this->db->prepare($sql);

        return $stmt->execute(['id' => $id]);
    }

    public function existsByMajorCode(string $majorCode): bool
    {
        $sql = "SELECT 1 FROM majors WHERE major_code = :code LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['code' => $majorCode]);

        return (bool) $stmt->fetchColumn();
    }

    public function existsMajorCodeExceptId(string $majorCode, int $majorId): bool
    {
        $sql = "SELECT 1 FROM majors
                WHERE major_code = :code AND major_id != :id
                LIMIT 1";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            'code' => $majorCode,
            'id'   => $majorId
        ]);

        return (bool) $stmt->fetchColumn();
    }
}
