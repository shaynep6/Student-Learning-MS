
<?php
$error = $_SESSION['error'] ?? '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Register | Learnova</title>

<style>
*{margin:0;padding:0;box-sizing:border-box}

body{
    font-family:Arial,sans-serif;
    background:#f3f2fa;
    min-height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    padding:20px;
}

.register-card{
    width:480px;
    max-width:100%;
    background:white;
    padding:45px;
    border-radius:22px;
    box-shadow:0 20px 60px #28205216;
}

.logo{
    font-size:27px;
    color:#715be7;
    font-weight:800;
    margin-bottom:30px;
}

h2{
    font-size:28px;
    color:#24243c;
    margin-bottom:10px;
}

.subtitle{
    color:#9998a9;
    font-size:13px;
    margin-bottom:30px;
}

label{
    display:block;
    font-size:13px;
    font-weight:600;
    margin-bottom:9px;
    color:#39394d;
}

input{
    width:100%;
    padding:14px;
    border:1px solid #e4e3ec;
    border-radius:9px;
    margin-bottom:19px;
    outline:none;
}

input:focus{
    border-color:#715be7;
}

button{
    width:100%;
    padding:15px;
    border:0;
    border-radius:9px;
    background:#715be7;
    color:white;
    font-weight:bold;
    cursor:pointer;
    margin-top:5px;
}

button:hover{background:#5943c5}

.error{
    background:#fff0f0;
    color:#c03939;
    padding:12px;
    border-radius:8px;
    font-size:13px;
    margin-bottom:18px;
}

.footer{
    margin-top:25px;
    text-align:center;
    color:#9291a2;
    font-size:13px;
}

a{
    color:#715be7;
    text-decoration:none;
    font-weight:bold;
}
</style>
</head>

<body>

<div class="register-card">

    <div class="logo">learnova.</div>

    <h2>Create an Account</h2>

    <p class="subtitle">
        Register as a student and start your learning journey.
    </p>

    <?php if($error): ?>
        <div class="error">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="index.php?page=register">

        <label>Full Name</label>

        <input
            type="text"
            name="name"
            placeholder="Enter your full name"
            required
        >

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
            placeholder="Minimum 8 characters"
            minlength="8"
            required
        >

        <button type="submit">
            Create My Account →
        </button>

    </form>

    <div class="footer">
        Already have an account?
        <a href="index.php?page=login">Sign In</a>
    </div>

</div>

</body>
</html>
