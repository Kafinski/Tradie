<?php
// login.php
session_start();
require 'db.php'; // Connect to the database

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Check if user exists by username or email
    $stmt = $pdo->prepare("SELECT * FROM login WHERE username = ? OR email = ?");
    $stmt->execute([$username, $username]);
    $user = $stmt->fetch();

    if ($user) {
        // Verify password (currently stored as plain text in database)
        if ($password === $user['password']) {
            // Password matches, set session and redirect based on role
            $_SESSION['user'] = [
                'id' => $user['id'],
                'username' => $user['username'],
                'email' => $user['email'],
                'usertype' => $user['usertype'] ?? 'user'
            ];

            if ($user['usertype'] === 'admin') {
                header('Location: adminpage.php');
                exit();
            } else {
                header('Location: index.php');
                exit();
            }
        } else {
            $error = "Invalid username/email or password.";
        }
    } else {
        $error = "Invalid username/email or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Tradie | Log In</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap/dist/css/bootstrap.min.css">

  <style>
    body {
      background: linear-gradient(to right, #c92222, #212422);
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .login-box {
      background: white;
      padding: 40px;
      border-radius: 10px;
      box-shadow: 0 0 10px rgba(0,0,0,0.2);
      width: 350px;
    }

    .login-box h2 {
      text-align: center;
      margin-bottom: 20px;
    }
  </style>
</head>

<body>

<div class="login-box">
  <h2>Tradie Log In</h2>

  <?php if (!empty($error)): ?>
    <div class="alert alert-danger" role="alert">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <!-- Frontend-only form (no PHP, no DB) -->
  <form method="POST" action="login.php">
    <div class="mb-3">
      <label for="username" class="form-label">Username or Email</label>
      <input type="text" class="form-control" id="username" name="username" required>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" class="form-control" id="password" name="password" required>
    </div>

    <button type="submit" class="btn btn-primary w-100">Login</button>
  </form>

  <p class="text-center mt-3">
    Don’t have an account? <a href="signup.php">Sign up here</a>
  </p>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>