<?php $page_title = 'Admin Dashboard | ZAURA Homes'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $page_title ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="admin-layout">
  <aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar-header" style="display:flex;align-items:center;justify-content:space-between">
      <span style="font-family:'Playfair Display',serif;font-size:1.25rem;color:var(--primary)">ZAURA</span>
      <button onclick="document.getElementById('adminSidebar').classList.remove('open')" class="hide-desktop" style="background:none;border:none;font-size:1.5rem;cursor:pointer">&times;</button>
    </div>
    <nav class="admin-nav">
      <?php
      $items = [
        ['id'=>'overview','label'=>'Overview','icon'=>'grid'],
        ['id'=>'bookings','label'=>'Bookings','icon'=>'calendar'],
        ['id'=>'guests','label'=>'Guests','icon'=>'users'],
        ['id'=>'apartments','label'=>'Apartments','icon'=>'home'],
        ['id'=>'coupons','label'=>'Coupons','icon'=>'tag'],
        ['id'=>'analytics','label'=>'Analytics','icon'=>'bar-chart'],
        ['id'=>'revenue','label'=>'Revenue','icon'=>'trending-up'],
        ['id'=>'invoices','label'=>'Invoices','icon'=>'file-text'],
        ['id'=>'settings','label'=>'Settings','icon'=>'settings'],
      ];
      foreach ($items as $i): ?>
        <button class="admin-nav-item <?= $i['id'] === 'overview' ? 'active' : '' ?>" onclick="document.querySelectorAll('.admin-nav-item').forEach(function(e){e.classList.remove('active')});this.classList.add('active');document.querySelectorAll('.admin-panel').forEach(function(p){p.style.display='none'});document.getElementById('panel-<?= $i['id'] ?>').style.display='block'">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <?php if ($i['icon'] === 'grid'): ?><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/>
            <?php elseif ($i['icon'] === 'calendar'): ?><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>
            <?php elseif ($i['icon'] === 'users'): ?><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
            <?php elseif ($i['icon'] === 'home'): ?><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
            <?php elseif ($i['icon'] === 'tag'): ?><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/>
            <?php elseif ($i['icon'] === 'bar-chart'): ?><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/>
            <?php elseif ($i['icon'] === 'trending-up'): ?><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>
            <?php elseif ($i['icon'] === 'file-text'): ?><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/>
            <?php elseif ($i['icon'] === 'settings'): ?><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06A1.65 1.65 0 0 0 4.68 15a1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06A1.65 1.65 0 0 0 9 4.68a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/>
            <?php endif; ?>
          </svg>
          <?= $i['label'] ?>
        </button>
      <?php endforeach; ?>
    </nav>
  </aside>
  <main class="admin-main">
    <header class="admin-header">
      <button class="admin-menu-btn hide-desktop" onclick="document.getElementById('adminSidebar').classList.add('open')" style="background:none;border:none;cursor:pointer">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
      </button>
      <h1 id="panelTitle">Overview</h1>
      <div style="display:flex;align-items:center;gap:1rem">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="color:var(--muted)"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        <div style="width:32px;height:32px;border-radius:999px;background:var(--primary);color:var(--white);display:flex;align-items:center;justify-content:center;font-size:0.875rem;font-weight:500">A</div>
      </div>
    </header>
    <div class="admin-content">
      <div class="admin-panel" id="panel-overview">
        <div class="stats-cards">
          <?php $stats = [['Total Revenue','$48,250','+12.5%',true],['Active Bookings','18','+3',true],['Total Guests','142','+22%',true],['Occupancy Rate','78%','+5%',true]];
          foreach ($stats as $s): ?>
            <div style="background:var(--white);border:1px solid var(--border);border-radius:var(--radius-lg);padding:1.5rem">
              <p style="font-size:0.875rem;color:var(--muted)"><?= $s[0] ?></p>
              <p style="font-family:'Playfair Display',serif;font-size:2rem;color:var(--primary);margin-top:0.5rem"><?= $s[1] ?></p>
              <p style="font-size:0.875rem;color:<?= $s[3] ? '#16A34A' : '#DC2626' ?>;margin-top:0.25rem"><?= $s[2] ?></p>
            </div>
          <?php endforeach; ?>
        </div>
        <div style="background:var(--white);border:1px solid var(--border);border-radius:var(--radius-lg);margin-top:2rem">
          <div style="padding:1.5rem;border-bottom:1px solid var(--border)"><h2 style="font-family:'Playfair Display',serif;font-size:1.25rem;color:var(--primary)">Recent Bookings</h2></div>
          <div class="admin-table-wrap">
            <table class="admin-table">
              <thead><tr><th>Guest</th><th>Apartment</th><th>Check In</th><th>Check Out</th><th>Amount</th><th>Status</th></tr></thead>
              <tbody>
                <?php $bookings = [['Sarah Mitchell','Bahari Suite','Jul 15','Jul 20','$2,250','Confirmed'],['James Chen','Forodhani House','Jul 18','Jul 22','$1,520','Pending'],['Olivia Williams','Maji Residence','Jul 20','Jul 25','$2,600','Confirmed'],['Michael Okafor','Jua House','Jul 22','Jul 28','$2,520','Confirmed'],['Priya Sharma','Peponi Villa','Jul 25','Jul 30','$3,250','Pending']];
                foreach ($bookings as $b): ?>
                  <tr><td style="font-size:0.9375rem"><?= $b[0] ?></td><td style="color:var(--muted)"><?= $b[1] ?></td><td><?= $b[2] ?></td><td><?= $b[3] ?></td><td style="font-family:'Playfair Display',serif;color:var(--primary)"><?= $b[4] ?></td><td><span class="badge <?= $b[5] === 'Confirmed' ? 'badge-success' : 'badge-warning' ?>"><?= $b[5] ?></span></td></tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
      <?php foreach (['bookings','guests','apartments','coupons','analytics','revenue','invoices','settings'] as $p): ?>
        <div class="admin-panel" id="panel-<?= $p ?>" style="display:none">
          <div style="background:var(--white);border:1px solid var(--border);border-radius:var(--radius-lg);padding:3rem;text-align:center">
            <p style="color:var(--muted);font-size:1.125rem"><?= ucfirst($p) ?> management panel would be rendered here with full CRUD functionality.</p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </main>
</div>
<script>document.querySelectorAll('.admin-nav-item').forEach(function(n){n.addEventListener('click',function(){document.getElementById('panelTitle').textContent=this.textContent.trim()})})</script>
</body>
</html>
