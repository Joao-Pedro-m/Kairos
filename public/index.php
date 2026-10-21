<?php
if (php_sapi_name() === 'cli-server') {
    $file = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    if (is_file($file)) {
        return false;
    }
}

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

require_once __DIR__ . '/../config/Database.php';
require_once __DIR__ . '/../core/Model.php';
require_once __DIR__ . '/../core/Auth.php';
require_once __DIR__ . '/../core/Router.php';
require_once __DIR__ . '/../controllers/Controller.php';

Auth::init();
$router = new Router();

// Rotas de Autenticação e Cadastro Público
$router->get('/login', 'AuthController@showLoginForm');
$router->post('/login', 'AuthController@processLogin');
$router->get('/register', 'AuthController@showRegisterForm');
$router->post('/register', 'AuthController@processRegister');
$router->get('/logout', 'AuthController@logout');

// Rotas Protegidas (Dashboard)
$router->get('/', 'DashboardController@index');
$router->get('/dashboard', 'DashboardController@index');

// Rotas de Disciplinas e Metas (Subjects & Goals)
$router->get('/subjects', 'SubjectController@index');
$router->post('/subjects/create', 'SubjectController@store');
$router->post('/subjects/update', 'SubjectController@update');
$router->post('/subjects/goal', 'SubjectController@updateGoal');
$router->post('/subjects/delete', 'SubjectController@delete');

// Rotas de Programas e Vínculos (Study Programs)
$router->get('/programs', 'ProgramController@index');
$router->post('/programs/create', 'ProgramController@store');
$router->post('/programs/update', 'ProgramController@update');
$router->post('/programs/toggle', 'ProgramController@toggle');
$router->post('/programs/delete', 'ProgramController@delete');

// Rotas de Histórico e Registro Manual (History)
$router->get('/history', 'HistoryController@index');
$router->post('/history/create', 'HistoryController@storeManual');
$router->post('/history/delete', 'HistoryController@delete');

// Rotas de Gestão de Usuários e Permissões (Restritas à permissão manage_users)
$router->get('/users', 'UserController@index');
$router->post('/users/create', 'UserController@store');
$router->post('/users/permissions', 'UserController@updatePermissions');

// Rotas do Cronômetro (Sessões via Fetch API)
$router->post('/session/start', 'SessionController@startTimer');
$router->post('/session/stop', 'SessionController@stopTimer');

// Rota de Setup (Remover em produção)
$router->get('/setup', function() {
    require_once __DIR__ . '/../models/User.php';
    require_once __DIR__ . '/../models/Permission.php';
    $user = new User();
    $perm = new Permission();
    $existing = $user->findByEmail('admin@kairos.com');
    if (!$existing) {
        $adminId = $user->create('Administrador', 'admin@kairos.com', '123456');
        $perm->grantAllPermissions($adminId);
    } else {
        $perm->grantAllPermissions((int)$existing['id']);
    }
    echo "Usuário administrador configurado com todas as permissões! <a href='/login'>Fazer Login</a>";
});

$method = $_SERVER['REQUEST_METHOD'];
$uri = isset($_GET['url']) ? '/' . ltrim($_GET['url'], '/') : $_SERVER['REQUEST_URI'];
$router->dispatch($method, $uri);
