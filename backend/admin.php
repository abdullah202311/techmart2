<?php
session_start();
require_once __DIR__ . '/config.php';

$loggedIn = !empty($_SESSION['admin_logged_in']);
$message = '';
$error = false;

// Create uploads directory if it doesn't exist
$uploadDir = __DIR__ . '/uploads/';
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

function safeText($value)
{
    return trim((string)$value);
}

function handleImageUpload($fileInputName)
{
    global $uploadDir;

    if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null; // No file uploaded
    }

    $file = $_FILES[$fileInputName];

    // Check for upload errors
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('File upload error: ' . $file['error']);
    }

    // Validate file type
    $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    if (!in_array($file['type'], $allowedTypes)) {
        throw new Exception('Invalid file type. Only JPG, PNG, GIF, and WebP are allowed.');
    }

    // Validate file size (max 5MB)
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('File too large. Maximum size is 5MB.');
    }

    // Generate unique filename
    $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = uniqid('product_', true) . '.' . $extension;
    $filepath = $uploadDir . $filename;

    // Move uploaded file
    if (!move_uploaded_file($file['tmp_name'], $filepath)) {
        throw new Exception('Failed to save uploaded file.');
    }

    // Return relative path for database storage
    return 'uploads/' . $filename;
}

function redirect(string $url)
{
    header('Location: ' . $url);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'logout') {
        session_destroy();
        redirect('login.php');
    }
}

if (!$loggedIn) {
    redirect('login.php');
}

try {
    if ($dbType === 'sqlite') {
        $pdo = new PDO('sqlite:' . __DIR__ . '/techmart.db');
        // Create tables if they don't exist
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS categories (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                slug TEXT NOT NULL UNIQUE,
                icon TEXT DEFAULT 'Smartphone',
                image TEXT DEFAULT ''
            );
            CREATE TABLE IF NOT EXISTS subcategories (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                category_id INTEGER NOT NULL,
                name TEXT NOT NULL,
                slug TEXT NOT NULL,
                FOREIGN KEY (category_id) REFERENCES categories(id)
            );
            CREATE TABLE IF NOT EXISTS products (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                name TEXT NOT NULL,
                brand TEXT NOT NULL,
                price REAL NOT NULL,
                original_price REAL,
                image TEXT DEFAULT '',
                rating REAL DEFAULT 4.5,
                specs_json TEXT DEFAULT '[]',
                colors_json TEXT DEFAULT '[]',
                category_slug TEXT NOT NULL,
                subcategory_slug TEXT NOT NULL,
                is_on_sale INTEGER DEFAULT 0,
                is_new_arrival INTEGER DEFAULT 0,
                description TEXT DEFAULT ''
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
} catch (PDOException $exception) {
    die('Database connection failed: ' . htmlspecialchars($exception->getMessage()));
}

function parseSpecs(string $raw): string
{
    $lines = array_filter(array_map('trim', explode("\n", $raw)));
    $specs = [];

    foreach ($lines as $line) {
        [$key, $value] = array_map('trim', array_pad(explode(':', $line, 2), 2, ''));
        if ($key !== '') {
            $specs[$key] = $value;
        }
    }

    return json_encode($specs, JSON_UNESCAPED_UNICODE);
}

function parseColors(string $raw): string
{
    $colors = array_values(array_filter(array_map('trim', explode(',', $raw))));
    return json_encode($colors, JSON_UNESCAPED_UNICODE);
}

$message = '';
$error = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    try {
        if ($action === 'add_category') {
            $name = safeText($_POST['name'] ?? '');
            $slug = safeText($_POST['slug'] ?? '');
            $icon = safeText($_POST['icon'] ?? '');
            $image = safeText($_POST['image'] ?? '');

            if (!$name || !$slug) {
                throw new Exception('Category name and slug are required.');
            }

            $stmt = $pdo->prepare('INSERT INTO categories (name, slug, icon, image) VALUES (:name, :slug, :icon, :image)');
            $stmt->execute([
                ':name' => $name,
                ':slug' => $slug,
                ':icon' => $icon ?: 'Smartphone',
                ':image' => $image ?: '',
            ]);
            $message = 'Category added successfully.';
        } elseif ($action === 'add_subcategory') {
            $categoryId = (int)($_POST['category_id'] ?? 0);
            $name = safeText($_POST['name'] ?? '');
            $slug = safeText($_POST['slug'] ?? '');

            if (!$categoryId || !$name || !$slug) {
                throw new Exception('Category, subcategory name, and slug are required.');
            }

            $stmt = $pdo->prepare('INSERT INTO subcategories (category_id, name, slug) VALUES (:category_id, :name, :slug)');
            $stmt->execute([
                ':category_id' => $categoryId,
                ':name' => $name,
                ':slug' => $slug,
            ]);
            $message = 'Subcategory added successfully.';
        } elseif ($action === 'add_product') {
            $productId = isset($_POST['product_id']) ? (int)$_POST['product_id'] : 0;
            $name = safeText($_POST['name'] ?? '');
            $brand = safeText($_POST['brand'] ?? '');
            $price = (float)($_POST['price'] ?? 0);
            $originalPrice = $_POST['original_price'] !== '' ? (float)$_POST['original_price'] : null;

            // Handle image upload or URL
            $uploadedImagePath = handleImageUpload('product_image_file');
            $imageUrl = safeText($_POST['image'] ?? '');
            $image = $uploadedImagePath ?: $imageUrl;

            $rating = min(max((float)($_POST['rating'] ?? 4.5), 0), 5);
            $categorySlug = safeText($_POST['category'] ?? '');
            $subcategorySlug = safeText($_POST['subcategory'] ?? '');
            $isOnSale = isset($_POST['is_on_sale']) ? 1 : 0;
            $isNewArrival = isset($_POST['is_new_arrival']) ? 1 : 0;
            $description = safeText($_POST['description'] ?? '');
            $specsJson = parseSpecs($_POST['specs'] ?? '');
            $colorsJson = parseColors($_POST['colors'] ?? '');

            if (!$name || !$brand || !$price || !$categorySlug || !$subcategorySlug) {
                throw new Exception('Product name, brand, price, category, and subcategory are required.');
            }

            if (!$image) {
                throw new Exception('Product image is required. Please upload a file or provide an image URL.');
            }

            if ($productId > 0) {
                $stmt = $pdo->prepare('UPDATE products SET name = :name, brand = :brand, price = :price, original_price = :original_price, image = :image, rating = :rating, specs_json = :specs_json, colors_json = :colors_json, category_slug = :category_slug, subcategory_slug = :subcategory_slug, is_on_sale = :is_on_sale, is_new_arrival = :is_new_arrival, description = :description WHERE id = :id');
                $stmt->execute([
                    ':name' => $name,
                    ':brand' => $brand,
                    ':price' => $price,
                    ':original_price' => $originalPrice,
                    ':image' => $image,
                    ':rating' => $rating,
                    ':specs_json' => $specsJson,
                    ':colors_json' => $colorsJson,
                    ':category_slug' => $categorySlug,
                    ':subcategory_slug' => $subcategorySlug,
                    ':is_on_sale' => $isOnSale,
                    ':is_new_arrival' => $isNewArrival,
                    ':description' => $description,
                    ':id' => $productId,
                ]);
                $message = 'Product updated successfully.';
            } else {
                $stmt = $pdo->prepare('INSERT INTO products (name, brand, price, original_price, image, rating, specs_json, colors_json, category_slug, subcategory_slug, is_on_sale, is_new_arrival, description) VALUES (:name, :brand, :price, :original_price, :image, :rating, :specs_json, :colors_json, :category_slug, :subcategory_slug, :is_on_sale, :is_new_arrival, :description)');
                $stmt->execute([
                    ':name' => $name,
                    ':brand' => $brand,
                    ':price' => $price,
                    ':original_price' => $originalPrice,
                    ':image' => $image,
                    ':rating' => $rating,
                    ':specs_json' => $specsJson,
                    ':colors_json' => $colorsJson,
                    ':category_slug' => $categorySlug,
                    ':subcategory_slug' => $subcategorySlug,
                    ':is_on_sale' => $isOnSale,
                    ':is_new_arrival' => $isNewArrival,
                    ':description' => $description,
                ]);
                $message = 'Product added successfully.';
            }
        } elseif ($action === 'delete_product') {
            $productId = (int)($_POST['product_id'] ?? 0);
            if (!$productId) {
                throw new Exception('Product id is required for deletion.');
            }
            $stmt = $pdo->prepare('DELETE FROM products WHERE id = :id');
            $stmt->execute([':id' => $productId]);
            $message = 'Product deleted successfully.';
        } elseif ($action === 'delete_category') {
            $categoryId = (int)($_POST['category_id'] ?? 0);
            if (!$categoryId) {
                throw new Exception('Category id is required for deletion.');
            }
            $stmt = $pdo->prepare('DELETE FROM categories WHERE id = :id');
            $stmt->execute([':id' => $categoryId]);
            $message = 'Category deleted successfully.';
        } elseif ($action === 'delete_subcategory') {
            $subcategoryId = (int)($_POST['subcategory_id'] ?? 0);
            if (!$subcategoryId) {
                throw new Exception('Subcategory id is required for deletion.');
            }
            $stmt = $pdo->prepare('DELETE FROM subcategories WHERE id = :id');
            $stmt->execute([':id' => $subcategoryId]);
            $message = 'Subcategory deleted successfully.';
        }
    } catch (Exception $exception) {
        $message = $exception->getMessage();
        $error = true;
    }
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY name ASC')->fetchAll(PDO::FETCH_ASSOC);
$subcategories = $pdo->query('SELECT s.*, c.name AS category_name FROM subcategories s JOIN categories c ON s.category_id = c.id ORDER BY c.name ASC, s.name ASC')->fetchAll(PDO::FETCH_ASSOC);
$products = $pdo->query('SELECT * FROM products ORDER BY id DESC LIMIT 200')->fetchAll(PDO::FETCH_ASSOC);

function renderOption($value, $label, $selected)
{
    return '<option value="' . htmlspecialchars($value) . '"' . ($selected === $value ? ' selected' : '') . '>' . htmlspecialchars($label) . '</option>';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Techmart Admin</title>
    <style>
        body { font-family: Inter, system-ui, sans-serif; background:#f3f4f6; color:#111827; margin:0; padding:0; }
        .page { max-width:1200px; margin:0 auto; padding:24px; }
        h1, h2, h3 { margin:0 0 12px; }
        .grid { display:grid; gap:24px; grid-template-columns:1fr 1fr; }
        .card { background:#fff; border:1px solid #e5e7eb; border-radius:16px; padding:20px; box-shadow:0 2px 12px rgba(15,23,42,.06); }
        .card-full { grid-column:1 / -1; }
        form { display:grid; gap:14px; }
        label { display:block; font-weight:600; margin-bottom:6px; }
        input, textarea, select { width:100%; padding:10px 12px; border:1px solid #d1d5db; border-radius:10px; font:inherit; }
        textarea { min-height:100px; resize:vertical; }
        button { border:none; cursor:pointer; border-radius:10px; padding:12px 18px; font-weight: 700; }
        .btn-primary { background:#2563eb; color:#fff; }
        .btn-danger { background:#dc2626; color:#fff; }
        .alerts { margin-bottom:20px; }
        .alert { padding:14px 16px; border-radius:12px; }
        .alert-success { background:#d1fae5; color:#065f46; }
        .alert-error { background:#fee2e2; color:#991b1b; }
        table { width:100%; border-collapse:collapse; margin-top:12px; }
        th, td { text-align:left; padding:10px; border-bottom:1px solid #e5e7eb; }
        th { background:#f9fafb; }
        .action-form { display:inline; }
        .small { font-size:0.92rem; color:#6b7280; }
    </style>
</head>
<body>
<div class="page">
    <div style="display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;">
    <h1>Techmart Admin Dashboard</h1>

    <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center;">

        <a href="admin.php"
           class="btn-primary"
           style="text-decoration:none;padding:10px 15px;display:inline-block;">
            Products
        </a>

        <a href="orders.php"
           class="btn-primary"
           style="text-decoration:none;padding:10px 15px;display:inline-block;">
            Orders
        </a>

        <a href="sales.php"
           class="btn-primary"
           style="text-decoration:none;padding:10px 15px;display:inline-block;">
            Sales
        </a>

        <a href="expenses.php"
           class="btn-primary"
           style="text-decoration:none;padding:10px 15px;display:inline-block;">
            Expenses
        </a>

        <form method="POST" style="margin:0;">
            <input type="hidden" name="action" value="logout" />
            <button type="submit" class="btn-danger">Logout</button>
        </form>

    </div>
</div>
    <p class="small">Use this page to manage categories, subcategories, and products in MySQL. Forms create or update records directly.</p>

    <?php if ($message): ?>
        <div class="alerts">
            <div class="alert <?php echo $error ? 'alert-error' : 'alert-success'; ?>">
                <?php echo htmlspecialchars($message); ?>
            </div>
        </div>
    <?php endif; ?>

    <div class="grid">
        <section class="card">
            <h2>Add Category</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add_category" />
                <label for="category-name">Name</label>
                <input id="category-name" name="name" required />
                <label for="category-slug">Slug</label>
                <input id="category-slug" name="slug" required placeholder="smartphones" />
                <label for="category-icon">Icon</label>
                <input id="category-icon" name="icon" placeholder="Smartphone" />
                <label for="category-image">Image URL</label>
                <input id="category-image" name="image" placeholder="https://..." />
                <button type="submit" class="btn-primary">Add Category</button>
            </form>
        </section>

        <section class="card">
            <h2>Add Subcategory</h2>
            <form method="POST">
                <input type="hidden" name="action" value="add_subcategory" />
                <label for="subcategory-category">Category</label>
                <select id="subcategory-category" name="category_id" required>
                    <option value="">Select category</option>
                    <?php foreach ($categories as $category): ?>
                        <?php echo renderOption($category['id'], $category['name'], ''); ?>
                    <?php endforeach; ?>
                </select>
                <label for="subcategory-name">Name</label>
                <input id="subcategory-name" name="name" required />
                <label for="subcategory-slug">Slug</label>
                <input id="subcategory-slug" name="slug" required placeholder="android" />
                <button type="submit" class="btn-primary">Add Subcategory</button>
            </form>
        </section>

        <section class="card card-full">
            <h2>Add / Update Product</h2>
            <form method="POST" enctype="multipart/form-data">
                <input type="hidden" name="action" value="add_product" />
                <label for="product-id">Product ID (leave blank to add new)</label>
                <input id="product-id" name="product_id" type="number" placeholder="Existing ID for update" />
                <label for="product-name">Name</label>
                <input id="product-name" name="name" required />
                <label for="product-brand">Brand</label>
                <input id="product-brand" name="brand" required />
                <div style="display:grid;grid-template-columns:1fr 1fr; gap:14px;">
                    <div>
                        <label for="product-price">Price</label>
                        <input id="product-price" name="price" type="number" step="0.01" required />
                    </div>
                    <div>
                        <label for="product-original-price">Original Price</label>
                        <input id="product-original-price" name="original_price" type="number" step="0.01" placeholder="Optional" />
                    </div>
                </div>
                <div style="margin-bottom: 14px;">
                    <label for="product-image-file">Upload Image File</label>
                    <input id="product-image-file" name="product_image_file" type="file" accept="image/*" style="margin-bottom: 8px;" />
                    <small style="color: #6b7280; font-size: 0.85rem;">Supported formats: JPG, PNG, GIF, WebP (max 5MB)</small>
                </div>
                <div style="margin-bottom: 14px;">
                    <label for="product-image">Or Image URL</label>
                    <input id="product-image" name="image" placeholder="https://... (leave blank if uploading file)" />
                    <small style="color: #6b7280; font-size: 0.85rem;">Use either file upload above OR URL, not both</small>
                </div>
                <label for="product-rating">Rating</label>
                <input id="product-rating" name="rating" type="number" step="0.1" min="0" max="5" value="4.5" required />
                <div style="display:grid;grid-template-columns:1fr 1fr; gap:14px;">
                    <div>
                        <label for="product-category">Category Slug</label>
                        <input id="product-category" name="category" required placeholder="smartphones" />
                    </div>
                    <div>
                        <label for="product-subcategory">Subcategory Slug</label>
                        <input id="product-subcategory" name="subcategory" required placeholder="ios" />
                    </div>
                </div>
                <label for="product-colors">Colors (comma-separated)</label>
                <input id="product-colors" name="colors" placeholder="Black, Silver, Gold" />
                <label for="product-specs">Specs (one per line as key: value)</label>
                <textarea id="product-specs" name="specs" placeholder="Screen: 6.7\nProcessor: A17 Pro"></textarea>
                <label for="product-description">Description</label>
                <textarea id="product-description" name="description" required></textarea>
                <label><input type="checkbox" name="is_on_sale" /> On Sale</label>
                <label><input type="checkbox" name="is_new_arrival" /> New Arrival</label>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                    <button type="submit" class="btn-primary">Save Product</button>
                    <button type="button" class="btn-primary" onclick="resetForm()" style="background:#6b7280;">Clear Form</button>
                </div>
            </form>
        </section>

        <section class="card card-full">
            <h2>Existing Categories</h2>
            <table>
                <thead>
                    <tr><th>Name</th><th>Slug</th><th>Icon</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($category['name']); ?></td>
                            <td><?php echo htmlspecialchars($category['slug']); ?></td>
                            <td><?php echo htmlspecialchars($category['icon']); ?></td>
                            <td>
                                <form method="POST" class="action-form" onsubmit="return confirm('Delete category and all subcategories?');">
                                    <input type="hidden" name="action" value="delete_category" />
                                    <input type="hidden" name="category_id" value="<?php echo (int)$category['id']; ?>" />
                                    <button type="submit" class="btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section class="card card-full">
            <h2>Existing Subcategories</h2>
            <table>
                <thead>
                    <tr><th>Category</th><th>Name</th><th>Slug</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($subcategories as $subcategory): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($subcategory['category_name']); ?></td>
                            <td><?php echo htmlspecialchars($subcategory['name']); ?></td>
                            <td><?php echo htmlspecialchars($subcategory['slug']); ?></td>
                            <td>
                                <form method="POST" class="action-form" onsubmit="return confirm('Delete subcategory?');">
                                    <input type="hidden" name="action" value="delete_subcategory" />
                                    <input type="hidden" name="subcategory_id" value="<?php echo (int)$subcategory['id']; ?>" />
                                    <button type="submit" class="btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

        <section class="card card-full">
            <h2>Existing Products</h2>
            <table>
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Brand</th><th>Category</th><th>Subcategory</th><th>Price</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($products as $product): ?>
                        <tr>
                            <td><?php echo (int)$product['id']; ?></td>
                            <td><?php echo htmlspecialchars($product['name']); ?></td>
                            <td><?php echo htmlspecialchars($product['brand']); ?></td>
                            <td><?php echo htmlspecialchars($product['category_slug']); ?></td>
                            <td><?php echo htmlspecialchars($product['subcategory_slug']); ?></td>
                            <td><?php echo number_format((float)$product['price'], 2); ?></td>
                            <td>
                                <button type="button" class="btn-primary" onclick="editProduct(<?php echo htmlspecialchars(json_encode($product)); ?>)" style="background:#059669; margin-right:6px;">Edit</button>
                                <form method="POST" class="action-form" onsubmit="return confirm('Delete product?');">
                                    <input type="hidden" name="action" value="delete_product" />
                                    <input type="hidden" name="product_id" value="<?php echo (int)$product['id']; ?>" />
                                    <button type="submit" class="btn-danger">Delete</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>
    </div>
</div>
<script>
// Parse JSON specs back to string format
function parseSpecsToString(specsJson) {
    try {
        const specs = JSON.parse(specsJson || '{}');
        return Object.entries(specs).map(([k, v]) => `${k}: ${v}`).join('\n');
    } catch (e) {
        return '';
    }
}

// Parse JSON colors back to string format
function parseColorsToString(colorsJson) {
    try {
        const colors = JSON.parse(colorsJson || '[]');
        return colors.join(', ');
    } catch (e) {
        return '';
    }
}

// Edit product - load data into form
function editProduct(product) {
    document.getElementById('product-id').value = product.id;
    document.getElementById('product-name').value = product.name || '';
    document.getElementById('product-brand').value = product.brand || '';
    document.getElementById('product-price').value = product.price || '';
    document.getElementById('product-original-price').value = product.original_price || '';
    document.getElementById('product-image').value = product.image || '';
    document.getElementById('product-rating').value = product.rating || 4.5;
    document.getElementById('product-category').value = product.category_slug || '';
    document.getElementById('product-subcategory').value = product.subcategory_slug || '';
    document.getElementById('product-colors').value = parseColorsToString(product.colors_json);
    document.getElementById('product-specs').value = parseSpecsToString(product.specs_json);
    document.getElementById('product-description').value = product.description || '';
    document.querySelector('input[name="is_on_sale"]').checked = product.is_on_sale == 1;
    document.querySelector('input[name="is_new_arrival"]').checked = product.is_new_arrival == 1;

    // Update button text
    const submitBtn = document.querySelector('section.card-full button[type="submit"]');
    submitBtn.textContent = 'Update Product';
    submitBtn.style.background = '#059669';

    // Scroll to form
    document.querySelector('section.card-full').scrollIntoView({ behavior: 'smooth', block: 'start' });
}

// Reset form when adding new product
function resetForm() {
    document.getElementById('product-id').value = '';
    document.getElementById('product-name').value = '';
    document.getElementById('product-brand').value = '';
    document.getElementById('product-price').value = '';
    document.getElementById('product-original-price').value = '';
    document.getElementById('product-image').value = '';
    document.getElementById('product-rating').value = 4.5;
    document.getElementById('product-category').value = '';
    document.getElementById('product-subcategory').value = '';
    document.getElementById('product-colors').value = '';
    document.getElementById('product-specs').value = '';
    document.getElementById('product-description').value = '';
    document.querySelector('input[name="is_on_sale"]').checked = false;
    document.querySelector('input[name="is_new_arrival"]').checked = false;

    // Reset button text
    const submitBtn = document.querySelector('section.card-full button[type="submit"]');
    submitBtn.textContent = 'Save Product';
    submitBtn.style.background = '';
}

document.addEventListener('DOMContentLoaded', function() {
    const fileInput = document.getElementById('product-image-file');
    const urlInput = document.getElementById('product-image');

    function toggleImageInputs() {
        const hasFile = fileInput.files && fileInput.files.length > 0;
        urlInput.required = !hasFile;
        urlInput.disabled = hasFile;

        if (hasFile) {
            urlInput.value = '';
            urlInput.style.opacity = '0.5';
        } else {
            urlInput.style.opacity = '1';
        }
    }

    fileInput.addEventListener('change', toggleImageInputs);
    toggleImageInputs(); // Initial check
});
</script>
</body>
</html>
