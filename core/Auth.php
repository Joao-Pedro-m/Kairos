<?php
require_once __DIR__ . '/../models/Permission.php';

class Auth {
    private static $cachedPermissions = null;

    public static function init() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login($user_id, $user_name) {
        self::init();
        session_regenerate_id(true); 
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_name'] = $user_name;
        $_SESSION['logged_in'] = true;
        self::$cachedPermissions = null;
    }

    public static function logout() {
        self::init();
        $_SESSION = [];
        self::$cachedPermissions = null;
        session_destroy();
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params["path"], $params["domain"],
                $params["secure"], $params["httponly"]
            );
        }
    }

    public static function check() {
        self::init();
        return isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true;
    }

    public static function id() {
        self::init();
        return $_SESSION['user_id'] ?? null;
    }

    public static function permissions() {
        if (!self::check()) {
            return [];
        }
        if (self::$cachedPermissions === null) {
            $permModel = new Permission();
            self::$cachedPermissions = $permModel->getUserPermissionSlugs(self::id());
        }
        return self::$cachedPermissions;
    }

    public static function can($permissionSlug) {
        return in_array($permissionSlug, self::permissions(), true);
    }

    public static function requireLogin() {
        if (!self::check()) {
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                header('Content-Type: application/json');
                http_response_code(401);
                echo json_encode(['error' => 'Unauthorized']);
                exit;
            }
            header('Location: /login');
            exit;
        }
    }

    public static function requirePermission($permissionSlug) {
        self::requireLogin();
        if (!self::can($permissionSlug)) {
            if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
                header('Content-Type: application/json');
                http_response_code(403);
                echo json_encode(['error' => 'Forbidden: Permissão insuficiente (' . $permissionSlug . ')']);
                exit;
            }
            http_response_code(403);
            $view = 'errors/403';
            $required_permission = $permissionSlug;
            require_once __DIR__ . '/../views/layout/app.php';
            exit;
        }
    }
}
