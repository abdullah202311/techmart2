<?php
session_start();
require_once __DIR__ . '/config.php';

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

/* DB */
try {
    if ($dbType === 'sqlite') {
        $pdo = new PDO('sqlite:' . __DIR__ . '/techmart.db');
    } else {
        $pdo = new PDO(
            "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
            $dbUser,
            $dbPassword
        );
    }
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB ERROR: " . $e->getMessage());
}

/* HELPERS */
function t($v){ return trim((string)$v); }

/* LOGOUT */
if (($_POST['action'] ?? '') === 'logout') {
    session_destroy();
    header("Location: login.php");
    exit;
}

/* ACTIONS */
$action = $_POST['action'] ?? '';

if ($action === 'add_category') {
    $pdo->prepare("INSERT INTO categories(name, slug, icon, image) VALUES (?,?,?,?)")
        ->execute([t($_POST['name']), t($_POST['slug']), t($_POST['icon']), t($_POST['image'])]);
}

if ($action === 'add_subcategory') {
    $pdo->prepare("INSERT INTO subcategories(category_id, name, slug) VALUES (?,?,?)")
        ->execute([(int)$_POST['category_id'], t($_POST['name']), t($_POST['slug'])]);
}

if ($action === 'add_product') {
    $pdo->prepare("
        INSERT INTO products
        (name, brand, price, original_price, image, rating,
        specs_json, colors_json, category_slug, subcategory_slug,
        is_on_sale, is_new_arrival, description)
        VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)
    ")->execute([
        t($_POST['name']),
        t($_POST['brand']),
        (float)$_POST['price'],
        (float)$_POST['original_price'],
        t($_POST['image']),
        (float)$_POST['rating'],
        t($_POST['specs']),
        t($_POST['colors']),
        t($_POST['category']),
        t($_POST['subcategory']),
        isset($_POST['is_on_sale']) ? 1 : 0,
        isset($_POST['is_new_arrival']) ? 1 : 0,
        t($_POST['description'])
    ]);
}

/* DATA */
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);

$subcategories = $pdo->query("
    SELECT s.*, c.name AS category_name
    FROM subcategories s
    LEFT JOIN categories c ON c.id = s.category_id
")->fetchAll(PDO::FETCH_ASSOC);

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Techmart Admin</title>

<style>
body{
    margin:0;
    font-family:Arial;
    background:#f4f6fb;
    display:flex;
}

/* SIDEBAR */
.sidebar{
    width:250px;
    background:#111827;
    color:white;
    height:100vh;
    padding:20px;
    position:fixed;
}

.sidebar h2{
    margin-bottom:20px;
}

.sidebar a{
    display:block;
    color:white;
    text-decoration:none;
    padding:10px;
    margin:6px 0;
    background:#1f2937;
    border-radius:8px;
}

.sidebar a:hover{
    background:#2563eb;
}

/* MAIN */
.main{
    margin-left:270px;
    padding:20px;
    width:100%;
}

/* CARDS */
.card{
    background:white;
    padding:20px;
    border-radius:12px;
    margin-bottom:20px;
    box-shadow:0 2px 10px rgba(0,0,0,0.05);
}

/* INPUTS */
input, select{
    width:100%;
    padding:10px;
    margin-top:8px;
    border:1px solid #ddd;
    border-radius:6px;
}

/* BUTTON */
button{
    margin-top:10px;
    padding:10px;
    background:#2563eb;
    color:white;
    border:none;
    border-radius:6px;
    cursor:pointer;
}

button:hover{
    background:#1d4ed8;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
}

th,td{
    padding:10px;
    border-bottom:1px solid #eee;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>Techmart Admin</h2>

    <a href="#dashboard">Dashboard</a>
    <a href="#category">Categories</a>
    <a href="#subcategory">Subcategories</a>
    <a href="#products">Products</a>

    <form method="POST">
        <input type="hidden" name="action" value="logout">
        <button style="width:100%;background:#dc2626;margin-top:20px;">
            Logout
        </button>
    </form>
</div>

<!-- MAIN -->
<div class="main">

<!-- DASHBOARD -->
<div class="card" id="dashboard">
    <h2>Dashboard</h2>
    <p>Total Categories: <?= count($categories) ?></p>
    <p>Total Subcategories: <?= count($subcategories) ?></p>
    <p>Total Products: <?= count($products) ?></p>
</div>

<!-- CATEGORY -->
<div class="card" id="category">
    <h2>Add Category</h2>
    <form method="POST">
        <input type="hidden" name="action" value="add_category">
        <input name="name" placeholder="Name" required>
        <input name="slug" placeholder="Slug" required>
        <input name="icon" placeholder="Icon">
        <input name="image" placeholder="Image">
        <button>Add Category</button>
    </form>
</div>

<!-- SUBCATEGORY -->
<div class="card" id="subcategory">
    <h2>Add Subcategory</h2>
    <form method="POST">
        <input type="hidden" name="action" value="add_subcategory">

        <input name="name" placeholder="Name" required>
        <input name="slug" placeholder="Slug" required>

        <select name="category_id">
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['id'] ?>">
                    <?= $c['name'] ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button>Add Subcategory</button>
    </form>
</div>

<!-- PRODUCTS -->
<div class="card" id="products">
    <h2>Add Product</h2>

    <form method="POST">
        <input type="hidden" name="action" value="add_product">

        <input name="name" placeholder="Product Name" required>
        <input name="brand" placeholder="Brand">
        <input name="price" placeholder="Price">
        <input name="original_price" placeholder="Original Price">
        <input name="image" placeholder="Image URL">
        <input name="rating" placeholder="Rating">

        <select name="category">
            <?php foreach ($categories as $c): ?>
                <option value="<?= $c['slug'] ?>"><?= $c['name'] ?></option>
            <?php endforeach; ?>
        </select>

        <input name="subcategory" placeholder="Subcategory slug">

        <input name="specs" placeholder="Specs">
        <input name="colors" placeholder="Colors">
        <input name="description" placeholder="Description">

        <label><input type="checkbox" name="is_on_sale"> On Sale</label>
        <label><input type="checkbox" name="is_new_arrival"> New</label>

        <button>Add Product</button>
    </form>
</div>

<!-- PRODUCT TABLE -->
<div class="card">
    <h2>Products</h2>

    <table>
        <tr>
            <th>Name</th>
            <th>Brand</th>
            <th>Price</th>
            <th>Category</th>
        </tr>

        <?php foreach ($products as $p): ?>
        <tr>
            <td><?= htmlspecialchars($p['name']) ?></td>
            <td><?= htmlspecialchars($p['brand']) ?></td>
            <td><?= $p['price'] ?></td>
            <td><?= $p['category_slug'] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

</div>

</body>
</html>