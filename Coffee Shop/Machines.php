<?php
// machines.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Coffee Machines - Nethu Brew</title>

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
    <h1>Top Coffee Machines</h1>
    <p>Explore our selection of high-performance coffee machines for home or café use.</p>
  </section>

  <section class="product-grid">
    <!-- Classic Espresso Machine -->
    <div class="product-card">
      <img src="https://i.pinimg.com/736x/fb/56/46/fb56461c72acc88db3e59f7fe7dbef6f.jpg" alt="Espresso Machine">
      <h3>Classic Espresso Machine</h3>
      <p>Powerful brewing with a sleek modern design.</p>
      <div class="stars">★★★★☆</div>
      <div class="price">$249.99</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>

    <!-- Smart Coffee Maker -->
    <div class="product-card">
      <img src="https://i.pinimg.com/736x/2d/d2/a2/2dd2a2f8d8ab1844c67c94afca92b7b3.jpg" alt="Smart Coffee Maker">
      <h3>Smart Coffee Maker</h3>
      <p>App-controlled brewing with precise temperature control.</p>
      <div class="stars">★★★★★</div>
      <div class="price">$299.99</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>

    <!-- Compact Machine -->
    <div class="product-card">
      <img src="https://i.pinimg.com/736x/f0/10/af/f010afc4a22a4b9f2b77f49a2a0732b2.jpg" alt="Compact Machine">
      <h3>Compact Coffee Machine</h3>
      <p>Perfect for small kitchens with powerful brewing performance.</p>
      <div class="stars">★★★★☆</div>
      <div class="price">$199.99</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>

    <!-- Professional Machine -->
    <div class="product-card">
      <img src="https://i.pinimg.com/736x/d7/d4/46/d7d446be0df61e967c68c2102463bc32.jpg" alt="Professional Coffee Machine">
      <h3>Professional Coffee Machine</h3>
      <p>Built for performance, perfect for serious coffee lovers.</p>
      <div class="stars">★★★★★</div>
      <div class="price">$499.99</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>
  </section>

  <footer>
    <p>© 2025 Nethu Brew Coffee. All rights reserved.</p>
  </footer>

</body>
</html>
