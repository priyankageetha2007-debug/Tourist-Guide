<?php
// admin.php - Secure Admin Dashboard
require_once __DIR__ . '/backend/includes/header.php';
require_once __DIR__ . '/backend/includes/sidebar.php';

// Access Control: Check if user is logged in as admin
if (!isset($_SESSION['user']) || ($_SESSION['user']['role'] ?? '') !== 'admin') {
    header("Location: login.html?admin_required=1");
    exit;
}

// Handle Destination Deletion / Add actions via admin POST
$actionMsg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    if ($action === 'delete_place') {
        $delId = trim($_POST['place_id'] ?? '');
        if ($delId) {
            $stmt = $pdo->prepare("DELETE FROM places WHERE id = ?");
            $stmt->execute([$delId]);
            $actionMsg = "Destination '$delId' deleted successfully.";
        }
    } elseif ($action === 'add_place') {
        $id = trim($_POST['id'] ?? '');
        $name = trim($_POST['name'] ?? '');
        $location = trim($_POST['location'] ?? '');
        $category = trim($_POST['category'] ?? 'Historical Places');
        $rating = floatval($_POST['rating'] ?? 4.5);
        $timing = trim($_POST['timing'] ?? '09:00 AM - 05:00 PM');
        $fee = trim($_POST['fee'] ?? 'Free');
        $best = trim($_POST['best'] ?? 'Oct - Mar');
        $about = trim($_POST['about'] ?? '');
        $img = trim($_POST['img'] ?? 'https://images.unsplash.com/photo-1544644181-1484b3fdfc62?w=800&q=80');

        if ($id && $name && $location) {
            $stmt = $pdo->prepare("INSERT INTO places (id, name, location, category, rating, reviews, timing, fee, best, about, img, nearby) VALUES (?, ?, ?, ?, ?, 0, ?, ?, ?, ?, ?, '[]') ON DUPLICATE KEY UPDATE name=VALUES(name), location=VALUES(location), category=VALUES(category), about=VALUES(about), fee=VALUES(fee), timing=VALUES(timing)");
            $stmt->execute([$id, $name, $location, $category, $rating, $timing, $fee, $best, $about, $img]);
            $actionMsg = "Destination '$name' saved successfully.";
        }
    }
}

// Fetch stats
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalPlaces = $pdo->query("SELECT COUNT(*) FROM places")->fetchColumn();
$totalReviews = $pdo->query("SELECT COUNT(*) FROM reviews")->fetchColumn();

// Fetch places list
$places = $pdo->query("SELECT * FROM places ORDER BY created_at DESC")->fetchAll();
?>

<main class="content">
  <div class="page active" id="page-admin">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
      <div>
        <h1 style="font-size:24px; font-weight:700; color:#0f172a;">🛡️ Admin Dashboard</h1>
        <p class="muted" style="font-size:14px;">Manage destinations, view system stats, and control platform content.</p>
      </div>
      <span style="background:#dbeafe; color:#1e40af; font-size:12px; font-weight:700; padding:6px 14px; border-radius:20px;">
        Role: Administrator
      </span>
    </div>

    <?php if (!empty($actionMsg)): ?>
      <div style="background:#dcfce7; color:#166534; padding:12px 16px; border-radius:8px; margin-bottom:20px; font-size:14px; border:1px solid #bbf7d0;">
        ✅ <?php echo htmlspecialchars($actionMsg); ?>
      </div>
    <?php endif; ?>

    <!-- System Stats Cards -->
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:16px; margin-bottom:28px;">
      <div style="background:#fff; border:1px solid #e2e8f0; padding:20px; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
        <div style="font-size:13px; color:#64748b; font-weight:600; text-transform:uppercase;">Total Registered Users</div>
        <div style="font-size:28px; font-weight:800; color:#0284c7; margin-top:6px;"><?php echo $totalUsers; ?></div>
      </div>
      <div style="background:#fff; border:1px solid #e2e8f0; padding:20px; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
        <div style="font-size:13px; color:#64748b; font-weight:600; text-transform:uppercase;">Total Active Destinations</div>
        <div style="font-size:28px; font-weight:800; color:#10b981; margin-top:6px;"><?php echo $totalPlaces; ?></div>
      </div>
      <div style="background:#fff; border:1px solid #e2e8f0; padding:20px; border-radius:12px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
        <div style="font-size:13px; color:#64748b; font-weight:600; text-transform:uppercase;">Total User Reviews</div>
        <div style="font-size:28px; font-weight:800; color:#f59e0b; margin-top:6px;"><?php echo $totalReviews; ?></div>
      </div>
    </div>

    <!-- Quick Add Destination Form -->
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px; margin-bottom:28px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
      <h3 style="font-size:16px; margin-bottom:14px; font-weight:700;">➕ Add / Update Tourist Destination</h3>
      <form method="POST" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:12px;">
        <input type="hidden" name="action" value="add_place">
        <div>
          <label style="font-size:12px; font-weight:600; color:#475569;">Destination ID (slug)</label>
          <input type="text" name="id" placeholder="e.g. ooty-rose-garden" required style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:6px; font-size:13px;">
        </div>
        <div>
          <label style="font-size:12px; font-weight:600; color:#475569;">Destination Name</label>
          <input type="text" name="name" placeholder="e.g. Ooty Rose Garden" required style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:6px; font-size:13px;">
        </div>
        <div>
          <label style="font-size:12px; font-weight:600; color:#475569;">Location / City</label>
          <input type="text" name="location" placeholder="e.g. Ooty, Tamil Nadu" required style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:6px; font-size:13px;">
        </div>
        <div>
          <label style="font-size:12px; font-weight:600; color:#475569;">Category</label>
          <select name="category" style="width:100%; padding:8px 12px; border:1px solid #cbd5e1; border-radius:6px; font-size:13px;">
            <option value="Historical Places">Historical Places</option>
            <option value="Temples">Temples</option>
            <option value="Waterfalls">Waterfalls</option>
            <option value="Beaches">Beaches</option>
            <option value="Hill Stations">Hill Stations</option>
            <option value="Parks">Parks</option>
            <option value="Food & Bazaars">Food & Bazaars</option>
          </select>
        </div>
        <div style="grid-column: 1 / -1;">
          <label style="font-size:12px; font-weight:600; color:#475569;">About Description</label>
          <textarea name="about" placeholder="Detailed description..." style="width:100%; height:60px; padding:8px 12px; border:1px solid #cbd5e1; border-radius:6px; font-size:13px; font-family:inherit;"></textarea>
        </div>
        <div style="grid-column: 1 / -1;">
          <button type="submit" class="btn-primary" style="padding:8px 24px; font-size:13px; cursor:pointer;">Save Destination</button>
        </div>
      </form>
    </div>

    <!-- Destinations Management Table -->
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px; box-shadow:0 1px 3px rgba(0,0,0,0.05);">
      <h3 style="font-size:16px; margin-bottom:14px; font-weight:700;">🏛️ Manage Existing Destinations</h3>
      <div style="overflow-x:auto;">
        <table style="width:100%; border-collapse:collapse; text-align:left; font-size:13px;">
          <thead>
            <tr style="background:#f8fafc; border-bottom:2px solid #e2e8f0; color:#475569;">
              <th style="padding:10px;">ID</th>
              <th style="padding:10px;">Name</th>
              <th style="padding:10px;">Location</th>
              <th style="padding:10px;">Category</th>
              <th style="padding:10px;">Rating</th>
              <th style="padding:10px; text-align:right;">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($places as $p): ?>
              <tr style="border-bottom:1px solid #f1f5f9;">
                <td style="padding:10px; font-family:monospace; color:#64748b;"><?php echo htmlspecialchars($p['id']); ?></td>
                <td style="padding:10px; font-weight:600; color:#0f172a;"><?php echo htmlspecialchars($p['name']); ?></td>
                <td style="padding:10px; color:#475569;"><?php echo htmlspecialchars($p['location']); ?></td>
                <td style="padding:10px;"><span style="background:#f1f5f9; color:#334155; padding:3px 8px; border-radius:12px; font-size:11px; font-weight:600;"><?php echo htmlspecialchars($p['category']); ?></span></td>
                <td style="padding:10px; font-weight:600; color:#f59e0b;">★ <?php echo htmlspecialchars($p['rating']); ?></td>
                <td style="padding:10px; text-align:right;">
                  <a href="details.php?id=<?php echo urlencode($p['id']); ?>" target="_blank" style="color:#0284c7; text-decoration:none; margin-right:12px; font-weight:600;">View</a>
                  <form method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this destination?');">
                    <input type="hidden" name="action" value="delete_place">
                    <input type="hidden" name="place_id" value="<?php echo htmlspecialchars($p['id']); ?>">
                    <button type="submit" style="background:none; border:none; color:#ef4444; cursor:pointer; font-weight:600; padding:0;">Delete</button>
                  </form>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>

  </div>
</main>
</body>
</html>
