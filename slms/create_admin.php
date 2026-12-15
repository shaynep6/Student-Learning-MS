
<?php

require_once 'config/database.php';

$db = (new Database())->connect();

$name = 'System Administrator';
$email = 'admin@learnova.com';
$password = 'LearnovaAdmin@2026';

// Check if admin already exists
$stmt = $db->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);

if ($stmt->fetch()) {
    exit("Admin account already exists!");
}

// Generate secure password hash
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Insert admin account
$stmt = $db->prepare("
    INSERT INTO users (name, email, password, role)
    VALUES (?, ?, ?, 'admin')
");

$stmt->execute([$name, $email, $hashedPassword]);

echo "Default admin account created successfully!";
