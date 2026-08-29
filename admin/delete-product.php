<?php
/**
 * 4. 👨‍💼 Admin Management Section — Delete Product
 * File: admin/delete-product.php
 */
require_once __DIR__ . '/../config/database.php';
checkAdminAuth();

$productId = (int)($_GET['id'] ?? 0);
if ($productId > 0) {
    $pdo = getDBConnection();
    
    // Fetch product name for notification
    $stmt = $pdo->prepare("SELECT name FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    $prod = $stmt->fetch();

    if ($prod) {
        $delStmt = $pdo->prepare("DELETE FROM products WHERE id = ?");
        $delStmt->execute([$productId]);
        setFlashMessage('info', 'Product <strong>' . sanitize($prod['name']) . '</strong> was deleted.');
    }
}

header('Location: ' . BASE_URL . '/admin/products.php');
exit;
