<?php
class StudySession extends Model {
    public function create($subject_id, $duration_minutes, $session_date, $notes = null) {
        $stmt = $this->db->prepare("INSERT INTO study_sessions (subject_id, duration_minutes, session_date, notes) VALUES (:subject_id, :duration_minutes, :session_date, :notes)");
        return $stmt->execute([
            'subject_id' => $subject_id,
            'duration_minutes' => $duration_minutes,
            'session_date' => $session_date,
            'notes' => !empty($notes) ? $notes : null
        ]);
    }

    public function getTotalMinutesByUserAndWeek($user_id) {
        $sql = "SELECT s.id AS subject_id, s.name AS subject_name, s.color_tag, SUM(ss.duration_minutes) AS total_minutes
                FROM study_sessions ss
                JOIN subjects s ON ss.subject_id = s.id
                WHERE s.user_id = :user_id
                  AND YEARWEEK(ss.session_date, 1) = YEARWEEK(CURDATE(), 1)
                GROUP BY s.id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll();
    }

    public function getHistoryByUser($user_id, $subject_id = null, $program_id = null) {
        $sql = "SELECT ss.*, s.name AS subject_name, s.code AS subject_code, s.color_tag, p.name AS program_name
                FROM study_sessions ss
                JOIN subjects s ON ss.subject_id = s.id
                LEFT JOIN study_programs p ON s.program_id = p.id
                WHERE s.user_id = :user_id";
        $params = ['user_id' => $user_id];

        if (!empty($subject_id)) {
            $sql .= " AND ss.subject_id = :subject_id";
            $params['subject_id'] = $subject_id;
        }
        if (!empty($program_id)) {
            $sql .= " AND s.program_id = :program_id";
            $params['program_id'] = $program_id;
        }

        $sql .= " ORDER BY ss.session_date DESC, ss.id DESC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public function getSummaryByUser($user_id) {
        $sql = "SELECT 
                    COUNT(ss.id) AS total_sessions,
                    COALESCE(SUM(ss.duration_minutes), 0) AS total_minutes_all,
                    COALESCE(SUM(CASE WHEN YEARWEEK(ss.session_date, 1) = YEARWEEK(CURDATE(), 1) THEN ss.duration_minutes ELSE 0 END), 0) AS total_minutes_week,
                    COALESCE(SUM(CASE WHEN YEAR(ss.session_date) = YEAR(CURDATE()) AND MONTH(ss.session_date) = MONTH(CURDATE()) THEN ss.duration_minutes ELSE 0 END), 0) AS total_minutes_month
                FROM study_sessions ss
                JOIN subjects s ON ss.subject_id = s.id
                WHERE s.user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetch();
    }

    public function delete($id, $user_id) {
        $sql = "DELETE ss FROM study_sessions ss
                JOIN subjects s ON ss.subject_id = s.id
                WHERE ss.id = :id AND s.user_id = :user_id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute(['id' => $id, 'user_id' => $user_id]);
    }
}
