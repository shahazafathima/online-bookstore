<?php
require 'config.php';

if (!is_admin()) {
    header('Location: login.php');
    exit;
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_book'])) {
    $title = trim($_POST['title'] ?? '');
    $author = trim($_POST['author'] ?? '');
    $desc = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);

    if ($title === '' || $author === '') {
        $message = 'Title and author are required.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO books (title, author, description, price) VALUES (?, ?, ?, ?)');
        $stmt->execute([$title, $author, $desc, $price]);
        $message = 'Book added.';
    }
}

require 'header.php';
?>
<h2>Admin Panel</h2>
<?php if ($message) echo '<p class="success">'.htmlspecialchars($message).'</p>'; ?>
<form method="post">
  <label>Title: <input name="title" required></label>
  <label>Author: <input name="author" required></label>
  <label>Price: <input name="price" type="number" step="0.01" required></label>
  <label>Description:<br><textarea name="description"></textarea></label>
  <button type="submit" name="add_book">Add Book</button>
</form>
<?php require 'footer.php'; ?>
