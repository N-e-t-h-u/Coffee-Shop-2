<?php
// filepath: index.php
// Minimal page shell; menu loads from menu.php via fetch
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Brew Haven — Home</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Open+Sans:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="manu.css">
</head>
<body>
  <header class="site-header">
    <div class="container header-inner">
      <div class="brand">Brew Haven</div>
      <nav class="main-nav" aria-label="Primary">
        <ul>
          <li><a href="index.php">Home</a></li>
          <li><button id="menuBtn" class="nav-button">Menu</button></li>
          <li><a href="#">About</a></li>
          <li><a href="#">Contact</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main>
    <section class="hero">
      <div class="container hero-inner">
        <h1>Freshly Brewed Happiness</h1>
        <p>Warm spaces. Bold coffee. Simple joys.</p>
        <a class="cta" href="#">Explore</a>
      </div>
    </section>

    <section class="content container">
      <h2>Welcome</h2>
      <p>Click <strong>Menu</strong> in the navigation to open our carefully crafted menu interface (loaded with PHP).</p>
    </section>
  </main>

  <!-- Modal overlay where menu content will be injected -->
  <div id="menuModal" class="modal" aria-hidden="true" role="dialog" aria-labelledby="menuTitle">
    <div class="modal-panel" role="document">
      <button id="closeModal" class="modal-close" aria-label="Close menu">✕</button>
      <div id="modalContent" class="modal-content" tabindex="0">
        <!-- menu.php content will be injected here -->
        <div class="loader">Loading menu…</div>
      </div>
    </div>
    <div class="modal-backdrop" data-close></div>
  </div>

  <footer class="site-footer">
    <div class="container">© <?php echo date('Y'); ?> Brew Haven Coffee — All rights reserved</div>
  </footer>

  <script src="script.js" defer></script>
</body>
</html>










<?php
// filepath: menu.php
// Returns an HTML fragment for the menu. Can be extended to load from DB.
// Send proper header for fragments
header('Content-Type: text/html; charset=utf-8');

// Sample menu data (extend / replace with DB queries as needed)
$menu = [
    'Hot Coffees' => [
        ['name' => 'Espresso', 'desc' => 'Intense single-shot. Rich crema.', 'price' => '120'],
        ['name' => 'Americano', 'desc' => 'Espresso topped with hot water.', 'price' => '₹150'],
        ['name' => 'Latte', 'desc' => 'Smooth espresso with steamed milk.', 'price' => '₹210'],
    ],
    'Cold & Iced' => [
        ['name' => 'Iced Latte', 'desc' => 'Espresso, milk, and ice.', 'price' => '₹230'],
        ['name' => 'Cold Brew', 'desc' => 'Slow-steeped, naturally sweet.', 'price' => '₹250'],
    ],
    'Bakery' => [
        ['name' => 'Almond Croissant', 'desc' => 'Buttery, flaky, almond-scented.', 'price' => '₹180'],
        ['name' => 'Blueberry Muffin', 'desc' => 'Bursting with berries.', 'price' => '₹140'],
    ],
];

// Small helper to escape output
function e($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<section class="menu-root">
  <header class="menu-header">
    <h2 id="menuTitle">Our Menu</h2>
    <p class="menu-sub">Handcrafted beverages & fresh-baked treats</p>
  </header>

  <div class="menu-grid">
    <?php foreach ($menu as $category => $items): ?>
      <section class="menu-category" aria-labelledby="<?php echo strtolower(str_replace(' ', '-', e($category))); ?>">
        <h3 id="<?php echo strtolower(str_replace(' ', '-', e($category))); ?>"><?php echo e($category); ?></h3>
        <div class="items">
          <?php foreach ($items as $item): ?>
            <article class="menu-item">
              <div class="item-info">
                <h4 class="item-name"><?php echo e($item['name']); ?></h4>
                <p class="item-desc"><?php echo e($item['desc']); ?></p>
              </div>
              <div class="item-buy">
                <span class="price"><?php echo e($item['price']); ?></span>
                <button class="add-btn" data-item="<?php echo e($item['name']); ?>">Add</button>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endforeach; ?>
  </div>

  <footer class="menu-footer">
    <p>Want to order for pickup? Call us or visit the counter.</p>
    <div class="menu-actions">
      <button id="closeFromMenu" class="btn-secondary">Close</button>
      <a href="#" class="btn-primary">View Cart</a>
    </div>
  </footer>
</section>
