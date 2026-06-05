<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Shop | Tradie</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="styles.css">
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">TRADIE</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
        <li class="nav-item"><a class="nav-link" href="createListing.php">+ Post an Ad</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h2 class="mb-4">Available Products</h2>
  <div class="row g-4">
    <?php
    try {
        $stmt = $pdo->query("SELECT listing_id, title, description, price, image, timestamp FROM products WHERE status = 1 ORDER BY timestamp DESC");
        $items = $stmt->fetchAll();
    } catch (Exception $e) {
        $items = [];
    }

    if (!empty($items)):
        foreach ($items as $item):
            $img = !empty($item['image']) ? $item['image'] : 'https://via.placeholder.com/400x300';
    ?>
    <div class="col-12 col-md-6 col-lg-4">
      <div class="card h-100 shadow-sm">
        <img src="<?php echo htmlspecialchars($img); ?>" class="card-img-top" style="height:220px;object-fit:cover;" alt="<?php echo htmlspecialchars($item['title']); ?>">
        <div class="card-body d-flex flex-column">
          <h5 class="card-title"><?php echo htmlspecialchars($item['title']); ?></h5>
          <p class="card-text text-muted mb-2"><?php echo htmlspecialchars(mb_strimwidth($item['description'], 0, 120, '...')); ?></p>
          <div class="mt-auto">
            <p class="h6 text-danger mb-2">R<?php echo number_format($item['price'], 2); ?></p>
            <a href="product.php?id=<?php echo $item['listing_id']; ?>" class="btn btn-outline-primary w-100">View Details</a>
          </div>
        </div>
      </div>
    </div>
    <?php endforeach; else: ?>
    <div class="col-12">
      <p class="text-muted">No listings available yet. <a href="createListing.php">Post the first ad</a>.</p>
    </div>
    <?php endif; ?>
  </div>
</div>

<footer class="bg-dark text-white py-4 mt-5">
  <div class="container text-center">
    <p class="mb-0">&copy; Tradie C2C Platform.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
