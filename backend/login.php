<?php
session_start();
require_once __DIR__ . '/config.php';

$loggedIn = !empty($_SESSION['admin_logged_in']);
$loginError = '';

function safeText($value)
{
    return trim((string)$value);
}

function checkAdminCredentials(string $username, string $password, string $adminUser, string $adminPassword): bool
{
    return hash_equals((string)$adminUser, $username) && hash_equals((string)$adminPassword, $password);
}

function redirect(string $url)
{
    header('Location: ' . $url);
    exit;
}

if ($loggedIn) {
    // User is already logged in, show the login page anyway
    // They can choose to log out or stay logged in
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'logout') {
        session_destroy();
        redirect('login.php');
    }

    $username = safeText($_POST['username'] ?? '');
    $password = safeText($_POST['password'] ?? '');

    if (checkAdminCredentials($username, $password, $adminUser, $adminPassword)) {
        $_SESSION['admin_logged_in'] = true;
        redirect('admin.php');
    }

    $loginError = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Techmart Admin Login</title>
    <style>
        body { font-family: Inter, system-ui, sans-serif; background:#f3f4f6; color:#111827; margin:0; display:flex; align-items:center; justify-content:center; min-height:100vh; }
        .login-box { width:100%; max-width:420px; background:#fff; border:1px solid #e5e7eb; border-radius:20px; padding:32px; box-shadow:0 24px 64px rgba(15,23,42,.08); }
        h1 { margin:0 0 18px; font-size:28px; }
        label { display:block; margin-bottom:6px; font-weight:600; }
        input { width:100%; padding:12px 14px; border:1px solid #d1d5db; border-radius:12px; font:inherit; margin-bottom:18px; }
        button { width:100%; padding:12px 14px; border:none; border-radius:12px; background:#2563eb; color:#fff; font-weight:700; cursor:pointer; margin-bottom:12px; }
        .btn-secondary { background:#6b7280; }
        .alert { padding:12px 14px; border-radius:12px; margin-bottom:18px; }
        .alert-error { background:#fee2e2; color:#991b1b; }
        .alert-success { background:#d1fae5; color:#065f46; }
        .hint { color:#6b7280; font-size:.95rem; margin-top:8px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h1>Admin Access</h1>
        <?php if ($loginError): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($loginError); ?></div>
        <?php endif; ?>

        <?php if ($loggedIn): ?>
            <div class="alert alert-success">You are already logged in as admin.</div>
            <a href="admin.php" style="text-decoration: none;"><button type="button">Go to Admin Panel</button></a>
            <form method="POST">
                <input type="hidden" name="action" value="logout" />
                <button type="submit" class="btn-secondary">Logout</button>
            </form>
            <p class="hint">You can logout or go directly to the admin panel.</p>
        <?php else: ?>
            <form method="POST">
                <label for="username">Username</label>
                <input id="username" name="username" autocomplete="username" required />
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required />
                <button type="submit">Sign In</button>
            </form>
            <p class="hint">Login with the given credentials.</p>
        <?php endif; ?>
    </div>
</body>
</html>
