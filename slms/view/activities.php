
<?php
$role = $_SESSION['role'];
$name = $_SESSION['name'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Assignments & Quizzes | Learnova</title>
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

/* SIDEBAR - STANDARD PROFILE DESIGN */
.sidebar {
    position: fixed;
    top: 0;
    bottom: 0;
    left: 0;
    width: 255px;
    background: #191a35;
    color: white;
    padding: 27px 16px;
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    overflow-x: hidden;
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

.user {
    display: flex;
    gap: 12px;
    align-items: center;
    font-size: 13px;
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
    color: #9292a4;
    font-size: 13px;
}

/* PANELS */
.panel {
    background: white;
    padding: 23px;
    border-radius: 14px;
    border: 1px solid #eee;
    margin-bottom: 22px;
}

.panel h3 {
    margin-bottom: 18px;
    font-size: 16px;
}

input,
textarea,
select {
    padding: 12px;
    border: 1px solid #e3e3eb;
    border-radius: 8px;
    outline: none;
    font-family: inherit;
    font-size: 13px;
    min-width: 0;
}

input:focus,
textarea:focus,
select:focus {
    border-color: #715be7;
}

button,
.btn {
    background: #715be7;
    color: white;
    padding: 12px 17px;
    border: 0;
    border-radius: 8px;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
}

button:hover,
.btn:hover {
    background: #5943c5;
}

/* SUBJECTS */
.subject-grid {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 18px;
}

.subject-card {
    background: white;
    padding: 24px;
    border: 1px solid #eee;
    border-radius: 14px;
    transition: .2s;
    min-width: 0;
}

.subject-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 25px #29204c12;
}

.subject-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: #eeeaff;
    color: #715be7;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 22px;
    margin-bottom: 18px;
}

.subject-card h3 {
    font-size: 16px;
    margin-bottom: 12px;
}

.subject-card p {
    font-size: 13px;
    color: #888;
    line-height: 1.7;
    min-height: 45px;
}

.badge {
    display: inline-block;
    background: #eeeaff;
    color: #715be7;
    padding: 7px 11px;
    border-radius: 20px;
    font-size: 10px;
    margin-top: 15px;
}

.empty {
    text-align: center;
    background: white;
    padding: 40px;
    border-radius: 14px;
    color: #999;
}

/* RESPONSIVE */
@media(max-width:1100px) {
    .subject-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media(max-width:800px) {
    .content {
        padding: 25px 20px;
    }

    .subject-grid {
        grid-template-columns: 1fr;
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

    .panel {
        overflow-x: auto;
    }

    .panel form {
        display: flex !important;
        flex-direction: column;
    }

    .subject-grid {
        grid-template-columns: 1fr;
    }
}
</style>
</head>

<body>

<aside class="sidebar">
    <div class="logo">learnova<span>.</span></div>
    <div class="menu-title">MAIN MENU</div>

    <a href="index.php?page=dashboard" class="nav-link"><span class="nav-icon">▦</span><span>Dashboard</span></a>
    <a href="index.php?page=subjects" class="nav-link"><span class="nav-icon">▣</span><span>My Subjects</span></a>
    <a href="index.php?page=materials" class="nav-link"><span class="nav-icon">▤</span><span>Learning Materials</span></a>
    <a href="index.php?page=activities" class="nav-link active"><span class="nav-icon">▧</span><span>Assignments & Quizzes</span></a>

    <?php if($role !== 'student'): ?>
    <a href="index.php?page=submissions" class="nav-link"><span class="nav-icon">✓</span><span>Student Submissions</span></a>
    <?php endif; ?>

    <a href="index.php?page=announcements" class="nav-link"><span class="nav-icon">♧</span><span>Announcements</span></a>

    <?php if($role === 'student'): ?>
    <a href="index.php?page=grades" class="nav-link"><span class="nav-icon">▥</span><span>Grades & Progress</span></a>
    <?php endif; ?>

    <?php if($role === 'admin'): ?>
    <a href="index.php?page=admin" class="nav-link"><span class="nav-icon">⚙</span><span>System Management</span></a>
    <?php endif; ?>

    <div class="bottom">
        <a href="index.php?page=profile" class="nav-link"><span class="nav-icon">♙</span><span>My Profile</span></a>
        <a href="index.php?page=logout" class="nav-link"><span class="nav-icon">↪</span><span>Log Out</span></a>
    </div>
</aside>

<main class="main">

    <header class="topbar">
        <small>LEARNOVA / ASSIGNMENTS & QUIZZES</small>
        <div class="user">
            <div class="avatar"><?= strtoupper(substr($name,0,1)) ?></div>
            <div>
                <strong><?= htmlspecialchars($name) ?></strong><br>
                <small><?= ucfirst($role) ?></small>
            </div>
        </div>
    </header>

    <div class="content">

        <div class="heading">
            <h1>Assignments & Quizzes</h1>
            <p>Manage activities, follow deadlines, and submit your academic work.</p>
        </div>

        <?php if(in_array($role,['admin','teacher'],true)): ?>

        <div class="panel">

            <h3>Create New Activity</h3>

            <form method="POST" action="index.php?page=addActivity">

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:15px">

                    <div>
                        <label>Activity Title</label>
                        <input type="text" name="title" placeholder="Enter activity title" required>
                    </div>

                    <div>
                        <label>Subject</label>
                        <select name="subject_id" required>
                            <option value="">Select subject</option>
                            <?php foreach($subjects as $subject): ?>
                                <option value="<?= $subject['id'] ?>">
                                    <?= htmlspecialchars($subject['subject_name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div>
                        <label>Activity Type</label>
                        <select name="type" required>
                            <option value="assignment">Assignment</option>
                            <option value="quiz">Quiz</option>
                        </select>
                    </div>

                    <div>
                        <label>Total Points</label>
                        <input type="number" name="points" min="1" max="100000" value="100" required>
                    </div>

                    <div>
                        <label>Due Date</label>
                        <input type="datetime-local" name="due_date" required>
                    </div>

                </div>

                <div style="margin-top:15px">
                    <label>Instructions</label>
                    <textarea name="description" rows="4" placeholder="Enter activity instructions..." required></textarea>
                </div>

                <button type="submit" style="margin-top:18px">
                    + Create Activity
                </button>

            </form>

        </div>

        <?php endif; ?>

        <div class="panel">

            <h3>Activity List</h3>

            <?php if(empty($activities)): ?>

                <div class="empty">No activities available yet.</div>

            <?php else: ?>

            <table>

                <thead>
                    <tr>
                        <th>ACTIVITY</th>
                        <th>SUBJECT</th>
                        <th>TYPE</th>
                        <th>POINTS</th>
                        <th>DUE DATE</th>
                        <?php if($role === 'student'): ?>
                        <th>SUBMISSION</th>
                        <?php endif; ?>
                    </tr>
                </thead>

                <tbody>

                <?php foreach($activities as $activity): ?>

                    <tr>

                        <td>
                            <strong><?= htmlspecialchars($activity['title']) ?></strong>
                            <p style="font-size:11px;color:#999;margin-top:5px">
                                <?= htmlspecialchars($activity['description'] ?? '') ?>
                            </p>
                        </td>

                        <td><?= htmlspecialchars($activity['subject_name']) ?></td>

                        <td><span class="badge"><?= ucfirst($activity['type']) ?></span></td>

                        <td><?= htmlspecialchars($activity['total_points']) ?></td>

                        <td><?= htmlspecialchars($activity['due_date'] ?? 'Not set') ?></td>

                        <?php if($role === 'student'): ?>
                        <td>
                            <form method="POST"
                                  action="index.php?page=submitActivity"
                                  enctype="multipart/form-data">

                                <input type="hidden" name="activity_id"
                                       value="<?= $activity['id'] ?>">

                                <textarea name="answer" rows="2"
                                          placeholder="Your answer (optional)"
                                          style="margin-bottom:8px"></textarea>

                                <input type="file" name="submission_file"
                                       accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.txt"
                                       style="font-size:11px;margin-bottom:8px">

                                <button type="submit">Submit Work</button>

                            </form>
                        </td>
                        <?php endif; ?>

                    </tr>

                <?php endforeach; ?>

                </tbody>

            </table>

            <?php endif; ?>

        </div>

    </div>

</main>

</body>
</html>
s