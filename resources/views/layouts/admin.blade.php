<!doctype html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Dashboard · Music Unltamed</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="assets/styles.css" rel="stylesheet">
</head>
<body>
<div class="mu-sidebar" id="mu-sidebar-mount"></div>
<div class="mu-main">
  <div class="mu-topbar">
    <div class="d-flex align-items-center gap-3">
      <button id="mu-menu-toggle" class="btn btn-sm d-md-none" style="border:1px solid #ddd6ec">☰</button>
      <h1>Dashboard</h1>
    </div>
    <div class="mu-user"><img src="https://api.dicebear.com/7.x/avataaars/svg?seed=BurnaBoy" alt=""> Burna Boy</div>
  </div>

  <div class="mu-content">
    <h2 class="fw-bold" style="color:var(--purple-900)">Welcome back, Burna Boy 👋</h2>
    <p class="text-muted mb-4">Here's what's happening with your music this week.</p>

    <div class="row g-3 mb-4">
      <div class="col-6 col-lg-3"><div class="mu-card mu-stat"><div class="mu-stat-value">2.4M</div><div class="mu-stat-label">Total Streams</div></div></div>
      <div class="col-6 col-lg-3"><div class="mu-card mu-stat"><div class="mu-stat-value">184K</div><div class="mu-stat-label">Monthly Listeners</div></div></div>
      <div class="col-6 col-lg-3"><div class="mu-card mu-stat"><div class="mu-stat-value">2</div><div class="mu-stat-label">Active Campaigns</div></div></div>
      <div class="col-6 col-lg-3"><div class="mu-card mu-stat"><div class="mu-stat-value">1,204</div><div class="mu-stat-label">EPK Profile Views</div></div></div>
    </div>

    <div class="row g-3 mb-4">
      <div class="col-md-4">
        <div class="mu-card h-100">
          <div class="mb-2">🎵</div>
          <div class="mu-action-title">Upload New Track</div>
          <div class="mu-action-desc mb-2">Distribute to 150+ platforms worldwide.</div>
          <a href="upload-music.html" class="mu-link-orange">Upload Music →</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mu-card h-100">
          <div class="mb-2">✨</div>
          <div class="mu-action-title">Build Your AI EPK</div>
          <div class="mu-action-desc mb-2">Generate a professional press kit in minutes.</div>
          <a href="epk-builder.html" class="mu-link-orange">Continue Building →</a>
        </div>
      </div>
      <div class="col-md-4">
        <div class="mu-panel-dark h-100">
          <div class="mb-2">📣</div>
          <div class="fw-bold mb-1">Start a Promotion</div>
          <div class="mb-2" style="font-size:.85rem;opacity:.8">Get your next release in front of new fans.</div>
          <a href="#" class="mu-link-orange">Browse Services →</a>
        </div>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-lg-7">
        <div class="mu-card">
          <div class="fw-bold mb-3" style="color:var(--purple-900)">Recent Releases</div>
          <table class="mu-table">
            <thead><tr><th>Track</th><th>Release Date</th><th>Streams</th><th>Status</th></tr></thead>
            <tbody>
              <tr><td>Last Last</td><td>Jul 2026</td><td>842,100</td><td><span class="badge-live">Live</span></td></tr>
              <tr><td>City Boys</td><td>Jun 2026</td><td>601,300</td><td><span class="badge-live">Live</span></td></tr>
              <tr><td>Sittin' On Top of the World</td><td>May 2026</td><td>410,900</td><td><span class="badge-live">Live</span></td></tr>
            </tbody>
          </table>
        </div>
      </div>
      <div class="col-lg-5">
        <div class="mu-card mb-3">
          <div class="fw-bold mb-1" style="color:var(--purple-900)">Your EPK</div>
          <div class="text-muted mb-2" style="font-size:.85rem">80% complete — add booking info to finish.</div>
          <div class="progress progress-thin mb-3"><div class="progress-bar" style="width:80%"></div></div>
          <a href="epk-builder.html" class="btn btn-mu-primary w-100">Edit EPK</a>
        </div>
        <div class="mu-card">
          <div class="fw-bold mb-2" style="color:var(--purple-900)">Recent Activity</div>
          <ul class="mb-0" style="font-size:.87rem;color:var(--text-muted);padding-left:18px">
            <li class="mb-1">"Last Last" added to Afrobeats Now playlist</li>
            <li class="mb-1">Promotion campaign started for "City Boys"</li>
            <li>Your EPK was viewed 32 times this week</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>var MU_ACTIVE='dashboard.html';</script>
<script src="assets/app.js"></script>
</body>
</html>
