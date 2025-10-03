<?php
/**
 * Plugin Name: Get 2FA Code - Free Online TOTP Generator
 * Description: Client-side TOTP (2FA) code generator via shortcode. No secrets are sent to the server. 100% secure, runs locally in browser.
 * Version: 2.0.0
 * Author: LeloKarma
 */

if (!defined('ABSPATH')) { exit; }

function get_2fa_code_shortcode() {
  ob_start(); ?>
  <div class="get-2fa-code-container">
    <header class="get-2fa-code-header">
      <h1>Get 2FA Code – Free Online Authenticator</h1>
      <p class="get-2fa-code-subtitle">Need a quick 2FA code? Use our free <strong>TOTP authenticator tool</strong> to generate time-based one-time passwords (6-digit codes) instantly. Everything runs locally in your browser – we do not store or transmit your secret keys.</p>
    </header>

    <div class="get-2fa-code-card">
      <div class="get-2fa-code-input-group">
        <label for="get-2fa-code-secret">Paste your 2FA Secret Key</label>
        <div class="get-2fa-code-input-wrapper">
          <input 
            id="get-2fa-code-secret" 
            type="text"
            placeholder="e.g. JBSWY3DPEHPK3PXP"
            autocomplete="off" 
            spellcheck="false"
            aria-label="2FA Secret Key"
          />
          <button id="get-2fa-code-clearBtn" class="get-2fa-code-clear-btn" aria-label="Clear input" title="Clear">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
              <path d="M12 4L4 12M4 4L12 12" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
            </svg>
          </button>
        </div>
      </div>
      
      <button id="get-2fa-code-startBtn" aria-label="Generate 2FA Code">
        <span class="get-2fa-code-btn-text">Start Generating Codes</span>
        <svg class="get-2fa-code-btn-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
          <path d="M10 4V16M4 10H16" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
        </svg>
      </button>
      
      <div id="get-2fa-code-output">
        <div class="get-2fa-code-display-wrapper">
          <div class="get-2fa-code-display" id="get-2fa-code-code" aria-live="polite">000000</div>
          <button id="get-2fa-code-copyBtn" class="get-2fa-code-copy-btn" aria-label="Copy code to clipboard" title="Copy to clipboard">
            <svg class="get-2fa-code-copy-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
              <rect x="9" y="9" width="13" height="13" rx="2" stroke="currentColor" stroke-width="2"/>
              <path d="M5 15H4C2.89543 15 2 14.1046 2 13V4C2 2.89543 2.89543 2 4 2H13C14.1046 2 15 2.89543 15 4V5" stroke="currentColor" stroke-width="2"/>
            </svg>
            <svg class="get-2fa-code-check-icon" width="24" height="24" viewBox="0 0 24 24" fill="none">
              <path d="M20 6L9 17L4 12" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
          </button>
        </div>
        
        <div class="get-2fa-code-timer-bar">
          <div class="get-2fa-code-timer-progress" id="get-2fa-code-timerBar"></div>
        </div>
        
        <div class="get-2fa-code-meta-info">
          <div class="get-2fa-code-meta-item">
            <span class="get-2fa-code-status-dot"></span>
            <span>Live Code</span>
          </div>
          <div class="get-2fa-code-meta-item">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
              <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-width="1.5"/>
              <path d="M8 4V8L11 11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <span id="get-2fa-code-countdown">30s</span>
          </div>
          <div class="get-2fa-code-meta-item">
            <svg width="16" height="16" viewBox="0 0 16 16" fill="none">
              <path d="M8 1V3M8 13V15M15 8H13M3 8H1M12.5 3.5L11 5M5 11L3.5 12.5M12.5 12.5L11 11M5 5L3.5 3.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
              <circle cx="8" cy="8" r="3" stroke="currentColor" stroke-width="1.5"/>
            </svg>
            <span>TOTP / SHA-1 / 30s</span>
          </div>
        </div>

        <div class="get-2fa-code-actions">
          <button id="get-2fa-code-refreshBtn" class="get-2fa-code-action-btn" aria-label="Force refresh code" title="Force refresh">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
              <path d="M2 9C2 5.13401 5.13401 2 9 2C11.7614 2 14.1049 3.64249 15.1422 6M16 9C16 12.866 12.866 16 9 16C6.23858 16 3.89505 14.3575 2.85779 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
              <path d="M15 2V6H11" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <span>Refresh</span>
          </button>
          <button id="get-2fa-code-newBtn" class="get-2fa-code-action-btn" aria-label="Generate new code" title="New secret">
            <svg width="18" height="18" viewBox="0 0 18 18" fill="none">
              <path d="M9 2V16M2 9H16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
            <span>New Secret</span>
          </button>
        </div>
      </div>
    </div>

    <div class="get-2fa-code-info-section">
      <svg class="get-2fa-code-info-icon" width="20" height="20" viewBox="0 0 20 20" fill="none">
        <path d="M10 14V10M10 6H10.01M19 10C19 14.9706 14.9706 19 10 19C5.02944 19 1 14.9706 1 10C1 5.02944 5.02944 1 10 1C14.9706 1 19 5.02944 19 10Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
      <div>
        <strong>🔒 Security Notice:</strong> For security, only use this tool for accounts you own. This page runs entirely in your browser – no data is stored or transmitted to any server.
      </div>
    </div>

    <div class="get-2fa-code-faq-section">
      <h2 class="get-2fa-code-faq-title">FAQ – Online 2FA Code Generator</h2>
      
      <div class="get-2fa-code-faq-item">
        <div class="get-2fa-code-faq-question">Is this tool safe?</div>
        <div class="get-2fa-code-faq-answer">Yes! This 2FA code generator runs 100% locally in your browser using JavaScript. Your secret keys never leave your device, and nothing is stored or transmitted to any server. However, we recommend using official authenticator apps for everyday use.</div>
      </div>

      <div class="get-2fa-code-faq-item">
        <div class="get-2fa-code-faq-question">How does TOTP authentication work?</div>
        <div class="get-2fa-code-faq-answer">TOTP (Time-based One-Time Password) generates 6-digit codes that change every 30 seconds based on your secret key and the current time. This algorithm (RFC 6238) is the industry standard used by Google Authenticator, Microsoft Authenticator, and most two-factor authentication systems.</div>
      </div>

      <div class="get-2fa-code-faq-item">
        <div class="get-2fa-code-faq-question">Where do I find my 2FA Secret Key?</div>
        <div class="get-2fa-code-faq-answer">After logs purchase if the account details include a 2FA code (Secret Key). Paste that key into this tool to generate the 6-digit code you are requested on login.</div>
      </div>

      <div class="get-2fa-code-faq-item">
        <div class="get-2fa-code-faq-question">Why use this instead of Google Authenticator?</div>
        <div class="get-2fa-code-faq-answer">This tool is useful as a backup when you don't have access to your phone, need to verify codes quickly on your computer, or want to test TOTP implementation. For regular use, we recommend dedicated authenticator apps on your mobile device for better security.</div>
      </div>
    </div>
  </div>

  <style>
    .get-2fa-code-container * { margin: 0; padding: 0; box-sizing: border-box; }
    
    .get-2fa-code-container {
      font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', 'Oxygen', 'Ubuntu', sans-serif;
      background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
      color: #1e293b;
      min-height: 100vh;
      padding: 20px;
    }
    
    .get-2fa-code-header {
      text-align: center;
      margin-bottom: 40px;
    }
    
    .get-2fa-code-header h1 {
      font-size: 2.5rem;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 16px;
      line-height: 1.2;
    }
    
    .get-2fa-code-subtitle {
      font-size: 1.1rem;
      color: #475569;
      line-height: 1.6;
      margin-bottom: 8px;
    }
    
    .get-2fa-code-card {
      background: #ffffff;
      backdrop-filter: blur(10px);
      border: 1px solid rgba(59, 130, 246, 0.2);
      border-radius: 16px;
      padding: 32px;
      box-shadow: 0 10px 40px rgba(59, 130, 246, 0.15), 0 0 0 1px rgba(59, 130, 246, 0.1);
      margin-bottom: 24px;
      max-width: 680px;
      margin-left: auto;
      margin-right: auto;
    }
    
    .get-2fa-code-input-group {
      margin-bottom: 20px;
    }
    
    .get-2fa-code-input-group label {
      display: block;
      font-size: 0.95rem;
      font-weight: 600;
      color: #334155;
      margin-bottom: 10px;
    }

    .get-2fa-code-input-wrapper {
      position: relative;
    }
    
    .get-2fa-code-input-group input {
      width: 100%;
      padding: 14px 46px 14px 16px;
      font-size: 1rem;
      background: #f8fafc;
      border: 2px solid rgba(59, 130, 246, 0.3);
      border-radius: 12px;
      color: #0f172a;
      letter-spacing: 0.05em;
      transition: all 0.3s ease;
      font-family: 'Courier New', monospace;
    }
    
    .get-2fa-code-input-group input:focus {
      outline: none;
      border-color: #3b82f6;
      background: #ffffff;
      box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1);
    }
    
    .get-2fa-code-input-group input::placeholder {
      color: #94a3b8;
      letter-spacing: normal;
    }

    .get-2fa-code-clear-btn {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: none;
      border: none;
      color: #94a3b8;
      cursor: pointer;
      padding: 6px;
      display: none;
      align-items: center;
      justify-content: center;
      border-radius: 6px;
      transition: all 0.2s ease;
    }

    .get-2fa-code-clear-btn:hover {
      background: rgba(239, 68, 68, 0.1);
      color: #ef4444;
    }

    .get-2fa-code-clear-btn.visible {
      display: flex;
    }
    
    #get-2fa-code-startBtn {
      width: 100%;
      padding: 16px;
      font-size: 1.05rem;
      font-weight: 600;
      background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
      color: #ffffff;
      border: none;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.3s ease;
      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.3);
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
    }
    
    #get-2fa-code-startBtn:hover {
      background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(59, 130, 246, 0.4);
    }
    
    #get-2fa-code-startBtn:active {
      transform: translateY(0);
    }

    .get-2fa-code-btn-icon {
      transition: transform 0.3s ease;
    }

    #get-2fa-code-startBtn:hover .get-2fa-code-btn-icon {
      transform: rotate(90deg);
    }
    
    #get-2fa-code-output {
      display: none;
      text-align: center;
      margin-top: 32px;
      padding-top: 32px;
      border-top: 1px solid rgba(59, 130, 246, 0.2);
      animation: get-2fa-code-fadeIn 0.4s ease;
    }

    @keyframes get-2fa-code-fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .get-2fa-code-display-wrapper {
      position: relative;
      display: inline-block;
    }
    
    .get-2fa-code-display {
      font-size: 3.5rem;
      font-weight: 700;
      letter-spacing: 0.3em;
      color: #1e40af;
      margin: 20px 0;
      font-family: 'Courier New', monospace;
      text-shadow: 0 2px 4px rgba(30, 64, 175, 0.2);
      user-select: all;
      padding-right: 0.3em;
    }

    .get-2fa-code-copy-btn {
      position: absolute;
      right: -50px;
      top: 50%;
      transform: translateY(-50%);
      background: rgba(59, 130, 246, 0.1);
      border: 2px solid rgba(59, 130, 246, 0.2);
      color: #3b82f6;
      padding: 12px;
      border-radius: 12px;
      cursor: pointer;
      transition: all 0.3s ease;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    .get-2fa-code-copy-btn:hover {
      background: rgba(59, 130, 246, 0.15);
      border-color: rgba(59, 130, 246, 0.4);
      transform: translateY(-50%) scale(1.05);
    }

    .get-2fa-code-copy-btn:active {
      transform: translateY(-50%) scale(0.95);
    }

    .get-2fa-code-copy-btn.copied {
      background: rgba(16, 185, 129, 0.1);
      border-color: rgba(16, 185, 129, 0.3);
      color: #10b981;
    }

    .get-2fa-code-check-icon {
      display: none;
    }

    .get-2fa-code-copy-btn.copied .get-2fa-code-copy-icon {
      display: none;
    }

    .get-2fa-code-copy-btn.copied .get-2fa-code-check-icon {
      display: block;
      animation: get-2fa-code-checkmark 0.4s ease;
    }

    @keyframes get-2fa-code-checkmark {
      0% { transform: scale(0); }
      50% { transform: scale(1.2); }
      100% { transform: scale(1); }
    }
    
    .get-2fa-code-timer-bar {
      height: 6px;
      background: rgba(59, 130, 246, 0.2);
      border-radius: 3px;
      margin: 20px 0;
      overflow: hidden;
    }
    
    .get-2fa-code-timer-progress {
      height: 100%;
      background: linear-gradient(90deg, #3b82f6 0%, #60a5fa 100%);
      border-radius: 3px;
      transition: width 0.5s linear, background 0.3s ease;
    }
    
    .get-2fa-code-timer-progress.warning {
      background: linear-gradient(90deg, #f59e0b 0%, #ef4444 100%);
    }
    
    .get-2fa-code-meta-info {
      display: flex;
      justify-content: center;
      gap: 20px;
      font-size: 0.9rem;
      color: #64748b;
      margin-top: 12px;
      flex-wrap: wrap;
    }
    
    .get-2fa-code-meta-item {
      display: flex;
      align-items: center;
      gap: 6px;
    }
    
    .get-2fa-code-status-dot {
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: #10b981;
      animation: get-2fa-code-pulse 2s ease-in-out infinite;
    }
    
    @keyframes get-2fa-code-pulse {
      0%, 100% { opacity: 1; transform: scale(1); }
      50% { opacity: 0.5; transform: scale(0.9); }
    }

    .get-2fa-code-actions {
      display: flex;
      gap: 12px;
      margin-top: 24px;
      justify-content: center;
    }

    .get-2fa-code-action-btn {
      display: flex;
      align-items: center;
      gap: 8px;
      padding: 10px 20px;
      background: rgba(59, 130, 246, 0.08);
      border: 1px solid rgba(59, 130, 246, 0.2);
      color: #3b82f6;
      border-radius: 10px;
      font-size: 0.9rem;
      font-weight: 500;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .get-2fa-code-action-btn:hover {
      background: rgba(59, 130, 246, 0.15);
      border-color: rgba(59, 130, 246, 0.3);
      transform: translateY(-2px);
    }

    .get-2fa-code-action-btn:active {
      transform: translateY(0);
    }
    
    .get-2fa-code-info-section {
      background: rgba(59, 130, 246, 0.08);
      border-left: 4px solid #3b82f6;
      padding: 16px 20px;
      border-radius: 8px;
      font-size: 0.95rem;
      color: #334155;
      line-height: 1.6;
      max-width: 680px;
      margin: 24px auto;
      display: flex;
      gap: 12px;
      align-items: flex-start;
    }

    .get-2fa-code-info-icon {
      flex-shrink: 0;
      color: #3b82f6;
      margin-top: 2px;
    }
    
    .get-2fa-code-info-section strong {
      color: #3b82f6;
    }
    
    .get-2fa-code-faq-section {
      margin-top: 40px;
      max-width: 680px;
      margin-left: auto;
      margin-right: auto;
    }
    
    .get-2fa-code-faq-title {
      font-size: 1.8rem;
      font-weight: 700;
      color: #0f172a;
      margin-bottom: 24px;
      text-align: center;
    }
    
    .get-2fa-code-faq-item {
      background: #ffffff;
      border: 1px solid rgba(59, 130, 246, 0.2);
      border-radius: 12px;
      padding: 24px;
      margin-bottom: 16px;
      transition: all 0.3s ease;
    }

    .get-2fa-code-faq-item:hover {
      box-shadow: 0 4px 12px rgba(59, 130, 246, 0.1);
      transform: translateY(-2px);
    }
    
    .get-2fa-code-faq-question {
      font-size: 1.15rem;
      font-weight: 600;
      color: #0f172a;
      margin-bottom: 12px;
    }
    
    .get-2fa-code-faq-answer {
      color: #475569;
      line-height: 1.7;
    }
    
    @media (max-width: 640px) {
      .get-2fa-code-header h1 { font-size: 1.8rem; }
      .get-2fa-code-card { padding: 24px; }
      .get-2fa-code-display { font-size: 2.5rem; }
      .get-2fa-code-copy-btn {
        position: static;
        transform: none;
        margin: 16px auto 0;
      }
      .get-2fa-code-copy-btn:hover {
        transform: scale(1.05);
      }
      .get-2fa-code-display-wrapper {
        display: flex;
        flex-direction: column;
        align-items: center;
      }
      .get-2fa-code-actions {
        flex-direction: column;
      }
      .get-2fa-code-action-btn {
        width: 100%;
        justify-content: center;
      }
    }
  </style>

  <script>
  function get2FACodeBase32ToBytes(b32) {
    b32 = (b32 || '').toUpperCase().replace(/[^A-Z2-7]/g, '');
    const alphabet = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';
    let bits = '', out = [];
    for (const c of b32) {
      const v = alphabet.indexOf(c);
      if (v < 0) continue;
      bits += v.toString(2).padStart(5, '0');
    }
    for (let i = 0; i + 8 <= bits.length; i += 8) {
      out.push(parseInt(bits.slice(i, i + 8), 2));
    }
    return new Uint8Array(out);
  }

  async function get2FACodeHmacSha1(keyBytes, msgBytes) {
    const key = await crypto.subtle.importKey('raw', keyBytes, { name: 'HMAC', hash: 'SHA-1' }, false, ['sign']);
    const sig = await crypto.subtle.sign('HMAC', key, msgBytes);
    return new Uint8Array(sig);
  }

  async function get2FACodeTotp(secretBytes, step = 30, digits = 6, t0 = 0) {
    const counter = Math.floor((Date.now() / 1000 - t0) / step);
    const buf = new ArrayBuffer(8), view = new DataView(buf);
    view.setUint32(0, Math.floor(counter / 2**32));
    view.setUint32(4, counter >>> 0);
    const mac = await get2FACodeHmacSha1(secretBytes, new Uint8Array(buf));
    const off = mac[mac.length - 1] & 0xf;
    const bin = ((mac[off] & 0x7f) << 24) | ((mac[off + 1]) << 16) | ((mac[off + 2]) << 8) | (mac[off + 3]);
    return String(bin % 10**digits).padStart(digits, '0');
  }

  (function() {
    const secret = document.getElementById('get-2fa-code-secret');
    const btn = document.getElementById('get-2fa-code-startBtn');
    const clearBtn = document.getElementById('get-2fa-code-clearBtn');
    const output = document.getElementById('get-2fa-code-output');
    const code = document.getElementById('get-2fa-code-code');
    const countdown = document.getElementById('get-2fa-code-countdown');
    const timerBar = document.getElementById('get-2fa-code-timerBar');
    const copyBtn = document.getElementById('get-2fa-code-copyBtn');
    const refreshBtn = document.getElementById('get-2fa-code-refreshBtn');
    const newBtn = document.getElementById('get-2fa-code-newBtn');
    let timer = null, bytes = null;

    // Show/hide clear button
    secret.addEventListener('input', () => {
      if (secret.value.trim()) {
        clearBtn.classList.add('visible');
      } else {
        clearBtn.classList.remove('visible');
      }
    });

    // Clear input
    clearBtn.addEventListener('click', () => {
      secret.value = '';
      clearBtn.classList.remove('visible');
      secret.focus();
    });

    function tick() {
      const step = 30, now = Math.floor(Date.now() / 1000), remain = step - (now % step);
      const progress = (remain / step) * 100;
      
      countdown.textContent = remain + 's';
      timerBar.style.width = progress + '%';
      
      if (remain <= 5) {
        timerBar.classList.add('warning');
      } else {
        timerBar.classList.remove('warning');
      }
      
      get2FACodeTotp(bytes, step, 6).then(c => {
        code.textContent = c;
      }).catch(() => {});
    }

    function startGenerator() {
      const secretValue = secret.value.trim();
      if (!secretValue) {
        alert('Please enter your 2FA secret key.');
        return;
      }
      
      bytes = get2FACodeBase32ToBytes(secretValue);
      if (!bytes.length) {
        alert('Invalid 2FA secret key. Please check your key and try again.');
        return;
      }
      
      output.style.display = 'block';
      if (timer) clearInterval(timer);
      tick();
      timer = setInterval(tick, 1000);
    }

    btn.onclick = startGenerator;

    secret.addEventListener('keypress', (e) => {
      if (e.key === 'Enter') {
        btn.click();
      }
    });

    // Copy button functionality
    copyBtn.addEventListener('click', async () => {
      const codeText = code.textContent;
      try {
        await navigator.clipboard.writeText(codeText);
        copyBtn.classList.add('copied');
        setTimeout(() => {
          copyBtn.classList.remove('copied');
        }, 2000);
      } catch (err) {
        // Fallback for older browsers
        const textArea = document.createElement('textarea');
        textArea.value = codeText;
        textArea.style.position = 'fixed';
        textArea.style.left = '-999999px';
        document.body.appendChild(textArea);
        textArea.select();
        try {
          document.execCommand('copy');
          copyBtn.classList.add('copied');
          setTimeout(() => {
            copyBtn.classList.remove('copied');
          }, 2000);
        } catch (err) {
          alert('Failed to copy code. Please select and copy manually.');
        }
        document.body.removeChild(textArea);
      }
    });

    // Refresh button - force immediate code regeneration
    refreshBtn.addEventListener('click', () => {
      if (bytes) {
        tick();
      }
    });

    // New button - clear everything and start over
    newBtn.addEventListener('click', () => {
      if (confirm('Clear current secret and start over?')) {
        secret.value = '';
        clearBtn.classList.remove('visible');
        output.style.display = 'none';
        if (timer) {
          clearInterval(timer);
          timer = null;
        }
        bytes = null;
        secret.focus();
      }
    });
  })();
  </script>
  <?php
  return ob_get_clean();
}
add_shortcode('get_2fa_code', 'get_2fa_code_shortcode');