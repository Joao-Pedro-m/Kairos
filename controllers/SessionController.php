<?php
require_once __DIR__ . '/../models/StudySession.php';
require_once __DIR__ . '/../models/Subject.php';

class SessionController extends Controller {
    public function startTimer() {
        Auth::requirePermission('use_timer');
        header('Content-Type: application/json');
        echo json_encode(['status' => 'started', 'message' => 'Sessão iniciada localmente.']);
    }

    public function stopTimer() {
        Auth::requirePermission('use_timer');
        header('Content-Type: application/json');
        $inputJSON = file_get_contents('php://input');
        $input = json_decode($inputJSON, true);
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $input) {
            $subject_id = (int)($input['subject_id'] ?? 0);
            $duration_minutes = (int)($input['duration_minutes'] ?? 0);
            $notes = $input['notes'] ?? null;

            $subjectModel = new Subject();
            if ($subject_id > 0 && $duration_minutes > 0 && $subjectModel->findById($subject_id, Auth::id())) {
                $sessionModel = new StudySession();
                $success = $sessionModel->create($subject_id, $duration_minutes, date('Y-m-d'), $notes);
                if ($success) {
                    http_response_code(200);
                    echo json_encode(['status' => 'success', 'message' => 'Sessão salva com sucesso.']);
                    return;
                }
            }
        }
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Dados inválidos ou sessão vazia.']);
    }
}
