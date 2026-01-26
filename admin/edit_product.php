<?php
session_start();
require_once("../includes/db_thakadu.php");

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "admin") {
    die("Access denied");
}
$id = $_GET['id'] ?? null;
if (!$id) {
    die("Product not found");
}

$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $desc = $_POST['description'];
    $price = $_POST['price'];
    $stock = $_POST['stock'];
    $category = $_POST['category'];

    // Handle new image upload if provided
    if (!empty($_FILES['image']['name'])) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        $imagePath = $targetDir . basename($_FILES['image']['name']);
        move_uploaded_file($_FILES['image']['tmp_name'], $imagePath);
    } else {
        $imagePath = $product['image'];
    }

    $stmt = $pdo->prepare("UPDATE products SET name=?, description=?, price=?, stock=?, image=?, category=? WHERE id=?");
    $stmt->execute([$name, $desc, $price, $stock, $imagePath, $category, $id]);

    header("Location: dashboard.php");
    exit;
}
?>
<h2>Edit Product</h2>
<form method="POST" enctype="multipart/form-data">
    <input type="text" name="name" value="<?php echo $product['name']; ?>" required><br>
    <textarea name="description"><?php echo $product['description']; ?></textarea><br>
    <input type="number" step="0.01" name="price" value="<?php echo $product['price']; ?>" required><br>
    <input type="number" name="stock" value="<?php echo $product['stock']; ?>" required><br>
    <input type="text" name="category" value="<?php echo $product['category']; ?>"><br>
    <input type="file" name="image"><br>
    <?php if ($product['image']) echo "<img src='{$product['image']}' width='100'>"; ?><br>
    <button type="submit">Update Product</button>
</form>
