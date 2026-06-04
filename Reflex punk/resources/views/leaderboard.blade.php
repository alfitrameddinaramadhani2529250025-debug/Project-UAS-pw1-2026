<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Reflex Punk — Leaderboard</title>
@vite(['resources/css/app.css'])
<style>
  @import url('https://fonts.googleapis.com/css2?family=Black+Ops+One&family=Barlow+Condensed:wght@400;700;900&display=swap');

  *{margin:0;padding:0;box-sizing:border-box;}
  body{
    background:#0a0a0a;min-height:100vh;
    font-family:'Barlow Condensed',sans-serif;color:#fff;
    display:flex;flex-direction:column;align-items:center;padding:40px 20px;
  }
  body::after{
    content:"";position:fixed;inset:0;
    background:repeating-linear-gradient(0deg,transparent,transparent 2px,rgba(0,0,0,0.18) 2px,rgba(0,0,0,0.18) 4px);
    pointer-events:none;z-index:100;
  }

  .bracket{position:fixed;width:40px;height:40px;z-index:20;opacity:0.5;}
  .bracket.tl{top:16px;left:16px;border-top:2px solid #4cc9f0;border-left:2px solid #4cc9f0;}
  .bracket.tr{top:16px;right:16px;border-top:2px solid #f72585;border-right:2px solid #f72585;}
  .bracket.bl{bottom:16px;left:16px;border-bottom:2px solid #f72585;border-left:2px solid #f72585;}
  .bracket.br{bottom:16px;right:16px;border-bottom:2px solid #4cc9f0;border-right:2px solid #4cc9f0;}

  h1{
    font-family:'Black Ops One',sans-serif;
    font-size:clamp(36px,8vw,72px);letter-spacing:6px;
    text-shadow:0 0 40px rgba(247,37,133,0.8);
    margin-bottom:6px;
  }
  h1 span{color:#f72585;}

  .subtitle{
    font-size:13px;font-weight:700;letter-spacing:6px;text-transform:uppercase;
    color:#4cc9f0;margin-bottom:30px;
    text-shadow:0 0 12px rgba(76,201,240,0.5);
  }

  /* Difficulty tabs */
  .tabs{display:flex;gap:8px;margin-bottom:28px;}
  .tab{
    padding:8px 24px;font-family:'Barlow Condensed',sans-serif;
    font-size:13px;font-weight:700;letter-spacing:3px;text-transform:uppercase;
    background:transparent;border:1px solid #333;color:#555;
    cursor:pointer;text-decoration:none;transition:all .2s;
  }
  .tab:hover{border-color:#4cc9f0;color:#4cc9f0;}
  .tab.active{border-color:#f72585;color:#fff;background:rgba(247,37,133,0.15);}

  /* Table */
  .board{width:100%;max-width:760px;}
  .board-header,.board-row{
    display:grid;
    grid-template-columns:48px 1fr 120px 64px 64px 64px;
    gap:0;align-items:center;
  }
  .board-header{
    font-size:11px;font-weight:700;letter-spacing:3px;color:#444;
    text-transform:uppercase;border-bottom:1px solid #222;padding:0 12px 10px;
  }
  .board-row{
    padding:12px;border-bottom:1px solid #111;
    transition:background .15s;
  }
  .board-row:hover{background:rgba(255,255,255,0.03);}

  .rank{font-size:18px;font-weight:900;color:#333;text-align:center;}
  .rank.gold  {color:#ffd700;text-shadow:0 0 10px rgba(255,215,0,.5);}
  .rank.silver{color:#c0c0c0;}
  .rank.bronze{color:#cd7f32;}

  .player{font-size:18px;font-weight:700;letter-spacing:1px;}
  .score-val{font-size:22px;font-weight:900;color:#f72585;letter-spacing:2px;text-align:right;}
  .meta{font-size:12px;letter-spacing:1px;color:#555;text-align:center;}
  .acc{color:#4cc9f0;}

  .empty{
    text-align:center;padding:60px 0;
    font-size:14px;letter-spacing:4px;color:#333;text-transform:uppercase;
  }

  .back-btn{
    margin-top:32px;padding:12px 40px;
    font-family:'Black Ops One',sans-serif;font-size:16px;letter-spacing:4px;
    background:#f72585;color:#fff;border:none;cursor:pointer;
    clip-path:polygon(6px 0,100% 0,calc(100% - 6px) 100%,0 100%);
    text-decoration:none;display:inline-block;
    transition:background .2s;
  }
  .back-btn:hover{background:#ff006e;}
</style>
</head>
<body>

<div class="bracket tl"></div>
<div class="bracket tr"></div>
<div class="bracket bl"></div>
<div class="bracket br"></div>

<h1>LEADER<span>BOARD</span></h1>
<div class="subtitle">Hall of Fame — {{ strtoupper($difficulty) }} Mode</div>

<div class="tabs">
  @foreach(['easy','normal','hard','punk'] as $d)
    <a href="{{ route('leaderboard', ['difficulty' => $d]) }}"
       class="tab {{ $difficulty === $d ? 'active' : '' }}">
      {{ strtoupper($d) }}
    </a>
  @endforeach
</div>

<div class="board">
  <div class="board-header">
    <div>#</div>
    <div>Player</div>
    <div style="text-align:right">Score</div>
    <div style="text-align:center">Level</div>
    <div style="text-align:center">Combo</div>
    <div style="text-align:center">Acc%</div>
  </div>

  @forelse($scores as $i => $s)
    @php
      $rankClass = match($i) { 0 => 'gold', 1 => 'silver', 2 => 'bronze', default => '' };
    @endphp
    <div class="board-row">
      <div class="rank {{ $rankClass }}">
        {{ $i === 0 ? '👑' : ($i + 1) }}
      </div>
      <div class="player">{{ $s->player_name }}</div>
      <div class="score-val">{{ number_format($s->score) }}</div>
      <div class="meta">{{ $s->level }}</div>
      <div class="meta">x{{ $s->combo_max }}</div>
      <div class="meta acc">{{ $s->accuracy }}%</div>
    </div>
  @empty
    <div class="empty">No scores yet — be the first!</div>
  @endforelse
</div>

<a href="{{ route('lobby') }}" class="back-btn">← BACK TO LOBBY</a>

</body>
</html>
