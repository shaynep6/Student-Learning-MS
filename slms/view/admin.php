
<?php
$name = $_SESSION['name'] ?? 'User';
$currentPage = $_GET['page'] ?? 'admin';

$enrollmentMessage = $_SESSION['enrollment_message'] ?? '';
$enrollmentType = $_SESSION['enrollment_type'] ?? 'success';

unset($_SESSION['enrollment_message']);
unset($_SESSION['enrollment_type']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard | Learnova</title>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: Arial, sans-serif;
    background: #f6f7fb;
    color: #25253d;
}

a {
    text-decoration: none;
    color: inherit;
}

/* SIDEBAR */
.sidebar {
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    width: 255px;
    background: #191a35;
    color: white;
    padding: 27px 16px;
    overflow-y: auto;
    overflow-x: hidden;
    display: flex;
    flex-direction: column;
}

.logo {
    font-size: 27px;
    font-weight: 800;
    padding: 0 15px 38px;
    flex-shrink: 0;
}

.logo span {
    color: #a99aff;
}

.menu-title {
    font-size: 10px;
    color: #85859e;
    letter-spacing: 2px;
    padding: 0 15px 14px;
    flex-shrink: 0;
}

.nav-menu {
    display: flex;
    flex-direction: column;
    gap: 0;
    width: 100%;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 13px;
    width: 100%;
    height: 46px;
    min-height: 46px;
    padding: 0 14px;
    color: #b8b8cf;
    border-radius: 10px;
    margin-bottom: 7px;
    font-size: 13px;
    line-height: 1.4;
    transition: .2s;
    flex-shrink: 0;
}

.nav-link:hover,
.nav-link.active {
    background: #39345f;
    color: white;
}

.nav-icon {
    flex: 0 0 23px;
    width: 23px;
    height: 23px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}

.nav-link span:last-child {
    flex: 1;
    min-width: 0;
}

.bottom {
    margin-top: auto;
    border-top: 1px solid #383850;
    padding-top: 15px;
    display: flex;
    flex-direction: column;
    flex-shrink: 0;
}

.bottom .nav-link:last-child {
    margin-bottom: 0;
}

/* MAIN */
.main {
    margin-left: 255px;
    min-height: 100vh;
}

.topbar {
    height: 76px;
    background: white;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 35px;
    border-bottom: 1px solid #eee;
}

.topbar small {
    color: #999;
    font-size: 12px;
}

.user {
    display: flex;
    gap: 12px;
    align-items: center;
    font-size: 13px;
}

.avatar {
    background: #eeeaff;
    color: #715be7;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
}

.content {
    padding: 32px 35px;
}

.heading {
    margin-bottom: 25px;
}

.heading h1 {
    font-size: 26px;
    margin-bottom: 9px;
}

.heading p {
    font-size: 13px;
    color: #9292a4;
}

/* STATISTICS */
.stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 17px;
}

.stat {
    background: white;
    border: 1px solid #eee;
    border-radius: 13px;
    padding: 22px;
    min-width: 0;
}

.stat small {
    color: #9292a5;
    font-size: 12px;
}

.stat h2 {
    font-size: 28px;
    margin-top: 13px;
}

.stat-icon {
    width: 40px;
    height: 40px;
    border-radius: 11px;
    background: #eeeaff;
    color: #715be7;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    margin-bottom: 15px;
}

/* PANELS */
.panel {
    background: white;
    border: 1px solid #eee;
    border-radius: 14px;
    padding: 24px;
    margin-top: 22px;
}

.panel h3 {
    font-size: 16px;
    margin-bottom: 20px;
}

.table-wrap {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 650px;
}

th {
    text-align: left;
    color: #9292a5;
    font-size: 10px;
    padding: 13px;
    border-bottom: 1px solid #eee;
}

td {
    padding: 14px 13px;
    border-bottom: 1px solid #f0f0f4;
    font-size: 12px;
}

.badge {
    display: inline-block;
    background: #eeeaff;
    color: #715be7;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
}

/* FORMS */
input,
select {
    padding: 8px;
    border: 1px solid #e3e3eb;
    border-radius: 7px;
    font-size: 11px;
    max-width: 115px;
}

button,
.btn {
    background: #715be7;
    color: white;
    padding: 9px 12px;
    border: 0;
    border-radius: 7px;
    font-size: 11px;
    font-weight: bold;
    cursor: pointer;
}

button:hover,
.btn:hover {
    background: #5943c5;
}

.delete {
    background: #e74c3c;
}

.delete:hover {
    background: #c0392b;
}

/* ENROLLMENT */
.enrollment-form {
    display: grid;
    grid-template-columns: 1fr 1fr auto;
    gap: 12px;
    align-items: end;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.form-group label {
    font-size: 12px;
    font-weight: bold;
    color: #77778c;
}

.enrollment-form select {
    width: 100%;
    max-width: none;
    padding: 12px;
    font-size: 13px;
    background: white;
}

.enrollment-form button {
    height: 40px;
    padding: 0 20px;
    font-size: 12px;
}

.alert {
    padding: 13px 16px;
    border-radius: 8px;
    margin-bottom: 18px;
    font-size: 13px;
}

.alert.success {
    background: #e6f7ed;
    color: #21834b;
}

.alert.error {
    background: #fdeaea;
    color: #c0392b;
}

.alert.warning {
    background: #fff4dc;
    color: #a66b00;
}

.empty {
    text-align: center;
    padding: 25px;
    color: #999;
    font-size: 12px;
}

/* RESPONSIVE */
@media(max-width:1100px) {
    .stats {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width:800px) {
    .content {
        padding: 25px 20px;
    }
}

@media(max-width:650px) {
    .sidebar {
        width: 72px;
        padding: 20px 7px;
    }

    .logo {
        font-size: 0;
        padding: 10px 5px 30px;
    }

    .logo:first-letter {
        font-size: 25px;
    }

    .menu-title,
    .nav-link span:last-child {
        display: none;
    }

    .nav-link {
        justify-content: center;
        padding: 0;
    }

    .nav-icon {
        flex-basis: auto;
    }

    .bottom {
        margin-top: auto;
    }

    .main {
        margin-left: 72px;
    }

    .content {
        padding: 20px 13px;
    }

    .topbar {
        padding: 0 13px;
    }

    .stats {
        grid-template-columns: 1fr;
    }

    .panel {
        padding: 18px;
    }

    .enrollment-form {
        grid-template-columns: 1fr;
    }

    .enrollment-form button {
        width: 100%;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">learnova<span>.</span></div>

    <div class="menu-title">ADMINISTRATION</div>

    <nav class="nav-menu">

        <a href="index.php?page=dashboard"
           class="nav-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <span class="nav-icon">▦</span>
            <span>Dashboard</span>
        </a>

        <a href="index.php?page=admin"
           class="nav-link <?= $currentPage === 'admin' ? 'active' : '' ?>">
            <span class="nav-icon">⚙</span>
            <span>System Management</span>
        </a>

        <a href="index.php?page=subjects"
           class="nav-link <?= $currentPage === 'subjects' ? 'active' : '' ?>">
            <span class="nav-icon">▣</span>
            <span>Subjects & Classes</span>
        </a>

        <a href="index.php?page=materials"
           class="nav-link <?= $currentPage === 'materials' ? 'active' : '' ?>">
            <span class="nav-icon">▤</span>
            <span>Learning Materials</span>
        </a>

        <a href="index.php?page=activities"
           class="nav-link <?= $currentPage === 'activities' ? 'active' : '' ?>">
            <span class="nav-icon">▧</span>
            <span>Assignments & Quizzes</span>
        </a>

        <a href="index.php?page=submissions"
           class="nav-link <?= in_array($currentPage, ['submissions', 'gradeSubmission'], true) ? 'active' : '' ?>">
            <span class="nav-icon">✓</span>
            <span>Student Submissions</span>
        </a>

        <a href="index.php?page=announcements"
           class="nav-link <?= in_array($currentPage, ['announcements', 'addAnnouncement'], true) ? 'active' : '' ?>">
            <span class="nav-icon">♧</span>
            <span>Announcements</span>
        </a>

    </nav>

    <div class="bottom">

        <a href="index.php?page=profile"
           class="nav-link <?= $currentPage === 'profile' ? 'active' : '' ?>">
            <span class="nav-icon">♙</span>
            <span>My Profile</span>
        </a>

        <a href="index.php?page=logout" class="nav-link">
            <span class="nav-icon">↪</span>
            <span>Log Out</span>
        </a>

    </div>

</aside>

<main class="main">

    <header class="topbar">

        <small>LEARNOVA / ADMIN MANAGEMENT</small>

        <div class="user">

            <div class="avatar">
                <?= htmlspecialchars(strtoupper(substr($name, 0, 1))) ?>
            </div>

            <div>
                <strong><?= htmlspecialchars($name) ?></strong><br>
                <small>Administrator</small>
            </div>

        </div>

    </header>

    <div class="content">

        <div class="heading">
            <h1>System Management</h1>
            <p>
                Manage your school's accounts, subjects,
                academic resources, and system records.
            </p>
        </div>

        <!-- STATISTICS -->
        <div class="stats">

            <div class="stat">
                <div class="stat-icon">♙</div>
                <small>Total Registered Users</small>
                <h2><?= (int)$stats['users'] ?></h2>
            </div>

            <div class="stat">
                <div class="stat-icon">♧</div>
                <small>Total Students</small>
                <h2><?= (int)$stats['students'] ?></h2>
            </div>

            <div class="stat">
                <div class="stat-icon">♙</div>
                <small>Total Teachers</small>
                <h2><?= (int)$stats['teachers'] ?></h2>
            </div>

            <div class="stat">
                <div class="stat-icon">▣</div>
                <small>Total Subjects</small>
                <h2><?= (int)$stats['subjects'] ?></h2>
            </div>

            <div class="stat">
                <div class="stat-icon">▤</div>
                <small>Learning Materials</small>
                <h2><?= (int)$stats['materials'] ?></h2>
            </div>

            <div class="stat">
                <div class="stat-icon">▧</div>
                <small>Activities</small>
                <h2><?= (int)$stats['activities'] ?></h2>
            </div>

            <div class="stat">
                <div class="stat-icon">✓</div>
                <small>Submissions</small>
                <h2><?= (int)$stats['submissions'] ?></h2>
            </div>

            <div class="stat">
                <div class="stat-icon">▣</div>
                <small>Student Enrollments</small>
                <h2><?= (int)$stats['enrollments'] ?></h2>
            </div>

        </div>

        <!-- USER ACCOUNT MANAGEMENT -->
        <div class="panel">

            <h3>User Account Management</h3>

            <div class="table-wrap">

                <table>
                    <thead>
                        <tr>
                            <th>NAME</th>
                            <th>EMAIL ADDRESS</th>
                            <th>ROLE</th>
                            <th>DATE REGISTERED</th>
                            <th>UPDATE ROLE</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($users)): ?>

                        <?php foreach ($users as $user): ?>

                            <tr>

                                <td>
                                    <strong><?= htmlspecialchars($user['name']) ?></strong>
                                </td>

                                <td><?= htmlspecialchars($user['email']) ?></td>

                                <td>
                                    <span class="badge">
                                        <?= htmlspecialchars(ucfirst($user['role'])) ?>
                                    </span>
                                </td>

                                <td>
                                    <?= htmlspecialchars($user['created_at'] ?? '') ?>
                                </td>

                                <td>

                                    <?php if ((int)$user['id'] !== (int)$_SESSION['user_id']): ?>

                                        <form method="POST" action="index.php?page=changeRole">

                                            <input type="hidden" name="user_id"
                                                   value="<?= (int)$user['id'] ?>">

                                            <select name="role">

                                                <option value="student"
                                                    <?= $user['role'] === 'student' ? 'selected' : '' ?>>
                                                    Student
                                                </option>

                                                <option value="teacher"
                                                    <?= $user['role'] === 'teacher' ? 'selected' : '' ?>>
                                                    Teacher
                                                </option>

                                                <option value="admin"
                                                    <?= $user['role'] === 'admin' ? 'selected' : '' ?>>
                                                    Admin
                                                </option>

                                            </select>

                                            <button type="submit">Update</button>

                                        </form>

                                    <?php else: ?>

                                        <span class="badge">Current Admin</span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?php if ((int)$user['id'] !== (int)$_SESSION['user_id']): ?>

                                        <form method="POST"
                                              action="index.php?page=deleteUser"
                                              onsubmit="return confirm('Are you sure you want to delete this account?')">

                                            <input type="hidden" name="user_id"
                                                   value="<?= (int)$user['id'] ?>">

                                            <button type="submit" class="delete">
                                                Delete
                                            </button>

                                        </form>

                                    <?php endif; ?>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="6" class="empty">No user accounts found.</td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>

            </div>

        </div>

        <!-- SUBJECT RECORDS -->
        <div class="panel">

            <h3>Subject and Class Records</h3>

            <div class="table-wrap">

                <table>
                    <thead>
                        <tr>
                            <th>SUBJECT</th>
                            <th>DESCRIPTION</th>
                            <th>TEACHER ID</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($subjects)): ?>

                        <?php foreach ($subjects as $subject): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars($subject['subject_name']) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($subject['description'] ?? '') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars((string)($subject['teacher_id'] ?? 'Not assigned')) ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="3" class="empty">No subjects created yet.</td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>

            </div>

        </div>

        <!-- ENROLLMENT FORM -->
        <div class="panel">

            <h3>Enroll Student to Subject</h3>

            <?php if ($enrollmentMessage !== ''): ?>

                <div class="alert <?= htmlspecialchars($enrollmentType) ?>">
                    <?= htmlspecialchars($enrollmentMessage) ?>
                </div>

            <?php endif; ?>

            <form method="POST"
                  action="index.php?page=enrollStudent"
                  class="enrollment-form">

                <div class="form-group">

                    <label for="student_id">Select Student</label>

                    <select name="student_id" id="student_id" required>

                        <option value="">Choose Student</option>

                        <?php foreach ($students as $student): ?>

                            <option value="<?= (int)$student['id'] ?>">
                                <?= htmlspecialchars($student['name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <div class="form-group">

                    <label for="subject_id">Select Subject</label>

                    <select name="subject_id" id="subject_id" required>

                        <option value="">Choose Subject</option>

                        <?php foreach ($subjects as $subject): ?>

                            <option value="<?= (int)$subject['id'] ?>">
                                <?= htmlspecialchars($subject['subject_name']) ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>

                <button type="submit"
                    <?= empty($students) || empty($subjects) ? 'disabled' : '' ?>>
                    Enroll Student
                </button>

            </form>

            <?php if (empty($students)): ?>

                <div class="empty">No students available. Register a student first.</div>

            <?php elseif (empty($subjects)): ?>

                <div class="empty">No subjects available. Create a subject first.</div>

            <?php endif; ?>

        </div>

        <!-- ENROLLMENT RECORDS -->
        <div class="panel">

            <h3>Enrollment Records</h3>

            <div class="table-wrap">

                <table>
                    <thead>
                        <tr>
                            <th>STUDENT</th>
                            <th>SUBJECT</th>
                            <th>ENROLLMENT DATE</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if (!empty($enrollments)): ?>

                        <?php foreach ($enrollments as $enrollment): ?>

                            <tr>

                                <td>
                                    <?= htmlspecialchars(
                                        $enrollment['student_name']
                                        ?? $enrollment['student']
                                        ?? 'Unknown Student'
                                    ) ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($enrollment['subject_name'] ?? 'Unknown Subject') ?>
                                </td>

                                <td>
                                    <?= htmlspecialchars($enrollment['enrolled_at'] ?? '') ?>
                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="3" class="empty">
                                No student enrollments yet.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>
                </table>

            </div>

        </div>

    </div>

</main>

</body>
</html>
