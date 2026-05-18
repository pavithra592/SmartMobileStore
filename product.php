<?php
$page = 'products';
$products = [
  [
    'name' => 'iPhone 14',
    'price' => '₹79,999',
    'image' => 'images/iphone14.jpeg',
    'description' => 'Powerful performance with a stunning display.'
  ],
  [
    'name' => 'Samsung Galaxy S23',
    'price' => '₹74,999',
    'image' => 'https://images.unsplash.com/photo-1598327105666-5b89351aff97',
    'description' => 'Smooth camera and premium features for every day.'
  ],
  [
    'name' => 'OnePlus 11',
    'price' => '₹56,999',
    'image' => 'https://images.unsplash.com/photo-1580910051074-3eb694886505',
    'description' => 'Speedy performance and clean design at a great price.'
  ],
];
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Products - Smart Mobile Store</title>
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

<section class="products">
  <h2>Featured Mobiles</h2>
  <div class="search-bar">
    <input id="product-search" type="text" placeholder="Search phones by name...">
  </div>

  <div class="product-grid">
    <?php foreach ($products as $product): ?>
      <div class="card" data-name="<?= htmlspecialchars(strtolower($product['name'])) ?>">
        <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>">
        <h3><?= htmlspecialchars($product['name']) ?></h3>
        <p class="price"><?= htmlspecialchars($product['price']) ?></p>
        <p><?= htmlspecialchars($product['description']) ?></p>
        <a href="#" class="btn buy-now">Buy Now</a>
      </div>
    <?php endforeach; ?>
  </div>
</section>

<footer>
  <p>© <?= date('Y') ?> Smart Mobile Store</p>
</footer>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="script.js"></script>
</body>
</html>
