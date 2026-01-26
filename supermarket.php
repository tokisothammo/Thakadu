<?php
require 'includes/products_thakadu.php';
$products = getProducts('supermarket'); // Fetch all supermarket products
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Thakadu Supermarket | Ramela and Associates</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Heebo:wght@400;500;600&family=Nunito:wght@600;700;800&family=Pacifico&display=swap" rel="stylesheet">

    <!-- Icon Fonts -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.10.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries -->
    <link href="lib/animate/animate.min.css" rel="stylesheet">
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Bootstrap & Template Styles -->
    <link href="css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">

    <style>
        .product img {
            object-fit: cover;
            height: 200px;
            border-radius: 8px;
        }
        .card {
            border: 1px solid #ddd;
            border-radius: 10px;
            transition: transform 0.2s ease-in-out;
        }
        .card:hover {
            transform: scale(1.02);
        }
        .category-section {
            margin-top: 50px;
        }
        .category-title {
            background-color: #007bff;
            color: white;
            padding: 10px 20px;
            border-radius: 6px;
            display: inline-block;
            margin-bottom: 25px;
        }
        .price {
            font-weight: bold;
            color: #28a745;
        }
        .search-bar {
            margin-bottom: 40px;
        }
        .footer-call {
            margin-top: 40px;
            text-align: center;
        }
        .footer-call a {
            font-size: 18px;
            font-weight: bold;
            color: #007bff;
            text-decoration: none;
        }
        .footer-call a:hover {
            text-decoration: underline;
        }
		
		.product-card img {
    object-fit: cover;
    height: 220px;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
}

.category-section {
    padding-top: 20px;
}

.category-title {
    font-size: 1.5rem;
    letter-spacing: 0.5px;
}

.price {
    font-size: 1.1rem;
}

.card.product-card {
    border-radius: 12px;
    transition: all 0.3s ease-in-out;
}

.card.product-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15);
}

    </style>
</head>

<body>
<div class="container-xxl bg-white p-0">

    <!-- Spinner -->
    <div id="spinner" class="show bg-white position-fixed translate-middle w-100 vh-100 top-50 start-50 d-flex align-items-center justify-content-center">
        <div class="spinner-border text-primary" style="width: 3rem; height: 3rem;" role="status">
            <span class="sr-only">Loading...</span>
        </div>
    </div>

    <!-- Navbar -->
    <div class="container-xxl position-relative p-0">
        <nav class="navbar navbar-expand-lg navbar-light bg-light px-4 px-lg-5 py-3 py-lg-0">
            <a href="index.html" class="navbar-brand p-0">
                <img src="img/logo-3.png" alt="Ramela and Associates" style="height:60px;">
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav ms-auto py-0 pe-5">
                    <a href="service.html" class="nav-item nav-link">Home</a>
                    <div class="nav-item dropdown">
                        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">Services</a>
                        <div class="dropdown-menu rounded-0 m-0">
                            <a href="restaurant.html" class="dropdown-item">Thakadu Restaurant</a>
                            <a href="ensuite.html" class="dropdown-item">Thakadu Ensuite</a>
                            <a href="spares.html" class="dropdown-item">Thakadu Energy/Spares/Fitment</a>
                            <a href="warehouse.html" class="dropdown-item">Thakadu Wholesale/Poultry/Milling</a>
                            <a href="supermarket.php" class="dropdown-item active">Thakadu SuperMarket/Offsales</a>
                        </div>
                    </div>
                    <a href="contact.html" class="nav-item nav-link">Contact</a>
                </div>
            </div>
        </nav>
    </div>

    <!-- Page Header -->
    <div class="container-xxl py-5 bg-light text-center">
        <h1 class="text-primary mb-4">Thakadu Supermarket</h1>
        <p>Browse our wide range of grocery, household, and daily essentials — grouped by category below.</p>
    </div>

    <!-- Search Bar -->
    <div class="container search-bar">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <input type="text" id="searchInput" class="form-control form-control-lg" placeholder="Search for a product or category...">
            </div>
        </div>
    </div>

 <!-- Products Section -->
<div class="container py-5 bg-light" id="productContainer">
    <?php if ($products): ?>
        <?php
        // Group products by category
        $grouped = [];
        foreach ($products as $p) {
            $cat = $p['category'] ?? 'Other';
            $grouped[$cat][] = $p;
        }

        foreach ($grouped as $category => $items):
        ?>
        <div class="category-section mb-5">
            <div class="text-center mb-4">
                <h3 class="category-title d-inline-block px-4 py-2 rounded text-white bg-primary shadow-sm">
                    <?php echo htmlspecialchars(ucwords($category)); ?>
                </h3>
            </div>

            <!-- ✅ Grid layout -->
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-4">
                <?php foreach ($items as $p): ?>
                <div class="col">
                    <div class="card product-card border-0 shadow-sm h-100">
                        <img src="<?php echo htmlspecialchars($p['image']); ?>"
                             alt="<?php echo htmlspecialchars($p['name']); ?>"
                             class="card-img-top rounded-top"
                             style="object-fit: cover; height: 200px;">
                        <div class="card-body text-center p-3">
                            <h5 class="card-title text-dark mb-2 product-name">
                                <?php echo htmlspecialchars($p['name']); ?>
                            </h5>
                            <p class="price mb-1 text-success fw-bold">
                                M<?php echo number_format($p['price'], 2); ?>
                            </p>
                            <p class="text-muted small mb-1 category-name">
                                <?php echo htmlspecialchars($category); ?>
                            </p>
                            <span class="badge <?php echo $p['stock'] > 0 ? 'bg-success' : 'bg-danger'; ?>">
                                <?php echo $p['stock'] > 0 ? 'In stock' : 'Out of stock'; ?>
                            </span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <p class="text-center text-muted my-5">No products found.</p>
    <?php endif; ?>
</div>

    <!-- Contact Info -->
    <div class="footer-call">
        <p>For inquiries, please call our supermarket team at:</p>
        <a href="tel:+26650123456">📞 +266 5012 3456</a>
    </div>

    <!-- Footer -->
    <div class="container-fluid bg-dark text-light footer pt-5 mt-5 wow fadeIn">
        <div class="container py-5">
            <div class="row g-5">
                <div class="col-lg-4 col-md-6">
                    <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Company</h4>
                    <a class="btn btn-link" href="service.html">About Us</a>
                    <a class="btn btn-link" href="contact.html">Contact Us</a>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Contact</h4>
                    <p><i class="fa fa-map-marker-alt me-3"></i>Mokhotlong, Lesotho</p>
                    <p><i class="fa fa-phone-alt me-3"></i>+266 62773018</p>
                    <p><i class="fa fa-envelope me-3"></i>info@raassociate.com</p>
                </div>
                <div class="col-lg-4 col-md-6">
                    <h4 class="section-title ff-secondary text-start text-primary fw-normal mb-4">Opening Hours</h4>
                    <p>Open 24/7 — Thakadu Complex</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Back to Top -->
    <a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top">
        <i class="bi bi-arrow-up"></i>
    </a>

</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="lib/wow/wow.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/counterup/counterup.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="lib/tempusdominus/js/moment.min.js"></script>
<script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>
<script src="js/main.js"></script>

<!-- Search Filter -->
<script>
document.getElementById('searchInput').addEventListener('keyup', function() {
    let query = this.value.toLowerCase();
    let products = document.querySelectorAll('.product-card');
    products.forEach(function(card) {
        let name = card.querySelector('.product-name').textContent.toLowerCase();
        let category = card.querySelector('.category-name').textContent.toLowerCase();
        if (name.includes(query) || category.includes(query)) {
            card.style.display = '';
        } else {
            card.style.display = 'none';
        }
    });
});
</script>

</body>
</html>
