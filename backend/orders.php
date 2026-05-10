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

if ($_POST['action'] ?? '' === 'update_order_status') {
    $id = (int)$_POST['order_id'];
    $status = $_POST['status'];

    if (in_array($status, ['Pending', 'Shipped', 'Delivered'])) {
        $stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
        $stmt->execute([$status, $id]);
    }
}

$orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC")
              ->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Orders</title>
<style>
body{font-family:Arial;background:#f3f4f6;padding:20px}
.card{background:#fff;padding:20px;border-radius:12px}
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #ddd}
button{padding:8px 12px;background:#2563eb;color:#fff;border:none;border-radius:6px}
</style>
</head>
<body>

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

</body>
</html>