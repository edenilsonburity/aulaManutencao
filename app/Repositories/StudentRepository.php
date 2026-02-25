<?php
namespace App\Repositories;

use PDO;

class StudentRepository
{
    public function __construct(private PDO $pdo) {}

    public function all(): array
    {
        $st = $this->pdo->query(
            "SELECT s.*, ei.name AS institution_name, c.name AS course_name
               FROM student s
               JOIN educational_institution ei ON ei.id = s.institution_id
               JOIN course c ON c.id = s.course_id
              ORDER BY s.id DESC"
        );
        return $st->fetchAll();
    }

    public function allFullByInstitution(int $institutionId): array
    {
        $st = $this->pdo->prepare(
            "SELECT s.*, ei.name AS institution_name, c.name AS course_name
               FROM student s
               JOIN educational_institution ei ON ei.id = s.institution_id
               JOIN course c ON c.id = s.course_id
              WHERE s.institution_id = :id
              ORDER BY s.id DESC"
        );
        $st->execute(['id' => $institutionId]);
        return $st->fetchAll();
    }

    public function find(int $id): ?array
    {
        $st = $this->pdo->prepare(
            "SELECT s.*, ei.name AS institution_name, c.name AS course_name
               FROM student s
               JOIN educational_institution ei ON ei.id = s.institution_id
               JOIN course c ON c.id = s.course_id
              WHERE s.id = :id"
        );
        $st->execute(['id' => $id]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        return $row ?: null;
    }

    public function insert(array $data): int
    {
        $cols = array_keys($data);
        $params = array_map(fn($c) => ':' . $c, $cols);
        $sql = "INSERT INTO student (" . implode(',', $cols) . ") VALUES (" . implode(',', $params) . ")";
        $st = $this->pdo->prepare($sql);
        $st->execute($data);
        return (int)$this->pdo->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $sets = [];
        foreach ($data as $k => $_) { $sets[] = "$k = :$k"; }
        $sql = "UPDATE student SET " . implode(',', $sets) . " WHERE id = :id";
        $data['id'] = $id;
        $st = $this->pdo->prepare($sql);
        $st->execute($data);
    }

    public function delete(int $id): void
    {
        $st = $this->pdo->prepare("DELETE FROM student WHERE id = :id");
        $st->execute(['id' => $id]);
    }
}
