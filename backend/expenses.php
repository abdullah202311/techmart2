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

if ($_POST['action'] ?? '' === 'add_expense') {
    $stmt = $pdo->prepare("
    INSERT INTO expenses (description, amount)
    VALUES (?,?)
    ");

    $stmt->execute([
        $_POST['description'],
        $_POST['amount']
    ]);
}

$expenses = $pdo->query("
SELECT * FROM expenses ORDER BY id DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Expenses</title>
<style>
body{font-family:Arial;background:#f3f4f6;padding:20px}
.card{background:#fff;padding:20px;border-radius:12px;margin-bottom:20px}
table{width:100%;border-collapse:collapse}
th,td{padding:10px;border-bottom:1px solid #ddd}
button{padding:10px;background:#2563eb;color:#fff;border:none;border-radius:6px}
input{width:100%;padding:10px;margin-top:10px}
</style>
</head>
<body>

<div class="card">
<h2>Add Expense</h2>

<form method="POST">
<input type="hidden" name="action" value="add_expense">

<input name="description" placeholder="Description" required>

<input name="amount" type="number" placeholder="Amount" required>

<button>Add Expense</button>
</form>
</div>

<div class="card">
<h2>Expense List</h2>

<table>
<tr>
<th>Description</th>
<th>Amount</th>
</tr>

<?php foreach ($expenses as $e): ?>
<tr>
<td><?= htmlspecialchars($e['description']) ?></td>
<td><?= number_format($e['amount'],2) ?></td>
</tr>
<?php endforeach; ?>

</table>
</div>

</body>
</html>