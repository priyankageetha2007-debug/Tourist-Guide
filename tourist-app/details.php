<?php
// details.php - Dedicated Destination Details Page
require_once __DIR__ . '/backend/includes/header.php';
require_once __DIR__ . '/backend/includes/sidebar.php';

$placeId = trim($_GET['id'] ?? 'meenakshi');
?>
<main class="content">
  <div class="page active" id="page-details">
    <a href="explore.php" class="back-btn" style="text-decoration:none; display:inline-block; margin-bottom:14px;">← Back to Explore</a>
    <div class="details-layout">
      <div class="details-main">
        <div class="hero-banner" id="details-hero"></div>
        <div class="details-title-row">
          <div>
            <h2 id="details-name">Loading destination...</h2>
            <p class="muted" id="details-location"></p>
          </div>
          <div class="details-actions">
            <span id="details-fav-btn" style="cursor:pointer; font-size:24px;" title="Toggle Favorite">♡</span>
            <span id="details-share-btn" style="cursor:pointer; font-size:20px;" title="Share link" onclick="navigator.clipboard.writeText(window.location.href); alert('Destination link copied to clipboard!');">⤴</span>
          </div>
        </div>
        <div class="rating" id="details-rating"></div>
        <div class="badge-row">
          <div class="badge">🕒 <span>Timings<br><b id="details-timing"></b></span></div>
          <div class="badge">🎟️ <span>Entry Fee<br><b id="details-fee"></b></span></div>
          <div class="badge">📅 <span>Best Time<br><b id="details-best"></b></span></div>
        </div>
        <h3>About</h3>
        <p id="details-about" class="about-text"></p>

        <div id="details-main-map" style="margin-top:20px;"></div>

        <hr style="margin:24px 0 16px 0; border:0; border-top:1px solid #e2e8f0;">
        <h3>User Reviews &amp; Ratings</h3>
        <div id="reviews-list-container" style="margin-top:12px; display:flex; flex-direction:column; gap:10px;"></div>

        <div class="review-form-box" style="margin-top:20px; background:#f8fafc; padding:18px; border-radius:12px; border:1px solid #e2e8f0;">
          <h4 style="margin-bottom:8px; font-size:15px;">Write a Review &amp; Rate this place</h4>
          <div class="star-rating-select" id="star-rating-select" style="font-size:24px; color:#cbd5e1; cursor:pointer; margin-bottom:10px; display:flex; align-items:center; gap:4px;">
            <span class="star-btn" data-star="1">★</span>
            <span class="star-btn" data-star="2">★</span>
            <span class="star-btn" data-star="3">★</span>
            <span class="star-btn" data-star="4">★</span>
            <span class="star-btn" data-star="5">★</span>
            <span id="selected-rating-text" style="font-size:13px; color:#64748b; margin-left:8px; font-weight:normal;">Select rating</span>
          </div>
          <textarea id="review-comment" placeholder="Share your experience about this destination..." style="width:100%; height:75px; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:13px; font-family:inherit; outline:none; resize:none;"></textarea>
          <button type="button" id="submit-review-btn" class="btn-primary" style="margin-top:10px; padding:9px 20px; font-size:13px;">Submit Review</button>
        </div>
      </div>
      <div class="details-side">
        <h3>Location Details</h3>
        <div id="details-map-container" style="margin-bottom:16px;">
          <a href="https://www.google.com/maps/search/?api=1&query=<?php echo urlencode($placeId); ?>" target="_blank" rel="noopener noreferrer" style="text-decoration:none; display:block;">
            <div class="map-placeholder" id="map-placeholder" style="cursor:pointer; background:#e0f2fe; border:1px dashed #0284c7; color:#0369a1; padding:16px; border-radius:12px; text-align:center; font-weight:600;">
              🗺️ Open in Google Maps ↗
            </div>
          </a>
        </div>
        <h3>Nearby Attractions</h3>
        <div class="nearby-list" id="details-nearby"></div>
      </div>
    </div>
  </div>
</main>

<script src="assets/js/data.js"></script>
<script src="assets/js/script.js"></script>
<script>
  window.addEventListener('DOMContentLoaded', () => {
    const id = "<?php echo addslashes($placeId); ?>";
    openDetails(id);
  });
</script>
</body>
</html>
