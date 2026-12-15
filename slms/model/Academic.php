
<?php

class Academic {

    private $db;

    public function __construct($db) {
        $this->db = $db;
    }

    // =====================================
    // SUBJECTS
    // =====================================

    public function getSubjects($userId = null, $role = null) {

        if ($role === 'student') {

            $stmt = $this->db->prepare(
                "SELECT s.*
                 FROM subjects s
                 INNER JOIN enrollments e ON s.id = e.subject_id
                 WHERE e.student_id = ?
                 ORDER BY s.subject_name"
            );

            $stmt->execute([$userId]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        if ($role === 'teacher') {

            $stmt = $this->db->prepare(
                "SELECT *
                 FROM subjects
                 WHERE teacher_id = ?
                 ORDER BY id DESC"
            );

            $stmt->execute([$userId]);

            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        }

        return $this->db->query(
            "SELECT * FROM subjects ORDER BY id DESC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addSubject($name, $description, $teacherId) {

        $stmt = $this->db->prepare(
            "INSERT INTO subjects
             (subject_name, description, teacher_id)
             VALUES (?, ?, ?)"
        );

        return $stmt->execute([
            $name,
            $description,
            $teacherId
        ]);
    }

    public function teacherOwnsSubject($subjectId, $teacherId) {

        $stmt = $this->db->prepare(
            "SELECT id
             FROM subjects
             WHERE id = ? AND teacher_id = ?"
        );

        $stmt->execute([
            $subjectId,
            $teacherId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    public function deleteSubject($id) {

        $stmt = $this->db->prepare(
            "DELETE FROM subjects WHERE id = ?"
        );

        return $stmt->execute([$id]);
    }


    // =====================================
    // ENROLLMENTS
    // =====================================

    public function enrollStudent($studentId, $subjectId) {

        // Validate student
        $studentStmt = $this->db->prepare(
            "SELECT id
             FROM users
             WHERE id = ? AND role = 'student'"
        );

        $studentStmt->execute([$studentId]);

        if (!$studentStmt->fetch(PDO::FETCH_ASSOC)) {
            return false;
        }

        // Validate subject
        $subjectStmt = $this->db->prepare(
            "SELECT id
             FROM subjects
             WHERE id = ?"
        );

        $subjectStmt->execute([$subjectId]);

        if (!$subjectStmt->fetch(PDO::FETCH_ASSOC)) {
            return false;
        }

        // Prevent duplicate enrollment
        if ($this->studentIsEnrolled($studentId, $subjectId)) {
            return false;
        }

        // Save enrollment
        $stmt = $this->db->prepare(
            "INSERT INTO enrollments
             (student_id, subject_id)
             VALUES (?, ?)"
        );

        return $stmt->execute([
            $studentId,
            $subjectId
        ]);
    }

    public function getEnrollments() {

        return $this->db->query(
            "SELECT e.id,
                    u.name AS student,
                    s.subject_name,
                    e.enrolled_at
             FROM enrollments e
             INNER JOIN users u ON e.student_id = u.id
             INNER JOIN subjects s ON e.subject_id = s.id
             ORDER BY e.id DESC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function getAllEnrollments() {
        return $this->getEnrollments();
    }

    public function studentIsEnrolled($studentId, $subjectId) {

        $stmt = $this->db->prepare(
            "SELECT id
             FROM enrollments
             WHERE student_id = ?
             AND subject_id = ?"
        );

        $stmt->execute([
            $studentId,
            $subjectId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }


    // =====================================
    // MATERIALS
    // =====================================

    public function getMaterials($userId = null, $role = null) {

        $sql = "SELECT m.*, s.subject_name
                FROM materials m
                INNER JOIN subjects s ON m.subject_id = s.id";

        $params = [];

        if ($role === 'student') {

            $sql .= " INNER JOIN enrollments e
                      ON e.subject_id = s.id
                      WHERE e.student_id = ?";

            $params[] = $userId;

        } elseif ($role === 'teacher') {

            $sql .= " WHERE s.teacher_id = ?";

            $params[] = $userId;
        }

        $sql .= " ORDER BY m.uploaded_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addMaterial(
        $subjectId,
        $title,
        $description,
        $file
    ) {

        $stmt = $this->db->prepare(
            "INSERT INTO materials
             (subject_id, title, description, file_path)
             VALUES (?, ?, ?, ?)"
        );

        return $stmt->execute([
            $subjectId,
            $title,
            $description,
            $file
        ]);
    }


    // =====================================
    // ACTIVITIES AND QUIZZES
    // =====================================

    public function getActivities($userId = null, $role = null) {

        $sql = "SELECT a.*, s.subject_name
                FROM activities a
                INNER JOIN subjects s ON a.subject_id = s.id";

        $params = [];

        if ($role === 'student') {

            $sql .= " INNER JOIN enrollments e
                      ON e.subject_id = s.id
                      WHERE e.student_id = ?";

            $params[] = $userId;

        } elseif ($role === 'teacher') {

            $sql .= " WHERE s.teacher_id = ?";

            $params[] = $userId;
        }

        $sql .= " ORDER BY a.due_date ASC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addActivity(
        $subjectId,
        $title,
        $description,
        $type,
        $points,
        $dueDate
    ) {

        $stmt = $this->db->prepare(
            "INSERT INTO activities
             (subject_id, title, description, type,
              total_points, due_date)
             VALUES (?, ?, ?, ?, ?, ?)"
        );

        return $stmt->execute([
            $subjectId,
            $title,
            $description,
            $type,
            $points,
            $dueDate
        ]);
    }

    public function teacherOwnsActivity($activityId, $teacherId) {

        $stmt = $this->db->prepare(
            "SELECT a.id
             FROM activities a
             INNER JOIN subjects s ON a.subject_id = s.id
             WHERE a.id = ? AND s.teacher_id = ?"
        );

        $stmt->execute([
            $activityId,
            $teacherId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }

    public function studentCanAccessActivity($activityId, $studentId) {

        $stmt = $this->db->prepare(
            "SELECT a.id
             FROM activities a
             INNER JOIN enrollments e
                ON e.subject_id = a.subject_id
             WHERE a.id = ?
             AND e.student_id = ?"
        );

        $stmt->execute([
            $activityId,
            $studentId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }


    // =====================================
    // STUDENT SUBMISSIONS
    // =====================================

    public function submitActivity(
        $activityId,
        $studentId,
        $answer,
        $file
    ) {

        $stmt = $this->db->prepare(
            "INSERT INTO submissions
             (activity_id, student_id, answer, file_path,
              status, submitted_at)
             VALUES (?, ?, ?, ?, 'submitted', NOW())

             ON DUPLICATE KEY UPDATE
             answer = VALUES(answer),
             file_path = VALUES(file_path),
             status = 'submitted',
             submitted_at = NOW()"
        );

        return $stmt->execute([
            $activityId,
            $studentId,
            $answer,
            $file
        ]);
    }


    // =====================================
    // GET SUBMISSIONS
    // =====================================

    public function getSubmissions($teacherId = null) {

        $sql = "SELECT sub.*,
                       u.name AS student_name,
                       a.title,
                       a.total_points,
                       s.subject_name
                FROM submissions sub
                INNER JOIN users u ON sub.student_id = u.id
                INNER JOIN activities a ON sub.activity_id = a.id
                INNER JOIN subjects s ON a.subject_id = s.id";

        $params = [];

        if ($teacherId !== null) {
            $sql .= " WHERE s.teacher_id = ?";
            $params[] = $teacherId;
        }

        $sql .= " ORDER BY sub.submitted_at DESC";

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function teacherOwnsSubmission($submissionId, $teacherId) {

        $stmt = $this->db->prepare(
            "SELECT sub.id
             FROM submissions sub
             INNER JOIN activities a ON sub.activity_id = a.id
             INNER JOIN subjects s ON a.subject_id = s.id
             WHERE sub.id = ? AND s.teacher_id = ?"
        );

        $stmt->execute([
            $submissionId,
            $teacherId
        ]);

        return $stmt->fetch(PDO::FETCH_ASSOC) !== false;
    }


    // =====================================
    // GRADING
    // =====================================

    public function gradeSubmission($id, $score, $feedback) {

        $stmt = $this->db->prepare(
            "UPDATE submissions
             SET score = ?,
                 feedback = ?,
                 status = 'graded'
             WHERE id = ?"
        );

        return $stmt->execute([
            $score,
            $feedback,
            $id
        ]);
    }


    // =====================================
    // STUDENT GRADES
    // =====================================

    public function getGrades($studentId) {

        $stmt = $this->db->prepare(
            "SELECT sub.*,
                    a.title,
                    a.total_points,
                    s.subject_name
             FROM submissions sub
             INNER JOIN activities a ON sub.activity_id = a.id
             INNER JOIN subjects s ON a.subject_id = s.id
             WHERE sub.student_id = ?
             ORDER BY sub.id DESC"
        );

        $stmt->execute([$studentId]);

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }


    // =====================================
    // ANNOUNCEMENTS
    // =====================================

    public function getAnnouncements() {

        return $this->db->query(
            "SELECT a.*, u.name AS author
             FROM announcements a
             LEFT JOIN users u ON a.user_id = u.id
             ORDER BY a.created_at DESC"
        )->fetchAll(PDO::FETCH_ASSOC);
    }

    public function addAnnouncement($userId, $title, $content) {

        $stmt = $this->db->prepare(
            "INSERT INTO announcements
             (user_id, title, content)
             VALUES (?, ?, ?)"
        );

        return $stmt->execute([
            $userId,
            $title,
            $content
        ]);
    }


    // =====================================
    // DASHBOARD COUNTS
    // =====================================

    public function count($table) {

        $allowed = [
            'subjects',
            'materials',
            'activities',
            'announcements',
            'submissions',
            'enrollments'
        ];

        if (!in_array($table, $allowed, true)) {
            return 0;
        }

        return $this->db->query(
            "SELECT COUNT(*) FROM `$table`"
        )->fetchColumn();
    }

    public function countMaterials() {
        return $this->count('materials');
    }

    public function countActivities() {
        return $this->count('activities');
    }

    public function countSubmissions() {
        return $this->count('submissions');
    }

}
