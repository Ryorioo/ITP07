<?php 
  $user = currentUser();
  $initial = strtoupper(substr($user['full_name'] ?: $user['username'], 0, 1));
  $current = basename($_SERVER['PHP_SELF']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="styles/main.css">
  <link rel="stylesheet" href="styles/header.css">
  <?php if ($current === 'dashboard.php'): ?>
    <link rel="stylesheet" href="styles/dashboard.css">
  <?php elseif ($current === 'products.php'): ?>
    <link rel="stylesheet" href="styles/products.css">
  <?php elseif ($current === 'users.php'): ?>
    <link rel="stylesheet" href="styles/users.css">
  <?php elseif ($current === 'posts.php'): ?>
    <link rel="stylesheet" href="styles/posts.css">
  <?php endif; ?>
</head>
<body>
  <nav class="navbar">
    <span class="navbar-brand">DummyJSON API</span>

    <div class="navbar-nav">
      <a href="dashboard.php" class="<?= $current==='dashboard.php'?'active':'' ?>">Dashboard</a>
      <a href="products.php"  class="<?= $current==='products.php' ?'active':'' ?>">Products</a>
      <a href="users.php"     class="<?= $current==='users.php'    ?'active':'' ?>">Users</a>
      <a href="posts.php"     class="<?= $current==='posts.php'    ?'active':'' ?>">Posts</a>
    </div>

    <div class="navbar-user" id="userMenu" onclick="toggleSettings(event)">
      <div class="avatar-sm"><?= htmlspecialchars($initial) ?></div>
      <?= htmlspecialchars($user['username']) ?>
      <span class="chevron">▼</span>

      <div class="settings-dropdown" id="settingsDropdown">
        <div class="settings-header">
          <div class="s-name"><?= htmlspecialchars($user['full_name'] ?: $user['username']) ?></div>
          <div class="s-role">@<?= htmlspecialchars($user['username']) ?></div>
        </div>
          <a href="logout.php" class="settings-item logout">
            <span class="s-icon">🚪</span> Logout
          </a>
        </div>
      </div>
    </div>
  </nav>  

  <script>
  function toggleSettings(e) {
    const menu = document.getElementById('userMenu');
    const dropdown = document.getElementById('settingsDropdown');
    menu.classList.toggle('open');
    dropdown.classList.toggle('open');
    e.stopPropagation();
  }
  document.addEventListener('click', function(e) {
    const menu = document.getElementById('userMenu');
    const dropdown = document.getElementById('settingsDropdown');
    if (!menu.contains(e.target)) {
      menu.classList.remove('open');
      dropdown.classList.remove('open');
    }
  });
  </script>


</body>
</html>