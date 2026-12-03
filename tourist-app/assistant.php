<?php
// assistant.php - Dedicated AI Travel Assistant Page
require_once __DIR__ . '/backend/includes/header.php';
require_once __DIR__ . '/backend/includes/sidebar.php';
?>
<main class="content">
  <div class="page active" id="page-assistant">
    <h2>AI Travel Assistant 🤖</h2>
    <p class="muted" style="margin-bottom:14px;">Ask me anything about itinerary planning, budget estimates, local food, or tourist destinations!</p>

    <!-- Guidance Instructions Banner -->
    <div class="ai-guidance-box" style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:12px; padding:12px 16px; margin-bottom:16px; font-size:13px; color:#1e40af; display:flex; align-items:center; gap:12px;">
      <span style="font-size:24px;">💡</span>
      <div>
        <b>Quick Tip:</b> Tap any quick prompt chip below or type questions like <i>"Plan a 2-day trip to Ooty"</i> or <i>"Best temples in Madurai"</i> to get instant travel guidance!
      </div>
    </div>

    <!-- Quick Suggestion Chips -->
    <div style="display:flex; gap:8px; flex-wrap:wrap; margin-bottom:16px;">
      <button class="ai-prompt-chip" onclick="sendQuickPrompt('Top temples in Madurai')">🛕 Top temples in Madurai</button>
      <button class="ai-prompt-chip" onclick="sendQuickPrompt('2-day Ooty trip plan')">⛰️ 2-day Ooty trip plan</button>
      <button class="ai-prompt-chip" onclick="sendQuickPrompt('Best beaches in Chennai')">🏖️ Best beaches in Chennai</button>
      <button class="ai-prompt-chip" onclick="sendQuickPrompt('Local transport in Tamil Nadu')">🚌 Bus &amp; Rail transport</button>
      <button class="ai-prompt-chip" onclick="sendQuickPrompt('Emergency helpline numbers')">🚨 Emergency safety tips</button>
      <button class="ai-prompt-chip" onclick="sendQuickPrompt('Local South Indian food recommendations')">🍽️ Local food tips</button>
    </div>

    <div class="chat-window" id="chat-window">
      <div class="chat-bubble bot">Hi! I'm your AI Travel Assistant. Ask me any question about destinations, local food, ticket fees, or travel itineraries!</div>
    </div>

    <form id="chat-form" class="chat-input-bar">
      <input type="text" id="chat-input" placeholder="Type your travel question here..." required>
      <button type="button" id="chat-voice-btn" title="Voice Input" style="background:#0284c7; color:#fff;">🎙️</button>
      <button type="submit">➤</button>
    </form>
  </div>
</main>

<style>
.ai-prompt-chip {
  background: #eff6ff;
  color: #1d4ed8;
  border: 1px solid #bfdbfe;
  padding: 6px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.2s ease;
}
.ai-prompt-chip:hover {
  background: #2563eb;
  color: #ffffff;
}
</style>

<script src="assets/js/data.js"></script>
<script src="assets/js/script.js"></script>
<script>
  function sendQuickPrompt(text) {
    const input = document.getElementById('chat-input');
    if (input) {
      input.value = text;
      document.getElementById('chat-form').dispatchEvent(new Event('submit'));
    }
  }

  // Voice speech input for AI Chat
  const voiceBtn = document.getElementById('chat-voice-btn');
  if (voiceBtn && ('webkitSpeechRecognition' in window || 'SpeechRecognition' in window)) {
    const SpeechRecognition = window.SpeechRecognition || window.webkitSpeechRecognition;
    const rec = new SpeechRecognition();
    rec.lang = 'en-US';

    rec.onstart = () => { voiceBtn.style.background = '#16a34a'; };
    rec.onresult = (e) => {
      const transcript = e.results[0][0].transcript;
      document.getElementById('chat-input').value = transcript;
      document.getElementById('chat-form').dispatchEvent(new Event('submit'));
    };
    rec.onend = () => { voiceBtn.style.background = '#0284c7'; };

    voiceBtn.addEventListener('click', () => rec.start());
  }
</script>
</body>
</html>
