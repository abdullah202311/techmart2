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

/* ADD EXPENSE */
if ($_POST['action'] ?? '' === 'add_expense') {

    $stmt = $pdo->prepare("INSERT INTO expenses (description, amount) VALUES (?, ?)");
    $stmt->execute([
        $_POST['description'],
        $_POST['amount']
    ]);

    header("Location: expenses.php?success=1");
    exit;
}

/* DELETE */
if ($_POST['action'] ?? '' === 'delete_expense') {
    $pdo->prepare("DELETE FROM expenses WHERE id=?")
        ->execute([(int)$_POST['id']]);

    header("Location: expenses.php?deleted=1");
    exit;
}

$expenses = $pdo->query("SELECT * FROM expenses ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Expenses</title>

<style>
body{font-family:Arial;background:#f3f4f6;margin:0}
.container{padding:20px;max-width:1000px;margin:auto}
.card{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px}
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #ddd}
button{padding:10px 15px;background:#2563eb;color:#fff;border:none;border-radius:6px}
.btn-danger{background:#dc2626}
.btn-danger:hover{background:#b91c1c}
.nav-actions{display:flex;gap:10px;align-items:center}
.navbar a{padding:8px 12px;background:#2563eb;color:#fff;text-decoration:none;border-radius:6px}
</style>
</head>

<body>

<?php require_once __DIR__ . '/navbar.php'; ?>

<div class="container">

<?php if (isset($_GET['success'])): ?>
    <div class="card" style="background:#dcfce7">Added</div>
<?php endif; ?>

<?php if (isset($_GET['deleted'])): ?>
    <div class="card" style="background:#fee2e2">Deleted</div>
<?php endif; ?>

<div class="card">
<h2>Add Expense</h2>

<form method="POST">
<input type="hidden" name="action" value="add_expense">

<input name="description" placeholder="Description" required>
<input name="amount" type="number" step="0.01" required>

<button>Add</button>
</form>
</div>

<div class="card">
<h2>Expense List</h2>

<table>
<tr><th>Description</th><th>Amount</th><th>Action</th></tr>

<?php foreach ($expenses as $e): ?>
<tr>
<td><?= htmlspecialchars($e['description']) ?></td>
<td><?= number_format($e['amount'],2) ?></td>
<td>
<form method="POST">
<input type="hidden" name="action" value="delete_expense">
<input type="hidden" name="id" value="<?= $e['id'] ?>">
<button class="btn-danger">Delete</button>
</form>
</td>
</tr>
<?php endforeach; ?>

</table>
</div>

</div>
</body>
</html>