<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user']['id'])) {
    header("Location: login.php");
    exit;
}

include 'db.php'; // this gives you $pdo

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $seller_id     = $_SESSION['user']['id'];
    $category      = $_POST['category'] ?? '';
    $title         = $_POST['title'] ?? '';
    $description   = $_POST['description'] ?? '';
    $item_condition= $_POST['item_condition'] ?? '';
    $price         = $_POST['price'] ?? '';
    $image         = '';

    // validate inputs
    if (empty($title) || empty($description) || empty($category) || empty($price) || empty($item_condition)) {
        $errorMessage = "All fields are required!";
    } elseif ($price <= 0) {
        $errorMessage = "Price must be greater than 0!";
    } else {
        // handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['size'] > 0) {
            $targetDir = "uploads/";
            if (!is_dir($targetDir)) {
                mkdir($targetDir, 0755, true);
            }
            $fileName = basename($_FILES['image']['name']);
            $fileType = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedTypes = ['jpg','jpeg','png','gif','webp'];

            if (in_array($fileType, $allowedTypes)) {
                $newFileName = uniqid() . '.' . $fileType;
                $targetFile = $targetDir . $newFileName;
                if (move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)) {
                    $image = "uploads/" . $newFileName;
                } else {
                    $errorMessage = "Failed to upload image!";
                }
            } else {
                $errorMessage = "Invalid file type!";
            }
        }

        if (empty($errorMessage)) {
            try {
                $query = "INSERT INTO products 
                (seller_id, category, title, description, item_condition, price, image, status, `timestamp`) 
                VALUES (:seller_id, :category, :title, :description, :item_condition, :price, :image, 1, NOW())";


                $stmt = $pdo->prepare($query);
                $stmt->execute([
                    ':seller_id'      => $seller_id,
                    ':category'       => $category,
                    ':title'          => $title,
                    ':description'    => $description,
                    ':item_condition' => $item_condition,
                    ':price'          => $price,
                    ':image'          => $image
                ]);

                $successMessage = "Listing created successfully!";
                header("refresh:2;url=index.php");
            } catch (Exception $e) {
                $errorMessage = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Listing | Tradie</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container">
            <a class="navbar-brand fw-bold text-danger" href="index.php">TRADIE</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="checkout.php">🛒 Cart</a></li>
                    <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Page Header -->
    <header class="bg-dark text-white py-5 border-bottom border-4 border-danger">
        <div class="container">
            <h1 class="text-danger fw-bold">Create a New Listing</h1>
            <p class="text-light">Sell your items quickly and easily</p>
        </div>
    </header>

    <!-- Main Content -->
    <main class="container py-5">
        <div class="row">
            <div class="col-lg-8 mx-auto">
                <!-- Messages -->
                <?php if (!empty($successMessage)): ?>
                    <div class="alert alert-success" role="alert">
                        <strong>✓ Success!</strong> <?php echo $successMessage; ?>
                        <small class="d-block mt-2">Redirecting to home page...</small>
                    </div>
                <?php endif; ?>

                <?php if (!empty($errorMessage)): ?>
                    <div class="alert alert-danger" role="alert">
                        <strong>✗ Error!</strong> <?php echo $errorMessage; ?>
                    </div>
                <?php endif; ?>

                <!-- Listing Form -->
                <div class="card border-danger shadow-sm p-4">
                    <form method="POST" enctype="multipart/form-data" id="listingForm">
                        <!-- Product Title -->
                        <div class="mb-4">
                            <label for="title" class="form-label">Product Title *</label>
                            <input type="text" class="form-control" id="title" name="title" 
                                   placeholder="e.g., iPhone 13 Pro, Mountain Bike, Laptop" 
                                   maxlength="255" required>
                            <small class="text-muted">Be descriptive and specific</small>
                        </div>

                        <!-- Category -->
                        <div class="mb-4">
                            <label for="category" class="form-label">Category *</label>
                            <select class="form-select" id="category" name="category" required>
                                <option value="" disabled selected>Select a category</option>
                                <option value="1">📱 Electronics</option>
                                <option value="2">🚗 Vehicles</option>
                                <option value="3">🏠 Home & Garden</option>
                                <option value="4">👕 Fashion</option>
                                <option value="5">📚 Books & Media</option>
                                <option value="6">🎮 Gaming</option>
                                <option value="7">💼 Business & Services</option>
                                <option value="8">🏃 Sports & Outdoors</option>
                            </select>
                        </div>

                        <!-- Description -->
                        <div class="mb-4">
                            <label for="description" class="form-label">Description *</label>
                            <textarea class="form-control" id="description" name="description" 
                                      rows="5" placeholder="Describe your product in detail (condition, features, defects, etc.)" 
                                      maxlength="1000" required></textarea>
                            <small class="text-muted">Maximum 1000 characters</small>
                        </div>

                        <!-- Item Condition -->
                        <div class="mb-4">
                            <label for="item_condition" class="form-label">Condition *</label>
                            <select class="form-select" id="item_condition" name="item_condition" required>
                                <option value="" disabled selected>Select condition</option>
                                <option value="1">🟢 New</option>
                                <option value="2">🟡 Like New</option>
                                <option value="3">🟠 Good</option>
                                <option value="4">🔴 Fair</option>
                                <option value="5">⚫ For Parts</option>
                            </select>
                        </div>

                        <!-- Price -->
                        <div class="mb-4">
                            <label for="price" class="form-label">Price (R) *</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light border border-2 border-secondary">R</span>
                                <input type="number" class="form-control" id="price" name="price" 
                                       placeholder="0.00" step="0.01" min="0.01" required>
                            </div>
                            <small class="text-muted">Enter price in South African Rand</small>
                        </div>

                        <!-- Product Image -->
                        <div class="mb-4">
                            <label for="image" class="form-label">Product Image</label>
                            <input type="file" class="form-control" id="image" name="image" 
                                   accept="image/jpeg,image/png,image/gif,image/webp" onchange="previewImage(event)">
                            <small class="text-muted">Supported formats: JPG, PNG, GIF, WEBP (Max 5MB)</small>
                            <div class="image-preview" id="imagePreview">
                                <img id="previewImg" src="" alt="Preview">
                            </div>
                        </div>

                        <!-- Form Actions -->
                        <div class="row g-3">
                            <div class="col-md-6">
                                <button type="submit" class="btn btn-primary w-100">📝 Create Listing</button>
                            </div>
                            <div class="col-md-6">
                                <a href="index.php" class="btn btn-secondary w-100 text-center text-decoration-none d-block">Cancel</a>
                            </div>
                        </div>

                        <small class="text-muted d-block mt-3">* = Required fields</small>
                    </form>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark border-top border-4 border-danger text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">&copy; Tradie C2C Platform. All rights reserved.</p>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function previewImage(event) {
            const file = event.target.files[0];
            const preview = document.getElementById('imagePreview');
            const previewImg = document.getElementById('previewImg');

            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
            } else {
                preview.style.display = 'none';
            }
        }

        // Form validation
        document.getElementById('listingForm').addEventListener('submit', function(e) {
            const price = parseFloat(document.getElementById('price').value);
            if (price <= 0) {
                e.preventDefault();
                alert('Price must be greater than 0!');
            }
        });
    </script>
</body>
</html>
