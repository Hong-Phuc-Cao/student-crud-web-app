<?php
declare(strict_types=1);

namespace App\Core;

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

    public function attempt(string $username, string $password): bool
    {
        $sql = "SELECT id, username, password_hash, role 
                FROM users 
                WHERE username = :username";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([':username' => $username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return false;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return false;
        }

        Session::put('user', [
            'id'       => (int)$user['id'],
            'username' => $user['username'],
            'role'     => $user['role'],
        ]);

        return true;
    }

    public function register(string $username, string $password, string $role = 'student'): bool
    {
        $hash = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO users(username, password_hash, role) 
                VALUES (:username, :password_hash, :role)";
        $stmt = $this->db->prepare($sql);

        try {
            return $stmt->execute([
                ':username'      => $username,
                ':password_hash' => $hash,
                ':role'          => $role,
            ]);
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
        return $this->user() != null;
    }

    public function logout(): void
    {
        Session::forget('user');
    }

    public function canAccessStudent(int $studentUserId): bool
    {
        $user = $this->user();
        if (!$user) {
            return false;
        }
        if ($user['role'] == 'admin') {
            return true;
        }

        return $user['id'] == $studentUserId;
    }
}
