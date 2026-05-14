<?php
session_start();
require_once __DIR__ . '/config.php';

if (!empty($_SESSION['admin_logged_in']) === false) {
    header('Location: login.php');
    exit;
}

$message = '';
$error = false;

// Upload folder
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

/**
 * SAFE IMAGE UPLOAD (FIXED)
 */
function handleImageUpload($inputName) {
    global $uploadDir;

    if (empty($_FILES[$inputName]) || $_FILES[$inputName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$inputName];

    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception("Upload error.");
    }

    // safer mime check
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);

    $allowed = ['image/jpeg','image/png','image/gif','image/webp'];

    if (!in_array($mime, $allowed)) {
        throw new Exception("Invalid image type.");
    }

    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception("Image too large (max 5MB).");
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = uniqid("product_", true) . "." . $ext;

    $path = $uploadDir . $name;

    if (!move_uploaded_file($file['tmp_name'], $path)) {
        throw new Exception("Failed to upload image.");
    }

    return "uploads/" . $name;
}

/**
 * DB CONNECT (FIXED SAFE DEFAULT MYSQL)
 */
try {
    $dbType = $dbType ?? 'mysql';

    if ($dbType === 'sqlite') {
        $pdo = new PDO('sqlite:' . __DIR__ . '/techmart.db');

        $pdo->exec("
            CREATE TABLE IF NOT EXISTS categories (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT,
                slug TEXT UNIQUE,
                icon TEXT,
                image TEXT
            );

            CREATE TABLE IF NOT EXISTS subcategories (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                category_id INTEGER,
                name TEXT,
                slug TEXT
            );

            CREATE TABLE IF NOT EXISTS products (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT,
                brand TEXT,
                price REAL,
                original_price REAL,
                image TEXT,
                rating REAL,
                specs_json TEXT,
                colors_json TEXT,
                category_slug TEXT,
                subcategory_slug TEXT,
                is_on_sale INTEGER,
                is_new_arrival INTEGER,
                description TEXT
            );
        ");
    } else {
        $pdo = new PDO(
            "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
            $dbUser,
            $dbPassword,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }
} catch (Exception $e) {
    die("DB Error: " . $e->getMessage());
}

/**
 * PARSERS
 */
function parseSpecs($raw) {
    $lines = explode("\n", trim($raw));
    $out = [];

    foreach ($lines as $l) {
        $parts = explode(":", $l, 2);
        if (count($parts) === 2) {
            $out[trim($parts[0])] = trim($parts[1]);
        }
    }
    return json_encode($out);
}

function parseColors($raw) {
    return json_encode(array_values(array_filter(array_map('trim', explode(',', $raw)))));
}

/**
 * HANDLE POST (FIXED SINGLE FLOW)
 */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    try {

        if ($action === 'logout') {
            session_destroy();
            redirect('login.php');
        }

        // CATEGORY
        if ($action === 'add_category') {
            $stmt = $pdo->prepare("INSERT INTO categories (name, slug, icon, image)
                                   VALUES (?, ?, ?, ?)");
            $stmt->execute([
                safeText($_POST['name']),
                safeText($_POST['slug']),
                safeText($_POST['icon']) ?: 'Smartphone',
                safeText($_POST['image'])
            ]);
            $message = "Category added";
        }

        // SUBCATEGORY
        if ($action === 'add_subcategory') {
            $stmt = $pdo->prepare("INSERT INTO subcategories (category_id, name, slug)
                                   VALUES (?, ?, ?)");
            $stmt->execute([
                (int)$_POST['category_id'],
                safeText($_POST['name']),
                safeText($_POST['slug'])
            ]);
            $message = "Subcategory added";
        }

        // PRODUCT ADD / UPDATE
        if ($action === 'add_product') {

            $id = (int)($_POST['product_id'] ?? 0);

            $image = handleImageUpload('product_image_file');
            if (!$image) {
                $image = safeText($_POST['image']);
            }

            if (!$image) {
                throw new Exception("Image required");
            }

            $data = [
                safeText($_POST['name']),
                safeText($_POST['brand']),
                (float)$_POST['price'],
                $_POST['original_price'] !== '' ? (float)$_POST['original_price'] : null,
                $image,
                (float)$_POST['rating'],
                parseSpecs($_POST['specs']),
                parseColors($_POST['colors']),
                safeText($_POST['category']),
                safeText($_POST['subcategory']),
                isset($_POST['is_on_sale']) ? 1 : 0,
                isset($_POST['is_new_arrival']) ? 1 : 0,
                safeText($_POST['description'])
            ];

            if ($id > 0) {
                $data[] = $id;

                $pdo->prepare("UPDATE products SET
                    name=?, brand=?, price=?, original_price=?, image=?, rating=?,
                    specs_json=?, colors_json=?, category_slug=?, subcategory_slug=?,
                    is_on_sale=?, is_new_arrival=?, description=?
                    WHERE id=?")->execute($data);

                $message = "Product updated";
            } else {
                $pdo->prepare("INSERT INTO products
                    (name, brand, price, original_price, image, rating,
                     specs_json, colors_json, category_slug, subcategory_slug,
                     is_on_sale, is_new_arrival, description)
                    VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)")->execute($data);

                $message = "Product added";
            }
        }

        // DELETE PRODUCT
        if ($action === 'delete_product') {
            $pdo->prepare("DELETE FROM products WHERE id=?")
                ->execute([(int)$_POST['product_id']]);
            $message = "Deleted";
        }

        if ($action === 'delete_category') {
            $pdo->prepare("DELETE FROM categories WHERE id=?")
                ->execute([(int)$_POST['category_id']]);
            $message = "Category deleted";
        }

        if ($action === 'delete_subcategory') {
            $pdo->prepare("DELETE FROM subcategories WHERE id=?")
                ->execute([(int)$_POST['subcategory_id']]);
            $message = "Subcategory deleted";
        }

    } catch (Exception $e) {
        $message = $e->getMessage();
        $error = true;
    }
}

// DATA LOAD
$categories = $pdo->query("SELECT * FROM categories")->fetchAll(PDO::FETCH_ASSOC);
$subcategories = $pdo->query("
    SELECT s.*, c.name AS category_name
    FROM subcategories s
    LEFT JOIN categories c ON c.id = s.category_id
")->fetchAll(PDO::FETCH_ASSOC);

$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>