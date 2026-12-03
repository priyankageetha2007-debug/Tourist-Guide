<?php
// index.php - Main Application Home Dashboard
session_start();
if (!isset($_SESSION['user']) || empty($_SESSION['user'])) {
    header('Location: splash.php');
    exit;
}
require_once __DIR__ . '/backend/includes/header.php';
require_once __DIR__ . '/backend/includes/sidebar.php';
?>
<main class="content">
  <!-- ---------- HOME PAGE ---------- -->
  <div class="page active" id="page-home">
    <div class="top-bar">
      <div class="search-box">🔍 <input type="text" id="home-search-input" placeholder="Search tourist places..."></div>
      <div class="top-icons">🔔 <a href="profile.php" class="avatar-mini" id="home-avatar" style="text-decoration:none; color:#fff;"><?php echo htmlspecialchars($userInitial); ?></a></div>
    </div>
    <h2 class="greeting" id="home-greeting">Hello, <?php echo htmlspecialchars($userName); ?>! 👋</h2>
    <p class="muted">Where do you want to explore today?</p>

    <!-- Quick Action Feature Links -->
    <div class="quick-actions">
      <a href="explore.php" class="qa-card qa-green" style="text-decoration:none;">📍<span>Nearby Attractions</span></a>
      <a href="translator.php" class="qa-card qa-purple" style="text-decoration:none;">🈯<span>Language Translator</span></a>
      <a href="assistant.php" class="qa-card qa-orange" style="text-decoration:none;">🤖<span>AI Travel Assistant</span></a>
      <a href="planner.php" class="qa-card qa-blue" style="text-decoration:none;">🗓️<span>Trip Planner</span></a>
      <a href="emergency.php" class="qa-card qa-red" style="text-decoration:none;">🚨<span>Emergency Contacts</span></a>
      <a href="transport.php" class="qa-card qa-teal" style="text-decoration:none;">🚌<span>Local Transport</span></a>
    </div>

    <!-- Category Pill Links -->
    <div class="section-header"><h3>Explore by Category</h3><a href="explore.php" class="view-all">View All</a></div>
    <div class="category-row">
      <a href="category.php?cat=Temples" class="cat-pill" style="text-decoration:none; color:inherit;">🛕<span>Temples</span></a>
      <a href="category.php?cat=Beaches" class="cat-pill" style="text-decoration:none; color:inherit;">🏖️<span>Beaches</span></a>
      <a href="category.php?cat=Hill%20Stations" class="cat-pill" style="text-decoration:none; color:inherit;">⛰️<span>Hill Stations</span></a>
      <a href="category.php?cat=Historical%20Places" class="cat-pill" style="text-decoration:none; color:inherit;">🏛️<span>Historical</span></a>
      <a href="category.php?cat=Waterfalls" class="cat-pill" style="text-decoration:none; color:inherit;">🌊<span>Waterfalls</span></a>
      <a href="category.php?cat=Parks" class="cat-pill" style="text-decoration:none; color:inherit;">🌳<span>Parks</span></a>
    </div>

    <!-- Dynamic Destination Grid -->
    <div class="section-header"><h3>Popular Destinations</h3><a href="explore.php" class="view-all">View All</a></div>
    <div class="place-grid" id="popular-places"></div>
  </div>
</main>

<script src="assets/js/data.js"></script>
<script src="assets/js/script.js"></script>
<script>
  // Dynamic navigation helper for destination cards
  function openDetails(id) {
    window.location.href = `details.php?id=${id}`;
  }
</script>
</body>
</html>
