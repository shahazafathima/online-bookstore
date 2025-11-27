<?php
require 'header.php';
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
// Get category filter if any
$category = $_GET['category'] ?? null;

if ($category) {
    $stmt = $pdo->prepare('SELECT * FROM books WHERE category = ? ORDER BY created_at DESC LIMIT 8');
    $stmt->execute([$category]);
} else {
    // show only latest 8 books on home page
    $stmt = $pdo->query('SELECT * FROM books ORDER BY created_at DESC LIMIT 8');
}
$books = $stmt->fetchAll();
?>

<!-- 🟦 Hero Section -->
<section class="hero">
  <div>
    <h1>BUY THOUSANDS OF BOOKS ONLINE</h1>
    <p>Fiction books by famous authors. Explore your next read today!</p>
    <a href="shop.php" class="btn btn-primary">Shop Now</a>
  </div>
</section>

<!-- 🟩 Category Navigation -->
<div class="text-center my-4 category-nav">
  <a href="index.php" class="btn btn-outline-primary m-1 <?= !$category ? 'active' : ''; ?>">All Books</a>
  <a href="index.php?category=Fiction" class="btn btn-outline-primary m-1 <?= ($category=='Fiction')?'active':''; ?>">Fiction</a>
  <a href="index.php?category=Nonfiction" class="btn btn-outline-primary m-1 <?= ($category=='Nonfiction')?'active':''; ?>">Nonfiction</a>
  <a href="index.php?category=Biography" class="btn btn-outline-primary m-1 <?= ($category=='Biography')?'active':''; ?>">Biography</a>
  <a href="index.php?category=Romance" class="btn btn-outline-primary m-1 <?= ($category=='Romance')?'active':''; ?>">Romance</a>
  <a href="index.php?category=Horror" class="btn btn-outline-primary m-1 <?= ($category=='Horror')?'active':''; ?>">Horror</a>
  <a href="index.php?category=Poetry" class="btn btn-outline-primary m-1 <?= ($category=='Poetry')?'active':''; ?>">Poetry</a>
  <a href="index.php?category=Programming" class="btn btn-outline-primary m-1 <?= ($category=='Programming')?'active':''; ?>">Programming</a>
</div>

<!-- 🟨 Book Grid -->
<div class="container my-5">
  <h2 class="text-center mb-4">Latest Books</h2>
  <div class="row">
    <?php foreach ($books as $b): ?>
      <div class="col-md-3 mb-4">
        <div class="card h-100 shadow-sm">
          <img src="uploads/<?= htmlspecialchars($b['image']); ?>" class="card-img-top" alt="<?= htmlspecialchars($b['title']); ?>">
          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($b['title']); ?></h5>
            <p class="text-muted"><?= htmlspecialchars($b['author']); ?></p>
            <p class="card-text"><?= htmlspecialchars(substr($b['description'], 0, 80)); ?>...</p>
            <p class="fw-bold text-primary">₹ <?= number_format($b['price'], 2); ?></p>
            <a href="book.php?id=<?= (int)$b['id']; ?>" class="btn btn-sm btn-outline-primary w-100">View Details</a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="text-center mt-4">
    <a href="shop.php" class="btn btn-primary btn-lg">View All Books</a>
  </div>
</div>

<?php require 'footer.php'; ?>
