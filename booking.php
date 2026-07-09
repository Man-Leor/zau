<?php
$page_title = 'Book Your Stay | ZAURA Homes';
require 'partials/header.php';
$apartments = json_decode(file_get_contents('data/apartments.json'), true);
$preselected = $_GET['apartment'] ?? '';
$destinations = ['Dar es Salaam', 'Stone Town, Zanzibar'];
?>

<section class="booking-page" style="padding-top:6rem">
  <div class="container" style="padding:3rem 1.5rem">
    <div class="section-header">
      <h1 class="heading-lg" style="color:var(--primary)">Book Your Stay</h1>
      <p style="color:var(--muted)">Complete the steps below to reserve your luxury apartment.</p>
    </div>
    <div style="max-width:800px;margin:0 auto">
      <div class="steps-bar" id="stepsBar">
        <?php
        $steps = ['Destination','Apartment','Dates','Guests','Extras','Summary','Payment','Confirmed'];
        foreach ($steps as $i => $s): ?>
          <div class="step-item">
            <button class="step-btn <?= $i === 0 ? 'active' : '' ?>" data-step="<?= $i ?>"><?= $s ?></button>
            <?php if ($i < count($steps) - 1): ?><div class="step-connector" data-step="<?= $i ?>"></div><?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="booking-form-card">
        <!-- Step 0: Destination -->
        <div class="booking-step-content active" data-step="0">
          <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--primary)">Where are you going?</h2>
          <p style="color:var(--muted);margin-bottom:1.5rem">Choose your destination</p>
          <div class="booking-grid-2">
            <?php foreach ($destinations as $d): ?>
              <button class="dest-btn" data-dest="<?= htmlspecialchars($d) ?>" style="padding:1.5rem;border:2px solid var(--border);border-radius:var(--radius-lg);text-align:left;cursor:pointer;background:none;transition:var(--transition)" onclick="selectDestination(this)">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--muted)"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <h3 style="font-family:'Playfair Display',serif;font-size:1.125rem;color:var(--primary);margin-top:0.75rem"><?= htmlspecialchars($d) ?></h3>
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Step 1: Apartment -->
        <div class="booking-step-content" data-step="1">
          <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--primary)">Choose your apartment</h2>
          <p style="color:var(--muted);margin-bottom:1.5rem">Select from our luxury collection</p>
          <div id="aptList" class="booking-grid-2">
            <?php foreach ($apartments as $apt): ?>
              <button class="apt-btn" data-slug="<?= $apt['slug'] ?>" data-dest="<?= htmlspecialchars($apt['destination']) ?>" onclick="selectApartment(this)" style="overflow:hidden;border:2px solid var(--border);border-radius:var(--radius-lg);text-align:left;cursor:pointer;background:none;transition:var(--transition);<?= $preselected && $preselected !== $apt['slug'] ? 'display:none' : '' ?>">
                <div style="height:8rem;background-size:cover;background-position:center;background-image:url('<?= $apt['images'][0]['url'] ?>')"></div>
                <div style="padding:1rem">
                  <h3 style="font-family:'Playfair Display',serif;color:var(--primary)"><?= htmlspecialchars($apt['name']) ?></h3>
                  <p style="font-size:0.875rem;color:var(--muted)"><?= htmlspecialchars($apt['location']) ?></p>
                  <p style="font-family:'Playfair Display',serif;color:var(--primary);margin-top:0.5rem">$<?= number_format($apt['pricePerNight']) ?><span style="font-family:'Inter',sans-serif;font-size:0.875rem;color:var(--muted)">/night</span></p>
                </div>
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Step 2: Dates -->
        <div class="booking-step-content" data-step="2">
          <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--primary)">Select your dates</h2>
          <p style="color:var(--muted);margin-bottom:1.5rem">Choose check-in and check-out dates</p>
          <div class="booking-grid-2" style="gap:1.5rem">
            <div class="form-group"><label class="form-label">Check In</label><input type="date" class="form-input" id="bookCheckIn"></div>
            <div class="form-group"><label class="form-label">Check Out</label><input type="date" class="form-input" id="bookCheckOut"></div>
          </div>
          <p id="nightsDisplay" style="color:var(--muted);font-size:0.875rem;margin-top:0.5rem"></p>
        </div>

        <!-- Step 3: Guests -->
        <div class="booking-step-content" data-step="3">
          <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--primary)">Number of guests</h2>
          <p style="color:var(--muted);margin-bottom:1.5rem">How many guests will be staying?</p>
          <select class="form-select" id="guestCount" style="max-width:300px">
            <?php for ($i = 1; $i <= 10; $i++): ?>
              <option value="<?= $i ?>"><?= $i ?> <?= $i === 1 ? 'Guest' : 'Guests' ?></option>
            <?php endfor; ?>
          </select>
        </div>

        <!-- Step 4: Extras -->
        <div class="booking-step-content" data-step="4">
          <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--primary)">Add extras</h2>
          <p style="color:var(--muted);margin-bottom:1.5rem">Enhance your stay with additional services</p>
          <div class="booking-grid-2" style="gap:0.75rem">
            <?php
            $extras = [
              ['id'=>'airport','name'=>'Airport Transfer','price'=>35],
              ['id'=>'chef','name'=>'Private Chef','price'=>120],
              ['id'=>'housekeeping','name'=>'Daily Housekeeping','price'=>45],
              ['id'=>'car','name'=>'Car Rental','price'=>65],
              ['id'=>'tour','name'=>'Personal Tour Guide','price'=>90],
              ['id'=>'laundry','name'=>'Laundry Service','price'=>25],
            ];
            foreach ($extras as $e): ?>
              <button class="extra-btn" data-id="<?= $e['id'] ?>" data-name="<?= htmlspecialchars($e['name']) ?>" data-price="<?= $e['price'] ?>" onclick="toggleExtra(this)" style="display:flex;justify-content:space-between;padding:1rem;border:2px solid var(--border);border-radius:var(--radius);cursor:pointer;background:none;text-align:left;transition:var(--transition)">
                <div><p style="font-weight:500;color:var(--foreground)"><?= htmlspecialchars($e['name']) ?></p><p style="font-size:0.875rem;color:var(--muted)">$<?= $e['price'] ?></p></div>
                <span class="extra-check" style="display:none;color:var(--gold)">&#10003;</span>
              </button>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Step 5: Summary -->
        <div class="booking-step-content" data-step="5">
          <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--primary)">Your details</h2>
          <p style="color:var(--muted);margin-bottom:1.5rem">Please provide your contact information</p>
          <div class="booking-grid-2">
            <div class="form-group"><label class="form-label">Full Name</label><input class="form-input" placeholder="John Doe" id="guestName"></div>
            <div class="form-group"><label class="form-label">Email</label><input type="email" class="form-input" placeholder="john@example.com" id="guestEmail"></div>
            <div class="form-group"><label class="form-label">Phone</label><input class="form-input" placeholder="+255 XXX XXX XXX" id="guestPhone"></div>
            <div class="form-group"><label class="form-label">Coupon Code</label><input class="form-input" placeholder="Enter code"></div>
          </div>
          <div class="form-group"><label class="form-label">Special Requests</label><textarea class="form-textarea" rows="3" placeholder="Any special requirements..."></textarea></div>
          <div id="bookingSummary" style="border:1px solid var(--border);border-radius:var(--radius);padding:1rem;margin-top:1rem;background:var(--surface)"></div>
        </div>

        <!-- Step 6: Payment -->
        <div class="booking-step-content" data-step="6">
          <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--primary)">Payment</h2>
          <p style="color:var(--muted);margin-bottom:1.5rem">Secure your booking with a 30% deposit</p>
          <div id="paymentSummary" style="border:1px solid var(--border);border-radius:var(--radius);padding:1.5rem;background:var(--surface);margin-bottom:1.5rem"></div>
          <button class="btn btn-gold btn-lg btn-block" onclick="goToStep(7)">Pay Deposit $<span id="depositAmount">0</span></button>
          <p style="text-align:center;font-size:0.75rem;color:var(--muted);margin-top:0.75rem">Secure payment via Stripe. Balance due 14 days before check-in.</p>
        </div>

        <!-- Step 7: Confirmed -->
        <div class="booking-step-content" data-step="7">
          <div style="text-align:center;padding:2rem">
            <div style="width:80px;height:80px;border-radius:999px;background:#F0FDF4;display:flex;align-items:center;justify-content:center;margin:0 auto">
              <svg width="40" height="40" viewBox="0 0 24 24" fill="none" stroke="#16A34A" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
            </div>
            <h2 style="font-family:'Playfair Display',serif;font-size:2rem;color:var(--primary);margin-top:1.5rem">Booking Confirmed!</h2>
            <p style="color:var(--muted)">Your booking reference is <strong style="color:var(--primary)">ZA-2A7F9K3B</strong></p>
            <p style="font-size:0.875rem;color:var(--muted);margin-top:0.5rem">A confirmation has been sent to your email and via WhatsApp.</p>
            <div style="display:flex;gap:1rem;justify-content:center;margin-top:2rem">
              <a href="dashboard.php" class="btn btn-primary">View My Bookings</a>
              <a href="index.php" class="btn btn-outline">Back to Home</a>
            </div>
          </div>
        </div>

        <!-- Navigation -->
        <div class="booking-nav">
          <button class="btn btn-ghost booking-prev" onclick="prevStep()" id="prevBtn" style="display:none">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-right:0.5rem"><polyline points="15 18 9 12 15 6"/></svg>
            Back
          </button>
          <div></div>
          <button class="btn btn-primary booking-next" onclick="nextStep()" id="nextBtn">Continue
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left:0.5rem"><polyline points="9 18 15 12 9 6"/></svg>
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
var currentStep = 0;
var totalSteps = 8;
var selectedApt = <?= $preselected ? json_encode($apartments[array_search($preselected, array_column($apartments, 'slug'))] ?? null) : 'null' ?>;
var selectedExtras = [];

function selectDestination(el) {
  document.querySelectorAll('.dest-btn').forEach(function(b) { b.style.borderColor = 'var(--border)'; });
  el.style.borderColor = 'var(--gold)';
  document.querySelectorAll('.apt-btn').forEach(function(a) {
    a.style.display = a.dataset.dest === el.dataset.dest && <?= $preselected ? 'false' : "'block'" ?> ? 'block' : 'none';
  });
}

function selectApartment(el) {
  document.querySelectorAll('.apt-btn').forEach(function(b) { b.style.borderColor = 'var(--border)'; });
  el.style.borderColor = 'var(--gold)';
  selectedApt = <?= json_encode($apartments) ?>.find(function(a) { return a.slug === el.dataset.slug; });
}

function toggleExtra(el) {
  var check = el.querySelector('.extra-check');
  if (check.style.display === 'none') {
    check.style.display = 'inline';
    el.style.borderColor = 'var(--gold)';
    el.style.background = 'var(--gold-50)';
    selectedExtras.push({ id: el.dataset.id, name: el.dataset.name, price: parseFloat(el.dataset.price) });
  } else {
    check.style.display = 'none';
    el.style.borderColor = 'var(--border)';
    el.style.background = 'none';
    selectedExtras = selectedExtras.filter(function(e) { return e.id !== el.dataset.id; });
  }
}

function goToStep(n) {
  currentStep = n;
  document.querySelectorAll('.booking-step-content').forEach(function(s) { s.classList.remove('active'); });
  document.querySelector('.booking-step-content[data-step="' + n + '"]').classList.add('active');
  document.querySelectorAll('.step-btn').forEach(function(b, i) {
    b.classList.remove('active', 'completed');
    if (i === n) b.classList.add('active');
    else if (i < n) b.classList.add('completed');
  });
  document.querySelectorAll('.step-connector').forEach(function(c, i) {
    c.classList.toggle('completed', i < n);
  });
  document.getElementById('prevBtn').style.display = n === 0 ? 'none' : 'inline-flex';
  var nextBtn = document.getElementById('nextBtn');
  if (n === totalSteps - 1) { nextBtn.style.display = 'none'; return; }
  nextBtn.style.display = 'inline-flex';
  nextBtn.textContent = n === totalSteps - 2 ? 'Confirm Booking' : 'Continue';

  if (n === 5) updateBookingSummary();
  if (n === 6) updatePaymentSummary();
}

function prevStep() { if (currentStep > 0) goToStep(currentStep - 1); }
function nextStep() { if (currentStep < totalSteps - 1) goToStep(currentStep + 1); }

function updateBookingSummary() {
  var el = document.getElementById('bookingSummary');
  if (!selectedApt) { el.innerHTML = '<p style="color:var(--muted)">Please select an apartment first.</p>'; return; }
  var nights = 0;
  var ci = document.getElementById('bookCheckIn');
  var co = document.getElementById('bookCheckOut');
  if (ci.value && co.value) nights = Math.max(0, Math.ceil((new Date(co.value) - new Date(ci.value)) / (1000*60*60*24)));
  var sub = nights * selectedApt.pricePerNight;
  var extrasTotal = selectedExtras.reduce(function(s, e) { return s + e.price; }, 0);
  var total = sub + extrasTotal + selectedApt.cleaningFee;
  el.innerHTML = '<div style="display:flex;justify-content:space-between;font-size:0.875rem;margin-bottom:0.5rem"><span style="color:var(--muted)">$' + selectedApt.pricePerNight + ' x ' + nights + ' nights</span><span>$' + sub + '</span></div>' +
    (extrasTotal > 0 ? '<div style="display:flex;justify-content:space-between;font-size:0.875rem;margin-bottom:0.5rem"><span style="color:var(--muted)">Extras</span><span>$' + extrasTotal + '</span></div>' : '') +
    '<div style="display:flex;justify-content:space-between;font-size:0.875rem;margin-bottom:0.5rem"><span style="color:var(--muted)">Cleaning fee</span><span>$' + selectedApt.cleaningFee + '</span></div>' +
    '<div style="display:flex;justify-content:space-between;font-family:\'Playfair Display\',serif;font-size:1.25rem;color:var(--primary);border-top:1px solid var(--border);padding-top:0.75rem;margin-top:0.5rem"><span>Total</span><span>$' + total + '</span></div>';
}

function updatePaymentSummary() {
  var el = document.getElementById('paymentSummary');
  var ci = document.getElementById('bookCheckIn');
  var co = document.getElementById('bookCheckOut');
  var nights = 0;
  if (ci.value && co.value) nights = Math.max(0, Math.ceil((new Date(co.value) - new Date(ci.value)) / (1000*60*60*24)));
  var sub = nights * selectedApt.pricePerNight;
  var extrasTotal = selectedExtras.reduce(function(s, e) { return s + e.price; }, 0);
  var total = sub + extrasTotal + selectedApt.cleaningFee;
  var deposit = total * 0.3;
  document.getElementById('depositAmount').textContent = Math.round(deposit);
  el.innerHTML = '<div style="display:flex;justify-content:space-between;font-size:0.875rem;margin-bottom:0.5rem"><span style="color:var(--muted)">Subtotal (' + nights + ' nights)</span><span>$' + sub + '</span></div>' +
    (extrasTotal > 0 ? '<div style="display:flex;justify-content:space-between;font-size:0.875rem;margin-bottom:0.5rem"><span style="color:var(--muted)">Extras</span><span>$' + extrasTotal + '</span></div>' : '') +
    '<div style="display:flex;justify-content:space-between;font-size:0.875rem;margin-bottom:0.5rem"><span style="color:var(--muted)">Cleaning fee</span><span>$' + selectedApt.cleaningFee + '</span></div>' +
    '<div style="display:flex;justify-content:space-between;border-top:1px solid var(--border);padding-top:1rem;margin-top:0.5rem"><span style="font-weight:500">Total</span><span style="font-family:\'Playfair Display\',serif;font-size:1.25rem;color:var(--primary)">$' + total + '</span></div>' +
    '<div style="display:flex;justify-content:space-between;font-size:0.875rem;margin-top:0.5rem"><span style="color:var(--muted)">Deposit due now (30%)</span><span style="font-weight:500;color:var(--gold)">$' + Math.round(deposit) + '</span></div>';
}
</script>

<?php require 'partials/footer.php'; ?>
