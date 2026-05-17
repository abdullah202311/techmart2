<?php
header('Content-Type: application/json; charset=UTF-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit;
}

require_once __DIR__ . '/db.php';

try {
    $mysqli = connectMysqliDatabase();
    ensureProductViewsTable($mysqli);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    exit;
}

$payload = json_decode(file_get_contents('php://input'), true);
$productId = (int)($payload['product_id'] ?? 0);

if ($productId <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Product id is required.']);
    exit;
}

$cookieName = 'techmart_visitor_id';
$sessionKey = $_COOKIE[$cookieName] ?? '';
if ($sessionKey === '') {
    $sessionKey = bin2hex(random_bytes(16));
    setcookie($cookieName, $sessionKey, time() + (86400 * 365), '/');
}

$ipAddress = $_SERVER['REMOTE_ADDR'] ?? null;
$userAgent = substr((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 0, 255);
$viewedOn = date('Y-m-d');

$stmt = $mysqli->prepare('
    INSERT INTO product_views (product_id, session_key, ip_address, user_agent, viewed_on)
    VALUES (?, ?, ?, ?, ?)
');
$stmt->bind_param('issss', $productId, $sessionKey, $ipAddress, $userAgent, $viewedOn);
$stmt->execute();

echo json_encode(['success' => true]);
