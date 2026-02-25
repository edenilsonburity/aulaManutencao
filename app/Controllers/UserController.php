<?php
namespace App\Controllers;

use App\Config\Database;
use App\Repositories\UserRepository;
use App\Repositories\EducationalInstitutionRepository;

class UserController
{
    private UserRepository $repo;
    private EducationalInstitutionRepository $institutionRepo;

    public function __construct()
    {
        $db = new Database();
        $pdo = $db->getConnection();
        $this->repo = new UserRepository($pdo);
        $this->institutionRepo = new EducationalInstitutionRepository($pdo);
    }

    public function login(): void
    {
        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = (string)($_POST['password'] ?? '');

            $user = $this->repo->findByUsername($username);

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['user_id']   = (int)$user['id'];
                $_SESSION['user_type'] = $user['user_type'];
                $_SESSION['username']  = $user['username'];
                $_SESSION['user_name'] = $user['username']; // <- importante p/ header

                // Se usuário for INSTITUICAO, guarda o vínculo com a instituição na sessão
                $_SESSION['educational_institution_id'] = $user['educational_institution_id'] ?? null;
                if (($user['user_type'] ?? '') === 'INSTITUICAO' && !empty($user['educational_institution_id'])) {
                    $inst = $this->institutionRepo->find((int)$user['educational_institution_id']);
                    $_SESSION['educational_institution_name'] = $inst['name'] ?? null;
                } else {
                    $_SESSION['educational_institution_name'] = null;
                }

                header('Location: ?controller=dashboard&action=index');
                exit;
            }

            $error = 'Usuário ou senha inválidos.';
        }

        $this->view('auth/login', ['error' => $error]);
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: ?controller=user&action=login');
        exit;
    }

    public function index(): void
    {
        require_login();
        $users = $this->repo->all();
        $this->view('users/list', ['users' => $users]);
    }

    public function create(): void
    {
        require_login();

        $institutions = $this->institutionRepo->all();

        $error = null;
        $old = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = (string)($_POST['password'] ?? '');
            $userType = (string)($_POST['user_type'] ?? 'ADMIN');
            $educationalInstitutionId = (int)($_POST['educational_institution_id'] ?? 0);

            $old = ['username' => $username, 'user_type' => $userType];

            if ($username === '' || $password === '') {
                $error = 'Usuário e senha são obrigatórios.';
            } elseif ($this->repo->findByUsername($username)) {
                $error = 'Este usuário já existe.';
            } elseif (!in_array($userType, ['ADMIN','PML','INSTITUICAO','CAMPO'], true)) {
                $error = 'Tipo de usuário inválido.';
            } elseif ($userType === 'INSTITUICAO' && $educationalInstitutionId <= 0) {
                $error = 'Selecione a Instituição de Ensino para o usuário do tipo INSTITUICAO.';
            } else {
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $this->repo->insert(
                    $username,
                    $hash,
                    $userType,
                    $userType === 'INSTITUICAO' ? $educationalInstitutionId : null
                );
                header('Location: ?controller=user&action=index');
                exit;
            }
        }

        $this->view('users/create', [
            'error' => $error,
            'old' => $old,
            'institutions' => $institutions,
        ]);
    }

    public function edit(): void
    {
        require_login();

        $id = (int)($_GET['id'] ?? 0);
        $item = $this->repo->find($id);

        if (!$item) {
            http_response_code(404);
            echo 'Usuário não encontrado';
            return;
        }

        $error = null;
        $institutions = $this->institutionRepo->all();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $userType = (string)($_POST['user_type'] ?? $item['user_type']);
            $newPassword = (string)($_POST['new_password'] ?? '');
            $educationalInstitutionId = (int)($_POST['educational_institution_id'] ?? 0);

            if ($username === '') {
                $error = 'Usuário é obrigatório.';
            } elseif (!in_array($userType, ['ADMIN','PML','INSTITUICAO','CAMPO'], true)) {
                $error = 'Tipo de usuário inválido.';
            } elseif ($userType === 'INSTITUICAO' && $educationalInstitutionId <= 0) {
                $error = 'Selecione a Instituição de Ensino para o usuário do tipo INSTITUICAO.';
            } else {
                // se mudou username, validar duplicidade
                $existing = $this->repo->findByUsername($username);
                if ($existing && (int)$existing['id'] !== $id) {
                    $error = 'Este usuário já existe.';
                } else {
                    $this->repo->update(
                        $id,
                        $username,
                        $userType,
                        $userType === 'INSTITUICAO' ? $educationalInstitutionId : null
                    );

                    // opcional: reset de senha se preenchido
                    if (trim($newPassword) !== '') {
                        $hash = password_hash($newPassword, PASSWORD_BCRYPT);
                        $this->repo->updatePassword($id, $hash);
                    }

                    header('Location: ?controller=user&action=index');
                    exit;
                }
            }

            // mantém o que o usuário digitou
            $item['username'] = $username;
            $item['user_type'] = $userType;
            $item['educational_institution_id'] = $userType === 'INSTITUICAO' ? $educationalInstitutionId : null;
        }

        $this->view('users/edit', [
            'item' => $item,
            'error' => $error,
            'institutions' => $institutions,
        ]);
    }

    public function delete(): void
    {
        require_login();
        $id = (int)($_GET['id'] ?? 0);

        // evita deletar a si mesmo
        if ($id > 0 && $id !== (int)($_SESSION['user_id'] ?? 0)) {
            $this->repo->delete($id);
        }

        header('Location: ?controller=user&action=index');
        exit;
    }

    public function changePassword(): void
    {
        require_login();

        $id = (int)($_GET['id'] ?? 0);
        $loggedId = (int)($_SESSION['user_id'] ?? 0);

        // só permite trocar a própria senha
        if ($id !== $loggedId) {
            http_response_code(403);
            echo 'Acesso negado';
            return;
        }

        $error = null;
        $success = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $current = (string)($_POST['current_password'] ?? '');
            $new1    = (string)($_POST['new_password'] ?? '');
            $new2    = (string)($_POST['confirm_password'] ?? '');

            $user = $this->repo->find($id);

            if (!$user) {
                $error = 'Usuário não encontrado.';
            } elseif (!password_verify($current, $user['password_hash'])) {
                $error = 'Senha atual inválida.';
            } elseif ($new1 === '' || $new2 === '') {
                $error = 'Informe a nova senha e a confirmação.';
            } elseif ($new1 !== $new2) {
                $error = 'Nova senha e confirmação não conferem.';
            } else {
                $hash = password_hash($new1, PASSWORD_BCRYPT);
                $this->repo->updatePassword($id, $hash);
                $success = 'Senha atualizada com sucesso.';
            }
        }

        $this->view('users/change_password', [
            'error' => $error,
            'success' => $success,
            'id' => $id
        ]);
    }

    private function view(string $path, array $data = []): void
    {
        extract($data);
        $base = dirname(__DIR__, 2);
        include $base . "/views/{$path}.php";
    }
}
