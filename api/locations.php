<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../config/database.php';

try {

    $stmt = $pdo->query("
        SELECT
            id,
            image,
            title,
            phone_number,
            location_text
        FROM locations
        ORDER BY id DESC
    ");

    $locations = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'data' => $locations
    ]);

} catch (PDOException $e) {

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Failed to retrieve locations.'
    ]);
}