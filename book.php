<?php
require 'header.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    echo '<p>Invalid book id.</p>';
    require 'footer.php';
    exit;
}

$stmt = $pdo->prepare('SELECT * FROM books WHERE id = ?');
$stmt->execute([$id]);
$book = $stmt->fetch();

if (!$book) {
    echo '<p>Book not found.</p>';
    require 'footer.php';
    exit;
}
?>
<div class="book-detail">
  <h2><?php echo htmlspecialchars($book['title']); ?></h2>
  <p class="author"><?php echo htmlspecialchars($book['author']); ?></p>
  <p><?php echo nl2br(htmlspecialchars($book['description'])); ?></p>
  <div class="price">₹ <?php echo number_format($book['price'],2); ?></div>
  <form method="post" action="cart.php">
    <input type="hidden" name="book_id" value="<?= (int)$book['id'] ?>">
    <label>Qty: <input type="number" name="qty" value="1" min="1"></label>
    <button type="submit" name="add_cart">Add to Cart</button>
  </form>
</div>

<?php require 'footer.php'; ?>
