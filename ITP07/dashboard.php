<?php
  // DONE
  session_start();
  require_once 'auth.php';
  requireLogin();
  $user = currentUser();
  require_once 'header.php';

  $prodRes = @file_get_contents('api/products.json');
  $usersRes = @file_get_contents('api/users.json');
  $postsRes = @file_get_contents('api/posts.json');
  $cartsRes = @file_get_contents('api/carts.json');
  $totalProducts = json_decode($prodRes, true)['total'] ?? '0';
  $totalUsers = json_decode($usersRes, true)['total'] ?? '0';
  $totalPosts = json_decode($postsRes, true)['total'] ?? '0';
  $totalCarts = json_decode($cartsRes, true)['total'] ?? '0';
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ITP07 - Dashboard</title>
  <link rel="stylesheet" href="styles/main.css">
  <link rel="stylesheet" href="styles/dashboard.css">
</head>
<body>

  <div class="page-wrap">
    
      <div class="welcome-banner">
        <div id="welcome-banner-inner">
          <div id="dashboard-txt">DASHBOARD</div>
          <h2>Hello, <?= htmlspecialchars($user['full_name'] ?: $user['username'])?></h2>
          <p>Logged in as <strong><?= htmlspecialchars($user['username']) ?></strong> . What would you like to explore?</p>
        </div>
        <div class="welcome-time" id="timeBox">
          <div class="time-val" id="timeTxt"></div>
          <div class="time-date" id="dateTxt"></div>
        </div>
      </div>

    <!-- TOTAL -->
    <div class="dash-stats">
      <div class="stat-card products">
        <div class="stat-val blue"><?= $totalProducts ?></div>
        <div class="stat-lbl">Total Products</div>
      </div>
      <div class="stat-card users">
        <div class="stat-val purple"><?= $totalUsers ?></div>
        <div class="stat-lbl">Total Users</div>
      </div>
      <div class="stat-card carts">
        <div class="stat-val teal"><?= $totalCarts ?></div>
        <div class="stat-lbl">Total Carts</div>
      </div>
      <div class="stat-card posts">
        <div class="stat-val pink"><?= $totalPosts ?></div>
        <div class="stat-lbl">Total Posts</div>
      </div>
    </div>
    
    <!-- NAV CARDS -->
    <div class="quick-nav">QUICK NAVIGATION</div>
    <div class="dash-cards">
      <a href="products.php" class="dash-card">
        <div class="dash-card-icon blue">🛍️</div>
        <div>
          <div class="dash-card-label">Products</div>
          <div class="dash-card-desc">Browse <?= $totalProducts ?> items</div>
        </div>
        <span class="dash-card-arrow">›</span>
      </a>
      <a href="users.php" class="dash-card">
        <div class="dash-card-icon purple">👥</div>
        <div>
          <div class="dash-card-label">Users</div>
          <div class="dash-card-desc">View <?= $totalUsers ?> profiles</div>
        </div>
        <span class="dash-card-arrow">›</span>
      </a>
      <a href="users.php" class="dash-card">
        <div class="dash-card-icon teal">🛒</div>
        <div>
          <div class="dash-card-label">Carts</div>
          <div class="dash-card-desc">View user orders</div>
        </div>
        <span class="dash-card-arrow">›</span>
      </a>
      <a href="posts.php" class="dash-card">
        <div class="dash-card-icon pink">📝</div>
        <div>
          <div class="dash-card-label">Posts</div>
          <div class="dash-card-desc">Read <?= $totalPosts ?> posts</div>
        </div>
        <span class="dash-card-arrow">›</span>
      </a>
    </div>
  </div>

<script>
  function tick() {
    const now = new Date();
    const h = String(now.getHours()).padStart(2,'0');
    const m = String(now.getMinutes()).padStart(2,'0');
    const s = String(now.getSeconds()).padStart(2,'0');
    document.getElementById('timeTxt').textContent = `${h}:${m}:${s}`;
    document.getElementById('dateTxt').textContent = now.toLocaleDateString('en-US',{weekday:'short',month:'short',day:'numeric'});
  }
  tick(); setInterval(tick, 1000);
</script>

</body>
</html>