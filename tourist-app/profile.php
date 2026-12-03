<?php
// profile.php - Dedicated User Profile Page
require_once __DIR__ . '/backend/includes/header.php';
require_once __DIR__ . '/backend/includes/sidebar.php';

$userPhone = $sessionUser['phone'] ?? '9876543210';
?>
<main class="content">
  <div class="page active" id="page-profile">
    <h2 style="margin-bottom:16px;">My Profile &amp; Account Settings 👤</h2>
    
    <div class="profile-header" style="background:#ffffff; padding:24px; border-radius:16px; box-shadow:var(--shadow); margin-bottom:24px;">
      <div class="avatar-big" id="profile-avatar"><?php echo htmlspecialchars($userInitial); ?></div>
      <div>
        <h2 id="profile-name"><?php echo htmlspecialchars($userName); ?></h2>
        <p class="muted" id="profile-email"><?php echo htmlspecialchars($userEmail); ?></p>
        <span style="display:inline-block; margin-top:6px; background:#dcfce7; color:#166534; padding:3px 10px; border-radius:12px; font-size:12px; font-weight:600;">Verified Tourist Account</span>
      </div>
    </div>

    <!-- Editable Profile Form -->
    <div style="background:#ffffff; padding:24px; border-radius:16px; box-shadow:var(--shadow); margin-bottom:24px;">
      <h3 style="color:#0f172a; margin-bottom:16px; font-size:17px;">✏️ Edit Personal Information &amp; Preferences</h3>
      
      <form id="profile-edit-form" style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:bold; color:#475569; margin-bottom:4px;">Full Name</label>
          <input type="text" id="edit-profile-name" value="<?php echo htmlspecialchars($userName); ?>" required style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:13px;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:bold; color:#475569; margin-bottom:4px;">Email Address</label>
          <input type="email" id="edit-profile-email" value="<?php echo htmlspecialchars($userEmail); ?>" required style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:13px;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:bold; color:#475569; margin-bottom:4px;">Phone Number</label>
          <input type="text" id="edit-profile-phone" value="<?php echo htmlspecialchars($userPhone); ?>" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:13px;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:bold; color:#475569; margin-bottom:4px;">Profession / Role</label>
          <input type="text" id="edit-profile-profession" value="<?php echo htmlspecialchars($sessionUser['profession'] ?? 'Traveler'); ?>" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:13px;">
        </div>

        <div style="grid-column:1/-1;">
          <label style="display:block; font-size:12px; font-weight:bold; color:#475569; margin-bottom:4px;">Application Language Preference</label>
          <select id="edit-profile-language" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:13px;">
            <option value="English">English</option>
            <option value="Tamil">Tamil (தமிழ்)</option>
            <option value="Hindi">Hindi (हिंदी)</option>
            <option value="Spanish">Spanish (Español)</option>
            <option value="French">French (Français)</option>
          </select>
        </div>

        <div style="grid-column:1/-1;">
          <button type="submit" class="btn-primary" style="padding:10px 24px; font-size:13px;">Save Changes to Database 💾</button>
        </div>
      </form>
    </div>

    <!-- Quick Support Modals Trigger List -->
    <div class="settings-list">
      <div class="settings-row" style="cursor:pointer;" onclick="document.getElementById('modal-support').style.display='flex';">❓ Help &amp; Support <span>›</span></div>
      <div class="settings-row" style="cursor:pointer;" onclick="document.getElementById('modal-privacy').style.display='flex';">🔒 Privacy Policy <span>›</span></div>
      <div class="settings-row" style="cursor:pointer;" onclick="document.getElementById('modal-about').style.display='flex';">ℹ️ About Application <span>›</span></div>
    </div>

    <button class="logout-btn-wide" id="logout-btn-2" style="margin-top:20px;">↩ Logout</button>
  </div>

  <!-- HELP & SUPPORT MODAL -->
  <div id="modal-support" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:#ffffff; width:90%; max-width:550px; padding:24px; border-radius:16px; max-height:85vh; overflow-y:auto;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
        <h3 style="color:#0f172a; margin:0;">❓ Help &amp; Support Center</h3>
        <button onclick="document.getElementById('modal-support').style.display='none';" style="background:none; border:none; font-size:20px; cursor:pointer;">✕</button>
      </div>

      <h4 style="font-size:14px; color:#2563eb; margin-bottom:8px;">Frequently Asked Questions (FAQ)</h4>
      <div style="font-size:13px; color:#475569; display:flex; flex-direction:column; gap:10px; margin-bottom:16px;">
        <div><b>Q: How does the custom translator work?</b><br>A: Type any custom sentence or use the Voice/Camera modes to translate live into Tamil, Hindi, Spanish, French, or Japanese.</div>
        <div><b>Q: How do I save favorite places?</b><br>A: Tap the ♡ heart icon on any destination card to add it to your Favorites page.</div>
        <div><b>Q: How do I book state transport tickets?</b><br>A: Visit the Local Transport page for direct booking links to IRCTC, TNSTC, and Metro Rail.</div>
      </div>

      <h4 style="font-size:14px; color:#059669; margin-bottom:8px;">Contact Support Team</h4>
      <form onsubmit="event.preventDefault(); alert('Your message has been sent to our 24/7 support team!'); document.getElementById('modal-support').style.display='none';">
        <textarea placeholder="Describe your query or issue..." required style="width:100%; height:70px; padding:8px; border-radius:8px; border:1px solid #cbd5e1; font-size:12px; margin-bottom:10px;"></textarea>
        <button type="submit" class="btn-primary" style="padding:8px 18px; font-size:12px;">Submit Support Query 📤</button>
      </form>
    </div>
  </div>

  <!-- PRIVACY POLICY MODAL -->
  <div id="modal-privacy" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:#ffffff; width:90%; max-width:550px; padding:24px; border-radius:16px; max-height:85vh; overflow-y:auto;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
        <h3 style="color:#0f172a; margin:0;">🔒 Privacy Policy</h3>
        <button onclick="document.getElementById('modal-privacy').style.display='none';" style="background:none; border:none; font-size:20px; cursor:pointer;">✕</button>
      </div>
      <p style="font-size:13px; color:#475569; line-height:1.6;">
        Your privacy is our utmost priority. The <b>Tourist Guide &amp; Local Language Translator</b> application collects user information strictly for profile management, authentication, saved favorites, and itinerary planning.<br><br>
        • All user passwords are encrypted using secure bcrypt hashing.<br>
        • Speech recognition audio and camera images are processed client-side in real-time and are never stored on external servers.<br>
        • We never share your contact details with third-party advertisers.
      </p>
    </div>
  </div>

  <!-- ABOUT APPLICATION MODAL -->
  <div id="modal-about" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); z-index:9999; justify-content:center; align-items:center;">
    <div style="background:#ffffff; width:90%; max-width:550px; padding:24px; border-radius:16px; max-height:85vh; overflow-y:auto;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
        <h3 style="color:#0f172a; margin:0;">ℹ️ About Application</h3>
        <button onclick="document.getElementById('modal-about').style.display='none';" style="background:none; border:none; font-size:20px; cursor:pointer;">✕</button>
      </div>
      <p style="font-size:13px; color:#475569; line-height:1.6;">
        <b>Tourist Guide &amp; Local Language Translator v2.0</b><br>
        A comprehensive web application designed to empower domestic and international travelers visiting Tamil Nadu and destinations across India.<br><br>
        <b>Core Tech Stack:</b> PHP PDO, MySQL (tourist_db), Web Speech API, Vanilla CSS, and MyMemory Translation API.
      </p>
    </div>
  </div>
</main>

<script src="assets/js/data.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
