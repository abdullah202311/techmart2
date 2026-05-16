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

/* SAVE PRODUCT */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $image = uploadImage("image_file");

    $stmt = $pdo->prepare("
        INSERT INTO products
        (
            name,
            brand,
            price,
            original_price,
            image,
            rating,
            specs_json,
            colors_json,
            category_slug,
            subcategory_slug,
            storage,
            is_on_sale,
            is_new_arrival,
            is_featured,
            description
        )
        VALUES
        (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)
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
        '',
        $_POST['storage'],
        isset($_POST['is_on_sale']) ? 1 : 0,
        isset($_POST['is_new_arrival']) ? 1 : 0,
        isset($_POST['is_featured']) ? 1 : 0,
        $_POST['description']
    ]);

    header("Location: products.php");
    exit;
}

/* FETCH */
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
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
        .card{background:#fff;border-radius:14px;padding:25px;margin-bottom:25px;box-shadow:0 2px 10px rgba(0,0,0,0.08);}
        h2{margin-top:0;margin-bottom:20px;}
        input,select,textarea{width:100%;padding:12px;border:1px solid #d1d5db;border-radius:8px;margin-bottom:15px;}
        textarea{height:120px;}
        button{background:#2563eb;color:white;border:none;padding:12px 20px;border-radius:8px;cursor:pointer;}
        button:hover{background:#1d4ed8;}
        table{width:100%;border-collapse:collapse;}
        table th{background:#eff6ff;padding:14px;text-align:left;}
        table td{padding:14px;border-bottom:1px solid #e5e7eb;}
        .product-image{width:60px;height:60px;object-fit:cover;border-radius:8px;}
        label{display:block;margin-bottom:10px;}

        .checkbox-group{
    display:flex;
    gap:20px;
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
    cursor:pointer;
    user-select:none;
}

.checkbox-group input{
    width:auto;
    margin:0;
}
    </style>
</head>

<body>

<div class="layout">

    <?php require_once __DIR__ . '/sidebar.php'; ?>

    <div class="main">

        <?php require_once __DIR__ . '/navbar.php'; ?>

        <div class="content">

            <!-- ADD PRODUCT -->
            <div class="card">

                <h2>Add Product</h2>

                <form method="POST" enctype="multipart/form-data">

                    <input type="text" name="name" placeholder="Product Name" required>

                    <select name="brand" required>
    <option value="">Select Brand</option>

    <?php foreach($brands as $b): ?>
        <option value="<?= $b['name'] ?>">
            <?= $b['name'] ?>
        </option>
    <?php endforeach; ?>

</select>

                    <input type="number" step="0.01" name="price" placeholder="Price" required>

                    <input type="number" step="0.01" name="original_price" placeholder="Original Price">

                    <select name="category_slug" required>
                        <option value="">Select Category</option>
                        <?php foreach($categories as $c): ?>
                            <option value="<?= $c['slug'] ?>"><?= $c['name'] ?></option>
                        <?php endforeach; ?>
                    </select>

                    <!-- STORAGE -->
                    <select name="storage" required>
                        <option value="">Select Storage</option>
                        <option value="64GB">64GB</option>
                        <option value="128GB">128GB</option>
                        <option value="256GB">256GB</option>
                        <option value="512GB">512GB</option>
                        <option value="1TB">1TB</option>
                    </select>

                    <input type="file" name="image_file" required>

                    <textarea name="description" placeholder="Description"></textarea>

                    <!-- CHECKBOXES -->
                     <div class ="checkbox-group">
                    <label>
                        <input type="checkbox" name="is_new_arrival" value="1">
                        New Arrival
                    </label>

                    <label>
                        <input type="checkbox" name="is_on_sale" value="1">
                        Hot Deal / On Sale
                    </label>

                    <label>
                        <input type="checkbox" name="is_featured" value="1">
                        Featured Product
                    </label>
                    </div>

                    <button type="submit">Save Product</button>

                </form>

            </div>

            <!-- PRODUCT LIST -->
            <div class="card">

                <h2>Product List</h2>

                <table>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Name</th>
                        <th>Brand</th>
                        <th>Price</th>
                        <th>Storage</th>
                        <th>Category</th>
                        <th>Flags</th>
                    </tr>

                    <?php foreach($products as $p): ?>
                    <tr>
                        <td><?= $p['id'] ?></td>

                        <td>
                            <img src="<?= $p['image'] ?>" class="product-image">
                        </td>

                        <td><?= htmlspecialchars($p['name']) ?></td>
                        <td><?= htmlspecialchars($p['brand']) ?></td>
                        <td>$<?= $p['price'] ?></td>
                        <td><?= $p['storage'] ?></td>
                        <td><?= $p['category_slug'] ?></td>

                        <td>
                            <?= $p['is_new_arrival'] ? "🆕 New" : "" ?>
                            <?= $p['is_on_sale'] ? "🔥 Deal" : "" ?>
                            <?= $p['is_featured'] ? "⭐ Featured" : "" ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                </table>

            </div>

        </div>

        <?php require_once __DIR__ . '/footer.php'; ?>

    </div>

</div>

</body>
</html>