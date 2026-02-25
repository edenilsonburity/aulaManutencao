<?php
namespace App\Repositories;

use PDO;

class UserRepository
{
    public function __construct(private PDO $pdo) {}

    public function findByUsername(string $username): ?array
    {
        $st = $this->pdo->prepare("SELECT * FROM users WHERE username = :u LIMIT 1");
        $st->execute(['u' => $username]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function find(int $id): ?array
    {
        $st = $this->pdo->prepare("SELECT * FROM users WHERE id = :id LIMIT 1");
        $st->execute(['id' => $id]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function all(): array
    {
        $st = $this->pdo->query("SELECT id, username, user_type, educational_institution_id, created_at FROM users ORDER BY id DESC");
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function insert(string $username, string $passwordHash, string $userType, ?int $educationalInstitutionId = null): int
    {
        $st = $this->pdo->prepare("
            INSERT INTO users (username, password_hash, user_type, educational_institution_id)
            VALUES (:u, :p, :t, :ei)
        ");
        $st->execute(['u' => $username, 'p' => $passwordHash, 't' => $userType, 'ei' => $educationalInstitutionId]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, string $username, string $userType, ?int $educationalInstitutionId = null): void
    {
        $st = $this->pdo->prepare("
            UPDATE users
               SET username = :u,
                   user_type = :t,
                   educational_institution_id = :ei
             WHERE id = :id
        ");
        $st->execute(['u' => $username, 't' => $userType, 'ei' => $educationalInstitutionId, 'id' => $id]);
    }

    public function updatePassword(int $id, string $passwordHash): void
    {
        $st = $this->pdo->prepare("UPDATE users SET password_hash = :p WHERE id = :id");
        $st->execute(['p' => $passwordHash, 'id' => $id]);
    }

    public function delete(int $id): void
    {
        $st = $this->pdo->prepare("DELETE FROM users WHERE id = :id");
        $st->execute(['id' => $id]);
    }
}
