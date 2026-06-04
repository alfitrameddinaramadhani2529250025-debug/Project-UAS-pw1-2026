<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
<title>Reflex Punk — Game</title>
<link href="https://fonts.googleapis.com/css2?family=Black+Ops+One&family=Rajdhani:wght@400;600;700&family=Share+Tech+Mono&display=swap" rel="stylesheet">
<meta name="csrf-token" content="{{ csrf_token() }}">
<style>
:root {
  --pink:  #f72585;
  --cyan:  #4cc9f0;
  --gold:  #ffd700;
  --green: #06ffa5;
  --red:   #ff2244;
  --dark:  #060608;
  --purple:#7209b7;
}
*, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
html, body { width:100%; height:100%; overflow:hidden; background:var(--dark); color:#fff; font-family:'Rajdhani',sans-serif; cursor:crosshair; touch-action:none; }

body::after {
  content:""; position:fixed; inset:0; pointer-events:none; z-index:9999;
  background:repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(0,0,0,.08) 2px,rgba(0,0,0,.08) 4px);
}

#bgCanvas { position:fixed; inset:0; width:100%; height:100%; z-index:0; }

#playfield {
  position:fixed; top:0; left:0; right:0; bottom:0; z-index:10;
  overflow:hidden;
}
#connectorCanvas {
  position:absolute; inset:0; pointer-events:none; z-index:11;
}

/* ─── HUD ─── */
#hud {
  position:fixed; top:0; left:0; right:0; height:60px; z-index:200;
  display:grid; grid-template-columns:1fr auto 1fr;
  align-items:center; padding:0 20px;
  background:linear-gradient(180deg,rgba(6,6,8,.97) 60%,transparent);
  border-bottom:1px solid rgba(247,37,133,.08);
}
.hud-score-wrap { display:flex; flex-direction:column; gap:0; }
.hud-lbl { font-family:'Share Tech Mono',monospace; font-size:9px; letter-spacing:4px; color:#333; text-transform:uppercase; }
.hud-val { font-family:'Black Ops One',sans-serif; font-size:28px; color:#fff; text-shadow:0 0 16px rgba(247,37,133,.5); transition:transform .08s,color .08s; }
.hud-val.pop { transform:scale(1.18); color:var(--pink); }

.hud-center { display:flex; flex-direction:column; align-items:center; gap:2px; }
.hud-title { font-family:'Black Ops One',sans-serif; font-size:12px; letter-spacing:5px; color:rgba(247,37,133,.4); }
#diffBadge {
  font-family:'Share Tech Mono',monospace; font-size:8px; letter-spacing:4px;
  text-transform:uppercase; padding:2px 12px; border:1px solid;
}
#diffBadge.easy   { color:var(--green); border-color:rgba(6,255,165,.4); background:rgba(6,255,165,.07); }
#diffBadge.medium { color:var(--gold);  border-color:rgba(255,215,0,.4);  background:rgba(255,215,0,.07); }
#diffBadge.hard   { color:var(--pink);  border-color:rgba(247,37,133,.5); background:rgba(247,37,133,.08); animation:badgePulse 1.5s ease-in-out infinite; }
@keyframes badgePulse { 0%,100%{opacity:.7} 50%{opacity:1} }

.hud-combo-wrap { display:flex; flex-direction:column; align-items:center; }
.hud-combo { font-family:'Black Ops One',sans-serif; font-size:18px; color:var(--cyan); text-shadow:0 0 10px rgba(76,201,240,.6); }

.hud-right { display:flex; flex-direction:column; align-items:flex-end; gap:3px; }
.hud-hp-bar { width:150px; height:8px; background:#0a0a0a; border:1px solid #111; overflow:hidden; position:relative; }
.hud-hp-fill { height:100%; width:100%; transition:width .3s ease, background .4s; }
.hud-hp-fill.ok     { background:linear-gradient(90deg,#06ffa5,#00cc88); box-shadow:0 0 5px #06ffa5; }
.hud-hp-fill.warn   { background:linear-gradient(90deg,var(--gold),#ffaa00); box-shadow:0 0 5px var(--gold); }
.hud-hp-fill.danger { background:linear-gradient(90deg,var(--red),#ff6644); box-shadow:0 0 5px var(--red); }
#accBadge { font-family:'Share Tech Mono',monospace; font-size:10px; letter-spacing:2px; color:#444; }

#diffStrip { position:fixed; top:60px; left:0; right:0; height:1px; z-index:199; }
#diffStrip.easy   { background:linear-gradient(90deg,transparent,var(--green),transparent); }
#diffStrip.medium { background:linear-gradient(90deg,transparent,var(--gold),transparent); }
#diffStrip.hard   { background:linear-gradient(90deg,transparent,var(--pink),transparent); animation:stripPulse 2s ease-in-out infinite; }
@keyframes stripPulse { 0%,100%{opacity:.5} 50%{opacity:1} }

/* ─── BEAT PULSE indicator ─── */
#beatPulse {
  position:fixed; top:0; left:0; right:0; bottom:0; z-index:5;
  pointer-events:none; border:2px solid transparent;
  transition:border-color .08s, opacity .08s;
  opacity:0;
}
#beatPulse.flash { opacity:1; animation:beatFlash .15s ease-out forwards; }
@keyframes beatFlash { 0%{opacity:.4} 100%{opacity:0} }

/* ─── HIT OBJECTS ─── */
.hit-obj {
  position:absolute; pointer-events:all; cursor:crosshair;
  border-radius:50%; z-index:50;
  width:var(--sz); height:var(--sz);
  animation:objSpawn .18s ease-out forwards;
}
@keyframes objSpawn { from{transform:scale(1.4);opacity:0} to{transform:scale(1);opacity:1} }

.approach-ring {
  position:absolute; border-radius:50%; pointer-events:none;
  border:2px solid rgba(255,255,255,.55);
  transition:border-color .05s;
  z-index:52;
}
.approach-ring.zone { border-width:2px; }
.diff-easy   .approach-ring.zone { border-color:var(--green); box-shadow:0 0 6px rgba(6,255,165,.5); }
.diff-medium .approach-ring.zone { border-color:var(--gold);  box-shadow:0 0 6px rgba(255,215,0,.5); }
.diff-hard   .approach-ring.zone { border-color:var(--pink);  box-shadow:0 0 6px rgba(247,37,133,.5); }

.hit-circle {
  position:absolute; border-radius:50%;
  width:100%; height:100%;
  display:flex; align-items:center; justify-content:center;
  pointer-events:none; z-index:51;
}
.diff-easy   .hit-circle { border:2.5px solid var(--green); background:rgba(6,255,165,.10);  box-shadow:0 0 16px rgba(6,255,165,.5),  inset 0 0 8px rgba(6,255,165,.15); }
.diff-medium .hit-circle { border:2.5px solid var(--gold);  background:rgba(255,215,0,.10);  box-shadow:0 0 16px rgba(255,215,0,.5),  inset 0 0 8px rgba(255,215,0,.15); }
.diff-hard   .hit-circle { border:2.5px solid var(--pink);  background:rgba(247,37,133,.10); box-shadow:0 0 16px rgba(247,37,133,.5), inset 0 0 8px rgba(247,37,133,.15); }

.hit-num {
  font-family:'Black Ops One',sans-serif; font-size:18px; font-weight:400;
  pointer-events:none; user-select:none;
}
.diff-easy   .hit-num { color:var(--green); text-shadow:0 0 8px var(--green); }
.diff-medium .hit-num { color:var(--gold);  text-shadow:0 0 8px var(--gold); }
.diff-hard   .hit-num { color:var(--pink);  text-shadow:0 0 8px var(--pink); }

.hit-obj.hit-flash { animation:hitFlash .18s ease-out forwards; }
@keyframes hitFlash { 0%{transform:scale(1)} 40%{transform:scale(1.25)} 100%{transform:scale(0);opacity:0} }

/* ─── SPACEBAR KEY INDICATOR (PC only) ─── */
#spaceIndicator {
  position:fixed; bottom:18px; left:50%; transform:translateX(-50%);
  z-index:202; display:none; align-items:center; gap:10px;
  font-family:'Share Tech Mono',monospace; font-size:10px;
  letter-spacing:3px; color:#2a2a2a; text-transform:uppercase;
  pointer-events:none; user-select:none;
}
#spaceIndicator.pc-mode { display:flex; }
#spaceKey {
  display:inline-flex; align-items:center; justify-content:center;
  width:88px; height:28px;
  border:1px solid #222;
  background:rgba(255,255,255,.03);
  border-radius:4px;
  font-size:9px; letter-spacing:2px;
  color:#2a2a2a;
  transition:all .06s;
  box-shadow:0 2px 0 #111, 0 3px 0 #0a0a0a;
}
#spaceKey.pressed {
  background:rgba(247,37,133,.12);
  border-color:rgba(247,37,133,.35);
  color:var(--pink);
  box-shadow:0 0 8px rgba(247,37,133,.25);
  transform:translateY(2px);
}

/* ─── CLICK RIPPLE (on hit) ─── */
.click-ripple {
  position:absolute; border-radius:50%; pointer-events:none; z-index:60;
  width:var(--sz); height:var(--sz);
  border:2.5px solid var(--ripple-col);
  box-shadow:0 0 12px var(--ripple-col), inset 0 0 6px var(--ripple-col);
  animation:clickRipple .55s cubic-bezier(.2,.8,.4,1) forwards;
}
@keyframes clickRipple {
  0%   { transform:translate(-50%,-50%) scale(.6); opacity:1; }
  60%  { opacity:.7; }
  100% { transform:translate(-50%,-50%) scale(3.8); opacity:0; }
}
.click-ripple.r2 { animation-delay:.06s; animation-duration:.65s; }
.click-ripple.r3 { animation-delay:.13s; animation-duration:.78s; border-width:1.5px; }

/* ─── HIT WAVE (big success explosion rings) ─── */
.hit-wave {
  position:absolute; border-radius:50%; pointer-events:none; z-index:199;
  border:3px solid var(--wave-col);
  box-shadow:0 0 20px var(--wave-col);
  animation:hitWave var(--wave-dur,.6s) cubic-bezier(.1,.9,.3,1) var(--wave-delay,0s) forwards;
  opacity:0;
}
@keyframes hitWave {
  0%   { transform:translate(-50%,-50%) scale(.3); opacity:1; }
  30%  { opacity:.9; }
  100% { transform:translate(-50%,-50%) scale(var(--wave-end,5)); opacity:0; }
}

/* ─── MISS WAVE (shockwave collapse) ─── */
.miss-wave {
  position:absolute; border-radius:50%; pointer-events:none; z-index:199;
  border:2px solid var(--mwave-col,#ff2244);
  animation:missWave var(--mwave-dur,.5s) ease-out var(--mwave-delay,0s) forwards;
  opacity:0;
}
@keyframes missWave {
  0%   { transform:translate(-50%,-50%) scale(1.2); opacity:.9; filter:brightness(2); }
  40%  { opacity:.6; }
  100% { transform:translate(-50%,-50%) scale(3.5); opacity:0; filter:brightness(1); }
}

/* ─── SHOCKWAVE PARTICLES ─── */
.shock-shard {
  position:absolute; pointer-events:none; z-index:198;
  border-radius:1px;
  animation:shockShard var(--sd,.5s) ease-out forwards;
}
@keyframes shockShard {
  0%   { opacity:1; transform:translate(-50%,-50%) rotate(var(--rot)) translateX(0) scale(1); }
  100% { opacity:0; transform:translate(-50%,-50%) rotate(var(--rot)) translateX(var(--dist,80px)) scale(0); }
}

/* ─── SLIDER ─── */
#sliderCanvas { position:absolute; inset:0; pointer-events:none; z-index:30; }
.slider-ball {
  position:absolute; border-radius:50%; pointer-events:none; z-index:55;
  width:var(--bsz); height:var(--bsz);
}
.diff-easy   .slider-ball { border:2.5px solid var(--green); background:rgba(6,255,165,.15);  box-shadow:0 0 20px rgba(6,255,165,.8); }
.diff-medium .slider-ball { border:2.5px solid var(--gold);  background:rgba(255,215,0,.15);  box-shadow:0 0 20px rgba(255,215,0,.8); }
.diff-hard   .slider-ball { border:2.5px solid var(--pink);  background:rgba(247,37,133,.15); box-shadow:0 0 20px rgba(247,37,133,.8); }

/* ─── SPINNER ─── */
.spinner-wrap {
  position:absolute; border-radius:50%; pointer-events:all; z-index:50;
}
.spinner-outer {
  position:absolute; inset:0; border-radius:50%;
  border:2px solid rgba(255,255,255,.15);
}
.spinner-needle {
  position:absolute; top:50%; left:50%; width:50%; height:2px;
  background:linear-gradient(90deg,transparent,var(--pink));
  transform-origin:left center;
  margin-top:-1px;
}
.spinner-center {
  position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);
  width:24px; height:24px; border-radius:50%;
  border:2px solid var(--pink); background:rgba(247,37,133,.2);
}
.spinner-progress-ring { position:absolute; inset:0; border-radius:50%; }
.spinner-label {
  position:absolute; top:50%; left:50%; transform:translate(-50%,-50%);
  font-family:'Black Ops One',sans-serif; font-size:13px; color:var(--cyan);
  text-shadow:0 0 8px var(--cyan); white-space:nowrap; pointer-events:none;
  margin-top:28px;
}

/* ─── JUDGEMENT — MISS ONLY ─── */
.judge-popup {
  position:absolute; pointer-events:none; z-index:300;
  font-family:'Black Ops One',sans-serif; font-size:22px; letter-spacing:3px;
  animation:judgePop .5s ease-out forwards;
  color:var(--red); text-shadow:0 0 18px var(--red);
}
@keyframes judgePop {
  0%   { opacity:1; transform:translate(-50%,-50%) scale(.7); }
  20%  { opacity:1; transform:translate(-50%,-50%) scale(1.2); }
  100% { opacity:0; transform:translate(-50%,-100%) scale(1); }
}

/* ─── HIT BURST (dots) ─── */
.burst { position:absolute; pointer-events:none; z-index:200; border-radius:50%; }

/* ─── MISS FLASH ─── */
#missFlash { position:fixed; inset:0; z-index:199; pointer-events:none; background:var(--red); opacity:0; }

/* ─── SONG BAR ─── */
#songBar { position:fixed; bottom:0; left:0; right:0; height:2px; z-index:201; background:#0a0a0a; }
#songBarFill { height:100%; width:0%; background:linear-gradient(90deg,var(--pink),var(--cyan)); transition:width .4s linear; }

/* ─── COMBO TOAST ─── */
.combo-toast {
  position:fixed; top:100px; left:50%; transform:translateX(-50%);
  font-family:'Black Ops One',sans-serif; font-size:18px; letter-spacing:4px;
  pointer-events:none; z-index:300; animation:toastAnim .8s ease-out forwards;
}
@keyframes toastAnim { 0%{opacity:1;transform:translateX(-50%) translateY(0) scale(.8)} 100%{opacity:0;transform:translateX(-50%) translateY(-50px) scale(1.1)} }

/* ─── PAUSE ─── */
#pauseOverlay {
  position:fixed; inset:0; z-index:500; display:none;
  background:rgba(6,6,8,.88); flex-direction:column; align-items:center; justify-content:center; gap:12px;
}
#pauseOverlay.show { display:flex; }
.pause-big { font-family:'Black Ops One',sans-serif; font-size:56px; letter-spacing:8px; color:var(--cyan); text-shadow:0 0 30px rgba(76,201,240,.7); animation:pp 1s ease-in-out infinite alternate; }
@keyframes pp { from{opacity:1} to{opacity:.3} }
.pause-hint { font-family:'Share Tech Mono',monospace; font-size:10px; letter-spacing:4px; color:#222; text-transform:uppercase; }

/* ─── COUNTDOWN ─── */
#countdown {
  position:fixed; inset:0; z-index:600; display:flex;
  align-items:center; justify-content:center; flex-direction:column; gap:8px;
  background:rgba(6,6,8,.85);
}
#countdown.hidden { display:none; }
.cd-n { font-family:'Black Ops One',sans-serif; font-size:110px; letter-spacing:4px; color:#fff; text-shadow:0 0 50px rgba(247,37,133,.8); animation:cdp .55s ease-out; }
.cd-sub { font-family:'Share Tech Mono',monospace; font-size:10px; letter-spacing:6px; color:#222; text-transform:uppercase; }
@keyframes cdp { 0%{transform:scale(1.7);opacity:0} 100%{transform:scale(1);opacity:1} }

/* ─── GAME OVER ─── */
#gameOver {
  position:fixed; inset:0; z-index:700; display:none;
  background:rgba(6,6,8,.97); flex-direction:column; align-items:center; justify-content:center; gap:0;
}
#gameOver.show { display:flex; }
.go-title { font-family:'Black Ops One',sans-serif; font-size:clamp(42px,7vw,72px); letter-spacing:8px; color:var(--pink); text-shadow:0 0 40px rgba(247,37,133,.9); margin-bottom:4px; animation:goG 2s infinite; }
@keyframes goG { 0%,90%,100%{transform:none} 91%{transform:translate(-3px,2px);filter:hue-rotate(90deg)} 92%{transform:translate(3px,-2px);filter:none} }
.go-sub { font-family:'Share Tech Mono',monospace; font-size:12px; letter-spacing:5px; color:var(--cyan); margin-bottom:6px; text-shadow:0 0 10px rgba(76,201,240,.5); text-transform:uppercase; }
#goDiffTag { font-family:'Share Tech Mono',monospace; font-size:8px; letter-spacing:5px; text-transform:uppercase; padding:2px 14px; border:1px solid; margin-bottom:28px; }
#goDiffTag.easy   { color:var(--green); border-color:var(--green); background:rgba(6,255,165,.07); }
#goDiffTag.medium { color:var(--gold);  border-color:var(--gold);  background:rgba(255,215,0,.07); }
#goDiffTag.hard   { color:var(--pink);  border-color:var(--pink);  background:rgba(247,37,133,.07); }
.go-stats { display:grid; grid-template-columns:1fr 1fr; gap:14px 36px; margin-bottom:28px; min-width:320px; }
.go-stat-lbl { font-family:'Share Tech Mono',monospace; font-size:9px; letter-spacing:3px; color:#333; text-transform:uppercase; }
.go-stat-val { font-family:'Black Ops One',sans-serif; font-size:26px; }
.go-stat-val.gold { color:var(--gold); text-shadow:0 0 12px rgba(255,215,0,.5); }
.go-stat-val.cyan { color:var(--cyan); }
.go-rank { font-family:'Black Ops One',sans-serif; font-size:13px; padding:8px 28px; border:1px solid var(--pink); color:var(--pink); background:rgba(247,37,133,.1); margin-bottom:28px; letter-spacing:6px; text-transform:uppercase; }
.go-btns { display:flex; gap:14px; flex-wrap:wrap; justify-content:center; }
.go-btn {
  position:relative; padding:12px 30px;
  font-family:'Black Ops One',sans-serif; font-size:13px; letter-spacing:4px;
  text-transform:uppercase; background:transparent; color:#fff; border:none; cursor:pointer;
  transition:transform .1s;
}
.go-btn:active { transform:scale(.96); }
.go-btn-bg { position:absolute; inset:0; clip-path:polygon(8px 0,100% 0,calc(100% - 8px) 100%,0 100%); }
.go-btn.primary   .go-btn-bg { background:var(--pink); }
.go-btn.secondary .go-btn-bg { background:rgba(76,201,240,.2); border:1px solid var(--cyan); }
.go-btn.tertiary  .go-btn-bg { background:rgba(255,215,0,.15); border:1px solid var(--gold); }
.go-btn span { position:relative; z-index:2; }

.esc-hint { position:fixed; bottom:10px; right:14px; z-index:202; font-family:'Share Tech Mono',monospace; font-size:9px; letter-spacing:2px; color:#1a1a1a; text-transform:uppercase; }

.trail { position:absolute; border-radius:50%; pointer-events:none; z-index:29; animation:trailFade .3s ease-out forwards; }
@keyframes trailFade { from{opacity:.7;transform:scale(1)} to{opacity:0;transform:scale(0)} }
</style>
</head>
<body>

<canvas id="bgCanvas"></canvas>
<div id="missFlash"></div>
<div id="diffStrip"></div>
<div id="beatPulse"></div>

<div id="playfield">
  <canvas id="connectorCanvas"></canvas>
  <canvas id="sliderCanvas"></canvas>
</div>

<div id="hud">
  <div class="hud-score-wrap">
    <div class="hud-lbl">Score</div>
    <div class="hud-val" id="scoreVal">0</div>
  </div>
  <div class="hud-center">
    <div class="hud-title">REFLEX <span style="color:var(--pink)">PUNK</span></div>
    <div id="diffBadge"></div>
    <div class="hud-combo-wrap">
      <div class="hud-combo" id="comboVal">x0</div>
      <div class="hud-lbl">COMBO</div>
    </div>
  </div>
  <div class="hud-right">
    <div class="hud-lbl">LIFE</div>
    <div class="hud-hp-bar"><div class="hud-hp-fill ok" id="hpFill"></div></div>
    <div id="accBadge">ACC: <span id="accVal">--</span></div>
  </div>
</div>

<div id="songBar"><div id="songBarFill"></div></div>

<div id="spaceIndicator">
  <span id="spaceKey">SPACE</span>
  <span>TO HIT</span>
</div>

<div class="esc-hint">ESC = PAUSE &nbsp;|&nbsp; <span id="hintAction">CLICK = HIT</span></div>

<div id="countdown">
  <div class="cd-n" id="cdNum">3</div>
  <div class="cd-sub" id="cdSub">Get Ready</div>
</div>

<div id="pauseOverlay">
  <div class="pause-big">PAUSED</div>
  <div class="pause-hint">Press ESC to resume</div>
</div>

<div id="gameOver">
  <div class="go-title" id="goTitle">GAME OVER</div>
  <div class="go-sub" id="goSub">Session Complete</div>
  <div id="goDiffTag"></div>
  <div class="go-stats">
    <div><div class="go-stat-lbl">Final Score</div><div class="go-stat-val gold" id="goScore">0</div></div>
    <div><div class="go-stat-lbl">Max Combo</div><div class="go-stat-val cyan" id="goCombo">0</div></div>
    <div><div class="go-stat-lbl">Accuracy</div><div class="go-stat-val" id="goAcc">0%</div></div>
    <div><div class="go-stat-lbl">Hits / Miss</div><div class="go-stat-val" id="goHits">0/0</div></div>
  </div>
  <div class="go-rank" id="goRank">RANK — D</div>
  <div class="go-btns">
    <button class="go-btn primary"   onclick="restartGame()"><div class="go-btn-bg"></div><span>▶ RETRY</span></button>
    <button class="go-btn tertiary"  onclick="goLobby()"><div class="go-btn-bg"></div><span>⌂ LOBBY</span></button>
    <button class="go-btn secondary" onclick="goLeaderboard()"><div class="go-btn-bg"></div><span>★ SCORES</span></button>
  </div>
</div>

<script>
// ═══════════════════════════════════════════════════════════════
// INPUT MODE
// ═══════════════════════════════════════════════════════════════
const IS_TOUCH = window.matchMedia('(pointer: coarse)').matches;

if (!IS_TOUCH) {
  document.getElementById('spaceIndicator').classList.add('pc-mode');
  document.getElementById('hintAction').textContent = 'SPACE = HIT';
} else {
  document.documentElement.style.setProperty('--hit-pointer-events', 'all');
}

// ═══════════════════════════════════════════════════════════════
// DIFFICULTY CONFIG
// ═══════════════════════════════════════════════════════════════
const DIFF_CFG = {
  easy: {
    label:'EASY', cssClass:'easy', color:'#06ffa5',
    trackSrc:'{{ asset("audio/punk1.mp3") }}',
    CS:78, AR:3000, OD_HIT:300, OD_MISS_GRACE:700,
    maxActive:4,
    hpMiss:-6, hpOk:12, hp300:16,
    sliderDur:2600, spinnerDur:3400,
  },
  medium: {
    label:'MEDIUM', cssClass:'medium', color:'#ffd700',
    trackSrc:'{{ asset("audio/punk2.mp3") }}',
    CS:68, AR:2200, OD_HIT:240, OD_MISS_GRACE:540,
    maxActive:5,
    hpMiss:-7, hpOk:8, hp300:11,
    sliderDur:1900, spinnerDur:2600,
  },
  hard: {
    label:'HARD', cssClass:'hard', color:'#f72585',
    trackSrc:'{{ asset("audio/punk3.mp3") }}',
    CS:60, AR:1600, OD_HIT:180, OD_MISS_GRACE:400,
    maxActive:6,
    hpMiss:-8, hpOk:4, hp300:6,
    sliderDur:1400, spinnerDur:2000,
  },
};

const urlParams = new URLSearchParams(window.location.search);
const diffKey   = DIFF_CFG[urlParams.get('difficulty')] ? urlParams.get('difficulty') : 'medium';
const DIFF      = DIFF_CFG[diffKey];

document.getElementById('diffBadge').textContent = DIFF.label;
document.getElementById('diffBadge').className   = diffKey;
document.getElementById('diffStrip').className   = diffKey;
document.getElementById('goDiffTag').textContent = '// ' + DIFF.label;
document.getElementById('goDiffTag').className   = diffKey;

// ═══════════════════════════════════════════════════════════════
// BACKGROUND CANVAS
// ═══════════════════════════════════════════════════════════════
const bgC = document.getElementById('bgCanvas');
const bgX = bgC.getContext('2d');
function resizeBg(){ bgC.width=innerWidth; bgC.height=innerHeight; }
resizeBg();
window.addEventListener('resize', ()=>{ resizeBg(); resizeCanvases(); });

const BG_PARTICLES = [];
for(let i=0;i<55;i++) BG_PARTICLES.push({
  x:Math.random()*innerWidth, y:Math.random()*innerHeight,
  vx:(Math.random()-.5)*.3, vy:(Math.random()-.5)*.3,
  r:Math.random()*1.4+.4,
  col:Math.random()>.5?'#f72585':'#4cc9f0',
  a:Math.random()*.35+.07, tw:Math.random()*Math.PI*2,
});
const BG_GLOWS = Array.from({length:7},(_,i)=>({
  x:Math.random()*innerWidth, y:Math.random()*innerHeight,
  r:Math.random()*180+80,
  col:['#f72585','#4cc9f0','#7209b7','#3a0ca3','#f72585','#4cc9f0','#06ffa5'][i],
  a:Math.random()*.04+.01,
}));
let bgT = 0;
(function bgLoop(){
  bgT += .4;
  bgX.clearRect(0,0,bgC.width,bgC.height);
  BG_GLOWS.forEach(g=>{
    bgX.save(); bgX.globalAlpha=g.a; bgX.beginPath();
    bgX.arc(g.x,g.y,g.r,0,Math.PI*2); bgX.fillStyle=g.col; bgX.fill(); bgX.restore();
  });
  bgX.strokeStyle='rgba(247,37,133,.022)'; bgX.lineWidth=.5;
  const gs=64, off=bgT*.25%gs;
  for(let x=-gs;x<bgC.width+gs;x+=gs){ bgX.beginPath(); bgX.moveTo(x+off,0); bgX.lineTo(x+off,bgC.height); bgX.stroke(); }
  for(let y=-gs;y<bgC.height+gs;y+=gs){ bgX.beginPath(); bgX.moveTo(0,y+off); bgX.lineTo(bgC.width,y+off); bgX.stroke(); }
  BG_PARTICLES.forEach(p=>{
    p.tw+=.035; p.x+=p.vx; p.y+=p.vy;
    if(p.x<0)p.x=bgC.width; if(p.x>bgC.width)p.x=0;
    if(p.y<0)p.y=bgC.height; if(p.y>bgC.height)p.y=0;
    const a=p.a*(.5+.5*Math.sin(p.tw));
    bgX.save(); bgX.globalAlpha=a; bgX.fillStyle=p.col; bgX.shadowColor=p.col; bgX.shadowBlur=4;
    bgX.beginPath(); bgX.arc(p.x,p.y,p.r,0,Math.PI*2); bgX.fill(); bgX.restore();
  });
  requestAnimationFrame(bgLoop);
})();

// ═══════════════════════════════════════════════════════════════
// CANVASES
// ═══════════════════════════════════════════════════════════════
const connCanvas = document.getElementById('connectorCanvas');
const connCtx    = connCanvas.getContext('2d');
const sldCanvas  = document.getElementById('sliderCanvas');
const sldCtx     = sldCanvas.getContext('2d');

function resizeCanvases(){
  connCanvas.width  = sldCanvas.width  = innerWidth;
  connCanvas.height = sldCanvas.height = innerHeight;
}
resizeCanvases();

// ═══════════════════════════════════════════════════════════════
// AUDIO ENGINE
// ═══════════════════════════════════════════════════════════════
let AC=null, analyser=null, audioEl=null;
let beatBuf=new Uint8Array(0);

const BEAT_HISTORY_LEN = 60;
const beatHistory      = new Float32Array(BEAT_HISTORY_LEN);
let   beatHistIdx      = 0;
let   beatHistFilled   = false;
let   lastBeatTime     = 0;
const MIN_BEAT_GAP_MS  = 180;

function getBeatBands(){
  if(diffKey==='hard') return {lo:1, hi:12};
  return {lo:1, hi:6};
}

function detectBeat(){
  if(!analyser) return false;
  analyser.getByteFrequencyData(beatBuf);
  const {lo,hi} = getBeatBands();
  let energy=0;
  for(let i=lo;i<=hi;i++) energy+=beatBuf[i];
  energy /= (hi-lo+1);
  beatHistory[beatHistIdx % BEAT_HISTORY_LEN] = energy;
  beatHistIdx++;
  if(beatHistIdx >= BEAT_HISTORY_LEN) beatHistFilled=true;
  const len = beatHistFilled ? BEAT_HISTORY_LEN : beatHistIdx;
  let avg=0;
  for(let i=0;i<len;i++) avg+=beatHistory[i];
  avg /= len;
  const now = performance.now();
  const threshold = diffKey==='easy' ? 1.35 : diffKey==='medium' ? 1.45 : 1.5;
  const floor      = diffKey==='easy' ? 18   : diffKey==='medium' ? 22   : 26;
  if(energy > avg*threshold && energy > floor && (now-lastBeatTime) > MIN_BEAT_GAP_MS){
    lastBeatTime = now;
    return true;
  }
  return false;
}

function initAudio(cb){
  AC = new(window.AudioContext||window.webkitAudioContext)();
  audioEl = new Audio();
  audioEl.crossOrigin='anonymous'; audioEl.loop=true; audioEl.volume=.7;
  audioEl.src = DIFF.trackSrc;
  audioEl.addEventListener('canplay',()=>{
    const src = AC.createMediaElementSource(audioEl);
    analyser  = AC.createAnalyser();
    analyser.fftSize=512; analyser.smoothingTimeConstant=.6;
    beatBuf = new Uint8Array(analyser.frequencyBinCount);
    const g = AC.createGain(); g.gain.value=.9;
    src.connect(analyser); analyser.connect(g); g.connect(AC.destination);
    audioEl.play().then(()=>cb&&cb()).catch(()=>cb&&cb());
  },{once:true});
  audioEl.addEventListener('error',()=>cb&&cb(),{once:true});
}

// ═══════════════════════════════════════════════════════════════
// SYNTH SOUNDS
// ═══════════════════════════════════════════════════════════════
function beep(f,d=.08,t='square',v=.2){
  if(!AC)return;
  const o=AC.createOscillator(), g=AC.createGain();
  o.type=t; o.frequency.value=f;
  g.gain.setValueAtTime(v,AC.currentTime);
  g.gain.exponentialRampToValueAtTime(.001,AC.currentTime+d);
  o.connect(g); g.connect(AC.destination); o.start(); o.stop(AC.currentTime+d+.02);
}
const snd = {
  hit:    ()=>{ beep(880,.09,'square',.2); setTimeout(()=>beep(1320,.07,'square',.12),40); },
  miss:   ()=>beep(140,.2,'sawtooth',.13),
  slider: ()=>beep(440+Math.random()*180,.04,'square',.06),
  tick3:  ()=>beep(1100,.18,'square',.22),
  tick2:  ()=>beep(880,.15,'square',.2),
  tick1:  ()=>beep(660,.12,'square',.18),
  go:     ()=>{ beep(1100,.2,'square',.25); setTimeout(()=>beep(1650,.15,'square',.18),80); },
};

// ═══════════════════════════════════════════════════════════════
// GAME STATE
// ═══════════════════════════════════════════════════════════════
let score=0, combo=0, maxCombo=0, hp=100;
let paused=false, running=false;
let nHit=0, nMiss=0;
let loopRaf=null;
let mx=0, my=0, pressing=false;
let lastSpawnT=0, beatCt=0;
let pendingGroup={};
let sliderObj=null;
let spinnerObj=null;

// ═══════════════════════════════════════════════════════════════
// DYNAMIC INTENSITY
// ═══════════════════════════════════════════════════════════════
let intensity     = 0.3;
let gameStartTime = 0;

const INTENSITY_PHASES = [
  { until:10,  from:0.30, to:0.45, label:'WARM UP'  },
  { until:35,  from:0.45, to:0.72, label:'BUILD UP'  },
  { until:70,  from:0.72, to:1.0,  label:'CLIMAX'   },
  { until:999, from:1.0,  to:1.0,  label:'FRENZY'   },
];
let lastPhaseName = '';

function updateIntensity(now){
  const elapsed = (now - gameStartTime) / 1000;
  let base = 0.30;
  for(const ph of INTENSITY_PHASES){
    if(elapsed <= ph.until){
      const idx = INTENSITY_PHASES.indexOf(ph);
      const prev = idx > 0 ? INTENSITY_PHASES[idx-1] : null;
      const phStart = prev ? prev.until : 0;
      const t = Math.min(1,(elapsed-phStart)/Math.max(1,ph.until-phStart));
      base = ph.from + (ph.to-ph.from) * easeInOut(t);
      if(ph.label !== lastPhaseName){
        lastPhaseName = ph.label;
        showPhaseToast(ph.label);
      }
      break;
    }
  }
  const comboBoost = Math.min(0.12, Math.floor(combo/10)*0.015);
  intensity = Math.max(0.30, Math.min(1, base+comboBoost));
}

function easeInOut(t){ return t<.5?2*t*t:-1+(4-2*t)*t; }

function showPhaseToast(label){
  const el=document.createElement('div');
  el.style.cssText=`position:fixed;top:72px;left:50%;transform:translateX(-50%);font-family:'Black Ops One',sans-serif;font-size:11px;letter-spacing:6px;color:${DIFF.color};text-shadow:0 0 14px ${DIFF.color};pointer-events:none;z-index:300;text-transform:uppercase;animation:toastAnim .9s ease-out forwards;`;
  el.textContent=label;
  document.body.appendChild(el);
  setTimeout(()=>el.remove(),920);
}

function getDynSpawnInterval(){
  const loVal={easy:900,medium:700,hard:500}[diffKey];
  const hiVal={easy:500,medium:380,hard:260}[diffKey];
  return loVal-(loVal-hiVal)*intensity;
}

function getDynStagger(){
  const loVal={easy:380,medium:260,hard:160}[diffKey];
  const hiVal={easy:150,medium:100,hard:65}[diffKey];
  return loVal-(loVal-hiVal)*intensity;
}

function getDynMaxPerPattern(){
  const minC={easy:1,medium:1,hard:2}[diffKey];
  const maxC={easy:3,medium:4,hard:5}[diffKey];
  return Math.round(minC+(maxC-minC)*intensity);
}

function getDynMinInterval(){
  const loVal=2200;
  const hiVal={easy:1400,medium:900,hard:600}[diffKey];
  return loVal-(loVal-hiVal)*intensity;
}

// ═══════════════════════════════════════════════════════════════
// ANTI-COLLISION SYSTEM
// Minimum jarak antar circle = 2.2× diameter agar tidak pernah overlap
// ═══════════════════════════════════════════════════════════════
const COLLISION_MULTIPLIER = 2.2;

function getMinDist(){
  return DIFF.CS * COLLISION_MULTIPLIER;
}

// Cek apakah posisi bertabrakan dengan semua circle aktif di layar
function collidesWithActive(x, y){
  const minD = getMinDist();
  for(const s of activeHitCircles){
    if(!s.alive) continue;
    const dx = x-s.x, dy = y-s.y;
    if(Math.sqrt(dx*dx+dy*dy) < minD) return true;
  }
  return false;
}

// Cek apakah posisi bertabrakan dengan list posisi yang sudah dipilih
function collidesWithList(x, y, list){
  const minD = getMinDist();
  for(const p of list){
    const dx = x-p.x, dy = y-p.y;
    if(Math.sqrt(dx*dx+dy*dy) < minD) return true;
  }
  return false;
}

// Dari array raw points suatu pattern, kembalikan hanya titik yang tidak tabrakan
// — dengan circle aktif di layar
// — dengan sesama titik dalam pattern yang sama (yang sudah divalidasi)
function filterSafePoints(rawPts){
  const safe=[];
  for(const p of rawPts){
    // Clamp ke area aman (dalam layar, di bawah HUD)
    const x = Math.max(DIFF.CS+16, Math.min(innerWidth-DIFF.CS-16, p.x));
    const y = Math.max(DIFF.CS+86, Math.min(innerHeight-DIFF.CS-16, p.y));
    const fp = {x, y};
    if(!collidesWithActive(fp.x, fp.y) && !collidesWithList(fp.x, fp.y, safe)){
      safe.push(fp);
    }
  }
  return safe;
}

// Cari posisi acak yang aman, dengan max percobaan
function findSafeRandomPos(maxTries=30){
  const W=innerWidth, H=innerHeight;
  const PAD=DIFF.CS+20, HUD=86;
  for(let t=0;t<maxTries;t++){
    const x=PAD+Math.random()*(W-PAD*2);
    const y=HUD+Math.random()*(H-HUD-PAD);
    if(!collidesWithActive(x,y)) return {x,y};
  }
  return null;
}

// ═══════════════════════════════════════════════════════════════
// INPUT
// ═══════════════════════════════════════════════════════════════
document.addEventListener('mousemove', e=>{ mx=e.clientX; my=e.clientY; });
document.addEventListener('mousedown', e=>{ pressing=true; mx=e.clientX; my=e.clientY; });
document.addEventListener('mouseup',   ()=>{ pressing=false; });
document.addEventListener('touchstart',e=>{ const t=e.touches[0]; pressing=true; mx=t.clientX; my=t.clientY; },{passive:true});
document.addEventListener('touchend',  ()=>{ pressing=false; },{passive:true});
document.addEventListener('touchmove', e=>{ const t=e.touches[0]; mx=t.clientX; my=t.clientY; },{passive:true});

const $spaceKey=document.getElementById('spaceKey');
let spaceDown=false;

document.addEventListener('keydown',e=>{
  if(e.key==='Escape'&&running){ togglePause(); return; }
  if(!IS_TOUCH && e.code==='Space' && running && !paused){
    e.preventDefault();
    if(spaceDown) return;
    spaceDown=true;
    $spaceKey.classList.add('pressed');
    handleSpaceHit();
  }
});
document.addEventListener('keyup',e=>{
  if(e.code==='Space'){ spaceDown=false; $spaceKey.classList.remove('pressed'); }
});

function handleSpaceHit(){
  if(!running||paused) return;
  let best=null;
  for(const s of activeHitCircles){
    if(!s.alive) continue;
    const g=pendingGroup[s.groupId];
    if(!g||g.nextIdx!==s.idx) continue;
    const dx=mx-s.x, dy=my-s.y;
    if(Math.sqrt(dx*dx+dy*dy)<=s.SZ*0.72){
      if(!best||s.spawnT<best.spawnT) best=s;
    }
  }
  if(best){ spawnClickRipple(best.x,best.y,DIFF.color); killHitCircle(best,true); }
}

// ═══════════════════════════════════════════════════════════════
// HUD
// ═══════════════════════════════════════════════════════════════
const $score=document.getElementById('scoreVal');
const $combo=document.getElementById('comboVal');
const $hp   =document.getElementById('hpFill');
const $acc  =document.getElementById('accVal');

function updateHUD(){
  $score.textContent=score.toLocaleString();
  $combo.textContent='x'+combo;
  if(combo>0){ $score.classList.add('pop'); setTimeout(()=>$score.classList.remove('pop'),100); }
  $hp.style.width=hp+'%';
  $hp.className='hud-hp-fill '+(hp<=30?'danger':hp<=60?'warn':'ok');
  const tot=nHit+nMiss;
  $acc.textContent=tot>0?((nHit/tot)*100).toFixed(1)+'%':'--';
}

// ═══════════════════════════════════════════════════════════════
// MISS POPUP + SHOCKWAVE
// ═══════════════════════════════════════════════════════════════
function showMiss(x,y){
  const pf=document.getElementById('playfield');
  const el=document.createElement('div');
  el.className='judge-popup';
  el.style.cssText=`left:${x}px;top:${y}px;`;
  el.textContent='MISS';
  pf.appendChild(el);
  setTimeout(()=>el.remove(),520);
  const cols=['#ff2244','#ff6644','#ff2244'];
  cols.forEach((col,i)=>{
    const w=document.createElement('div'); w.className='miss-wave';
    w.style.cssText=`left:${x}px;top:${y}px;width:${DIFF.CS*1.2}px;height:${DIFF.CS*1.2}px;--mwave-col:${col};--mwave-dur:${.45+i*.12}s;--mwave-delay:${i*.07}s;`;
    pf.appendChild(w); setTimeout(()=>w.remove(),900);
  });
  for(let i=0;i<12;i++){
    const ang=(360/12)*i, dist=55+Math.random()*50;
    const sh=document.createElement('div'); sh.className='shock-shard';
    const sz=2+Math.random()*3, len=8+Math.random()*12;
    sh.style.cssText=`left:${x}px;top:${y}px;width:${len}px;height:${sz}px;background:#ff2244;box-shadow:0 0 6px #ff2244;--rot:${ang}deg;--dist:${dist}px;--sd:${.38+Math.random()*.2}s;`;
    pf.appendChild(sh); setTimeout(()=>sh.remove(),700);
  }
}

// ═══════════════════════════════════════════════════════════════
// HIT BURST + WAVE
// ═══════════════════════════════════════════════════════════════
function burst(x,y,col){
  const pf=document.getElementById('playfield');
  for(let i=0;i<14;i++){
    const p=document.createElement('div'); p.className='burst';
    const ang=Math.random()*Math.PI*2, d=30+Math.random()*65, sz=3+Math.random()*5;
    p.style.cssText=`width:${sz}px;height:${sz}px;background:${col};left:${x}px;top:${y}px;box-shadow:0 0 10px ${col},0 0 20px ${col};`;
    pf.appendChild(p);
    p.animate([
      {transform:'translate(-50%,-50%) scale(1.2)',opacity:1},
      {transform:`translate(calc(-50% + ${Math.cos(ang)*d}px),calc(-50% + ${Math.sin(ang)*d}px)) scale(0)`,opacity:0}
    ],{duration:480+Math.random()*140,easing:'cubic-bezier(.2,.8,.4,1)'}).onfinish=()=>p.remove();
  }
  const endScales=[4.5,7,10,14], durations=[.42,.56,.72,.9], delays=[0,.07,.15,.25], opacities=['ff','bb','77','33'];
  for(let i=0;i<4;i++){
    const w=document.createElement('div'); w.className='hit-wave';
    w.style.cssText=`left:${x}px;top:${y}px;width:${DIFF.CS}px;height:${DIFF.CS}px;--wave-col:${col}${opacities[i]};--wave-dur:${durations[i]}s;--wave-delay:${delays[i]}s;--wave-end:${endScales[i]};border-width:${Math.max(1,3-i)}px;`;
    pf.appendChild(w); setTimeout(()=>w.remove(),(durations[i]+delays[i])*1000+100);
  }
  const flash=document.createElement('div');
  flash.style.cssText=`position:absolute;border-radius:50%;pointer-events:none;z-index:201;left:${x}px;top:${y}px;width:${DIFF.CS*1.6}px;height:${DIFF.CS*1.6}px;background:radial-gradient(circle,${col}99 0%,${col}00 65%);transform:translate(-50%,-50%);`;
  pf.appendChild(flash);
  flash.animate(
    [{opacity:1,transform:'translate(-50%,-50%) scale(.4)'},{opacity:0,transform:'translate(-50%,-50%) scale(2.8)'}],
    {duration:320,easing:'ease-out'}
  ).onfinish=()=>flash.remove();
}

function flashMiss(){
  const el=document.getElementById('missFlash');
  el.style.transition='none'; el.style.opacity='.3';
  setTimeout(()=>{ el.style.transition='opacity .12s'; el.style.opacity='0'; },80);
}

function flashBeat(){
  const el=document.getElementById('beatPulse');
  el.style.borderColor=DIFF.color;
  el.classList.remove('flash');
  void el.offsetWidth;
  el.classList.add('flash');
}

// ═══════════════════════════════════════════════════════════════
// APPLY RESULT
// ═══════════════════════════════════════════════════════════════
function applyResult(isHit,x,y){
  if(isHit){
    score+=300+(combo*5); combo++;
    hp=Math.min(100,hp+DIFF.hp300);
    nHit++;
    snd.hit(); burst(x,y,DIFF.color);
  } else {
    combo=0; hp=Math.max(0,hp+DIFF.hpMiss);
    nMiss++;
    snd.miss(); flashMiss(); showMiss(x,y);
  }
  maxCombo=Math.max(maxCombo,combo);
  if(combo>0&&combo%10===0) spawnComboToast();
  updateHUD();
  if(hp<=0) setTimeout(endGame,100);
}

function spawnComboToast(){
  const el=document.createElement('div'); el.className='combo-toast';
  el.textContent=combo+'x COMBO!';
  el.style.color=combo>=50?'var(--gold)':DIFF.color;
  document.body.appendChild(el); setTimeout(()=>el.remove(),820);
}

// ═══════════════════════════════════════════════════════════════
// 12 PATTERNS
// Setiap pola dirancang agar jarak antar titik >> DIFF.CS
// ═══════════════════════════════════════════════════════════════
function getPatterns(){
  const W=innerWidth, H=innerHeight;
  const PAD=DIFF.CS*2.5;   // padding dari tepi layar
  const HUD=86;             // tinggi HUD
  const cx=W*.5, cy=(H+HUD)*.5;

  // Helper: pastikan titik berada dalam safe area
  function safe(x,y){
    return {
      x: Math.max(PAD, Math.min(W-PAD, x)),
      y: Math.max(HUD+PAD*.5, Math.min(H-PAD, y)),
    };
  }

  // Radius yang aman: cukup besar agar circle tidak overlap
  // Minimum jarak antar titik = DIFF.CS * COLLISION_MULTIPLIER ≈ 2.2× CS
  const minGap = DIFF.CS * COLLISION_MULTIPLIER + 10;

  // Radius melingkar yang aman untuk N titik
  // r ≥ (minGap / 2) / sin(π/N)
  function safeRadius(n){
    if(n<=1) return 0;
    return Math.ceil((minGap*0.5)/Math.sin(Math.PI/n)) + 5;
  }

  return [
    // ── Pola 1: Segitiga (3 titik) ──
    ()=>{
      const r=safeRadius(3);
      return [0,1,2].map(i=>{
        const a=-Math.PI/2+(2*Math.PI/3)*i;
        return safe(cx+Math.cos(a)*r, cy+Math.sin(a)*r*.8);
      });
    },

    // ── Pola 2: Persegi (4 titik) kiri→kanan→kanan bawah→kiri bawah ──
    ()=>{
      const r=safeRadius(4);
      return [[cx-r,cy-r*.7],[cx+r,cy-r*.7],[cx+r,cy+r*.7],[cx-r,cy+r*.7]].map(([x,y])=>safe(x,y));
    },

    // ── Pola 3: Diamond / Wajik (4 titik) ──
    ()=>{
      const r=safeRadius(4);
      return [[cx,cy-r],[cx+r,cy],[cx,cy+r],[cx-r,cy]].map(([x,y])=>safe(x,y));
    },

    // ── Pola 4: Pentagon (5 titik) berurutan searah jarum jam ──
    ()=>{
      const r=safeRadius(5);
      return [0,1,2,3,4].map(i=>{
        const a=-Math.PI/2+(2*Math.PI/5)*i;
        return safe(cx+Math.cos(a)*r, cy+Math.sin(a)*r);
      });
    },

    // ── Pola 5: Bintang / Star 5 titik (lompat-lompat) ──
    ()=>{
      const r=safeRadius(5)*1.1;
      const order=[0,2,4,1,3];
      return order.map(i=>{
        const a=-Math.PI/2+(2*Math.PI/5)*i;
        return safe(cx+Math.cos(a)*r, cy+Math.sin(a)*r);
      });
    },

    // ── Pola 6: Heksagon (6 titik) ──
    ()=>{
      const r=safeRadius(6);
      return [0,1,2,3,4,5].map(i=>{
        const a=-Math.PI/2+(2*Math.PI/6)*i;
        return safe(cx+Math.cos(a)*r, cy+Math.sin(a)*r*.9);
      });
    },

    // ── Pola 7: Zigzag Horizontal (5 titik, left→right zigzag) ──
    ()=>{
      const gap=minGap+10;
      const startX=cx-(gap*2);
      return [0,1,2,3,4].map(i=>{
        const yOff=(i%2===0)?-minGap*.5:minGap*.5;
        return safe(startX+gap*i, cy+yOff);
      });
    },

    // ── Pola 8: Diagonal Turun (4 titik) ──
    ()=>{
      const gap=minGap+8;
      return [0,1,2,3].map(i=>safe(cx-gap*1.5+gap*i, cy-gap+gap*.66*i));
    },

    // ── Pola 9: V-Shape (5 titik, tengah→kiri bawah + kanan bawah) ──
    ()=>{
      const gap=minGap+8;
      return [
        safe(cx,          cy-gap*.8),
        safe(cx-gap,      cy),
        safe(cx+gap,      cy),
        safe(cx-gap*2,    cy+gap*.8),
        safe(cx+gap*2,    cy+gap*.8),
      ];
    },

    // ── Pola 10: Spiral Dalam (5 titik, radius mengecil) ──
    ()=>{
      const pts=[];
      let r=safeRadius(5)+40;
      for(let i=0;i<5;i++){
        const a=-Math.PI/2+(2*Math.PI/5)*i;
        pts.push(safe(cx+Math.cos(a)*r, cy+Math.sin(a)*r));
        r=Math.max(minGap, r-minGap*.55);
      }
      return pts;
    },

    // ── Pola 11: Dua Kolom (4 titik, 2×2) ──
    ()=>{
      const gX=minGap+10, gY=minGap+8;
      return [
        safe(cx-gX, cy-gY*.5),
        safe(cx+gX, cy-gY*.5),
        safe(cx-gX, cy+gY*.5),
        safe(cx+gX, cy+gY*.5),
      ];
    },

    // ── Pola 12: Busur (Arc) 5 titik ──
    ()=>{
      const r=safeRadius(5)*1.15;
      return [0,1,2,3,4].map(i=>{
        const a=(Math.PI/4)+(Math.PI/2)*(i/4); // busur dari 45° ke 135°
        return safe(cx+Math.cos(a)*r, cy-Math.abs(Math.sin(a))*r*.7);
      });
    },
  // ── Pola 13: Lingkaran Penuh (6 titik melingkar berurutan) ──
    // Circle klasik osu! — ikuti lingkaran searah jarum jam
    ()=>{
      const r=safeRadius(6)*1.05;
      return [0,1,2,3,4,5].map(i=>{
        const a=(2*Math.PI/6)*i - Math.PI/2;
        return safe(cx+Math.cos(a)*r, cy+Math.sin(a)*r);
      });
    },
 
    // ── Pola 14: Salib / Plus (5 titik — tengah lalu 4 arah kardinal) ──
    // Klik tengah dulu, lalu ke atas→kanan→bawah→kiri
    ()=>{
      const gap=minGap+12;
      return [
        safe(cx,     cy),
        safe(cx,     cy-gap),
        safe(cx+gap, cy),
        safe(cx,     cy+gap),
        safe(cx-gap, cy),
      ];
    },
 
    // ── Pola 15: X-Shape (5 titik — tengah + 4 sudut diagonal) ──
    // Klik tengah dulu, lalu zigzag diagonal
    ()=>{
      const gap=Math.round((minGap+10)*0.78);
      return [
        safe(cx,     cy),
        safe(cx-gap, cy-gap),
        safe(cx+gap, cy-gap),
        safe(cx+gap, cy+gap),
        safe(cx-gap, cy+gap),
      ];
    },
 
    // ── Pola 16: Spiral Keluar (6 titik, radius membesar tiap step) ──
    // Dimulai dari tengah, spiral melebar ke luar
    ()=>{
      const pts=[];
      let r=Math.round(minGap*0.9);
      const step=Math.round(minGap*0.72);
      for(let i=0;i<6;i++){
        const a=-Math.PI/2+(2*Math.PI/6)*i;
        pts.push(safe(cx+Math.cos(a)*r, cy+Math.sin(a)*r));
        r+=step;
      }
      return pts;
    },
 
    // ── Pola 17: W-Shape (5 titik — gelombang W horizontal) ──
    // Mirip zigzag tapi amplitudo seragam, kiri ke kanan
    ()=>{
      const gX=minGap+5, gY=Math.round(minGap*0.85);
      return [
        safe(cx-gX*2, cy-gY*.5),
        safe(cx-gX,   cy+gY*.5),
        safe(cx,      cy-gY*.5),
        safe(cx+gX,   cy+gY*.5),
        safe(cx+gX*2, cy-gY*.5),
      ];
    },
 
    // ── Pola 18: Bintang David / Double Triangle (6 titik lompat) ──
    // Dua segitiga berlawanan — ikuti segitiga-1 lalu segitiga-2
    ()=>{
      const r=safeRadius(6)*1.1;
      const all=[0,1,2,3,4,5].map(i=>{
        const a=-Math.PI/2+(Math.PI/3)*i;
        return safe(cx+Math.cos(a)*r, cy+Math.sin(a)*r);
      });
      // Lompat: segitiga A (0,2,4) → segitiga B (1,3,5)
      return [all[0],all[2],all[4],all[1],all[3],all[5]];
    },
 
    // ── Pola 19: Zig-Zag Vertikal (5 titik turun kiri-kanan bergantian) ──
    // Jatuh dari atas ke bawah sambil zigzag
    ()=>{
      const gX=Math.round(minGap*0.65), gY=minGap+5;
      const startY=cy-gY*2;
      return [0,1,2,3,4].map(i=>{
        const xOff=(i%2===0)?gX:-gX;
        return safe(cx+xOff, startY+gY*i);
      });
    },
  ];
}

let patternList=[], patternQueue=[];
function refillQ(){
  const idx=[...Array(patternList.length).keys()];
  // Shuffle Fisher-Yates
  for(let i=idx.length-1;i>0;i--){ const j=Math.floor(Math.random()*(i+1)); [idx[i],idx[j]]=[idx[j],idx[i]]; }
  patternQueue.push(...idx);
}
function nextPatternPoints(){
  if(patternQueue.length<2) refillQ();
  return patternList[patternQueue.shift()]();
}

// ═══════════════════════════════════════════════════════════════
// HIT CIRCLES
// ═══════════════════════════════════════════════════════════════
let activeHitCircles=[];
let groupIdCounter=0;

function spawnHitCircle(x,y,num,groupId,groupTotal){
  const SZ=DIFF.CS;
  const pf=document.getElementById('playfield');

  const el=document.createElement('div');
  el.className=`hit-obj diff-${diffKey}`;
  el.style.cssText=`--sz:${SZ}px;left:${x-SZ/2}px;top:${y-SZ/2}px;`;
  el.style.pointerEvents=IS_TOUCH?'all':'none';

  const circ=document.createElement('div'); circ.className='hit-circle';
  const numEl=document.createElement('div'); numEl.className='hit-num'; numEl.textContent=num;
  circ.appendChild(numEl); el.appendChild(circ);

  const ring=document.createElement('div'); ring.className='approach-ring';
  const startR=SZ*3.2;
  ring.style.cssText=`width:${startR}px;height:${startR}px;left:${(SZ-startR)/2}px;top:${(SZ-startR)/2}px;`;
  el.appendChild(ring);

  pf.appendChild(el);

  const spawnT=performance.now();
  const hitT=spawnT+DIFF.AR;
  const state={el,x,y,spawnT,hitT,alive:true,idx:num,groupId,groupTotal,ring,SZ,startR};
  activeHitCircles.push(state);

  if(IS_TOUCH){
    const onTap=(e)=>{
      e.stopPropagation();
      if(!state.alive||!running||paused) return;
      const g=pendingGroup[groupId];
      if(!g||g.nextIdx!==num) return;
      spawnClickRipple(x,y,DIFF.color);
      killHitCircle(state,true);
    };
    el.addEventListener('touchstart',(e)=>{ e.preventDefault(); onTap(e); },{passive:false});
  }
}

function spawnClickRipple(x,y,col){
  const pf=document.getElementById('playfield');
  ['','r2','r3'].forEach((cls)=>{
    const r=document.createElement('div');
    r.className='click-ripple'+(cls?' '+cls:'');
    r.style.cssText=`left:${x}px;top:${y}px;--sz:${DIFF.CS*(1+(['','r2','r3'].indexOf(cls))*.2)}px;--ripple-col:${col};`;
    pf.appendChild(r); setTimeout(()=>r.remove(),900);
  });
}

function killHitCircle(state,isHit){
  if(!state.alive) return;
  state.alive=false;
  if(isHit){
    state.el.classList.add('hit-flash');
    setTimeout(()=>{ if(state.el.parentNode) state.el.remove(); },200);
  } else {
    state.el.style.filter='brightness(2) saturate(0) sepia(1) hue-rotate(300deg)';
    state.el.animate([
      {transform:'translate(0,0)',opacity:1},
      {transform:'translate(-6px,0)',opacity:.9},
      {transform:'translate(6px,0)',opacity:.8},
      {transform:'translate(-4px,0)',opacity:.6},
      {transform:'translate(0,0)',opacity:0},
    ],{duration:260,easing:'ease-out'}).onfinish=()=>{ if(state.el.parentNode) state.el.remove(); };
  }
  const g=pendingGroup[state.groupId];
  if(g){
    applyResult(isHit,state.x,state.y);
    g.clicked++;
    g.nextIdx++;
    if(g.clicked>=g.total) delete pendingGroup[state.groupId];
  }
}

function animateRings(now){
  connCtx.clearRect(0,0,connCanvas.width,connCanvas.height);
  for(let i=activeHitCircles.length-1;i>=0;i--){
    const s=activeHitCircles[i];
    if(!s.alive){ activeHitCircles.splice(i,1); continue; }
    const totalWindow=DIFF.AR+DIFF.OD_MISS_GRACE;
    const elapsed=now-s.spawnT;
    const prog=Math.max(0,Math.min(1,elapsed/totalWindow));
    const curR=s.startR*(1-prog);
    const finalR=Math.max(s.SZ,curR);
    s.ring.style.width=finalR+'px'; s.ring.style.height=finalR+'px';
    s.ring.style.left=((s.SZ-finalR)/2)+'px'; s.ring.style.top=((s.SZ-finalR)/2)+'px';
    s.ring.classList.toggle('zone',prog>.7);
    const arcR=s.SZ/2+5;
    const remain=1-prog;
    const arcCol=prog<.5?DIFF.color:prog<.75?'#ffd700':'#ff2244';
    connCtx.save();
    connCtx.strokeStyle=arcCol; connCtx.lineWidth=3; connCtx.globalAlpha=.85;
    connCtx.lineCap='round'; connCtx.shadowColor=arcCol; connCtx.shadowBlur=6;
    connCtx.beginPath();
    connCtx.arc(s.x,s.y,arcR,-Math.PI/2,-Math.PI/2+(2*Math.PI*remain),false);
    connCtx.stroke(); connCtx.restore();

    if(!IS_TOUCH){
      const dx=mx-s.x, dy=my-s.y;
      const hover=Math.sqrt(dx*dx+dy*dy)<=s.SZ*0.72;
      s.el.style.filter=hover?`drop-shadow(0 0 12px ${DIFF.color}) brightness(1.35)`:'';
    }

    if(elapsed>totalWindow&&s.alive) killHitCircle(s,false);
  }
  drawConnectors();
}

// ─── CONNECTOR ANIMATION STATE ───────────────────────────────
// Setiap pasangan (a→b) punya partikel berjalan sendiri-sendiri
const connectorParticles = {}; // key: "groupId-i", val: [{t,speed,size,opacity}]
let connectorT = 0; // global time untuk animasi sinusoidal

function getConnectorKey(groupId, idx){ return groupId+'-'+idx; }

function ensureParticles(key, count){
  if(!connectorParticles[key]){
    connectorParticles[key]=[];
    for(let i=0;i<count;i++){
      connectorParticles[key].push({
        t: i/count,                     // posisi 0..1 di sepanjang garis
        speed: 0.008+Math.random()*0.006,
        size:  2.5+Math.random()*2.5,
        opacity: 0.6+Math.random()*0.4,
      });
    }
  }
  return connectorParticles[key];
}

function cleanConnectorParticles(existingKeys){
  for(const k of Object.keys(connectorParticles)){
    if(!existingKeys.has(k)) delete connectorParticles[k];
  }
}

function drawConnectors(){
  connectorT += 0.018;
  const now = performance.now();
  const byGroup={};
  activeHitCircles.forEach(s=>{
    if(!byGroup[s.groupId]) byGroup[s.groupId]=[];
    byGroup[s.groupId].push(s);
  });

  const activeKeys = new Set();

  Object.values(byGroup).forEach(group=>{
    group.sort((a,b)=>a.idx-b.idx);

    for(let i=0;i<group.length-1;i++){
      const a=group[i], b=group[i+1];
      if(!a.alive||!b.alive) continue;

      const key = getConnectorKey(a.groupId, i);
      activeKeys.add(key);

      const prog  = Math.max(0,Math.min(1,(now-a.spawnT)/DIFF.AR));
      // Connector makin terlihat saat approach ring mendekati circle
      const alpha = 0.15 + prog*0.7;

      const dx = b.x-a.x, dy = b.y-a.y;
      const dist = Math.sqrt(dx*dx+dy*dy);
      const nx = dx/dist, ny = dy/dist; // unit vector

      // Radius circle — jangan mulai/akhiri dari pusat, mulai dari tepi circle
      const r = a.SZ/2 + 4;
      const sx = a.x + nx*r, sy = a.y + ny*r; // start point (tepi circle A)
      const ex = b.x - nx*r, ey = b.y - ny*r; // end point   (tepi circle B)

      // ── Lapisan 1: Shadow/glow luar (tebal, transparan) ──
      connCtx.save();
      connCtx.strokeStyle = DIFF.color;
      connCtx.lineWidth   = 6;
      connCtx.globalAlpha = alpha * 0.08;
      connCtx.shadowColor = DIFF.color;
      connCtx.shadowBlur  = 18;
      connCtx.lineCap     = 'round';
      connCtx.beginPath(); connCtx.moveTo(sx,sy); connCtx.lineTo(ex,ey);
      connCtx.stroke(); connCtx.restore();

      // ── Lapisan 2: Core line (tipis, terang) ──
      connCtx.save();
      connCtx.strokeStyle = DIFF.color;
      connCtx.lineWidth   = 1.5;
      connCtx.globalAlpha = alpha * 0.55;
      connCtx.shadowColor = DIFF.color;
      connCtx.shadowBlur  = 8;
      connCtx.lineCap     = 'round';
      connCtx.setLineDash([]);
      connCtx.beginPath(); connCtx.moveTo(sx,sy); connCtx.lineTo(ex,ey);
      connCtx.stroke(); connCtx.restore();

      // ── Lapisan 3: Animated dash — bergerak dari A ke B ──
      const dashOffset = -(connectorT * 120) % 28; // dash berlari ke arah B
      connCtx.save();
      connCtx.strokeStyle = '#ffffff';
      connCtx.lineWidth   = 1.2;
      connCtx.globalAlpha = alpha * 0.30;
      connCtx.lineCap     = 'round';
      connCtx.setLineDash([6, 22]);
      connCtx.lineDashOffset = dashOffset;
      connCtx.beginPath(); connCtx.moveTo(sx,sy); connCtx.lineTo(ex,ey);
      connCtx.stroke(); connCtx.restore();
      connCtx.setLineDash([]);

      // ── Lapisan 4: Partikel berjalan A→B ──
      const PARTICLE_COUNT = dist > 200 ? 4 : 3;
      const particles = ensureParticles(key, PARTICLE_COUNT);
      particles.forEach(p=>{
        p.t += p.speed;
        if(p.t > 1) p.t -= 1;

        // Posisi partikel di sepanjang garis
        const px = sx + (ex-sx)*p.t;
        const py = sy + (ey-sy)*p.t;

        // Ukuran mengecil menjelang akhir (efek perspektif)
        const scaledSize = p.size * (0.5 + 0.5*p.t);
        // Fade in di awal, fade out di akhir
        const fadeAlpha  = Math.sin(p.t * Math.PI);

        connCtx.save();
        connCtx.globalAlpha = alpha * fadeAlpha * p.opacity * 0.95;
        connCtx.fillStyle   = DIFF.color;
        connCtx.shadowColor = DIFF.color;
        connCtx.shadowBlur  = 10;
        connCtx.beginPath();
        connCtx.arc(px, py, scaledSize, 0, Math.PI*2);
        connCtx.fill();
        connCtx.restore();

        // Ekor partikel (trail kecil)
        const trailT = Math.max(0, p.t - 0.06);
        const tx = sx + (ex-sx)*trailT;
        const ty = sy + (ey-sy)*trailT;
        connCtx.save();
        connCtx.globalAlpha = alpha * fadeAlpha * p.opacity * 0.25;
        connCtx.fillStyle   = DIFF.color;
        connCtx.beginPath();
        connCtx.arc(tx, ty, scaledSize*0.5, 0, Math.PI*2);
        connCtx.fill();
        connCtx.restore();
      });

      // ── Lapisan 5: Panah arah di tengah garis ──
      const arrowT = 0.5 + Math.sin(connectorT*2)*0.04; // sedikit bouncing
      const ax = sx + (ex-sx)*arrowT;
      const ay = sy + (ey-sy)*arrowT;
      const angle = Math.atan2(dy, dx);
      const arrowSize = 6 + prog*3;

      connCtx.save();
      connCtx.globalAlpha = alpha * 0.75;
      connCtx.fillStyle   = DIFF.color;
      connCtx.shadowColor = DIFF.color;
      connCtx.shadowBlur  = 12;
      connCtx.translate(ax, ay);
      connCtx.rotate(angle);
      connCtx.beginPath();
      connCtx.moveTo(arrowSize,    0);
      connCtx.lineTo(-arrowSize*0.6,  arrowSize*0.55);
      connCtx.lineTo(-arrowSize*0.2,  0);
      connCtx.lineTo(-arrowSize*0.6, -arrowSize*0.55);
      connCtx.closePath();
      connCtx.fill();
      connCtx.restore();

      // ── Lapisan 6: Pulse ring di circle B (target berikutnya) ──
      // Hanya tampilkan di circle yang harus diklik selanjutnya
      const g = pendingGroup[b.groupId];
      const isNextTarget = g && g.nextIdx === b.idx;
      if(isNextTarget){
        const pulseR  = b.SZ/2 + 8 + Math.sin(connectorT*4)*5;
        const pulseA  = 0.35 + Math.sin(connectorT*4)*0.2;
        connCtx.save();
        connCtx.strokeStyle = DIFF.color;
        connCtx.lineWidth   = 2;
        connCtx.globalAlpha = pulseA * alpha;
        connCtx.shadowColor = DIFF.color;
        connCtx.shadowBlur  = 14;
        connCtx.beginPath();
        connCtx.arc(b.x, b.y, pulseR, 0, Math.PI*2);
        connCtx.stroke();
        connCtx.restore();
      }
    }
  });

  cleanConnectorParticles(activeKeys);
}

// ═══════════════════════════════════════════════════════════════
// SLIDER
// ═══════════════════════════════════════════════════════════════
function spawnSlider(){
  if(sliderObj||!isGroupDone()) return;
  const W=innerWidth,H=innerHeight;
  const HUD=72,PAD=90;
  const ox=PAD+Math.random()*(W-PAD*2-200);
  const oy=HUD+PAD+Math.random()*(H-HUD-PAD*2-100);
  const cpx=ox+60+Math.random()*140,cpy=oy-60+Math.random()*120;
  const ex=ox+160+Math.random()*80,ey=oy-20+Math.random()*80;
  const pts=[];
  for(let t=0;t<=1;t+=.02){
    const mt=1-t;
    pts.push({x:mt*mt*ox+2*mt*t*cpx+t*t*ex,y:mt*mt*oy+2*mt*t*cpy+t*t*ey});
  }
  const SZ=DIFF.CS;
  const startEl=document.createElement('div');
  startEl.className=`hit-obj diff-${diffKey}`;
  startEl.style.cssText=`--sz:${SZ}px;left:${ox-SZ/2}px;top:${oy-SZ/2}px;pointer-events:none;`;
  const startCirc=document.createElement('div'); startCirc.className='hit-circle';
  const startNum=document.createElement('div'); startNum.className='hit-num'; startNum.textContent='◎';
  startCirc.appendChild(startNum); startEl.appendChild(startCirc);
  document.getElementById('playfield').appendChild(startEl);
  const BSZ=DIFF.CS+8;
  const ballEl=document.createElement('div');
  ballEl.className=`slider-ball diff-${diffKey}`;
  ballEl.style.cssText=`--bsz:${BSZ}px;width:${BSZ}px;height:${BSZ}px;left:${ox-BSZ/2}px;top:${oy-BSZ/2}px;display:none;`;
  document.getElementById('playfield').appendChild(ballEl);
  const endEl=document.createElement('div');
  endEl.style.cssText=`position:absolute;width:${SZ*.7}px;height:${SZ*.7}px;border-radius:50%;border:2px solid ${DIFF.color};background:rgba(0,0,0,.4);left:${ex-SZ*.35}px;top:${ey-SZ*.35}px;opacity:.6;z-index:30;pointer-events:none;`;
  document.getElementById('playfield').appendChild(endEl);
  const ring=document.createElement('div'); ring.className='approach-ring';
  const startR=SZ*3.2;
  ring.style.cssText=`width:${startR}px;height:${startR}px;left:${(SZ-startR)/2}px;top:${(SZ-startR)/2}px;`;
  startEl.appendChild(ring);
  const spawnT=performance.now();
  sliderObj={pts,ox,oy,ex,ey,startEl,ballEl,endEl,ring,startR,SZ,spawnT,progress:0,following:false,hit:false,done:false,BSZ,lastTrailT:0};

  const activateSlider=()=>{
    if(!sliderObj||sliderObj.hit||!running||paused) return;
    const dx=mx-ox,dy=my-oy;
    if(Math.sqrt(dx*dx+dy*dy)<=SZ*.8){
      sliderObj.hit=true; sliderObj.following=true;
      ballEl.style.display='block';
      applyResult(true,ox,oy);
    }
  };
  document.addEventListener('mousedown',activateSlider);
  document.addEventListener('touchstart',activateSlider,{passive:true});
  sliderObj._removeActivate=()=>{
    document.removeEventListener('mousedown',activateSlider);
    document.removeEventListener('touchstart',activateSlider);
  };
  sliderObj._timeout=setTimeout(()=>finishSlider(false),DIFF.sliderDur+DIFF.AR);
}

function tickSlider(now){
  if(!sliderObj||sliderObj.done) return;
  const s=sliderObj;
  const prog=Math.max(0,Math.min(1,(now-s.spawnT)/DIFF.AR));
  const curR=s.startR+(s.SZ-s.startR)*prog;
  s.ring.style.width=curR+'px'; s.ring.style.height=curR+'px';
  s.ring.style.left=((s.SZ-curR)/2)+'px'; s.ring.style.top=((s.SZ-curR)/2)+'px';
  s.ring.classList.toggle('zone',Math.abs(curR-s.SZ)<s.SZ*.25);
  sldCtx.clearRect(0,0,sldCanvas.width,sldCanvas.height);
  if(s.pts.length>1){
    sldCtx.save(); sldCtx.strokeStyle=DIFF.color; sldCtx.globalAlpha=.12; sldCtx.lineWidth=s.SZ*.55; sldCtx.lineCap='round'; sldCtx.lineJoin='round';
    sldCtx.beginPath(); sldCtx.moveTo(s.pts[0].x,s.pts[0].y); s.pts.forEach(p=>sldCtx.lineTo(p.x,p.y)); sldCtx.stroke(); sldCtx.restore();
    sldCtx.save(); sldCtx.strokeStyle=DIFF.color; sldCtx.globalAlpha=.55; sldCtx.lineWidth=4; sldCtx.lineCap='round';
    sldCtx.beginPath(); sldCtx.moveTo(s.pts[0].x,s.pts[0].y); s.pts.forEach(p=>sldCtx.lineTo(p.x,p.y)); sldCtx.stroke(); sldCtx.restore();
  }
  if(!s.following) return;
  const cp=s.pts[Math.min(Math.floor(s.progress),s.pts.length-1)];
  const dx=mx-cp.x,dy=my-cp.y;
  if(Math.sqrt(dx*dx+dy*dy)<s.SZ*.9) s.progress=Math.min(s.progress+2.5,s.pts.length-1);
  const pi=Math.min(Math.floor(s.progress),s.pts.length-1);
  const bp=s.pts[pi];
  s.ballEl.style.left=(bp.x-s.BSZ/2)+'px'; s.ballEl.style.top=(bp.y-s.BSZ/2)+'px';
  if(now-s.lastTrailT>35){
    s.lastTrailT=now;
    const td=document.createElement('div'); td.className='trail';
    const tsz=6+Math.random()*6;
    td.style.cssText=`width:${tsz}px;height:${tsz}px;background:${DIFF.color};box-shadow:0 0 5px ${DIFF.color};left:${bp.x-tsz/2}px;top:${bp.y-tsz/2}px;`;
    document.getElementById('playfield').appendChild(td); setTimeout(()=>td.remove(),300);
    snd.slider();
  }
  if(s.progress>=s.pts.length-1) finishSlider(true);
}

function finishSlider(success){
  if(!sliderObj||sliderObj.done) return;
  sliderObj.done=true;
  clearTimeout(sliderObj._timeout);
  if(sliderObj._removeActivate) sliderObj._removeActivate();
  const s=sliderObj;
  if(s.startEl.parentNode) s.startEl.remove();
  if(s.ballEl.parentNode)  s.ballEl.remove();
  if(s.endEl.parentNode)   s.endEl.remove();
  sldCtx.clearRect(0,0,sldCanvas.width,sldCanvas.height);
  if(success&&s.following){ burst(s.ex,s.ey,DIFF.color); applyResult(true,s.ex,s.ey); }
  else if(!s.hit){ applyResult(false,s.ox,s.oy); }
  sliderObj=null;
}

// ═══════════════════════════════════════════════════════════════
// SPINNER
// ═══════════════════════════════════════════════════════════════
function spawnSpinner(){
  if(spinnerObj||!isGroupDone()) return;
  const W=innerWidth,H=innerHeight;
  const sx=W*.5,sy=H*.5+30;
  const SR=Math.min(W,H)*.32;
  const pf=document.getElementById('playfield');
  const wrap=document.createElement('div'); wrap.className='spinner-wrap';
  wrap.style.cssText=`width:${SR*2}px;height:${SR*2}px;left:${sx-SR}px;top:${sy-SR}px;`;
  const outer=document.createElement('div'); outer.className='spinner-outer'; wrap.appendChild(outer);
  const svg=document.createElementNS('http://www.w3.org/2000/svg','svg');
  svg.setAttribute('width',SR*2); svg.setAttribute('height',SR*2); svg.className='spinner-progress-ring';
  const circ=document.createElementNS('http://www.w3.org/2000/svg','circle');
  const perim=2*Math.PI*(SR-6);
  circ.setAttribute('cx',SR); circ.setAttribute('cy',SR); circ.setAttribute('r',SR-6);
  circ.style.cssText=`fill:none;stroke:${DIFF.color};stroke-width:3;stroke-dasharray:${perim};stroke-dashoffset:${perim};stroke-linecap:round;transform:rotate(-90deg);transform-origin:center;transition:stroke-dashoffset .1s;opacity:.7;`;
  svg.appendChild(circ); wrap.appendChild(svg);
  const needle=document.createElement('div'); needle.className='spinner-needle'; wrap.appendChild(needle);
  const center=document.createElement('div'); center.className='spinner-center'; wrap.appendChild(center);
  const label=document.createElement('div'); label.className='spinner-label'; label.textContent='SPIN!'; wrap.appendChild(label);
  pf.appendChild(wrap);
  spinnerObj={wrap,needle,circ,label,perim,SR,cx:sx,cy:sy,dur:DIFF.spinnerDur,spawnT:performance.now(),
    angle:0,lastAngle:null,totalSpin:0,required:720,done:false};
  spinnerObj._timeout=setTimeout(()=>finishSpinner(),DIFF.spinnerDur+200);
}

function tickSpinner(now){
  if(!spinnerObj||spinnerObj.done) return;
  const s=spinnerObj;
  const dx=mx-s.cx,dy=my-s.cy;
  const curAng=Math.atan2(dy,dx)*180/Math.PI;
  if(s.lastAngle!==null){
    let dAng=curAng-s.lastAngle;
    if(dAng>180)dAng-=360; if(dAng<-180)dAng+=360;
    if(pressing&&Math.sqrt(dx*dx+dy*dy)>30) s.totalSpin+=Math.abs(dAng);
    s.angle+=Math.abs(dAng)*(pressing?1:0);
  }
  s.lastAngle=curAng;
  s.needle.style.transform=`rotate(${s.angle}deg)`;
  const pct=Math.min(1,s.totalSpin/s.required);
  s.circ.style.strokeDashoffset=(s.perim*(1-pct));
  s.label.textContent=s.totalSpin>=s.required?'DONE!':'SPIN!';
  if(pct>=1) s.label.style.color='var(--green)';
  if(now-s.spawnT>=s.dur) finishSpinner();
}

function finishSpinner(){
  if(!spinnerObj||spinnerObj.done) return;
  spinnerObj.done=true;
  clearTimeout(spinnerObj._timeout);
  const s=spinnerObj;
  const pct=Math.min(1,s.totalSpin/s.required);
  if(s.wrap.parentNode) s.wrap.remove();
  applyResult(pct>=0.2,s.cx,s.cy);
  spinnerObj=null;
}

// ═══════════════════════════════════════════════════════════════
// SPAWN SYSTEM — SEQUENTIAL (pola baru hanya spawn jika pola
// sebelumnya sudah SELESAI semua — semua circle sudah diklik/miss)
// ═══════════════════════════════════════════════════════════════
let staggerTimers=[];

/**
 * isGroupDone():
 * Mengembalikan true HANYA jika:
 *   1. Tidak ada pendingGroup yang aktif (semua circle sudah diklik/miss)
 *   2. Tidak ada circle yang masih hidup di layar
 *   3. Tidak ada stagger timer yang masih berjalan
 *
 * Ini adalah kunci agar pola benar-benar SEQUENTIAL — pola baru
 * tidak akan pernah di-spawn sebelum pola lama benar-benar selesai.
 */
function isGroupDone(){
  // Masih ada stagger timer berjalan = masih ada circle yang belum di-spawn
  if(staggerTimers.length > 0) return false;
  // Masih ada pending group = ada circle yang belum diklik/di-miss
  if(Object.keys(pendingGroup).length > 0) return false;
  // Masih ada circle hidup di layar
  const alive = activeHitCircles.filter(s=>s.alive).length;
  if(alive > 0) return false;
  return true;
}

let beatQueue=[];

function onBeatDetected(now){ beatQueue.push(now); }

function processSpawnQueue(now){
  if(!running||paused) return;
  if(beatQueue.length===0) return;
  // Hanya proses jika grup sebelumnya BENAR-BENAR sudah selesai
  if(!isGroupDone()||sliderObj||spinnerObj){ beatQueue=[]; return; }
  beatQueue=[];
  lastSpawnT=now; beatCt++;
  if(beatCt%10===0) spawnSpinner();
  else if(beatCt%7===0) spawnSlider();
  else if(beatCt%2===1) spawnPattern();
  else spawnSingleNote();
}

/**
 * spawnPattern():
 * 1. Ambil titik dari pattern berikutnya
 * 2. Filter titik yang aman (tidak tabrakan dengan circle aktif)
 * 3. Spawn circle satu per satu dengan stagger
 * 4. Stagger timer di-track di staggerTimers[] agar isGroupDone()
 *    tahu masih ada yang berjalan
 */
function spawnPattern(){
  const rawPts = nextPatternPoints();

  // Filter titik yang tidak tabrakan
  const safePts = filterSafePoints(rawPts);

  // Tidak ada titik aman → skip, coba lagi di beat berikutnya
  if(safePts.length === 0) return;

  const dynMax  = getDynMaxPerPattern();
  const hardCap = diffKey==='easy'?3:diffKey==='medium'?4:safePts.length;
  const count   = Math.min(safePts.length, Math.min(hardCap, Math.max(1, dynMax)));

  const gId = ++groupIdCounter;
  const stagger = getDynStagger();

  // Daftarkan group SEBELUM spawn circle apapun
  pendingGroup[gId] = {total:count, clicked:0, nextIdx:1};

  for(let i=0;i<count;i++){
    const p   = safePts[i];
    const tid = setTimeout(()=>{
      if(!running||paused) return;
      if(!pendingGroup[gId]) return;

      // Validasi ulang: pastikan posisi masih aman saat timer aktual berjalan
      // (circle lain mungkin sudah di-spawn sejak filterSafePoints dipanggil)
      if(!collidesWithActive(p.x, p.y)){
        spawnHitCircle(p.x, p.y, i+1, gId, count);
      } else {
        // Posisi sudah ditempati — kurangi total group
        const g=pendingGroup[gId];
        if(g){
          g.total = Math.max(g.clicked+1, g.total-1);
          if(g.clicked >= g.total) delete pendingGroup[gId];
        }
      }

      // Hapus timer ini dari tracking list
      const idx = staggerTimers.indexOf(tid);
      if(idx !== -1) staggerTimers.splice(idx, 1);
    }, i * stagger);

    staggerTimers.push(tid);
  }
}

/**
 * spawnSingleNote(): spawn satu circle di posisi aman
 */
function spawnSingleNote(){
  const pos = findSafeRandomPos(30);
  if(!pos) return;
  const gId = ++groupIdCounter;
  pendingGroup[gId] = {total:1, clicked:0, nextIdx:1};
  spawnHitCircle(pos.x, pos.y, 1, gId, 1);
}

// Intensitas VFX
let lastVFXIntensity=-1;
function updateIntensityVFX(){
  if(Math.abs(intensity-lastVFXIntensity)<0.02) return;
  lastVFXIntensity=intensity;
  const barFill=document.getElementById('songBarFill');
  if(intensity<0.5) barFill.style.background='linear-gradient(90deg,#06ffa5,#4cc9f0)';
  else if(intensity<0.78) barFill.style.background='linear-gradient(90deg,#ffd700,#f77f00)';
  else barFill.style.background='linear-gradient(90deg,#f72585,#ff2244)';
}

// ═══════════════════════════════════════════════════════════════
// MAIN LOOP
// ═══════════════════════════════════════════════════════════════
function gameLoop(now){
  if(!running||paused){ loopRaf=requestAnimationFrame(gameLoop); return; }

  if(audioEl&&audioEl.duration){
    document.getElementById('songBarFill').style.width=((audioEl.currentTime/audioEl.duration)*100)+'%';
    if(audioEl.currentTime>=audioEl.duration-.5){ endGame(); return; }
  }

  updateIntensity(now);

  const beat=detectBeat();
  if(beat){
    flashBeat();
    const canSpawn=isGroupDone()&&!sliderObj&&!spinnerObj&&(now-lastSpawnT)>getDynSpawnInterval();
    if(canSpawn) onBeatDetected(now);
  }
  processSpawnQueue(now);

  // Fallback: jika terlalu lama tidak ada spawn dan layar kosong
  if((now-lastSpawnT)>getDynMinInterval()&&isGroupDone()&&!sliderObj&&!spinnerObj){
    lastSpawnT=now; beatCt++; spawnPattern();
  }

  animateRings(now);
  tickSlider(now);
  tickSpinner(now);
  updateIntensityVFX();

  loopRaf=requestAnimationFrame(gameLoop);
}

// ═══════════════════════════════════════════════════════════════
// COUNTDOWN
// ═══════════════════════════════════════════════════════════════
function runCountdown(cb){
  const el=document.getElementById('countdown');
  const num=document.getElementById('cdNum');
  const sub=document.getElementById('cdSub');
  el.classList.remove('hidden');
  let c=3;
  const tick=()=>{
    if(c>0){
      num.textContent=c;
      num.style.color=c===1?DIFF.color:c===2?'var(--cyan)':'#fff';
      num.style.animation='none'; void num.offsetWidth; num.style.animation='cdp .55s ease-out';
      const sfn=[null,snd.tick1,snd.tick2,snd.tick3][c]; if(sfn) sfn();
      c--; setTimeout(tick,850);
    } else {
      num.textContent='GO!'; num.style.color=DIFF.color;
      num.style.animation='none'; void num.offsetWidth; num.style.animation='cdp .5s ease-out';
      sub.textContent=DIFF.label+' MODE';
      snd.go();
      setTimeout(()=>{ el.classList.add('hidden'); cb(); },650);
    }
  };
  tick();
}

// ═══════════════════════════════════════════════════════════════
// START / STOP
// ═══════════════════════════════════════════════════════════════
function startGame(){
  running=true; paused=false;
  score=0; combo=0; maxCombo=0; hp=100;
  nHit=0; nMiss=0;
  beatCt=0; lastSpawnT=0;
  staggerTimers.forEach(clearTimeout); staggerTimers=[];
  activeHitCircles=[]; pendingGroup={};
  beatQueue=[];
  beatHistIdx=0; beatHistFilled=false; beatHistory.fill(0);
  sliderObj=null; spinnerObj=null; spaceDown=false;
  // Reset connector animation state
  for(const k of Object.keys(connectorParticles)) delete connectorParticles[k];
  connectorT=0;
  intensity=0.30; gameStartTime=performance.now(); lastPhaseName=''; lastVFXIntensity=-1;
  patternList=getPatterns(); patternQueue=[]; refillQ();
  groupIdCounter=0;
  updateHUD();
  document.getElementById('gameOver').classList.remove('show');
  document.querySelectorAll('.hit-obj,.slider-ball,.spinner-wrap').forEach(e=>e.remove());
  connCtx.clearRect(0,0,connCanvas.width,connCanvas.height);
  sldCtx.clearRect(0,0,sldCanvas.width,sldCanvas.height);
  loopRaf=requestAnimationFrame(gameLoop);
}

function togglePause(){
  paused=!paused;
  if(audioEl) paused?audioEl.pause():audioEl.play();
  document.getElementById('pauseOverlay').classList.toggle('show',paused);
}

function endGame(){
  running=false;
  cancelAnimationFrame(loopRaf);
  staggerTimers.forEach(clearTimeout); staggerTimers=[];
  if(audioEl){ audioEl.pause(); audioEl.currentTime=0; }
  document.querySelectorAll('.hit-obj,.slider-ball,.spinner-wrap,.trail,.burst,.judge-popup').forEach(e=>e.remove());
  connCtx.clearRect(0,0,connCanvas.width,connCanvas.height);
  sldCtx.clearRect(0,0,sldCanvas.width,sldCanvas.height);
  const tot=nHit+nMiss;
  const acc=tot>0?(nHit/tot*100):0;
  const rank=
    diffKey==='easy'  ?(score>=80000?'S':score>=50000?'A':score>=30000?'B':score>=15000?'C':'D'):
    diffKey==='medium'?(score>=110000?'S':score>=75000?'A':score>=50000?'B':score>=30000?'C':'D'):
                       (score>=130000?'S':score>=90000?'A':score>=65000?'B':score>=40000?'C':'D');
  const rc={S:'var(--gold)',A:'var(--pink)',B:'var(--cyan)',C:'#888',D:'#444'};
  const rankTitles={S:'LEGENDARY',A:'EXCELLENT',B:'WELL DONE',C:'KEEP GOING',D:'GAME OVER'};
  const rankSubs={S:'⚡ Perfect Domination!',A:'🔥 Outstanding Performance!',B:'✔ Solid Run!',C:'↑ Room to Improve',D:'Session Complete'};
  document.getElementById('goTitle').textContent=rankTitles[rank];
  document.getElementById('goTitle').style.color=rc[rank];
  document.getElementById('goTitle').style.textShadow='0 0 40px '+rc[rank];
  document.getElementById('goSub').textContent=rankSubs[rank];
  document.getElementById('goScore').textContent=score.toLocaleString();
  document.getElementById('goCombo').textContent=maxCombo;
  document.getElementById('goAcc').textContent=acc.toFixed(1)+'%';
  document.getElementById('goHits').textContent=nHit+' / '+nMiss;
  document.getElementById('goRank').textContent='RANK — '+rank;
  document.getElementById('goRank').style.color=rc[rank];
  document.getElementById('goRank').style.borderColor=rc[rank];
  document.getElementById('gameOver').classList.add('show');
  submitScore(score);
}

function submitScore(s){
  fetch('{{ route("score.submit") }}',{
    method:'POST',
    headers:{'Content-Type':'application/json','X-CSRF-TOKEN':document.querySelector('meta[name=csrf-token]').content},
    body:JSON.stringify({score:s,difficulty:diffKey})
  }).catch(()=>{});
}

function restartGame(){
  document.getElementById('gameOver').classList.remove('show');
  if(audioEl){ audioEl.currentTime=0; audioEl.play(); }
  runCountdown(startGame);
}

function goLobby(){
  if(audioEl){ audioEl.pause(); audioEl.src=''; }
  window.location.href='{{ route("lobby") }}';
}

function goLeaderboard(){
  if(audioEl){ audioEl.pause(); audioEl.src=''; }
  window.location.href='{{ route("leaderboard") }}';
}

// ═══════════════════════════════════════════════════════════════
// INIT
// ═══════════════════════════════════════════════════════════════
document.addEventListener('click',function init(){
  document.removeEventListener('click',init);
  initAudio(()=>runCountdown(startGame));
},{once:true});
</script>
</body>
</html>