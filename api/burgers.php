<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

try {

    $stmt = $pdo->query("
        SELECT
            id,
            burger_name,
            meal_price,
            sandwich_price
        FROM burgers
        ORDER BY id DESC
    ");

    $burgers = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $burgers
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to retrieve burgers.'
    ]);
}