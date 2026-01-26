<?php
require 'includes/products_thakadu.php';
$products = getProducts('offsales'); // offsales products
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Thakadu Off-sales</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <div class="container-xxl py-5 bg-light">
        <div class="container text-center">
            <h1 class="mb-4 text-primary">Thakadu Off-sales</h1>
            <p class="mb-5">Choose your favorite drinks – wine, beer, cider, and more!</p>
        </div>
    </div>

    <div class="container-xxl py-5">
        <div class="container">
            <div class="row g-4">
                <?php if ($products): ?>
                    <?php foreach ($products as $p): ?>
                        <div class="col-lg-3 col-md-4 col-sm-6">
                            <div class="product rounded pt-3">
                                <img src="<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>">
                                <h4><?php echo htmlspecialchars($p['name']); ?></h4>
                                <p class="price">M<?php echo number_format($p['price'],2); ?></p>
                                <p class="stock"><?php echo $p['stock'] > 0 ? 'In stock' : 'Out of stock'; ?></p>
                                <a href="#" class="btn btn-primary <?php echo $p['stock'] > 0 ? '' : 'disabled'; ?>">Add to Cart</a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <p class="no-results">No products found.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
</body>
</html>
