
<?php

class DashboardController {

    private $user;
    private $academic;

    public function __construct($db) {
        $this->user = new User($db);
        $this->academic = new Academic($db);
    }

    public function index() {

        // CHECK LOGIN
        if (
            !isset($_SESSION['user_id']) ||
            !isset($_SESSION['role'])
        ) {
            header("Location: index.php?page=login");
            exit;
        }

        $userId = $_SESSION['user_id'];
        $role = $_SESSION['role'];

        // ADMIN DASHBOARD
        if ($role === 'admin') {
            header("Location: index.php?page=admin");
            exit;
        }

        // ALLOW ONLY TEACHER AND STUDENT
        if (!in_array($role, ['teacher', 'student'], true)) {
            http_response_code(403);
            exit("Access denied.");
        }

        // GET DASHBOARD DATA
        $data = [

            'subjects' => $this->academic->getSubjects(
                $userId,
                $role
            ),

            'materials' => $this->academic->getMaterials(
                $userId,
                $role
            ),

            'activities' => $this->academic->getActivities(
                $userId,
                $role
            ),

            'announcements' => $this->academic->getAnnouncements(),

            'submissions' => $role === 'teacher'
                ? $this->academic->getSubmissions($userId)
                : [],

            'grades' => $role === 'student'
                ? $this->academic->getGrades($userId)
                : []
        ];

        // =====================================
        // STUDENT TO-DO LIST
        // =====================================

        $todo = [];
        $todoCompleted = [];

        $todoSummary = [
            'pending' => 0,
            'completed' => 0,
            'overdue' => 0
        ];

        if ($role === 'student') {

            // GET SUBMITTED ACTIVITY IDS
            $submittedActivities = [];

            foreach ($data['grades'] as $grade) {
                if (isset($grade['activity_id'])) {
                    $submittedActivities[
                        $grade['activity_id']
                    ] = true;
                }
            }

            // CHECK EACH ACTIVITY
            $now = new DateTime();

            foreach ($data['activities'] as $activity) {

                $activityId = $activity['id'];

                // ALREADY SUBMITTED
                if (isset($submittedActivities[$activityId])) {

                    $activity['todo_status'] = 'completed';

                    $todoCompleted[] = $activity;

                    $todoSummary['completed']++;

                    continue;
                }

                // NOT YET SUBMITTED
                $dueDate = $activity['due_date'] ?? null;

                $isOverdue = false;

                if (!empty($dueDate)) {
                    try {
                        $due = new DateTime($dueDate);
                        $isOverdue = $due < $now;
                    } catch (Exception $e) {
                        $isOverdue = false;
                    }
                }

                if ($isOverdue) {

                    $activity['todo_status'] = 'overdue';

                    $todoSummary['overdue']++;

                } else {

                    $activity['todo_status'] = 'pending';

                    $todoSummary['pending']++;
                }

                $todo[] = $activity;
            }
        }

        // ADD TO DASHBOARD DATA
        $data['todo'] = $todo;
        $data['todoCompleted'] = $todoCompleted;
        $data['todoSummary'] = $todoSummary;

        // TEACHER AND STUDENT USE THE SAME VIEW
        require 'view/dashboard.php';
    }
}
