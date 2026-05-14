<?php
session_start();
require_once __DIR__ . '/config.php';

if (empty($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/navbar.php';

$message = '';
$error = false;

$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

function safeText($v) {
    return trim((string)$v);
}

function redirect($url) {
    header("Location: $url");
    exit;
}

/* IMAGE UPLOAD */
function handleImageUpload($inputName) {
    global $uploadDir;

    if (empty($_FILES[$inputName]) || $_FILES[$inputName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$inputName];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("Upload error.");
    }

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed = ['image/jpeg','image/png','image/gif','image/webp'];

    if (!in_array($mime, $allowed)) {
        throw new Exception("Invalid image type.");
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception("Image too large.");
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = uniqid("product_", true) . "." . $ext;

    $path = $uploadDir . $name;

    if (!move_uploaded_file($file['tmp_name'], $path)) {
        throw new Exception("Upload failed.");
    }

    return "uploads/" . $name;
}

/* DB */
$pdo = new PDO(
    "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
    $dbUser,
    $dbPassword,
    [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
);

/* LOGOUT */
if (($_POST['action'] ?? '') === 'logout') {
    session_destroy();
    redirect('login.php');
}

/* ACTION HANDLER */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {

        $action = $_POST['action'] ?? '';

        if ($action === 'add_category') {
            $pdo->prepare("INSERT INTO categories (name, slug, icon, image) VALUES (?,?,?,?)")
                ->execute([
                    safeText($_POST['name']),
                    safeText($_POST['slug']),
                    safeText($_POST['icon']) ?: 'Smartphone',
                    safeText($_POST['image'])
                ]);
            $message = "Category added";
        }

        if ($action === 'add_subcategory') {
            $pdo->prepare("INSERT INTO subcategories (category_id, name, slug) VALUES (?,?,?)")
                ->execute([
                    (int)$_POST['category_id'],
                    safeText($_POST['name']),
                    safeText($_POST['slug'])
                ]);
            $message = "Subcategory added";
        }

        if ($action === 'add_product') {

            $id = (int)($_POST['product_id'] ?? 0);

            $image = handleImageUpload('product_image_file');
            if (!$image) $image = safeText($_POST['image']);

            if (!$image) throw new Exception("Image required");

            $data = [
                safeText($_POST['name']),
                safeText($_POST['brand']),
                (float)$_POST['price'],
                $_POST['original_price'] !== '' ? (float)$_POST['original_price'] : null,
                $image,
                (float)$_POST['rating'],
                safeText($_POST['specs']),
                safeText($_POST['colors']),
                safeText($_POST['category']),
                safeText($_POST['subcategory']),
                isset($_POST['is_on_sale']) ? 1 : 0,
                isset($_POST['is_new_arrival']) ? 1 : 0,
                safeText($_POST['description'])
            ];

            if ($id > 0) {
                $data[] = $id;

                $pdo->prepare("UPDATE products SET name=?, brand=?, price=?, original_price=?, image=?, rating=?, specs_json=?, colors_json=?, category_slug=?, subcategory_slug=?, is_on_sale=?, is_new_arrival=?, description=? WHERE id=?")
                    ->execute($data);

                $message = "Updated";
            } else {
                $pdo->prepare("INSERT INTO products (name, brand, price, original_price, image, rating, specs_json, colors_json, category_slug, subcategory_slug, is_on_sale, is_new_arrival, description)
                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)")
                    ->execute($data);

                $message = "Added";
            }
        }

    } catch (Exception $e) {
        $error = true;
        $message = $e->getMessage();
    }
}

/* DATA */
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
$subcategories = $pdo->query("SELECT s.*, c.name AS category_name FROM subcategories s LEFT JOIN categories c ON c.id=s.category_id")->fetchAll(PDO::FETCH_ASSOC);
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>