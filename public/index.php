<?php
declare(strict_types=1);
require __DIR__ . '/../app/Support/helpers.php';
session_start();

$basePath = dirname(__DIR__);

spl_autoload_register(function ($class) use ($basePath) {
    $prefix  = 'App\\';
    $baseDir = $basePath . '/app/';

    if (strpos($class, $prefix) === 0) {
        $relative = str_replace('\\', '/', substr($class, strlen($prefix)));
        $file     = $baseDir . $relative . '.php';
        if (file_exists($file)) {
            require $file;
        }
    }
});

use App\Controllers\UserController;
use App\Controllers\EducationalInstitutionController;
use App\Controllers\CourseController;
use App\Controllers\DisciplineController;
use App\Controllers\StudentController;
use App\Controllers\InternshipFieldController;
use App\Controllers\InternshipRequestController;
use App\Controllers\AllocationController;
use App\Controllers\TermoController;
use App\Controllers\SectorController;
use App\Controllers\DashboardController;    

$controllerName = $_GET['controller'] ?? 'user';
$action         = $_GET['action']     ?? 'login';

$publicRoutes = [
    'user' => ['login', 'logout'],
];

$isPublic = in_array($action, $publicRoutes[$controllerName] ?? [], true);

if (!$isPublic && empty($_SESSION['user_id'])) {
    header('Location: /internship/public/?controller=user&action=login');
    exit;
}

switch ($controllerName) {
    case 'user':        $controller = new UserController(); break;
    case 'institution': $controller = new EducationalInstitutionController(); break;
    case 'course':      $controller = new CourseController(); break;
    case 'discipline':  $controller = new DisciplineController(); break;
    case 'student':     $controller = new StudentController(); break;
    case 'field':       $controller = new InternshipFieldController(); break;
    case 'request':     $controller = new InternshipRequestController(); break;
    case 'allocation':  $controller = new AllocationController(); break;
    case 'sector':      $controller = new SectorController(); break;
    case 'dashboard':   $controller = new DashboardController(); break;
    case 'termo':       $controller = new TermoController(); break;
    default:
        http_response_code(404);
        echo 'Controller não encontrada';
        exit;
}

if (!method_exists($controller, $action)) {
    http_response_code(404);
    echo 'Rota não encontrada.';
    exit;
}

$controller->{$action}();
