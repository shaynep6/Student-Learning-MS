
<?php
$error = $_SESSION['error'] ?? '';
$success = $_SESSION['success'] ?? '';

unset($_SESSION['error'], $_SESSION['success']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login | Learnova</title>

<style>
*{margin:0;padding:0;box-sizing:border-box}

body{
    font-family:Arial,sans-serif;
    min-height:100vh;
    background:#f3f2fa;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:20px;
}

.login-container{
    width:100%;
    max-width:1000px;
    min-height:600px;
    background:white;
    display:grid;
    grid-template-columns:1fr 1fr;
    border-radius:25px;
    overflow:hidden;
    box-shadow:0 25px 70px rgba(32,25,75,.12);
}

.login-banner{
    background:linear-gradient(145deg,#171832,#302c5e,#715be7);
    color:white;
    padding:55px;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

.logo{
    font-size:28px;
    font-weight:800;
    letter-spacing:-1px;
}

.logo span{color:#b4a5ff}

.banner-content h1{
    font-size:42px;
    line-height:1.2;
    margin-bottom:20px;
}

.banner-content p{
    color:#d5d2ec;
    line-height:1.8;
    font-size:14px;
}

.banner-footer{
    color:#c1bddf;
    font-size:11px;
}

.login-form{
    padding:65px 55px;
    display:flex;
    flex-direction:column;
    justify-content:center;
}

.login-form h2{
    color:#24243c;
    font-size:30px;
    margin-bottom:10px;
}

.subtitle{
    color:#9695a7;
    font-size:14px;
    margin-bottom:35px;
}

label{
    display:block;
    color:#35354b;
    font-size:13px;
    font-weight:600;
    margin-bottom:9px;
}

input{
    width:100%;
    padding:15px;
    border:1px solid #e5e4ed;
    border-radius:10px;
    margin-bottom:22px;
    outline:none;
    font-size:14px;
}

input:focus{
    border-color:#715be7;
    box-shadow:0 0 0 3px #715be71c;
}

button{
    width:100%;
    padding:16px;
    border:0;
    border-radius:10px;
    background:#715be7;
    color:white;
    font-weight:bold;
    cursor:pointer;
    font-size:14px;
    transition:.2s;
}

button:hover{
    background:#5943c5;
    transform:translateY(-1px);
}

.message{
    padding:13px;
    border-radius:9px;
    margin-bottom:20px;
    font-size:13px;
}

.error{background:#fff0f0;color:#c03939}
.success{background:#e9f9ef;color:#18834b}

.bottom{
    text-align:center;
    margin-top:28px;
    font-size:13px;
    color:#858598;
}

a{
    color:#715be7;
    text-decoration:none;
    font-weight:bold;
}

@media(max-width:700px){
    .login-container{grid-template-columns:1fr}
    .login-banner{display:none}
    .login-form{padding:40px 25px}
}
</style>
</head>

<body>

<div class="login-container">

    <div class="login-banner">

        <div class="logo">
            learnova<span>.</span>
        </div>

        <div class="banner-content">
            <h1>Learn better. Grow smarter.</h1>

            <p>
                Your digital learning space for lessons,
                assignments, quizzes, academic progress,
                and meaningful learning experiences.
            </p>
        </div>

        <div class="banner-footer">
            © 2026 LEARNOVA. ALL RIGHTS RESERVED.
        </div>

    </div>

    <div class="login-form">

        <h2>Welcome back!</h2>

        <p class="subtitle">
            Sign in to access your learning dashboard.
        </p>

        <?php if($error): ?>
            <div class="message error">
                <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>

        <?php if($success): ?>
            <div class="message success">
                <?= htmlspecialchars($success) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="index.php?page=login">

            <label>Email Address</label>

            <input
                type="email"
                name="email"
                placeholder="Enter your email"
                required
            >

            <label>Password</label>

            <input
                type="password"
                name="password"
                placeholder="Enter your password"
                required
            >

            <button type="submit">
                Sign In &nbsp; →
            </button>

        </form>

        <div class="bottom">
            Don't have an account?
            <a href="index.php?page=register">Create Account</a>
        </div>

    </div>

</div>

</body>
</html>
