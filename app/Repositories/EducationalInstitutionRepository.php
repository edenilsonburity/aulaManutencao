<?php
namespace App\Repositories;

use PDO;

class EducationalInstitutionRepository
{
    public function __construct(private PDO $pdo) {}

    public function all(): array
    {
        $st = $this->pdo->query("
            SELECT id, name, address, phone,
                   responsible_coordinator,
                   responsible_coordinator_email,
                   responsible_coordinator_phone
              FROM educational_institution
          ORDER BY name ASC
        ");
        return $st->fetchAll(PDO::FETCH_ASSOC);
    }

    public function find(int $id): ?array
    {
        $st = $this->pdo->prepare("
            SELECT id, name, address, phone,
                   responsible_coordinator,
                   responsible_coordinator_email,
                   responsible_coordinator_phone
              FROM educational_institution
             WHERE id = :id
             LIMIT 1
        ");
        $st->execute(['id' => $id]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function insert(array $data): int
    {
        $sql = "
            INSERT INTO educational_institution (
                name,
                address,
                phone,
                responsible_coordinator,
                responsible_coordinator_email,
                responsible_coordinator_phone
            )
            VALUES (
                :name,
                :address,
                :phone,
                :responsible_coordinator,
                :responsible_coordinator_email,
                :responsible_coordinator_phone
            )
        ";
        $st = $this->pdo->prepare($sql);
        $st->execute([
            'name' => $data['name'],
            'address' => $data['address'],
            'phone' => $data['phone'],
            'responsible_coordinator' => $data['responsible_coordinator'],
            'responsible_coordinator_email' => $data['responsible_coordinator_email'] ?? null,
            'responsible_coordinator_phone' => $data['responsible_coordinator_phone'] ?? null,
        ]);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $sql = "
            UPDATE educational_institution
               SET name = :name,
                   address = :address,
                   phone = :phone,
                   responsible_coordinator = :responsible_coordinator,
                   responsible_coordinator_email = :responsible_coordinator_email,
                   responsible_coordinator_phone = :responsible_coordinator_phone
             WHERE id = :id
        ";
        $st = $this->pdo->prepare($sql);
        $st->execute([
            'id' => $id,
            'name' => $data['name'],
            'address' => $data['address'],
            'phone' => $data['phone'],
            'responsible_coordinator' => $data['responsible_coordinator'],
            'responsible_coordinator_email' => $data['responsible_coordinator_email'] ?? null,
            'responsible_coordinator_phone' => $data['responsible_coordinator_phone'] ?? null,
        ]);
    }

    public function delete(int $id): void
    {
        $st = $this->pdo->prepare("DELETE FROM educational_institution WHERE id = :id");
        $st->execute(['id' => $id]);
    }
}
