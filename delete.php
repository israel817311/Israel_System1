<?php

require_once 'config.php';

$id = $_GET['id'] ?? null;

if (!$id) {
    die('Product ID is required.');
}

try {

    $stmt = $pdo->prepare("
        DELETE FROM products
        WHERE id = ?
    ");

    $stmt->execute([$id]);

    header('Location: index.php');
    exit;

} catch (PDOException $e) {

    die('Unable to delete product: ' . $e->getMessage());
}