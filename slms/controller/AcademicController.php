
<?php

require_once 'model/User.php';

class AcademicController {

    private $db;
    private $academic;

    public function __construct($db) {
        $this->db = $db;
        $this->academic = new Academic($db);
    }

    // =====================================
    // ROLE CHECK
    // =====================================

    private function requireRole($roles) {

        if (
            !isset($_SESSION['user_id'], $_SESSION['role']) ||
            !in_array($_SESSION['role'], $roles, true)
        ) {
            http_response_code(403);
            exit("You are not authorized to access this feature.");
        }
    }

    // =====================================
    // SUBJECTS
    // =====================================

    public function subjects() {

        $this->requireRole(['admin', 'teacher', 'student']);

        $userId = $_SESSION['user_id'];
        $role = $_SESSION['role'];

        // Get subjects based on user role
        $subjects = $this->academic->getSubjects(
            $userId,
            $role
        );

        // Initialize dropdown data
        $students = [];
        $allSubjects = [];

        // Admin enrollment dropdown data
        if ($role === 'admin') {

            $userModel = new User($this->db);

            // Get all registered students
            $students = $userModel->getUsersByRole('student');

            // Get all available subjects
            $allSubjects = $this->academic->getSubjects();
        }

        require 'view/subjects.php';
    }

    public function addSubject() {

        $this->requireRole(['admin', 'teacher']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=subjects");
            exit;
        }

        $name = trim($_POST['subject_name'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($name === '') {
            exit("Subject name is required.");
        }

        $teacherId = $_SESSION['role'] === 'teacher'
            ? $_SESSION['user_id']
            : null;

        $this->academic->addSubject(
            $name,
            $description,
            $teacherId
        );

        header("Location: index.php?page=subjects");
        exit;
    }

    // =====================================
    // ENROLL STUDENT
    // =====================================

    public function enrollStudent() {

        $this->requireRole(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=admin");
            exit;
        }

        $studentId = (int)($_POST['student_id'] ?? 0);
        $subjectId = (int)($_POST['subject_id'] ?? 0);

        if ($studentId <= 0 || $subjectId <= 0) {

            $_SESSION['enrollment_message'] =
                "Please select a student and a subject.";

            $_SESSION['enrollment_type'] = "error";

            header("Location: index.php?page=admin");
            exit;
        }

        try {

            if ($this->academic->studentIsEnrolled(
                $studentId,
                $subjectId
            )) {

                $_SESSION['enrollment_message'] =
                    "This student is already enrolled in this subject.";

                $_SESSION['enrollment_type'] = "warning";

                header("Location: index.php?page=admin");
                exit;
            }

            $success = $this->academic->enrollStudent(
                $studentId,
                $subjectId
            );

            if ($success) {

                $_SESSION['enrollment_message'] =
                    "Student successfully enrolled in the selected subject!";

                $_SESSION['enrollment_type'] = "success";

            } else {

                $_SESSION['enrollment_message'] =
                    "Enrollment failed. Please check the selected student and subject.";

                $_SESSION['enrollment_type'] = "error";
            }

        } catch (PDOException $e) {

            error_log("Enrollment Error: " . $e->getMessage());

            $_SESSION['enrollment_message'] =
                "Database error occurred while enrolling the student.";

            $_SESSION['enrollment_type'] = "error";
        }

        header("Location: index.php?page=admin");
        exit;
    }

    // =====================================
    // MATERIALS
    // =====================================

    public function materials() {

        $this->requireRole(['admin', 'teacher', 'student']);

        $userId = $_SESSION['user_id'];
        $role = $_SESSION['role'];

        $materials = $this->academic->getMaterials(
            $userId,
            $role
        );

        $subjects = $this->academic->getSubjects(
            $userId,
            $role
        );

        require 'view/materials.php';
    }

    public function uploadMaterial() {

        $this->requireRole(['admin', 'teacher']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=materials");
            exit;
        }

        $subjectId = (int)($_POST['subject_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if ($subjectId <= 0 || $title === '') {
            exit("Please provide a valid subject and material title.");
        }

        if (
            $_SESSION['role'] === 'teacher' &&
            !$this->academic->teacherOwnsSubject(
                $subjectId,
                $_SESSION['user_id']
            )
        ) {
            http_response_code(403);
            exit("You cannot upload materials to another teacher's subject.");
        }

        $filePath = null;

        if (isset($_FILES['material_file'])) {

            $file = $_FILES['material_file'];

            if ($file['error'] === UPLOAD_ERR_OK) {

                $allowed = [
                    'pdf', 'doc', 'docx',
                    'ppt', 'pptx', 'xls', 'xlsx',
                    'jpg', 'jpeg', 'png'
                ];

                $extension = strtolower(
                    pathinfo($file['name'], PATHINFO_EXTENSION)
                );

                if (!in_array($extension, $allowed, true)) {
                    exit("This file type is not allowed.");
                }

                if ($file['size'] > 10 * 1024 * 1024) {
                    exit("File size must not exceed 10MB.");
                }

                $directory = __DIR__ . '/../uploads/materials/';

                if (
                    !is_dir($directory) &&
                    !mkdir($directory, 0755, true)
                ) {
                    exit("Unable to create upload directory.");
                }

                $newName = bin2hex(random_bytes(16))
                    . '.' . $extension;

                if (!move_uploaded_file(
                    $file['tmp_name'],
                    $directory . $newName
                )) {
                    exit("Unable to upload the file.");
                }

                $filePath = 'uploads/materials/' . $newName;

            } elseif ($file['error'] !== UPLOAD_ERR_NO_FILE) {

                exit("There was a problem uploading the file.");
            }
        }

        $this->academic->addMaterial(
            $subjectId,
            $title,
            $description,
            $filePath
        );

        header("Location: index.php?page=materials");
        exit;
    }

    // =====================================
    // ACTIVITIES AND QUIZZES
    // =====================================

    public function activities() {

        $this->requireRole(['admin', 'teacher', 'student']);

        $userId = $_SESSION['user_id'];
        $role = $_SESSION['role'];

        $activities = $this->academic->getActivities(
            $userId,
            $role
        );

        $subjects = $this->academic->getSubjects(
            $userId,
            $role
        );

        require 'view/activities.php';
    }

    public function addActivity() {

        $this->requireRole(['admin', 'teacher']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=activities");
            exit;
        }

        $subjectId = (int)($_POST['subject_id'] ?? 0);
        $title = trim($_POST['title'] ?? '');
        $description = trim($_POST['description'] ?? '');
        $type = $_POST['type'] ?? 'assignment';
        $points = (float)($_POST['points'] ?? 100);
        $dueDate = trim($_POST['due_date'] ?? '');

        if (
            $subjectId <= 0 ||
            $title === '' ||
            !in_array($type, ['assignment', 'quiz'], true) ||
            $points <= 0 ||
            $dueDate === ''
        ) {
            exit("Please complete all required activity fields.");
        }

        if (
            $_SESSION['role'] === 'teacher' &&
            !$this->academic->teacherOwnsSubject(
                $subjectId,
                $_SESSION['user_id']
            )
        ) {
            http_response_code(403);
            exit("You cannot create activities for another teacher's subject.");
        }

        $this->academic->addActivity(
            $subjectId,
            $title,
            $description,
            $type,
            $points,
            $dueDate
        );

        header("Location: index.php?page=activities");
        exit;
    }

    // =====================================
    // STUDENT SUBMISSION
    // =====================================

    public function submitActivity() {

        $this->requireRole(['student']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=activities");
            exit;
        }

        $activityId = (int)($_POST['activity_id'] ?? 0);
        $answer = trim($_POST['answer'] ?? '');
        $filePath = null;

        if ($activityId <= 0) {
            exit("Invalid activity.");
        }

        if (!$this->academic->studentCanAccessActivity(
            $activityId,
            $_SESSION['user_id']
        )) {
            http_response_code(403);
            exit("You are not enrolled in this activity's subject.");
        }

        if (isset($_FILES['submission_file'])) {

            $file = $_FILES['submission_file'];

            if ($file['error'] === UPLOAD_ERR_OK) {

                $allowed = [
                    'pdf', 'doc', 'docx',
                    'jpg', 'jpeg', 'png', 'txt'
                ];

                $extension = strtolower(
                    pathinfo($file['name'], PATHINFO_EXTENSION)
                );

                if (!in_array($extension, $allowed, true)) {
                    exit("This submission file type is not allowed.");
                }

                if ($file['size'] > 10 * 1024 * 1024) {
                    exit("Submission file must not exceed 10MB.");
                }

                $directory = __DIR__ . '/../uploads/submissions/';

                if (
                    !is_dir($directory) &&
                    !mkdir($directory, 0755, true)
                ) {
                    exit("Unable to create submission directory.");
                }

                $newName = bin2hex(random_bytes(16))
                    . '.' . $extension;

                if (!move_uploaded_file(
                    $file['tmp_name'],
                    $directory . $newName
                )) {
                    exit("Unable to upload submission file.");
                }

                $filePath = 'uploads/submissions/' . $newName;

            } elseif ($file['error'] !== UPLOAD_ERR_NO_FILE) {

                exit("There was a problem uploading your submission.");
            }
        }

        if ($answer === '' && $filePath === null) {
            exit("Please enter an answer or attach a file.");
        }

        $this->academic->submitActivity(
            $activityId,
            $_SESSION['user_id'],
            $answer,
            $filePath
        );

        header("Location: index.php?page=activities");
        exit;
    }

    // =====================================
    // SUBMISSION REVIEW
    // =====================================

    public function submissions() {

        $this->requireRole(['admin', 'teacher']);

        $teacherId = $_SESSION['role'] === 'teacher'
            ? $_SESSION['user_id']
            : null;

        $submissions = $this->academic->getSubmissions(
            $teacherId
        );

        require 'view/submissions.php';
    }

    // =====================================
    // GRADE SUBMISSION
    // =====================================

    public function gradeSubmission() {

        $this->requireRole(['admin', 'teacher']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=submissions");
            exit;
        }

        $id = (int)($_POST['submission_id'] ?? 0);
        $score = (float)($_POST['score'] ?? -1);
        $feedback = trim($_POST['feedback'] ?? '');

        if ($id <= 0 || $score < 0) {
            exit("Invalid submission or grade.");
        }

        if (
            $_SESSION['role'] === 'teacher' &&
            !$this->academic->teacherOwnsSubmission(
                $id,
                $_SESSION['user_id']
            )
        ) {
            http_response_code(403);
            exit("You cannot grade another teacher's submission.");
        }

        $this->academic->gradeSubmission(
            $id,
            $score,
            $feedback
        );

        header("Location: index.php?page=submissions");
        exit;
    }

    // =====================================
    // STUDENT GRADES
    // =====================================

    public function grades() {

        $this->requireRole(['student']);

        $grades = $this->academic->getGrades(
            $_SESSION['user_id']
        );

        require 'view/grades.php';
    }

    // =====================================
    // ANNOUNCEMENTS
    // =====================================

    public function announcements() {

        $this->requireRole(['admin', 'teacher', 'student']);

        $announcements = $this->academic->getAnnouncements();

        require 'view/announcements.php';
    }

    public function addAnnouncement() {

        $this->requireRole(['admin', 'teacher']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=announcements");
            exit;
        }

        $title = trim($_POST['title'] ?? '');
        $content = trim($_POST['content'] ?? '');

        if ($title === '' || $content === '') {
            exit("Announcement title and content are required.");
        }

        $this->academic->addAnnouncement(
            $_SESSION['user_id'],
            $title,
            $content
        );

        header("Location: index.php?page=announcements");
        exit;
    }

    // =====================================
    // ADMIN DASHBOARD
    // =====================================

    public function admin() {

        $this->requireRole(['admin']);

        $userModel = new User($this->db);

        $users = $userModel->getAllUsers();
        $students = $userModel->getUsersByRole('student');
        $teachers = $userModel->getUsersByRole('teacher');

        $subjects = $this->academic->getSubjects();
        $enrollments = $this->academic->getAllEnrollments();

        $stats = [
            'users' => count($users),
            'students' => count($students),
            'teachers' => count($teachers),
            'subjects' => count($subjects),
            'materials' => $this->academic->countMaterials(),
            'activities' => $this->academic->countActivities(),
            'submissions' => $this->academic->countSubmissions(),
            'enrollments' => count($enrollments)
        ];

        require 'view/admin.php';
    }

    // =====================================
    // CHANGE USER ROLE
    // =====================================

    public function changeRole() {

        $this->requireRole(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=admin");
            exit;
        }

        $userId = (int)($_POST['user_id'] ?? 0);
        $role = $_POST['role'] ?? '';

        if (
            $userId > 0 &&
            $userId !== (int)$_SESSION['user_id'] &&
            in_array($role, ['admin', 'teacher', 'student'], true)
        ) {
            $userModel = new User($this->db);
            $userModel->updateUserRole($userId, $role);
        }

        header("Location: index.php?page=admin");
        exit;
    }

    // =====================================
    // DELETE USER
    // =====================================

    public function deleteUser() {

        $this->requireRole(['admin']);

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: index.php?page=admin");
            exit;
        }

        $userId = (int)($_POST['user_id'] ?? 0);

        if (
            $userId > 0 &&
            $userId !== (int)$_SESSION['user_id']
        ) {
            $userModel = new User($this->db);
            $userModel->deleteUser($userId);
        }

        header("Location: index.php?page=admin");
        exit;
    }
}
