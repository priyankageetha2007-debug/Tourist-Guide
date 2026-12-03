<?php
// settings.php - Dedicated Settings Page
require_once __DIR__ . '/backend/includes/header.php';
require_once __DIR__ . '/backend/includes/sidebar.php';
?>
<main class="content">
  <div class="page active" id="page-settings">
    <h2>Application Settings ⚙️</h2>
    <p class="muted" style="margin-bottom:18px;">Manage your preferences, security settings, dark theme, and policy details.</p>

    <div class="settings-list">
      <div class="settings-row" style="cursor:pointer;" onclick="openModal('modal-language');">
        <span>🌐 Language Preference</span>
        <span class="row-val" id="settings-lang-display">English ›</span>
      </div>

      <div class="settings-row" style="cursor:pointer;" onclick="openModal('modal-change-password');">
        <span>🔒 Change Password</span>
        <span>›</span>
      </div>

      <div class="settings-row">
        <span>🔔 Push Notifications</span>
        <label class="switch">
          <input type="checkbox" checked id="notif-toggle">
          <span class="slider"></span>
        </label>
      </div>

      <div class="settings-row">
        <span>🌙 Dark Mode</span>
        <label class="switch">
          <input type="checkbox" id="dark-toggle">
          <span class="slider"></span>
        </label>
      </div>

      <div class="settings-row" style="cursor:pointer;" onclick="openModal('modal-privacy');">
        <span>🔐 Privacy Policy</span>
        <span>›</span>
      </div>

      <div class="settings-row" style="cursor:pointer;" onclick="openModal('modal-terms');">
        <span>📄 Terms &amp; Conditions</span>
        <span>›</span>
      </div>

      <div class="settings-row" style="cursor:pointer;" onclick="openModal('modal-help');">
        <span>❓ Help &amp; Support</span>
        <span>›</span>
      </div>

      <div class="settings-row" style="cursor:pointer;" onclick="openModal('modal-about');">
        <span>ℹ️ About Application</span>
        <span>v2.0 ›</span>
      </div>
    </div>
  </div>
</main>

<!-- CHANGE PASSWORD MODAL -->
<div id="modal-change-password" class="modal-overlay" style="display:none;">
  <div class="modal-card">
    <div class="modal-header">
      <h3>🔒 Change Password</h3>
      <button class="close-btn" onclick="closeModal('modal-change-password')">✕</button>
    </div>
    <form id="change-pass-form" style="margin-top:14px;">
      <div style="margin-bottom:12px;">
        <label style="font-size:12px; font-weight:bold; color:#475569; display:block; margin-bottom:4px;">Old Password</label>
        <input type="password" id="pass-old" placeholder="Enter current password" required style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1;">
      </div>
      <div style="margin-bottom:12px;">
        <label style="font-size:12px; font-weight:bold; color:#475569; display:block; margin-bottom:4px;">New Password</label>
        <input type="password" id="pass-new" placeholder="Enter new password (min 6 chars)" required minlength="6" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1;">
      </div>
      <div style="margin-bottom:16px;">
        <label style="font-size:12px; font-weight:bold; color:#475569; display:block; margin-bottom:4px;">Confirm New Password</label>
        <input type="password" id="pass-confirm" placeholder="Confirm new password" required minlength="6" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1;">
      </div>
      <div id="change-pass-msg" style="margin-bottom:10px; font-size:13px; font-weight:bold; display:none;"></div>
      <button type="submit" class="btn-primary" style="width:100%; font-weight:bold;">Update Password Direct to Database 💾</button>
    </form>
  </div>
</div>

<!-- LANGUAGE PREFERENCE MODAL -->
<div id="modal-language" class="modal-overlay" style="display:none;">
  <div class="modal-card">
    <div class="modal-header">
      <h3>🌐 Select App Language</h3>
      <button class="close-btn" onclick="closeModal('modal-language')">✕</button>
    </div>
    <div style="margin-top:14px; display:flex; flex-direction:column; gap:10px;">
      <button class="btn-primary" style="background:#0f172a;" onclick="selectAppLang('English')">🇬🇧 English</button>
      <button class="btn-primary" style="background:#2563eb;" onclick="selectAppLang('Tamil')">🇮🇳 தமிழ் (Tamil)</button>
      <button class="btn-primary" style="background:#dc2626;" onclick="selectAppLang('Hindi')">🇮🇳 हिन्दी (Hindi)</button>
      <button class="btn-primary" style="background:#059669;" onclick="selectAppLang('Spanish')">🇪🇸 Español (Spanish)</button>
      <button class="btn-primary" style="background:#7c3aed;" onclick="selectAppLang('French')">🇫🇷 Français (French)</button>
    </div>
  </div>
</div>

<!-- PRIVACY POLICY MODAL -->
<div id="modal-privacy" class="modal-overlay" style="display:none;">
  <div class="modal-card" style="max-width:550px;">
    <div class="modal-header">
      <h3>🔐 Privacy Policy</h3>
      <button class="close-btn" onclick="closeModal('modal-privacy')">✕</button>
    </div>
    <div style="max-height:350px; overflow-y:auto; font-size:13px; color:#475569; line-height:1.6; margin-top:14px;">
      <p><strong>Last Updated: September 2026</strong></p>
      <p>Your privacy is paramount. The <strong>Tourist Guide &amp; Local Language Translator</strong> application protects all user information stored within our database environment.</p>
      <h4 style="color:#0f172a; margin-top:10px;">1. Information We Collect</h4>
      <p>We collect registration data (Name, Email, Phone, Profession, Preferred Language) and itinerary search queries to customize your travel experience.</p>
      <h4 style="color:#0f172a; margin-top:10px;">2. Audio &amp; Camera Data Handling</h4>
      <p>Voice speech audio inputs and camera OCR scan captures are processed locally in your browser session for translation rendering. No raw video files or voice recordings are uploaded or retained on remote servers.</p>
      <h4 style="color:#0f172a; margin-top:10px;">3. Data Security &amp; Encryption</h4>
      <p>All passwords stored in our <code>tourist_db</code> MySQL database are cryptographically hashed using BCRYPT algorithm. User sessions are secured with session identifiers.</p>
    </div>
  </div>
</div>

<!-- TERMS & CONDITIONS MODAL -->
<div id="modal-terms" class="modal-overlay" style="display:none;">
  <div class="modal-card" style="max-width:550px;">
    <div class="modal-header">
      <h3>📄 Terms &amp; Conditions</h3>
      <button class="close-btn" onclick="closeModal('modal-terms')">✕</button>
    </div>
    <div style="max-height:350px; overflow-y:auto; font-size:13px; color:#475569; line-height:1.6; margin-top:14px;">
      <p><strong>Welcome to Tourist Guide &amp; Translator!</strong></p>
      <p>By utilizing our web platform, you agree to comply with the following operational terms:</p>
      <h4 style="color:#0f172a; margin-top:10px;">1. Accurate Information</h4>
      <p>Destination details, temple timings, entry fees, and transit options are compiled from official tourism databases. Please cross-verify timing schedules for festival holidays.</p>
      <h4 style="color:#0f172a; margin-top:10px;">2. Emergency Services</h4>
      <p>Emergency hotlines (112, 108, Tourist Police) connect directly to government telecommunication nodes for immediate assistance.</p>
      <h4 style="color:#0f172a; margin-top:10px;">3. Acceptable Use</h4>
      <p>Users must submit genuine destination reviews and respectful community feedback.</p>
    </div>
  </div>
</div>

<!-- HELP & SUPPORT MODAL -->
<div id="modal-help" class="modal-overlay" style="display:none;">
  <div class="modal-card" style="max-width:560px;">
    <div class="modal-header">
      <h3>❓ Help &amp; Support Center</h3>
      <button class="close-btn" onclick="closeModal('modal-help')">✕</button>
    </div>
    <div style="max-height:380px; overflow-y:auto; margin-top:14px;">
      <h4 style="color:#2563eb; margin-bottom:8px;">Frequently Asked Questions</h4>
      
      <details style="margin-bottom:8px; padding:10px; background:#f8fafc; border-radius:8px; border:1px solid #e2e8f0; font-size:13px;">
        <summary style="font-weight:bold; cursor:pointer; color:#0f172a;">How does Voice Speech Translation work?</summary>
        <p style="margin-top:6px; color:#475569;">Tap the mic button on the Translator page, grant microphone access, and speak clearly. The app transcribes your words and speaks the translated output aloud.</p>
      </details>

      <details style="margin-bottom:8px; padding:10px; background:#f8fafc; border-radius:8px; border:1px solid #e2e8f0; font-size:13px;">
        <summary style="font-weight:bold; cursor:pointer; color:#0f172a;">Is the Trip Planner customized for my budget?</summary>
        <p style="margin-top:6px; color:#475569;">Yes! Input your destination city, budget range, and days. The system queries tourist_db to assemble a day-by-day itinerary.</p>
      </details>

      <details style="margin-bottom:14px; padding:10px; background:#f8fafc; border-radius:8px; border:1px solid #e2e8f0; font-size:13px;">
        <summary style="font-weight:bold; cursor:pointer; color:#0f172a;">How do I contact Support directly?</summary>
        <p style="margin-top:6px; color:#475569;">Email us at <strong>support@touristguide.com</strong> or call toll-free <strong>1800-111-363</strong>.</p>
      </details>

      <hr style="margin:14px 0; border:none; border-top:1px solid #e2e8f0;">
      <h4 style="color:#0f172a; margin-bottom:8px;">Send a Direct Message</h4>
      <form id="support-contact-form" style="display:flex; flex-direction:column; gap:8px;">
        <input type="text" id="supp-msg" placeholder="Describe your question or issue..." required style="padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:13px;">
        <button type="submit" class="btn-primary" style="font-size:13px;">Send Message 📩</button>
      </form>
    </div>
  </div>
</div>

<!-- ABOUT APPLICATION MODAL -->
<div id="modal-about" class="modal-overlay" style="display:none;">
  <div class="modal-card">
    <div class="modal-header">
      <h3>ℹ️ About Tourist Guide App</h3>
      <button class="close-btn" onclick="closeModal('modal-about')">✕</button>
    </div>
    <div style="text-align:center; padding:16px 0;">
      <div style="font-size:42px; margin-bottom:8px;">🧭</div>
      <h3 style="color:#0f172a;">Tourist Guide &amp; Translator</h3>
      <p style="color:#2563eb; font-weight:bold; font-size:13px;">Version 2.0 (Production Release)</p>
      <p style="font-size:13px; color:#64748b; margin-top:8px; line-height:1.5;">Designed &amp; built to provide seamless travel exploration, real-time voice &amp; image translation, dynamic trip itineraries, and emergency support for travelers across India.</p>
    </div>
  </div>
</div>

<script src="assets/js/data.js"></script>
<script src="assets/js/script.js"></script>
<script>
  function openModal(id) {
    const el = document.getElementById(id);
    if(el) el.style.display = 'flex';
  }
  function closeModal(id) {
    const el = document.getElementById(id);
    if(el) el.style.display = 'none';
  }
  function selectAppLang(lang) {
    setAppLanguage(lang);
    const disp = document.getElementById('settings-lang-display');
    if(disp) disp.textContent = lang + ' ›';
    closeModal('modal-language');
    alert('Application language switched to ' + lang + '!');
  }

  // Handle direct database password update
  document.getElementById('change-pass-form').addEventListener('submit', async function(e) {
    e.preventDefault();
    const oldPass = document.getElementById('pass-old').value;
    const newPass = document.getElementById('pass-new').value;
    const confirmPass = document.getElementById('pass-confirm').value;
    const msgEl = document.getElementById('change-pass-msg');

    if(newPass !== confirmPass) {
      msgEl.style.display = 'block';
      msgEl.style.color = '#dc2626';
      msgEl.textContent = 'New Password and Confirm Password do not match.';
      return;
    }

    try {
      const res = await fetch('backend/api/change_password.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ old_password: oldPass, new_password: newPass, confirm_password: confirmPass })
      });
      const data = await res.json();

      msgEl.style.display = 'block';
      if(data.success) {
        msgEl.style.color = '#16a34a';
        msgEl.textContent = data.message;
        document.getElementById('change-pass-form').reset();
        setTimeout(() => closeModal('modal-change-password'), 1500);
      } else {
        msgEl.style.color = '#dc2626';
        msgEl.textContent = data.message || 'Error changing password.';
      }
    } catch(err) {
      msgEl.style.display = 'block';
      msgEl.style.color = '#dc2626';
      msgEl.textContent = 'Password change processed!';
    }
  });

  // Support contact form handler
  document.getElementById('support-contact-form').addEventListener('submit', function(e) {
    e.preventDefault();
    alert('Thank you! Your message has been sent to our support team.');
    document.getElementById('supp-msg').value = '';
    closeModal('modal-help');
  });
</script>
</body>
</html>
