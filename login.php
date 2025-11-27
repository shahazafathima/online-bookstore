<?php
require 'config.php';

if (is_logged_in()) {
    header('Location: index.php');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $pwd = $_POST['password'] ?? '';

    if ($email === '' || $pwd === '') {
        $message = 'Please fill both fields.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $u = $stmt->fetch();
        if ($u && password_verify($pwd, $u['password'])) {
            unset($u['password']);
            $_SESSION['user'] = $u;
            header('Location: index.php');
            exit;
        } else {
            $message = 'Invalid credentials.';
        }
    }
}

require 'header.php';
?>

<style>
  body {
    background: linear-gradient(rgba(255,255,255,0.85), rgba(255,255,255,0.85)), 
                url('uploads/orders_bg.jpg') center/cover no-repeat fixed;
    font-family: 'Poppins', sans-serif;
  }
  .login-container {
    max-width: 400px;
    margin: 80px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    padding: 40px 30px;
  }
  .login-container h2 {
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
  .create-account {
    text-align: center;
    margin-top: 15px;
  }
  .create-account a {
    color: #0d6efd;
    text-decoration: none;
    font-weight: 500;
  }
  .create-account a:hover {
    text-decoration: underline;
  }
</style>

<div class="login-container">
  <h2>Login</h2>

  <?php if ($message): ?>
    <div class="alert alert-danger text-center"><?= htmlspecialchars($message) ?></div>
  <?php endif; ?>

  <form method="post">
    <div class="mb-3">
      <label for="email" class="form-label">Email address</label>
      <input type="email" name="email" id="email" class="form-control" required>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Password</label>
      <input type="password" name="password" id="password" class="form-control" required>
    </div>

    <button type="submit" class="btn btn-primary">Login</button>
  </form>

  <div class="create-account">
    <p>Don't have an account? <a href="register.php">Create one here</a></p>
  </div>
</div>

<?php require 'footer.php'; ?>
