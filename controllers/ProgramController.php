<?php
require_once __DIR__ . '/../models/StudyProgram.php';
require_once __DIR__ . '/../models/Subject.php';

class ProgramController extends Controller {
    public function index() {
        Auth::requireLogin();
        $userId = Auth::id();
        $programModel = new StudyProgram();
        $subjectModel = new Subject();

        $this->view('programs/index', [
            'programs' => $programModel->getAllByUser($userId),
            'subjects' => $subjectModel->getAllByUser($userId)
        ]);
    }

    public function store() {
        Auth::requirePermission('manage_programs');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $name = trim($_POST['name'] ?? '');
            $institution = !empty($_POST['institution']) ? trim($_POST['institution']) : null;
            $category = $_POST['category'] ?? 'general';
            $target_date = !empty($_POST['target_date']) ? $_POST['target_date'] : null;

            $allowedCategories = ['university', 'exam_prep', 'public_tender', 'general'];
            if (!in_array($category, $allowedCategories, true)) {
                $category = 'general';
            }

            if (!empty($name)) {
                $programModel = new StudyProgram();
                $programModel->create(Auth::id(), $name, $institution, $category, $target_date);
            }
            $redirect = $_POST['redirect_to'] ?? '/programs';
            header('Location: ' . $redirect);
            exit;
        }
    }

    public function update() {
        Auth::requirePermission('manage_programs');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            $name = trim($_POST['name'] ?? '');
            $institution = !empty($_POST['institution']) ? trim($_POST['institution']) : null;
            $category = $_POST['category'] ?? 'general';
            $target_date = !empty($_POST['target_date']) ? $_POST['target_date'] : null;
            $active = isset($_POST['active']) ? (int)$_POST['active'] : 1;

            if ($id > 0 && !empty($name)) {
                $programModel = new StudyProgram();
                $programModel->update($id, Auth::id(), $name, $institution, $category, $target_date, $active);
            }
            header('Location: /programs');
            exit;
        }
    }

    public function toggle() {
        Auth::requirePermission('manage_programs');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $programModel = new StudyProgram();
                $programModel->toggleActive($id, Auth::id());
            }
            header('Location: /programs');
            exit;
        }
    }

    public function delete() {
        Auth::requirePermission('manage_programs');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id = (int)($_POST['id'] ?? 0);
            if ($id > 0) {
                $programModel = new StudyProgram();
                $programModel->delete($id, Auth::id());
            }
            header('Location: /programs');
            exit;
        }
    }
}
