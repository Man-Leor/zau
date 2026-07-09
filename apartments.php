<?php
$page_title = 'Luxury Apartments | ZAURA Homes';
require 'partials/header.php';
$apartments = json_decode(file_get_contents('data/apartments.json'), true);
$destFilter = $_GET['destination'] ?? 'all';
?>

<section class="page-hero" style="background-image:url('assets/images/hero-apartments.jpg')">
  <div class="page-hero-overlay"></div>
  <div class="page-hero-content">
    <span class="section-label" style="color:var(--gold)">Our Collection</span>
    <h1 class="heading-xl">Luxury Apartments</h1>
    <p>Discover your perfect retreat in Tanzania&rsquo;s finest locations</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="filter-bar">
      <div class="filter-tabs">
        <button class="filter-btn <?= $destFilter === 'all' ? 'active' : '' ?>" data-filter="all">All</button>
        <button class="filter-btn <?= $destFilter === 'dar-es-salaam' ? 'active' : '' ?>" data-filter="Dar es Salaam">Dar es Salaam</button>
        <button class="filter-btn <?= $destFilter === 'stone-town' ? 'active' : '' ?>" data-filter="Stone Town, Zanzibar">Stone Town, Zanzibar</button>
      </div>
    </div>
    <div class="apartments-grid">
      <?php foreach ($apartments as $apt): ?>
        <a href="apartment.php?slug=<?= $apt['slug'] ?>" class="apartment-card fade-in" data-destination="<?= htmlspecialchars($apt['destination']) ?>" style="<?= $destFilter !== 'all' && strtolower(str_replace(' ', '-', $apt['destination'])) !== $destFilter ? 'display:none' : '' ?>">
          <div class="apartment-card-image" style="background-image:url('<?= $apt['images'][0]['url'] ?>')">
            <div class="apartment-card-image-overlay"></div>
            <div class="apartment-card-image-content">
              <div>
                <p><?= htmlspecialchars($apt['location']) ?></p>
                <h3><?= htmlspecialchars($apt['name']) ?></h3>
              </div>
              <span class="badge badge-gold">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" style="margin-right:2px"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                <?= $apt['rating'] ?>
              </span>
            </div>
          </div>
          <div class="apartment-card-body">
            <p><?= htmlspecialchars($apt['shortDesc']) ?></p>
            <div class="apartment-card-details">
              <span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M2 4v16"/><path d="M2 8h20"/><path d="M2 16h20"/><path d="M22 4v16"/><path d="M6 8v12"/><path d="M18 8v12"/><path d="M10 8v12"/><path d="M14 8v12"/></svg>
                <?= $apt['bedrooms'] ?> Bed
              </span>
              <span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M4 12h16"/><path d="M4 6h16"/><path d="M4 18h16"/></svg>
                <?= $apt['bathrooms'] ?> Bath
              </span>
              <span>
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" width="16" height="16"><path d="M15 3v12"/><path d="M20 15H4"/><path d="M3 3l18 18"/></svg>
                <?= $apt['area'] ?>m&sup2;
              </span>
            </div>
            <div class="apartment-card-footer">
              <div><span class="apartment-card-price">$<?= number_format($apt['pricePerNight']) ?><span>/night</span></span></div>
              <span class="apartment-card-link">View Details &rarr;</span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<script>
// Filter from URL param
document.addEventListener('DOMContentLoaded', function() {
  var urlParams = new URLSearchParams(window.location.search);
  var dest = urlParams.get('destination');
  if (dest) {
    document.querySelectorAll('.filter-btn').forEach(function(b) { b.classList.remove('active'); });
    var match = { 'dar-es-salaam': 'Dar es Salaam', 'stone-town': 'Stone Town, Zanzibar' };
    document.querySelectorAll('.filter-btn').forEach(function(b) {
      if (b.dataset.filter === match[dest] || (dest === 'all' && b.dataset.filter === 'all')) {
        b.classList.add('active');
      }
    });
  }
});
</script>

<?php require 'partials/footer.php'; ?>
