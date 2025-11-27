<?php
require 'config.php';
?>
<style>
  body {
    background: 
      linear-gradient(rgba(255,255,255,0.85), rgba(255,255,255,0.85)),
      url('uploads/orders_bg.jpg') center/cover no-repeat fixed;
    background-attachment: fixed;
    font-family: 'Poppins', sans-serif;
  }
</style>

<?php
if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $pwd = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $pwd === '') {
        $message = 'All fields are required.';
    } else {
        $hash = password_hash($pwd, PASSWORD_DEFAULT);
        try {
            $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, $hash]);
            $message = '✅ Registered successfully! You can now <a href="login.php">login here</a>.';
        } catch (PDOException $e) {
            // Handle duplicate email gracefully
            if (str_contains($e->getMessage(), 'Duplicate')) {
                $message = '⚠️ This email is already registered. Try logging in instead.';
            } else {
                $message = 'Error: ' . htmlspecialchars($e->getMessage());
            }
        }
    }
}

require 'header.php';
?>

<style>
  body {
    background: 
      linear-gradient(rgba(255,255,255,0.9), rgba(255,255,255,0.9)),
      url('uploads/register_bg.jpg') center/cover no-repeat fixed;
    font-family: 'Poppins', sans-serif;
  }

  .register-container {
    max-width: 450px;
    margin: 80px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    padding: 40px 30px;
  }

  .register-container h2 {
    text-align: center;
    color: #0d6efd;
    font-weight: 700;
    margin-bottom: 25px;
  }

  .btn-primary {
    width: 100%;
    border-radius: 25px;
  }

  .form-control {
    border-radius: 8px;
  }

  .login-link {
    text-align: center;
    margin-top: 15px;
  }

  .login-link a {
    color: #0d6efd;
    text-decoration: none;
    font-weight: 500;
  }

  .login-link a:hover {
    text-decoration: underline;
  }
</style>

<div class="register-container">
  <h2>Create an Account</h2>

  <?php if ($message): ?>
    <div class="alert alert-info text-center"><?= $message ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="mb-3">
      <label for="name" class="form-label">Full Name</label>
      <input type="text" name="name" id="name" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">Email Address</label>
      <input type="email" name="email" id="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" name="password" id="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Register</button>
  </form>

  <div class="login-link">
    <p>Already have an account? <a href="login.php">Login here</a></p>
  </div>
</div>

<?php require 'footer.php'; ?>
