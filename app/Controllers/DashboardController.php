<?php
namespace App\Controllers;

use App\Config\Database;

class DashboardController
{
    private \PDO $pdo;

    public function __construct()
    {
        $this->pdo = (new Database())->getConnection();
    }

    public function index(): void
    {
        require_login();

        $isInst = is_institution_user();
        $curInstId = $isInst ? current_institution_id() : 0;

        // Últimos 12 meses (com base na data de início do estágio)
        $st = $this->pdo->query("SELECT DATE_FORMAT(DATE_SUB(CURDATE(), INTERVAL 12 MONTH), '%Y-%m-%d') AS d");
        $since = (string)($st->fetchColumn() ?: date('Y-m-d', strtotime('-12 months')));

        // 1) Quantidade de alunos por instituição (alocações ativas)
        $sql1 = "
            SELECT ei.name AS institution_name, COUNT(DISTINCT ax.student_id) AS students
            FROM allocation_student ax
            JOIN allocation a ON a.id = ax.allocation_id
            JOIN internship_request r ON r.id = a.internship_request_id
            JOIN educational_institution ei ON ei.id = r.institution_id
            WHERE ax.status = 'ATIVO'
              AND r.start_date >= :since
        ";
        $params = ['since' => $since];
        if ($isInst) {
            $sql1 .= " AND r.institution_id = :inst";
            $params['inst'] = $curInstId;
        }
        $sql1 .= " GROUP BY ei.id, ei.name ORDER BY students DESC, institution_name ASC";
        $q1 = $this->pdo->prepare($sql1);
        $q1->execute($params);
        $studentsByInstitution = $q1->fetchAll(\PDO::FETCH_ASSOC);

        // 2) Vagas disponíveis por instituição e campo (ofertadas - alocados ativos)
        $sql2 = "
            SELECT
              ei.name AS institution_name,
              f.name AS field_name,
              COALESCE(s.name, 'Não informado') AS sector_name,
              SUM(a.offered_vacancies) AS offered,
              SUM(CASE WHEN ax.status = 'ATIVO' THEN 1 ELSE 0 END) AS allocated,
              (SUM(a.offered_vacancies) - SUM(CASE WHEN ax.status = 'ATIVO' THEN 1 ELSE 0 END)) AS available
            FROM allocation a
            JOIN internship_request r ON r.id = a.internship_request_id
            JOIN educational_institution ei ON ei.id = r.institution_id
            JOIN internship_field f ON f.id = a.internship_field_id
            LEFT JOIN sector s ON s.id = f.sector_id
            LEFT JOIN allocation_student ax ON ax.allocation_id = a.id
            WHERE r.start_date >= :since
        ";
        $params2 = ['since'=>$since];
        if ($isInst) { $sql2 .= " AND r.institution_id = :inst"; $params2['inst']=$curInstId; }
        $sql2 .= " GROUP BY ei.id, f.id, s.id ORDER BY institution_name ASC, sector_name ASC, field_name ASC";
        $q2 = $this->pdo->prepare($sql2);
        $q2->execute($params2);
        $vacancies = $q2->fetchAll(\PDO::FETCH_ASSOC);

        // 3) Total de vagas por campo e setor (geral)
        $sql3 = "
            SELECT
              COALESCE(s.name, 'Não informado') AS sector_name,
              f.name AS field_name,
              SUM(a.offered_vacancies) AS offered,
              SUM(CASE WHEN ax.status = 'ATIVO' THEN 1 ELSE 0 END) AS allocated,
              (SUM(a.offered_vacancies) - SUM(CASE WHEN ax.status = 'ATIVO' THEN 1 ELSE 0 END)) AS available
            FROM allocation a
            JOIN internship_request r ON r.id = a.internship_request_id
            JOIN internship_field f ON f.id = a.internship_field_id
            LEFT JOIN sector s ON s.id = f.sector_id
            LEFT JOIN allocation_student ax ON ax.allocation_id = a.id
            WHERE r.start_date >= :since
        ";
        $params3 = ['since'=>$since];
        if ($isInst) { $sql3 .= " AND r.institution_id = :inst"; $params3['inst']=$curInstId; }
        $sql3 .= " GROUP BY s.id, f.id ORDER BY sector_name ASC, field_name ASC";
        $q3 = $this->pdo->prepare($sql3);
        $q3->execute($params3);
        $vacanciesByField = $q3->fetchAll(\PDO::FETCH_ASSOC);

        $this->view('dashboard/index', compact('since','studentsByInstitution','vacancies','vacanciesByField'));
    }

    private function view(string $path, array $data = []): void
    {
        extract($data);
        $base = dirname(__DIR__, 2);
        include $base . "/views/{$path}.php";
    }
}
