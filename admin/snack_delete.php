<?php

require_once __DIR__ . '/../includes/auth_check.php';
require_once __DIR__ . '/../config/database.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($id <= 0) {
    header('Location: snacks.php');
    exit;
}

$stmt = $pdo->prepare("
    DELETE FROM snacks
    WHERE id = :id
    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

header('Location: snacks.php');
exit;