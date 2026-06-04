<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reflex Punk — Lobby</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Black+Ops+One&family=Rajdhani:wght@400;500;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
<style>
:root {
  --pink: #f72585; --cyan: #4cc9f0; --purple: #7209b7;
  --dark: #060608; --gold: #ffd700; --silver: #c0c0c0;
}
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html, body { width:100%; height:100%; overflow:hidden; background:var(--dark); color:#fff; font-family:'Rajdhani',sans-serif; }
body::after { content:""; position:fixed; inset:0; background:repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(0,0,0,.12) 2px,rgba(0,0,0,.12) 4px); pointer-events:none; z-index:9999; }
#bgCanvas { position:fixed; inset:0; width:100%; height:100%; z-index:0; }
.electric-frame { position:fixed; inset:0; z-index:8; pointer-events:none; animation:borderPulse 2.5s ease-in-out infinite; }
@keyframes borderPulse { 0%,100%{box-shadow:inset 0 0 40px rgba(247,37,133,.25),inset 0 0 80px rgba(76,201,240,.1);} 50%{box-shadow:inset 0 0 80px rgba(247,37,133,.55),inset 0 0 140px rgba(76,201,240,.25);} }
.bracket { position:fixed; width:46px; height:46px; z-index:20; opacity:.6; }
.bracket.tl { top:18px; left:18px; border-top:2px solid var(--cyan); border-left:2px solid var(--cyan); }
.bracket.tr { top:18px; right:18px; border-top:2px solid var(--pink); border-right:2px solid var(--pink); }
.bracket.bl { bottom:18px; left:18px; border-bottom:2px solid var(--pink); border-left:2px solid var(--pink); }
.bracket.br { bottom:18px; right:18px; border-bottom:2px solid var(--cyan); border-right:2px solid var(--cyan); }
.layout { position:relative; z-index:10; width:100%; height:100vh; display:grid; grid-template-columns:1fr 320px; }
.center { display:flex; flex-direction:column; align-items:center; justify-content:center; padding:20px; }
.title-wrap { position:relative; text-align:center; margin-bottom:6px; user-select:none; }
.title-main { font-family:'Black Ops One',sans-serif; font-size:clamp(54px,9vw,100px); letter-spacing:6px; line-height:.88; color:#fff; text-shadow:0 0 40px rgba(247,37,133,.9),0 0 80px rgba(247,37,133,.4); animation:titleGlitch 4s infinite; }
.title-main span { color:var(--pink); }
@keyframes titleGlitch { 0%,88%,100%{transform:translate(0);} 89%{transform:translate(-4px,2px);filter:hue-rotate(90deg);} 90%{transform:translate(4px,-2px);filter:hue-rotate(180deg);} 91%{transform:translate(-2px,4px);filter:none;} 92%{transform:translate(0);} }
.title-ghost { position:absolute; top:0; left:0; right:0; font-family:'Black Ops One',sans-serif; font-size:clamp(54px,9vw,100px); letter-spacing:6px; line-height:.88; pointer-events:none; }
.title-ghost.g1 { color:var(--cyan); animation:ghost1 4s infinite; mix-blend-mode:screen; }
.title-ghost.g2 { color:var(--pink); animation:ghost2 4s infinite; mix-blend-mode:screen; }
@keyframes ghost1 { 0%,87%,100%{opacity:0;transform:translate(0);}88%{opacity:.7;transform:translate(-7px,0);}89%{opacity:0;}94%{opacity:.4;transform:translate(4px,2px);}95%{opacity:0;} }
@keyframes ghost2 { 0%,87%,100%{opacity:0;transform:translate(0);}88%{opacity:.6;transform:translate(7px,0);}89%{opacity:0;}93%{opacity:.5;transform:translate(-4px,-2px);}94%{opacity:0;} }
.subtitle { font-family:'Share Tech Mono',monospace; font-size:14px; letter-spacing:7px; text-transform:uppercase; color:var(--cyan); margin-top:8px; margin-bottom:24px; text-shadow:0 0 20px rgba(76,201,240,.7); animation:subPulse 3s ease-in-out infinite; }
@keyframes subPulse { 0%,100%{opacity:1;} 50%{opacity:.55;} }
.divider { display:flex; align-items:center; gap:10px; margin-bottom:20px; width:340px; max-width:90%; }
.div-line { flex:1; height:1px; background:linear-gradient(90deg,transparent,var(--pink),transparent); }
.div-icon { color:var(--pink); font-size:16px; animation:spin 5s linear infinite; }
@keyframes spin { from{transform:rotate(0)} to{transform:rotate(360deg)} }
.song-badge { font-family:'Share Tech Mono',monospace; font-size:11px; letter-spacing:3px; text-transform:uppercase; color:var(--pink); opacity:.8; margin-bottom:10px; height:16px; }
.hud-row { display:flex; gap:20px; margin-bottom:22px; align-items:center; }
.hud-block { display:flex; flex-direction:column; gap:4px; align-items:center; }
.hud-label { font-family:'Share Tech Mono',monospace; font-size:10px; letter-spacing:3px; color:#666; text-transform:uppercase; }
.hud-bar-outer { width:110px; height:8px; border:1px solid #2a2a2a; background:#0d0d0d; overflow:hidden; }
.hud-bar-inner { height:100%; animation:barGlow 2s ease-in-out infinite alternate; }
.bar-pink .hud-bar-inner { background:linear-gradient(90deg,var(--pink),#b5179e); width:85%; }
.bar-cyan .hud-bar-inner { background:linear-gradient(90deg,var(--cyan),#4361ee); width:72%; }
.hud-val { font-family:'Black Ops One',sans-serif; font-size:22px; color:#fff; letter-spacing:2px; }
@keyframes barGlow { 0%{filter:brightness(1);} 100%{filter:brightness(1.7) drop-shadow(0 0 5px currentColor);} }
.eq { display:flex; align-items:flex-end; gap:3px; height:28px; }
.eq-bar { width:4px; background:var(--pink); border-radius:2px 2px 0 0; animation:eqBeat .5s ease-in-out infinite alternate; }
.eq-bar:nth-child(1){animation-duration:.4s;}.eq-bar:nth-child(2){animation-duration:.6s;animation-delay:.1s;}.eq-bar:nth-child(3){animation-duration:.35s;animation-delay:.05s;}.eq-bar:nth-child(4){animation-duration:.5s;animation-delay:.2s;}.eq-bar:nth-child(5){animation-duration:.45s;animation-delay:.15s;}.eq-bar:nth-child(6){animation-duration:.55s;animation-delay:.08s;}.eq-bar:nth-child(7){animation-duration:.38s;animation-delay:.25s;}
.eq-bar.paused { height:3px !important; animation:none; }
@keyframes eqBeat { from{height:4px} to{height:26px} }
.song-progress-wrap { width:320px; max-width:90%; margin-bottom:28px; }
.song-progress-track { width:100%; height:3px; background:#111; border:1px solid #1e1e1e; overflow:hidden; }
.song-progress-fill { height:100%; background:linear-gradient(90deg,var(--pink),var(--cyan)); width:0%; transition:width .5s linear; }
.song-time-row { display:flex; justify-content:space-between; margin-top:4px; font-family:'Share Tech Mono',monospace; font-size:10px; letter-spacing:2px; color:#3a3a3a; }
.start-btn { position:relative; padding:18px 70px; font-family:'Black Ops One',sans-serif; font-size:24px; letter-spacing:6px; text-transform:uppercase; background:transparent; color:#fff; border:none; cursor:pointer; outline:none; transition:transform .1s; margin-bottom:16px; }
.start-btn:active { transform:scale(.97); }
.btn-bg { position:absolute; inset:0; background:var(--pink); clip-path:polygon(10px 0,100% 0,calc(100% - 10px) 100%,0 100%); animation:btnGlow 1.8s ease-in-out infinite; }
@keyframes btnGlow { 0%,100%{box-shadow:0 0 25px rgba(247,37,133,.7),0 0 50px rgba(247,37,133,.3);}50%{box-shadow:0 0 60px rgba(247,37,133,1),0 0 100px rgba(247,37,133,.5);} }
.start-btn:hover .btn-bg { background:#ff006e; }
.btn-text { position:relative; z-index:2; display:flex; align-items:center; gap:12px; }
.btn-arrow { animation:arrowBounce .8s ease-in-out infinite alternate; }
@keyframes arrowBounce { from{transform:translateX(-5px)} to{transform:translateX(5px)} }
/* MUSIC CONTROLS */
.music-controls { position:fixed; top:18px; left:50%; transform:translateX(-50%); z-index:50; display:flex; gap:8px; align-items:center; flex-wrap:wrap; justify-content:center; }
.ctrl-btn { background:rgba(0,0,0,.75); border:1px solid #2a2a2a; color:var(--cyan); padding:6px 16px; font-family:'Share Tech Mono',monospace; font-size:11px; font-weight:700; letter-spacing:2px; cursor:pointer; text-transform:uppercase; transition:all .2s; }
.ctrl-btn:hover { border-color:var(--cyan); background:rgba(76,201,240,.1); }
.vol-wrap { display:flex; align-items:center; gap:6px; }
.vol-wrap label { font-family:'Share Tech Mono',monospace; font-size:10px; letter-spacing:2px; color:#444; text-transform:uppercase; }
input[type=range]#volSlider { -webkit-appearance:none; width:70px; height:3px; background:#1e1e1e; outline:none; border:none; cursor:pointer; }
input[type=range]#volSlider::-webkit-slider-thumb { -webkit-appearance:none; width:12px; height:12px; background:var(--pink); border-radius:50%; cursor:pointer; }
.track-label { font-family:'Share Tech Mono',monospace; font-size:10px; letter-spacing:2px; color:#555; text-transform:uppercase; }
/* LEADERBOARD */
.lb-panel { position:relative; z-index:10; background:linear-gradient(180deg,rgba(6,6,8,.98) 0%,rgba(12,4,20,.98) 100%); border-left:1px solid rgba(247,37,133,.3); display:flex; flex-direction:column; overflow:hidden; }
.lb-panel::before { content:""; position:absolute; top:0; left:0; right:0; height:2px; background:linear-gradient(90deg,transparent,var(--pink),var(--cyan),transparent); animation:lbTopGlow 2s ease-in-out infinite alternate; }
@keyframes lbTopGlow { 0%{opacity:.6;} 100%{opacity:1;filter:drop-shadow(0 0 4px var(--pink));} }
.lb-header { padding:20px 18px 14px; border-bottom:1px solid rgba(247,37,133,.2); flex-shrink:0; }
.lb-title { font-family:'Black Ops One',sans-serif; font-size:18px; letter-spacing:4px; color:var(--pink); text-shadow:0 0 20px rgba(247,37,133,.6); display:flex; align-items:center; gap:10px; margin-bottom:4px; }
.lb-subtitle { font-family:'Share Tech Mono',monospace; font-size:10px; letter-spacing:3px; color:#444; text-transform:uppercase; }
.lb-live-dot { width:6px; height:6px; border-radius:50%; background:#0f0; box-shadow:0 0 6px #0f0; animation:livePulse .8s ease-in-out infinite alternate; }
@keyframes livePulse { from{opacity:1} to{opacity:.3} }
.lb-list { flex:1; overflow-y:auto; overflow-x:hidden; scrollbar-width:thin; scrollbar-color:rgba(247,37,133,.3) transparent; padding:8px 0; }
.lb-list::-webkit-scrollbar { width:3px; }
.lb-list::-webkit-scrollbar-thumb { background:rgba(247,37,133,.4); border-radius:2px; }
.lb-entry { display:grid; grid-template-columns:36px 1fr auto; align-items:center; gap:8px; padding:6px 16px; border-bottom:1px solid rgba(255,255,255,.025); transition:background .2s; }
.lb-entry:hover { background:rgba(247,37,133,.05); }
.lb-entry.rank-1 { background:linear-gradient(90deg,rgba(255,215,0,.08),transparent); border-bottom:1px solid rgba(255,215,0,.2); padding:10px 16px; }
.lb-entry.rank-2 { background:linear-gradient(90deg,rgba(192,192,192,.07),transparent); border-bottom:1px solid rgba(192,192,192,.15); padding:9px 16px; }
.lb-entry.rank-3 { background:linear-gradient(90deg,rgba(205,127,50,.06),transparent); border-bottom:1px solid rgba(205,127,50,.15); }
.lb-entry.rank-4to10 { background:linear-gradient(90deg,rgba(192,192,192,.03),transparent); }
.lb-rank { font-family:'Black Ops One',sans-serif; font-size:13px; text-align:center; display:flex; flex-direction:column; align-items:center; gap:1px; }
.lb-rank .num { color:#444; font-size:11px; }
.rank-1 .lb-rank .num { color:var(--gold); }
.rank-2 .lb-rank .num { color:var(--silver); }
.rank-3 .lb-rank .num { color:#cd7f32; }
.rank-4to10 .lb-rank .num { color:var(--silver); }
.trophy-icon { font-size:16px; line-height:1; }
.rank-1 .trophy-icon { filter:drop-shadow(0 0 6px gold); }
.rank-2 .trophy-icon { filter:drop-shadow(0 0 4px silver); }
.rank-3 .trophy-icon { filter:drop-shadow(0 0 4px #cd7f32); }
.rank-4to10 .trophy-icon { font-size:13px; }
.lb-info { display:flex; flex-direction:column; gap:1px; min-width:0; }
.lb-name { font-family:'Rajdhani',sans-serif; font-weight:700; font-size:13px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; color:#ddd; }
.rank-1 .lb-name { color:var(--gold); font-size:15px; text-shadow:0 0 8px rgba(255,215,0,.5); }
.rank-2 .lb-name { color:var(--silver); font-size:14px; }
.rank-3 .lb-name { color:#cd7f32; }
.rank-4to10 .lb-name { color:var(--silver); }
.lb-rank-label { font-family:'Share Tech Mono',monospace; font-size:9px; letter-spacing:1px; color:#444; text-transform:uppercase; }
.rank-1 .lb-rank-label { color:rgba(255,215,0,.6); }
.lb-score { font-family:'Share Tech Mono',monospace; font-size:12px; text-align:right; white-space:nowrap; color:#555; }
.rank-1 .lb-score { color:rgba(255,215,0,.9); font-size:14px; }
.rank-2 .lb-score { color:rgba(192,192,192,.8); font-size:13px; }
.rank-3 .lb-score { color:rgba(205,127,50,.8); }
.rank-4to10 .lb-score { color:rgba(192,192,192,.5); font-size:11px; }
.score-pts { font-size:9px; letter-spacing:1px; color:#333; display:block; text-align:right; }
.rank-1 .score-pts { color:rgba(255,215,0,.4); }
.lb-separator { margin:6px 16px; height:1px; background:linear-gradient(90deg,transparent,rgba(255,255,255,.1),transparent); position:relative; }
.lb-separator::after { content:"TOP 50"; position:absolute; top:-7px; left:50%; transform:translateX(-50%); font-family:'Share Tech Mono',monospace; font-size:9px; letter-spacing:2px; color:#333; background:rgba(6,6,8,1); padding:0 8px; }
.lb-footer { padding:12px 16px; border-top:1px solid rgba(247,37,133,.15); flex-shrink:0; }
.lb-my-label { font-family:'Share Tech Mono',monospace; font-size:9px; letter-spacing:2px; color:var(--pink); text-transform:uppercase; margin-bottom:4px; }
.lb-my-score { display:grid; grid-template-columns:36px 1fr auto; align-items:center; gap:8px; background:rgba(247,37,133,.08); padding:8px 10px; border:1px solid rgba(247,37,133,.2); }
.lb-my-rank-num { font-family:'Black Ops One',sans-serif; font-size:13px; color:var(--pink); text-align:center; }
.bottom-hud { position:fixed; bottom:14px; left:50%; transform:translateX(-50%); display:flex; gap:28px; z-index:20; font-family:'Share Tech Mono',monospace; font-size:11px; letter-spacing:3px; color:#333; text-transform:uppercase; }
.bottom-hud span { transition:color .3s; }
.bottom-hud span.active { color:var(--pink); text-shadow:0 0 8px var(--pink); }
.tag-left,.tag-right { position:fixed; bottom:44px; font-family:'Share Tech Mono',monospace; font-size:11px; letter-spacing:3px; opacity:.3; text-transform:uppercase; }
.tag-left { left:20px; color:var(--pink); transform:rotate(-15deg); }
.tag-right { right:340px; color:var(--cyan); transform:rotate(12deg); }
#flashOverlay { position:fixed; inset:0; z-index:9998; background:var(--pink); opacity:0; pointer-events:none; }
</style>
</head>
<body>

{{-- ═══════════════════════════════════════════════════════════
     AUDIO — Gunakan file lokal di public/audio/ (paling stabil)
     Cara download track:
       1. Buka: https://freemusicarchive.org/music/holiznacc0/
       2. Download "Punk.mp3" lalu taruh di: public/audio/punk.mp3
       3. Ulangi untuk track lain, sesuaikan nama di TRACKS JS di bawah
     Atau upload 1 file MP3 apapun ke public/audio/track1.mp3
══════════════════════════════════════════════════════════════ --}}
<audio id="bgAudio" preload="auto"></audio>

<canvas id="bgCanvas"></canvas>
<div class="electric-frame"></div>
<div id="flashOverlay"></div>
<div class="bracket tl"></div>
<div class="bracket tr"></div>
<div class="bracket bl"></div>
<div class="bracket br"></div>

{{-- MUSIC CONTROLS --}}
<div class="music-controls">
  <button class="ctrl-btn" id="prevBtn" onclick="prevTrack()" title="Track Sebelumnya">◀◀</button>
  <button class="ctrl-btn" id="musicBtn" onclick="toggleMusic()">▶ PLAY</button>
  <button class="ctrl-btn" id="nextBtn" onclick="nextTrack()" title="Track Berikutnya">▶▶</button>
  <div class="vol-wrap">
    <label>VOL</label>
    <input type="range" id="volSlider" min="0" max="100" value="60" oninput="setVol(this.value)">
  </div>
  <span class="track-label" id="trackLabel">—</span>
</div>

<div class="tag-left">EST. 2025</div>
<div class="tag-right">NO RULES</div>

<div class="layout">
  {{-- CENTER: LOBBY --}}
  <div class="center">
    <div class="title-wrap">
      <div class="title-ghost g1">REFLEX<br><span>PUNK</span></div>
      <div class="title-ghost g2">REFLEX<br><span>PUNK</span></div>
      <div class="title-main">REFLEX<br><span>PUNK</span></div>
    </div>
    <div class="subtitle">From Class IF2b Presents </div>
    <div class="divider">
      <div class="div-line"></div>
      <div class="div-icon">✦</div>
      <div class="div-line"></div>
    </div>
    <div class="song-badge" id="songBadge">♪ CLICK TO PLAY</div>
    <div class="hud-row">
      <div class="hud-block bar-pink">
        <div class="hud-label">Reflex</div>
        <div class="hud-bar-outer"><div class="hud-bar-inner"></div></div>
        <div class="hud-val">85</div>
      </div>
      <div class="eq" id="eq">
        <div class="eq-bar paused"></div><div class="eq-bar paused"></div>
        <div class="eq-bar paused"></div><div class="eq-bar paused"></div>
        <div class="eq-bar paused"></div><div class="eq-bar paused"></div>
        <div class="eq-bar paused"></div>
      </div>
      <div class="hud-block bar-cyan">
        <div class="hud-label">Power</div>
        <div class="hud-bar-outer"><div class="hud-bar-inner"></div></div>
        <div class="hud-val">72</div>
      </div>
    </div>
    <div class="song-progress-wrap">
      <div class="song-progress-track">
        <div class="song-progress-fill" id="songProgress"></div>
      </div>
      <div class="song-time-row">
        <span id="timeElapsed">0:00</span>
        <span id="songSection">PRESS PLAY</span>
        <span id="timeTotal">--:--</span>
      </div>
    </div>
    <button class="start-btn" onclick="startGame()">
      <div class="btn-bg"></div>
      <div class="btn-text"><span class="btn-arrow">▶</span> START GAME</div>
    </button>
  </div>

  {{-- RIGHT: LEADERBOARD --}}
  <div class="lb-panel">
    <div class="lb-header">
      <div class="lb-title"><div class="lb-live-dot"></div>LEADERBOARD</div>
      <div class="lb-subtitle">Top 50 Global Players</div>
    </div>
    <div class="lb-list" id="lbList"></div>
    <div class="lb-footer">
      <div class="lb-my-label">Your Rank</div>
      <div class="lb-my-score">
        <div class="lb-my-rank-num" id="myRankNum">#--</div>
        <div class="lb-info">
          <div class="lb-name" style="color:var(--pink)">{{ auth()->user()->name ?? 'YOU' }}</div>
          <div class="lb-rank-label">Current Session</div>
        </div>
        <div class="lb-score" style="color:var(--pink)">
          <span id="myScoreDisplay">0</span>
          <span class="score-pts">PTS</span>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="bottom-hud">
  <span id="s1" class="active">ROUND 1</span>
  <span>●</span>
  <span id="s3">HI-SCORE: <span id="hiScoreVal">0</span></span>
  <span>●</span>
  <span id="s5">INSERT COIN</span>
</div>

<script>
'use strict';

// ════════════════════════════════════════════════════════════════
//  TRACK LIST
//  - Prioritas 1: file lokal Laravel (public/audio/) — TIDAK kena CORS
//  - Prioritas 2: fallback CDN public domain (Wikimedia / archive.org)
//
//  CARA PAKAI FILE LOKAL (DIREKOMENDASIKAN):
//    Download MP3 gratis dari https://freemusicarchive.org/music/holiznacc0/
//    Simpan ke: public/audio/punk1.mp3, public/audio/punk2.mp3, dst.
//    Lalu pastikan nama file sesuai di kolom 'local' di bawah.
// ════════════════════════════════════════════════════════════════
const TRACKS = [
  {
    name   : '♪ owls eye crust',
    artist : 'bitbasic',
    // File lokal (paling reliable — tidak kena CORS)
    local  : '{{ asset("audio/punk1.mp3") }}',
    // Fallback: Wikimedia Commons — public domain, CORS terbuka
    cdn    : 'https://upload.wikimedia.org/wikipedia/commons/transcoded/6/6e/Punk_beat.ogg/Punk_beat.ogg.mp3'
  },
  {
    name   : '♪ The lack of anything good',
    artist : 'bitbasic',
    local  : '{{ asset("audio/punk2.mp3") }}',
    cdn    : 'https://upload.wikimedia.org/wikipedia/commons/transcoded/4/4e/Metal_guitar.ogg/Metal_guitar.ogg.mp3'
  },
  {
    name   : '♪ pixel bliss',
    artist : 'Dirk Dehler',
    local  : '{{ asset("audio/punk3.mp3") }}',
    cdn    : 'https://upload.wikimedia.org/wikipedia/commons/transcoded/6/6e/Punk_beat.ogg/Punk_beat.ogg.mp3'
  },
];

// ════════════════════════════════════════════════════════════════
//  AUDIO ENGINE — NATIVE <audio> ELEMENT (TANPA Web Audio API)
//  Tidak ada bug AudioContext, tidak ada race condition
// ════════════════════════════════════════════════════════════════
const audio      = document.getElementById('bgAudio');
let curIdx       = 0;
let isPlaying    = false;
let progInterval = null;
let srcLoaded    = false;
let userActivated = false; // sudah pernah klik?

audio.volume = 0.6;
audio.loop   = true;

function fmt(s) {
  if (!isFinite(s) || s < 0) return '--:--';
  return Math.floor(s/60) + ':' + String(Math.floor(s%60)).padStart(2,'0');
}
function setEq(active) {
  document.querySelectorAll('.eq-bar').forEach(b =>
    active ? b.classList.remove('paused') : b.classList.add('paused')
  );
}
function setBadge(txt)   { document.getElementById('songBadge').textContent   = txt; }
function setSection(txt) { document.getElementById('songSection').textContent = txt; }
function setLabel(txt)   { document.getElementById('trackLabel').textContent  = txt; }
function setBtnText(txt) { document.getElementById('musicBtn').textContent    = txt; }
function setVol(v)       { audio.volume = v / 100; }

function startProgress() {
  clearInterval(progInterval);
  progInterval = setInterval(() => {
    if (!audio.duration) return;
    const pct = (audio.currentTime / audio.duration) * 100;
    document.getElementById('songProgress').style.width = pct.toFixed(1) + '%';
    document.getElementById('timeElapsed').textContent  = fmt(audio.currentTime);
    document.getElementById('timeTotal').textContent    = fmt(audio.duration);
  }, 300);
}
function stopProgress() { clearInterval(progInterval); }

function doPlay() {
  audio.play().then(() => {
    isPlaying = true;
    userActivated = true;
    setEq(true);
    startProgress();
    setBtnText('⏸ PAUSE');
    setSection(TRACKS[curIdx].artist.toUpperCase());
    const gate = document.getElementById('autoplayGate');
    if (gate) gate.remove();
  }).catch(() => {});
}

function pause() {
  audio.pause();
  isPlaying = false;
  setEq(false);
  stopProgress();
  setBtnText('▶ PLAY');
  setSection('PAUSED');
}

function toggleMusic() { isPlaying ? pause() : doPlay(); }

function resetProgressUI() {
  setEq(false);
  stopProgress();
  document.getElementById('songProgress').style.width = '0%';
  document.getElementById('timeElapsed').textContent  = '0:00';
  document.getElementById('timeTotal').textContent    = '--:--';
}

// ── Core: load src, lalu play jika userActivated ──────────
function trySource(src, onFail) {
  audio.src = src;
  audio.load();

  const onError = () => {
    audio.removeEventListener('error',   onError);
    audio.removeEventListener('canplay', onReady);
    onFail();
  };
  const onReady = () => {
    audio.removeEventListener('error',   onError);
    audio.removeEventListener('canplay', onReady);
    srcLoaded = true;
    setSection(TRACKS[curIdx].artist.toUpperCase());
    const gate = document.getElementById('autoplayGate');
    if (gate) {
      // Belum diaktivasi user — update hint teks
      gate.querySelector('.gate-text').textContent = '▶  CLICK ANYWHERE TO START';
    } else {
      // Gate sudah dihapus = user sudah pernah klik → langsung play
      doPlay();
    }
  };

  audio.addEventListener('error',   onError, { once: true });
  audio.addEventListener('canplay', onReady, { once: true });
}

function loadAndPlay(idx) {
  const t = TRACKS[idx];
  if (!t) return;
  curIdx    = idx;
  srcLoaded = false;
  audio.pause();
  audio.removeAttribute('src');
  audio.load();
  setBadge(t.name);
  setLabel(t.artist);
  setSection('LOADING...');
  resetProgressUI();

  trySource(t.local, () => {
    trySource(t.cdn, () => {
      setSection('NO AUDIO FILE');
      setBadge('♪ OFFLINE MODE');
      setLabel('Taruh MP3 di public/audio/');
    });
  });
}

function prevTrack() {
  loadAndPlay((curIdx - 1 + TRACKS.length) % TRACKS.length);
}

function nextTrack() {
  loadAndPlay((curIdx + 1) % TRACKS.length);
}

audio.addEventListener('play',  () => { setEq(true);  startProgress(); setBtnText('⏸ PAUSE'); isPlaying = true; });
audio.addEventListener('pause', () => { setEq(false); stopProgress();  setBtnText('▶ PLAY');  isPlaying = false; });
audio.addEventListener('ended', () => { nextTrack(); });

// ── Overlay: klik pertama = user gesture → play ───────────
const gate = document.createElement('div');
gate.id = 'autoplayGate';
Object.assign(gate.style, {
  position: 'fixed', inset: '0', zIndex: '99999',
  display: 'flex', alignItems: 'center', justifyContent: 'center',
  cursor: 'pointer', background: 'transparent'
});
gate.innerHTML = `<div class="gate-text" style="
  position:fixed; bottom:80px; left:50%; transform:translateX(-50%);
  font-family:'Share Tech Mono',monospace; font-size:11px;
  letter-spacing:4px; color:rgba(247,37,133,0.5);
  text-transform:uppercase; pointer-events:none;
  animation:subPulse 1.5s ease-in-out infinite;
">▶  LOADING MUSIC...</div>`;
document.body.appendChild(gate);

gate.addEventListener('click', function() {
  userActivated = true;
  if (srcLoaded) {
    doPlay(); // doPlay() hapus gate via .remove()
  } else {
    // Audio belum siap — tunggu onReady, lalu dia panggil doPlay()
    // onReady cek: gate tidak ada → doPlay(). Tapi gate masih ada saat ini,
    // jadi hapus gate dulu supaya onReady tahu user sudah klik
    gate.remove();
    // onReady akan cek gate === null → doPlay()
  }
}, { once: true });

// ── Load random track ─────────────────────────────────────
curIdx = Math.floor(Math.random() * TRACKS.length);
loadAndPlay(curIdx);

// ════════════════════════════════════════════════════════════════
//  BACKGROUND CANVAS
// ════════════════════════════════════════════════════════════════
const canvas = document.getElementById('bgCanvas');
const ctx    = canvas.getContext('2d');
function resize() { canvas.width = innerWidth; canvas.height = innerHeight; }
resize(); window.addEventListener('resize', resize);

const particles = Array.from({length:90}, () => ({
  x:Math.random()*innerWidth, y:Math.random()*innerHeight,
  vx:(Math.random()-.5)*.5,  vy:(Math.random()-.5)*.5,
  size:Math.random()*2+.5,
  color:Math.random()>.5?'#f72585':'#4cc9f0',
  alpha:Math.random()*.5+.1, twinkle:Math.random()*Math.PI*2
}));
const sprays = Array.from({length:12}, () => ({
  x:Math.random()*innerWidth, y:Math.random()*innerHeight,
  r:Math.random()*150+50,
  color:['#f72585','#4cc9f0','#7209b7','#ff006e','#3a0ca3','#4361ee'][Math.floor(Math.random()*6)],
  alpha:Math.random()*.06+.015
}));

function drawGrid(t) {
  const sp=50, off=(t*.3)%sp;
  ctx.strokeStyle='rgba(247,37,133,.04)'; ctx.lineWidth=.5;
  for(let x=-sp;x<canvas.width+sp;x+=sp){ctx.beginPath();ctx.moveTo(x+off,0);ctx.lineTo(x+off,canvas.height);ctx.stroke();}
  for(let y=-sp;y<canvas.height+sp;y+=sp){ctx.beginPath();ctx.moveTo(0,y+off);ctx.lineTo(canvas.width,y+off);ctx.stroke();}
}
function drawLightning() {
  ctx.save(); ctx.strokeStyle='#4cc9f0'; ctx.lineWidth=1; ctx.globalAlpha=.35; ctx.shadowColor='#4cc9f0'; ctx.shadowBlur=10;
  ctx.beginPath(); let cx=Math.random()*canvas.width,cy=0; ctx.moveTo(cx,0);
  while(cy<canvas.height){cy+=Math.random()*60+30;cx+=(Math.random()-.5)*60;ctx.lineTo(cx,cy);}
  ctx.stroke(); ctx.restore();
}
let animT=0;
(function loop(){
  animT+=.5; ctx.clearRect(0,0,canvas.width,canvas.height);
  sprays.forEach(s=>{ctx.save();ctx.globalAlpha=s.alpha;ctx.beginPath();ctx.arc(s.x,s.y,s.r,0,Math.PI*2);ctx.fillStyle=s.color;ctx.fill();ctx.restore();});
  drawGrid(animT);
  particles.forEach(p=>{
    p.twinkle+=.05; p.x+=p.vx; p.y+=p.vy;
    if(p.x<0)p.x=canvas.width; if(p.x>canvas.width)p.x=0;
    if(p.y<0)p.y=canvas.height; if(p.y>canvas.height)p.y=0;
    const a=p.alpha*(.5+.5*Math.sin(p.twinkle));
    ctx.save();ctx.globalAlpha=a;ctx.fillStyle=p.color;ctx.shadowColor=p.color;ctx.shadowBlur=4;
    ctx.beginPath();ctx.arc(p.x,p.y,p.size,0,Math.PI*2);ctx.fill();ctx.restore();
  });
  if(Math.random()<.012) drawLightning();
  requestAnimationFrame(loop);
})();


// ════════════════════════════════════════════════════════════════
//  LEADERBOARD
// ════════════════════════════════════════════════════════════════
const mockPlayers=[
  {name:"Fauzannnn69",score:142800},{name:"Rifky_Skuyy",score:138400},
  {name:"Dina30",score:127600},{name:"Banny_Diem_Nganyut",score:118200},
  {name:"Ale_Balak12",score:112500},{name:"Budak_Gilo456",score:108900},
  {name:"MDP_Kampus_B",score:103400},{name:"MDP_kampus_A",score:99800},
  {name:"AOWKODKWAODKAWODKOAW",score:94200},{name:"HHAHHAHAHAHAH",score:89700},
  {name:"YAHHHH_KALAHHHH",score:85100},{name:"GA_TAU_MALES",score:81300},
  {name:"RedPulse",score:78600},{name:"BlueHaze",score:75200},
  {name:"StormKick",score:72400},{name:"TurboFist",score:69100},
  {name:"VoidStrike",score:66800},{name:"PhantomHit",score:64200},
  {name:"OmegaDash",score:61500},{name:"QuickSlash",score:59300},
  {name:"NightOwl42",score:57800},{name:"FrostBite",score:55200},
  {name:"DarkPulsar",score:52900},{name:"Thunderclap",score:50400},
  {name:"AcidRain",score:48700},{name:"MagnumForce",score:46900},
  {name:"StarBreaker",score:44500},{name:"CosmicJab",score:42200},
  {name:"ZeroGravity",score:40100},{name:"TechKnockout",score:38700},
  {name:"WarpSpeed7",score:37200},{name:"NeonShadow",score:35600},
  {name:"MetalPunch",score:34100},{name:"LightBurst",score:32800},
  {name:"FireReaction",score:31400},{name:"ColdSnap",score:30100},
  {name:"BlazeRunner",score:28900},{name:"PulseDriver",score:27600},
  {name:"Cyclone99",score:26400},{name:"ArcadeKing",score:25100},
  {name:"RetroPlayer",score:24200},{name:"StreetCode",score:22900},
  {name:"NightFall",score:21700},{name:"PixelDrift",score:20600},
  {name:"SyncBeat",score:19500},{name:"RiftBreaker",score:18400},
  {name:"LazerBeat",score:17300},{name:"CodeFighter",score:16200},
  {name:"GlitchKing",score:15100},{name:"ChromeAxe",score:14200},
];

(function buildLeaderboard(){
  const list=document.getElementById('lbList'); let html='';
  mockPlayers.forEach((p,i)=>{
    const rank=i+1;
    let cls='lb-entry',trophy='',rankLabel='';
    if(rank===1){cls+=' rank-1';trophy='🏆';rankLabel='CHAMPION';}
    else if(rank===2){cls+=' rank-2';trophy='🥈';rankLabel='2ND PLACE';}
    else if(rank===3){cls+=' rank-3';trophy='🥉';rankLabel='3RD PLACE';}
    else if(rank<=10){cls+=' rank-4to10';trophy='🏅';rankLabel='TOP 10';}
    if(rank===11) html+=`<div class="lb-separator"></div>`;
    if(rank<=10){
      html+=`<div class="${cls}"><div class="lb-rank"><span class="trophy-icon">${trophy}</span><span class="num">${rank}</span></div><div class="lb-info"><div class="lb-name">${p.name}</div><div class="lb-rank-label">${rankLabel}</div></div><div class="lb-score">${p.score.toLocaleString()}<span class="score-pts">PTS</span></div></div>`;
    } else {
      html+=`<div class="${cls}"><div class="lb-rank"><span class="num">${rank}</span></div><div class="lb-info"><div class="lb-name">${p.name}</div></div><div class="lb-score">${p.score.toLocaleString()}<span class="score-pts">PTS</span></div></div>`;
    }
  });
  list.innerHTML=html;
})();

const hi=parseInt(sessionStorage.getItem('hiScore')||'0');
document.getElementById('hiScoreVal').textContent=hi.toLocaleString();
document.getElementById('myScoreDisplay').textContent=hi.toLocaleString();


// ════════════════════════════════════════════════════════════════
//  BOTTOM HUD BLINK
// ════════════════════════════════════════════════════════════════
const hudItems=['s1','s3','s5']; let hudIdx=0;
setInterval(()=>{
  hudItems.forEach(id=>document.getElementById(id).classList.remove('active'));
  document.getElementById(hudItems[hudIdx]).classList.add('active');
  hudIdx=(hudIdx+1)%hudItems.length;
},1400);


// ════════════════════════════════════════════════════════════════
//  START GAME → route Laravel
// ════════════════════════════════════════════════════════════════
function startGame(){
  const ov=document.getElementById('flashOverlay');
  ov.style.transition='opacity 0.05s';
  const flash=(op,d)=>setTimeout(()=>ov.style.opacity=op,d);
  flash('1',0); flash('0',80); flash('1',160); flash('0',250); flash('.6',310); flash('0',400);
  setTimeout(()=>{ window.location.href='{{ route("game") }}'; }, 450);
}
</script>
</body>
</html>