<?php
require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Permission.php';

class AuthController extends Controller {
    public function showLoginForm() {
        if (Auth::check()) {
            header('Location: /dashboard');
            exit;
        }
        $this->view('auth/login');
    }

    public function processLogin() {
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $userModel = new User();
        $user = $userModel->findByEmail($email);
        if ($user && password_verify($password, $user['password_hash'])) {
            Auth::login($user['id'], $user['name']);
            header('Location: /dashboard');
            exit;
        } else {
            $this->view('auth/login', ['error' => 'Email ou senha inválidos.']);
        }
    }

    public function showRegisterForm() {
        if (Auth::check()) {
            header('Location: /dashboard');
            exit;
        }
        $this->view('auth/register');
    }

    public function processRegister() {
        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $passwordConfirm = $_POST['password_confirm'] ?? '';

        if (empty($name) || empty($email) || empty($password)) {
            $this->view('auth/register', ['error' => 'Preencha todos os campos obrigatórios.']);
            return;
        }

        if (strlen($password) < 4) {
            $this->view('auth/register', ['error' => 'A senha deve ter pelo menos 4 caracteres.']);
            return;
        }

        if ($password !== $passwordConfirm) {
            $this->view('auth/register', ['error' => 'As senhas informadas não coincidem.']);
            return;
        }

        $userModel = new User();
        if ($userModel->findByEmail($email)) {
            $this->view('auth/register', ['error' => 'Este e-mail já está cadastrado.']);
            return;
        }

        $newUserId = $userModel->create($name, $email, $password);
        if ($newUserId) {
            $permModel = new Permission();
            // Novos usuários cadastrados via tela pública recebem apenas permissões de estudo (sem manage_users)
            $permModel->grantDefaultStudentPermissions($newUserId);

            Auth::login($newUserId, $name);
            header('Location: /dashboard');
            exit;
        } else {
            $this->view('auth/register', ['error' => 'Erro ao criar conta. Tente novamente.']);
        }
    }

    public function logout() {
        Auth::logout();
        header('Location: /login');
        exit;
    }
}
