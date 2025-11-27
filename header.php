<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config.php'; // Database connection
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Book Store</title>

  <!-- Bootstrap & FontAwesome -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f8f9fa;
    }

    /* Navbar */
    .navbar {
      background-color: #fff;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }
    .navbar-brand {
      color: #0d6efd !important;
      font-weight: 700;
      font-size: 1.6rem;
      letter-spacing: 0.5px;
    }
    .nav-link {
      color: #333 !important;
      font-weight: 500;
      margin-left: 10px;
    }
    .nav-link:hover {
      color: #0d6efd !important;
    }
    .cart-count {
      background: #0d6efd;
      color: #fff;
      border-radius: 50%;
      font-size: 0.7rem;
      padding: 2px 6px;
      position: relative;
      top: -10px;
      left: -5px;
    }

    /* Hero Section */
    .hero {
      background: 
        linear-gradient(rgba(0, 0, 0, 0.5), rgba(0, 0, 0, 0.5)),
        url('uploads/books_bg.jpg') center/cover no-repeat;
      height: 70vh;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      text-align: center;
    }

    .hero h1 {
      font-weight: 700;
      font-size: 2.8rem;
      text-shadow: 2px 2px 10px rgba(0,0,0,0.6);
    }

    .hero p {
      font-size: 1.2rem;
      margin-bottom: 20px;
      color: #f1f1f1;
    }

    .hero .btn-primary {
      background-color: #007bff;
      border: none;
      padding: 10px 30px;
      border-radius: 25px;
      font-size: 1.1rem;
      transition: all 0.3s ease;
    }
    .hero .btn-primary:hover {
      background-color: #0056b3;
    }

    /* Category Buttons */
    .category-nav a,
    .btn-outline-primary {
      border: 1px solid #007bff;
      color: #007bff;
      font-weight: 500;
    }
    .btn-outline-primary:hover,
    .category-nav .active {
      background-color: #007bff;
      color: white;
    }

    /* Product Cards */
    .card {
      border-radius: 10px;
      overflow: hidden;
      transition: transform 0.2s ease;
      background-color: #fff;
    }
    .card:hover {
      transform: translateY(-5px);
    }
    .card-img-top {
      height: 250px;
      object-fit: cover;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.php">Book Store</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
        <li class="nav-item"><a href="index.php" class="nav-link">Home</a></li>
        <li class="nav-item"><a href="shop.php" class="nav-link">Shop</a></li>
        <li class="nav-item"><a href="about.php" class="nav-link">About</a></li>
        <li class="nav-item"><a href="contact.php" class="nav-link">Contact</a></li>
        <li class="nav-item">
          <a href="cart.php" class="nav-link position-relative">
            <i class="fa fa-shopping-cart"></i>
            <?php if (!empty($_SESSION['cart'])): ?>
              <span class="cart-count"><?= count($_SESSION['cart']); ?></span>
            <?php endif; ?>
          </a>
        </li>

        <?php if (!empty($_SESSION['user'])): ?>
          <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
              <i class="fa fa-user"></i> <?= htmlspecialchars($_SESSION['user']['name']); ?>
            </a>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="profile.php">Profile</a></li>
              <li><a class="dropdown-item" href="orders.php">My Orders</a></li>
              <li><a class="dropdown-item text-danger" href="logout.php">Logout</a></li>
            </ul>
          </li>
        <?php else: ?>
          <li class="nav-item"><a href="login.php" class="nav-link">Login</a></li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>

<!-- Page Content Starts -->
<main class="mt-4">
