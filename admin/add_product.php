<?php
include '../includes/db_thakadu.php';
$success = $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $category = $_POST['category'] ?? '';
    $price = $_POST['price'] ?? 0;
    $stock = $_POST['stock'] ?? 0;

    if(isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = '../img/supermarket/';
        $filename = time().'_'.basename($_FILES['image']['name']);
        $targetFile = $targetDir.$filename;

        if(move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
            $stmt = $pdo->prepare("INSERT INTO products (name, category, price, stock, image, created_at) VALUES (?,?,?,?,?,NOW())");
            if($stmt->execute([$name, $category, $price, $stock, 'img/supermarket/'.$filename])) {
                $success = 'Product added successfully!';
            } else { $error = 'DB error inserting product.'; }
        } else { $error = 'Failed to upload image.'; }
    } else { $error = 'Please select an image.'; }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link href="../css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">Add New Product</h2>

    <?php if($success): ?>
        <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <?php if($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Category</label>
            <select name="category" class="form-select" required>
                <option value="Bakery">Bakery</option>
                <option value="Dairy">Dairy</option>
                <option value="Groceries">Groceries</option>
                <option value="Toiletries">Toiletries</option>
				<option value="Snacks">Snacks</option>
				<option value="Drinks">Drinks</option>
				<option value="Other">Other</option>
            </select>
        </div>
        <div class="mb-3">
            <label>Price (M)</label>
            <input type="number" step="0.01" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Stock</label>
            <input type="number" name="stock" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Image</label>
            <input type="file" name="image" class="form-control" required>
        </div>
        <button class="btn btn-primary">Add Product</button>
        <a href="index.php" class="btn btn-secondary">Back</a>
    </form>
</div>
</body>
</html>
