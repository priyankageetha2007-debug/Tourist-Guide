<?php
// translator.php - Dedicated Language Translator Page
require_once __DIR__ . '/backend/includes/header.php';
require_once __DIR__ . '/backend/includes/sidebar.php';
?>
<main class="content">
  <div class="page active" id="page-translator">
    <h2>Local Language Translator 🌐</h2>
    <p class="muted" style="margin-bottom:16px;">Translate custom text, voice speech, camera signboards, and live dual-language conversations across Indian &amp; international languages.</p>

    <!-- Main Text Translator Panel -->
    <div class="translator-panel">
      <div class="lang-select-row">
        <select id="lang-from">
          <option value="English" selected>English</option>
          <option value="Hindi">Hindi</option>
          <option value="Tamil">Tamil</option>
          <option value="Spanish">Spanish</option>
          <option value="French">French</option>
        </select>
        <button id="swap-lang" class="swap-btn" title="Swap Languages">⇄</button>
        <select id="lang-to">
          <option value="Tamil" selected>Tamil</option>
          <option value="Hindi">Hindi</option>
          <option value="English">English</option>
          <option value="Spanish">Spanish</option>
          <option value="French">French</option>
        </select>
      </div>

      <div class="translator-io">
        <div class="io-box">
          <textarea id="text-input" placeholder="Type any sentence or paragraph here to translate..."></textarea>
          <div class="io-tools">
            <span id="tts-input-btn" style="cursor:pointer; margin-right:8px;" title="Listen Source Text">🔊</span>
            <span style="cursor:pointer;" title="Clear text" onclick="document.getElementById('text-input').value=''; document.getElementById('text-output').textContent='Translation will appear here…';">🗑️</span>
          </div>
        </div>
        <div class="io-box output" style="background:#eff6ff; border:2px solid #93c5fd; padding:15px; border-radius:10px; display:flex; flex-direction:column; justify-content:space-between; height:100%;">
          <div>
            <h4 style="color:#1d4ed8; font-size:14px; margin-bottom:10px; display:flex; align-items:center; gap:6px;">✨ Translated Result</h4>
            <div id="text-output" class="output-text" style="font-size:16px; font-weight:600; color:#1e3a8a; min-height:80px; white-space:pre-wrap;">Translation will appear here…</div>
          </div>
          <div class="io-tools" style="margin-top:15px; border-top:1px solid #bfdbfe; padding-top:12px; display:flex; gap:12px;">
            <span id="tts-output-btn" style="cursor:pointer; font-size:18px; color:#2563eb;" title="Listen Translation Audio">🔊 <span style="font-size:12px; font-weight:bold;">Listen</span></span>
            <span style="cursor:pointer; font-size:18px; color:#475569;" title="Copy translation" onclick="const txt=document.getElementById('text-output').textContent; if(txt && !txt.includes('will appear')){ navigator.clipboard.writeText(txt); alert('Translation copied to clipboard!'); }">📋 <span style="font-size:12px; font-weight:bold;">Copy</span></span>
          </div>
        </div>
      </div>

      <div style="margin-top:18px; display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
        <button id="translate-btn" class="btn-primary" style="max-width:220px; font-weight:bold;">Translate Now 🌐</button>
        <button id="mic-text-btn" class="btn-primary" style="background:#0284c7; max-width:220px; font-weight:bold;">🎙️ Speak Text</button>
        <span id="trans-loading-indicator" style="display:none; font-size:13px; color:#2563eb;">Translating...</span>
      </div>
    </div>

    <!-- Interactive Translator Modes Trigger Bar -->
    <div class="translator-modes">
      <div class="mode-card" id="mode-btn-voice" style="cursor:pointer;">🎙️<span>Voice Translator</span></div>
      <div class="mode-card" id="mode-btn-camera" style="cursor:pointer;">📷<span>Camera &amp; OCR Scanner</span></div>
      <div class="mode-card" id="mode-btn-convo" style="cursor:pointer;">💬<span>Bilingual Conversation</span></div>
    </div>

    <!-- VOICE TRANSLATOR SECTION -->
    <div id="section-voice-translator" style="display:none; margin-top:24px; background:#ffffff; padding:24px; border-radius:16px; box-shadow:var(--shadow); border:1px solid #e2e8f0;">
      <h3 style="color:#0284c7; margin-bottom:8px;">🎙️ Live Voice Speech Translator</h3>
      <p class="muted" style="margin-bottom:16px;">Tap the microphone button and speak clearly into your mic. Web Speech API will transcribe and translate your voice live.</p>

      <div style="display:flex; flex-direction:column; align-items:center; gap:16px; padding:20px; background:#f8fafc; border-radius:14px; border:1px dashed #cbd5e1;">
        <button id="voice-record-trigger" style="width:70px; height:70px; border-radius:50%; background:#dc2626; color:#ffffff; border:none; font-size:30px; cursor:pointer; box-shadow:0 4px 14px rgba(220,38,38,0.4); transition:all 0.3s ease;">🎙️</button>
        <div id="voice-status-label" style="font-weight:bold; color:#64748b; font-size:14px;">Tap Microphone to Start Speaking</div>

        <div style="width:100%; display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-top:10px;">
          <div style="background:#ffffff; padding:14px; border-radius:10px; border:1px solid #cbd5e1;">
            <div style="font-size:12px; font-weight:bold; color:#64748b; margin-bottom:6px;">Speech Transcript:</div>
            <div id="voice-transcript" style="font-size:14px; color:#1e293b; min-height:50px;">Waiting for speech input...</div>
          </div>
          <div style="background:#ffffff; padding:14px; border-radius:10px; border:1px solid #93c5fd; background:#eff6ff;">
            <div style="font-size:12px; font-weight:bold; color:#1d4ed8; margin-bottom:6px;">Voice Translation:</div>
            <div id="voice-translation-output" style="font-size:14px; color:#1e3a8a; font-weight:bold; min-height:50px;">Translation will appear here...</div>
          </div>
        </div>
      </div>
    </div>

    <!-- CAMERA & IMAGE OCR TRANSLATOR SECTION -->
    <div id="section-camera-translator" style="display:none; margin-top:24px; background:#ffffff; padding:24px; border-radius:16px; box-shadow:var(--shadow); border:1px solid #e2e8f0;">
      <h3 style="color:#7c3aed; margin-bottom:8px;">📷 Camera &amp; Signboard OCR Scanner</h3>
      <p class="muted" style="margin-bottom:16px;">Capture live video feed or upload an image of signboards, menus, or documents to extract text and translate it.</p>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:20px; align-items:start;">
        <div style="background:#f8fafc; padding:16px; border-radius:14px; border:1px dashed #cbd5e1; text-align:center;">
          <video id="camera-video" autoplay playsinline style="width:100%; max-height:240px; background:#000000; border-radius:10px; object-fit:cover; display:none;"></video>
          <canvas id="camera-canvas" style="display:none;"></canvas>
          <div id="camera-placeholder" style="padding:30px 16px; color:#64748b;">📷 Tap "Start WebCam" or upload an image file to begin OCR text scanning.</div>
          
          <div style="margin-top:14px; display:flex; gap:10px; justify-content:center; flex-wrap:wrap;">
            <button id="start-webcam-btn" class="btn-primary" style="background:#7c3aed; font-size:13px; padding:8px 16px;">📹 Start WebCam</button>
            <button id="snap-webcam-btn" class="btn-primary" style="background:#059669; font-size:13px; padding:8px 16px; display:none;">📸 Capture &amp; Scan</button>
            <label class="btn-primary" style="background:#0284c7; font-size:13px; padding:8px 16px; cursor:pointer; margin:0;">
              📁 Upload Image File
              <input type="file" id="camera-file-input" accept="image/*" style="display:none;">
            </label>
          </div>
        </div>

        <div style="background:#ffffff; padding:16px; border-radius:14px; border:1px solid #e2e8f0;">
          <div style="font-weight:bold; color:#475569; font-size:13px; margin-bottom:6px;">Extracted Text from Image:</div>
          <textarea id="camera-scanned-text" style="width:100%; height:85px; padding:10px; border-radius:8px; border:1px solid #cbd5e1; font-size:13px; margin-bottom:12px;" placeholder="Extracted OCR text will appear here..."></textarea>
          
          <div style="font-weight:bold; color:#1d4ed8; font-size:13px; margin-bottom:6px;">Target Language Translation:</div>
          <div id="camera-translated-result" style="padding:12px; background:#eff6ff; border-radius:8px; border:1px solid #bfdbfe; font-weight:bold; color:#1e3a8a; min-height:60px; margin-bottom:10px;">Translated output will appear here.</div>
          <button id="camera-translate-btn" class="btn-primary" style="width:100%; font-size:13px; background:#7c3aed;">Translate Extracted Text 🌐</button>
        </div>
      </div>
    </div>

    <!-- BILINGUAL CONVERSATION MODE SECTION -->
    <div id="section-convo-translator" style="display:none; margin-top:24px; background:#ffffff; padding:24px; border-radius:16px; box-shadow:var(--shadow); border:1px solid #e2e8f0;">
      <h3 style="color:#059669; margin-bottom:8px;">💬 Dual-Speaker Bilingual Conversation Mode</h3>
      <p class="muted" style="margin-bottom:16px;">Two-way real-time speech and text translation for seamless communication between tourists and local shopkeepers, guides, or drivers.</p>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
        <div style="background:#ecfdf5; padding:16px; border-radius:12px; border:1px solid #a7f3d0;">
          <h4 style="color:#047857; margin-bottom:8px; text-align:center;">Speaker A (Tourist)</h4>
          <div style="display:flex; gap:8px; margin-bottom:10px;">
            <select id="convo-lang-a" style="padding:6px; border-radius:6px; border:1px solid #6ee7b7; font-size:13px; flex:1;">
              <option value="English" selected>English</option>
              <option value="Spanish">Spanish</option>
              <option value="French">French</option>
            </select>
            <button id="convo-mic-a" class="btn-primary" style="background:#059669; font-size:13px; padding:6px 12px;">🎙️ Speak</button>
          </div>
          <div style="display:flex; gap:6px;">
            <input type="text" id="convo-input-a" placeholder="Type text as Tourist..." style="flex:1; padding:6px; font-size:12px; border-radius:6px; border:1px solid #a7f3d0;">
            <button id="convo-send-a" class="btn-primary" style="background:#059669; font-size:12px; padding:6px 10px;">Send</button>
          </div>
        </div>

        <div style="background:#eff6ff; padding:16px; border-radius:12px; border:1px solid #bfdbfe;">
          <h4 style="color:#1d4ed8; margin-bottom:8px; text-align:center;">Speaker B (Local Resident)</h4>
          <div style="display:flex; gap:8px; margin-bottom:10px;">
            <select id="convo-lang-b" style="padding:6px; border-radius:6px; border:1px solid #93c5fd; font-size:13px; flex:1;">
              <option value="Tamil" selected>Tamil</option>
              <option value="Hindi">Hindi</option>
            </select>
            <button id="convo-mic-b" class="btn-primary" style="background:#2563eb; font-size:13px; padding:6px 12px;">🎙️ Speak</button>
          </div>
          <div style="display:flex; gap:6px;">
            <input type="text" id="convo-input-b" placeholder="Type text as Resident..." style="flex:1; padding:6px; font-size:12px; border-radius:6px; border:1px solid #bfdbfe;">
            <button id="convo-send-b" class="btn-primary" style="background:#2563eb; font-size:12px; padding:6px 10px;">Send</button>
          </div>
        </div>
      </div>

      <div id="convo-chat-log" style="height:240px; overflow-y:auto; background:#f8fafc; padding:14px; border-radius:12px; border:1px solid #cbd5e1; display:flex; flex-direction:column; gap:10px;">
        <div style="text-align:center; color:#94a3b8; font-size:13px; margin-top:90px;">Speak or type a message above to start live two-way bilingual conversation...</div>
      </div>
    </div>

  </div>
</main>

<script src="assets/js/data.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>
