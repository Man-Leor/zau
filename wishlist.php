<?php $page_title = 'My Wishlist | ZAURA Homes'; require 'partials/header.php'; ?>
<section class="page-hero" style="background-image:url('assets/images/hero-privacy.jpg')">
  <div class="page-hero-overlay"></div>
  <div class="page-hero-content"><h1>My Wishlist</h1><p>Your favourite ZAURA properties</p></div>
</section>
<section class="container" style="padding:4rem 0">
  <?php
  $data = json_decode(file_get_contents('data/apartments.json'),true);
  $favs = [0,2,4]; // simulate wishlist indices
  ?>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(350px,1fr));gap:2rem">
    <?php foreach ($favs as $i):
      $apt = $data[$i];
    ?>
    <div class="apt-card">
      <div class="apt-card-image" style="background-image:url('<?= $apt['images'][0]['url'] ?>');background-size:cover;background-position:center;height:240px;position:relative"><button class="wishlist-btn active" onclick="this.classList.toggle('active')" style="position:absolute;top:1rem;right:1rem;background:var(--white);border:none;width:36px;height:36px;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,.15);font-size:1.125rem">♥</button></div>
      <div style="padding:1.5rem">
        <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:0.75rem">
          <h3 style="font-family:'Playfair Display',serif;font-size:1.25rem;color:var(--primary)"><?= htmlspecialchars($apt['name']) ?></h3>
          <span style="font-family:'Playfair Display',serif;font-size:1.25rem;color:var(--gold)">$<?= number_format($apt['pricePerNight']) ?><span style="font-size:0.75rem;color:var(--muted)">/night</span></span>
        </div>
        <p style="font-size:0.875rem;color:var(--muted);margin-bottom:1rem"><?= htmlspecialchars($apt['location']) ?></p>
        <p style="font-size:0.875rem;color:var(--muted);margin-bottom:1rem"><?= htmlspecialchars($apt['shortDesc']) ?></p>
        <a href="apartment.php?slug=<?= $apt['slug'] ?>" class="btn btn-primary btn-block" style="text-align:center">View Details</a>
        <button class="btn btn-outline btn-block" style="margin-top:0.5rem" onclick="alert('Removed from wishlist')">Remove</button>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php require 'partials/footer.php'; ?>
