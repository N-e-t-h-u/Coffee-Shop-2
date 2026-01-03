<?php
// all_coffee.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>All Coffee - Nethu Brew</title>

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
    <h1>All Coffee Products</h1>
    <p>Explore all our coffee varieties, machines, and accessories in one place!</p>
  </section>

  <section class="product-grid">
    <!-- Coffee Bean -->
    <div class="product-card">
      <img src="https://i.pinimg.com/736x/58/52/3e/58523e6a3f2b4394ba69844644b44dea.jpg" alt="House Blend Coffee">
      <h3>House Blend Coffee</h3>
      <p>Rich and balanced with chocolate notes.</p>
      <div class="stars">★★★★★</div>
      <div class="price">Rs.800.00</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>

    <!-- Espresso Machine -->
    <div class="product-card">
      <img src="https://i.pinimg.com/736x/63/9b/08/639b0874b7c1227a6c98cbeae656eba0.jpg" alt="Espresso Machine">
      <h3>Homemade Cappuccino</h3>
      <p>Powerful brewing with a sleek modern design.</p>
      <div class="stars">★★★★☆</div>
      <div class="price">Rs.900.00</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>

    <!-- Grinder -->
    <div class="product-card">
      <img src="https://i.pinimg.com/1200x/4a/8b/e1/4a8be1181973982ef71aca416448ff5e.jpg" alt="Burr Grinder">
      <h3>Caramelized White chocolate Coffee</h3>
      <p>A creamy coffee treat with sweet caramelized white chocolate and toasted hazelnut</p>
      <div class="stars">★★★★★</div>
      <div class="price">Rs.1100.00</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>

    <!-- Latte Pack -->
    <div class="product-card">
      <img src="https://i.pinimg.com/1200x/34/f8/cb/34f8cb708e8c9b7e84204a4b1cc7fb8d.jpg" alt="Vanilla Latte Pack">
      <h3>Vanilla Latte</h3>
      <p>Sweet, creamy and aromatic - a customer favorite.</p>
      <div class="stars">★★★★★</div>
      <div class="price">Rs.1300.00</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>

    <!-- Caramel Mocha -->
    <div class="product-card">
      <img src="https://i.pinimg.com/1200x/f1/4e/70/f14e7007806beed9f34ff9cf733e5e52.jpg" alt="Caramel Mocha">
      <h3>chocolate Coffee</h3>
      <p>Caffe Mocha Magic for Chocolate Coffee Lovers - Happy Baking Days</p>
      <div class="stars">★★★★★</div>
      <div class="price">Rs.1500.00</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>

    <!-- Cold Brew -->
    <div class="product-card">
      <img src="https://i.pinimg.com/1200x/6a/e1/82/6ae182e5b03c94dd4216fa1d095e5220.jpg" alt="Cold Brew">
      <h3>Cold Brew Pack</h3>
      <p>Slow-steeped coffee that’s smooth, bold, and refreshing.</p>
      <div class="stars">★★★★☆</div>
      <div class="price">Rs.1000.00</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>

  </section>

  <footer>
    <p>© 2025 Nethu Brew Coffee. All rights reserved.</p>
  </footer>
</body>
</html>
