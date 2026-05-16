<?php
session_start();
require_once __DIR__ . '/config.php';

if (empty($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

/* DB */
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

/* EDIT PRODUCT */
$editProduct = null;

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([$_GET['edit']]);
    $editProduct = $stmt->fetch(PDO::FETCH_ASSOC);
}

/* IMAGE UPLOAD */
$uploadDir = __DIR__ . "/uploads/";

if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

function uploadImage($input)
{
    global $uploadDir;

    if (!isset($_FILES[$input]) || $_FILES[$input]['error'] == UPLOAD_ERR_NO_FILE) {
        return '';
    }

    $file = $_FILES[$input];
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $fileName = time() . "_" . rand(1000, 9999) . "." . $ext;

    move_uploaded_file($file['tmp_name'], $uploadDir . $fileName);

    return "uploads/" . $fileName;
}

/* SAVE / UPDATE PRODUCT */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $image = uploadImage("image_file");

    if (!$image && !empty($_POST['old_image'])) {
        $image = $_POST['old_image'];
    }

    $isEdit = !empty($_POST['product_id']);

    if ($isEdit) {

        $stmt = $pdo->prepare("
            UPDATE products SET
                name=?,
                brand=?,
                price=?,
                original_price=?,
                image=?,
                category_slug=?,
                subcategory_slug=?,
                storage=?,
                is_on_sale=?,
                is_new_arrival=?,
                is_featured=?,
                description=?
            WHERE id=?
        ");

        $stmt->execute([
            $_POST['name'],
            $_POST['brand'],
            $_POST['price'],
            $_POST['original_price'] ?: null,
            $image,
            $_POST['category_slug'],
            $_POST['subcategory_slug'] ?? '',
            $_POST['storage'],
            isset($_POST['is_on_sale']) ? 1 : 0,
            isset($_POST['is_new_arrival']) ? 1 : 0,
            isset($_POST['is_featured']) ? 1 : 0,
            $_POST['description'],
            $_POST['product_id']
        ]);

    } else {

        $stmt = $pdo->prepare("
            INSERT INTO products
            (
                name, brand, price, original_price, image,
                rating, specs_json, colors_json,
                category_slug, subcategory_slug,
                storage, is_on_sale, is_new_arrival,
                is_featured, description
            )
            VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
        ");

        $stmt->execute([
            $_POST['name'],
            $_POST['brand'],
            $_POST['price'],
            $_POST['original_price'] ?: null,
            $image,
            4.5,
            '{}',
            '[]',
            $_POST['category_slug'],
            $_POST['subcategory_slug'] ?? '',
            $_POST['storage'],
            isset($_POST['is_on_sale']) ? 1 : 0,
            isset($_POST['is_new_arrival']) ? 1 : 0,
            isset($_POST['is_featured']) ? 1 : 0,
            $_POST['description']
        ]);
    }

    header("Location: products.php");
    exit;
}

/* DATA */
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
$subcategories = $pdo->query("SELECT * FROM subcategories")->fetchAll(PDO::FETCH_ASSOC);
$brands = $pdo->query("SELECT * FROM brands")->fetchAll(PDO::FETCH_ASSOC);
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
<title>Products</title>

<style>
*{box-sizing:border-box;}
body{margin:0;font-family:Arial;background:#f1f5f9;}

.layout{display:flex;min-height:100vh;}
.main{flex:1;display:flex;flex-direction:column;}
.content{padding:25px;flex:1;}

.card{
    background:#fff;
    border-radius:14px;
    padding:25px;
    margin-bottom:25px;
    box-shadow:0 2px 10px rgba(0,0,0,0.08);
}

input,select,textarea{
    width:100%;
    padding:12px;
    border:1px solid #d1d5db;
    border-radius:8px;
    margin-bottom:15px;
}

textarea{height:120px;}

button{
    background:#2563eb;
    color:white;
    border:none;
    padding:12px 20px;
    border-radius:8px;
    cursor:pointer;
}

/* CHECKBOX GROUP */
.checkbox-group{
    display:flex;
    gap:15px;
    flex-wrap:wrap;
    margin-bottom:15px;
}

.checkbox-group label{
    display:flex;
    align-items:center;
    gap:8px;
    background:#f8fafc;
    padding:10px 14px;
    border-radius:8px;
    border:1px solid #e5e7eb;
}

/* TABLE FIX  */
table{
    width:100%;
    border-collapse:collapse;
}

th, td{
    text-align:left;
    padding:14px 16px;
    vertical-align:middle;
}

th{
    background:#eff6ff;
    font-weight:600;
}

td{
    border-bottom:1px solid #e5e7eb;
}
</style>
</head>

<body>

<div class="layout">
<?php require_once __DIR__ . '/sidebar.php'; ?>

<div class="main">
<?php require_once __DIR__ . '/navbar.php'; ?>

<div class="content">

<div class="card">
<h2><?= $editProduct ? "Edit Product" : "Add Product" ?></h2>

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="product_id" value="<?= $editProduct['id'] ?? '' ?>">
<input type="hidden" name="old_image" value="<?= $editProduct['image'] ?? '' ?>">

<!-- CATEGORY -->
<select name="category_slug" required>
<option value="">Select Category</option>
<?php foreach($categories as $c): ?>
<option value="<?= $c['slug'] ?>"
<?= ($editProduct['category_slug'] ?? '') == $c['slug'] ? 'selected' : '' ?>>
<?= $c['name'] ?>
</option>
<?php endforeach; ?>
</select>

<!-- SUBCATEGORY -->
<select name="subcategory_slug">
    <option value="">Select Sub Category</option>

    <?php foreach($subcategories as $s): ?>
        <option value="<?= $s['slug'] ?>"
        <?= ($editProduct['subcategory_slug'] ?? '') == $s['slug'] ? 'selected' : '' ?>>
            <?= $s['name'] ?>
        </option>
    <?php endforeach; ?>

</select>

<!-- BRAND -->
<select name="brand" required>
<option value="">Select Brand</option>
<?php foreach($brands as $b): ?>
<option value="<?= $b['name'] ?>"
<?= ($editProduct['brand'] ?? '') == $b['name'] ? 'selected' : '' ?>>
<?= $b['name'] ?>
</option>
<?php endforeach; ?>
</select>

<!-- NAME -->
<input type="text" name="name" placeholder="Product Name"
value="<?= $editProduct['name'] ?? '' ?>" required>

<!-- PRICE -->
<input type="number" name="price" placeholder="Price"
value="<?= $editProduct['price'] ?? '' ?>" required>

<!-- ORIGINAL PRICE -->
<input type="number" name="original_price" placeholder="Original Price"
value="<?= $editProduct['original_price'] ?? '' ?>">

<!-- STORAGE -->
<select name="storage" required>
<option value="">Select Storage</option>
<?php
$storages = ["64GB","128GB","256GB","512GB","1TB"];
foreach($storages as $s):
?>
<option value="<?= $s ?>"
<?= ($editProduct['storage'] ?? '') == $s ? 'selected' : '' ?>>
<?= $s ?>
</option>
<?php endforeach; ?>
</select>

<!-- IMAGE -->
<input type="file" name="image_file">

<!-- DESCRIPTION -->
<textarea name="description"><?= $editProduct['description'] ?? '' ?></textarea>

<!-- CHECKBOXES -->
<div class="checkbox-group">

<label>
<input type="checkbox" name="is_new_arrival" value="1"
<?= !empty($editProduct['is_new_arrival']) ? 'checked' : '' ?>>
New Arrival
</label>

<label>
<input type="checkbox" name="is_on_sale" value="1"
<?= !empty($editProduct['is_on_sale']) ? 'checked' : '' ?>>
Hot Deal
</label>

<label>
<input type="checkbox" name="is_featured" value="1"
<?= !empty($editProduct['is_featured']) ? 'checked' : '' ?>>
Featured
</label>

</div>

<button type="submit">
<?= $editProduct ? "Update Product" : "Save Product" ?>
</button>

</form>
</div>

<!-- LIST -->
<div class="card">
<h2>Product List</h2>

<table width="100%">
<tr>
<th>ID</th>
<th>Image</th>
<th>Name</th>
<th>Brand</th>
<th>Price</th>
<th>Storage</th>
<th>Flags</th>
<th>Action</th>
</tr>

<?php foreach($products as $p): ?>
<tr>
<td><?= $p['id'] ?></td>
<td><img src="<?= $p['image'] ?>" width="50"></td>
<td><?= $p['name'] ?></td>
<td><?= $p['brand'] ?></td>
<td><?= $p['price'] ?></td>
<td><?= $p['storage'] ?></td>

<td>
<?= $p['is_new_arrival'] ? "🆕 " : "" ?>
<?= $p['is_on_sale'] ? "🔥 " : "" ?>
<?= $p['is_featured'] ? "⭐ " : "" ?>
</td>

<td>
<a href="products.php?edit=<?= $p['id'] ?>">Edit</a>
</td>
</tr>
<?php endforeach; ?>
</table>

</div>

</div>
</div>
</div>

</body>
</html>