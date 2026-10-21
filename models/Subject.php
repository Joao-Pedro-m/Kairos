<?php
class Subject extends Model {
    public function getAllByUser($user_id) {
        $sql = "SELECT s.*, 
                       p.name AS program_name,
                       p.institution AS program_institution,
                       p.category AS program_category,
                       (SELECT gh.weekly_goal_hours FROM subject_goal_history gh WHERE gh.subject_id = s.id AND gh.end_date IS NULL ORDER BY gh.id DESC LIMIT 1) AS weekly_goal_hours,
                       (SELECT gh.target_deadline FROM subject_goal_history gh WHERE gh.subject_id = s.id AND gh.end_date IS NULL ORDER BY gh.id DESC LIMIT 1) AS target_deadline,
                       COALESCE((SELECT SUM(ss.duration_minutes) FROM study_sessions ss WHERE ss.subject_id = s.id AND YEARWEEK(ss.session_date, 1) = YEARWEEK(CURDATE(), 1)), 0) AS weekly_minutes
                FROM subjects s
                LEFT JOIN study_programs p ON s.program_id = p.id
                WHERE s.user_id = :user_id
                ORDER BY s.name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll();
    }

    public function findById($id, $user_id) {
        $stmt = $this->db->prepare("SELECT * FROM subjects WHERE id = :id AND user_id = :user_id LIMIT 1");
        $stmt->execute(['id' => $id, 'user_id' => $user_id]);
        return $stmt->fetch();
    }

    public function create($user_id, $program_id, $name, $code, $color_tag) {
        $stmt = $this->db->prepare("INSERT INTO subjects (user_id, program_id, name, code, color_tag) VALUES (:user_id, :program_id, :name, :code, :color_tag)");
        $ok = $stmt->execute([
            'user_id' => $user_id,
            'program_id' => $program_id,
            'name' => $name,
            'code' => $code,
            'color_tag' => $color_tag
        ]);
        return $ok ? $this->db->lastInsertId() : false;
    }

    public function update($id, $user_id, $program_id, $name, $code, $color_tag) {
        $stmt = $this->db->prepare("UPDATE subjects SET program_id = :program_id, name = :name, code = :code, color_tag = :color_tag WHERE id = :id AND user_id = :user_id");
        return $stmt->execute([
            'id' => $id,
            'user_id' => $user_id,
            'program_id' => $program_id,
            'name' => $name,
            'code' => $code,
            'color_tag' => $color_tag
        ]);
    }

    public function delete($id, $user_id) {
        $stmt = $this->db->prepare("DELETE FROM subjects WHERE id = :id AND user_id = :user_id");
        return $stmt->execute(['id' => $id, 'user_id' => $user_id]);
    }
}
