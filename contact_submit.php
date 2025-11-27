<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = htmlspecialchars($_POST['name']);
    $email = htmlspecialchars($_POST['email']);
    $subject = htmlspecialchars($_POST['subject']);
    $message = htmlspecialchars($_POST['message']);

    // You can store in database or send via email later
    echo "<h2 style='text-align:center; margin-top:50px;'>Thank you, $name! Your message has been received.</h2>";
    echo "<p style='text-align:center;'><a href='contact.php'>Go Back</a></p>";
} else {
    header('Location: contact.php');
    exit;
}
?>
