<?php
require 'config.php';
if (!isset($_SESSION)) session_start();

// Ensure cart exists
if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

// Add to cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_cart'])) {
    $book_id = (int)($_POST['book_id'] ?? 0);
    $qty = max(1, (int)($_POST['qty'] ?? 1));
    if ($book_id > 0) {
        $_SESSION['cart'][$book_id] = ($_SESSION['cart'][$book_id] ?? 0) + $qty;
    }
    header('Location: cart.php');
    exit;
}

// Update cart
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['qtys'] as $id => $q) {
        $id = (int)$id;
        $q = (int)$q;
        if ($q <= 0) {
            unset($_SESSION['cart'][$id]);
        } else {
            $_SESSION['cart'][$id] = $q;
        }
    }
}

require 'header.php';

// Build cart items
$cart_items = [];
$total = 0.0;
if (!empty($_SESSION['cart'])) {
    $ids = array_keys($_SESSION['cart']);
    $placeholders = implode(',', array_fill(0, count($ids), '?'));
    $stmt = $pdo->prepare("SELECT * FROM books WHERE id IN ($placeholders)");
    $stmt->execute($ids);
    $rows = $stmt->fetchAll();

    foreach ($rows as $r) {
        $qty = $_SESSION['cart'][$r['id']] ?? 0;
        $subtotal = $qty * $r['price'];
        $total += $subtotal;
        $cart_items[] = ['book' => $r, 'qty' => $qty, 'subtotal' => $subtotal];
    }
}
?>

<style>
  body {
    background: linear-gradient(rgba(255,255,255,0.9), rgba(255,255,255,0.9)), url('uploads/orders_bg.jpg') center/cover no-repeat fixed;
    font-family: 'Poppins', sans-serif;
  }
  .cart-container {
    max-width: 900px;
    margin: 40px auto;
    background: #fff;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0,0,0,0.1);
    padding: 30px;
  }
  .table thead {
    background-color: #0d6efd;
    color: #fff;
  }
  .btn-primary {
    border-radius: 25px;
  }
  .checkout-btn {
    background: #198754;
    color: white;
    border-radius: 25px;
    text-decoration: none;
    padding: 10px 25px;
    transition: all 0.3s ease;
  }
  .checkout-btn:hover {
    background: #145c32;
    color: #fff;
  }
</style>

<div class="cart-container">
  <h2 class="text-center text-primary fw-bold mb-4">Your Cart</h2>

  <?php if (empty($cart_items)): ?>
    <div class="alert alert-info text-center shadow-sm">
      <i class="fa fa-info-circle"></i> Your cart is empty. <a href="index.php" class="alert-link">Continue shopping</a>.
    </div>
  <?php else: ?>
    <form method="post">
      <input type="hidden" name="update_cart" value="1">
      <div class="table-responsive">
        <table class="table align-middle">
          <thead>
            <tr>
              <th>Book</th>
              <th>Price</th>
              <th>Quantity</th>
              <th>Subtotal</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($cart_items as $it): ?>
            <tr>
              <td><?= htmlspecialchars($it['book']['title']); ?></td>
              <td>₹ <?= number_format($it['book']['price'], 2); ?></td>
              <td style="width: 100px;">
                <input type="number" name="qtys[<?= (int)$it['book']['id']; ?>]" 
                       value="<?= (int)$it['qty']; ?>" 
                       min="0" class="form-control text-center">
              </td>
              <td><strong>₹ <?= number_format($it['subtotal'], 2); ?></strong></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div class="d-flex justify-content-between align-items-center mt-4">
        <button type="submit" class="btn btn-primary px-4">Update Cart</button>
        <a href="checkout.php" class="checkout-btn">Proceed to Checkout (₹ <?= number_format($total, 2); ?>)</a>
      </div>
    </form>
  <?php endif; ?>
</div>

<?php require 'footer.php'; ?>
