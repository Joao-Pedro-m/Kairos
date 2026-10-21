<?php
class SubjectGoal extends Model {
    public function setGoal($subject_id, $user_id, $weekly_goal_hours, $target_deadline = null) {
        // Verifica se a disciplina pertence ao usuário logado
        $check = $this->db->prepare("SELECT id FROM subjects WHERE id = :id AND user_id = :user_id LIMIT 1");
        $check->execute(['id' => $subject_id, 'user_id' => $user_id]);
        if (!$check->fetch()) {
            return false;
        }

        // Verifica se a meta ativa atual já possui o mesmo valor para evitar duplicação desnecessária
        $currentStmt = $this->db->prepare("SELECT id, weekly_goal_hours, target_deadline FROM subject_goal_history WHERE subject_id = :subject_id AND end_date IS NULL ORDER BY id DESC LIMIT 1");
        $currentStmt->execute(['subject_id' => $subject_id]);
        $current = $currentStmt->fetch();

        $newGoal = round((float)$weekly_goal_hours, 2);
        $deadline = !empty($target_deadline) ? $target_deadline : null;

        if ($current && (float)$current['weekly_goal_hours'] === $newGoal && $current['target_deadline'] === $deadline) {
            return true;
        }

        // Encerra a vigência da meta anterior (ADR 05 - Versionamento Temporal)
        $closeStmt = $this->db->prepare("UPDATE subject_goal_history SET end_date = CURDATE() WHERE subject_id = :subject_id AND end_date IS NULL");
        $closeStmt->execute(['subject_id' => $subject_id]);

        // Cria o novo registro de meta ativa
        $insertStmt = $this->db->prepare("INSERT INTO subject_goal_history (subject_id, weekly_goal_hours, start_date, end_date, target_deadline) VALUES (:subject_id, :weekly_goal_hours, CURDATE(), NULL, :target_deadline)");
        return $insertStmt->execute([
            'subject_id' => $subject_id,
            'weekly_goal_hours' => $newGoal,
            'target_deadline' => $deadline
        ]);
    }

    public function getTotalWeeklyGoalHours($user_id) {
        $sql = "SELECT COALESCE(SUM(gh.weekly_goal_hours), 0) AS total_goal_hours
                FROM subject_goal_history gh
                JOIN subjects s ON gh.subject_id = s.id
                WHERE s.user_id = :user_id AND gh.end_date IS NULL";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $user_id]);
        $row = $stmt->fetch();
        return (float)($row['total_goal_hours'] ?? 0);
    }

    public function getHistoryByUser($user_id) {
        $sql = "SELECT gh.*, s.name AS subject_name, s.color_tag, p.name AS program_name
                FROM subject_goal_history gh
                JOIN subjects s ON gh.subject_id = s.id
                LEFT JOIN study_programs p ON s.program_id = p.id
                WHERE s.user_id = :user_id
                ORDER BY gh.end_date IS NOT NULL ASC, gh.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll();
    }
}

