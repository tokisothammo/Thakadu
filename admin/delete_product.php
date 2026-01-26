<?php
include '../includes/db_thakadu.php';
$id = $_GET['id'] ?? 0;

// Delete image file
$stmt = $pdo->prepare("SELECT image FROM products WHERE id=?");
$stmt->execute([$id]);
$product = $stmt->fetch();
if($product && file_exists('../'.$product['image'])) {
    unlink('../'.$product['image']);
}

// Delete product from DB
$stmt = $pdo->prepare("DELETE FROM products WHERE id=?");
$stmt->execute([$id]);

header('Location: index.php');
exit;
?>
