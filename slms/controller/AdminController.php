
<?php

class AdminController {

    private $db;
    private $user;
    private $academic;

    public function __construct($db) {
        $this->db = $db;
        $this->user = new User($db);
        $this->academic = new Academic($db);
    }

    // ==============================
    // ADMIN ACCESS CHECK
    // ==============================

    private function checkAdmin() {

        if (
            !isset($_SESSION['user_id']) ||
            !isset($_SESSION['role'])
        ) {
            header("Location: index.php?page=login");
            exit;
        }

        if ($_SESSION['role'] !== 'admin') {
            http_response_code(403);
            exit("Admin access only.");
        }
    }

    // ==============================
    // ADMIN DASHBOARD
    // ==============================

    public function index() {

        $this->checkAdmin();

        $users = $this->user->getAllUsers();

        $students = $this->user->getUsersByRole('student');

        $teachers = $this->user->getUsersByRole('teacher');

        $subjects = $this->academic->getSubjects();

        $enrollments = $this->academic->getEnrollments();

        $stats = [
            'users' => $this->user->getTotalUsers(),

            'students' => count($students),

            'teachers' => count($teachers),

            'subjects' => $this->academic->count('subjects'),

            'materials' => $this->academic->count('materials'),

            'activities' => $this->academic->count('activities'),

            'submissions' => $this->academic->count('submissions'),

            'enrollments' => $this->academic->count('enrollments')
        ];

        require 'view/admin.php';
    }

    // ==============================
    // CHANGE USER ROLE
    // ==============================

    public function changeRole() {

        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit("Method not allowed.");
        }

        $id = (int)($_POST['user_id'] ?? 0);

        $role = $_POST['role'] ?? '';

        if (
            $id > 0 &&
            $id !== (int)$_SESSION['user_id'] &&
            in_array($role, ['student', 'teacher', 'admin'], true)
        ) {

            $this->user->updateRole($id, $role);
        }

        header("Location: index.php?page=admin");
        exit;
    }

    // ==============================
    // DELETE USER
    // ==============================

    public function deleteUser() {

        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            exit("Method not allowed.");
        }

        $id = (int)($_POST['user_id'] ?? 0);

        if (
            $id > 0 &&
            $id !== (int)$_SESSION['user_id']
        ) {

            $this->user->deleteUser($id);
        }

        header("Location: index.php?page=admin");
        exit;
    }
}
