<?php
namespace App\Repositories;

use PDO;

class CourseRepository
{
    public function __construct(private PDO $pdo) {}

    public function all(): array
    {
        $st = $this->pdo->query("
        SELECT
            c.*,
            ei.name AS institution_name
        FROM course c
        JOIN educational_institution ei ON ei.id = c.institution_id
        ORDER BY c.id DESC");
        return $st->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->pdo->prepare("SELECT * FROM course WHERE id = :id");
        $st->execute(['id' => $id]);
        $row = $st->fetch();
        return $row ?: null;
    }

    public function insert(array $data): int
    {
        $cols = array_keys($data);
        $params = array_map(fn($c) => ':' . $c, $cols);
        $sql = "INSERT INTO course (" . implode(',', $cols) . ") VALUES (" . implode(',', $params) . ")";
        $st = $this->pdo->prepare($sql);
        $st->execute($data);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $sets = [];
        foreach ($data as $k => $_) { $sets[] = "$k = :$k"; }
        $sql = "UPDATE course SET " . implode(',', $sets) . " WHERE id = :id";
        $data['id'] = $id;
        $st = $this->pdo->prepare($sql);
        $st->execute($data);
    }

    public function delete(int $id): void
    {
        $st = $this->pdo->prepare("DELETE FROM course WHERE id = :id");
        $st->execute(['id' => $id]);
    }

    public function allByInstitution(int $institutionId): array
    {
        $st = $this->pdo->prepare("
        SELECT id, name
          FROM course
        WHERE institution_id = :id
        ORDER BY name ASC
        ");
        $st->execute(['id' => $institutionId]);
        return $st->fetchAll(\PDO::FETCH_ASSOC);
    }

    /**
     * Lista completa para telas administrativas, filtrando por instituição.
     */
    public function allFullByInstitution(int $institutionId): array
    {
        $st = $this->pdo->prepare("
        SELECT
            c.*,
            ei.name AS institution_name
        FROM course c
        JOIN educational_institution ei ON ei.id = c.institution_id
        WHERE c.institution_id = :id
        ORDER BY c.id DESC
        ");
        $st->execute(['id' => $institutionId]);
        return $st->fetchAll();
    }
}
