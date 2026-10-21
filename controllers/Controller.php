<?php
class Controller {
    public function view($view, $data = []) {
        extract($data);
        if (strpos($view, 'auth/') === 0) {
            require_once __DIR__ . '/../views/' . $view . '.php';
        } else {
            require_once __DIR__ . '/../views/layout/app.php';
        }
    }
}
