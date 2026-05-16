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

    if (
        !isset($_FILES[$input]) ||
        $_FILES[$input]['error'] == UPLOAD_ERR_NO_FILE
    ) {
        return '';
    }

    $file = $_FILES[$input];

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);

    $fileName = time() . "_" . rand(1000, 9999) . "." . $ext;

    move_uploaded_file(
        $file['tmp_name'],
        $uploadDir . $fileName
    );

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
            is_on_sale,
            is_new_arrival,
            description
        )
        VALUES
        (?,?,?,?,?,?,?,?,?,?,?,?,?)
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
        0,
        1,
        $_POST['description']
    ]);

    header("Location: products.php");
    exit;
}

/* FETCH */
$categories = $pdo->query("
    SELECT * FROM categories
")->fetchAll(PDO::FETCH_ASSOC);

$products = $pdo->query("
    SELECT * FROM products
    ORDER BY id DESC
")->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html>

<head>
    <title>Products</title>

    <style>

        *{
            box-sizing:border-box;
        }

        body{
            margin:0;
            font-family:Arial;
            background:#f1f5f9;
        }

        .layout{
            display:flex;
            min-height:100vh;
        }

        .main{
            flex:1;
            display:flex;
            flex-direction:column;
            background:#f1f5f9;
        }

        .content{
            padding:25px;
            flex:1;
        }

        .card{
            background:#fff;
            border-radius:14px;
            padding:25px;
            margin-bottom:25px;
            box-shadow:0 2px 10px rgba(0,0,0,0.08);
        }

        h2{
            margin-top:0;
            margin-bottom:20px;
            color:#111827;
        }

        input,
        select,
        textarea{
            width:100%;
            padding:12px;
            border:1px solid #d1d5db;
            border-radius:8px;
            margin-bottom:15px;
            font-size:14px;
        }

        textarea{
            height:120px;
            resize:none;
        }

        button{
            background:#2563eb;
            color:white;
            border:none;
            padding:12px 20px;
            border-radius:8px;
            cursor:pointer;
            font-weight:bold;
        }

        button:hover{
            background:#1d4ed8;
        }

        table{
            width:100%;
            border-collapse:collapse;
        }

        table th{
            background:#eff6ff;
            padding:14px;
            text-align:left;
        }

        table td{
            padding:14px;
            border-bottom:1px solid #e5e7eb;
        }

        .product-image{
            width:60px;
            height:60px;
            object-fit:cover;
            border-radius:8px;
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

                    <input
                        type="text"
                        name="name"
                        placeholder="Product Name"
                        required
                    >

                    <input
                        type="text"
                        name="brand"
                        placeholder="Brand"
                        required
                    >

                    <input
                        type="number"
                        step="0.01"
                        name="price"
                        placeholder="Price"
                        required
                    >

                    <input
                        type="number"
                        step="0.01"
                        name="original_price"
                        placeholder="Original Price"
                    >

                    <select name="category_slug" required>

                        <option value="">
                            Select Category
                        </option>

                        <?php foreach($categories as $c): ?>

                            <option value="<?= $c['slug'] ?>">
                                <?= $c['name'] ?>
                            </option>

                        <?php endforeach; ?>

                    </select>

                    <input
                        type="file"
                        name="image_file"
                        required
                    >

                    <textarea
                        name="description"
                        placeholder="Description"
                    ></textarea>

                    <button type="submit">
                        Save Product
                    </button>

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
                        <th>Category</th>
                    </tr>

                    <?php foreach($products as $p): ?>

                    <tr>

                        <td><?= $p['id'] ?></td>

                        <td>
                            <img
                                src="<?= $p['image'] ?>"
                                class="product-image"
                            >
                        </td>

                        <td><?= htmlspecialchars($p['name']) ?></td>

                        <td><?= htmlspecialchars($p['brand']) ?></td>

                        <td>$<?= $p['price'] ?></td>

                        <td><?= $p['category_slug'] ?></td>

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