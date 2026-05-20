<?php 
  // DONE
  session_start();
  require_once 'auth.php';
  requireLogin();
  require_once 'header.php';

  $res = @file_get_contents('api/products.json');
  $products = json_decode($res, true)['products'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ITP07 - Products</title>
  <link rel="stylesheet" href="styles/main.css">
  <link rel="stylesheet" href="styles/products.css">
</head>
<body>

  <div class="page-wrap">

      <div class="pg-header">
        <div>
          <h2>Products</h2>
          <div class="subtitle">Live from DummyJSON API</div>
        </div>
          <span class="pill pill-blue"><?= count($products) ?> items</span>
      </div>

    <!-- SEARCH -->
    <div class="search-wrap">
      <span class="ico">🔍</span>
      <input type="text" id="search" placeholder="Search by name or category...">
    </div>

    <!-- GRID -->
    <?php if(empty($products)): ?>
      <div class="empty-state">
        <div class="icon">📦</div>
        <p>Failed to load products</p>
      </div>
      
    <?php else: ?>
      <div class="grid-4" id="productGrid">
        <?php foreach ($products as $i => $p):
          $discount = $p['discountPercentage'] ?? 0;
          $rating = round($p['rating'] ?? 0, 1);
          $stars    = str_repeat('★', (int)round($rating)) . str_repeat('☆', 5 - (int)round($rating));
        ?>
          <div
            class="product-card"
            data-title="<?= htmlspecialchars(strtolower($p['title'])) ?>"
            data-cat="<?= htmlspecialchars(strtolower($p['category'] ?? '')) ?>"
            style="animation-delay: <?= $i * 0.012 ?>s"
            onclick="openProduct(<?= $i ?>)"
          >
            <div class="product-thumb">
              <img 
                src="<?= htmlspecialchars($p['thumbnail']) ?>" 
                alt="<?= htmlspecialchars($p['title']) ?>"
                onerror="this.src='https://placehold.co/200x200/f5f6fa/4f46e5?text=?'"
                loading="lazy"
              >
              <?php if($discount >= 10): ?>
                <div class="product-badge sale"><?= (int)$discount ?>% OFF</div>
              <?php endif; ?>
            </div>
            <div class="product-body">
              <div class="product-cat"><?= htmlspecialchars($p['category'] ?? '') ?></div>
              <div class="product-rating">
                <span><?= $stars ?></span>
                <span id="rating"><?= $rating ?></span>
              </div>
              <div class="product-title"><?= htmlspecialchars($p['title']) ?></div>
              <div class="product-footer">
                <span class="product-price">$<?= number_format($p['price'], 2) ?></span>
                <span class="product-stock">Stock: <?= (int)($p['stock'] ?? 0) ?></span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>

  <!-- MODAL -->
  <div class="modal-bg" id="modalBg" style="display:none" onclick="if(event.target===this)closeModal()">
    <div class="modal-box">
      <div class="modal-head">
        <h3 id="modalTitle">Product</h3>
        <button class="modal-close" onclick="closeModal()">✕</button>
      </div>
      <div class="modal-body" id="modalBody"></div>
    </div>
  </div>


  
  <script>
 
  const products = <?= json_encode($products) ?>;

  // SEARCH
  document.getElementById('search').addEventListener('input', filterGrid);

  function filterGrid() {
    const q      = document.getElementById('search').value.toLowerCase();
    const active = document.querySelector('.filter-tab.active')?.dataset.cat ?? 'all';
    document.querySelectorAll('.product-card').forEach(card => {
      const matchQ   = card.dataset.title.includes(q) || card.dataset.cat.includes(q);
      const matchCat = active === 'all' || card.dataset.cat === active;
      card.style.display = (matchQ && matchCat) ? '' : 'none';
    });
  }

  // DETAILS
  function openProduct(idx) {
    const p = products[idx];
    const discount = p.discountPercentage ?? 0;
    const rating   = p.rating ?? 0;
    const stars    = '★'.repeat(Math.round(rating)) + '☆'.repeat(5 - Math.round(rating));
    document.getElementById('modalTitle').textContent = p.title;
    document.getElementById('modalBody').innerHTML = `
      <img class="detail-img" src="${p.images?.[0] ?? p.thumbnail}" onerror="this.src='${p.thumbnail}'" alt="${p.title}">
      <div style="font-size:0.75rem;font-weight:700;color:var(--blue);text-transform:uppercase;letter-spacing:0.6px;margin-bottom:6px">${p.category ?? ''}</div>
      <div class="detail-price-row">
        <span class="detail-price">₱${parseFloat(p.price).toLocaleString('en-PH',{minimumFractionDigits:2})}</span>
        ${discount >= 1 ? `<span class="detail-discount">${Math.round(discount)}% OFF</span>` : ''}
      </div>
      <div style="font-size:0.85rem;color:var(--amber);margin-bottom:10px;font-weight:600">${stars} ${parseFloat(rating).toFixed(1)}</div>
      <p class="detail-description">${p.description ?? ''}</p>
      <div class="detail-meta-grid">
        <div class="detail-meta-item"><div class="lbl">Stock</div><div class="val">${p.stock ?? 'N/A'}</div></div>
        <div class="detail-meta-item"><div class="lbl">Brand</div><div class="val">${p.brand ?? 'N/A'}</div></div>
        <div class="detail-meta-item"><div class="lbl">SKU</div><div class="val">${p.sku ?? 'N/A'}</div></div>
        <div class="detail-meta-item"><div class="lbl">Warranty</div><div class="val">${p.warrantyInformation ?? 'N/A'}</div></div>
      </div>
    `;
    document.getElementById('modalBg').style.display = 'flex';
    document.body.style.overflow = 'hidden';
  }

  function closeModal() {
    document.getElementById('modalBg').style.display = 'none';
    document.body.style.overflow = '';
  }

  document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
  </script>
</body>
</html>