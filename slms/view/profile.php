
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php?page=login");
    exit;
}

$userId = (int) $_SESSION['user_id'];
$name = $_SESSION['name'] ?? '';
$email = $_SESSION['email'] ?? '';
$role = $_SESSION['role'] ?? 'student';

$success = '';
$error = '';

function clean($value) {
    return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
}

// PROCESS PROFILE AND PASSWORD UPDATES
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $action = $_POST['action'] ?? '';

    // UPDATE PROFILE
    if ($action === 'update_profile') {

        $newName = trim($_POST['name'] ?? '');
        $newEmail = trim($_POST['email'] ?? '');

        if ($newName === '' || !filter_var($newEmail, FILTER_VALIDATE_EMAIL)) {
            $error = "Please enter a valid name and email address.";
        } else {

            $check = $db->prepare(
                "SELECT id FROM users WHERE email = ? AND id != ?"
            );
            $check->execute([$newEmail, $userId]);

            if ($check->fetch()) {
                $error = "Email address is already being used.";
            } else {

                $stmt = $db->prepare(
                    "UPDATE users SET name = ?, email = ? WHERE id = ?"
                );

                if ($stmt->execute([$newName, $newEmail, $userId])) {
                    $_SESSION['name'] = $newName;
                    $_SESSION['email'] = $newEmail;

                    $name = $newName;
                    $email = $newEmail;

                    $success = "Your profile has been updated successfully.";
                } else {
                    $error = "Unable to update your profile.";
                }
            }
        }
    }

    // CHANGE PASSWORD
    if ($action === 'change_password') {

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $stmt = $db->prepare(
            "SELECT password FROM users WHERE id = ?"
        );
        $stmt->execute([$userId]);
        $account = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$account || !password_verify($currentPassword, $account['password'])) {
            $error = "Your current password is incorrect.";
        } elseif (strlen($newPassword) < 8) {
            $error = "New password must be at least 8 characters.";
        } elseif ($newPassword !== $confirmPassword) {
            $error = "New passwords do not match.";
        } elseif (password_verify($newPassword, $account['password'])) {
            $error = "Your new password must be different from your current password.";
        } else {

            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

            $update = $db->prepare(
                "UPDATE users SET password = ? WHERE id = ?"
            );

            if ($update->execute([$hashedPassword, $userId])) {
                $success = "Your password has been changed successfully.";
            } else {
                $error = "Unable to change your password.";
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>My Profile | Learnova</title>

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
}

.logo {
    font-size: 27px;
    font-weight: 800;
    padding: 0 15px 38px;
}

.logo span {
    color: #a99aff;
}

.menu-title {
    font-size: 10px;
    color: #85859e;
    letter-spacing: 2px;
    padding: 0 15px 14px;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 13px;
    width: 100%;
    min-height: 46px;
    padding: 12px 14px;
    color: #b8b8cf;
    border-radius: 10px;
    margin-bottom: 7px;
    font-size: 13px;
    line-height: 1.4;
    transition: .2s;
}

.nav-link:hover,
.nav-link.active {
    background: #39345f;
    color: white;
}

.nav-icon {
    flex: 0 0 23px;
    width: 23px;
    text-align: center;
    font-size: 19px;
}

.nav-link span:last-child {
    flex: 1;
    min-width: 0;
}

.bottom {
    margin-top: 35px;
    border-top: 1px solid #383850;
    padding-top: 15px;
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
    letter-spacing: 1px;
}

.topbar strong {
    font-size: 13px;
}

/* CONTENT */
.content {
    padding: 35px;
    max-width: 1150px;
    margin: auto;
}

.heading {
    margin-bottom: 28px;
}

.heading h1 {
    font-size: 27px;
    margin-bottom: 9px;
}

.heading p {
    font-size: 13px;
    color: #9292a4;
}

/* ALERTS */
.alert {
    padding: 14px 17px;
    border-radius: 9px;
    font-size: 13px;
    margin-bottom: 20px;
}

.success {
    background: #e8f8ef;
    color: #23834b;
    border: 1px solid #c8eed7;
}

.error {
    background: #fff0f0;
    color: #c0392b;
    border: 1px solid #ffd6d6;
}

/* PROFILE LAYOUT */
.profile-layout {
    display: grid;
    grid-template-columns: 0.85fr 1.5fr;
    gap: 22px;
    align-items: start;
}

.profile-card,
.form-card {
    background: white;
    border: 1px solid #eee;
    border-radius: 16px;
    padding: 28px;
    box-shadow: 0 5px 20px rgba(30, 30, 70, .035);
}

/* PROFILE CARD */
.profile-card {
    text-align: center;
    padding: 35px 25px;
}

.avatar {
    height: 100px;
    width: 100px;
    margin: 0 auto 18px;
    border-radius: 50%;
    background: #eeeaff;
    color: #715be7;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 38px;
    font-weight: bold;
}

.profile-card h2 {
    font-size: 20px;
    margin-bottom: 8px;
    overflow-wrap: anywhere;
}

.badge {
    display: inline-block;
    background: #eeeaff;
    color: #715be7;
    padding: 7px 15px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: bold;
}

.profile-details {
    margin-top: 28px;
    text-align: left;
}

.info {
    padding: 15px 0;
    border-top: 1px solid #eee;
    font-size: 13px;
    overflow-wrap: anywhere;
}

.info span {
    display: block;
    font-size: 10px;
    color: #999;
    margin-bottom: 7px;
    letter-spacing: 1px;
}

.info strong {
    color: #34344c;
}

/* FORMS */
.forms-column {
    display: flex;
    flex-direction: column;
    gap: 22px;
}

.form-card h2 {
    font-size: 18px;
    margin-bottom: 7px;
}

.form-description {
    color: #999;
    font-size: 12px;
    margin-bottom: 23px;
    line-height: 1.6;
}

.form-group {
    margin-bottom: 17px;
}

.form-group label {
    display: block;
    font-size: 12px;
    font-weight: bold;
    margin-bottom: 9px;
    color: #55556d;
}

.form-group input {
    width: 100%;
    padding: 13px 14px;
    border: 1px solid #e2e2ec;
    border-radius: 8px;
    outline: none;
    font-size: 13px;
    font-family: Arial, sans-serif;
    transition: .2s;
}

.form-group input:focus {
    border-color: #715be7;
    box-shadow: 0 0 0 3px rgba(113, 91, 231, .09);
}

.btn {
    display: inline-block;
    border: none;
    background: #715be7;
    color: white;
    padding: 13px 20px;
    border-radius: 8px;
    font-size: 12px;
    font-weight: bold;
    cursor: pointer;
    transition: .2s;
}

.btn:hover {
    background: #5c47ce;
}

.password-btn {
    background: #252544;
}

.password-btn:hover {
    background: #39345f;
}

/* RESPONSIVE */
@media(max-width: 950px) {
    .profile-layout {
        grid-template-columns: 1fr;
    }

    .profile-card {
        max-width: 100%;
    }
}

@media(max-width: 650px) {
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
        padding: 13px 5px;
    }

    .nav-icon {
        flex-basis: auto;
    }

    .bottom {
        margin-top: 25px;
    }

    .main {
        margin-left: 72px;
    }

    .content {
        padding: 22px 13px;
    }

    .topbar {
        padding: 0 13px;
    }

    .topbar small {
        font-size: 10px;
    }

    .profile-card,
    .form-card {
        padding: 22px 17px;
    }
}
</style>
</head>

<body>

<aside class="sidebar">

    <div class="logo">learnova<span>.</span></div>

    <div class="menu-title">MAIN MENU</div>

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

    <?php if ($role === 'teacher' || $role === 'admin'): ?>
    <a href="index.php?page=submissions" class="nav-link">
        <span class="nav-icon">▥</span>
        <span>Student Submissions</span>
    </a>
    <?php endif; ?>

    <a href="index.php?page=announcements" class="nav-link">
        <span class="nav-icon">♧</span>
        <span>Announcements</span>
    </a>

    <?php if ($role === 'student'): ?>
    <a href="index.php?page=grades" class="nav-link">
        <span class="nav-icon">▥</span>
        <span>Grades & Progress</span>
    </a>
    <?php endif; ?>

    <?php if ($role === 'admin'): ?>
    <a href="index.php?page=admin" class="nav-link">
        <span class="nav-icon">⚙</span>
        <span>System Management</span>
    </a>
    <?php endif; ?>

    <div class="bottom">

        <a href="index.php?page=profile" class="nav-link active">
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
        <small>LEARNOVA / MY PROFILE</small>
        <strong><?= clean($name) ?></strong>
    </header>

    <div class="content">

        <div class="heading">
            <h1>My Profile</h1>
            <p>Manage your personal information and account security.</p>
        </div>

        <?php if ($success): ?>
            <div class="alert success"><?= clean($success) ?></div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert error"><?= clean($error) ?></div>
        <?php endif; ?>

        <div class="profile-layout">

            <!-- PROFILE INFORMATION -->
            <section class="profile-card">

                <div class="avatar">
                    <?= clean(strtoupper(substr($name, 0, 1))) ?>
                </div>

                <h2><?= clean($name) ?></h2>

                <span class="badge">
                    <?= clean(ucfirst($role)) ?> Account
                </span>

                <div class="profile-details">

                    <div class="info">
                        <span>FULL NAME</span>
                        <strong><?= clean($name) ?></strong>
                    </div>

                    <div class="info">
                        <span>EMAIL ADDRESS</span>
                        <strong><?= clean($email) ?></strong>
                    </div>

                    <div class="info">
                        <span>ACCOUNT ROLE</span>
                        <strong><?= clean(ucfirst($role)) ?></strong>
                    </div>

                </div>

            </section>

            <div class="forms-column">

                <!-- EDIT PROFILE -->
                <section class="form-card">

                    <h2>Edit Profile</h2>

                    <p class="form-description">
                        Update your name and email address.
                    </p>

                    <form method="POST" action="index.php?page=profile">

                        <input type="hidden" name="action" value="update_profile">

                        <div class="form-group">
                            <label>Full Name</label>
                            <input
                                type="text"
                                name="name"
                                value="<?= clean($name) ?>"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>Email Address</label>
                            <input
                                type="email"
                                name="email"
                                value="<?= clean($email) ?>"
                                required
                            >
                        </div>

                        <button type="submit" class="btn">
                            Save Changes
                        </button>

                    </form>

                </section>

                <!-- CHANGE PASSWORD -->
                <section class="form-card">

                    <h2>Change Password</h2>

                    <p class="form-description">
                        Keep your Learnova account secure by using a strong password.
                    </p>

                    <form method="POST" action="index.php?page=profile">

                        <input type="hidden" name="action" value="change_password">

                        <div class="form-group">
                            <label>Current Password</label>
                            <input
                                type="password"
                                name="current_password"
                                placeholder="Enter your current password"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>New Password</label>
                            <input
                                type="password"
                                name="new_password"
                                placeholder="At least 8 characters"
                                minlength="8"
                                required
                            >
                        </div>

                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input
                                type="password"
                                name="confirm_password"
                                placeholder="Re-enter your new password"
                                minlength="8"
                                required
                            >
                        </div>

                        <button type="submit" class="btn password-btn">
                            Update Password
                        </button>

                    </form>

                </section>

            </div>

        </div>

    </div>

</main>

</body>
</html>
