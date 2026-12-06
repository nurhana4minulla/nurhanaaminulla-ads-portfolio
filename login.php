<?php
session_start();
require __DIR__ . '/db.php';

if (!empty($_SESSION['is_admin'])) {
    header('Location: admin.php');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    if (password_verify($password, ADMIN_PASSWORD_HASH)) {
        $_SESSION['is_admin'] = true;
        header('Location: admin.php');
        exit;
    }
    $error = 'Invalid password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Portfolio CMS</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&family=JetBrains+Mono:wght@400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body class="admin-body">
    <div class="login-box">
        <p class="mono-tag">PORTFOLIO CMS</p>
        <h1>Admin Sign In</h1>
        <?php if ($error): ?>
            <div class="admin-alert error"><?= e($error) ?></div>
        <?php endif; ?>
        <form method="post" class="admin-form">
            <label>
                Password
                <input type="password" name="password" required autofocus placeholder="password: hana2026">
            </label>
            <div class="button-row">
                <button type="submit" class="btn btn-primary">Sign In</button>
                <a href="index.php" class="btn btn-outline">Back to Site</a>
            </div>
        </form>
    </div>
</body>
</html>