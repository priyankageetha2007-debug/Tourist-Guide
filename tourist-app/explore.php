<?php
// explore.php - Dedicated Explore Page
require_once __DIR__ . '/backend/includes/header.php';
require_once __DIR__ . '/backend/includes/sidebar.php';

$catFilter = trim($_GET['category'] ?? $_GET['cat'] ?? '');
$searchFilter = trim($_GET['search'] ?? '');
?>
<main class="content">
  <div class="page active" id="page-explore">
    <div class="page-header" style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
      <h2>Explore Destinations</h2>
      <div class="search-box">🔍 <input type="text" id="explore-search-input" placeholder="Search destinations..." value="<?php echo htmlspecialchars($searchFilter); ?>"></div>
    </div>

    <!-- Category Filter Bar -->
    <div class="category-row" style="margin-bottom:24px;">
      <a href="explore.php" class="cat-pill <?php echo empty($catFilter) ? 'active' : ''; ?>" style="text-decoration:none; color:inherit;">
        <span>🌟 All Places</span>
      </a>
      <a href="category.php?cat=Temples" class="cat-pill <?php echo (strtolower($catFilter) === 'temples') ? 'active' : ''; ?>" style="text-decoration:none; color:inherit;">
        🛕<span>Temples</span>
      </a>
      <a href="category.php?cat=Beaches" class="cat-pill <?php echo (strtolower($catFilter) === 'beaches') ? 'active' : ''; ?>" style="text-decoration:none; color:inherit;">
        🏖️<span>Beaches</span>
      </a>
      <a href="category.php?cat=Hill%20Stations" class="cat-pill <?php echo (strtolower($catFilter) === 'hill stations') ? 'active' : ''; ?>" style="text-decoration:none; color:inherit;">
        ⛰️<span>Hill Stations</span>
      </a>
      <a href="category.php?cat=Historical%20Places" class="cat-pill <?php echo (strtolower($catFilter) === 'historical places') ? 'active' : ''; ?>" style="text-decoration:none; color:inherit;">
        🏛️<span>Historical</span>
      </a>
      <a href="category.php?cat=Waterfalls" class="cat-pill <?php echo (strtolower($catFilter) === 'waterfalls') ? 'active' : ''; ?>" style="text-decoration:none; color:inherit;">
        🌊<span>Waterfalls</span>
      </a>
      <a href="category.php?cat=Parks" class="cat-pill <?php echo (strtolower($catFilter) === 'parks') ? 'active' : ''; ?>" style="text-decoration:none; color:inherit;">
        🌳<span>Parks</span>
      </a>
    </div>

    <div class="explore-grid" id="explore-grid"></div>
  </div>
</main>

<script src="assets/js/data.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
