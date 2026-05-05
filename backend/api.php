<?php
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require_once __DIR__ . '/config.php';

function jsonResponse($data, $status = 200)
{
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE);
    exit;
}

function errorResponse($message, $status = 400)
{
    jsonResponse(['error' => $message], $status);
}

try {
    if ($dbType === 'sqlite') {
        $pdo = new PDO('sqlite:' . __DIR__ . '/techmart.db');
    } else {
        $pdo = new PDO(
            "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
            $dbUser,
            $dbPassword,
            [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
        );
    }
} catch (PDOException $exception) {
    errorResponse('Database connection failed: ' . $exception->getMessage(), 500);
}

$resource = $_GET['resource'] ?? '';

function parseJsonField($value)
{
    $decoded = json_decode($value, true);
    return $decoded === null ? [] : $decoded;
}

function getFullImageUrl($imagePath)
{
    // If it's already a full URL (starts with http), return as-is
    if (strpos($imagePath, 'http') === 0) {
        return $imagePath;
    }

    // For relative paths, construct full URL
    $baseUrl = 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['REQUEST_URI']);
    return $baseUrl . '/' . $imagePath;
}

switch ($resource) {
    case 'products':
        $filters = [];
        $params = [];

        if (!empty($_GET['category'])) {
            $filters[] = 'category_slug = :category';
            $params[':category'] = $_GET['category'];
        }

        if (!empty($_GET['subcategory'])) {
            $filters[] = 'subcategory_slug = :subcategory';
            $params[':subcategory'] = $_GET['subcategory'];
        }

        if (!empty($_GET['brand'])) {
            $filters[] = 'brand = :brand';
            $params[':brand'] = $_GET['brand'];
        }

        if (!empty($_GET['filter'])) {
            switch ($_GET['filter']) {
                case 'new':
                    $filters[] = 'is_new_arrival = 1';
                    break;
                case 'deals':
                    $filters[] = 'is_on_sale = 1';
                    break;
                case 'featured':
                    $filters[] = 'rating >= 4.7';
                    break;
            }
        }

        if (!empty($_GET['search'])) {
            $filters[] = '(name LIKE :search OR brand LIKE :search OR description LIKE :search)';
            $params[':search'] = '%' . $_GET['search'] . '%';
        }

        $sql = 'SELECT * FROM products';
        if (count($filters) > 0) {
            $sql .= ' WHERE ' . implode(' AND ', $filters);
        }
        $sql .= ' ORDER BY id ASC LIMIT 500';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $products = array_map(function ($row) {
            return [
                'id' => (string)$row['id'],
                'name' => $row['name'],
                'brand' => $row['brand'],
                'price' => (float)$row['price'],
                'originalPrice' => $row['original_price'] !== null ? (float)$row['original_price'] : null,
                'image' => getFullImageUrl($row['image']),
                'rating' => (float)$row['rating'],
                'specs' => parseJsonField($row['specs_json']),
                'colors' => parseJsonField($row['colors_json']),
                'category' => $row['category_slug'],
                'subcategory' => $row['subcategory_slug'],
                'isOnSale' => (bool)$row['is_on_sale'],
                'isNewArrival' => (bool)$row['is_new_arrival'],
                'description' => $row['description'],
            ];
        }, $stmt->fetchAll(PDO::FETCH_ASSOC));

        jsonResponse($products);
        break;

    case 'product':
        if (empty($_GET['id'])) {
            errorResponse('Product id is required', 400);
        }

        $stmt = $pdo->prepare('SELECT * FROM products WHERE id = :id');
        $stmt->execute([':id' => $_GET['id']]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row) {
            errorResponse('Product not found', 404);
        }

        jsonResponse([
            'id' => (string)$row['id'],
            'name' => $row['name'],
            'brand' => $row['brand'],
            'price' => (float)$row['price'],
            'originalPrice' => $row['original_price'] !== null ? (float)$row['original_price'] : null,
            'image' => getFullImageUrl($row['image']),
            'rating' => (float)$row['rating'],
            'specs' => parseJsonField($row['specs_json']),
            'colors' => parseJsonField($row['colors_json']),
            'category' => $row['category_slug'],
            'subcategory' => $row['subcategory_slug'],
            'isOnSale' => (bool)$row['is_on_sale'],
            'isNewArrival' => (bool)$row['is_new_arrival'],
            'description' => $row['description'],
        ]);
        break;

    case 'categories':
        $stmt = $pdo->query('SELECT * FROM categories ORDER BY name ASC');
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $stmt = $pdo->query('SELECT * FROM subcategories ORDER BY category_id ASC, name ASC');
        $subcategories = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $result = array_map(function ($category) use ($subcategories) {
            $categorySubcategories = array_values(array_filter($subcategories, function ($sub) use ($category) {
                return (int)$sub['category_id'] === (int)$category['id'];
            }));
            return [
                'name' => $category['name'],
                'slug' => $category['slug'],
                'icon' => $category['icon'],
                'image' => $category['image'],
                'subcategories' => array_map(function ($sub) {
                    return [
                        'name' => $sub['name'],
                        'slug' => $sub['slug'],
                    ];
                }, $categorySubcategories),
            ];
        }, $categories);

        jsonResponse($result);
        break;

    case 'brands':
        $stmt = $pdo->query('SELECT DISTINCT brand FROM products ORDER BY brand ASC');
        $brands = array_map(fn($row) => $row['brand'], $stmt->fetchAll(PDO::FETCH_ASSOC));
        jsonResponse($brands);
        break;

    default:
        errorResponse('Invalid resource requested', 400);
}
