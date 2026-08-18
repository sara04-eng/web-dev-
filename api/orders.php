<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

try {

    $stmt = $pdo->query("
        SELECT
            id,
            user_id,
            user_name,
            phone_number,
            location,
            order_name,
            order_type,
            total_price,
            qrt,
            order_status,
            order_date
        FROM orders
        ORDER BY id DESC
    ");

    $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $orders
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to retrieve orders.'
    ]);
}