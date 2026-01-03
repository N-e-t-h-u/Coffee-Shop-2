<?php
// coffee_beans.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Coffee Beans - Nethu Brew</title>

  <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@300;400;700&family=Inter:wght@400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">

  <style>
    :root {
      --primary:#5c3c28;
      --bg:#f9f7f4;
      --text:#333;
      --muted:#666;
      --white:#fff;
      --max-width:1200px;
    }
    body {
      margin:0;
      font-family:Inter, sans-serif;
      background:var(--bg);
      color:var(--text);
    }

    header {
      background:var(--white);
      border-bottom:1px solid #070707;
      padding:15px 25px;
      display:flex;
      align-items:center;
      justify-content:space-between;
      position:sticky;
      top:0;
      z-index:100;
    }
    .logo {
      font-family:Merriweather, serif;
      font-size:22px;
      font-weight:700;
      color:var(--primary);
      text-decoration:none;
    }
    .header-right a {
      margin-left:12px;
      color:#333;
      font-size:18px;
      text-decoration:none;
    }

    .hero {
      text-align:center;
      background:#fff;
      padding:60px 20px;
      color:var(--primary);
    }
    .hero h1 {
      font-family:Merriweather, serif;
      font-size:42px;
      margin-bottom:10px;
    }
    .hero p {
      color:var(--muted);
      font-size:18px;
    }

    .product-grid {
      display:grid;
      grid-template-columns:repeat(auto-fit, minmax(250px,1fr));
      gap:25px;
      max-width:var(--max-width);
      margin:40px auto;
      padding:20px;
    }
    .product-card {
      background:var(--white);
      border-radius:10px;
      box-shadow:0 4px 10px rgba(0,0,0,0.1);
      overflow:hidden;
      text-align:center;
      transition:transform .3s, box-shadow .3s;
    }
    .product-card:hover {
      transform:translateY(-5px);
      box-shadow:0 8px 20px rgba(0,0,0,0.15);
    }
    .product-card img {
      width:100%;
      height:220px;
      object-fit:cover;
    }
    .product-card h3 {
      font-size:20px;
      margin:14px 0 8px;
      color:var(--text);
    }
    .product-card p {
      color:var(--muted);
      font-size:14px;
      margin:0 0 10px;
    }
    .price {
      font-weight:700;
      color:var(--primary);
      font-size:18px;
      margin-bottom:10px;
    }
    .stars {
      color:gold;
      margin-bottom:12px;
    }
    .shop-btn {
      display:inline-block;
      background:var(--primary);
      color:#fff;
      padding:10px 20px;
      border-radius:5px;
      margin-bottom:20px;
      text-decoration:none;
      transition:background .3s;
    }
    .shop-btn:hover {
      background:#3e2618;
    }

    footer {
      background:var(--primary);
      color:#fff;
      text-align:center;
      padding:25px;
      margin-top:60px;
    }
  </style>
</head>
<body>

  <header>
    <a href="index.html" class="logo">Nethu Brew</a>
    <div class="header-right">
      <a href="login.php"><i class="fa-solid fa-user"></i></a>
      <a href="#"><i class="fa-solid fa-magnifying-glass"></i></a>
      <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a>
    </div>
  </header>

  <section class="hero">
    <h1>Premium Coffee Beans</h1>
    <p>Discover our selection of freshly roasted, aromatic coffee beans.</p>
  </section>

  <section class="product-grid">
    <!-- Arabica Beans -->
    <div class="product-card">
      <img src="https://i.pinimg.com/1200x/7d/49/fd/7d49fd8cc7c9e728807f5c7c78404bdb.jpg" alt="Arabica Beans">
      <h3>Arabica Coffee Beans</h3>
      <p>Lightly roasted for smooth flavor and fruity aroma.</p>
      <div class="stars">★★★★★</div>
      <div class="price">$15.99</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>

    <!-- Robusta Beans -->
    <div class="product-card">
      <img src="https://i.pinimg.com/736x/ee/fd/1c/eefd1cf1e2d2b1f3575b987f24d60d76.jpg" alt="Robusta Beans">
      <h3>Robusta Coffee Beans</h3>
      <p>Strong, bold, and full-bodied with deep flavor.</p>
      <div class="stars">★★★★☆</div>
      <div class="price">$13.99</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>

    <!-- House Blend -->
    <div class="product-card">
      <img src="https://i.pinimg.com/1200x/b2/c9/15/b2c915a32b226dcc3424fffa8eee7f3d.jpg" alt="House Blend">
      <h3>House Blend Coffee Beans</h3>
      <p>Balanced mix of Arabica and Robusta for perfect taste.</p>
      <div class="stars">★★★★★</div>
      <div class="price">$14.99</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>

    <!-- Colombian -->
    <div class="product-card">
      <img src="https://i.pinimg.com/736x/38/d4/0a/38d40a89b58ab94cf3a59a477c1a4a93.jpg" alt="Colombian Beans">
      <h3>Colombian Supremo</h3>
      <p>Sweet aroma, medium body, and rich caramel undertones.</p>
      <div class="stars">★★★★★</div>
      <div class="price">$16.99</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>
  </section>

  <footer>
    <p>© 2025 Nethu Brew Coffee. All rights reserved.</p>
  </footer>

</body>
</html>
