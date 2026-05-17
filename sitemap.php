<?php
header('Content-Type: application/xml; charset=UTF-8');

require_once __DIR__ . '/backend/db.php';

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$projectBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/');
$projectBase = $projectBase === '.' ? '' : $projectBase;
$baseUrl = $scheme . '://' . $host . ($projectBase === '' ? '' : $projectBase);

$urls = [
    ['loc' => $baseUrl . '/'],
    ['loc' => $baseUrl . '/shop'],
    ['loc' => $baseUrl . '/shop?filter=new'],
    ['loc' => $baseUrl . '/shop?filter=deals'],
];

try {
    if (!isSqliteDatabase()) {
        $mysqli = connectMysqliDatabase();
        ensureProductCatalogSchema($mysqli);

        $productRows = $mysqli->query('SELECT id, slug, category_slug FROM products ORDER BY id DESC')->fetch_all(MYSQLI_ASSOC);
        $categoryRows = $mysqli->query('SELECT DISTINCT slug FROM categories ORDER BY slug ASC')->fetch_all(MYSQLI_ASSOC);

        foreach ($categoryRows as $categoryRow) {
            $urls[] = ['loc' => $baseUrl . '/shop?category=' . rawurlencode((string)$categoryRow['slug'])];
        }

        foreach ($productRows as $productRow) {
            $slug = trim((string)($productRow['slug'] ?? ''));
            $productPath = '/product/' . (int)$productRow['id'] . ($slug !== '' ? '/' . rawurlencode($slug) . '.html' : '');
            $urls[] = ['loc' => $baseUrl . $productPath];
        }
    }
} catch (Throwable $e) {
    // Fall back to the static URLs above if the database is unavailable.
}

echo "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n";
echo "<urlset xmlns=\"http://www.sitemaps.org/schemas/sitemap/0.9\">\n";

foreach ($urls as $entry) {
    echo "  <url>\n";
    echo '    <loc>' . htmlspecialchars($entry['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
    echo "  </url>\n";
}

echo "</urlset>";
