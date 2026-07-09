<?php
$page_title = 'My Dashboard | ZAURA Homes';
require 'partials/header.php';

$apartments = json_decode(file_get_contents('data/apartments.json'), true);
$dbooks = [
  ['name'=>'Bahari Suite','dates'=>'Jul 15 - Jul 20','status'=>'Confirmed','total'=>'$2,250'],
  ['name'=>'Forodhani House','dates'=>'Mar 10 - Mar 14','status'=>'Completed','total'=>'$1,520'],
  ['name'=>'Peponi Villa','dates'=>'Feb 5 - Feb 10','status'=>'Cancelled','total'=>'$3,250'],
];
$current_booking = $dbooks[0];
$apt = null;
foreach ($apartments as $a) {
  if (stripos($a['name'], explode(' ', $current_booking['name'])[0]) !== false) {
    $apt = $a; break;
  }
}
if (!$apt) $apt = $apartments[0];
$bg = $apt['images'][0]['url'];
?>
<section class="dashboard-hero" style="background-image:url('<?= $bg ?>')">
  <div class="dashboard-hero-overlay"></div>
  <div class="container dashboard-hero-content">
    <div class="dashboard-booking-card">
      <div class="dbc-top">
        <div>
          <span class="badge badge-success" style="margin-bottom:0.5rem">Active Booking</span>
          <h2><?= $current_booking['name'] ?></h2>
          <p class="dbc-dates"><?= $current_booking['dates'] ?></p>
        </div>
        <div class="dbc-price"><?= $current_booking['total'] ?></div>
      </div>
      <div class="dbc-actions">
        <a href="detail.php?slug=<?= $apt['slug'] ?>" class="btn btn-primary">View Apartment</a>
        <button class="btn btn-outline">Manage Booking</button>
      </div>
    </div>
  </div>
</section>

<section class="container" style="padding:2rem 0 4rem">
  <div class="stats-cards" style="margin-bottom:2rem">
    <div class="stat-card"><p class="stat-label">Total Bookings</p><p class="stat-value">3</p></div>
    <div class="stat-card"><p class="stat-label">Upcoming</p><p class="stat-value">1</p></div>
    <div class="stat-card"><p class="stat-label">Wishlist</p><p class="stat-value">2</p></div>
    <div class="stat-card"><p class="stat-label">Reviews</p><p class="stat-value">1</p></div>
  </div>

  <div class="dashboard-grid">
    <div class="dash-card">
      <div class="dash-card-header"><h3>My Bookings</h3></div>
      <?php foreach ($dbooks as $b):
        $cls = $b['status'] === 'Confirmed' ? 'badge-success' : ($b['status'] === 'Cancelled' ? 'badge-danger' : '');
      ?>
      <div class="dash-booking-row">
        <div class="dash-booking-info">
          <p class="dash-booking-name"><?= $b['name'] ?></p>
          <p class="dash-booking-dates"><?= $b['dates'] ?></p>
        </div>
        <div class="dash-booking-right">
          <p class="dash-booking-total"><?= $b['total'] ?></p>
          <span class="badge <?= $cls ?>"><?= $b['status'] ?></span>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="dash-card">
      <div class="dash-card-header"><h3>Account Info</h3></div>
      <div class="dash-account-body">
        <div class="dash-account-row"><span class="dash-account-label">Name</span><span>John Doe</span></div>
        <div class="dash-account-row"><span class="dash-account-label">Email</span><span>john@example.com</span></div>
        <div class="dash-account-row"><span class="dash-account-label">Phone</span><span>+255 712 345 678</span></div>
        <hr style="border:none;border-top:1px solid var(--border);margin:1rem 0">
        <h4 style="font-family:'Playfair Display',serif;font-size:1rem;color:var(--primary);margin-bottom:0.75rem">Quick Links</h4>
        <a href="wishlist.php" class="dash-link">My Wishlist</a>
        <a href="booking.php" class="dash-link">New Booking</a>
        <a href="login.php" class="dash-link">Account Settings</a>
      </div>
    </div>
  </div>
</section>
<?php require 'partials/footer.php'; ?>
