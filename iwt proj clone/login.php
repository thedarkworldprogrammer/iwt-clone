<?php
// login.php: Login validation with error feedback

session_start();

$hardcoded_email = 'admin@example.com';
$hardcoded_password = 'admin123';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === $hardcoded_email && $password === $hardcoded_password) {
        $_SESSION['logged_in'] = true;
        header('Location: dashboard.php');
        exit;
    } else {
        header('Location: index.html?error=invalid');
        exit;
    }
} else {
    header('Location: index.html');
    exit;
}
?>