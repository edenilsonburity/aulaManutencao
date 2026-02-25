<?php
namespace App\Controllers;

use App\Config\Database;
use App\Repositories\CourseRepository;
use App\Repositories\EducationalInstitutionRepository;
use App\Repositories\StudentRepository;

class StudentController
{
    private StudentRepository $repo;
    private EducationalInstitutionRepository $institutionRepo;
    private CourseRepository $courseRepo;

    public function __construct()
    {
        $db  = new Database();
        $pdo = $db->getConnection();

        $this->repo = new StudentRepository($pdo);
        $this->institutionRepo = new EducationalInstitutionRepository($pdo);
        $this->courseRepo = new CourseRepository($pdo);
    }

    
    private function isValidCpf(string $cpf): bool
    {
        $cpf = preg_replace('/\D+/', '', $cpf);
        if ($cpf === null) $cpf = '';
        if (strlen($cpf) !== 11) return false;
        if (preg_match('/^(\d)\1{10}$/', $cpf)) return false;

        $sum = 0;
        for ($i = 0; $i < 9; $i++) {
            $sum += (int)$cpf[$i] * (10 - $i);
        }
        $d1 = 11 - ($sum % 11);
        if ($d1 >= 10) $d1 = 0;

        $sum = 0;
        for ($i = 0; $i < 10; $i++) {
            $sum += (int)$cpf[$i] * (11 - $i);
        }
        $d2 = 11 - ($sum % 11);
        if ($d2 >= 10) $d2 = 0;

        return ((int)$cpf[9] === $d1) && ((int)$cpf[10] === $d2);
    }


    public function index(): void
    {
        require_login();

        if (is_institution_user()) {
            $instId = current_institution_id();
            $items = $this->repo->allFullByInstitution($instId);
        } else {
            $items = $this->repo->all();
        }

        $this->view('students/list', ['items' => $items]);
    }

    public function create(): void
    {
        require_login();

        // Usuario INSTITUICAO só pode cadastrar na própria instituição.
        if (is_institution_user()) {
            $instId = current_institution_id();
            $institutions = $instId > 0 ? [$this->institutionRepo->find($instId)] : [];
            $courses = $instId > 0 ? $this->courseRepo->allByInstitution($instId) : [];
        } else {
            $institutions = $this->institutionRepo->all();
            $courses = [];
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            unset($data['id']);

            

            // Mant�m apenas campos esperados (evita tentar gravar chaves extras do POST)
            $allowed = ['institution_id','course_id','name','rg','cpf','birth_date','full_address'];
            $data = array_intersect_key($data, array_flip($allowed));

            if (is_institution_user()) {
                $data['institution_id'] = current_institution_id();
            }

            // Campos obrigat�rios
            $data['institution_id'] = (int)($data['institution_id'] ?? 0);
            $data['course_id'] = (int)($data['course_id'] ?? 0);
            $data['name'] = trim((string)($data['name'] ?? ''));
            $data['rg'] = trim((string)($data['rg'] ?? ''));
            $data['cpf'] = trim((string)($data['cpf'] ?? ''));
            $data['cpf'] = preg_replace('/\D+/', '', (string)$data['cpf']);

            if (!$this->isValidCpf((string)$data['cpf'])) {
                $error = 'CPF inválido. Verifique os dígitos e tente novamente.';
                $this->view('students/create', [
                    'institutions' => $institutions,
                    'courses' => $courses,
                    'old' => $data,
                    'error' => $error,
                ]);
                return;
            }
            $data['birth_date'] = (string)($data['birth_date'] ?? '');
            $data['full_address'] = trim((string)($data['full_address'] ?? ''));

            enforce_institution_scope($data['institution_id']);

            try {
                $this->repo->insert($data);
            } catch (\PDOException $e) {
                $error = 'Não foi possível salvar o estudante. ';
                $error .= $e->getCode() ? ('(SQL ' . $e->getCode() . ')') : '';
                $this->view('students/create', [
                    'institutions' => $institutions,
                    'courses' => $courses,
                    'old' => $data,
                    'error' => $error,
                ]);
                return;
            }
            header('Location: ?controller=student&action=index');
            exit;
        }

        $this->view('students/create', [
            'institutions' => $institutions,
            'courses' => $courses,
            'old' => []
        ]);
    }

    public function edit(): void
    {
        require_login();

        $id = (int)($_GET['id'] ?? 0);
        $item = $this->repo->find($id);

        if (!$item) {
            http_response_code(404);
            echo 'Registro não encontrado';
            return;
        }

        enforce_institution_scope((int)$item['institution_id']);

        if (is_institution_user()) {
            $instId = current_institution_id();
            $institutions = $instId > 0 ? [$this->institutionRepo->find($instId)] : [];
            $courses = $instId > 0 ? $this->courseRepo->allByInstitution($instId) : [];
        } else {
            $institutions = $this->institutionRepo->all();
            $courses = $this->courseRepo->allByInstitution((int)$item['institution_id']);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = $_POST;
            unset($data['id']);

            

            // Mantem apenas campos esperados (evita tentar gravar chaves extras do POST)
            $allowed = ['institution_id','course_id','name','rg','cpf','birth_date','full_address'];
            $data = array_intersect_key($data, array_flip($allowed));

            if (is_institution_user()) {
                $data['institution_id'] = current_institution_id();
            }

            $data['institution_id'] = (int)($data['institution_id'] ?? 0);
            $data['course_id'] = (int)($data['course_id'] ?? 0);
            $data['name'] = trim((string)($data['name'] ?? ''));
            $data['rg'] = trim((string)($data['rg'] ?? ''));
            $data['cpf'] = trim((string)($data['cpf'] ?? ''));
            $data['cpf'] = preg_replace('/\D+/', '', (string)$data['cpf']);

            if (!$this->isValidCpf((string)$data['rg'])) {
                $error = 'CPF inválido. Verifique os dígitos e tente novamente.';
                // Recarrega cursos conforme instituição selecionada
                $courses = $data['institution_id'] > 0 ? $this->courseRepo->allByInstitution((int)$data['institution_id']) : [];
                $this->view('students/edit', [
                    'item' => array_merge($item, $data),
                    'institutions' => $institutions,
                    'courses' => $courses,
                    'error' => $error,
                ]);
                return;
            }
            $data['birth_date'] = (string)($data['birth_date'] ?? '');
            $data['full_address'] = trim((string)($data['full_address'] ?? ''));

            enforce_institution_scope($data['institution_id']);
            try {
                $this->repo->update($id, $data);
            } catch (\PDOException $e) {
                $error = 'N�o foi poss�vel salvar o estudante. ';
                $error .= $e->getCode() ? ('(SQL ' . $e->getCode() . ')') : '';
                $this->view('students/edit', [
                    'item' => array_merge($item, $data),
                    'institutions' => $institutions,
                    'courses' => $courses,
                    'error' => $error,
                ]);
                return;
            }
            header('Location: ?controller=student&action=index');
            exit;
        }

        $this->view('students/edit', [
            'item' => $item,
            'institutions' => $institutions,
            'courses' => $courses,
        ]);
    }

    public function delete(): void
    {
        require_login();

        $id = (int)($_GET['id'] ?? 0);
        if ($id > 0) {
            $item = $this->repo->find($id);
            if ($item) {
                enforce_institution_scope((int)$item['institution_id']);
                $this->repo->delete($id);
            }
        }

        header('Location: ?controller=student&action=index');
        exit;
    }

    /**
     * Endpoint JSON: cursos por institui��o (para selects din�micos).
     */
    public function coursesByInstitution(): void
    {
        require_login();

        $institutionId = (int)($_GET['institution_id'] ?? 0);
        enforce_institution_scope($institutionId);

        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($this->courseRepo->allByInstitution($institutionId));
    }

    private function view(string $path, array $data = []): void
    {
        extract($data);
        $base = dirname(__DIR__, 2);
        include $base . "/views/{$path}.php";
    }
}
