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

if ($action === 'add_category') {
    $stmt = $pdo->prepare("INSERT INTO categories (name, slug, icon, image) VALUES (?,?,?,?)");
    $stmt->execute([
        $_POST['name'],
        $_POST['slug'],
        $_POST['icon'],
        $_POST['image']
    ]);
    header("Location: categories.php");
    exit;
}

if ($action === 'update_category') {
    $stmt = $pdo->prepare("UPDATE categories SET name=?, slug=?, icon=?, image=? WHERE id=?");
    $stmt->execute([
        $_POST['name'],
        $_POST['slug'],
        $_POST['icon'],
        $_POST['image'],
        $_POST['id']
    ]);
    header("Location: categories.php");
    exit;
}

if ($action === 'delete_category') {
    $stmt = $pdo->prepare("DELETE FROM categories WHERE id=?");
    $stmt->execute([$_POST['id']]);
    header("Location: categories.php");
    exit;
}

/* DATA */
$categories = $pdo->query("SELECT * FROM categories ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);

$editCategory = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM categories WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $editCategory = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Categories</title>

    <style>
        body {
            font-family: Arial;
            background: #f3f4f6;
            margin: 0;
        }

        /* MAIN CONTENT SHIFT (FOR SIDEBAR) */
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

        input {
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

<!-- ✅ SIDEBAR -->
<?php include __DIR__ . '/sidebar.php'; ?>

<!-- RIGHT SIDE WRAPPER -->
<div class="main">

    <!-- ✅ NAVBAR -->
    <?php include __DIR__ . '/navbar.php'; ?>

    <!-- PAGE CONTENT -->
    <div class="card">
        <h2><?= $editCategory ? "Edit Category" : "Add Category" ?></h2>

        <form method="POST">
            <input type="hidden" name="action" value="<?= $editCategory ? 'update_category' : 'add_category' ?>">

            <?php if ($editCategory): ?>
                <input type="hidden" name="id" value="<?= $editCategory['id'] ?>">
            <?php endif; ?>

            <input name="name" placeholder="Category Name"
                   value="<?= $editCategory['name'] ?? '' ?>" required>

            <input name="slug" placeholder="Slug"
                   value="<?= $editCategory['slug'] ?? '' ?>" required>

            <input name="icon" placeholder="Icon"
                   value="<?= $editCategory['icon'] ?? '' ?>">

            <input name="image" placeholder="Image URL"
                   value="<?= $editCategory['image'] ?? '' ?>">

            <button type="submit">
                <?= $editCategory ? "Update Category" : "Create Category" ?>
            </button>
        </form>
    </div>

    <div class="card">
        <h2>All Categories</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Slug</th>
                <th>Actions</th>
            </tr>

            <?php foreach ($categories as $c): ?>
                <tr>
                    <td><?= $c['id'] ?></td>
                    <td><?= htmlspecialchars($c['name']) ?></td>
                    <td><?= htmlspecialchars($c['slug']) ?></td>
                    <td>
                        <a href="categories.php?edit=<?= $c['id'] ?>">Edit</a>

                        <form method="POST" style="display:inline;">
                            <input type="hidden" name="action" value="delete_category">
                            <input type="hidden" name="id" value="<?= $c['id'] ?>">
                            <button onclick="return confirm('Delete?')" style="background:red;">
                                Delete
                            </button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

    <!-- ✅ FOOTER -->
    <?php include __DIR__ . '/footer.php'; ?>

</div>

</body>
</html>