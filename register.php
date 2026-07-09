<?php $page_title = 'Create Account | ZAURA Homes'; require 'partials/header.php'; ?>
<section class="auth-page" style="padding-top:6rem">
  <div class="auth-card">
    <div class="auth-header">
      <h1>Create Account</h1>
      <p>Join ZAURA Homes for a premium experience</p>
    </div>
    <form onsubmit="event.preventDefault();alert('Registration would be handled by Supabase.');">
      <div class="form-row"><div class="form-group"><label class="form-label">First Name</label><input class="form-input" placeholder="John"></div><div class="form-group"><label class="form-label">Last Name</label><input class="form-input" placeholder="Doe"></div></div>
      <div class="form-group"><label class="form-label">Email</label><input class="form-input" type="email" placeholder="john@example.com"></div>
      <div class="form-group"><label class="form-label">Phone</label><input class="form-input" placeholder="+255 XXX XXX XXX"></div>
      <div class="form-group"><label class="form-label">Password</label><div class="input-icon-wrap" style="position:relative"><input class="form-input" type="password" placeholder="Min. 8 characters" id="regPassword"><button type="button" class="password-toggle" style="position:absolute;right:1rem;top:50%;transform:translateY(-50%)" onclick="togglePW('regPassword',this)"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg></button></div></div>
      <div class="form-group"><label class="form-label">Confirm Password</label><input class="form-input" type="password" placeholder="Repeat your password"></div>
      <button class="btn btn-primary btn-lg btn-block">Create Account</button>
    </form>
    <div class="auth-footer">Already have an account? <a href="login.php">Sign in</a></div>
  </div>
</section>
<script>function togglePW(id,btn) { var inp = document.getElementById(id); if (inp.type === 'password') { inp.type = 'text'; btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>'; } else { inp.type = 'password'; btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>'; } }</script>
<?php require 'partials/footer.php'; ?>
