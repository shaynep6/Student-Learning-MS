
<?php

session_start();

require_once 'config/database.php';

require_once 'model/User.php';
require_once 'model/Academic.php';

require_once __DIR__ . '/controller/AuthController.php';
require_once __DIR__ . '/controller/DashboardController.php';
require_once __DIR__ . '/controller/AcademicController.php';
require_once __DIR__ . '/controller/AdminController.php';

$db = (new Database())->connect();

$auth = new AuthController($db);
$dashboard = new DashboardController($db);
$academic = new AcademicController($db);
$admin = new AdminController($db);

$page = $_GET['page'] ?? 'login';

// PUBLIC PAGES
$publicPages = ['login', 'register'];

// CHECK LOGIN
if (
    !in_array($page, $publicPages, true) &&
    !isset($_SESSION['user_id'])
) {
    header("Location: index.php?page=login");
    exit;
}

// REDIRECT LOGGED-IN USERS
if (
    isset($_SESSION['user_id']) &&
    in_array($page, ['login', 'register'], true)
) {
    header("Location: index.php?page=dashboard");
    exit;
}

// ROUTES
switch ($page) {

    // AUTHENTICATION
    case 'login':
        $auth->login();
        break;

    case 'register':
        $auth->register();
        break;

    case 'logout':
        $auth->logout();
        break;

    // DASHBOARD
    case 'dashboard':
        $dashboard->index();
        break;

    // SUBJECTS
    case 'subjects':
        $academic->subjects();
        break;

    case 'addSubject':
        $academic->addSubject();
        break;

    case 'enrollStudent':
        $academic->enrollStudent();
        break;

    // MATERIALS
    case 'materials':
        $academic->materials();
        break;

    case 'uploadMaterial':
        $academic->uploadMaterial();
        break;

    // ACTIVITIES
    case 'activities':
        $academic->activities();
        break;

    case 'addActivity':
        $academic->addActivity();
        break;

    case 'submitActivity':
        $academic->submitActivity();
        break;

    // SUBMISSIONS
    case 'submissions':
        $academic->submissions();
        break;

    case 'gradeSubmission':
        $academic->gradeSubmission();
        break;

    // GRADES
    case 'grades':
        $academic->grades();
        break;

    // ANNOUNCEMENTS
    case 'announcements':
        $academic->announcements();
        break;

    case 'addAnnouncement':
        $academic->addAnnouncement();
        break;

    // ADMIN
    case 'admin':
        $admin->index();
        break;

    case 'changeRole':
        $admin->changeRole();
        break;

    case 'deleteUser':
        $admin->deleteUser();
        break;

    // PROFILE
    case 'profile':
        require 'view/profile.php';
        break;

    default:
        http_response_code(404);
        echo "404 - Page Not Found";
        break;
}
