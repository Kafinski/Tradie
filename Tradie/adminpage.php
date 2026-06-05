<?php
session_start();
require 'db.php'; // Connect to the database

// Check if user is logged in and is an admin
if (!isset($_SESSION['user']) || $_SESSION['user']['usertype'] !== 'admin') {
    header('Location: login.php');
    exit();
}

// Fetch all users from database
$stmt = $pdo->prepare("SELECT * FROM login ORDER BY id ASC");
$stmt->execute();
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Super Admin | Manage Users</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="index.php">Tradie Admin Page</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="shop.php">Shop</a></li>
        <li class="nav-item"><a class="nav-link" href="logout.php">Logout</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- User Management -->
<div class="container mt-4">
  <h2 class="mb-4">User Management Database</h2>
  <table class="table table-bordered table-striped">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Email</th>
        <th>Role</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($users as $user): ?>
      <tr>
        <td><?= htmlspecialchars($user['id']) ?></td>
        <td><?= htmlspecialchars($user['username']) ?></td>
        <td><?= htmlspecialchars($user['email']) ?></td>
        <td><?= htmlspecialchars(ucfirst($user['usertype'])) ?></td>
        <td>
          <a href="#" class="btn btn-sm btn-warning">Manage Account</a>
          <a href="#" class="btn btn-sm btn-danger">Delete</a>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<footer class="text-center mt-5 p-3 bg-dark text-white">
  <p>&copy; 2026 Tradie | Super Admin Dashboard</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
