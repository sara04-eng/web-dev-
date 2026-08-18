<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header('Location: locations.php');
    exit;
}

$stmt = $pdo->prepare("
    SELECT image
    FROM locations
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$location = $stmt->fetch(PDO::FETCH_ASSOC);

if ($location) {

    $deleteStmt = $pdo->prepare("
        DELETE FROM locations
        WHERE id = :id
        LIMIT 1
    ");

    $deleteStmt->execute([
        ':id' => $id
    ]);

    if (!empty($location['image'])) {

        $imagePath =
            __DIR__ . '/../uploads/locations/' . $location['image'];

        if (file_exists($imagePath)) {
            unlink($imagePath);
        }
    }
}

header('Location: locations.php');
exit;