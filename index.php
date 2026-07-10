<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>AI Image Generator — Puter.js</title>
<!-- Puter.js: gratis, tanpa API key, user-pays model -->
<script src="https://js.puter.com/v2/"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Fraunces:ital,opsz,wght@0,9..144,700;1,9..144,400&display=swap" rel="stylesheet">
<style>
:root{
  --bg:#07070d;--card:#0f0f1a;--card2:#171726;--border:#25253a;
  --accent:#818cf8;--accent2:#f472b6;--ok:#34d399;--err:#f87171;--warn:#fbbf24;
  --text:#e2e0f5;--muted:#5e5e80;
  --mono:'DM Mono',monospace;--serif:'Fraunces',serif;
}
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
body{background:var(--bg);color:var(--text);font-family:var(--mono);font-size:14px;min-height:100vh}
body::before{
  content:'';position:fixed;inset:0;pointer-events:none;z-index:0;
  background-image:linear-gradient(rgba(129,140,248,.03) 1px,transparent 1px),
    linear-gradient(90deg,rgba(129,140,248,.03) 1px,transparent 1px);
  background-size:44px 44px;
}
.orb{position:fixed;width:600px;height:600px;border-radius:50%;
  background:radial-gradient(circle,rgba(129,140,248,.09) 0%,transparent 65%);
  top:-150px;right:-150px;pointer-events:none;z-index:0;
  animation:drift 16s ease-in-out infinite alternate}
@keyframes drift{to{transform:translate(-60px,100px)}}
.wrap{position:relative;z-index:1;max-width:860px;margin:0 auto;padding:50px 20px 80px}

/* Header */
.hd{text-align:center;margin-bottom:44px}
.badge{display:inline-flex;align-items:center;gap:7px;font-size:11px;letter-spacing:3px;
  text-transform:uppercase;color:var(--accent);border:1px solid rgba(129,140,248,.3);
  padding:5px 14px;border-radius:100px;margin-bottom:18px;animation:up .5s ease both}
.dot{display:inline-block;width:6px;height:6px;border-radius:50%;background:var(--ok);animation:blink 2s ease infinite}
@keyframes blink{0%,100%{opacity:.2}50%{opacity:1}}
h1{font-family:var(--serif);font-weight:700;font-style:italic;
  font-size:clamp(2rem,6vw,3.2rem);line-height:1.1;
  background:linear-gradient(125deg,#fff 20%,var(--accent) 55%,var(--accent2));
  -webkit-background-clip:text;-webkit-text-fill-color:transparent;background-clip:text;
  animation:up .6s ease .1s both}
.sub{margin-top:10px;color:var(--muted);font-size:12px;letter-spacing:1px;animation:up .6s ease .2s both}

/* Info bar */
.info-bar{display:flex;align-items:flex-start;gap:12px;padding:14px 16px;
  background:rgba(52,211,153,.05);border:1px solid rgba(52,211,153,.2);
  border-radius:10px;margin-bottom:22px;font-size:12px;line-height:1.7;color:var(--muted)}
.info-bar .icon{font-size:18px;flex-shrink:0;margin-top:1px}
.info-bar strong{color:var(--ok)}
.info-bar a{color:var(--accent);text-decoration:none}

/* Card */
.card{background:var(--card);border:1px solid var(--border);border-radius:16px;padding:28px;animation:up .6s ease .25s both}

/* Form */
.lbl{display:block;font-size:10px;letter-spacing:2.5px;text-transform:uppercase;color:var(--muted);margin-bottom:7px}
textarea,input[type=text],select{
  width:100%;background:var(--bg);border:1px solid var(--border);border-radius:9px;
  color:var(--text);font-family:var(--mono);font-size:13px;padding:12px 15px;
  outline:none;transition:border-color .2s,box-shadow .2s;appearance:none;-webkit-appearance:none}
textarea{resize:vertical;min-height:90px;line-height:1.65}
textarea:focus,input:focus,select:focus{border-color:var(--accent);box-shadow:0 0 0 3px rgba(129,140,248,.15)}
.field{margin-bottom:18px;position:relative}
.g2{display:grid;grid-template-columns:1fr 1fr;gap:14px}
@media(max-width:560px){.g2{grid-template-columns:1fr}}
.cc{position:absolute;bottom:10px;right:12px;font-size:10px;color:var(--muted);pointer-events:none}
.note{font-size:11px;color:var(--muted);margin-top:5px;line-height:1.6}
.div{margin:12px 0 18px;font-size:10px;letter-spacing:2px;text-transform:uppercase;
  color:var(--muted);display:flex;align-items:center;gap:10px}
.div::before,.div::after{content:'';flex:1;height:1px;background:var(--border)}

/* Submit */
.btn-gen{width:100%;padding:15px;border:none;border-radius:9px;cursor:pointer;
  background:linear-gradient(135deg,var(--accent),var(--accent2));
  color:#fff;font-family:var(--serif);font-weight:700;font-style:italic;font-size:16px;
  transition:transform .15s,box-shadow .2s}
.btn-gen:hover{transform:translateY(-2px);box-shadow:0 8px 28px rgba(129,140,248,.35)}
.btn-gen:active{transform:none}
.btn-gen:disabled{opacity:.55;cursor:not-allowed;transform:none}

/* Result area */
.result{margin-top:32px;animation:up .5s ease both}
.r-head{display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:14px}
.r-head h2{font-family:var(--serif);font-size:18px;font-weight:700;font-style:italic}
.stat-pill{font-size:11px;letter-spacing:1.5px;text-transform:uppercase;
  padding:4px 12px;border-radius:100px;border:1px solid var(--border);color:var(--muted)}

/* Poll / loading box */
.poll-box{background:var(--card2);border:1px solid var(--border);border-radius:12px;
  padding:48px 20px;text-align:center;display:flex;flex-direction:column;
  align-items:center;justify-content:center;gap:18px;min-height:240px}
.spin{width:48px;height:48px;border:2px solid var(--border);border-top-color:var(--accent);
  border-radius:50%;animation:spin 1s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}
.progress-track{width:280px;height:3px;background:var(--border);border-radius:2px;overflow:hidden}
.progress-fill{height:100%;background:linear-gradient(90deg,var(--accent),var(--accent2));
  animation:prog 2.5s ease-in-out infinite alternate}
@keyframes prog{from{width:5%}to{width:95%}}
.poll-txt{color:var(--muted);font-size:11px;letter-spacing:2px;text-transform:uppercase;
  animation:pulse 2.5s ease infinite}
@keyframes pulse{0%,100%{opacity:.3}50%{opacity:1}}
.poll-timer{font-size:12px;color:var(--muted)}

/* Image frame */
.frame{background:var(--card2);border:1px solid var(--border);border-radius:12px;overflow:hidden}
.frame img{width:100%;display:block;border-radius:12px}

/* Actions */
.acts{display:flex;gap:10px;margin-top:12px;flex-wrap:wrap}
.btn-s{flex:1;min-width:120px;padding:10px 16px;border-radius:8px;font-family:var(--mono);
  font-size:11px;letter-spacing:1px;cursor:pointer;border:1px solid var(--border);
  background:var(--card2);color:var(--text);text-align:center;text-decoration:none;
  transition:border-color .2s,background .2s;display:flex;align-items:center;justify-content:center;gap:6px}
.btn-s:hover{border-color:var(--accent);background:var(--card)}
.btn-s.pri{background:linear-gradient(135deg,var(--accent),var(--accent2));border-color:transparent;color:#fff}

/* Error box */
.err-box{background:rgba(248,113,113,.07);border:1px solid rgba(248,113,113,.25);
  border-radius:10px;padding:18px 20px;color:var(--err);font-size:13px;line-height:1.8}
.err-box strong{display:block;margin-bottom:6px}

/* Prompt echo */
.pecho{margin-top:12px;background:var(--bg);border:1px solid var(--border);border-radius:9px;padding:12px 15px}
.lbl2{font-size:10px;letter-spacing:2px;text-transform:uppercase;color:var(--muted);margin-bottom:5px}
.ptxt{font-size:13px;line-height:1.65}

/* History */
.history{margin-top:32px}
.history h3{font-family:var(--serif);font-size:16px;font-style:italic;margin-bottom:14px}
.hist-grid{display:grid;grid-template-columns:repeat(auto-fill,minmax(160px,1fr));gap:10px}
.hist-item{border-radius:9px;overflow:hidden;border:1px solid var(--border);cursor:pointer;
  transition:border-color .2s,transform .2s;position:relative}
.hist-item:hover{border-color:var(--accent);transform:translateY(-2px)}
.hist-item img{width:100%;display:block;aspect-ratio:1;object-fit:cover}
.hist-item .hint{font-size:10px;color:var(--muted);padding:6px 8px;
  background:var(--card2);white-space:nowrap;overflow:hidden;text-overflow:ellipsis}

/* Tips */
.tips{margin-top:28px;padding:18px 20px;background:var(--card);border:1px solid var(--border);
  border-radius:12px;font-size:12px;color:var(--muted);line-height:1.9}
.tips strong{color:var(--accent)}
.tips em{color:var(--text);font-style:normal}

/* Model pills */
.model-pills{display:flex;flex-wrap:wrap;gap:7px;margin-bottom:18px}
.mpill{font-size:10px;letter-spacing:1px;padding:4px 10px;border-radius:100px;
  border:1px solid var(--border);cursor:pointer;color:var(--muted);transition:all .15s;background:transparent}
.mpill:hover{border-color:var(--accent);color:var(--accent)}
.mpill.active{background:rgba(129,140,248,.15);border-color:var(--accent);color:var(--accent)}
.mpill .tag{font-size:9px;color:var(--ok);margin-left:3px}

@keyframes up{from{opacity:0;transform:translateY(14px)}to{opacity:1;transform:none}}
</style>
</head>
<body>
<div class="orb"></div>
<div class="wrap">

<header class="hd">
  <div class="badge"><span class="dot"></span> Puter.js · Gratis Tanpa API Key</div>
  <h1>AI Image Generator</h1>
  <p class="sub">FLUX · Stable Diffusion · DALL-E · Gemini — 100% gratis, tanpa API key</p>
</header>

<div class="info-bar">
  <span class="icon">ℹ️</span>
  <div>
    <strong>Cara kerja:</strong> Menggunakan <a href="https://puter.com" target="_blank">Puter.js</a> — generate gambar langsung di browser Anda, gratis tanpa API key apapun.
    User mungkin diminta login ke akun Puter gratis saat pertama kali. Tidak ada biaya untuk developer maupun user.
  </div>
</div>

<div class="card">

  <!-- Model Selector -->
  <div class="field">
    <label class="lbl">✦ Pilih Model</label>
    <div class="model-pills" id="modelPills">
      <span class="mpill active" data-model="black-forest-labs/flux-schnell">FLUX Schnell <span class="tag">FREE</span></span>
      <span class="mpill" data-model="black-forest-labs/flux-1.1-pro">FLUX 1.1 Pro</span>
      <span class="mpill" data-model="stabilityai/stable-diffusion-xl-base-1.0">Stable Diffusion XL <span class="tag">FREE</span></span>
      <span class="mpill" data-model="stabilityai/stable-diffusion-3-medium">SD 3 Medium</span>
      <span class="mpill" data-model="dall-e-3">DALL-E 3</span>
      <span class="mpill" data-model="gemini-2.5-flash-image-preview">Gemini 2.5 Flash</span>
    </div>
    <input type="hidden" id="selectedModel" value="black-forest-labs/flux-schnell">
    <p class="note" id="modelNote">FLUX Schnell — generasi tercepat, gratis</p>
  </div>

  <!-- Prompt -->
  <div class="field">
    <label class="lbl" for="prompt">✦ Prompt</label>
    <textarea id="prompt" maxlength="800"
      placeholder="a cinematic portrait of a woman in rain, ultra realistic, 8k, dramatic lighting, bokeh background, DSLR photography..."
      oninput="document.getElementById('cc').textContent=this.value.length+'/800'"></textarea>
    <span class="cc" id="cc">0/800</span>
  </div>

  <div class="g2">
    <!-- Aspect ratio -->
    <div class="field">
      <label class="lbl" for="aspect">✦ Ukuran / Ratio</label>
      <select id="aspect">
        <option value="1024x1024">1:1 Square (1024×1024)</option>
        <option value="1280x720">16:9 Landscape (1280×720)</option>
        <option value="720x1280">9:16 Portrait (720×1280)</option>
        <option value="1024x768">4:3 Standard (1024×768)</option>
      </select>
    </div>
    <!-- Quality (DALL-E) -->
    <div class="field" id="qualityField" style="display:none">
      <label class="lbl" for="quality">✦ Kualitas (DALL-E)</label>
      <select id="quality">
        <option value="standard">Standard</option>
        <option value="hd">HD</option>
      </select>
    </div>
  </div>

  <button class="btn-gen" id="genBtn" onclick="generateImage()">⚡ Generate Image</button>
</div>

<!-- Result -->
<div class="result" id="resultArea" style="display:none">
  <div class="r-head">
    <h2 id="resultTitle">Generating...</h2>
    <span class="stat-pill" id="statPill">⏳ Memproses</span>
  </div>
  <div id="resultContent">
    <div class="poll-box" id="loadingBox">
      <div class="spin"></div>
      <div class="progress-track"><div class="progress-fill"></div></div>
      <div class="poll-txt" id="loadTxt">Menghubungi Puter.js...</div>
      <div class="poll-timer" id="timerTxt">0s berlalu</div>
    </div>
  </div>
  <div class="pecho" id="promptEcho" style="display:none">
    <div class="lbl2">Prompt yang digunakan</div>
    <div class="ptxt" id="promptEchoText"></div>
  </div>
</div>

<!-- History -->
<div class="history" id="historySection" style="display:none">
  <h3>Riwayat Generate</h3>
  <div class="hist-grid" id="histGrid"></div>
</div>

<div class="tips">
  <strong>💡 Tips Prompt Realistis:</strong><br>
  Tambahkan: <em>ultra realistic, 8k, photorealistic, DSLR, cinematic lighting, sharp focus</em><br>
  Portrait: <em>natural skin, bokeh background, Canon EF 85mm f/1.4, studio lighting</em><br>
  Landscape: <em>golden hour, volumetric light, hyperdetailed, Hasselblad medium format</em><br><br>
  <strong>🔑 Tentang Puter.js:</strong> Gratis tanpa API key. User mungkin diminta login ke akun Puter gratis saat pertama generate.
  Model bertanda <em style="color:var(--ok)">FREE</em> tidak butuh login sama sekali.
</div>

</div>

<script>
// ── Model info ───────────────────────────────────────────────
const modelInfo = {
  'black-forest-labs/flux-schnell':          { name: 'FLUX Schnell',            note: 'Tercepat, gratis, tidak perlu login' },
  'black-forest-labs/flux-1.1-pro':          { name: 'FLUX 1.1 Pro',            note: 'Kualitas tinggi, butuh login Puter' },
  'stabilityai/stable-diffusion-xl-base-1.0':{ name: 'Stable Diffusion XL',     note: 'Resolusi tinggi, gratis' },
  'stabilityai/stable-diffusion-3-medium':   { name: 'Stable Diffusion 3',      note: 'Kualitas lebih baik, butuh login Puter' },
  'dall-e-3':                                { name: 'DALL-E 3',                 note: 'Prompt adherence terbaik, butuh login Puter' },
  'gemini-2.5-flash-image-preview':          { name: 'Gemini 2.5 Flash Image',  note: 'Model terbaru Google, butuh login Puter' },
};

let history = [];
let currentImageUrl = '';
let timerInterval   = null;

// ── Model pills ──────────────────────────────────────────────
document.querySelectorAll('.mpill').forEach(pill => {
  pill.addEventListener('click', () => {
    document.querySelectorAll('.mpill').forEach(p => p.classList.remove('active'));
    pill.classList.add('active');
    const m = pill.dataset.model;
    document.getElementById('selectedModel').value = m;
    document.getElementById('modelNote').textContent = modelInfo[m]?.note || '';
    // Show quality option hanya untuk DALL-E
    document.getElementById('qualityField').style.display = m.startsWith('dall-e') ? 'block' : 'none';
  });
});

// ── Main generate ────────────────────────────────────────────
async function generateImage() {
  const prompt = document.getElementById('prompt').value.trim();
  if (!prompt) { alert('Masukkan prompt terlebih dahulu!'); return; }

  const model   = document.getElementById('selectedModel').value;
  const aspect  = document.getElementById('aspect').value;
  const quality = document.getElementById('quality').value;
  const [width, height] = aspect.split('x').map(Number);

  // UI state: loading
  const btn = document.getElementById('genBtn');
  btn.disabled = true;
  btn.textContent = '⏳ Generating...';

  document.getElementById('resultArea').style.display = 'block';
  document.getElementById('resultTitle').textContent = 'Generating...';
  document.getElementById('statPill').textContent = '⏳ Memproses';
  document.getElementById('statPill').style.cssText = '';
  document.getElementById('resultContent').innerHTML = `
    <div class="poll-box" id="loadingBox">
      <div class="spin"></div>
      <div class="progress-track"><div class="progress-fill"></div></div>
      <div class="poll-txt" id="loadTxt">Menghubungi Puter.js...</div>
      <div class="poll-timer" id="timerTxt">0s berlalu</div>
    </div>`;
  document.getElementById('promptEcho').style.display  = 'none';
  document.getElementById('promptEchoText').textContent = prompt;

  // Scroll ke result
  document.getElementById('resultArea').scrollIntoView({behavior:'smooth', block:'start'});

  const t0 = Date.now();
  const messages = [
    'Menghubungi Puter.js...','Model sedang bekerja...','Rendering piksel...',
    'Menyelesaikan detail...','Hampir selesai...','Sabar ya, hampir jadi...',
  ];
  let msgIdx = 0;
  const msgInt = setInterval(() => {
    const el = document.getElementById('loadTxt');
    if (el) el.textContent = messages[Math.min(msgIdx++, messages.length-1)];
  }, 4000);
  timerInterval = setInterval(() => {
    const el = document.getElementById('timerTxt');
    if (el) el.textContent = ((Date.now()-t0)/1000).toFixed(0) + 's berlalu';
  }, 1000);

  try {
    // Opsi untuk Puter.js
    const opts = { model };
    if (model.startsWith('dall-e')) {
      opts.quality = quality;
      opts.size    = aspect.replace('x','x'); // e.g. "1024x1024"
    }

    // Generate via Puter.js — returns HTMLImageElement
    const imgEl = await puter.ai.txt2img(prompt, opts);

    clearInterval(msgInt);
    clearInterval(timerInterval);

    const elapsed = ((Date.now()-t0)/1000).toFixed(1);
    const src = imgEl.src || imgEl.getAttribute('src') || '';
    currentImageUrl = src;

    // Tampilkan hasil
    document.getElementById('statPill').textContent = '✓ SELESAI ' + elapsed + 's';
    document.getElementById('statPill').style.color = '#34d399';
    document.getElementById('statPill').style.borderColor = 'rgba(52,211,153,.3)';
    document.getElementById('resultTitle').textContent = 'Hasil Generasi';

    document.getElementById('resultContent').innerHTML = `
      <div class="frame">
        <img src="${src}" alt="Generated Image" id="genImg">
      </div>
      <div class="acts">
        <button class="btn-s pri" onclick="downloadImage()">⬇ Download</button>
        <button class="btn-s" onclick="copyToClipboard()">⧉ Copy URL</button>
        <button class="btn-s" onclick="openNewTab()">↗ Tab Baru</button>
        <button class="btn-s" onclick="resetForm()">↺ Generate Lagi</button>
      </div>`;

    document.getElementById('promptEcho').style.display = 'block';

    // Tambah ke history
    addToHistory(src, prompt);

  } catch (err) {
    clearInterval(msgInt);
    clearInterval(timerInterval);

    const msg = err?.message || String(err);
    document.getElementById('resultContent').innerHTML = `
      <div class="err-box">
        <strong>⚠ Generate Gagal</strong>
        ${escHtml(msg)}<br><br>
        <strong>Kemungkinan solusi:</strong><br>
        • Model ini butuh login akun Puter — coba model <strong>FLUX Schnell</strong> atau <strong>SD XL</strong> (gratis tanpa login)<br>
        • Coba refresh halaman dan generate ulang<br>
        • Pastikan koneksi internet stabil
      </div>`;
    document.getElementById('statPill').textContent = '⚠ Error';
    document.getElementById('statPill').style.color = '#f87171';
    document.getElementById('resultTitle').textContent = 'Generate Gagal';
  }

  btn.disabled = false;
  btn.textContent = '⚡ Generate Image';
}

// ── Helpers ──────────────────────────────────────────────────
function escHtml(s){ return s.replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;') }

function downloadImage() {
  const img = document.getElementById('genImg');
  if (!img) return;
  const a = document.createElement('a');
  a.href = img.src;
  a.download = 'ai-image-' + Date.now() + '.png';
  a.target = '_blank';
  a.click();
}

function copyToClipboard() {
  const img = document.getElementById('genImg');
  if (!img) return;
  navigator.clipboard.writeText(img.src).then(() => {
    const btns = document.querySelectorAll('.btn-s');
    btns.forEach(b => { if (b.textContent.includes('Copy')) { b.textContent = '✓ Tersalin!'; setTimeout(()=>b.textContent='⧉ Copy URL', 2000); }});
  });
}

function openNewTab() {
  const img = document.getElementById('genImg');
  if (img) window.open(img.src, '_blank');
}

function resetForm() {
  document.getElementById('resultArea').style.display = 'none';
  document.getElementById('prompt').focus();
  window.scrollTo({top:0, behavior:'smooth'});
}

function addToHistory(src, prompt) {
  history.unshift({src, prompt});
  if (history.length > 8) history = history.slice(0,8);
  renderHistory();
}

function renderHistory() {
  const sec  = document.getElementById('historySection');
  const grid = document.getElementById('histGrid');
  if (history.length === 0) { sec.style.display='none'; return; }
  sec.style.display = 'block';
  grid.innerHTML = history.map(h => `
    <div class="hist-item" onclick="window.open('${h.src}','_blank')">
      <img src="${h.src}" alt="history" loading="lazy">
      <div class="hint" title="${escHtml(h.prompt)}">${escHtml(h.prompt)}</div>
    </div>`).join('');
}

// Enter key submit
document.getElementById('prompt').addEventListener('keydown', e => {
  if (e.ctrlKey && e.key === 'Enter') generateImage();
});
</script>
</body>
</html>
