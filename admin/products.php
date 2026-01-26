<?php
session_start();
require_once("../includes/db_thakadu.php");
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    die("Access denied");
}
$products = $pdo->query("SELECT * FROM products")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head><title>Manage Products</title></head>
<body>
<h2>Products</h2>
<a href="add_product.php">Add New Product</a>
<table border="1" cellpadding="10">
<tr><th>Name</th><th>Price</th><th>Stock</th><th>Category</th><th>Image</th><th>Actions</th></tr>
<?php foreach($products as $p): ?>
<tr>
    <td><?= htmlspecialchars($p["name"]) ?></td>
    <td><?= number_format($p["price"], 2) ?></td>
    <td><?= $p["stock"] ?></td>
	 <td><?= htmlspecialchars($p['category']) ?></td>
            <td><?php if ($p['image']) echo "<img src='{$p['image']}' width='50'>"; ?></td>
    <td>
        <a href="edit_product.php?id=<?= $p["id"] ?>">Edit</a> | 
        <a href="delete_product.php?id=<?= $p["id"] ?>" onclick="return confirm('Delete product?')">Delete</a>
    </td>
</tr>
<?php endforeach; ?>
</table>
</body>
</html>
