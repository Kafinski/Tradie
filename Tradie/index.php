<?php
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tradie | Buy & Sell Locally</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="styles.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-primary" href="index.html">TRADIE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <form class="d-flex mx-auto w-50">
                    <input class="form-control me-2" type="search" id="mainSearch" placeholder="Search for items (e.g. iPhone, Bike)..." aria-label="Search">
                </form>
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="checkout.php">🛒 Cart</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                    <li class="nav-item"><a class="nav-link" href="signup.php">Sign Up</a></li>
                    <li class="nav-item"><a class="btn btn-primary ms-lg-3" href="createListing.php">+ Post an Ad</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <header class="bg-light py-5 border-bottom">
        <div class="container text-center">
            <h1 class="display-5 fw-bold">Buy and Sell!</h1>
            <p class="lead text-muted">Local Is Lekker.</p>
        </div>
    </header>

    <!-- Categories -->
    <section class="container py-5">
        <h4 class="mb-4">Browse The Available Categories</h4>
        <div class="row g-3 text-center">
            <div class="col-6 col-md-3"><div class="card category-card p-3">📱 Electronics</div></div>
            <div class="col-6 col-md-3"><div class="card category-card p-3">🚗 Vehicles</div></div>
            <div class="col-6 col-md-3"><div class="card category-card p-3">🏠 Home & Garden</div></div>
            <div class="col-6 col-md-3"><div class="card category-card p-3">👕 Fashion</div></div>
        </div>
    </section>

    <!-- Product Grid -->
    <main class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0">Recent Listings</h4>
            <a href="shop.php" class="text-decoration-none">View All</a>
        </div>
        
        <div class="row row-cols-1 row-cols-md-3 row-cols-lg-4 g-4" id="productContainer">
            <?php
            try {
                $stmt = $pdo->query("SELECT listing_id, title, description, price, image, timestamp FROM products WHERE status = 1 ORDER BY timestamp DESC LIMIT 8");
                $listings = $stmt->fetchAll();
            } catch (Exception $e) {
                $listings = [];
            }

            if (!empty($listings)):
                foreach ($listings as $item):
                    $img = !empty($item['image']) ? $item['image'] : 'https://via.placeholder.com/300x200';
            ?>
            <div class="col product-item">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="<?php echo htmlspecialchars($img); ?>" class="card-img-top" alt="<?php echo htmlspecialchars($item['title']); ?>">
                    <div class="card-body">
                        <h5 class="card-title h6"><?php echo htmlspecialchars($item['title']); ?></h5>
                        <p class="text-primary fw-bold mb-1">R<?php echo number_format($item['price'], 2); ?></p>
                        <p class="small text-muted mb-0"><?php echo htmlspecialchars(mb_strimwidth($item['description'], 0, 80, '...')); ?></p>
                    </div>
                    <div class="card-footer bg-transparent border-0 pb-3">
                        <a href="product.php?id=<?php echo $item['listing_id']; ?>" class="btn btn-outline-primary btn-sm w-100">View Details</a>
                    </div>
                </div>
            </div>
            <?php endforeach; else: ?>
            <div class="col-12">
                <p class="text-muted">No listings yet. Be the first to <a href="createListing.php">post an ad</a>.</p>
            </div>
            <?php endif; ?>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; Tradie C2C Platform.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
