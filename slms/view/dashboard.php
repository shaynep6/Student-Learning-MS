
<?php

$role = $_SESSION['role'] ?? 'student';
$name = $_SESSION['name'] ?? 'User';

$mySubjects = $data['subjects'] ?? [];
$myMaterials = $data['materials'] ?? [];
$myActivities = $data['activities'] ?? [];
$myAnnouncements = $data['announcements'] ?? [];
$mySubmissions = $data['submissions'] ?? [];
$myGrades = $data['grades'] ?? [];

$myTodo = $data['todo'] ?? [];
$myTodoCompleted = $data['todoCompleted'] ?? [];

$todoSummary = $data['todoSummary'] ?? [
    'pending' => 0,
    'completed' => 0,
    'overdue' => 0
];

$totalSubjects = count($mySubjects);
$totalMaterials = count($myMaterials);
$totalActivities = count($myActivities);
$totalAnnouncements = count($myAnnouncements);
$totalSubmissions = count($mySubmissions);
$totalGrades = count($myGrades);

$firstName = explode(' ', trim($name))[0];
$initial = strtoupper(substr($name, 0, 1));

$navigation = [
    ['dashboard', 'Dashboard', '▦'],
    ['subjects', 'My Subjects', '▣'],
    ['materials', 'Learning Materials', '▤'],
    ['activities', 'Assignments & Quizzes', '▧'],
];

if ($role === 'teacher') {
    $navigation[] = ['submissions', 'Student Submissions', '✓'];
} else {
    $navigation[] = ['grades', 'Grades & Progress', '▥'];
}

$navigation[] = ['announcements', 'Announcements', '♧'];

?>

<!DOCTYPE html>
<html lang="en">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard | Learnova</title>

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

:root {
    --primary: #7057e8;
    --primary-dark: #5940cb;
    --primary-light: #f0edff;
    --dark: #20203c;
    --muted: #9292a8;
    --background: #f7f8fc;
    --border: #ededf3;
    --white: #ffffff;
}

body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: var(--background);
    color: var(--dark);
}

a {
    text-decoration: none;
    color: inherit;
}

/* SIDEBAR */

.sidebar {
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    width: 255px;
    background: #1d1d39;
    color: white;
    padding: 28px 17px;
    display: flex;
    flex-direction: column;
    z-index: 100;
}

.logo {
    font-size: 28px;
    font-weight: 800;
    padding: 0 14px 42px;
    letter-spacing: -1px;
}

.logo span {
    color: #a99aff;
}

.menu-title {
    color: #8585a4;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 2px;
    padding: 0 15px 15px;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 14px;
    padding: 14px 15px;
    color: #b8b8d0;
    border-radius: 10px;
    margin-bottom: 7px;
    font-size: 13px;
    font-weight: 500;
    transition: .2s;
}

.nav-link:hover,
.nav-link.active {
    background: #39345f;
    color: white;
}

.nav-link.active {
    border-left: 3px solid #a99aff;
}

.nav-icon {
    width: 23px;
    text-align: center;
    font-size: 19px;
}

.sidebar-bottom {
    margin-top: auto;
    border-top: 1px solid #393951;
    padding-top: 15px;
}

/* MAIN */

.main {
    margin-left: 255px;
    min-height: 100vh;
}

/* TOPBAR */

.topbar {
    height: 76px;
    background: white;
    border-bottom: 1px solid var(--border);
    padding: 0 38px;
    display: flex;
    align-items: center;
    justify-content: space-between;
}

.breadcrumb {
    color: var(--muted);
    font-size: 12px;
    letter-spacing: .5px;
}

.user-area {
    display: flex;
    align-items: center;
    gap: 12px;
}

.avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: var(--primary-light);
    color: var(--primary);
    display: flex;
    justify-content: center;
    align-items: center;
    font-weight: 800;
    font-size: 16px;
}

.user-details strong {
    font-size: 13px;
}

.user-details small {
    color: var(--muted);
    font-size: 11px;
}

/* CONTENT */

.content {
    padding: 35px 38px;
    max-width: 1600px;
    margin: auto;
}

/* WELCOME */

.welcome {
    background: linear-gradient(120deg, #7057e8, #8d78f4);
    color: white;
    padding: 32px;
    border-radius: 18px;
    margin-bottom: 28px;
    position: relative;
    overflow: hidden;
    box-shadow: 0 12px 28px rgba(112, 87, 232, .15);
}

.welcome::after {
    content: "";
    position: absolute;
    width: 220px;
    height: 220px;
    border: 35px solid rgba(255,255,255,.09);
    border-radius: 50%;
    right: -45px;
    top: -90px;
}

.welcome-content {
    position: relative;
    z-index: 2;
}

.welcome-label {
    font-size: 11px;
    letter-spacing: 2px;
    text-transform: uppercase;
    opacity: .8;
    margin-bottom: 12px;
}

.welcome h1 {
    font-size: 27px;
    margin-bottom: 10px;
}

.welcome p {
    font-size: 13px;
    line-height: 1.7;
    opacity: .9;
    max-width: 550px;
}

.welcome-actions {
    display: flex;
    gap: 10px;
    margin-top: 22px;
    flex-wrap: wrap;
}

.welcome-btn {
    display: inline-block;
    background: white;
    color: var(--primary-dark);
    padding: 11px 17px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 700;
    transition: .2s;
}

.welcome-btn:hover {
    transform: translateY(-2px);
}

.welcome-btn.secondary {
    background: rgba(255,255,255,.15);
    color: white;
    border: 1px solid rgba(255,255,255,.3);
}

/* SECTION TITLE */

.section-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 17px;
}

.section-heading h2 {
    font-size: 17px;
}

.section-heading p {
    font-size: 11px;
    color: var(--muted);
    margin-top: 5px;
}

/* STATISTICS */

.stats {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 18px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    border: 1px solid var(--border);
    padding: 22px;
    border-radius: 15px;
    transition: .2s;
}

.stat-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(30,30,70,.06);
}

.stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 20px;
}

.stat-icon {
    width: 43px;
    height: 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    font-size: 20px;
}

.purple { background: #eeeaff; color: #7057e8; }
.blue { background: #e8f2ff; color: #4285df; }
.green { background: #e5f8ef; color: #2ca875; }
.orange { background: #fff1e5; color: #e58c42; }

.stat-card small {
    font-size: 11px;
    color: var(--muted);
    font-weight: 600;
}

.stat-card h2 {
    font-size: 29px;
    margin-top: 7px;
    font-weight: 800;
}

/* GRID */

.dashboard-grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 20px;
    align-items: start;
}

.panel {
    background: white;
    border: 1px solid var(--border);
    border-radius: 15px;
    padding: 23px;
    margin-bottom: 20px;
}

.panel-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
}

.panel-header h3 {
    font-size: 15px;
}

.panel-header p {
    font-size: 11px;
    color: var(--muted);
    margin-top: 5px;
}

.view-link {
    color: var(--primary);
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

/* TABLE */

.table-wrap {
    width: 100%;
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 430px;
}

th {
    text-align: left;
    color: var(--muted);
    font-size: 10px;
    letter-spacing: .5px;
    padding: 13px 12px;
    border-bottom: 1px solid var(--border);
}

td {
    padding: 16px 12px;
    font-size: 12px;
    border-bottom: 1px solid #f3f3f7;
}

tbody tr:last-child td {
    border-bottom: none;
}

td strong {
    font-size: 12px;
}

.badge {
    display: inline-block;
    background: var(--primary-light);
    color: var(--primary);
    padding: 6px 10px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}

/* TODO LIST */

.todo-summary {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 20px;
}

.todo-count {
    padding: 15px;
    border-radius: 12px;
    background: #f8f8fc;
    border: 1px solid var(--border);
}

.todo-count small {
    display: block;
    color: var(--muted);
    font-size: 10px;
    font-weight: 700;
    margin-bottom: 7px;
}

.todo-count strong {
    font-size: 24px;
}

.todo-count.pending strong { color: #d58b27; }
.todo-count.overdue strong { color: #e05252; }
.todo-count.completed strong { color: #2ca875; }

.todo-filters {
    display: flex;
    gap: 8px;
    flex-wrap: wrap;
    margin-bottom: 15px;
}

.todo-filter {
    border: 1px solid var(--border);
    background: white;
    color: #77778d;
    padding: 8px 13px;
    border-radius: 20px;
    cursor: pointer;
    font-size: 11px;
    font-weight: 700;
}

.todo-filter:hover,
.todo-filter.active {
    background: var(--primary-light);
    color: var(--primary);
    border-color: #d8d0ff;
}

.todo-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    padding: 16px 0;
    border-bottom: 1px solid var(--border);
}

.todo-item:last-child {
    border-bottom: none;
}

.todo-info {
    min-width: 0;
}

.todo-info h4 {
    font-size: 13px;
    margin-bottom: 6px;
    overflow-wrap: anywhere;
}

.todo-info p {
    color: var(--muted);
    font-size: 11px;
    line-height: 1.7;
}

.todo-status {
    display: inline-block;
    margin-top: 7px;
    padding: 5px 9px;
    border-radius: 20px;
    font-size: 10px;
    font-weight: 700;
}

.status-pending {
    background: #fff4df;
    color: #bd801e;
}

.status-overdue {
    background: #ffe9e9;
    color: #d64c4c;
}

.status-completed {
    background: #e5f8ef;
    color: #249567;
}

.todo-action {
    flex-shrink: 0;
    background: var(--primary-light);
    color: var(--primary);
    padding: 9px 12px;
    border-radius: 8px;
    font-size: 10px;
    font-weight: 700;
}

.todo-action:hover {
    background: var(--primary);
    color: white;
}

.todo-item[hidden] {
    display: none;
}

/* ANNOUNCEMENTS */

.announcement {
    padding: 15px 0;
    border-bottom: 1px solid var(--border);
}

.announcement:last-child {
    border-bottom: none;
    padding-bottom: 0;
}

.announcement h4 {
    font-size: 13px;
    margin-bottom: 7px;
}

.announcement p {
    font-size: 12px;
    color: #77778d;
    line-height: 1.7;
    overflow-wrap: anywhere;
}

.announcement small {
    display: block;
    color: #aaaabd;
    font-size: 10px;
    margin-top: 9px;
}

/* QUICK LINKS */

.quick-link {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 13px 0;
    border-bottom: 1px solid var(--border);
    transition: .2s;
}

.quick-link:last-child {
    border-bottom: none;
}

.quick-link:hover {
    transform: translateX(4px);
}

.quick-icon {
    width: 39px;
    height: 39px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
    background: var(--primary-light);
    color: var(--primary);
}

.quick-link strong {
    display: block;
    font-size: 12px;
}

.quick-link small {
    display: block;
    color: var(--muted);
    font-size: 10px;
    margin-top: 4px;
}

/* EMPTY */

.empty {
    text-align: center;
    padding: 30px 15px;
    color: var(--muted);
    font-size: 12px;
    line-height: 1.7;
}

.empty-icon {
    display: block;
    font-size: 28px;
    margin-bottom: 10px;
}

/* FOOTER */

.footer {
    text-align: center;
    color: #aaaabd;
    font-size: 10px;
    padding: 15px 0 25px;
}

/* RESPONSIVE */

@media(max-width:1100px) {
    .stats {
        grid-template-columns: repeat(2, 1fr);
    }

    .dashboard-grid {
        grid-template-columns: 1fr;
    }
}

@media(max-width:700px) {

    .sidebar {
        width: 70px;
        padding: 20px 7px;
    }

    .logo {
        font-size: 0;
        padding: 10px 5px 30px;
    }

    .logo::before {
        content: "L";
        font-size: 27px;
        color: white;
    }

    .menu-title,
    .nav-link span:last-child {
        display: none;
    }

    .nav-link {
        justify-content: center;
        padding: 14px 5px;
    }

    .nav-icon {
        font-size: 20px;
    }

    .main {
        margin-left: 70px;
    }

    .topbar {
        height: 68px;
        padding: 0 15px;
    }

    .content {
        padding: 22px 14px;
    }

    .welcome {
        padding: 24px 20px;
    }

    .welcome h1 {
        font-size: 22px;
    }

    .stats {
        gap: 10px;
    }

    .stat-card {
        padding: 16px;
    }

    .stat-card h2 {
        font-size: 24px;
    }

    .panel {
        padding: 17px;
    }

    .todo-item {
        align-items: flex-start;
        flex-direction: column;
    }
}

@media(max-width:420px) {
    .stats {
        grid-template-columns: 1fr 1fr;
    }

    .todo-summary {
        gap: 7px;
    }

    .todo-count {
        padding: 10px;
    }

    .todo-count strong {
        font-size: 20px;
    }

    .stat-card small {
        font-size: 10px;
    }

    .user-details strong {
        font-size: 11px;
    }
}

</style>
</head>

<body>

<!-- SIDEBAR -->

<aside class="sidebar">

    <div class="logo">learnova<span>.</span></div>

    <div class="menu-title">MAIN MENU</div>

    <?php foreach ($navigation as $item): ?>

        <a
            class="nav-link <?= $item[0] === 'dashboard' ? 'active' : '' ?>"
            href="index.php?page=<?= htmlspecialchars($item[0]) ?>"
        >
            <span class="nav-icon"><?= $item[2] ?></span>
            <span><?= htmlspecialchars($item[1]) ?></span>
        </a>

    <?php endforeach; ?>

    <div class="sidebar-bottom">

        <a class="nav-link" href="index.php?page=profile">
            <span class="nav-icon">♙</span>
            <span>My Profile</span>
        </a>

        <a class="nav-link" href="index.php?page=logout">
            <span class="nav-icon">↪</span>
            <span>Log Out</span>
        </a>

    </div>

</aside>

<!-- MAIN -->

<main class="main">

    <header class="topbar">

        <div class="breadcrumb">
            LEARNOVA / DASHBOARD
        </div>

        <div class="user-area">

            <div class="avatar">
                <?= htmlspecialchars($initial) ?>
            </div>

            <div class="user-details">
                <strong><?= htmlspecialchars($name) ?></strong><br>
                <small><?= ucfirst(htmlspecialchars($role)) ?> Account</small>
            </div>

        </div>

    </header>

    <div class="content">

        <!-- WELCOME -->

        <section class="welcome">

            <div class="welcome-content">

                <div class="welcome-label">
                    <?= $role === 'teacher' ? 'TEACHER WORKSPACE' : 'STUDENT WORKSPACE' ?>
                </div>

                <h1>
                    Welcome back, <?= htmlspecialchars($firstName) ?>! 👋
                </h1>

                <p>
                    <?php if ($role === 'teacher'): ?>

                        Manage your subjects, share learning materials,
                        create activities, and monitor your students'
                        academic progress.

                    <?php else: ?>

                        Your learning journey continues here.
                        Explore your subjects, access learning materials,
                        and stay updated with your academic activities.

                    <?php endif; ?>
                </p>

                <div class="welcome-actions">

                    <?php if ($role === 'teacher'): ?>

                        <a href="index.php?page=subjects" class="welcome-btn">
                            Manage My Subjects →
                        </a>

                        <a href="index.php?page=uploadMaterial" class="welcome-btn secondary">
                            Upload Material
                        </a>

                    <?php else: ?>

                        <a href="index.php?page=subjects" class="welcome-btn">
                            Explore My Subjects →
                        </a>

                        <a href="index.php?page=activities" class="welcome-btn secondary">
                            View Activities
                        </a>

                    <?php endif; ?>

                </div>

            </div>

        </section>

        <!-- STATISTICS -->

        <div class="section-heading">
            <div>
                <h2>Dashboard Overview</h2>
                <p>Here's what's happening in your learning space.</p>
            </div>
        </div>

        <section class="stats">

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon purple">▣</div>
                </div>
                <small>
                    <?= $role === 'teacher' ? 'My Subjects' : 'Enrolled Subjects' ?>
                </small>
                <h2><?= $totalSubjects ?></h2>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon blue">▤</div>
                </div>
                <small>Learning Materials</small>
                <h2><?= $totalMaterials ?></h2>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon orange">▧</div>
                </div>
                <small>Assignments & Quizzes</small>
                <h2><?= $totalActivities ?></h2>
            </div>

            <div class="stat-card">
                <div class="stat-top">
                    <div class="stat-icon green">
                        <?= $role === 'teacher' ? '✓' : '♧' ?>
                    </div>
                </div>
                <small>
                    <?= $role === 'teacher' ? 'Student Submissions' : 'My Grades' ?>
                </small>
                <h2>
                    <?= $role === 'teacher' ? $totalSubmissions : $totalGrades ?>
                </h2>
            </div>

        </section>

        <!-- STUDENT TO-DO LIST -->

        <?php if ($role === 'student'): ?>

        <div class="panel" id="my-todo">

            <div class="panel-header">

                <div>
                    <h3>📌 My To-Do List</h3>
                    <p>Track your pending assignments, quizzes, and completed tasks.</p>
                </div>

                <a href="index.php?page=activities" class="view-link">
                    All Activities →
                </a>

            </div>

            <div class="todo-summary">

                <div class="todo-count pending">
                    <small>PENDING</small>
                    <strong><?= (int)$todoSummary['pending'] ?></strong>
                </div>

                <div class="todo-count overdue">
                    <small>OVERDUE</small>
                    <strong><?= (int)$todoSummary['overdue'] ?></strong>
                </div>

                <div class="todo-count completed">
                    <small>COMPLETED</small>
                    <strong><?= (int)$todoSummary['completed'] ?></strong>
                </div>

            </div>

            <div class="todo-filters">

                <button type="button" class="todo-filter active" data-filter="all">
                    All
                </button>

                <button type="button" class="todo-filter" data-filter="pending">
                    Pending
                </button>

                <button type="button" class="todo-filter" data-filter="overdue">
                    Overdue
                </button>

                <button type="button" class="todo-filter" data-filter="completed">
                    Completed
                </button>

            </div>

            <div id="todo-list">

                <?php
                $allTodoItems = [];

                foreach ($myTodo as $item) {
                    $allTodoItems[] = $item;
                }

                foreach ($myTodoCompleted as $item) {
                    $allTodoItems[] = $item;
                }
                ?>

                <?php if (empty($allTodoItems)): ?>

                    <div class="empty">
                        <span class="empty-icon">🎉</span>
                        You're all caught up! No activities available yet.
                    </div>

                <?php else: ?>

                    <?php foreach ($allTodoItems as $item): ?>

                        <?php
                        $status = $item['todo_status'] ?? 'pending';

                        if (!in_array($status, ['pending', 'overdue', 'completed'], true)) {
                            $status = 'pending';
                        }

                        $statusClass = 'status-' . $status;

                        $dueDateText = 'No due date';

                        if (!empty($item['due_date'])) {
                            $timestamp = strtotime($item['due_date']);

                            if ($timestamp !== false) {
                                $dueDateText = date('M d, Y h:i A', $timestamp);
                            }
                        }
                        ?>

                        <div class="todo-item" data-status="<?= htmlspecialchars($status) ?>">

                            <div class="todo-info">

                                <h4>
                                    <?= htmlspecialchars($item['title'] ?? 'Untitled Activity') ?>
                                </h4>

                                <p>
                                    <?= htmlspecialchars($item['subject_name'] ?? 'Subject') ?>
                                    ·
                                    <?= htmlspecialchars(ucfirst($item['type'] ?? 'Activity')) ?>
                                </p>

                                <p>
                                    Due: <?= htmlspecialchars($dueDateText) ?>
                                </p>

                                <span class="todo-status <?= $statusClass ?>">
                                    <?= htmlspecialchars(ucfirst($status)) ?>
                                </span>

                            </div>

                            <a href="index.php?page=activities" class="todo-action">
                                <?= $status === 'completed' ? 'View Activities' : 'View Activity' ?> →
                            </a>

                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>

                <div class="empty" id="todo-no-results" hidden>
                    No activities found in this category.
                </div>

            </div>

        </div>

        <?php endif; ?>

        <!-- MAIN DASHBOARD GRID -->

        <section class="dashboard-grid">

            <div>

                <!-- SUBJECTS -->

                <div class="panel">

                    <div class="panel-header">
                        <div>
                            <h3>My Subjects</h3>
                            <p>
                                <?= $role === 'teacher'
                                    ? 'Subjects assigned to your teaching account.'
                                    : 'Your currently enrolled subjects.' ?>
                            </p>
                        </div>

                        <a href="index.php?page=subjects" class="view-link">
                            View All →
                        </a>
                    </div>

                    <?php if (empty($mySubjects)): ?>

                        <div class="empty">
                            <span class="empty-icon">📚</span>
                            No subjects available yet.
                        </div>

                    <?php else: ?>

                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>SUBJECT NAME</th>
                                        <th>DESCRIPTION</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach (array_slice($mySubjects, 0, 5) as $subject): ?>

                                        <tr>
                                            <td>
                                                <strong>
                                                    <?= htmlspecialchars($subject['subject_name'] ?? '') ?>
                                                </strong>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($subject['description'] ?? 'No description') ?>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>
                            </table>
                        </div>

                    <?php endif; ?>

                </div>

                <!-- ACTIVITIES -->

                <div class="panel">

                    <div class="panel-header">
                        <div>
                            <h3>
                                <?= $role === 'teacher' ? 'My Activities' : 'Upcoming Activities' ?>
                            </h3>

                            <p>
                                <?= $role === 'teacher'
                                    ? 'Activities and quizzes you have created.'
                                    : 'Keep track of your assignments and quizzes.' ?>
                            </p>
                        </div>

                        <a href="index.php?page=activities" class="view-link">
                            View All →
                        </a>
                    </div>

                    <?php if (empty($myActivities)): ?>

                        <div class="empty">
                            <span class="empty-icon">📝</span>
                            No activities available yet.
                        </div>

                    <?php else: ?>

                        <div class="table-wrap">
                            <table>
                                <thead>
                                    <tr>
                                        <th>ACTIVITY</th>
                                        <th>SUBJECT</th>
                                        <th>TYPE</th>
                                        <th>DUE DATE</th>
                                    </tr>
                                </thead>

                                <tbody>

                                    <?php foreach (array_slice($myActivities, 0, 5) as $activity): ?>

                                        <tr>
                                            <td>
                                                <strong>
                                                    <?= htmlspecialchars($activity['title'] ?? '') ?>
                                                </strong>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($activity['subject_name'] ?? '') ?>
                                            </td>

                                            <td>
                                                <span class="badge">
                                                    <?= htmlspecialchars(ucfirst($activity['type'] ?? 'Activity')) ?>
                                                </span>
                                            </td>

                                            <td>
                                                <?= htmlspecialchars($activity['due_date'] ?? 'Not set') ?>
                                            </td>
                                        </tr>

                                    <?php endforeach; ?>

                                </tbody>
                            </table>
                        </div>

                    <?php endif; ?>

                </div>

            </div>

            <div>

                <!-- QUICK ACCESS -->

                <div class="panel">

                    <div class="panel-header">
                        <div>
                            <h3>Quick Access</h3>
                            <p>Go directly to important sections.</p>
                        </div>
                    </div>

                    <?php if ($role === 'teacher'): ?>

                        <a href="index.php?page=subjects" class="quick-link">
                            <div class="quick-icon">📚</div>
                            <div>
                                <strong>Manage Subjects</strong>
                                <small>Create and manage your classes</small>
                            </div>
                        </a>

                        <a href="index.php?page=uploadMaterial" class="quick-link">
                            <div class="quick-icon">📤</div>
                            <div>
                                <strong>Upload Materials</strong>
                                <small>Share resources with students</small>
                            </div>
                        </a>

                        <a href="index.php?page=activities" class="quick-link">
                            <div class="quick-icon">📝</div>
                            <div>
                                <strong>Manage Activities</strong>
                                <small>Create assignments and quizzes</small>
                            </div>
                        </a>

                        <a href="index.php?page=submissions" class="quick-link">
                            <div class="quick-icon">✓</div>
                            <div>
                                <strong>Review Submissions</strong>
                                <small>Check and grade student work</small>
                            </div>
                        </a>

                    <?php else: ?>

                        <a href="index.php?page=subjects" class="quick-link">
                            <div class="quick-icon">📚</div>
                            <div>
                                <strong>My Subjects</strong>
                                <small>View your enrolled classes</small>
                            </div>
                        </a>

                        <a href="index.php?page=materials" class="quick-link">
                            <div class="quick-icon">📖</div>
                            <div>
                                <strong>Learning Materials</strong>
                                <small>Access your study resources</small>
                            </div>
                        </a>

                        <a href="index.php?page=activities" class="quick-link">
                            <div class="quick-icon">📝</div>
                            <div>
                                <strong>Assignments & Quizzes</strong>
                                <small>View and submit activities</small>
                            </div>
                        </a>

                        <a href="index.php?page=grades" class="quick-link">
                            <div class="quick-icon">📊</div>
                            <div>
                                <strong>My Grades</strong>
                                <small>Monitor your academic progress</small>
                            </div>
                        </a>

                    <?php endif; ?>

                </div>

                <!-- ANNOUNCEMENTS -->

                <div class="panel">

                    <div class="panel-header">
                        <div>
                            <h3>Announcements</h3>
                            <p>Latest updates from your school.</p>
                        </div>

                        <a href="index.php?page=announcements" class="view-link">
                            View All →
                        </a>
                    </div>

                    <?php if (empty($myAnnouncements)): ?>

                        <div class="empty">
                            <span class="empty-icon">📢</span>
                            No announcements yet.
                        </div>

                    <?php else: ?>

                        <?php foreach (array_slice($myAnnouncements, 0, 4) as $announcement): ?>

                            <div class="announcement">

                                <h4>
                                    <?= htmlspecialchars($announcement['title'] ?? '') ?>
                                </h4>

                                <p>
                                    <?= nl2br(htmlspecialchars($announcement['content'] ?? '')) ?>
                                </p>

                                <small>
                                    Posted by
                                    <?= htmlspecialchars($announcement['author'] ?? 'Administrator') ?>
                                </small>

                            </div>

                        <?php endforeach; ?>

                    <?php endif; ?>

                </div>

            </div>

        </section>

        <footer class="footer">
            © <?= date('Y') ?> Learnova Learning Management System. All rights reserved.
        </footer>

    </div>

</main>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const filters = document.querySelectorAll('.todo-filter');
    const items = document.querySelectorAll('.todo-item');
    const noResults = document.getElementById('todo-no-results');

    filters.forEach(function (button) {

        button.addEventListener('click', function () {

            const selectedFilter = this.dataset.filter;
            let visibleCount = 0;

            filters.forEach(function (filter) {
                filter.classList.remove('active');
            });

            this.classList.add('active');

            items.forEach(function (item) {

                const status = item.dataset.status;

                const showItem =
                    selectedFilter === 'all' ||
                    selectedFilter === status;

                item.hidden = !showItem;

                if (showItem) {
                    visibleCount++;
                }

            });

            if (noResults) {
                noResults.hidden = visibleCount !== 0;
            }

        });

    });

});
</script>

</body>
</html>
