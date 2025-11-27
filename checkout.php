<?php
require 'config.php';

if (!is_logged_in()) {
    header('Location: login.php');
    exit;
}

if (empty($_SESSION['cart'])) {
    header('Location: cart.php');
    exit;
}

// fetch book rows for cart
$ids = array_keys($_SESSION['cart']);
$placeholders = implode(',', array_fill(0, count($ids), '?'));
$stmt = $pdo->prepare("SELECT * FROM books WHERE id IN ($placeholders)");
$stmt->execute($ids);
$rows = $stmt->fetchAll();

$total = 0.0;
foreach ($rows as $r) {
    $qty = $_SESSION['cart'][$r['id']];
    $total += $qty * $r['price'];
}

// on POST create order and order_items within transaction
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare('INSERT INTO orders (user_id, total) VALUES (?, ?)');
        $stmt->execute([$_SESSION['user']['id'], $total]);
        $orderId = $pdo->lastInsertId();

        $stmtItem = $pdo->prepare('INSERT INTO order_items (order_id, book_id, qty, price) VALUES (?, ?, ?, ?)');
        foreach ($rows as $r) {
            $qty = $_SESSION['cart'][$r['id']];
            $stmtItem->execute([$orderId, $r['id'], $qty, $r['price']]);
        }

        $pdo->commit();
        // clear cart and redirect to orders page
        $_SESSION['cart'] = [];
        header('Location: orders.php');
        exit;
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}

require 'header.php';
?>
<h2>Checkout</h2>
<?php if (!empty($error)) echo '<p style="color:red;">Order failed: '.htmlspecialchars($error).'</p>'; ?>
<p>Total: ₹ <?= number_format($total,2) ?></p>
<form method="post">
  <button type="submit">Place Order</button>
</form>
<?php require 'footer.php'; ?>
