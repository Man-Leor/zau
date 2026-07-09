<?php
$slug = $_GET['slug'] ?? '';
$apartments = json_decode(file_get_contents('data/apartments.json'), true);
$apartment = null;
foreach ($apartments as $a) { if ($a['slug'] === $slug) { $apartment = $a; break; } }
if (!$apartment) { header('Location: apartments.php'); exit; }

$page_title = $apartment['name'] . ' | ZAURA Homes';
require 'partials/header.php';

$related = array_filter($apartments, fn($a) => $a['destination'] === $apartment['destination'] && $a['id'] !== $apartment['id']);
$related = array_slice($related, 0, 3);
?>

<section class="detail-gallery">
  <div class="container">
    <div class="detail-gallery-main">
      <img src="<?= $apartment['images'][0]['url'] ?>" alt="<?= htmlspecialchars($apartment['images'][0]['alt']) ?>" id="galleryMain">
      <button class="gallery-nav prev" aria-label="Previous">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="15 18 9 12 15 6"/></svg>
      </button>
      <button class="gallery-nav next" aria-label="Next">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 18 15 12 9 6"/></svg>
      </button>
      <div style="position:absolute;bottom:1rem;right:1rem;">
        <button class="btn btn-sm" style="background:rgba(255,255,255,0.9);color:var(--foreground);backdrop-filter:blur(4px)" onclick="document.querySelector('.modal-overlay').classList.add('open')">View All Photos</button>
      </div>
    </div>
    <div class="gallery-thumbs" style="display:grid;grid-template-columns:1fr 1fr;gap:1rem;margin-top:1rem;">
      <?php foreach (array_slice($apartment['images'], 1, 2) as $img): ?>
        <img src="<?= $img['url'] ?>" alt="<?= htmlspecialchars($img['alt']) ?>" class="gallery-thumb" data-full="<?= $img['url'] ?>" style="cursor:pointer;border-radius:var(--radius);height:100%;object-fit:cover;transition:opacity 0.3s" onclick="document.getElementById('galleryMain').src=this.dataset.full">
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="detail-layout">
      <div class="detail-main-content">
        <div class="detail-header">
          <div>
            <div style="display:flex;align-items:center;gap:0.75rem;flex-wrap:wrap;">
              <span class="badge badge-gold">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" style="margin-right:2px"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                <?= $apartment['rating'] ?>
              </span>
              <span style="font-size:0.875rem;color:var(--muted)">(<?= $apartment['reviewCount'] ?> reviews)</span>
            </div>
            <h1 class="heading-lg" style="margin-top:0.75rem"><?= htmlspecialchars($apartment['name']) ?></h1>
            <p style="display:flex;align-items:center;gap:0.5rem;color:var(--muted);margin-top:0.5rem">
              <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--gold)"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
              <?= htmlspecialchars($apartment['location']) ?>
            </p>
          </div>
          <div style="display:flex;gap:0.5rem;">
            <button class="wishlist-toggle" style="padding:0.625rem;border-radius:999px;border:1px solid var(--border);background:none;cursor:pointer" aria-label="Toggle wishlist">
              <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
            </button>
          </div>
        </div>

        <div class="detail-specs" style="margin-top:2rem">
          <?php
          $specs = [
            ['icon'=>'bed','label'=>'Bedrooms','value'=>$apartment['bedrooms']],
            ['icon'=>'bath','label'=>'Bathrooms','value'=>$apartment['bathrooms']],
            ['icon'=>'users','label'=>'Max Guests','value'=>$apartment['maxGuests']],
            ['icon'=>'maximize','label'=>'Area','value'=>$apartment['area'].'m&sup2;'],
          ];
          foreach ($specs as $s): ?>
            <div class="detail-spec">
              <?php if ($s['icon'] === 'bed'): ?><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M2 4v16"/><path d="M2 8h20"/><path d="M2 16h20"/><path d="M22 4v16"/><path d="M6 8v12"/><path d="M18 8v12"/><path d="M10 8v12"/><path d="M14 8v12"/></svg>
              <?php elseif ($s['icon'] === 'bath'): ?><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 12h16"/><path d="M4 6h16"/><path d="M4 18h16"/></svg>
              <?php elseif ($s['icon'] === 'users'): ?><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
              <?php elseif ($s['icon'] === 'maximize'): ?><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M15 3v12"/><path d="M20 15H4"/><path d="M3 3l18 18"/></svg>
              <?php endif; ?>
              <div class="detail-spec-value"><?= $s['value'] ?></div>
              <div class="detail-spec-label"><?= $s['label'] ?></div>
            </div>
          <?php endforeach; ?>
        </div>

        <div class="detail-section">
          <h2>About This Apartment</h2>
          <p><?= htmlspecialchars($apartment['description']) ?></p>
        </div>

        <div class="detail-section">
          <h2>Amenities</h2>
          <div class="amenities-list">
            <?php foreach ($apartment['amenities'] as $amenity): ?>
              <div class="amenity-tag">
                <div class="check">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                </div>
                <span><?= htmlspecialchars($amenity) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="detail-section">
          <h2>House Rules</h2>
          <div class="amenities-list">
            <?php foreach ($apartment['houseRules'] as $rule): ?>
              <div class="amenity-tag">
                <div class="check" style="background:var(--surface);color:var(--muted)">
                  <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
                </div>
                <span><?= htmlspecialchars($rule) ?></span>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="detail-section">
          <h2>Nearby Attractions</h2>
          <div class="amenities-list">
            <?php foreach ($apartment['nearbyPlaces'] as $place): ?>
              <div style="padding:1rem;border:1px solid var(--border);border-radius:var(--radius)">
                <h3 style="font-size:1rem;color:var(--primary)"><?= htmlspecialchars($place['name']) ?></h3>
                <p style="font-size:0.875rem;color:var(--muted);margin-top:0.25rem"><?= htmlspecialchars($place['desc']) ?></p>
                <p style="font-size:0.75rem;color:var(--gold);font-weight:500;margin-top:0.5rem"><?= htmlspecialchars($place['distance']) ?> away</p>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>

      <div class="detail-sidebar">
        <div class="booking-sidebar" style="margin-top:0">
          <div class="booking-sidebar-price" data-price="<?= $apartment['pricePerNight'] ?>" data-cleaning="<?= $apartment['cleaningFee'] ?>">
            $<?= number_format($apartment['pricePerNight']) ?><span>/night</span>
          </div>
          <div class="form-group">
            <label class="form-label">Check In</label>
            <input type="date" class="form-input" id="checkIn">
          </div>
          <div class="form-group">
            <label class="form-label">Check Out</label>
            <input type="date" class="form-input" id="checkOut">
          </div>
          <div class="form-group">
            <label class="form-label">Guests</label>
            <select class="form-select">
              <?php for ($i = 1; $i <= $apartment['maxGuests']; $i++): ?>
                <option value="<?= $i ?>" <?= $i === 2 ? 'selected' : '' ?>><?= $i ?> <?= $i === 1 ? 'Guest' : 'Guests' ?></option>
              <?php endfor; ?>
            </select>
          </div>
          <div class="booking-cost-breakdown"></div>
          <a href="booking.php?apartment=<?= $apartment['slug'] ?>" class="btn btn-primary btn-lg btn-block">Book Now</a>
          <p class="booking-sidebar-note">Only 30% deposit required to secure your booking</p>
        </div>
      </div>
    </div>
  </div>
</section>

<?php if (!empty($related)): ?>
<section class="section" style="background:var(--surface)">
  <div class="container">
    <h2 class="heading-md" style="color:var(--primary);margin-bottom:2rem">Similar Apartments</h2>
    <div class="related-grid">
      <?php foreach ($related as $apt): ?>
        <a href="apartment.php?slug=<?= $apt['slug'] ?>" class="card" style="display:block">
          <div style="height:12rem;background-size:cover;background-position:center;background-image:url('<?= $apt['images'][0]['url'] ?>')"></div>
          <div style="padding:1.25rem">
            <h3 style="font-family:'Playfair Display',serif;font-size:1.125rem;color:var(--primary)"><?= htmlspecialchars($apt['name']) ?></h3>
            <p style="font-size:0.875rem;color:var(--muted);margin-top:0.25rem"><?= htmlspecialchars($apt['location']) ?></p>
            <div style="display:flex;justify-content:space-between;align-items:center;margin-top:0.75rem">
              <span style="font-family:'Playfair Display',serif;font-size:1.25rem;color:var(--primary)">$<?= number_format($apt['pricePerNight']) ?><span style="font-family:'Inter',sans-serif;font-size:0.75rem;color:var(--muted)">/night</span></span>
              <span class="badge badge-gold">
                <svg width="12" height="12" viewBox="0 0 24 24" fill="currentColor" style="margin-right:2px"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                <?= $apt['rating'] ?>
              </span>
            </div>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- Lightbox Modal -->
<div class="modal-overlay">
  <div style="background:var(--white);border-radius:var(--radius-xl);max-width:900px;width:100%;max-height:90vh;overflow-y:auto;position:relative;">
    <button class="modal-close" onclick="this.closest('.modal-overlay').classList.remove('open')">
      <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
    </button>
    <div class="modal-body"></div>
  </div>
</div>

<?php require 'partials/footer.php'; ?>
