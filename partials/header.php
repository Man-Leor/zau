<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page_title ?? 'ZAURA Homes — Premium Luxury Serviced Apartments' ?></title>
  <meta name="description" content="Premium luxury serviced apartments in Dar es Salaam and Stone Town, Zanzibar. Elevating guest experiences through unparalleled hospitality.">
  <meta name="keywords" content="luxury apartments, serviced apartments, Dar es Salaam, Zanzibar, Stone Town, premium accommodation, Tanzania luxury travel">
  <meta name="robots" content="index, follow">
  <link rel="canonical" href="<?= 'https://zaurahomes.com' . $_SERVER['REQUEST_URI'] ?>">
  <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>Z</text></svg>">

  <!-- Open Graph -->
  <meta property="og:title" content="<?= $page_title ?? 'ZAURA Homes' ?>">
  <meta property="og:description" content="Premium luxury serviced apartments in Tanzania's most coveted destinations.">
  <meta property="og:type" content="website">
  <meta property="og:url" content="<?= 'https://zaurahomes.com' . $_SERVER['REQUEST_URI'] ?>">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
  <noscript><link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;1,400;1,500&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet"></noscript>

  <!-- Styles -->
  <link rel="preload" href="assets/css/style.css" as="style">
  <link rel="stylesheet" href="assets/css/style.css">
  <link rel="preconnect" href="https://unpkg.com">
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" media="print" onload="this.media='all'">
  <noscript><link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"></noscript>
</head>
<body>

<!-- Cursor Glow -->
<div class="cursor-glow" id="cursorGlow"></div>

<!-- Loading Screen -->
<div class="loading-screen" id="loadingScreen">
  <div class="loading-content">
    <div class="loading-logo">ZAURA <span>HOMES</span></div>
    <div class="loading-bar"><div class="loading-bar-inner"></div></div>
  </div>
</div>

<!-- Navbar -->
<header class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="index.php" class="nav-logo">ZAURA <span>HOMES</span></a>
    <nav class="nav-links">
      <a href="index.php" class="nav-link">Home</a>
      <a href="apartments.php" class="nav-link">Apartments</a>
      <a href="index.php#destinations" class="nav-link">Destinations</a>
      <a href="blog.php" class="nav-link">Blog</a>
      <a href="contact.php" class="nav-link">Contact</a>
    </nav>
    <div style="display:flex;align-items:center;gap:0.75rem">
      <a href="wishlist.php" aria-label="Wishlist" style="color:rgba(255,255,255,0.8);transition:color 0.3s;display:flex" class="nav-wishlist">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
      </a>
      <a href="login.php" class="nav-btn">Sign In</a>
    </div>
    <button class="nav-hamburger" id="navHamburger" aria-label="Menu">
      <span></span><span></span><span></span>
    </button>
  </div>
</header>

<!-- Mobile Menu -->
<div class="mobile-menu-overlay" id="mobileOverlay"></div>
<div class="mobile-menu" id="mobileMenu">
  <button class="mobile-close" id="mobileClose">&times;</button>
  <a href="index.php">Home</a>
  <a href="apartments.php">Apartments</a>
  <a href="index.php#destinations">Destinations</a>
  <a href="blog.php">Blog</a>
  <a href="contact.php">Contact</a>
  <a href="wishlist.php">Wishlist</a>
  <a href="login.php" class="mobile-book-btn">Sign In</a>
</div>
