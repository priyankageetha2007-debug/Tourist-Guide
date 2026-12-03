<?php
// backend/includes/sidebar.php - Shared Sidebar Navigation
$current = basename($_SERVER['PHP_SELF'], '.php');
?>
<aside class="sidebar">
  <div class="sidebar-logo">🌍 <span>TourGuide</span></div>
  <nav>
    <a href="index.php" class="nav-item <?php echo ($current === 'index' || $current === '') ? 'active' : ''; ?>">🏠 <span>Home</span></a>
    <a href="explore.php" class="nav-item <?php echo ($current === 'explore' || $current === 'category') ? 'active' : ''; ?>">🔎 <span>Explore</span></a>
    <a href="translator.php" class="nav-item <?php echo ($current === 'translator') ? 'active' : ''; ?>">🈯 <span>Translate</span></a>
    <a href="assistant.php" class="nav-item <?php echo ($current === 'assistant') ? 'active' : ''; ?>">🤖 <span>AI Assistant</span></a>
    <a href="planner.php" class="nav-item <?php echo ($current === 'planner') ? 'active' : ''; ?>">🗓️ <span>Trip Planner</span></a>
    <a href="favorites.php" class="nav-item <?php echo ($current === 'favorites') ? 'active' : ''; ?>">❤️ <span>Favorites</span></a>
    <a href="profile.php" class="nav-item <?php echo ($current === 'profile') ? 'active' : ''; ?>">👤 <span>Profile</span></a>
    <a href="settings.php" class="nav-item <?php echo ($current === 'settings') ? 'active' : ''; ?>">⚙️ <span>Settings</span></a>
    <?php if (isset($_SESSION['user']) && ($_SESSION['user']['role'] ?? '') === 'admin'): ?>
      <a href="admin.php" class="nav-item <?php echo ($current === 'admin') ? 'active' : ''; ?>">🛡️ <span>Admin Panel</span></a>
    <?php endif; ?>
  </nav>
  <button class="logout-side" id="logout-btn">🚪 Logout</button>
</aside>
