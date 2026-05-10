<?php
session_start();
require_once __DIR__ . '/config.php';

if (empty($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

$pdo = new PDO(
    "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
    $dbUser,
    $dbPassword,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

$totalSales = $pdo->query("
SELECT SUM(total) as total FROM orders
")->fetch(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Sales</title>
<style>
body{font-family:Arial;background:#f3f4f6;padding:20px}
.card{background:#fff;padding:20px;border-radius:12px}
</style>
</head>
<body>

<div class="card">
<h1>Total Sales</h1>
<h2>Rs. <?= number_format($totalSales['total'] ?? 0,2) ?></h2>
</div>

</body>
</html>