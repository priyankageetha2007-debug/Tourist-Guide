<?php
// planner.php - Dedicated Trip Planner Page
require_once __DIR__ . '/backend/includes/header.php';
require_once __DIR__ . '/backend/includes/sidebar.php';
?>
<main class="content">
  <div class="page active" id="page-planner">
    <h2>Plan Your Trip 🗓️</h2>
    <p class="muted" style="margin-bottom:16px;">Customize your destination, duration, budget, and travel style to generate a personalized day-by-day itinerary.</p>

    <form id="planner-form" class="planner-form" style="max-width:560px; background:#ffffff; padding:20px; border-radius:12px; border:1px solid #e2e8f0; box-shadow:var(--shadow);">
      <label style="display:block; font-weight:bold; font-size:13px; margin-bottom:4px; color:#1e293b;">Select City / Destination</label>
      <input type="text" id="plan-city" placeholder="e.g. Switzerland, Thailand, New Delhi, Puducherry, Ooty" required style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; margin-bottom:12px; font-size:14px;">

      <div style="display:flex; gap:12px; margin-bottom:12px;">
        <div style="flex:1;">
          <label style="display:block; font-weight:bold; font-size:13px; margin-bottom:4px; color:#1e293b;">Number of Days</label>
          <select id="plan-days" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:14px;">
            <option value="1">1 Day</option>
            <option value="2" selected>2 Days</option>
            <option value="3">3 Days</option>
            <option value="5">5 Days</option>
            <option value="7">7 Days</option>
            <option value="custom">Custom Days...</option>
          </select>
          <input type="number" id="plan-days-custom" min="1" max="30" placeholder="e.g. 4, 6, 10 days" style="display:none; width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; margin-top:6px; font-size:14px;">
        </div>

        <div style="flex:1;">
          <label style="display:block; font-weight:bold; font-size:13px; margin-bottom:4px; color:#1e293b;">Budget Range</label>
          <select id="plan-budget" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:14px;">
            <option value="₹3,000 – ₹8,000 (Budget)">₹3,000 – ₹8,000 (Budget)</option>
            <option value="₹8,000 – ₹20,000 (Moderate)" selected>₹8,000 – ₹20,000 (Moderate)</option>
            <option value="₹20,000+ (Luxury)">₹20,000+ (Luxury)</option>
            <option value="custom">Custom Budget...</option>
          </select>
          <input type="text" id="plan-budget-custom" placeholder="e.g. ₹15,000 or $1,000" style="display:none; width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; margin-top:6px; font-size:14px;">
        </div>
      </div>

      <label style="display:block; font-weight:bold; font-size:13px; margin-bottom:4px; color:#1e293b;">Travel Style</label>
      <select id="plan-type" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; margin-bottom:12px; font-size:14px;">
        <option>Family</option>
        <option>Solo</option>
        <option>Couple</option>
        <option>Friends</option>
      </select>

      <div id="family-fields-container" style="display:flex; gap:12px; margin-bottom:16px;">
        <div style="flex:1;">
          <label style="display:block; font-weight:bold; font-size:13px; margin-bottom:4px; color:#1e293b;">Adults</label>
          <input type="number" id="plan-adults" min="1" value="2" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:14px;">
        </div>
        <div style="flex:1;">
          <label style="display:block; font-weight:bold; font-size:13px; margin-bottom:4px; color:#1e293b;">Kids</label>
          <input type="number" id="plan-kids" min="0" value="0" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:14px;">
        </div>
        <div style="flex:1;">
          <label style="display:block; font-weight:bold; font-size:13px; margin-bottom:4px; color:#1e293b;">Grandparents</label>
          <input type="number" id="plan-grandparents" min="0" value="0" style="width:100%; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:14px;">
        </div>
      </div>

      <button type="submit" class="btn-primary" style="width:100%; font-weight:bold; padding:12px; font-size:15px; cursor:pointer;">Generate Itinerary ✨</button>
    </form>

    <!-- Dynamic Itinerary Display Section -->
    <div id="itinerary-display-container" style="display:none; margin-top:34px; background:#ffffff; padding:24px; border-radius:16px; box-shadow:var(--shadow); border:1px solid #e2e8f0;">
      <!-- Cost Estimation & Summary Report Container -->
      <div id="itinerary-cost-summary" style="margin-bottom:20px; padding:16px; background:#f0f9ff; border:1px solid #bae6fd; border-radius:12px;"></div>

      <!-- Interactive Customization Bar -->
      <div id="itinerary-custom-bar" style="display:flex; flex-wrap:wrap; align-items:center; justify-content:space-between; gap:12px; background:#f8fafc; padding:12px 16px; border-radius:12px; margin-bottom:18px; border:1px solid #e2e8f0;">
        <div style="display:flex; align-items:center; gap:8px;">
          <span style="font-weight:bold; font-size:13px; color:#475569;">Quick Modify:</span>
          <button type="button" id="btn-dec-days" style="padding:4px 10px; border-radius:6px; border:1px solid #cbd5e1; background:#fff; font-weight:bold; cursor:pointer;" title="Decrease 1 Day">- Day</button>
          <span id="badge-days-count" style="font-size:13px; font-weight:bold; color:#0f172a;">2 Days</span>
          <button type="button" id="btn-inc-days" style="padding:4px 10px; border-radius:6px; border:1px solid #cbd5e1; background:#fff; font-weight:bold; cursor:pointer;" title="Increase 1 Day">+ Day</button>
        </div>

        <div style="display:flex; align-items:center; gap:8px;">
          <span style="font-weight:bold; font-size:13px; color:#475569;">Budget:</span>
          <select id="quick-budget-select" style="padding:4px 8px; border-radius:6px; border:1px solid #cbd5e1; background:#fff; font-size:13px;">
            <option value="₹3,000 – ₹8,000 (Budget)">Budget</option>
            <option value="₹8,000 – ₹20,000 (Moderate)" selected>Moderate</option>
            <option value="₹20,000+ (Luxury)">Luxury</option>
          </select>
          <button type="button" id="btn-apply-quick-edit" class="btn-primary" style="padding:4px 12px; font-size:12px; border-radius:6px; cursor:pointer;">Update Plan 🔄</button>
        </div>
      </div>

      <h2 id="itinerary-title" style="color:#0f172a; margin-bottom:16px; font-size:20px;">Your Customized Trip Itinerary</h2>
      
      <!-- Day Tabs Bar -->
      <div class="day-tabs" id="day-tabs" style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:20px;"></div>
      
      <!-- Timeline Content Container -->
      <div id="itinerary-timeline" style="margin-top:16px;"></div>
    </div>
  </div>
</main>

<script src="assets/js/data.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
