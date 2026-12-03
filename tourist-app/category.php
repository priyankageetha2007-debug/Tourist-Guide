<?php
// category.php - Dedicated Category View Page
require_once __DIR__ . '/backend/includes/header.php';
require_once __DIR__ . '/backend/includes/sidebar.php';

$catName = trim($_GET['cat'] ?? $_GET['category'] ?? 'Temples');
?>
<main class="content">
  <div class="page active" id="page-category">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
      <h2>Category: <?php echo htmlspecialchars($catName); ?></h2>
      <a href="explore.php" class="back-btn" style="text-decoration:none;">← Back to Explore</a>
    </div>

    <!-- Category Filter Bar -->
    <div class="category-row" style="margin-bottom:24px;">
      <a href="explore.php" class="cat-pill" style="text-decoration:none; color:inherit;">
        <span>🌟 All Places</span>
      </a>
      <a href="category.php?cat=Temples" class="cat-pill <?php echo (strtolower($catName) === 'temples') ? 'active' : ''; ?>" style="text-decoration:none; color:inherit;">
        🛕<span>Temples</span>
      </a>
      <a href="category.php?cat=Beaches" class="cat-pill <?php echo (strtolower($catName) === 'beaches') ? 'active' : ''; ?>" style="text-decoration:none; color:inherit;">
        🏖️<span>Beaches</span>
      </a>
      <a href="category.php?cat=Hill%20Stations" class="cat-pill <?php echo (strtolower($catName) === 'hill stations') ? 'active' : ''; ?>" style="text-decoration:none; color:inherit;">
        ⛰️<span>Hill Stations</span>
      </a>
      <a href="category.php?cat=Historical%20Places" class="cat-pill <?php echo (strtolower($catName) === 'historical places') ? 'active' : ''; ?>" style="text-decoration:none; color:inherit;">
        🏛️<span>Historical</span>
      </a>
      <a href="category.php?cat=Waterfalls" class="cat-pill <?php echo (strtolower($catName) === 'waterfalls') ? 'active' : ''; ?>" style="text-decoration:none; color:inherit;">
        🌊<span>Waterfalls</span>
      </a>
      <a href="category.php?cat=Parks" class="cat-pill <?php echo (strtolower($catName) === 'parks') ? 'active' : ''; ?>" style="text-decoration:none; color:inherit;">
        🌳<span>Parks</span>
      </a>
    </div>

    <div class="place-grid" id="category-places-grid"></div>
  </div>
</main>

<script src="assets/js/data.js"></script>
<script src="assets/js/script.js"></script>
<script>
  window.addEventListener('DOMContentLoaded', () => {
    const cat = "<?php echo addslashes($catName); ?>";
    const filtered = ALL_PLACES.filter(p => p.category.toLowerCase() === cat.toLowerCase());
    const grid = document.getElementById('category-places-grid');
    if (grid) {
      if (filtered.length === 0) {
        grid.innerHTML = `<p style="grid-column:1/-1; padding:30px; text-align:center; color:#64748b;">No destinations found under "${cat}". Explore all destinations in <a href="explore.php">Explore Page</a>.</p>`;
      } else {
        grid.innerHTML = filtered.map(p => placeCardHTML(p)).join('');
        grid.querySelectorAll('.place-card').forEach(card => {
          card.addEventListener('click', () => {
            window.location.href = `details.php?id=${card.dataset.id}`;
          });
        });
      }
    }
  });
</script>
</body>
</html>
