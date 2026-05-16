<?php
session_start();
require_once __DIR__ . '/config.php';

function safeText($value) {
    return trim((string)$value);
}

function redirect($url) {
    header("Location: $url");
    exit;
}

// If already logged in → go to dashboard
if (!empty($_SESSION['admin_logged_in'])) {
    redirect('admin.php');
}

$loginError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = safeText($_POST['username'] ?? '');
    $password = safeText($_POST['password'] ?? '');

    // Check credentials (from config.php)
    if (
        isset($adminUser, $adminPassword) &&
        hash_equals($adminUser, $username) &&
        hash_equals($adminPassword, $password)
    ) {
        session_regenerate_id(true); // 🔐 security
        $_SESSION['admin_logged_in'] = true;

        redirect('admin.php');
    } else {
        $loginError = 'Invalid username or password.';
    }
}
?>