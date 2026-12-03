<?php
// emergency.php - Dedicated Emergency Contacts Page
require_once __DIR__ . '/backend/includes/header.php';
require_once __DIR__ . '/backend/includes/sidebar.php';
?>
<main class="content">
  <div class="page active" id="page-emergency">
    <h2 style="color:#dc2626;">🚨 Emergency Contacts &amp; Tourist Helplines</h2>
    <p class="muted" style="margin-bottom:20px;">Instant access to official emergency numbers across Tamil Nadu &amp; India. Tap any button to call immediately.</p>

    <div style="display:grid; grid-template-columns:repeat(2, 1fr); gap:18px; max-width:700px;">
      <div style="background:#ffffff; padding:20px; border-radius:14px; box-shadow:var(--shadow); border-left:5px solid #dc2626;">
        <h3 style="font-size:16px; margin-bottom:4px;">National Emergency Service</h3>
        <p style="font-size:12px; color:#64748b; margin-bottom:12px;">Unified emergency helpline for Police, Fire &amp; Medical.</p>
        <a href="tel:112" class="btn-primary" style="background:#dc2626; text-decoration:none; display:inline-block; padding:8px 16px; font-size:13px;">📞 Call 112</a>
      </div>

      <div style="background:#ffffff; padding:20px; border-radius:14px; box-shadow:var(--shadow); border-left:5px solid #2563eb;">
        <h3 style="font-size:16px; margin-bottom:4px;">Police Assistance</h3>
        <p style="font-size:12px; color:#64748b; margin-bottom:12px;">Direct line to local police control room.</p>
        <a href="tel:100" class="btn-primary" style="background:#2563eb; text-decoration:none; display:inline-block; padding:8px 16px; font-size:13px;">📞 Call 100</a>
      </div>

      <div style="background:#ffffff; padding:20px; border-radius:14px; box-shadow:var(--shadow); border-left:5px solid #16a34a;">
        <h3 style="font-size:16px; margin-bottom:4px;">Medical Ambulance</h3>
        <p style="font-size:12px; color:#64748b; margin-bottom:12px;">24/7 free medical emergency ambulance service.</p>
        <a href="tel:108" class="btn-primary" style="background:#16a34a; text-decoration:none; display:inline-block; padding:8px 16px; font-size:13px;">📞 Call 108</a>
      </div>

      <div style="background:#ffffff; padding:20px; border-radius:14px; box-shadow:var(--shadow); border-left:5px solid #d97706;">
        <h3 style="font-size:16px; margin-bottom:4px;">Tourist Helpline (India)</h3>
        <p style="font-size:12px; color:#64748b; margin-bottom:12px;">24/7 multi-lingual tourist assistance helpline.</p>
        <a href="tel:1800111363" class="btn-primary" style="background:#d97706; text-decoration:none; display:inline-block; padding:8px 16px; font-size:13px;">📞 Call 1800-111-363</a>
      </div>
    </div>
  </div>
</main>

<script src="assets/js/data.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
