<?php
session_start();
require_once __DIR__ . '/config.php';

$loggedIn = !empty($_SESSION['admin_logged_in']);
$loginError = '';
$message = '';
$error = false;

function safeText($value)
{
    return trim((string)$value);
}

function checkAdminCredentials(string $username, string $password, string $adminUser, string $adminPassword): bool
{
    return hash_equals((string)$adminUser, $username) && hash_equals((string)$adminPassword, $password);
}

function redirect(string $url)
{
    header('Location: ' . $url);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'login') {
        $username = safeText($_POST['username'] ?? '');
        $password = safeText($_POST['password'] ?? '');

        if (checkAdminCredentials($username, $password, $adminUser, $adminPassword)) {
            $_SESSION['admin_logged_in'] = true;
            $loggedIn = true;
            redirect('admin.php');
        }

        $loginError = 'Invalid username or password.';
    } elseif ($action === 'logout') {
        session_destroy();
        redirect('admin.php');
    }
}

if (!$loggedIn) {
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Techmart Admin Login</title>
        <style>
            body { font-family: Inter, system-ui, sans-serif; background:#f3f4f6; color:#111827; margin:0; display:flex; align-items:center; justify-content:center; min-height:100vh; }
            .login-box { width:100%; max-width:420px; background:#fff; border:1px solid #e5e7eb; border-radius:20px; padding:32px; box-shadow:0 24px 64px rgba(15,23,42,.08); }
            h1 { margin:0 0 18px; font-size:28px; }
            label { display:block; margin-bottom:6px; font-weight:600; }
            input { width:100%; padding:12px 14px; border:1px solid #d1d5db; border-radius:12px; font:inherit; margin-bottom:18px; }
            button { width:100%; padding:12px 14px; border:none; border-radius:12px; background:#2563eb; color:#fff; font-weight:700; cursor:pointer; }
            .alert { padding:12px 14px; border-radius:12px; margin-bottom:18px; }
            .alert-error { background:#fee2e2; color:#991b1b; }
            .hint { color:#6b7280; font-size:.95rem; margin-top:8px; }
        </style>
    </head>
    <body>
        <div class="login-box">
            <h1>Admin Login</h1>
            <?php if ($loginError): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($loginError); ?></div>
            <?php endif; ?>
            <form method="POST">
                <input type="hidden" name="action" value="login" />
                <label for="username">Username</label>
                <input id="username" name="username" autocomplete="username" required />
                <label for="password">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password" required />
                <button type="submit">Sign In</button>
            </form>
            <p class="hint">Use the admin credentials defined in <code>backend/config.php</code>.</p>
        </div>
    </body>
    </html>
    <?php
    exit;
}

try {
    $pdo = new PDO(
        "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
        $dbUser,
        $dbPassword,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
    );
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
            $image = safeText($_POST['image'] ?? '');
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
        <form method="POST" style="margin:0;">
            <input type="hidden" name="action" value="logout" />
            <button type="submit" class="btn-danger">Logout</button>
        </form>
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
            <form method="POST">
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
                <label for="product-image">Image URL</label>
                <input id="product-image" name="image" required placeholder="https://..." />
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
                <button type="submit" class="btn-primary">Save Product</button>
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
</body>
</html>
