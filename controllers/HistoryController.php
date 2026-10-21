<?php
require_once __DIR__ . '/../models/StudySession.php';
require_once __DIR__ . '/../models/Subject.php';
require_once __DIR__ . '/../models/StudyProgram.php';
require_once __DIR__ . '/../models/SubjectGoal.php';

class HistoryController extends Controller {
    public function index() {
        Auth::requireLogin();
        $userId = Auth::id();

        $filterSubject = !empty($_GET['subject_id']) ? (int)$_GET['subject_id'] : null;
        $filterProgram = !empty($_GET['program_id']) ? (int)$_GET['program_id'] : null;

        $sessionModel = new StudySession();
        $subjectModel = new Subject();
        $programModel = new StudyProgram();
        $goalModel = new SubjectGoal();

        $sessions = $sessionModel->getHistoryByUser($userId, $filterSubject, $filterProgram);
        $summary = $sessionModel->getSummaryByUser($userId);
        $subjects = $subjectModel->getAllByUser($userId);
        $programs = $programModel->getAllByUser($userId);
        $goalHistory = $goalModel->getHistoryByUser($userId);

        $this->view('history/index', [
            'sessions' => $sessions,
            'summary' => $summary,
            'subjects' => $subjects,
            'programs' => $programs,
            'goal_history' => $goalHistory,
            'filter_subject' => $filterSubject,
            'filter_program' => $filterProgram
        ]);
    }

    public function storeManual() {
        Auth::requirePermission('manual_session_log');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = Auth::id();
            $subject_id = (int)($_POST['subject_id'] ?? 0);
            $duration_minutes = (int)($_POST['duration_minutes'] ?? 0);
            $session_date = !empty($_POST['session_date']) ? $_POST['session_date'] : date('Y-m-d');
            $notes = !empty($_POST['notes']) ? trim($_POST['notes']) : null;

            if ($subject_id > 0 && $duration_minutes > 0) {
                $subjectModel = new Subject();
                if ($subjectModel->findById($subject_id, $userId)) {
                    $sessionModel = new StudySession();
                    $sessionModel->create($subject_id, $duration_minutes, $session_date, $notes);
                }
            }
            header('Location: /history');
            exit;
        }
    }

    public function delete() {
        Auth::requirePermission('manual_session_log');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $sessionModel = new StudySession();
                $sessionModel->delete($id, Auth::id());
            }
            header('Location: /history');
            exit;
        }
    }
}
