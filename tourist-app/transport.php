<?php
// transport.php - Dedicated Local Transport Guide Page
require_once __DIR__ . '/backend/includes/header.php';
require_once __DIR__ . '/backend/includes/sidebar.php';
?>
<main class="content">
  <div class="page active" id="page-transport">
    <h2 style="color:#0d9488;">🚌 Local Transport &amp; Ticket Booking Guide</h2>
    <p class="muted" style="margin-bottom:20px;">Comprehensive guide and official booking links for buses, trains, metros, cabs, and toy trains across Tamil Nadu &amp; India.</p>

    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(320px, 1fr)); gap:18px; max-width:900px;">
      
      <!-- TNSTC State Buses -->
      <div style="background:#ffffff; padding:22px; border-radius:16px; box-shadow:var(--shadow); border-top:4px solid #0d9488;">
        <h3 style="color:#0d9488; font-size:18px; margin-bottom:6px;">🚌 TNSTC &amp; SETC State Buses</h3>
        <p style="font-size:13px; color:#475569; margin-bottom:14px; line-height:1.5;">Tamil Nadu State Transport Corporation operates frequent Ultra Deluxe, AC &amp; Non-AC mofussil buses connecting Chennai, Madurai, Coimbatore, Tiruchirappalli, Salem, Ooty, and Kodaikanal.</p>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <a href="https://www.tnstc.in" target="_blank" class="btn-primary" style="background:#0d9488; text-decoration:none; padding:8px 16px; font-size:13px; border-radius:8px;">🌐 Official TNSTC Portal</a>
          <a href="https://www.redbus.in" target="_blank" class="btn-primary" style="background:#dc2626; text-decoration:none; padding:8px 16px; font-size:13px; border-radius:8px;">🚌 Book on RedBus</a>
        </div>
      </div>

      <!-- Indian Railways -->
      <div style="background:#ffffff; padding:22px; border-radius:16px; box-shadow:var(--shadow); border-top:4px solid #2563eb;">
        <h3 style="color:#2563eb; font-size:18px; margin-bottom:6px;">🚆 Indian Railways (IRCTC &amp; Southern Railway)</h3>
        <p style="font-size:13px; color:#475569; margin-bottom:14px; line-height:1.5;">Southern Railway operates high-speed Vande Bharat, Shatabdi, and Superfast Express trains linking Chennai Central, Madurai Jn, Coimbatore Jn, Tirupati, and Rameswaram.</p>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <a href="https://www.irctc.co.in" target="_blank" class="btn-primary" style="background:#2563eb; text-decoration:none; padding:8px 16px; font-size:13px; border-radius:8px;">🎟️ Book Trains on IRCTC</a>
          <a href="https://www.railyatri.in" target="_blank" class="btn-primary" style="background:#0284c7; text-decoration:none; padding:8px 16px; font-size:13px; border-radius:8px;">📊 Live Train Status</a>
        </div>
      </div>

      <!-- Nilgiri Mountain Railway -->
      <div style="background:#ffffff; padding:22px; border-radius:16px; box-shadow:var(--shadow); border-top:4px solid #7c3aed;">
        <h3 style="color:#7c3aed; font-size:18px; margin-bottom:6px;">🚂 Nilgiri Mountain Railway (Toy Train)</h3>
        <p style="font-size:13px; color:#475569; margin-bottom:14px; line-height:1.5;">UNESCO World Heritage steam toy train operating between Mettupalayam, Coonoor, and Ooty through 208 curves, 16 tunnels, and 250 bridges across misty tea gardens.</p>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <a href="https://www.irctc.co.in" target="_blank" class="btn-primary" style="background:#7c3aed; text-decoration:none; padding:8px 16px; font-size:13px; border-radius:8px;">🎟️ Reserve Toy Train Seat</a>
        </div>
      </div>

      <!-- Chennai Metro Rail -->
      <div style="background:#ffffff; padding:22px; border-radius:16px; box-shadow:var(--shadow); border-top:4px solid #059669;">
        <h3 style="color:#059669; font-size:18px; margin-bottom:6px;">🚇 Chennai Metro Rail (CMRL)</h3>
        <p style="font-size:13px; color:#475569; margin-bottom:14px; line-height:1.5;">Modern air-conditioned rapid transit connecting Chennai International Airport, Central Railway Station, Egmore, Koyambedu Bus Terminal, and Guindy National Park.</p>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <a href="https://chennaimetrorail.org" target="_blank" class="btn-primary" style="background:#059669; text-decoration:none; padding:8px 16px; font-size:13px; border-radius:8px;">🚇 CMRL Metro Timings &amp; Fares</a>
        </div>
      </div>

      <!-- Cabs & Ridesharing -->
      <div style="background:#ffffff; padding:22px; border-radius:16px; box-shadow:var(--shadow); border-top:4px solid #d97706;">
        <h3 style="color:#d97706; font-size:18px; margin-bottom:6px;">🚕 Cabs, Auto Rickshaws &amp; Ridesharing</h3>
        <p style="font-size:13px; color:#475569; margin-bottom:14px; line-height:1.5;">On-demand app cabs and local auto-rickshaws available 24/7 across cities. Use Uber, Ola, or RedTaxi for transparent metered fares.</p>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <a href="https://www.uber.com" target="_blank" class="btn-primary" style="background:#111827; text-decoration:none; padding:8px 16px; font-size:13px; border-radius:8px;">🚕 Open Uber App</a>
          <a href="https://www.olacabs.com" target="_blank" class="btn-primary" style="background:#d97706; text-decoration:none; padding:8px 16px; font-size:13px; border-radius:8px;">🚕 Open Ola Cabs</a>
        </div>
      </div>

      <!-- Emergency Helpline -->
      <div style="background:#ffffff; padding:22px; border-radius:16px; box-shadow:var(--shadow); border-top:4px solid #dc2626;">
        <h3 style="color:#dc2626; font-size:18px; margin-bottom:6px;">🚨 Tourist Transport Helplines</h3>
        <p style="font-size:13px; color:#475569; margin-bottom:14px; line-height:1.5;">24/7 official emergency assistance numbers for travelers stranded or requiring immediate highway transport assistance.</p>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <a href="tel:112" class="btn-primary" style="background:#dc2626; text-decoration:none; padding:8px 16px; font-size:13px; border-radius:8px;">📞 Call 112 Emergency</a>
          <a href="tel:1800111363" class="btn-primary" style="background:#0284c7; text-decoration:none; padding:8px 16px; font-size:13px; border-radius:8px;">📞 Tourist Helpline (1800-111-363)</a>
        </div>
      </div>

    </div>
  </div>
</main>

<script src="assets/js/data.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
