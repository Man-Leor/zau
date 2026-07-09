<?php $page_title = 'Sign In | ZAURA Homes'; require 'partials/header.php'; ?>
<section class="auth-page" style="padding-top:6rem">
  <div class="auth-card">
    <div class="auth-header">
      <h1>Welcome Back</h1>
      <p>Sign in to your ZAURA Homes account</p>
    </div>
    <form onsubmit="event.preventDefault();alert('Authentication would be handled by Supabase.');">
      <div class="form-group">
        <label class="form-label">Email</label>
        <div class="input-icon-wrap">
          <svg class="icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
          <input class="form-input" type="email" placeholder="john@example.com" style="padding-left:2.75rem">
        </div>
      </div>
      <div class="form-group">
        <label class="form-label">Password</label>
        <div class="input-icon-wrap" style="position:relative">
          <svg class="icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          <input class="form-input" type="password" placeholder="Enter your password" style="padding-left:2.75rem" id="loginPassword">
          <button type="button" class="password-toggle" style="position:absolute;right:1rem;top:50%;transform:translateY(-50%)" onclick="togglePW('loginPassword',this)">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
      </div>
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:1.5rem;font-size:0.875rem">
        <label><input type="checkbox" style="margin-right:0.5rem">Remember me</label>
        <a href="#" style="color:var(--gold)">Forgot password?</a>
      </div>
      <button class="btn btn-primary btn-lg btn-block">Sign In</button>
    </form>
    <div class="auth-footer">Don&rsquo;t have an account? <a href="register.php">Create one</a></div>
  </div>
</section>
<script>function togglePW(id,btn) {
  var inp = document.getElementById(id);
  if (inp.type === 'password') { inp.type = 'text'; btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>'; }
  else { inp.type = 'password'; btn.innerHTML = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>'; }
}</script>
<?php require 'partials/footer.php'; ?>
