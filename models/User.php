<?php
require_once __DIR__ . '/Permission.php';

class User extends Model {
    public function findByEmail($email) {
        $stmt = $this->db->prepare("SELECT id, name, email, password_hash FROM users WHERE email = :email LIMIT 1");
        $stmt->execute(['email' => $email]);
        return $stmt->fetch();
    }

    public function getAll() {
        $permModel = new Permission();
        $sql = "SELECT u.id, u.name, u.email, u.created_at,
                       (SELECT COUNT(*) FROM study_programs p WHERE p.user_id = u.id) AS programs_count,
                       (SELECT COUNT(*) FROM subjects s WHERE s.user_id = u.id) AS subjects_count
                FROM users u
                ORDER BY u.id ASC";
        $users = $this->db->query($sql)->fetchAll();
        foreach ($users as &$u) {
            $u['permissions'] = $permModel->getUserPermissionSlugs((int)$u['id']);
        }
        return $users;
    }

    public function create($name, $email, $password) {
        $hash = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password_hash) VALUES (:name, :email, :hash)");
        $ok = $stmt->execute(['name' => $name, 'email' => $email, 'hash' => $hash]);
        return $ok ? (int)$this->db->lastInsertId() : false;
    }
}
