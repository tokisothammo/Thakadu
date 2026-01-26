<?php
function getProducts($type = 'supermarket') {
    include 'includes/db_thakadu.php'; // must define $pdo (PDO connection)

    $stmt = $pdo->prepare("SELECT * FROM products ORDER BY category, name");
    $stmt->execute();
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    return $products;
}
?>

