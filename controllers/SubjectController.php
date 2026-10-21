<?php
require_once __DIR__ . '/../models/Subject.php';
require_once __DIR__ . '/../models/StudyProgram.php';
require_once __DIR__ . '/../models/SubjectGoal.php';

class SubjectController extends Controller {
    public function index() {
        Auth::requireLogin();
        $userId = Auth::id();
        $subjectModel = new Subject();
        $programModel = new StudyProgram();
        $goalModel = new SubjectGoal();

        $this->view('subjects/index', [
            'subjects' => $subjectModel->getAllByUser($userId),
            'programs' => $programModel->getAllByUser($userId),
            'total_goal_hours' => $goalModel->getTotalWeeklyGoalHours($userId)
        ]);
    }

    public function store() {
        Auth::requirePermission('manage_subjects');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = Auth::id();
            $name = trim($_POST['name'] ?? '');
            $code = !empty($_POST['code']) ? trim($_POST['code']) : null;
            $program_id = !empty($_POST['program_id']) ? (int)$_POST['program_id'] : null;
            $color_tag = $_POST['color_tag'] ?? '#3B82F6';
            $weekly_goal_hours = isset($_POST['weekly_goal_hours']) && $_POST['weekly_goal_hours'] !== '' ? (float)$_POST['weekly_goal_hours'] : null;
            $target_deadline = !empty($_POST['target_deadline']) ? $_POST['target_deadline'] : null;

            if (!empty($name)) {
                $subjectModel = new Subject();
                $subjectId = $subjectModel->create($userId, $program_id, $name, $code, $color_tag);
                if ($subjectId && $weekly_goal_hours !== null && $weekly_goal_hours >= 0 && Auth::can('manage_goals')) {
                    $goalModel = new SubjectGoal();
                    $goalModel->setGoal($subjectId, $userId, $weekly_goal_hours, $target_deadline);
                }
            }
            header('Location: /subjects');
            exit;
        }
    }

    public function update() {
        Auth::requirePermission('manage_subjects');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = Auth::id();
            $id = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $code = !empty($_POST['code']) ? trim($_POST['code']) : null;
            $program_id = !empty($_POST['program_id']) ? (int)$_POST['program_id'] : null;
            $color_tag = $_POST['color_tag'] ?? '#3B82F6';
            $weekly_goal_hours = isset($_POST['weekly_goal_hours']) && $_POST['weekly_goal_hours'] !== '' ? (float)$_POST['weekly_goal_hours'] : null;
            $target_deadline = !empty($_POST['target_deadline']) ? $_POST['target_deadline'] : null;

            if ($id > 0 && !empty($name)) {
                $subjectModel = new Subject();
                $subjectModel->update($id, $userId, $program_id, $name, $code, $color_tag);

                if ($weekly_goal_hours !== null && $weekly_goal_hours >= 0 && Auth::can('manage_goals')) {
                    $goalModel = new SubjectGoal();
                    $goalModel->setGoal($id, $userId, $weekly_goal_hours, $target_deadline);
                }
            }
            $redirect = $_POST['redirect_to'] ?? '/subjects';
            header('Location: ' . $redirect);
            exit;
        }
    }

    public function updateGoal() {
        Auth::requirePermission('manage_goals');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $userId = Auth::id();
            $subject_id = (int)($_POST['subject_id'] ?? 0);
            $weekly_goal_hours = isset($_POST['weekly_goal_hours']) ? (float)$_POST['weekly_goal_hours'] : 0;
            $target_deadline = !empty($_POST['target_deadline']) ? $_POST['target_deadline'] : null;

            if ($subject_id > 0 && $weekly_goal_hours >= 0) {
                $goalModel = new SubjectGoal();
                $goalModel->setGoal($subject_id, $userId, $weekly_goal_hours, $target_deadline);
            }
            $redirect = $_POST['redirect_to'] ?? '/subjects';
            header('Location: ' . $redirect);
            exit;
        }
    }

    public function delete() {
        Auth::requirePermission('manage_subjects');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $subjectModel = new Subject();
                $subjectModel->delete($id, Auth::id());
            }
            header('Location: /subjects');
            exit;
        }
    }
}
