
<?php
$role = $_SESSION['role'] ?? 'student';
$name = $_SESSION['name'] ?? 'User';

$grades = $grades ?? [];

$totalEarned = 0;
$totalPossible = 0;
$gradedCount = 0;

foreach ($grades as $grade) {
    if ($grade['score'] !== null) {
        $totalEarned += (float)$grade['score'];
        $totalPossible += (float)$grade['total_points'];
        $gradedCount++;
    }
}

$average = $totalPossible > 0
    ? round(($totalEarned / $totalPossible) * 100, 2)
    : 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Grades & Progress | Learnova</title>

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

/* SIDEBAR - SAME AS PROFILE */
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
    gap: 18px;
}

.card {
    background: white;
    border: 1px solid #eee;
    border-radius: 13px;
    padding: 22px;
    min-width: 0;
}

.card small {
    color: #9292a5;
    font-size: 12px;
}

.card h2 {
    font-size: 27px;
    margin-top: 13px;
    overflow-wrap: anywhere;
}

/* PANELS */
.panel {
    background: white;
    border: 1px solid #eee;
    border-radius: 14px;
    padding: 24px;
    margin-top: 23px;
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
    padding: 14px;
    border-bottom: 1px solid #eee;
}

td {
    padding: 15px 14px;
    border-bottom: 1px solid #f0f0f4;
    font-size: 13px;
}

.badge {
    display: inline-block;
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
    font-size: 13px;
}

.progress {
    height: 9px;
    background: #eee;
    border-radius: 10px;
    margin-top: 15px;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    background: #715be7;
    border-radius: 10px;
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

    .topbar small {
        font-size: 10px;
    }

    .user {
        gap: 7px;
    }

    .stats {
        grid-template-columns: 1fr;
    }

    .panel {
        padding: 18px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">learnova<span>.</span></div>

    <div class="menu-title">MAIN MENU</div>

    <nav class="nav-menu">

        <a href="index.php?page=dashboard" class="nav-link">
            <span class="nav-icon">▦</span>
            <span>Dashboard</span>
        </a>

        <a href="index.php?page=subjects" class="nav-link">
            <span class="nav-icon">▣</span>
            <span>My Subjects</span>
        </a>

        <a href="index.php?page=materials" class="nav-link">
            <span class="nav-icon">▤</span>
            <span>Learning Materials</span>
        </a>

        <a href="index.php?page=activities" class="nav-link">
            <span class="nav-icon">▧</span>
            <span>Assignments & Quizzes</span>
        </a>

        <a href="index.php?page=announcements" class="nav-link">
            <span class="nav-icon">♧</span>
            <span>Announcements</span>
        </a>

        <a href="index.php?page=grades" class="nav-link active">
            <span class="nav-icon">▥</span>
            <span>Grades & Progress</span>
        </a>

    </nav>

    <div class="bottom">

        <a href="index.php?page=profile" class="nav-link">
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

        <small>LEARNOVA / GRADES & PROGRESS</small>

        <div class="user">

            <div class="avatar">
                <?= htmlspecialchars(strtoupper(substr($name, 0, 1))) ?>
            </div>

            <div>
                <strong><?= htmlspecialchars($name) ?></strong><br>
                <small><?= htmlspecialchars(ucfirst($role)) ?></small>
            </div>

        </div>

    </header>

    <div class="content">

        <div class="heading">
            <h1>Grades & Progress</h1>
            <p>Monitor your scores, academic performance, and teacher feedback.</p>
        </div>

        <div class="stats">

            <div class="card">
                <small>Graded Activities</small>
                <h2><?= $gradedCount ?></h2>
            </div>

            <div class="card">
                <small>Overall Percentage</small>
                <h2><?= $average ?>%</h2>
            </div>

            <div class="card">
                <small>Earned Points</small>
                <h2><?= $totalEarned ?></h2>
            </div>

            <div class="card">
                <small>Possible Points</small>
                <h2><?= $totalPossible ?></h2>
            </div>

        </div>

        <div class="panel">

            <h3>Academic Performance</h3>

            <div style="display:flex;justify-content:space-between;font-size:13px">
                <strong>Overall Grade Percentage</strong>
                <strong><?= $average ?>%</strong>
            </div>

            <div class="progress">
                <div class="progress-bar"
                     style="width:<?= min(100, max(0, $average)) ?>%">
                </div>
            </div>

        </div>

        <div class="panel">

            <h3>Grade Records and Teacher Feedback</h3>

            <?php if(empty($grades)): ?>

                <div class="empty">
                    Your grades will appear here once your teacher evaluates your submissions.
                </div>

            <?php else: ?>

            <div class="table-wrap">
                <table>

                    <thead>
                        <tr>
                            <th>ACTIVITY</th>
                            <th>SUBJECT</th>
                            <th>SCORE</th>
                            <th>STATUS</th>
                            <th>TEACHER FEEDBACK</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php foreach($grades as $grade): ?>

                        <tr>

                            <td>
                                <strong><?= htmlspecialchars($grade['title']) ?></strong>
                            </td>

                            <td>
                                <?= htmlspecialchars($grade['subject_name']) ?>
                            </td>

                            <td>
                                <?= $grade['score'] === null
                                    ? 'Not graded'
                                    : htmlspecialchars((string)$grade['score']) . ' / ' .
                                      htmlspecialchars((string)$grade['total_points']) ?>
                            </td>

                            <td>
                                <span class="badge">
                                    <?= htmlspecialchars(ucfirst($grade['status'])) ?>
                                </span>
                            </td>

                            <td>
                                <?= htmlspecialchars($grade['feedback'] ?? 'No feedback yet') ?>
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
