<?php 
  session_start();
  require_once 'auth.php';
  requireLogin();
  require_once 'header.php';

  $res = @file_get_contents('api/posts.json');
  $posts = json_decode($res, true)['posts'] ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ITP07 - Posts</title>
  <link rel="stylesheet" href="styles/main.css">
  <link rel="stylesheet" href="styles/posts.css">
</head>
<body>

  <div class="page-wrap">

    <div class="pg-header">
      <div>
        <h2>Posts</h2>
        <div class="subtitle">Live from DummyJSON API</div>
      </div>
      <span class="pill" id="teal"><?= count($posts) ?> posts</span>
    </div>

    <div class="search-wrap">
      <span class="ico">🔍</span>
      <input type="text" id="search" placeholder="Search posts...">
    </div>

    <?php if(empty($posts)): ?>
      <div class="empty-state">
        <div class="icon">📝</div>
        <p>Failed to load posts.</p>
      </div>

    <?php else: ?>
      <div class="grid-3" id="postGrid">
        <?php foreach($posts as $i => $p): 
          $tags = $p['tags'] ?? [];
          $tagsLower = implode(' ', array_map('strtolower', $tags));
          $likes = $p['reactions']['likes'] ?? ($p['reactions'] ?? 0);
          $dislikes = $p['reactions']['dislikes'] ?? 0;
        ?>
          <div
            class="post-card"
            data-title="<?= htmlspecialchars(strtolower($p['title'])) ?>"
            data-tags="<?= htmlspecialchars($tagsLower) ?>"
            style="animation-delay:<?= $i * 0.01 ?>s"
          >
            <div class="post-title"><?= htmlspecialchars($p['title']) ?></div>
            <p class="post-body"><?= htmlspecialchars($p['body']) ?></p>
            <div class="post-tags">
              <?php foreach($tags as $tag): ?>
                <span class="post-tag"><?= htmlspecialchars($tag) ?></span>
              <?php endforeach; ?>
            </div>
            <div class="post-reactions">
              <span class="post-reaction">👍 <?= is_array($likes) ? 0 : (int)$likes ?></span>
              <span class="post-reaction">👎 <?= (int)$dislikes ?></span>
              <span class="post-reaction">💬 <?= (int)($p['views'] ?? 0) ?> views</span>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif;?>
  </div>
  
  <script>
  function filterPosts() {
  const q = document.getElementById('search').value.toLowerCase();

  document.querySelectorAll('.post-card').forEach(c => {

    const matchQ =
      c.dataset.title.includes(q) ||
      c.dataset.tags.includes(q);

    c.style.display = matchQ ? '' : 'none';
    });
  }

  document.getElementById('search').addEventListener('input', filterPosts);

  function filterPosts() {
    const q   = document.getElementById('search').value.toLowerCase();
    const tag = document.querySelector('.filter-tab.active')?.dataset.tag ?? 'all';
    document.querySelectorAll('.post-card').forEach(c => {
      const matchQ   = c.dataset.title.includes(q);
      const matchTag = tag === 'all' || c.dataset.tags.includes(tag);
      c.style.display = (matchQ && matchTag) ? '' : 'none';
    });
  }
  </script>


</body>
</html>