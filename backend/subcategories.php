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

/* ACTIONS */
$action = $_POST['action'] ?? '';

if ($action === 'add_subcategory') {
    $stmt = $pdo->prepare("INSERT INTO subcategories (category_id, name, slug) VALUES (?,?,?)");
    $stmt->execute([
        $_POST['category_id'],
        $_POST['name'],
        $_POST['slug']
    ]);
    header("Location: subcategories.php");
    exit;
}

if ($action === 'update_subcategory') {
    $stmt = $pdo->prepare("UPDATE subcategories SET category_id=?, name=?, slug=? WHERE id=?");
    $stmt->execute([
        $_POST['category_id'],
        $_POST['name'],
        $_POST['slug'],
        $_POST['id']
    ]);
    header("Location: subcategories.php");
    exit;
}

if ($action === 'delete_subcategory') {
    $stmt = $pdo->prepare("DELETE FROM subcategories WHERE id=?");
    $stmt->execute([$_POST['id']]);
    header("Location: subcategories.php");
    exit;
}

/* DATA */
$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

$subcategories = $pdo->query("
    SELECT s.*, c.name AS category_name
    FROM subcategories s
    LEFT JOIN categories c ON c.id = s.category_id
    ORDER BY s.id DESC
")->fetchAll(PDO::FETCH_ASSOC);

/* EDIT MODE */
$edit = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM subcategories WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $edit = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Subcategories</title>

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

        input, select {
            width: 100%;
            padding: 10px;
            margin: 6px 0;
        }

        button {
            padding: 10px 15px;
            background: #2563eb;
            color: #fff;
            border: none;
            border-radius: 8px;
            cursor: pointer;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        a {
            text-decoration: none;
            color: #2563eb;
        }
    </style>
</head>

<body>

<?php include __DIR__ . '/sidebar.php'; ?>

<div class="main">

<?php include __DIR__ . '/navbar.php'; ?>

<!-- FORM -->
<div class="card">
    <h2><?= $edit ? "Edit Subcategory" : "Add Subcategory" ?></h2>

    <form method="POST">
        <input type="hidden" name="action" value="<?= $edit ? 'update_subcategory' : 'add_subcategory' ?>">

        <?php if ($edit): ?>
            <input type="hidden" name="id" value="<?= $edit['id'] ?>">
        <?php endif; ?>

        <!-- CATEGORY DROPDOWN -->
        <select name="category_id" required>
            <option value="">Select Category</option>
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>"
                    <?= ($edit && $edit['category_id'] == $c['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($c['name']) ?>
                </option>
            <?php endforeach; ?>
        </select>

        <input name="name" placeholder="Subcategory Name"
               value="<?= $edit['name'] ?? '' ?>" required>

        <input name="slug" placeholder="Slug"
               value="<?= $edit['slug'] ?? '' ?>" required>

        <button type="submit">
            <?= $edit ? "Update Subcategory" : "Create Subcategory" ?>
        </button>
    </form>
</div>

<!-- LIST -->
<div class="card">
    <h2>All Subcategories</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Slug</th>
            <th>Actions</th>
        </tr>

        <?php foreach ($subcategories as $s): ?>
        <tr>
            <td><?= $s['id'] ?></td>
            <td><?= htmlspecialchars($s['name']) ?></td>
            <td><?= htmlspecialchars($s['category_name']) ?></td>
            <td><?= htmlspecialchars($s['slug']) ?></td>
            <td>
                <a href="subcategories.php?edit=<?= $s['id'] ?>">Edit</a>

                <form method="POST" style="display:inline;">
                    <input type="hidden" name="action" value="delete_subcategory">
                    <input type="hidden" name="id" value="<?= $s['id'] ?>">
                    <button style="background:red;" onclick="return confirm('Delete?')">
                        Delete
                    </button>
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