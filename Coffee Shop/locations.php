<?php
// locations.php
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Locations - Nethu Brew Coffee</title>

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

    /* ===== HEADER ===== */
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

    /* ===== HERO SECTION ===== */
    .hero {
      text-align:center;
      background:#fff;
      padding:70px 20px 40px;
    }

    .hero h1 {
      font-family:Merriweather, serif;
      color:var(--primary);
      font-size:46px;
      margin-bottom:10px;
    }

    .hero p {
      color:var(--muted);
      font-size:18px;
      margin:0 auto;
      max-width:700px;
    }

    /* ===== MAP SECTION ===== */
    .map-section {
      max-width:var(--max-width);
      margin:40px auto;
      padding:0 20px;
    }

    #map {
      width:100%;
      height:500px;
      border-radius:10px;
      box-shadow:0 4px 15px rgba(0,0,0,0.1);
    }

    /* ===== LOCATION CARDS ===== */
    .locations {
      display:grid;
      grid-template-columns:repeat(auto-fit, minmax(280px,1fr));
      gap:30px;
      max-width:var(--max-width);
      margin:60px auto;
      padding:0 20px;
    }

    .location-card {
      background:var(--white);
      border-radius:10px;
      box-shadow:0 4px 10px rgba(0,0,0,0.1);
      padding:20px;
      transition:transform .3s, box-shadow .3s;
    }

    .location-card:hover {
      transform:translateY(-5px);
      box-shadow:0 8px 20px rgba(0,0,0,0.15);
    }

    .location-card h3 {
      font-family:Merriweather, serif;
      color:var(--primary);
      margin-bottom:10px;
    }

    .location-card p {
      color:var(--muted);
      font-size:15px;
      margin:5px 0;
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

  <!-- ===== HEADER ===== -->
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
    <h1>Our Locations Across Sri Lanka</h1>
    <p>Visit one of our cozy cafés or grab your favorite brew at a nearby Nethu Brew outlet.</p>
  </section>

  <!-- ===== MAP SECTION ===== -->
  <section class="map-section">
    <div id="map"></div>
  </section>

  <!-- ===== LOCATION CARDS ===== -->
  <section class="locations">
    <div class="location-card">
      <h3>Colombo - Main Branch</h3>
      <p><i class="fa-solid fa-location-dot"></i> 45 Galle Road, Colombo 03</p>
      <p><i class="fa-solid fa-phone"></i> +94 11 234 5678</p>
      <p><i class="fa-solid fa-clock"></i> Mon–Sun: 7:00 AM – 10:00 PM</p>
    </div>

    <div class="location-card">
      <h3>Kandy - Hilltop Café</h3>
      <p><i class="fa-solid fa-location-dot"></i> 23 Peradeniya Road, Kandy</p>
      <p><i class="fa-solid fa-phone"></i> +94 81 223 4455</p>
      <p><i class="fa-solid fa-clock"></i> Mon–Sun: 8:00 AM – 9:00 PM</p>
    </div>

    <div class="location-card">
      <h3>Galle - Coastal View</h3>
      <p><i class="fa-solid fa-location-dot"></i> 10 Lighthouse Street, Galle Fort</p>
      <p><i class="fa-solid fa-phone"></i> +94 91 222 3344</p>
      <p><i class="fa-solid fa-clock"></i> Mon–Sun: 8:00 AM – 9:00 PM</p>
    </div>

    <div class="location-card">
      <h3>Jaffna - City Center</h3>
      <p><i class="fa-solid fa-location-dot"></i> 12 Main Street, Jaffna</p>
      <p><i class="fa-solid fa-phone"></i> +94 21 224 5678</p>
      <p><i class="fa-solid fa-clock"></i> Mon–Sun: 8:00 AM – 8:00 PM</p>
    </div>
  </section>

  <footer>
    <p>© 2025 Nethu Brew Coffee. All rights reserved.</p>
  </footer>

  <!-- ===== GOOGLE MAP SCRIPT ===== -->
  <script>
    function initMap() {
      const sriLanka = { lat: 7.8731, lng: 80.7718 };

      const map = new google.maps.Map(document.getElementById("map"), {
        zoom: 7.2,
        center: sriLanka,
      });

      const locations = [
        { title: "Colombo - Main Branch", lat: 6.9271, lng: 79.8612 },
        { title: "Kandy - Hilltop Café", lat: 7.2906, lng: 80.6337 },
        { title: "Galle - Coastal View", lat: 6.0535, lng: 80.2210 },
        { title: "Jaffna - City Center", lat: 9.6615, lng: 80.0255 }
      ];

      locations.forEach(loc => {
        new google.maps.Marker({
          position: { lat: loc.lat, lng: loc.lng },
          map,
          title: loc.title
        });
      });
    }
  </script>

  <!-- Replace YOUR_API_KEY with your actual Google Maps API key -->
  <script async defer
    src="https://maps.googleapis.com/maps/api/js?key=YOUR_API_KEY&callback=initMap">
  </script>

</body>
</html>
