<?php $page = 'home'; ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Home - Smart Mobile Store</title>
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

<section class="hero">
  <h2>Latest Smart Phones</h2>
  <p>Best Deals | Latest Models</p>
  <a href="product.php" class="btn">Shop Now</a>
</section>

<footer>
  <p>© <?= date('Y') ?> Smart Mobile Store</p>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="script.js"></script>
</body>
</html>
