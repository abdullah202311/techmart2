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
    // Always show login form, even if already logged in
    // User can login again if they want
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
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family: Inter, system-ui, sans-serif; color:#111827; min-height:100vh; display:flex; align-items:center; justify-content:center; overflow:hidden; }
        
        /* Video Background */
        .video-background { position:fixed; top:0; left:0; width:100%; height:100%; object-fit:cover; z-index:-1; }
        .video-overlay { position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:-1; }
        
        /* Login Box */
        .login-container { width:100%; max-width:420px; padding:20px; z-index:10; }
        .login-box { background:rgba(255,255,255,0.95); backdrop-filter:blur(10px); border:1px solid rgba(229,231,235,0.3); border-radius:20px; padding:40px; box-shadow:0 24px 64px rgba(15,23,42,.15); }
        
        h1 { margin:0 0 18px; font-size:28px; font-weight:700; color:#111827; }
        label { display:block; margin-bottom:6px; font-weight:600; color:#374151; }
        input { width:100%; padding:12px 14px; border:1px solid #d1d5db; border-radius:12px; font:inherit; margin-bottom:18px; transition:border-color 0.3s; }
        input:focus { outline:none; border-color:#2563eb; box-shadow:0 0 0 3px rgba(37,99,235,0.1); }
        
        button { width:100%; padding:12px 14px; border:none; border-radius:12px; background:#2563eb; color:#fff; font-weight:700; cursor:pointer; margin-bottom:12px; transition:all 0.3s; }
        button:hover { background:#1d4ed8; transform:translateY(-2px); box-shadow:0 8px 16px rgba(37,99,235,0.3); }
        
        .btn-secondary { background:#6b7280; }
        .btn-secondary:hover { background:#4b5563; }
        
        .alert { padding:12px 14px; border-radius:12px; margin-bottom:18px; }
        .alert-error { background:#fee2e2; color:#991b1b; border:1px solid #fecaca; }
        .alert-success { background:#d1fae5; color:#065f46; border:1px solid #a7f3d0; }
        
        .hint { color:#6b7280; font-size:.95rem; margin-top:8px; text-align:center; }
        
        a { text-decoration:none; }
        
        @media (max-width: 600px) {
            .login-box { padding:30px 20px; }
            h1 { font-size:24px; }
        }
    </style>
</head>
<body>
    <!-- Video Background -->
    <video autoplay muted loop class="video-background">
        <source src="https://videos.pexels.com/video-files/3571200/3571200-hd_1920_1080_24fps.mp4" type="video/mp4">
        Your browser does not support HTML5 video.
    </video>
    <div class="video-overlay"></div>

    <div class="login-container">
        <div class="login-box">
            <h1>Admin Login</h1>
            <?php if ($loginError): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($loginError); ?></div>
            <?php endif; ?>
            <form method="POST">
                <label for="username">Username</label>
                <input id="username" name="username" autocomplete="username" required />
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required />
                <button type="submit">Sign In</button>
            </form>
            <a href="http://localhost:5173/" style="display:block; text-decoration:none;">
                <button type="button" class="btn-secondary">← Back to Home</button>
            </a>
            <p class="hint">Login with the given credentials.</p>
        </div>
    </div>
</body>
</html>
