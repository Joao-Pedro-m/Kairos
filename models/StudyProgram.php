<?php
class StudyProgram extends Model {
    public function getAllByUser($user_id) {
        $sql = "SELECT p.*, COUNT(s.id) AS subjects_count
                FROM study_programs p
                LEFT JOIN subjects s ON s.program_id = p.id
                WHERE p.user_id = :user_id
                GROUP BY p.id
                ORDER BY p.active DESC, p.name ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute(['user_id' => $user_id]);
        return $stmt->fetchAll();
    }

    public function findById($id, $user_id) {
        $stmt = $this->db->prepare("SELECT * FROM study_programs WHERE id = :id AND user_id = :user_id LIMIT 1");
        $stmt->execute(['id' => $id, 'user_id' => $user_id]);
        return $stmt->fetch();
    }

    public function create($user_id, $name, $institution, $category, $target_date = null) {
        $stmt = $this->db->prepare("INSERT INTO study_programs (user_id, name, institution, category, target_date) VALUES (:user_id, :name, :institution, :category, :target_date)");
        return $stmt->execute([
            'user_id' => $user_id,
            'name' => $name,
            'institution' => !empty($institution) ? $institution : null,
            'category' => $category,
            'target_date' => !empty($target_date) ? $target_date : null
        ]);
    }

    public function update($id, $user_id, $name, $institution, $category, $target_date = null, $active = 1) {
        $stmt = $this->db->prepare("UPDATE study_programs SET name = :name, institution = :institution, category = :category, target_date = :target_date, active = :active WHERE id = :id AND user_id = :user_id");
        return $stmt->execute([
            'id' => $id,
            'user_id' => $user_id,
            'name' => $name,
            'institution' => !empty($institution) ? $institution : null,
            'category' => $category,
            'target_date' => !empty($target_date) ? $target_date : null,
            'active' => $active ? 1 : 0
        ]);
    }

    public function toggleActive($id, $user_id) {
        $stmt = $this->db->prepare("UPDATE study_programs SET active = NOT active WHERE id = :id AND user_id = :user_id");
        return $stmt->execute(['id' => $id, 'user_id' => $user_id]);
    }

    public function delete($id, $user_id) {
        $stmt = $this->db->prepare("DELETE FROM study_programs WHERE id = :id AND user_id = :user_id");
        return $stmt->execute(['id' => $id, 'user_id' => $user_id]);
    }
}
