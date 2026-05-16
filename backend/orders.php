<?php
session_start();
require_once __DIR__ . '/config.php';

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

/* DB CONNECT */
try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPassword,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
} catch (PDOException $e) {
    die("DB ERROR: " . $e->getMessage());
}

/* UPDATE STATUS */
if (($_POST['action'] ?? '') === 'update_status') {

    $stmt = $pdo->prepare("UPDATE orders SET status=? WHERE id=?");
    $stmt->execute([
        $_POST['status'],
        $_POST['order_id']
    ]);

    header("Location: orders.php");
    exit;
}

/* FETCH ORDERS */
$orders = $pdo->query("SELECT * FROM orders ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Orders</title>

    <style>
        body {
            font-family: Arial;
            background: #f3f4f6;
            margin: 0;
        }

        .main {
            margin-left: 260px;
            padding: 20px;
        }

        .card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        select {
            padding: 8px;
        }

        button {
            padding: 8px 12px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }

        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            color: white;
        }

        .Pending { background: #f59e0b; }
        .Packing { background: #3b82f6; }
        .Dispatched { background: #8b5cf6; }
        .Delivered { background: #10b981; }
    </style>
</head>

<body>

<?php include __DIR__ . '/sidebar.php'; ?>

<div class="main">

<?php include __DIR__ . '/navbar.php'; ?>

<div class="card">
    <h2>Orders Management</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Total</th>
            <th>Status</th>
            <th>Update</th>
        </tr>

        <?php foreach ($orders as $o): ?>
        <tr>
            <td>#<?= $o['id'] ?></td>
            <td><?= htmlspecialchars($o['first_name'] . ' ' . $o['last_name']) ?></td>
            <td>LKR <?= number_format($o['total'], 2) ?></td>

            <td>
                <span class="badge <?= $o['status'] ?>">
                    <?= $o['status'] ?>
                </span>
            </td>

            <td>
                <form method="POST">
                    <input type="hidden" name="action" value="update_status">
                    <input type="hidden" name="order_id" value="<?= $o['id'] ?>">

                    <select name="status">
                        <option value="Pending">Pending</option>
                        <option value="Packing">Packing</option>
                        <option value="Dispatched">Dispatched</option>
                        <option value="Delivered">Delivered</option>
                    </select>

                    <button type="submit">Update</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>
</div>

<?php include __DIR__ . '/footer.php'; ?>

</div>

</body>
</html>