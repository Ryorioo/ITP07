<?php
  session_start();
  require_once 'auth.php';
  requireLogin();
  require_once 'header.php';

  $usersRes = @file_get_contents('api/users.json');
  $users = json_decode($usersRes, true)['users'] ?? [];

  $cartsRes = @file_get_contents('api/carts.json');
  $allCarts = json_decode($cartsRes, true)['carts'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ITP07 - Users</title>
  <link rel="stylesheet" href="styles/main.css">
  <link rel="stylesheet" href="styles/main.css">
</head>
<body>

  <div class="page-wrap">

    <div class="pg-header">
      <div>
        <h2>Users</h2>
        <div class="subtitle">Click "View Cart" to see a user's orders</div>
      </div>
      <div class="pill pill-purple"><?= count($users) ?></div>
    </div>

    <div class="search-wrap">
      <span class="ico">🔍</span>
      <input type="text" id="search" placeholder="Search by name or email...">
    </div>  

    <?php if(empty($users)): ?>
      <div class="empty-state">
        <div class="ico">👤</div>
        <p>Fialed to load users.</p>
      </div>

    <?php else: ?>
      <div class="grid-3" id="userGrid">
        <?php foreach($users as $i => $u):
          $fullName = htmlspecialchars($u['firstName'] . $u['lastName']);
          $initials = htmlspecialchars(substr($u['firstName'], 0, 1) . substr($u['lastName'], 0, 1));
        ?>  
          <div
            class="user-card"
            data-q="<?= strtolower($fullName . ' ' . htmlspecialchars($u['email'])) ?>"
            style="animation-delay:<?= $i * 0.012 ?>s"
          >
            <div class="user-top">
              <img 
                class="user-avatar"
                src="<?= htmlspecialchars($u['image'] ?? '') ?>" 
                alt="<?= $fullName ?>"
                onerror="this.src='https://placehold.co/52x52/ede9fe/7c3aed?text=<?= urlencode($initials) ?>'"
              >
              <div>
                <div class="user-name"><?= $fullName ?></div>
                <div class="user-handle">@<?= htmlspecialchars($u['username'] ?? '') ?></div>
              </div>
            </div>
            <div class="user=meta">
              <div class="user-meta-row">📧<?= htmlspecialchars($u['email']) ?></div>
              <div class="user-meta-row">🎂 Age <?= (int)$u['age'] ?></div>
              <div class="user-meta-row">📞 <?= htmlspecialchars($u['phone']) ?></div>
            </div>
            <button class="btn-cart" onclick="openCart(<?= (int)$u['id'] ?>, '<?= addslashes($fullName) ?>')">
              🛒 View Cart
            </button>
          </div>
        <?php endforeach;?>
      </div>
    <?php endif; ?>
  </div>

  <!-- MODAL -->
  <div class="modal-bg" id="modalBg" style="display:none" onclick="if(event.target===this)closeCart()">
    <div class="modal-box">
      <div class="modal-head">
        <h3 id="modalTitle">Cart</h3>
        <button class="modal-close" onclick="closeCart()">✕</button>
      </div>
      <div class="modal-body" id="modalBody"></div>
    </div>
  </div>

  <script>
  const carts = <?= json_encode($allCarts) ?>;
    
  function openCart(uid, name) {
    document.getElementById('modalTitle').textContent = name + "'s Cart";
    document.getElementById('modalBg').style.display = 'flex';
    document.body.style.overflow = 'hidden';

    const uc = carts.filter(c => parseInt(c.userId) === uid);
    const b  = document.getElementById('modalBody');

    if (!uc.length) {
      b.innerHTML = '<div class="no-cart">🛒 This user has no carts.</div>';
      return;
    }

    let h = '';
    uc.forEach(cart => {
      h += `
        <div style="margin-bottom:24px">
          <div class="kpi-row">
            <div class="kpi-box"><div class="kpi-val">#${cart.id}</div><div class="kpi-lbl">Cart ID</div></div>
            <div class="kpi-box"><div class="kpi-val">${cart.totalProducts}</div><div class="kpi-lbl">Items</div></div>
            <div class="kpi-box"><div class="kpi-val">$${parseFloat(cart.total).toFixed(2)}</div><div class="kpi-lbl">Total</div></div>
          </div>
          <div class="cart-section-title">Products</div>
          <div class="cart-items">
      `;
      (cart.products || []).forEach(item => {
        h += `
          <div class="cart-item">
            <span class="cart-item-name">${item.title}</span>
            <div class="cart-item-right">
              <span class="qty-badge">×${item.quantity}</span>
              <span class="cart-item-price">$${parseFloat(item.total).toFixed(2)}</span>
            </div>
          </div>
        `;
      });
      h += '</div></div>';
    });
    b.innerHTML = h;
  }

  function closeCart() {
    document.getElementById('modalBg').style.display = 'none';
    document.body.style.overflow = '';
  }

  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeCart(); });

  document.getElementById('search').addEventListener('input', function () {
    const q = this.value.toLowerCase();
    document.querySelectorAll('.user-card').forEach(c => {
      c.style.display = c.dataset.q.includes(q) ? '' : 'none';
    });
  });

  </script>

</body>
</html>