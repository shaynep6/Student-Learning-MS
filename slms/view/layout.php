
<?php
$currentPage = $_GET['page'] ?? 'dashboard';
$role = $_SESSION['role'] ?? 'student';
$name = $_SESSION['name'] ?? 'User';

$menu = [
    ['dashboard','Dashboard','▦'],
    ['subjects','My Subjects','▣'],
    ['materials','Learning Materials','▤'],
    ['activities','Assignments & Quizzes','▧'],
    ['announcements','Announcements','♧'],
    ['grades','Grades & Progress','▥']
];

if ($role === 'admin') {
    $menu[] = ['admin','System Management','⚙'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Learnova | <?= ucfirst($currentPage) ?></title>

<style>
*{margin:0;padding:0;box-sizing:border-box}
body{font-family:Arial,sans-serif;background:#f6f7fb;color:#25263b}
a{text-decoration:none;color:inherit}
.app{display:flex;min-height:100vh}
.sidebar{
    width:255px;background:#191a35;color:white;
    position:fixed;top:0;bottom:0;left:0;
    padding:28px 18px;display:flex;flex-direction:column;
    z-index:10
}
.logo{font-size:26px;font-weight:800;padding:0 15px 35px}
.logo span{color:#9a86ff}
.menu-label{font-size:10px;color:#85859f;letter-spacing:2px;
padding:0 15px 15px}
.nav-link{
    display:flex;align-items:center;gap:13px;
    padding:13px 15px;border-radius:10px;
    color:#b7b7ce;font-size:13px;margin-bottom:6px;
    transition:.2s
}
.nav-link:hover,.nav-link.active{
    background:#39345f;color:white
}
.nav-icon{font-size:19px;width:23px;text-align:center}
.sidebar-bottom{margin-top:auto;border-top:1px solid #373751;padding-top:20px}
.main{margin-left:255px;width:calc(100% - 255px);min-height:100vh}
.topbar{
    height:78px;background:white;border-bottom:1px solid #ededf2;
    display:flex;align-items:center;justify-content:space-between;
    padding:0 35px
}
.top-title{font-size:14px;color:#85859a}
.user-info{display:flex;align-items:center;gap:12px;font-size:13px}
.avatar{
    width:39px;height:39px;border-radius:50%;background:#eee9ff;
    color:#715be7;display:flex;align-items:center;
    justify-content:center;font-weight:bold
}
.content{padding:32px 35px}
.page-heading{margin-bottom:25px}
.page-heading h1{font-size:25px;margin-bottom:8px;color:#24243c}
.page-heading p{font-size:13px;color:#9292a4}
.grid{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.stat-card,.panel{
    background:white;border:1px solid #eeeef3;
    border-radius:14px;padding:22px;
    box-shadow:0 3px 15px #20204005
}
.stat-card small{color:#89899d;font-size:12px}
.stat-card h2{font-size:27px;margin:15px 0 5px}
.stat-icon{
    width:42px;height:42px;border-radius:11px;
    display:flex;align-items:center;justify-content:center;
    background:#eeeaff;color:#715be7;font-size:20px
}
.panel{margin-top:22px}
.panel h3{font-size:16px;margin-bottom:20px}
table{width:100%;border-collapse:collapse}
th{text-align:left;color:#9292a5;font-size:11px;
padding:14px;border-bottom:1px solid #eee}
td{padding:15px 14px;border-bottom:1px solid #f0f0f4;
font-size:13px}
tr:last-child td{border:0}
.btn{
    display:inline-block;background:#715be7;color:white;
    padding:10px 16px;border:0;border-radius:8px;
    font-size:12px;font-weight:bold;cursor:pointer
}
.btn:hover{background:#5944c7}
.badge{
    display:inline-block;padding:6px 10px;border-radius:20px;
    font-size:10px;background:#eeeaff;color:#715be7
}
.empty{padding:25px;text-align:center;color:#999;font-size:13px}
.mobile-toggle{display:none}
@media(max-width:900px){
    .grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:650px){
    .sidebar{width:70px;padding:20px 8px}
    .logo{font-size:0;padding:10px 5px 30px}
    .logo:first-letter{font-size:25px}
    .menu-label,.nav-link span:last-child{display:none}
    .nav-link{justify-content:center;padding:14px 5px}
    .nav-icon{font-size:21px}
    .main{margin-left:70px;width:calc(100% - 70px)}
    .content{padding:20px 14px}
    .topbar{padding:0 15px}
    .grid{grid-template-columns:1fr}
}
</style>
</head>
<body>

<div class="app">

<aside class="sidebar">
    <div class="logo">learnova<span>.</span></div>

    <div class="menu-label">MAIN MENU</div>

    <?php foreach($menu as $item): ?>
        <a class="nav-link <?= $currentPage === $item[0] ? 'active' : '' ?>"
           href="index.php?page=<?= $item[0] ?>">
            <span class="nav-icon"><?= $item[2] ?></span>
            <span><?= $item[1] ?></span>
        </a>
    <?php endforeach; ?>

    <div class="sidebar-bottom">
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
        <div class="top-title">Learning Management System / <?= ucfirst($currentPage) ?></div>
        <div class="user-info">
            <div class="avatar">
                <?= strtoupper(substr($name,0,1)) ?>
            </div>
            <div>
                <strong><?= htmlspecialchars($name) ?></strong><br>
                <small style="color:#999"><?= ucfirst($role) ?></small>
            </div>
        </div>
    </header>

    <section class="content">
        <?php include $contentView; ?>
    </section>
</main>

</div>
</body>
</html>
