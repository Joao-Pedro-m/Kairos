CREATE DATABASE IF NOT EXISTS kairos_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE kairos_db;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS permissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(50) UNIQUE NOT NULL,
    name VARCHAR(100) NOT NULL,
    description VARCHAR(255) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS user_permissions (
    user_id INT NOT NULL,
    permission_id INT NOT NULL,
    granted_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id, permission_id),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (permission_id) REFERENCES permissions(id) ON DELETE CASCADE
);

INSERT IGNORE INTO permissions (slug, name, description) VALUES
('manage_users', 'Gerenciar Usuários e Permissões', 'Permite visualizar usuários, criar novas contas pelo painel e alterar permissões de acesso.'),
('manage_programs', 'Gerenciar Programas e Vínculos', 'Permite criar, editar, arquivar e excluir programas de estudo.'),
('manage_subjects', 'Gerenciar Disciplinas', 'Permite cadastrar, editar vínculos e excluir disciplinas.'),
('manage_goals', 'Definir e Editar Metas', 'Permite definir e alterar metas semanais de estudo.'),
('manual_session_log', 'Registro Manual e Exclusão de Histórico', 'Permite lançar sessões manualmente e excluir registros do histórico.'),
('use_timer', 'Utilizar Cronômetro de Estudos', 'Permite iniciar e salvar sessões pelo cronômetro no Dashboard.');

CREATE TABLE IF NOT EXISTS study_programs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    name VARCHAR(100) NOT NULL,
    institution VARCHAR(100) NULL,
    category ENUM('university', 'exam_prep', 'public_tender', 'general') NOT NULL,
    target_date DATE NULL,
    active BOOLEAN DEFAULT TRUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS subjects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    program_id INT NULL,
    name VARCHAR(100) NOT NULL,
    code VARCHAR(20) NULL,
    color_tag VARCHAR(7) DEFAULT '#3B82F6',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (program_id) REFERENCES study_programs(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS subject_goal_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_id INT NOT NULL,
    weekly_goal_hours DECIMAL(4,2) NOT NULL,
    start_date DATE NOT NULL,
    end_date DATE NULL,
    target_deadline DATE NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS study_sessions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_id INT NOT NULL,
    duration_minutes INT NOT NULL,
    session_date DATE NOT NULL,
    notes TEXT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS assessments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    assessment_type ENUM('academic_exam', 'mock_exam', 'quiz', 'assignment') NOT NULL,
    score DECIMAL(5,2) NOT NULL,
    max_score DECIMAL(5,2) NOT NULL,
    weight DECIMAL(3,2) DEFAULT 1.00,
    assessment_date DATE NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS tasks (
    id INT AUTO_INCREMENT PRIMARY KEY,
    subject_id INT NOT NULL,
    title VARCHAR(150) NOT NULL,
    due_date DATE NOT NULL,
    status ENUM('pending', 'in_progress', 'completed') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (subject_id) REFERENCES subjects(id) ON DELETE CASCADE
);
