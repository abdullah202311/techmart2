<?php
session_start();
require_once __DIR__ . '/config.php';

if (empty($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

/* DB */
$pdo = new PDO(
    "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
    $dbUser,
    $dbPassword,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

/* LOGOUT */
if ($_POST['action'] ?? '' === 'logout') {
    session_destroy();
    header("Location: login.php");
    exit;
}

/* UPDATE STATUS */
if ($_POST['action'] ?? '' === 'update_order_status') {

    $stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->execute([
        $_POST['status'],
        (int)$_POST['order_id']
    ]);

    header("Location: orders.php?updated=1");
    exit;
}

$orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Orders</title>

<style>
body{font-family:Arial;background:#f3f4f6;margin:0}
.container{padding:20px;max-width:1100px;margin:auto}
.card{background:#fff;padding:20px;border-radius:12px}
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #ddd}
button{padding:8px 12px;background:#2563eb;color:#fff;border:none;border-radius:6px}
.nav-actions{display:flex;gap:10px;align-items:center}
.navbar a{padding:8px 12px;background:#2563eb;color:#fff;text-decoration:none;border-radius:6px}
</style>
</head>

<body>

<?php require_once __DIR__ . '/navbar.php'; ?>

<div class="container">

<div class="card">
<h2>Orders</h2>

<table>
<tr>
<th>ID</th>
<th>Customer</th>
<th>Total</th>
<th>Status</th>
<th>Action</th>
</tr>

<?php foreach ($orders as $o): ?>
<tr>
<td><?= $o['id'] ?></td>
<td><?= htmlspecialchars($o['customer_name']) ?></td>
<td><?= number_format($o['total'],2) ?></td>
<td><?= $o['status'] ?></td>

<td>
<form method="POST">
<input type="hidden" name="action" value="update_order_status">
<input type="hidden" name="order_id" value="<?= $o['id'] ?>">

<select name="status">
<option>Pending</option>
<option>Shipped</option>
<option>Delivered</option>
</select>

<button>Update</button>
</form>
</td>

</tr>
<?php endforeach; ?>

</table>

</div>

</div>

</body>
</html>