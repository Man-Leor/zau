<?php $page_title = 'Contact Us | ZAURA Homes'; require 'partials/header.php'; ?>
<section class="page-hero" style="background-image:url('assets/images/hero-contact.jpg')">
  <div class="page-hero-overlay"></div>
  <div class="page-hero-content"><h1>Contact Us</h1><p>We&rsquo;d love to hear from you</p></div>
</section>
<section class="container" style="padding:3rem 0">
  <div class="contact-grid">
    <div>
      <div class="booking-form-card" style="margin-top:0">
        <h2 style="font-family:'Playfair Display',serif;font-size:1.5rem;color:var(--primary);margin-bottom:0.5rem">Get in Touch</h2>
        <p style="color:var(--muted);margin-bottom:1.5rem">Our concierge team is available 24/7 to assist with bookings, inquiries, or special requests.</p>
        <form onsubmit="event.preventDefault();alert('Contact form submitted. We will get back to you shortly.');">
          <div class="form-row">
            <div class="form-group"><label class="form-label">First Name</label><input class="form-input" required></div>
            <div class="form-group"><label class="form-label">Last Name</label><input class="form-input" required></div>
          </div>
          <div class="form-group"><label class="form-label">Email</label><input class="form-input" type="email" required></div>
          <div class="form-group"><label class="form-label">Subject</label><select class="form-input"><option>General Inquiry</option><option>Booking Request</option><option>Corporate Travel</option><option>Event Inquiry</option><option>Feedback</option></select></div>
          <div class="form-group"><label class="form-label">Message</label><textarea class="form-input" rows="5" required></textarea></div>
          <button class="btn btn-primary btn-lg btn-block">Send Message</button>
        </form>
      </div>
    </div>
    <div>
      <div class="contact-card">
        <h3 style="font-family:'Playfair Display',serif;font-size:1.25rem;color:var(--primary);margin-bottom:1rem">Contact Information</h3>
        <div class="contact-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg><span>P.O. Box 1234, Dar es Salaam, Tanzania</span></div>
        <div class="contact-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg><span>concierge@zaurahomes.com</span></div>
        <div class="contact-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg><span>+255 712 345 678</span></div>
        <div class="contact-item"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="var(--gold)" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg><span>24/7 Concierge Support</span></div>
      </div>
      <div class="contact-card">
        <h3 style="font-family:'Playfair Display',serif;font-size:1.25rem;color:var(--primary);margin-bottom:1rem">Our Locations</h3>
        <p style="color:var(--muted);margin-bottom:1rem"><strong>Dar es Salaam</strong> — 4 luxury properties<br>Located in Masaki, Oyster Bay, and Msasani Peninsula</p>
        <p style="color:var(--muted);margin-bottom:1rem"><strong>Zanzibar</strong> — 2 luxury properties<br>Located in Stone Town and Nungwi Beach</p>
        <p style="color:var(--muted)"><strong>Arusha</strong> — Coming Soon<br>Launching Q4 2026</p>
      </div>
    </div>
  </div>
</section>
<?php require 'partials/footer.php'; ?>
