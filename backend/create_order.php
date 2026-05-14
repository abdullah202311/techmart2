<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Content-Type: application/json");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

require_once 'config.php';

try {

    $pdo = new PDO(
        "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4",
        $dbUser,
        $dbPassword
    );

    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    $data = json_decode(file_get_contents("php://input"), true);

    if (!$data) {
        throw new Exception("Invalid JSON data");
    }

    $customer = $data['customer'];

    // INSERT ORDER
    $stmt = $pdo->prepare("
        INSERT INTO orders (
            email,
            first_name,
            last_name,
            address,
            city,
            zip_code,
            subtotal,
            shipping,
            tax,
            total
        )
        VALUES (
            :email,
            :first_name,
            :last_name,
            :address,
            :city,
            :zip_code,
            :subtotal,
            :shipping,
            :tax,
            :total
        )
    ");

    $stmt->execute([
        ':email' => $customer['email'],
        ':first_name' => $customer['first_name'],
        ':last_name' => $customer['last_name'],
        ':address' => $customer['address'],
        ':city' => $customer['city'],
        ':zip_code' => $customer['zip_code'],
        ':subtotal' => $data['subtotal'],
        ':shipping' => $data['shipping'],
        ':tax' => $data['tax'],
        ':total' => $data['total']
    ]);

    $orderId = $pdo->lastInsertId();

    // INSERT ORDER ITEMS
    foreach ($data['items'] as $item) {

        $itemStmt = $pdo->prepare("
            INSERT INTO order_items (
                order_id,
                product_id,
                product_name,
                brand,
                color,
                quantity,
                price,
                image
            )
            VALUES (
                :order_id,
                :product_id,
                :product_name,
                :brand,
                :color,
                :quantity,
                :price,
                :image
            )
        ");

        $itemStmt->execute([
            ':order_id' => $orderId,
            ':product_id' => $item['product_id'],
            ':product_name' => $item['product_name'],
            ':brand' => $item['brand'],
            ':color' => $item['color'],
            ':quantity' => $item['quantity'],
            ':price' => $item['price'],
            ':image' => $item['image']
        ]);
    }

    echo json_encode([
        'success' => true,
        'order_id' => $orderId
    ]);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>