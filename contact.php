<?php
$page = 'contact';
$message = '';
$messageType = 'info';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $name = trim($_POST['name'] ?? '');
  $email = trim($_POST['email'] ?? '');
  $messageText = trim($_POST['message'] ?? '');
  $errors = [];

  if ($name === '') {
    $errors[] = 'Please enter your name.';
  }
  if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Please enter a valid email address.';
  }
  if ($messageText === '') {
    $errors[] = 'Please enter your message.';
  }

  if (empty($errors)) {
    $message = 'Thanks, ' . htmlspecialchars($name) . '! Your message has been sent.';
    $messageType = 'success';
  } else {
    $message = implode(' ', $errors);
    $messageType = 'error';
  }

  if (isset($_POST['ajax']) && $_POST['ajax'] === '1') {
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode(['success' => empty($errors), 'message' => $message]);
    exit;
  }
}
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Contact - Smart Mobile Store</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
  <h1>Smart Mobile Store</h1>
  <nav>
    <a href="index.php" class="<?= $page === 'home' ? 'active' : '' ?>">Home</a>
    <a href="product.php" class="<?= $page === 'products' ? 'active' : '' ?>">Mobiles</a>
    <a href="contact.php" class="<?= $page === 'contact' ? 'active' : '' ?>">Contact</a>
  </nav>
</header>

<div class="form-container">
  <h2>Contact Us</h2>
  <form id="contact-form" method="post" action="contact.php">
    <input type="hidden" name="ajax" id="ajax-field" value="0">
    <input type="text" name="name" placeholder="Your Name" value="<?= isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '' ?>">
    <input type="email" name="email" placeholder="Your Email" value="<?= isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '' ?>">
    <textarea name="message" rows="4" placeholder="Your Message"><?= isset($_POST['message']) ? htmlspecialchars($_POST['message']) : '' ?></textarea>
    <button type="submit" class="btn">Send Message</button>
    <div class="form-message <?= htmlspecialchars($messageType) ?>"><?= htmlspecialchars($message) ?></div>
  </form>
</div>

<footer>
  <p>© <?= date('Y') ?> Smart Mobile Store</p>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="script.js"></script>
</body>
</html>
