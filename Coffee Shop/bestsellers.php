<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Best Sellers - Nethu Coffee</title>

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

    /* Header */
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

    /* Hero Banner */
    .hero {
      display:flex;
      flex-wrap:wrap;
      align-items:center;
      justify-content:center;
      background:var(--white);
      padding:80px 20px;
      max-width:var(--max-width);
      margin:0 auto;
      gap:40px;
    }
    .hero-text {
      flex:1 1 400px;
      text-align:left;
    }
    .hero-text h1 {
      font-family:Merriweather, serif;
      font-size:48px;
      color:var(--primary);
      margin-bottom:10px;
    }
    .hero-text p {
      font-size:18px;
      color:var(--muted);
      margin-bottom:15px;
    }
    .hero-img {
      flex:1 1 400px;
      text-align:center;
    }
    .hero-img img {
      width:100%;
      max-width:450px;
      border-radius:15px;
      box-shadow:0 4px 15px rgba(0,0,0,0.2);
    }

       }
    nav.main-nav{
      display:flex;
      justify-content:center;
      flex:1;
    }
    nav.main-nav ul{
      list-style:none;
      margin:0;
      padding:0;
      display:flex;
      gap:26px;
      align-items:center;
      font-weight:600;
      letter-spacing:0.5px;
    }
    nav.main-nav a{
      position: relative;
      text-decoration: none;
      color: var(--text);
      padding: 8px;
      transition: color .25s ease;
    }
    nav.main-nav a:hover{
      color: var(--primary);
    }
    nav.main-nav a:hover::after {
      width: 100%;
    }
    nav.main-nav a::after {
      content: "";
      position: absolute;
      left: 0;
      bottom: 2px;
      width: 0%;
      height: 2px;
      background: var(--primary);
      transition: width .3s ease;
    }

    /* Filter Buttons */
    .filters {
      text-align:center;
      margin:40px 0 20px;
    }
    .filter-btn {
      background:var(--white);
      border:1px solid #ddd;
      border-radius:20px;
      padding:8px 18px;
      margin:0 8px;
      cursor:pointer;
      transition:background .3s;
    }
    .filter-btn:hover {
      background:var(--primary);
      color:#fff;
    }

    /* Product Grid */
    .product-grid {
      display:grid;
      grid-template-columns:repeat(auto-fit, minmax(250px,1fr));
      gap:25px;
      max-width:var(--max-width);
      margin:0 auto;
      padding:20px;
    }
    .product-card {
      background:var(--white);
      border-radius:10px;
      box-shadow:0 4px 10px rgba(0,0,0,0.1);
      overflow:hidden;
      transition:transform .3s, box-shadow .3s;
      text-align:center;
    }
    .product-card:hover {
      transform:translateY(-5px);
      box-shadow:0 8px 20px rgba(0,0,0,0.15);
    }
    .product-card img {
      width:100%;
      height:240px;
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

    /* ✅ Customer Favorites Section */
    .favorites {
      background:#fff7f2;
      padding:60px 20px;
      margin-top:60px;
    }
    .favorites h2 {
      text-align:center;
      font-family:Merriweather, serif;
      color:var(--primary);
      font-size:36px;
      margin-bottom:10px;
    }
    .favorites p {
      text-align:center;
      color:var(--muted);
      font-size:17px;
      margin-bottom:40px;
    }
    .favorites-grid {
      display:grid;
      grid-template-columns:repeat(auto-fit, minmax(280px,1fr));
      gap:25px;
      max-width:var(--max-width);
      margin:0 auto;
    }
    .favorite-card {
      background:var(--white);
      border-radius:12px;
      overflow:hidden;
      box-shadow:0 4px 12px rgba(0,0,0,0.1);
      transition:transform .3s ease, box-shadow .3s ease;
      text-align:center;
    }
    .favorite-card:hover {
      transform:translateY(-6px);
      box-shadow:0 8px 20px rgba(0,0,0,0.15);
    }
    .favorite-card img {
      width:100%;
      height:220px;
      object-fit:cover;
    }
    .favorite-card h3 {
      margin:14px 0 6px;
      font-size:20px;
      color:var(--text);
    }
    .favorite-card p {
      color:var(--muted);
      font-size:15px;
      padding:0 12px;
      margin-bottom:12px;
    }
    .favorite-card .shop-btn {
      margin-bottom:20px;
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
     <nav class="main-nav">
        <ul>
          <li><a href="#">Shop</a></li>
          <li><a href="bestsellers.php">Best Sellers</a></li>
          <li><a href="subscriptions.php">Subscriptions</a></li>
          <li><a href="locations.php">Locations</a></li>
        </ul>
      </nav>
    </nav>
    <div class="header-right">
      <a href="login.php"><i class="fa-solid fa-user"></i></a>
      <a href="#"><i class="fa-solid fa-magnifying-glass"></i></a>
      <a href="cart.php"><i class="fa-solid fa-cart-shopping"></i></a>
    </div>

     
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <div class="hero-text">
      <h1>Our Best Sellers</h1>
      <p>Customer favorites loved for their flavor, aroma, and quality.</p>
    </div>
    <div class="hero-img">
      <img src="https://i.pinimg.com/1200x/73/72/c2/7372c2d7d842ea71213721b06bfc97cc.jpg" alt="Best Seller Coffee">
    </div>
  </section>

  <div class="filters">
    <a href="all.php" class="filter-btn">All</a>
    <a href="coffee_beans.php" class="filter-btn">Coffee Beans</a>
    <a href="Machines.php" class="filter-btn">Machines</a>
    <a href="accessories.php" class="filter-btn">Accessories</a>
  </div>

  <section class="product-grid">
    <div class="product-card">
      <img src="https://i.pinimg.com/736x/58/52/3e/58523e6a3f2b4394ba69844644b44dea.jpg" alt="House Blend Coffee">
      <h3>House Blend Coffee</h3>
      <p>Rich and balanced with chocolate notes.</p>
      <div class="stars">★★★★★</div>
      <div class="price">$14.99</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>

    <div class="product-card">
      <img src="https://i.pinimg.com/1200x/2e/3c/94/2e3c94dfb316bb87e2c4908bb9782ec0.jpg" alt="Espresso Machine">
      <h3>Classic Espresso Machine</h3>
      <p>Powerful brewing with a sleek modern design.</p>
      <div class="stars">★★★★☆</div>
      <div class="price">$249.99</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>

    <div class="product-card">
      <img src="https://i.pinimg.com/736x/62/e6/a3/62e6a34f2c774a46df9a0100e55f0a12.jpg" alt="Burr Grinder">
      <h3>Precision Burr Grinder</h3>
      <p>Consistent grind for perfect flavor every time.</p>
      <div class="stars">★★★★★</div>
      <div class="price">$89.99</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>

    <div class="product-card">
      <img src="https://i.pinimg.com/1200x/34/f8/cb/34f8cb708e8c9b7e84204a4b1cc7fb8d.jpg" alt="Vanilla Latte Pack">
      <h3>Vanilla Latte Pack</h3>
      <p>Sweet, creamy and aromatic - a customer favorite.</p>
      <div class="stars">★★★★★</div>
      <div class="price">$19.99</div>
      <a href="#" class="shop-btn">Shop Now</a>
    </div>
  </section>

  <!-- ✅ Customer Favorites Section -->
  <section class="favorites">
    <h2>Customer Favorites</h2>
    <p>These are the top choices our loyal customers can’t stop talking about!</p>

    <div class="favorites-grid">
      <div class="favorite-card">
        <img src="https://i.pinimg.com/1200x/f1/4e/70/f14e7007806beed9f34ff9cf733e5e52.jpg" alt="Caramel Mocha">
        <h3>Caramel Mocha</h3>
        <p>Rich espresso, velvety milk, and smooth caramel drizzle.</p>
        <a href="#" class="shop-btn">Shop Now</a>
      </div>

      <div class="favorite-card">
        <img src="https://i.pinimg.com/1200x/63/f5/8b/63f58bb8033e322724bcfd8103afb35e.jpg" alt="Cold Brew Pack">
        <h3>Cold Brew Pack</h3>
        <p>Slow-steeped coffee that’s smooth, bold, and refreshing.</p>
        <a href="#" class="shop-btn">Shop Now</a>
      </div>

      <div class="favorite-card">
        <img src="https://i.pinimg.com/1200x/d0/4c/1e/d04c1e4d16867110d7caa51ac1ea2a9c.jpg" alt="Hazelnut Delight">
        <h3>Hazelnut Delight</h3>
        <p>A nutty twist on our classic brew that’s irresistibly smooth.</p>
        <a href="#" class="shop-btn">Shop Now</a>
      </div>
    </div>
  </section>

  <footer>
    <p>© 2025 Nethu Brew Coffee. All rights reserved.</p>
  </footer>

</body>
</html>
