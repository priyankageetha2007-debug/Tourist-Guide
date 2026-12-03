<?php
// favorites.php - Dedicated Favorites Page
require_once __DIR__ . '/backend/includes/header.php';
require_once __DIR__ . '/backend/includes/sidebar.php';
?>
<main class="content">
  <div class="page active" id="page-favorites">
    <h2>My Saved Favorites ❤️</h2>
    <p class="muted" style="margin-bottom:16px;">View your bookmarked tourist destinations and scenic travel routes saved in tourist_db.</p>

    <div class="tab-row">
      <button class="tab-btn active" data-tab="places">Places</button>
      <button class="tab-btn" data-tab="routes">Routes</button>
    </div>

    <div class="fav-grid" id="fav-places"></div>
    <div class="fav-grid" id="fav-routes" style="display:none"></div>
  </div>
</main>

<script src="assets/js/data.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
