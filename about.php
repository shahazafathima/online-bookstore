<?php require 'header.php'; ?>
<style>
  body {
    background: 
      linear-gradient(rgba(255,255,255,0.85), rgba(255,255,255,0.85)),
      url('uploads/orders_bg.jpg') center/cover no-repeat fixed;
    background-attachment: fixed;
    font-family: 'Poppins', sans-serif;
  }
</style>

<section class="hero d-flex align-items-center justify-content-center text-center" style="background: linear-gradient(to right, #4a4a4a, #707070); height: 50vh; color: white;">
  <div>
    <h1>About Our Book Store</h1>
    <p>Discover the story behind your favorite online bookstore</p>
  </div>
</section>

<div class="container my-5">
  <div class="row align-items-center">
    <div class="col-md-6">
      <img src="uploads/about_books.jpg" alt="About Bookstore" class="img-fluid rounded shadow-sm">
    </div>
    <div class="col-md-6">
      <h2 class="mb-3 text-primary">Our Story</h2>
      <p>
        Founded in 2023, <strong>Book Store</strong> started as a small collection of classic novels and has grown into one of the most trusted online destinations for book lovers.
        Whether you're a fan of fiction, non-fiction, horror, poetry, or programming — we have something for everyone.
      </p>
      <p>
        Our mission is simple: to make reading accessible and enjoyable for all. 
        We partner with publishers and independent authors to bring you a vast and affordable selection of books.
      </p>
      <p>
        With secure payment options, quick delivery, and a passion for literature, 
        we aim to connect readers with the stories that inspire them.
      </p>
      <a href="shop.php" class="btn btn-primary mt-3">Browse Our Books</a>
    </div>
  </div>
</div>

<section class="bg-light py-5">
  <div class="container text-center">
    <h3 class="text-primary mb-4">Why Choose Us?</h3>
    <div class="row">
      <div class="col-md-4">
        <i class="fa fa-truck fa-3x text-primary mb-3"></i>
        <h5>Fast Delivery</h5>
        <p>We ensure your books reach you quickly and safely.</p>
      </div>
      <div class="col-md-4">
        <i class="fa fa-book-open fa-3x text-primary mb-3"></i>
        <h5>Vast Collection</h5>
        <p>Explore thousands of books across all genres.</p>
      </div>
      <div class="col-md-4">
        <i class="fa fa-headset fa-3x text-primary mb-3"></i>
        <h5>24/7 Support</h5>
        <p>Our support team is always ready to assist you.</p>
      </div>
    </div>
  </div>
</section>

<?php require 'footer.php'; ?>
