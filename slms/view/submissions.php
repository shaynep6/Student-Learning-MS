
<?php
$role = $_SESSION['role'] ?? 'student';
$name = $_SESSION['name'] ?? 'User';
$currentPage = $_GET['page'] ?? 'submissions';
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Submissions | Learnova</title>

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

.panel {
    background: white;
    border: 1px solid #eee;
    border-radius: 14px;
    padding: 24px;
    margin-bottom: 22px;
}

.panel h3 {
    font-size: 16px;
    margin-bottom: 18px;
}

.table-wrapper {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    min-width: 900px;
    border-collapse: collapse;
}

th {
    text-align: left;
    color: #9292a5;
    font-size: 10px;
    padding: 14px;
    border-bottom: 1px solid #eee;
}

td {
    padding: 15px 14px;
    border-bottom: 1px solid #f0f0f4;
    font-size: 13px;
    vertical-align: top;
}

input,
textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #e3e3eb;
    border-radius: 7px;
    font-family: inherit;
    font-size: 12px;
    margin-bottom: 7px;
}

button,
.btn {
    background: #715be7;
    color: white;
    padding: 10px 13px;
    border: 0;
    border-radius: 7px;
    font-size: 11px;
    font-weight: bold;
    cursor: pointer;
    display: inline-block;
}

.badge {
    background: #eeeaff;
    color: #715be7;
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
}

.empty {
    text-align: center;
    padding: 30px;
    color: #999;
}

/* MOBILE */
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

    .panel {
        padding: 17px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">learnova<span>.</span></div>

    <div class="menu-title">MAIN MENU</div>

    <nav class="nav-menu">

        <a href="index.php?page=dashboard"
           class="nav-link <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
            <span class="nav-icon">▦</span>
            <span>Dashboard</span>
        </a>

        <a href="index.php?page=subjects"
           class="nav-link <?= $currentPage === 'subjects' ? 'active' : '' ?>">
            <span class="nav-icon">▣</span>
            <span>My Subjects</span>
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
           class="nav-link <?= in_array($currentPage, ['submissions', 'gradeSubmission']) ? 'active' : '' ?>">
            <span class="nav-icon">✓</span>
            <span>Student Submissions</span>
        </a>

        <a href="index.php?page=announcements"
           class="nav-link <?= in_array($currentPage, ['announcements', 'addAnnouncement']) ? 'active' : '' ?>">
            <span class="nav-icon">♧</span>
            <span>Announcements</span>
        </a>

        <?php if($role === 'admin'): ?>
        <a href="index.php?page=admin"
           class="nav-link <?= $currentPage === 'admin' ? 'active' : '' ?>">
            <span class="nav-icon">⚙</span>
            <span>System Management</span>
        </a>
        <?php endif; ?>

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

        <small>LEARNOVA / STUDENT SUBMISSIONS</small>

        <div class="user">
            <div class="avatar">
                <?= strtoupper(substr($name, 0, 1)) ?>
            </div>

            <div>
                <strong><?= htmlspecialchars($name) ?></strong><br>
                <small><?= ucfirst(htmlspecialchars($role)) ?></small>
            </div>
        </div>

    </header>

    <div class="content">

        <div class="heading">
            <h1>Student Submissions</h1>
            <p>Review student activities, evaluate scores, and provide feedback.</p>
        </div>

        <div class="panel">

            <h3>Submitted Activities</h3>

            <?php if(empty($submissions)): ?>

                <div class="empty">No submissions received yet.</div>

            <?php else: ?>

            <div class="table-wrapper">

                <table>
                    <thead>
                        <tr>
                            <th>STUDENT</th>
                            <th>ACTIVITY</th>
                            <th>SUBJECT</th>
                            <th>SUBMITTED ANSWER / FILE</th>
                            <th>STATUS</th>
                            <th>GRADE & FEEDBACK</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach($submissions as $submission): ?>

                        <tr>

                            <td>
                                <strong>
                                    <?= htmlspecialchars($submission['student_name']) ?>
                                </strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($submission['title']) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($submission['subject_name']) ?>
                            </td>

                            <td>

                                <p style="margin-bottom:8px">
                                    <?= nl2br(htmlspecialchars($submission['answer'] ?? 'No written answer')) ?>
                                </p>

                                <?php if(!empty($submission['file_path'])): ?>

                                    <a class="btn"
                                       href="<?= htmlspecialchars($submission['file_path']) ?>"
                                       target="_blank"
                                       rel="noopener">
                                        View File
                                    </a>

                                <?php endif; ?>

                            </td>

                            <td>
                                <span class="badge">
                                    <?= ucfirst(htmlspecialchars($submission['status'])) ?>
                                </span>
                            </td>

                            <td>

                                <form method="POST"
                                      action="index.php?page=gradeSubmission">

                                    <input type="hidden"
                                           name="submission_id"
                                           value="<?= (int)$submission['id'] ?>">

                                    <label style="font-size:10px">
                                        Score (Max: <?= htmlspecialchars($submission['total_points']) ?>)
                                    </label>

                                    <input type="number"
                                           name="score"
                                           min="0"
                                           max="<?= htmlspecialchars($submission['total_points']) ?>"
                                           step="0.01"
                                           value="<?= htmlspecialchars($submission['score'] ?? '') ?>"
                                           required>

                                    <textarea name="feedback"
                                              rows="2"
                                              placeholder="Teacher feedback"><?= htmlspecialchars($submission['feedback'] ?? '') ?></textarea>

                                    <button type="submit">Save Grade</button>

                                </form>

                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>
                </table>

            </div>

            <?php endif; ?>

        </div>

    </div>

</main>

</body>
</html>
