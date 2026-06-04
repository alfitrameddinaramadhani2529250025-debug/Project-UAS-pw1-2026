<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<title>Reflex Punk — Select Difficulty</title>
<link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Orbitron:wght@400;700;900&family=Share+Tech+Mono&family=Rajdhani:wght@300;400;600;700&display=swap" rel="stylesheet">
<style>
:root {
  --pink:   #f72585;
  --cyan:   #4cc9f0;
  --gold:   #ffd700;
  --green:  #06ffa5;
  --purple: #7b2fff;
  --dark:   #04040a;
  --dark2:  #080812;
  --glass:  rgba(255,255,255,.025);
}

*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

html, body {
  width:100%; height:100%; overflow:hidden;
  background:var(--dark); color:#fff;
  font-family:'Rajdhani', sans-serif;
  cursor:crosshair;
}

/* ── Scanlines ── */
body::after {
  content:""; position:fixed; inset:0; pointer-events:none; z-index:9999;
  background:repeating-linear-gradient(
    0deg, transparent, transparent 2px,
    rgba(0,0,0,.08) 2px, rgba(0,0,0,.08) 4px
  );
}

/* ── BG Canvas ── */
#bgCanvas { position:fixed; inset:0; width:100%; height:100%; z-index:0; }

/* ── SCREEN ── */
.screen {
  position:fixed; inset:0; z-index:10;
  display:flex; flex-direction:column;
  align-items:center; justify-content:center;
  padding:20px;
}

/* ── HEADER ── */
.header { text-align:center; margin-bottom:56px; position:relative; }

.header-eyebrow {
  font-family:'Share Tech Mono', monospace;
  font-size:10px; letter-spacing:8px; color:var(--pink);
  text-transform:uppercase; margin-bottom:12px;
  opacity:.7;
  animation: fadeIn .6s ease both;
}

.game-title {
  font-family:'Bebas Neue', sans-serif;
  font-size:clamp(48px, 8vw, 80px);
  letter-spacing:16px; line-height:1;
  color:#fff;
  text-shadow: 0 0 60px rgba(247,37,133,.6), 0 0 120px rgba(247,37,133,.2);
  animation: fadeSlideDown .7s ease both;
}
.game-title em {
  color:var(--pink);
  font-style:normal;
}

.header-line {
  display:flex; align-items:center; justify-content:center;
  gap:12px; margin-top:14px;
  animation: fadeIn .9s ease both;
}
.header-line::before, .header-line::after {
  content:""; flex:1; max-width:80px; height:1px;
  background:linear-gradient(90deg, transparent, rgba(247,37,133,.4));
}
.header-line::after { transform:scaleX(-1); }
.header-sub {
  font-family:'Share Tech Mono', monospace;
  font-size:9px; letter-spacing:6px; color:#333;
  text-transform:uppercase;
}

/* ── CARDS GRID ── */
.cards {
  display:flex; gap:16px;
  align-items:stretch; justify-content:center;
  flex-wrap:wrap;
  animation: fadeSlideUp .8s ease both .1s;
}

/* ── BASE CARD ── */
.diff-card {
  position:relative;
  width:200px; min-height:360px;
  background:var(--glass);
  border:1px solid rgba(255,255,255,.05);
  cursor:pointer;
  display:flex; flex-direction:column;
  align-items:center; padding:0;
  overflow:hidden;
  transition:transform .2s cubic-bezier(.34,1.56,.64,1), border-color .2s;
  clip-path:polygon(12px 0, 100% 0, calc(100% - 12px) 100%, 0 100%);
}

/* Noise texture overlay */
.diff-card::after {
  content:""; position:absolute; inset:0; pointer-events:none;
  background-image:url("data:image/svg+xml,%3Csvg viewBox='0 0 200 200' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
  opacity:.4; z-index:2; mix-blend-mode:overlay;
}

/* Glow top edge */
.card-top-glow {
  position:absolute; top:0; left:0; right:0; height:2px; z-index:3;
}

/* Card body area */
.card-body {
  position:relative; z-index:4;
  width:100%; flex:1;
  display:flex; flex-direction:column;
  align-items:center; padding:28px 22px 24px;
}

/* Card number stamp */
.card-number {
  font-family:'Bebas Neue', sans-serif;
  font-size:80px; line-height:1; letter-spacing:2px;
  color:rgba(255,255,255,.03);
  position:absolute; right:-8px; top:-10px;
  user-select:none; pointer-events:none;
}

/* Icon */
.card-icon-wrap {
  width:54px; height:54px;
  display:flex; align-items:center; justify-content:center;
  border:1px solid rgba(255,255,255,.08);
  margin-bottom:18px;
  position:relative;
  clip-path:polygon(8px 0, 100% 0, calc(100% - 8px) 100%, 0 100%);
  transition:transform .2s;
}
.card-icon { font-size:22px; }

/* Badge */
.card-badge {
  font-family:'Share Tech Mono', monospace;
  font-size:8px; letter-spacing:5px; color:rgba(255,255,255,.2);
  text-transform:uppercase; margin-bottom:5px;
}

/* Name */
.card-name {
  font-family:'Bebas Neue', sans-serif;
  font-size:34px; letter-spacing:4px;
  margin-bottom:2px; line-height:1;
}

/* Track */
.card-track {
  font-family:'Share Tech Mono', monospace;
  font-size:9px; color:#2a2a3a; letter-spacing:.5px;
  text-align:center; line-height:1.6;
  margin-bottom:20px;
  padding-bottom:16px;
  border-bottom:1px solid rgba(255,255,255,.04);
  width:100%;
}
.card-track strong { color:#3a3a4a; font-weight:normal; }

/* Stats */
.card-stats { width:100%; display:flex; flex-direction:column; gap:8px; margin-bottom:22px; }
.stat-row { display:flex; flex-direction:column; gap:3px; }
.stat-label {
  font-family:'Share Tech Mono', monospace;
  font-size:8px; letter-spacing:3px; color:#252535;
  text-transform:uppercase;
  display:flex; justify-content:space-between; align-items:center;
}
.stat-val { font-size:8px; }
.stat-track {
  height:3px; background:#0c0c18;
  border-radius:0; position:relative; overflow:hidden;
}
.stat-fill {
  height:100%; border-radius:0;
  position:relative; overflow:hidden;
}
.stat-fill::after {
  content:""; position:absolute; inset:0;
  background:linear-gradient(90deg, transparent, rgba(255,255,255,.3), transparent);
  animation:shimmer 2.5s infinite;
}
@keyframes shimmer {
  0%{transform:translateX(-100%)} 100%{transform:translateX(200%)}
}

/* Play button */
.card-btn {
  width:100%; padding:12px 0;
  font-family:'Orbitron', sans-serif;
  font-size:10px; font-weight:700; letter-spacing:5px;
  background:transparent; border:0; border-top:1px solid rgba(255,255,255,.06);
  cursor:pointer; text-transform:uppercase;
  color:rgba(255,255,255,.4);
  transition:color .15s, background .15s;
  display:flex; align-items:center; justify-content:center; gap:8px;
  position:relative; z-index:4;
}
.card-btn .btn-arrow {
  font-size:8px;
  transition:transform .2s;
}

/* ─── EASY ─── */
.diff-card.easy { background:rgba(6,255,165,.015); }
.diff-card.easy .card-top-glow { background:linear-gradient(90deg, transparent, var(--green), transparent); box-shadow:0 0 20px var(--green); }
.diff-card.easy .card-icon-wrap { background:rgba(6,255,165,.06); border-color:rgba(6,255,165,.2); }
.diff-card.easy .card-icon { color:var(--green); filter:drop-shadow(0 0 6px var(--green)); }
.diff-card.easy .card-name { color:var(--green); text-shadow:0 0 20px rgba(6,255,165,.5); }
.diff-card.easy .stat-fill { background:linear-gradient(90deg, rgba(6,255,165,.4), var(--green)); box-shadow:0 0 4px rgba(6,255,165,.4); }
.diff-card.easy:hover { border-color:rgba(6,255,165,.3); transform:translateY(-8px) scale(1.02); box-shadow:0 20px 60px rgba(6,255,165,.12), 0 0 0 1px rgba(6,255,165,.1); }
.diff-card.easy:hover .card-btn { color:var(--green); background:rgba(6,255,165,.06); }
.diff-card.easy:hover .card-icon-wrap { transform:scale(1.1); }
.diff-card.easy:hover .btn-arrow { transform:translateX(4px); }
.diff-card.easy .card-number { color:rgba(6,255,165,.04); }

/* ─── MEDIUM ─── */
.diff-card.medium { background:rgba(255,215,0,.012); }
.diff-card.medium .card-top-glow { background:linear-gradient(90deg, transparent, var(--gold), transparent); box-shadow:0 0 20px rgba(255,215,0,.6); }
.diff-card.medium .card-icon-wrap { background:rgba(255,215,0,.06); border-color:rgba(255,215,0,.2); }
.diff-card.medium .card-icon { color:var(--gold); filter:drop-shadow(0 0 6px rgba(255,215,0,.8)); }
.diff-card.medium .card-name { color:var(--gold); text-shadow:0 0 20px rgba(255,215,0,.5); }
.diff-card.medium .stat-fill { background:linear-gradient(90deg, rgba(255,215,0,.3), var(--gold)); box-shadow:0 0 4px rgba(255,215,0,.4); }
.diff-card.medium:hover { border-color:rgba(255,215,0,.3); transform:translateY(-8px) scale(1.02); box-shadow:0 20px 60px rgba(255,215,0,.1), 0 0 0 1px rgba(255,215,0,.1); }
.diff-card.medium:hover .card-btn { color:var(--gold); background:rgba(255,215,0,.06); }
.diff-card.medium:hover .card-icon-wrap { transform:scale(1.1); }
.diff-card.medium:hover .btn-arrow { transform:translateX(4px); }
.diff-card.medium .card-number { color:rgba(255,215,0,.04); }

/* ─── HARD ─── */
.diff-card.hard { background:rgba(247,37,133,.015); }
.diff-card.hard .card-top-glow { background:linear-gradient(90deg, transparent, var(--pink), transparent); box-shadow:0 0 20px rgba(247,37,133,.6); }
.diff-card.hard .card-icon-wrap { background:rgba(247,37,133,.06); border-color:rgba(247,37,133,.2); }
.diff-card.hard .card-icon { color:var(--pink); filter:drop-shadow(0 0 6px var(--pink)); }
.diff-card.hard .card-name { color:var(--pink); text-shadow:0 0 20px rgba(247,37,133,.6); }
.diff-card.hard .stat-fill { background:linear-gradient(90deg, rgba(247,37,133,.4), var(--pink)); box-shadow:0 0 4px rgba(247,37,133,.5); }
.diff-card.hard:hover { border-color:rgba(247,37,133,.4); transform:translateY(-8px) scale(1.02); box-shadow:0 20px 60px rgba(247,37,133,.15), 0 0 0 1px rgba(247,37,133,.15); }
.diff-card.hard:hover .card-btn { color:var(--pink); background:rgba(247,37,133,.06); }
.diff-card.hard:hover .card-icon-wrap { transform:scale(1.1); }
.diff-card.hard:hover .btn-arrow { transform:translateX(4px); }
.diff-card.hard .card-number { color:rgba(247,37,133,.05); }
/* Hard card pulse on idle */
.diff-card.hard .card-top-glow { animation:pulseGlow 2s ease-in-out infinite; }
@keyframes pulseGlow {
  0%,100%{ opacity:.7; } 50%{ opacity:1; }
}

/* ── FOOTER NAV ── */
.footer-nav {
  position:fixed; bottom:0; left:0; right:0; z-index:20;
  display:flex; align-items:center; justify-content:space-between;
  padding:14px 28px;
  border-top:1px solid rgba(255,255,255,.04);
  background:linear-gradient(0deg, rgba(4,4,10,.9), transparent);
  animation: fadeIn 1s ease both .3s;
}
.nav-link {
  font-family:'Share Tech Mono', monospace;
  font-size:9px; letter-spacing:5px; color:#1e1e2e;
  text-transform:uppercase; text-decoration:none;
  transition:color .2s;
  display:flex; align-items:center; gap:6px;
}
.nav-link:hover { color:#444; }
.nav-meta {
  font-family:'Share Tech Mono', monospace;
  font-size:8px; letter-spacing:3px; color:#111;
  text-transform:uppercase;
}

/* ── TRANSITION OVERLAY ── */
#transOverlay {
  position:fixed; inset:0; z-index:500;
  background:var(--dark);
  opacity:0; pointer-events:none;
  transition:opacity .5s ease;
}
#transOverlay.go { opacity:1; pointer-events:all; }

/* ── CURSOR CROSSHAIR DOT ── */
#cursor-dot {
  position:fixed; width:6px; height:6px;
  background:var(--pink); border-radius:50%;
  pointer-events:none; z-index:9998;
  transform:translate(-50%,-50%);
  box-shadow:0 0 10px var(--pink);
  transition:opacity .15s;
}

/* ── ANIMATIONS ── */
@keyframes fadeIn {
  from{ opacity:0; } to{ opacity:1; }
}
@keyframes fadeSlideDown {
  from{ opacity:0; transform:translateY(-20px); } to{ opacity:1; transform:translateY(0); }
}
@keyframes fadeSlideUp {
  from{ opacity:0; transform:translateY(20px); } to{ opacity:1; transform:translateY(0); }
}

/* ── GLITCH on name hover ── */
@keyframes glitch {
  0%,88%,100%{ clip-path:none; transform:none; }
  89%{ clip-path:inset(30% 0 40% 0); transform:translateX(-4px); color:var(--cyan); }
  90%{ clip-path:inset(60% 0 10% 0); transform:translateX(4px); }
  91%{ clip-path:none; transform:none; }
}
.diff-card:hover .card-name { animation:glitch 2s infinite; }

/* ── Responsive ── */
@media (max-width: 680px) {
  .diff-card { width:160px; min-height:300px; }
  .card-body { padding:20px 16px 18px; }
  .game-title { letter-spacing:8px; }
}

/* ── MUSIC PLAYER ── */
#music-player {
  position:fixed; top:20px; right:20px; z-index:100;
  display:flex; align-items:center; gap:10px;
  background:rgba(4,4,10,.85);
  border:1px solid rgba(255,255,255,.07);
  padding:10px 14px;
  clip-path:polygon(10px 0, 100% 0, calc(100% - 10px) 100%, 0 100%);
  backdrop-filter:blur(10px);
  animation: fadeIn .8s ease both .5s;
  min-width:200px;
}

/* Left glow line */
#music-player::before {
  content:""; position:absolute; left:0; top:0; bottom:0; width:2px;
  background:var(--pink);
  box-shadow:0 0 8px var(--pink);
  animation:pulseGlow 2s ease-in-out infinite;
}

/* Visualizer bars */
.music-viz {
  display:flex; align-items:flex-end; gap:2px;
  height:20px; width:24px; flex-shrink:0;
}
.viz-bar {
  width:3px; background:var(--pink);
  border-radius:1px;
  box-shadow:0 0 4px var(--pink);
  transform-origin:bottom;
}
.viz-bar:nth-child(1){ animation:vizBar .6s ease-in-out infinite alternate; }
.viz-bar:nth-child(2){ animation:vizBar .4s ease-in-out infinite alternate .1s; }
.viz-bar:nth-child(3){ animation:vizBar .7s ease-in-out infinite alternate .05s; }
.viz-bar:nth-child(4){ animation:vizBar .5s ease-in-out infinite alternate .15s; }
@keyframes vizBar {
  from{ height:3px; opacity:.4; }
  to  { height:18px; opacity:1; }
}
/* Paused state */
.music-viz.paused .viz-bar { animation-play-state:paused; height:4px; opacity:.3; }

/* Track info */
.music-info { flex:1; min-width:0; }
.music-label {
  font-family:'Share Tech Mono', monospace;
  font-size:7px; letter-spacing:4px; color:#333;
  text-transform:uppercase; margin-bottom:2px;
}
.music-name {
  font-family:'Share Tech Mono', monospace;
  font-size:9px; color:#fff; letter-spacing:1px;
  white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
  max-width:110px;
}

/* Controls */
.music-controls { display:flex; gap:6px; align-items:center; flex-shrink:0; }
.music-btn {
  background:none; border:none; cursor:pointer;
  font-size:10px; color:#333;
  padding:2px 4px;
  transition:color .15s, transform .1s;
  font-family:'Share Tech Mono', monospace;
}
.music-btn:hover { color:#fff; transform:scale(1.2); }
.music-btn.active { color:var(--pink); }

/* Volume */
.vol-wrap { display:flex; align-items:center; gap:5px; }
.vol-icon { font-size:9px; color:#333; font-family:'Share Tech Mono',monospace; }
input[type=range]#vol-slider {
  -webkit-appearance:none; appearance:none;
  width:50px; height:2px;
  background:rgba(255,255,255,.1);
  outline:none; cursor:pointer;
}
input[type=range]#vol-slider::-webkit-slider-thumb {
  -webkit-appearance:none; appearance:none;
  width:8px; height:8px;
  border-radius:50%;
  background:var(--pink);
  box-shadow:0 0 4px var(--pink);
  cursor:pointer;
}
</style>
</head>
<body>

<div id="cursor-dot"></div>
<canvas id="bgCanvas"></canvas>
<div id="transOverlay"></div>

<!-- ── MUSIC PLAYER ── -->
<div id="music-player">
  <div class="music-viz" id="vizBars">
    <div class="viz-bar"></div>
    <div class="viz-bar"></div>
    <div class="viz-bar"></div>
    <div class="viz-bar"></div>
  </div>
  <div class="music-info">
    <div class="music-label">♪ Now Playing</div>
    <div class="music-name" id="music-name">Loading...</div>
  </div>
  <div class="music-controls">
    <button class="music-btn" id="btn-prev" title="Previous">◀◀</button>
    <button class="music-btn active" id="btn-play" title="Play/Pause">❚❚</button>
    <button class="music-btn" id="btn-next" title="Next">▶▶</button>
  </div>
  <div class="vol-wrap">
    <span class="vol-icon">VOL</span>
    <input type="range" id="vol-slider" min="0" max="1" step="0.05" value="0.5">
  </div>
</div>

<div class="screen">

  <!-- ── HEADER ── -->
  <div class="header">
    <div class="header-eyebrow">// Rhythm Game System v2.4.1</div>
    <div class="game-title">REFLEX <em>PUNK</em></div>
    <div class="header-line">
      <span class="header-sub">Select Difficulty</span>
    </div>
  </div>

  <!-- ── CARDS ── -->
  <div class="cards">

    <!-- EASY -->
    <div class="diff-card easy" onclick="selectDiff('easy')">
      <div class="card-top-glow"></div>
      <div class="card-body">
        <div class="card-number">01</div>
        <div class="card-icon-wrap">
          <span class="card-icon">◈</span>
        </div>
        <div class="card-badge">Level · 01</div>
        <div class="card-name">EASY</div>
        <div class="card-track">
          <strong>♪ owls eye crust</strong><br>
          punk1.mp3
        </div>
        <div class="card-stats">
          <div class="stat-row">
            <div class="stat-label"><span>Speed</span><span class="stat-val">35%</span></div>
            <div class="stat-track"><div class="stat-fill" style="width:35%"></div></div>
          </div>
          <div class="stat-row">
            <div class="stat-label"><span>HP Drain</span><span class="stat-val">20%</span></div>
            <div class="stat-track"><div class="stat-fill" style="width:20%"></div></div>
          </div>
          <div class="stat-row">
            <div class="stat-label"><span>Note Rate</span><span class="stat-val">30%</span></div>
            <div class="stat-track"><div class="stat-fill" style="width:30%"></div></div>
          </div>
          <div class="stat-row">
            <div class="stat-label"><span>Accuracy</span><span class="stat-val">90%</span></div>
            <div class="stat-track"><div class="stat-fill" style="width:90%"></div></div>
          </div>
        </div>
      </div>
      <button class="card-btn">
        PLAY NOW <span class="btn-arrow">→</span>
      </button>
    </div>

    <!-- MEDIUM -->
    <div class="diff-card medium" onclick="selectDiff('medium')">
      <div class="card-top-glow"></div>
      <div class="card-body">
        <div class="card-number">02</div>
        <div class="card-icon-wrap">
          <span class="card-icon">◉</span>
        </div>
        <div class="card-badge">Level · 02</div>
        <div class="card-name">MEDIUM</div>
        <div class="card-track">
          <strong>♪ The lack of anything good</strong><br>
          punk2.mp3
        </div>
        <div class="card-stats">
          <div class="stat-row">
            <div class="stat-label"><span>Speed</span><span class="stat-val">60%</span></div>
            <div class="stat-track"><div class="stat-fill" style="width:60%"></div></div>
          </div>
          <div class="stat-row">
            <div class="stat-label"><span>HP Drain</span><span class="stat-val">55%</span></div>
            <div class="stat-track"><div class="stat-fill" style="width:55%"></div></div>
          </div>
          <div class="stat-row">
            <div class="stat-label"><span>Note Rate</span><span class="stat-val">60%</span></div>
            <div class="stat-track"><div class="stat-fill" style="width:60%"></div></div>
          </div>
          <div class="stat-row">
            <div class="stat-label"><span>Accuracy</span><span class="stat-val">65%</span></div>
            <div class="stat-track"><div class="stat-fill" style="width:65%"></div></div>
          </div>
        </div>
      </div>
      <button class="card-btn">
        PLAY NOW <span class="btn-arrow">→</span>
      </button>
    </div>

    <!-- HARD -->
    <div class="diff-card hard" onclick="selectDiff('hard')">
      <div class="card-top-glow"></div>
      <div class="card-body">
        <div class="card-number">03</div>
        <div class="card-icon-wrap">
          <span class="card-icon">◆</span>
        </div>
        <div class="card-badge">Level · 03</div>
        <div class="card-name">HARD</div>
        <div class="card-track">
          <strong>♪ pixel bliss</strong><br>
          punk3.mp3
        </div>
        <div class="card-stats">
          <div class="stat-row">
            <div class="stat-label"><span>Speed</span><span class="stat-val">95%</span></div>
            <div class="stat-track"><div class="stat-fill" style="width:95%"></div></div>
          </div>
          <div class="stat-row">
            <div class="stat-label"><span>HP Drain</span><span class="stat-val">100%</span></div>
            <div class="stat-track"><div class="stat-fill" style="width:100%"></div></div>
          </div>
          <div class="stat-row">
            <div class="stat-label"><span>Note Rate</span><span class="stat-val">90%</span></div>
            <div class="stat-track"><div class="stat-fill" style="width:90%"></div></div>
          </div>
          <div class="stat-row">
            <div class="stat-label"><span>Accuracy</span><span class="stat-val">25%</span></div>
            <div class="stat-track"><div class="stat-fill" style="width:25%"></div></div>
          </div>
        </div>
      </div>
      <button class="card-btn">
        PLAY NOW <span class="btn-arrow">→</span>
      </button>
    </div>

  </div>
</div>

<!-- ── FOOTER ── -->
<div class="footer-nav">
  <a href="{{ route('lobby') }}" class="nav-link">← Back to Lobby</a>
  <span class="nav-meta">Reflex Punk · v2.4.1</span>
  <a href="{{ route('leaderboard') }}" class="nav-link">Leaderboard →</a>
</div>

<!-- ── SCRIPTS ── -->
<script>
/* ── Custom cursor dot ── */
const dot = document.getElementById('cursor-dot');
document.addEventListener('mousemove', e => {
  dot.style.left = e.clientX + 'px';
  dot.style.top  = e.clientY + 'px';
});
document.addEventListener('mouseleave', () => dot.style.opacity = '0');
document.addEventListener('mouseenter', () => dot.style.opacity = '1');

/* ── BG Canvas (animated grid + particles) ── */
const canvas = document.getElementById('bgCanvas');
const ctx    = canvas.getContext('2d');

function resize() {
  canvas.width  = window.innerWidth;
  canvas.height = window.innerHeight;
}
resize();
window.addEventListener('resize', resize);

/* Particles */
const P = Array.from({length:70}, () => ({
  x: Math.random() * window.innerWidth,
  y: Math.random() * window.innerHeight,
  vx:(Math.random()-.5)*.3,
  vy:(Math.random()-.5)*.3,
  r: Math.random()*1.4+.3,
  color:['#f72585','#4cc9f0','#06ffa5','#ffd700'][Math.floor(Math.random()*4)],
  alpha:Math.random()*.35+.05,
  phase:Math.random()*Math.PI*2
}));

/* Orbs */
const ORBS = [
  {x:.15, y:.2,  r:280, color:'#7b2fff', a:.04},
  {x:.85, y:.75, r:320, color:'#f72585', a:.04},
  {x:.5,  y:.9,  r:220, color:'#4cc9f0', a:.03},
  {x:.6,  y:.1,  r:180, color:'#06ffa5', a:.025},
];

let T = 0;
function bgLoop() {
  T += .35;
  const W = canvas.width, H = canvas.height;
  ctx.clearRect(0,0,W,H);

  /* Orbs */
  ORBS.forEach(o => {
    const gx = o.x*W + Math.sin(T*.008)*30;
    const gy = o.y*H + Math.cos(T*.01)*20;
    const g  = ctx.createRadialGradient(gx,gy,0,gx,gy,o.r);
    g.addColorStop(0, o.color + Math.round(o.a*255).toString(16).padStart(2,'0'));
    g.addColorStop(1, 'transparent');
    ctx.fillStyle = g;
    ctx.fillRect(0,0,W,H);
  });

  /* Grid */
  const sp = 55, off = T * .18 % sp;
  ctx.strokeStyle = 'rgba(247,37,133,.018)';
  ctx.lineWidth = .5;
  for(let x=-sp; x<W+sp; x+=sp) {
    ctx.beginPath(); ctx.moveTo(x+off,0); ctx.lineTo(x+off,H); ctx.stroke();
  }
  for(let y=-sp; y<H+sp; y+=sp) {
    ctx.beginPath(); ctx.moveTo(0,y+off); ctx.lineTo(W,y+off); ctx.stroke();
  }

  /* Diagonal accent lines */
  ctx.strokeStyle = 'rgba(76,201,240,.012)';
  for(let i=-4; i<8; i++) {
    const x0 = i*(W/4);
    ctx.beginPath(); ctx.moveTo(x0,0); ctx.lineTo(x0+H*.4,H); ctx.stroke();
  }

  /* Particles */
  P.forEach(p => {
    p.phase += .03;
    p.x += p.vx; p.y += p.vy;
    if(p.x<0) p.x=W; if(p.x>W) p.x=0;
    if(p.y<0) p.y=H; if(p.y>H) p.y=0;
    const a = p.alpha*(.5+.5*Math.sin(p.phase));
    ctx.save();
    ctx.globalAlpha = a;
    ctx.fillStyle   = p.color;
    ctx.shadowColor = p.color;
    ctx.shadowBlur  = 6;
    ctx.beginPath(); ctx.arc(p.x,p.y,p.r,0,Math.PI*2); ctx.fill();
    ctx.restore();
  });

  requestAnimationFrame(bgLoop);
}
bgLoop();

/* ── Difficulty select ── */
function selectDiff(diff) {
  // Fade out music sebelum pindah halaman
  if(bgm) {
    let vol = bgm.volume;
    const fadeOut = setInterval(() => {
      vol = Math.max(0, vol - 0.05);
      bgm.volume = vol;
      if(vol <= 0) clearInterval(fadeOut);
    }, 30);
  }
  const overlay = document.getElementById('transOverlay');
  overlay.classList.add('go');
  setTimeout(() => {
    window.location.href = '{{ route("game") }}?difficulty=' + diff;
  }, 500);
}

/* ── Music Player ── */
const TRACKS = [
  { name: 'owls eye crust',          src: '{{ asset("audio/punk1.mp3") }}' },
  { name: 'the lack of anything good', src: '{{ asset("audio/punk2.mp3") }}' },
  { name: 'pixel bliss',             src: '{{ asset("audio/punk3.mp3") }}' },
];

// Acak urutan track
TRACKS.sort(() => Math.random() - 0.5);

let trackIdx = 0;
let bgm       = null;
let isPlaying = false;

const nameEl   = document.getElementById('music-name');
const btnPlay  = document.getElementById('btn-play');
const btnPrev  = document.getElementById('btn-prev');
const btnNext  = document.getElementById('btn-next');
const vizBars  = document.getElementById('vizBars');
const volSlider= document.getElementById('vol-slider');

function loadTrack(idx, autoplay = true) {
  if(bgm) {
    bgm.pause();
    bgm.src = '';
  }
  trackIdx = (idx + TRACKS.length) % TRACKS.length;
  bgm = new Audio(TRACKS[trackIdx].src);
  bgm.volume = parseFloat(volSlider.value);
  bgm.loop   = false;
  nameEl.textContent = TRACKS[trackIdx].name;

  // Auto next track saat selesai
  bgm.addEventListener('ended', () => loadTrack(trackIdx + 1, true));

  if(autoplay) {
    bgm.play().then(() => {
      isPlaying = true;
      btnPlay.textContent = '❚❚';
      vizBars.classList.remove('paused');
    }).catch(() => {
      // Autoplay blocked — tunggu interaksi user
      isPlaying = false;
      btnPlay.textContent = '▶';
      vizBars.classList.add('paused');
    });
  }
}

function togglePlay() {
  if(!bgm) return;
  if(isPlaying) {
    bgm.pause();
    isPlaying = false;
    btnPlay.textContent = '▶';
    vizBars.classList.add('paused');
  } else {
    bgm.play();
    isPlaying = true;
    btnPlay.textContent = '❚❚';
    vizBars.classList.remove('paused');
  }
}

btnPlay.addEventListener('click', togglePlay);
btnPrev.addEventListener('click', () => loadTrack(trackIdx - 1, isPlaying));
btnNext.addEventListener('click', () => loadTrack(trackIdx + 1, isPlaying));
volSlider.addEventListener('input', () => { if(bgm) bgm.volume = parseFloat(volSlider.value); });

// Fade in saat pertama kali load
window.addEventListener('load', () => loadTrack(0, true));

// Jika autoplay diblokir browser, play saat user pertama interaksi
document.addEventListener('click', () => {
  if(bgm && !isPlaying) {
    bgm.play().then(() => {
      isPlaying = true;
      btnPlay.textContent = '❚❚';
      vizBars.classList.remove('paused');
    });
  }
}, { once: true });
</script>
</body>
</html>