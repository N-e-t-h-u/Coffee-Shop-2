<?php
// subscriptions.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Subscriptions - Nethu Brew Coffee</title>

  <!-- Fonts & Icons -->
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

    /* ===== HEADER & NAVIGATION ===== */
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

    nav ul {
      list-style:none;
      display:flex;
      margin:0;
      padding:0;
    }

    nav li {
      margin:0 15px;
    }

    nav a {
      text-decoration:none;
      color:var(--text);
      font-weight:600;
      transition:color .3s;
    }

    nav a:hover {
      color:var(--primary);
    }

    .header-right a {
      margin-left:12px;
      color:#333;
      font-size:18px;
      text-decoration:none;
    }

    /* ===== HERO ===== */
    .hero {
      display:flex;
      flex-wrap:wrap;
      align-items:center;
      justify-content:center;
      padding:60px 20px;
      background:#fff;
      max-width:var(--max-width);
      margin:0 auto;
      gap:40px;
    }

    .hero-text {
      flex:1 1 400px;
    }

    .hero-text h1 {
      font-family:Merriweather, serif;
      font-size:46px;
      color:var(--primary);
      margin-bottom:10px;
    }

    .hero-text p {
      color:var(--muted);
      font-size:18px;
      margin-bottom:15px;
    }

    .hero-img {
      flex:1 1 400px;
      text-align:center;
    }

    .hero-img img {
      width:100%;
      max-width:420px;
      border-radius:15px;
      box-shadow:0 4px 15px rgba(0,0,0,0.2);
    }

    /* ===== SUBSCRIPTION PLANS ===== */
    .plans {
      display:grid;
      grid-template-columns:repeat(auto-fit, minmax(280px,1fr));
      gap:30px;
      max-width:var(--max-width);
      margin:60px auto;
      padding:20px;
    }

    .plan-card {
      background:var(--white);
      border-radius:10px;
      box-shadow:0 4px 15px rgba(0,0,0,0.1);
      padding:30px 20px;
      text-align:center;
      transition:transform .3s, box-shadow .3s;
    }

    .plan-card:hover {
      transform:translateY(-5px);
      box-shadow:0 8px 20px rgba(0,0,0,0.15);
    }

    .plan-card h3 {
      color:var(--primary);
      font-size:24px;
      margin-bottom:10px;
      font-family:Merriweather, serif;
    }

    .plan-card p {
      color:var(--muted);
      font-size:16px;
      margin-bottom:20px;
    }

    .price {
      font-size:26px;
      font-weight:700;
      color:var(--primary);
      margin-bottom:15px;
    }

    .subscribe-btn {
      background:var(--primary);
      color:#fff;
      border:none;
      border-radius:5px;
      padding:10px 25px;
      font-size:16px;
      cursor:pointer;
      transition:background .3s;
      text-decoration:none;
      display:inline-block;
    }

    .subscribe-btn:hover {
      background:#3e2618;
    }

    /* ===== COFFEE PACKAGES ===== */
    .packages {
      background:var(--white);
      padding:80px 20px;
    }

    .packages h2 {
      text-align:center;
      font-family:Merriweather, serif;
      color:var(--primary);
      font-size:36px;
      margin-bottom:50px;
    }

    .package-container {
      max-width:var(--max-width);
      margin:0 auto;
      display:grid;
      grid-template-columns:repeat(auto-fit, minmax(280px, 1fr));
      gap:30px;
    }

    .package-card {
      background:#fafafa;
      border-radius:12px;
      overflow:hidden;
      box-shadow:0 4px 14px rgba(0,0,0,0.1);
      text-align:center;
      transition:transform .3s, box-shadow .3s;
    }

    .package-card:hover {
      transform:translateY(-5px);
      box-shadow:0 10px 25px rgba(0,0,0,0.15);
    }

    .package-card img {
      width:100%;
      height:220px;
      object-fit:cover;
    }

    .package-card h3 {
      font-size:22px;
      margin:18px 0 8px;
      color:var(--text);
    }

    .package-card p {
      color:var(--muted);
      margin-bottom:18px;
      font-size:15px;
    }

    .shop-btn {
      display:inline-block;
      background:var(--primary);
      color:#fff;
      padding:10px 20px;
      border-radius:5px;
      margin-bottom:20px;
      text-decoration:none;
      font-weight:600;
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

  <!-- ===== HEADER WITH NAVIGATION ===== -->
  <header>
    <a href="index.html" class="logo">Nethu Brew</a>

    <nav>
      <ul>
        <li><a href="Home.html">Shop</a></li>
        <li><a href="bestsellers.php">Best Sellers</a></li>
        <li><a href="subscriptions.php">Subscriptions</a></li>
        <li><a href="locations.php">Locations</a></li>
      </ul>
    </nav>

    <div class="header-right">
      <a href="login.php"><i class="fa-solid fa-user"></i></a>
      <a href="#"><i class="fa-solid fa-magnifying-glass"></i></a>
      <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a>
    </div>
  </header>

  <!-- ===== HERO SECTION ===== -->
  <section class="hero">
    <div class="hero-text">
      <h1>Monthly Coffee Subscriptions</h1>
      <p>Enjoy fresh coffee delivered to your door. Choose a plan that fits your lifestyle and taste.</p>
    </div>
    <div class="hero-img">
      <img src="https://i.pinimg.com/1200x/eb/67/43/eb6743df7f6d54b4c7a28eb65b607c68.jpg" alt="Coffee Subscription">
    </div>
  </section>

  <!-- ===== SUBSCRIPTION PLANS ===== -->
  <section class="plans">
    <div class="plan-card">
      <h3>Basic Plan</h3>
      <p>1 bag (250g) of our signature coffee blend every month.</p>
      <div class="price">$14.99/month</div>
      <a href="#" class="subscribe-btn">Subscribe Now</a>
    </div>

    <div class="plan-card">
      <h3>Premium Plan</h3>
      <p>2 bags (500g) of premium roasted beans with free shipping.</p>
      <div class="price">$24.99/month</div>
      <a href="#" class="subscribe-btn">Subscribe Now</a>
    </div>

    <div class="plan-card">
      <h3>Deluxe Plan</h3>
      <p>3 bags (750g) + 1 exclusive limited-edition coffee per month.</p>
      <div class="price">$34.99/month</div>
      <a href="#" class="subscribe-btn">Subscribe Now</a>
    </div>
  </section>

  <!-- ===== COFFEE PACKAGES SECTION ===== -->
  <section class="packages">
    <h2>Special Coffee Packages</h2>
    <div class="package-container">
      <div class="package-card">
        <img src="https://i.pinimg.com/1200x/bd/27/12/bd2712ff88ff0b84dfad146cb74866e4.jpg" alt="Starter Pack">
        <h3>Starter Pack</h3>
        <p>Perfect for beginners – includes our most popular blends to get you started.</p>
        <a href="#" class="shop-btn">Shop Now</a>
      </div>

      <div class="package-card">
        <img src="https://i.pinimg.com/1200x/7b/40/68/7b4068a10cf5ff87ff5d0f36447ecf31.jpg" alt="Taster's Collection">
        <h3>Taster’s Collection</h3>
        <p>A hand-picked selection of 5 small-batch coffees from around the world.</p>
        <a href="#" class="shop-btn">Shop Now</a>
      </div>

      <div class="package-card">
        <img src="https://i.pinimg.com/1200x/4e/b2/4f/4eb24fbb6fa0620b053ce7a3a2e9dc85.jpg" alt="Gift Box">
        <h3>Gift Box</h3>
        <p>Beautifully packed for coffee lovers — includes 3 signature blends and accessories.</p>
        <a href="#" class="shop-btn">Shop Now</a>
      </div>
    </div>
  </section>

  <footer>
    <p>© 2025 Nethu Brew Coffee. All rights reserved.</p>
  </footer>

</body>
</html>
