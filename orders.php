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
// Fetch orders for the logged-in user
if (empty($_SESSION['user'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user']['id'];
$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC');
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll();
?>

<div class="container my-5">
  <h2 class="text-center mb-4 fw-bold text-primary">Your Orders</h2>

  <?php if (empty($orders)): ?>
    <div class="alert alert-info text-center shadow-sm">
      <i class="fa fa-info-circle"></i> You have no orders yet.
    </div>
  <?php else: ?>
    <div class="row justify-content-center">
      <div class="col-lg-8 col-md-10">
        <?php foreach ($orders as $order): ?>
          <div class="card mb-4 border-0 shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
              <span><strong>Order #<?= htmlspecialchars($order['id']); ?></strong></span>
              <span><?= date('F j, Y, g:i a', strtotime($order['created_at'])); ?></span>
            </div>

            <div class="card-body">
              <?php
              // Fetch order items
              $stmt_items = $pdo->prepare('
                SELECT oi.*, b.title, b.price
                FROM order_items oi
                JOIN books b ON oi.book_id = b.id
                WHERE oi.order_id = ?
              ');
              $stmt_items->execute([$order['id']]);
              $items = $stmt_items->fetchAll();
              ?>

              <ul class="list-group list-group-flush mb-3">
                <?php foreach ($items as $item): ?>
                  <li class="list-group-item d-flex justify-content-between align-items-center">
                    <div>
                      <strong><?= htmlspecialchars($item['title']); ?></strong><br>
                      <small class="text-muted">Qty: <?= (int)$item['quantity']; ?> × ₹ <?= number_format($item['price'], 2); ?></small>
                    </div>
                    <span class="fw-bold text-success">₹ <?= number_format($item['quantity'] * $item['price'], 2); ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>

              <div class="d-flex justify-content-between align-items-center">
                <span class="fw-bold">Total Amount:</span>
                <span class="fw-bold fs-5 text-primary">₹ <?= number_format($order['total'], 2); ?></span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
