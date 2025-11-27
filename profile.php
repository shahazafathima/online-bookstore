<?php
require 'header.php';
?>

<style>
  body {
    background: 
      linear-gradient(rgba(255, 255, 255, 0.76), rgba(255, 255, 255, 0.79)),
      url('uploads/orders_bg.jpg') center/cover no-repeat fixed;
    background-attachment: fixed;
    font-family: 'Poppins', sans-serif;
  }
</style>

<?php

// Only allow logged-in users
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user = $_SESSION['user'];
?>

<section class="hero d-flex align-items-center justify-content-center text-center" style="background: linear-gradient(to right, #4a4a4a, #707070); height: 50vh; color: white;">
  <div>
    <h1>My Profile</h1>
    <p>Welcome back, <?= htmlspecialchars($user['name']); ?>!</p>
  </div>
</section>

<div class="container my-5">
  <div class="row justify-content-center">
    <div class="col-md-8">
      <div class="card shadow-sm">
        <div class="card-body">
          <h3 class="text-primary mb-3"><i class="fa fa-user me-2"></i> Profile Information</h3>
          <p><strong>Name:</strong> <?= htmlspecialchars($user['name']); ?></p>
          <p><strong>Email:</strong> <?= htmlspecialchars($user['email']); ?></p>

          <hr>
          <h4 class="text-secondary mb-3"><i class="fa fa-shopping-bag me-2"></i> My Orders</h4>
          <p>You can view all your orders in the <a href="orders.php" class="text-primary">Orders</a> section.</p>

          <hr>
          <a href="logout.php" class="btn btn-danger mt-3">Logout</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php require 'footer.php'; ?>
