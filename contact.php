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


<!-- Hero Section -->
<section class="hero d-flex align-items-center justify-content-center text-center" style="background: linear-gradient(to right, #4a4a4a, #707070); height: 50vh; color: white;">
  <div>
    <h1>Contact Us</h1>
    <p>We’d love to hear from you! Get in touch with us today.</p>
  </div>
</section>

<!-- Contact Information & Form -->
<div class="container my-5">
  <div class="row">
    <!-- Contact Info -->
    <div class="col-md-5 mb-4">
      <h3 class="text-primary mb-3">Get in Touch</h3>
      <p>Have questions about your order or our collection? We're here to help!</p>
      <ul class="list-unstyled mt-4">
        <li class="mb-3">
          <i class="fa fa-map-marker-alt text-primary me-2"></i>
          123 Book Street, Knowledge City, India
        </li>
        <li class="mb-3">
          <i class="fa fa-envelope text-primary me-2"></i>
          support@bookstore.com
        </li>
        <li class="mb-3">
          <i class="fa fa-phone text-primary me-2"></i>
          +91 98765 43210
        </li>
        <li>
          <i class="fa fa-clock text-primary me-2"></i>
          Mon - Sat: 9:00 AM – 7:00 PM
        </li>
      </ul>
    </div>

    <!-- Contact Form -->
    <div class="col-md-7">
      <h3 class="text-primary mb-3">Send a Message</h3>
      <form action="contact_submit.php" method="POST" class="p-4 bg-white rounded shadow-sm">
        <div class="mb-3">
          <label for="name" class="form-label">Full Name</label>
          <input type="text" id="name" name="name" class="form-control" placeholder="Enter your name" required>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email Address</label>
          <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
        </div>
        <div class="mb-3">
          <label for="subject" class="form-label">Subject</label>
          <input type="text" id="subject" name="subject" class="form-control" placeholder="Enter subject" required>
        </div>
        <div class="mb-3">
          <label for="message" class="form-label">Message</label>
          <textarea id="message" name="message" class="form-control" rows="5" placeholder="Write your message..." required></textarea>
        </div>
        <button type="submit" class="btn btn-primary w-100">Send Message</button>
      </form>
    </div>
  </div>
</div>

<?php require 'footer.php'; ?>
