<?php
require_once __DIR__ . '/../models/Subject.php';
require_once __DIR__ . '/../models/StudySession.php';
require_once __DIR__ . '/../models/SubjectGoal.php';

class DashboardController extends Controller {
    public function index() {
        Auth::requireLogin();
        $userId = Auth::id();
        $subjectModel = new Subject();
        $sessionModel = new StudySession();
        $goalModel = new SubjectGoal();

        $subjects = $subjectModel->getAllByUser($userId);
        $weeklyStats = $sessionModel->getTotalMinutesByUserAndWeek($userId);

        $totalWeeklyMinutes = 0;
        foreach ($weeklyStats as $stat) {
            $totalWeeklyMinutes += (int)$stat['total_minutes'];
        }
        $hours = floor($totalWeeklyMinutes / 60);
        $minutes = $totalWeeklyMinutes % 60;
        $formattedWeeklyTime = "{$hours}h {$minutes}m";

        $totalGoalHours = $goalModel->getTotalWeeklyGoalHours($userId);
        $goalWholeHours = floor($totalGoalHours);
        $goalMinutes = round(($totalGoalHours - $goalWholeHours) * 60);
        $formattedGoalTime = sprintf("%dh %02dm", $goalWholeHours, $goalMinutes);

        $totalGoalMinutes = $totalGoalHours * 60;
        $goalProgressPercent = $totalGoalMinutes > 0
            ? min(100, round(($totalWeeklyMinutes / $totalGoalMinutes) * 100))
            : 0;

        $this->view('dashboard/index', [
            'user_name' => $_SESSION['user_name'],
            'subjects' => $subjects,
            'weekly_stats' => $weeklyStats,
            'formatted_weekly_time' => $formattedWeeklyTime,
            'formatted_goal_time' => $formattedGoalTime,
            'total_goal_hours' => $totalGoalHours,
            'goal_progress_percent' => $goalProgressPercent
        ]);
    }
}
