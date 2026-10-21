<?php
require_once __DIR__ . '/../core/Model.php';

class Permission extends Model {
    private static $ensured = false;

    public function __construct() {
        parent::__construct();
        $this->ensureTablesAndDefaults();
    }

    private function ensureTablesAndDefaults() {
        if (self::$ensured) {
            return;
        }
        self::$ensured = true;

        $this->db->exec("
            CREATE TABLE IF NOT EXISTS permissions (
                id INT AUTO_INCREMENT PRIMARY KEY,
                slug VARCHAR(50) UNIQUE NOT NULL,
                name VARCHAR(100) NOT NULL,
                description VARCHAR(255) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
            )
        ");

        $this->db->exec("
            CREATE TABLE IF NOT EXISTS user_permissions (
                user_id INT NOT NULL,
                permission_id INT NOT NULL,
                granted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (user_id, permission_id),
                FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
                FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
            )
        ");

        $defaultPermissions = [
            ['manage_users', 'Gerenciar Usuários e Permissões', 'Permite visualizar usuários, criar novas contas pelo painel e alterar permissões de acesso.'],
            ['manage_programs', 'Gerenciar Programas e Vínculos', 'Permite criar, editar, arquivar e excluir programas de estudo.'],
            ['manage_subjects', 'Gerenciar Disciplinas', 'Permite cadastrar, editar vínculos e excluir disciplinas.'],
            ['manage_goals', 'Definir e Editar Metas', 'Permite definir e alterar metas semanais de estudo.'],
            ['manual_session_log', 'Registro Manual e Exclusão de Histórico', 'Permite lançar sessões manualmente e excluir registros do histórico.'],
            ['use_timer', 'Utilizar Cronômetro de Estudos', 'Permite iniciar e salvar sessões pelo cronômetro no Dashboard.']
        ];

        $stmt = $this->db->prepare("INSERT IGNORE INTO permissions (slug, name, description) VALUES (:slug, :name, :description)");
        foreach ($defaultPermissions as $p) {
            $stmt->execute(['slug' => $p[0], 'name' => $p[1], 'description' => $p[2]]);
        }

        // Se nenhum usuário possui permissões vinculadas ainda, configura permissões iniciais:
        // O administrador (admin@kairos.com ou id=1) recebe todas; os demais recebem apenas permissões de estudo (sem manage_users).
        $checkCount = (int)$this->db->query("SELECT COUNT(*) FROM user_permissions")->fetchColumn();
        if ($checkCount === 0) {
            $users = $this->db->query("SELECT id, email FROM users ORDER BY id ASC")->fetchAll();
            foreach ($users as $idx => $u) {
                if ($u['email'] === 'admin@kairos.com' || (int)$u['id'] === 1 || $idx === 0) {
                    $this->grantAllPermissions((int)$u['id']);
                } else {
                    $this->grantDefaultStudentPermissions((int)$u['id']);
                }
            }
        }
    }

    public function getAll() {
        $stmt = $this->db->query("SELECT * FROM permissions ORDER BY id ASC");
        return $stmt->fetchAll();
    }

    public function getUserPermissionSlugs($user_id) {
        $sql = "SELECT p.slug
                FROM user_permissions up
                JOIN permissions p ON up.permission_id = p.id
                WHERE up.user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $user_id]);
        return array_column($stmt->fetchAll(), 'slug');
    }

    public function userHasPermission($user_id, $slug) {
        if (!$user_id) {
            return false;
        }
        $sql = "SELECT 1
                FROM user_permissions up
                JOIN permissions p ON up.permission_id = p.id
                WHERE up.user_id = :user_id AND p.slug = :slug
                LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $user_id, 'slug' => $slug]);
        return (bool)$stmt->fetchColumn();
    }

    public function syncUserPermissions($user_id, array $slugs) {
        $del = $this->db->prepare("DELETE FROM user_permissions WHERE user_id = :user_id");
        $del->execute(['user_id' => $user_id]);

        if (empty($slugs)) {
            return true;
        }

        $ins = $this->db->prepare("
            INSERT IGNORE INTO user_permissions (user_id, permission_id)
            SELECT :user_id, id FROM permissions WHERE slug = :slug
        ");
        foreach ($slugs as $slug) {
            $ins->execute(['user_id' => $user_id, 'slug' => $slug]);
        }
        return true;
    }

    public function grantDefaultStudentPermissions($user_id) {
        return $this->syncUserPermissions($user_id, [
            'use_timer',
            'manage_programs',
            'manage_subjects',
            'manage_goals',
            'manual_session_log'
        ]);
    }

    public function grantAllPermissions($user_id) {
        $all = array_column($this->getAll(), 'slug');
        return $this->syncUserPermissions($user_id, $all);
    }
}

