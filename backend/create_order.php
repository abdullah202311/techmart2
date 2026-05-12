<?php

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json");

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
        throw new Exception("Invalid JSON");
    }

    $customer = $data['customer'];

    $customerName =
        $customer['first_name'] . ' ' . $customer['last_name'];

    $customerEmail = $customer['email'];

    $customerAddress =
        $customer['address'] . ', ' .
        $customer['city'] . ', ' .
        $customer['zip_code'];

    $itemsJson = json_encode($data['items']);

    $stmt = $pdo->prepare("
        INSERT INTO orders (
            customer_name,
            customer_email,
            customer_address,
            total,
            items
        )
        VALUES (
            :customer_name,
            :customer_email,
            :customer_address,
            :total,
            :items
        )
    ");

    $stmt->execute([
        ':customer_name' => $customerName,
        ':customer_email' => $customerEmail,
        ':customer_address' => $customerAddress,
        ':total' => $data['total'],
        ':items' => $itemsJson
    ]);

    echo json_encode([
        'success' => true,
        'order_id' => $pdo->lastInsertId()
    ]);

} catch (Exception $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
?>