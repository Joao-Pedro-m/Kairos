<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Permission.php';

class UserController extends Controller {
    public function index() {
        Auth::requirePermission('manage_users');
        $userModel = new User();
        $permModel = new Permission();

        $this->view('users/index', [
            'users' => $userModel->getAll(),
            'all_permissions' => $permModel->getAll(),
            'success' => $_GET['success'] ?? null,
            'error' => $_GET['error'] ?? null
        ]);
    }

    public function store() {
        Auth::requirePermission('manage_users');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';
            $permissions = isset($_POST['permissions']) && is_array($_POST['permissions']) ? $_POST['permissions'] : [];

            if (empty($name) || empty($email) || empty($password)) {
                header('Location: /users?error=' . urlencode('Preencha nome, e-mail e senha.'));
                exit;
            }

            $userModel = new User();
            if ($userModel->findByEmail($email)) {
                header('Location: /users?error=' . urlencode('Este e-mail já está em uso.'));
                exit;
            }

            $newUserId = $userModel->create($name, $email, $password);
            if ($newUserId) {
                $permModel = new Permission();
                $permModel->syncUserPermissions($newUserId, $permissions);
            }
            header('Location: /users?success=' . urlencode('Usuário cadastrado com sucesso!'));
            exit;
        }
    }

    public function updatePermissions() {
        Auth::requirePermission('manage_users');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $user_id = (int)($_POST['user_id'] ?? 0);
            $permissions = isset($_POST['permissions']) && is_array($_POST['permissions']) ? $_POST['permissions'] : [];

            // Evita que o próprio administrador logado remova sua permissão de gerenciar usuários por acidente
            if ($user_id === (int)Auth::id() && !in_array('manage_users', $permissions, true)) {
                $permissions[] = 'manage_users';
            }

            if ($user_id > 0) {
                $permModel = new Permission();
                $permModel->syncUserPermissions($user_id, $permissions);
            }
            header('Location: /users?success=' . urlencode('Permissões atualizadas com sucesso!'));
            exit;
        }
    }
}
