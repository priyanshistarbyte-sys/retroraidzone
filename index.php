<?php include 'header.php'; ?>

<style>
/* ════════════════════════════
   RETRORAIDZONE — COMIC BOOK POP ART
   index.php
════════════════════════════ */

/* Halftone helper */
.halftone {
    background-image: radial-gradient(circle, rgba(0,0,0,0.07) 1px, transparent 1px);
    background-size: 14px 14px;
}

/* ── HERO ── */
.hero-section {
    background: var(--bg);
    padding: 80px 0 70px;
    border-bottom: 4px solid var(--black);
    position: relative; overflow: hidden;
}
.hero-section::before {
    content: '';
    position: absolute; inset: 0;
    background-image: radial-gradient(circle, rgba(0,0,0,0.06) 1px, transparent 1px);
    background-size: 16px 16px;
    pointer-events: none;
}

.hero-layout {
    display: grid; grid-template-columns: 1fr 1fr;
    gap: 60px; align-items: center; position: relative; z-index: 1;
}

/* Action word badge */
.action-badge {
    display: inline-block;
    background: var(--yellow);
    border: 3px solid var(--black);
    border-radius: 4px;
    font-family: 'Bangers', cursive;
    font-size: 0.85rem; letter-spacing: 0.2em;
    color: var(--black); padding: 6px 18px;
    box-shadow: 3px 3px 0 var(--black);
    margin-bottom: 22px; transform: rotate(-2deg);
    white-space: nowrap;
}

.hero-h1 {
    font-family: 'Bangers', cursive;
    font-size: clamp(3.5rem, 9vw, 6.5rem);
    line-height: 0.93; letter-spacing: 0.03em;
    color: var(--black); margin-bottom: 24px;
}
.hero-h1 .line-red  { color: var(--red); display: block; }
.hero-h1 .line-blue { color: var(--blue); display: block; }

.hero-desc {
    font-family: 'Nunito Sans', sans-serif;
    font-size: 1rem; font-weight: 700;
    color: var(--muted); line-height: 1.7;
    max-width: 460px; margin-bottom: 32px;
}

.hero-btns { display: flex; gap: 16px; flex-wrap: wrap; margin-bottom: 36px; }

.hero-chips { display: flex; flex-wrap: wrap; gap: 8px; }
.hero-chip {
    font-family: 'Nunito Sans', sans-serif;
    font-size: 0.72rem; font-weight: 800;
    text-transform: uppercase; letter-spacing: 0.08em;
    color: var(--black);
    border: 2px solid var(--black); border-radius: 20px;
    background: var(--white);
    padding: 5px 14px;
    box-shadow: 2px 2px 0 var(--black);
}

/* ── COMIC PANEL (right side of hero) ── */
.comic-panel {
    background: var(--white);
    border: 4px solid var(--black);
    border-radius: 8px;
    box-shadow: 8px 8px 0 var(--black);
    overflow: hidden;
    position: relative;
}
.cp-header {
    background: var(--blue); color: var(--white);
    font-family: 'Bangers', cursive; font-size: 0.7rem;
    letter-spacing: 0.22em; text-transform: uppercase;
    padding: 8px 16px;
    border-bottom: 3px solid var(--black);
    display: flex; align-items: center; gap: 10px;
}
.cp-dot { width: 10px; height: 10px; border-radius: 50%; border: 2px solid rgba(255,255,255,0.5); }
.cp-body { padding: 0; }
.cp-row {
    display: flex; align-items: center;
    padding: 16px 20px; gap: 16px;
    border-bottom: 2px solid var(--black);
    font-family: 'Nunito Sans', sans-serif;
    font-size: 0.85rem; font-weight: 800;
}
.cp-row:last-child { border-bottom: none; }
.cp-row.yellow { background: var(--yellow); }
.cp-row.red    { background: var(--red); color: #fff; }
.cp-row.blue   { background: var(--blue); color: #fff; }
.cp-row.cream  { background: var(--bg); }
.cp-icon { font-size: 1.6rem; flex-shrink: 0; }
.cp-big {
    font-family: 'Bangers', cursive;
    font-size: 4rem; letter-spacing: 0.04em;
    line-height: 1; color: var(--black);
    text-align: center; padding: 16px 20px;
    background: var(--yellow); border-bottom: 3px solid var(--black);
}
.cp-big span { display: block; font-size: 0.7rem; font-family: 'Nunito Sans',sans-serif; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase; color: var(--muted); }

/* Speech bubble */
.speech-bubble {
    background: var(--white);
    border: 3px solid var(--black); border-radius: 16px;
    font-family: 'Bangers', cursive;
    font-size: 1.6rem; letter-spacing: 0.06em;
    color: var(--red); padding: 12px 22px;
    display: inline-block;
    box-shadow: 4px 4px 0 var(--black);
    position: relative; margin: 16px 20px;
}
.speech-bubble::before {
    content: '';
    position: absolute; bottom: -18px; left: 30px;
    border: 9px solid transparent;
    border-top-color: var(--black);
}
.speech-bubble::after {
    content: '';
    position: absolute; bottom: -12px; left: 32px;
    border: 7px solid transparent;
    border-top-color: var(--white);
}

/* ── RED TICKER ── */
.ticker-wrap {
    background: var(--red);
    border-top: 4px solid var(--black); border-bottom: 4px solid var(--black);
    overflow: hidden; padding: 11px 0;
}
.ticker-track {
    display: inline-flex; white-space: nowrap;
    animation: ticker 26s linear infinite;
}
.ticker-track span {
    font-family: 'Bangers', cursive;
    font-size: 1rem; letter-spacing: 0.14em; text-transform: uppercase;
    color: var(--white); padding: 0 24px;
}
@keyframes ticker { from{transform:translateX(0)} to{transform:translateX(-50%)} }

/* ── STAT STRIP ── */
.stat-strip { display: grid; grid-template-columns: repeat(4,1fr); border-bottom: 4px solid var(--black); }
.stat-item {
    padding: 32px 20px; text-align: center;
    border-right: 3px solid var(--black);
}
.stat-item:last-child { border-right: none; }
.stat-item:nth-child(1) { background: var(--yellow); }
.stat-item:nth-child(2) { background: var(--red); color: #fff; }
.stat-item:nth-child(3) { background: var(--blue); color: #fff; }
.stat-item:nth-child(4) { background: var(--bg2); }
.stat-num {
    font-family: 'Bangers', cursive;
    font-size: 3.5rem; line-height: 1; margin-bottom: 6px; letter-spacing: 0.04em;
}
.stat-lbl {
    font-family: 'Nunito Sans', sans-serif;
    font-size: 0.68rem; font-weight: 800;
    text-transform: uppercase; letter-spacing: 0.12em; opacity: 0.8;
}

/* ── GAMES SECTION ── */
.games-section {
    padding: 90px 0;
    background: var(--bg);
    border-bottom: 4px solid var(--black);
}
.sec-label {
    font-family: 'Nunito Sans', sans-serif;
    font-size: 0.68rem; font-weight: 900;
    color: var(--red); text-transform: uppercase; letter-spacing: 0.22em;
    margin-bottom: 6px;
}
.sec-title {
    font-family: 'Bangers', cursive;
    font-size: clamp(2.2rem, 5.5vw, 3.8rem);
    color: var(--black); letter-spacing: 0.04em; line-height: 1;
}
.sec-title .red  { color: var(--red); }
.sec-title .blue { color: var(--blue); }
.sec-underline {
    height: 5px; width: 70px; margin-top: 12px;
    background: var(--red);
    box-shadow: 3px 3px 0 var(--black); border: 2px solid var(--black);
}

/* Cat button */
.cat-btn {
    display: inline-flex; align-items: center; gap: 5px;
    background: var(--white); color: var(--black);
    font-family: 'Nunito Sans', sans-serif; font-size: 0.72rem; font-weight: 800;
    text-transform: uppercase; letter-spacing: 0.08em;
    padding: 7px 16px;
    border: 2px solid var(--black); border-radius: 20px;
    cursor: pointer; transition: all 0.15s; white-space: nowrap;
    box-shadow: 2px 2px 0 var(--black);
}
.cat-btn:hover { background: var(--yellow); transform: translate(-1px,-1px); box-shadow: 3px 3px 0 var(--black); }
.cat-btn.active { background: var(--red); color: var(--white); border-color: var(--black); box-shadow: 3px 3px 0 var(--black); }

/* Game card */
.game-card {
    background: var(--white);
    border: 3px solid var(--black); border-radius: 6px;
    overflow: hidden; cursor: pointer; transition: all 0.15s;
    box-shadow: 4px 4px 0 var(--black);
}
.game-card:hover { transform: translate(-2px,-2px); box-shadow: 6px 6px 0 var(--black); }
.gc-img { width:100%; height:155px; object-fit:cover; border-bottom: 3px solid var(--black); display: block; }
.gc-badge-new { background:var(--blue); color:#fff; font-family:'Nunito Sans',sans-serif; font-size:0.5rem; font-weight:900; padding:3px 9px; letter-spacing:0.08em; text-transform:uppercase; border: 1px solid var(--black); }
.gc-badge-hot { background:var(--red);  color:#fff; font-family:'Nunito Sans',sans-serif; font-size:0.5rem; font-weight:900; padding:3px 9px; letter-spacing:0.08em; text-transform:uppercase; border: 1px solid var(--black); }
.gc-play {
    width:100%; background:var(--yellow); border:none; border-top:3px solid var(--black);
    color:var(--black); font-family:'Bangers',cursive; font-size:0.95rem;
    letter-spacing:0.1em; text-transform:uppercase;
    padding:9px; cursor:pointer; transition:all 0.15s;
}
.gc-play:hover { background:var(--red); color:#fff; }

.btn-load {
    background: var(--blue); color: var(--white);
    font-family: 'Bangers', cursive; font-size: 1.15rem; letter-spacing: 0.1em;
    padding: 13px 52px;
    border: 3px solid var(--black); border-radius: 4px;
    cursor: pointer; transition: all 0.15s;
    box-shadow: 5px 5px 0 var(--black);
}
.btn-load:hover { transform: translate(-2px,-2px); box-shadow: 7px 7px 0 var(--black); }

/* ── FEATURES — 3 PANELS ── */
.features-section {
    background: var(--bg2);
    border-bottom: 4px solid var(--black);
    padding: 0;
}
.feat-panel {
    display: flex; align-items: stretch;
    border-bottom: 4px solid var(--black);
}
.feat-panel:last-child { border-bottom: none; }
.feat-color-block {
    width: 220px; flex-shrink: 0;
    display: flex; align-items: center; justify-content: center;
    font-size: 5rem; border-right: 4px solid var(--black);
    padding: 44px 20px;
    background-image: radial-gradient(circle, rgba(0,0,0,0.06) 1px, transparent 1px);
    background-size: 14px 14px;
}
.feat-content { padding: 44px 48px; flex: 1; }
.feat-num {
    font-family: 'Bangers', cursive;
    font-size: 5rem; color: rgba(0,0,0,0.06);
    line-height: 1; margin-bottom: -20px;
}
.feat-badge {
    display: inline-block;
    font-family: 'Nunito Sans', sans-serif;
    font-size: 0.62rem; font-weight: 900;
    text-transform: uppercase; letter-spacing: 0.18em;
    padding: 4px 12px;
    border: 2px solid var(--black); border-radius: 3px;
    margin-bottom: 12px; position: relative; z-index: 1;
}
.feat-h {
    font-family: 'Bangers', cursive;
    font-size: clamp(1.7rem, 3vw, 2.5rem);
    color: var(--black); letter-spacing: 0.04em; line-height: 1.05;
    margin-bottom: 14px; position: relative; z-index: 1;
}
.feat-p {
    font-family: 'Nunito Sans', sans-serif;
    font-size: 0.9rem; font-weight: 600; color: var(--muted);
    line-height: 1.75; max-width: 480px; position: relative; z-index: 1;
}

/* ── STEPS ── */
.steps-section {
    padding: 90px 0;
    background: var(--blue);
    border-bottom: 4px solid var(--black);
    background-image: radial-gradient(circle, rgba(255,255,255,0.08) 1px, transparent 1px);
    background-size: 16px 16px;
}
.steps-grid { display: grid; grid-template-columns: repeat(3,1fr); gap: 28px; margin-top: 52px; }
.step-card {
    background: var(--white);
    border: 3px solid var(--black); border-radius: 8px;
    padding: 36px 28px; text-align: center;
    box-shadow: 6px 6px 0 var(--black);
    transition: all 0.15s;
}
.step-card:hover { transform: translate(-2px,-2px); box-shadow: 8px 8px 0 var(--black); }
.step-num {
    font-family: 'Bangers', cursive;
    font-size: 4.5rem; line-height: 1; margin-bottom: 14px;
}
.step-icon { font-size: 2.6rem; margin-bottom: 14px; display: block; }
.step-h {
    font-family: 'Bangers', cursive;
    font-size: 1.5rem; letter-spacing: 0.06em;
    color: var(--black); margin-bottom: 10px;
    text-transform: uppercase;
}
.step-p {
    font-family: 'Nunito Sans', sans-serif;
    font-size: 0.82rem; font-weight: 700; color: var(--muted); line-height: 1.75;
}
.steps-sec-label { font-family: 'Nunito Sans',sans-serif; font-size: 0.68rem; font-weight: 900; color: rgba(255,255,255,0.7); text-transform: uppercase; letter-spacing: 0.22em; margin-bottom: 6px; }
.steps-sec-title { font-family: 'Bangers',cursive; font-size: clamp(2.2rem,5.5vw,3.8rem); color: var(--white); letter-spacing: 0.04em; line-height: 1; }
.steps-sec-title .yellow { color: var(--yellow); }

/* ── CONTACT ── */
.contact-section {
    padding: 90px 0;
    background: var(--bg);
    border-bottom: 4px solid var(--black);
    background-image: radial-gradient(circle, rgba(0,0,0,0.04) 1px, transparent 1px);
    background-size: 14px 14px;
}
.contact-box {
    max-width: 740px; margin: 0 auto;
    background: var(--white);
    border: 4px solid var(--black); border-radius: 8px;
    box-shadow: 8px 8px 0 var(--black);
    overflow: hidden;
}
.contact-box-header {
    background: var(--yellow);
    border-bottom: 4px solid var(--black);
    padding: 20px 36px;
    font-family: 'Bangers', cursive;
    font-size: 1.6rem; letter-spacing: 0.08em;
    color: var(--black);
    display: flex; align-items: center; gap: 12px;
}
.contact-box-body { padding: 36px; }
.c-label {
    display: block;
    font-family: 'Nunito Sans', sans-serif;
    font-size: 0.68rem; font-weight: 900;
    color: var(--black); text-transform: uppercase; letter-spacing: 0.14em;
    margin-bottom: 6px;
}
.c-input {
    width: 100%;
    background: var(--bg); border: 2px solid var(--black); border-radius: 4px;
    color: var(--black); font-family: 'Nunito Sans', sans-serif; font-size: 0.88rem; font-weight: 700;
    padding: 12px 14px; outline: none; transition: all 0.15s;
    box-shadow: 3px 3px 0 var(--black);
}
.c-input:focus { box-shadow: 4px 4px 0 var(--black); background: var(--white); }
.c-input::placeholder { color: #bbb; font-weight: 600; }

/* ── RESPONSIVE ── */
@media (max-width: 1024px) {
    .feat-color-block { width: 160px; font-size: 4rem; }
    .feat-content { padding: 36px 32px; }
}
@media (max-width: 900px) {
    .stat-strip { grid-template-columns: 1fr 1fr; }
    .stat-item:nth-child(2) { border-right: none; }
    .stat-item:nth-child(3), .stat-item:nth-child(4) { border-top: 3px solid var(--black); }
    .steps-grid { grid-template-columns: 1fr 1fr; }
    .steps-grid .step-card:last-child { grid-column: span 2; max-width: 340px; margin: 0 auto; width: 100%; }
}
@media (max-width: 768px) {
    .hero-layout { grid-template-columns: 1fr; gap: 44px; }
    .feat-panel { flex-direction: column; }
    .feat-color-block { width: 100%; height: 120px; border-right: none; border-bottom: 3px solid var(--black); font-size: 3rem; padding: 20px; }
}
@media (max-width: 640px) {
    .hero-section { padding: 60px 0 50px; }
    .hero-h1 { font-size: clamp(3rem, 10vw, 4rem); }
    .hero-btns { flex-direction: column; align-items: flex-start; }
    .games-section, .steps-section, .contact-section { padding: 60px 0; }
    .contact-box-body { padding: 24px 20px; }
    .contact-row-2col { grid-template-columns: 1fr !important; }
    .steps-grid .step-card:last-child { grid-column: span 1; max-width: none; }
}
@media (max-width: 480px) {
    .hero-h1 { font-size: clamp(2.5rem, 10vw, 3.2rem); }
    .hero-desc { font-size: 0.88rem; }
    .stat-num { font-size: 2.6rem; }
    .stat-item { padding: 22px 14px; }
    .feat-content { padding: 28px 20px; }
    .feat-h { font-size: 1.5rem; }
    .step-card { padding: 28px 20px; }
    .step-num { font-size: 3.5rem; }
    .sec-title { font-size: clamp(1.8rem, 7vw, 2.5rem); }
    .btn-primary, .btn-secondary { font-size: 1rem; padding: 10px 22px; }
    .contact-box-header { padding: 16px 20px; font-size: 1.3rem; }
}
@media (max-width: 360px) {
    .hero-h1 { font-size: clamp(2.1rem, 10vw, 2.7rem); }
    .steps-grid { grid-template-columns: 1fr; }
    .stat-num { font-size: 2.2rem; }
    .btn-primary, .btn-secondary { font-size: 0.9rem; padding: 9px 18px; }
}
</style>


<!-- ══════ HERO ══════ -->
<section class="hero-section">
    <div class="container">
        <div class="hero-layout">

            <!-- Left -->
            <div>
                <div class="action-badge">💥 NEW ISSUE — SUMMER 2025!</div>

                <h1 class="hero-h1">
                    RAID THE<br>
                    <span class="line-red">GAME</span>
                    <span class="line-blue">VAULT!</span>
                </h1>

                <p class="hero-desc">300+ free browser games, zero downloads, zero sign-up. Pick any game and play instantly — it's all FREE, every single time!</p>

                <div class="hero-btns">
                    <a href="#games" class="btn-primary" onclick="event.preventDefault();document.getElementById('games').scrollIntoView({behavior:'smooth'})">💥 PLAY NOW!</a>
                    <a href="#features" class="btn-secondary" onclick="event.preventDefault();document.getElementById('features').scrollIntoView({behavior:'smooth'})">🎮 SEE FEATURES</a>
                </div>

                <div class="hero-chips">
                    <span class="hero-chip">⚡ Action</span>
                    <!-- <span class="hero-chip">🕹 Arcade</span> -->
                    <span class="hero-chip">🧩 Puzzle</span>
                    <span class="hero-chip">🏆 Sports</span>
                    <span class="hero-chip">🧠 Strategy</span>
                    <span class="hero-chip">🗺 Adventure</span>
                </div>
            </div>

            <!-- Right: Comic Panel -->
            <div>
                <div class="comic-panel">
                    <div class="cp-header">
                        <span class="cp-dot" style="background:#ff5f57"></span>
                        <span class="cp-dot" style="background:#febc2e"></span>
                        <span class="cp-dot" style="background:#28c840"></span>
                        &nbsp;RETRORAIDZONE VAULT — ISSUE #1
                    </div>
                    <div class="cp-body">
                        <div class="cp-big">300+<span>FREE GAMES LOADED</span></div>
                        <div class="cp-row yellow">
                            <span class="cp-icon">⚡</span>
                            <span>ZERO LOAD TIME — PLAY INSTANTLY</span>
                        </div>
                        <div class="cp-row red">
                            <span class="cp-icon">🚫</span>
                            <span>NO DOWNLOADS EVER</span>
                        </div>
                        <div class="cp-row blue">
                            <span class="cp-icon">🔓</span>
                            <span>NO SIGN-UP REQUIRED</span>
                        </div>
                        <div class="cp-row cream">
                            <span class="cp-icon">📱</span>
                            <span>WORKS ON ALL DEVICES</span>
                        </div>
                        <div style="padding:0 20px 16px">
                            <div class="speech-bubble">100% FREE! BAM!</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- ══════ TICKER ══════ -->
<div class="ticker-wrap">
    <div class="ticker-track">
        <span>💥 ACTION &nbsp;★&nbsp; 🕹 ARCADE &nbsp;★&nbsp; 🧩 PUZZLE &nbsp;★&nbsp; 🏆 SPORTS &nbsp;★&nbsp; 🧠 STRATEGY &nbsp;★&nbsp; 🗺 ADVENTURE &nbsp;★&nbsp; 🔥 HOT PICKS &nbsp;★&nbsp; ⚡ INSTANT PLAY &nbsp;★&nbsp; 💯 FREE FOREVER &nbsp;★&nbsp; 🚀 300+ GAMES &nbsp;★&nbsp;</span>
        <span>💥 ACTION &nbsp;★&nbsp; 🕹 ARCADE &nbsp;★&nbsp; 🧩 PUZZLE &nbsp;★&nbsp; 🏆 SPORTS &nbsp;★&nbsp; 🧠 STRATEGY &nbsp;★&nbsp; 🗺 ADVENTURE &nbsp;★&nbsp; 🔥 HOT PICKS &nbsp;★&nbsp; ⚡ INSTANT PLAY &nbsp;★&nbsp; 💯 FREE FOREVER &nbsp;★&nbsp; 🚀 300+ GAMES &nbsp;★&nbsp;</span>
    </div>
</div>


<!-- ══════ STAT STRIP ══════ -->
<div class="stat-strip">
    <div class="stat-item">
        <div class="stat-num">300+</div>
        <div class="stat-lbl">Free Games</div>
    </div>
    <div class="stat-item">
        <div class="stat-num">0sec</div>
        <div class="stat-lbl">Load Time</div>
    </div>
    <div class="stat-item">
        <div class="stat-num">∞</div>
        <div class="stat-lbl">Free Plays</div>
    </div>
    <div class="stat-item">
        <div class="stat-num" style="font-size:2rem;padding-top:6px">ALL<br>DEVICES</div>
        <div class="stat-lbl">Desktop · Mobile · Tablet</div>
    </div>
</div>


<!-- ══════ GAMES ══════ -->
<section id="games" class="games-section">
    <div class="container">
        <div style="display:flex;justify-content:space-between;align-items:flex-end;flex-wrap:wrap;gap:20px;margin-bottom:32px">
            <div>
                <div class="sec-label">GAME VAULT</div>
                <h2 class="sec-title">PICK YOUR <span class="red">GAME!</span></h2>
                <div class="sec-underline"></div>
            </div>
            <p style="font-family:'Nunito Sans',sans-serif;font-size:0.78rem;font-weight:700;color:var(--muted);max-width:220px;text-align:right;line-height:1.7">New titles added every week. The vault never stops!</p>
        </div>

        <!-- Categories -->
        <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:36px">
            <button data-category="all"       class="cat-btn active">🎮 All Games</button>
            <button data-category="popular"   class="cat-btn">🔥 Hot</button>
            <button data-category="action"    class="cat-btn">⚡ Action</button>
            <!-- <button data-category="arcade"    class="cat-btn">🕹 Arcade</button> -->
            <button data-category="strategy"  class="cat-btn">🧠 Strategy</button>
            <button data-category="adventure" class="cat-btn">🗺 Adventure</button>
            <button data-category="puzzle"    class="cat-btn">🧩 Puzzle</button>
            <button data-category="sports"    class="cat-btn">⚽ Sports</button>
        </div>

        <!-- Game grid -->
        <div id="games-grid" style="display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));gap:14px;margin-bottom:44px"></div>

        <div style="text-align:center">
            <button id="load-more" class="btn-load">LOAD MORE GAMES! ▼</button>
        </div>
    </div>
</section>


<!-- ══════ FEATURES ══════ -->
<section id="features" class="features-section">

    <div class="feat-panel">
        <div class="feat-color-block" style="background:var(--yellow)">🚀</div>
        <div class="feat-content">
            <div class="feat-num">01</div>
            <div class="feat-badge" style="background:var(--yellow);color:var(--black)">Instant Launch</div>
            <h3 class="feat-h">NO WAITING.<br>EVER. PERIOD.</h3>
            <p class="feat-p">Every game opens in seconds, right in your browser. No app store, no download queue, no progress bar. Click and you're in. That's the RetroRaidZone promise.</p>
        </div>
    </div>

    <div class="feat-panel">
        <div class="feat-color-block" style="background:var(--red)">🎁</div>
        <div class="feat-content" style="background:var(--bg2)">
            <div class="feat-num">02</div>
            <div class="feat-badge" style="background:var(--red);color:var(--white)">100% Free</div>
            <h3 class="feat-h">FREE TODAY.<br>FREE TOMORROW.</h3>
            <p class="feat-p">Zero paywalls. Zero subscriptions. Zero premium tiers. Every single game across every category is completely free — and that will never change. POW!</p>
        </div>
    </div>

    <div class="feat-panel">
        <div class="feat-color-block" style="background:var(--blue)">📱</div>
        <div class="feat-content">
            <div class="feat-num">03</div>
            <div class="feat-badge" style="background:var(--blue);color:var(--white)">All Devices</div>
            <h3 class="feat-h">DESKTOP. PHONE.<br>TABLET. ALL OF IT.</h3>
            <p class="feat-p">RetroRaidZone is fully optimised for every screen and device. Play at home on a big monitor, or raid the vault on the go from your phone. BAM!</p>
        </div>
    </div>

</section>


<!-- ══════ HOW IT WORKS ══════ -->
<section id="about" class="steps-section">
    <div class="container">
        <div class="steps-sec-label">How It Works</div>
        <div class="steps-sec-title">3 STEPS TO <span class="yellow">WIN!</span></div>

        <div class="steps-grid">
            <div class="step-card">
                <div class="step-num" style="color:var(--red)">01</div>
                <span class="step-icon">🎮</span>
                <div class="step-h">Choose a Game</div>
                <p class="step-p">Browse 300+ titles by category or use the search bar. Action, arcade, puzzle, strategy — it's all here!</p>
            </div>
            <div class="step-card">
                <div class="step-num" style="color:var(--blue)">02</div>
                <span class="step-icon">▶️</span>
                <div class="step-h">Click &amp; Play</div>
                <p class="step-p">Hit Play and your game opens instantly in the browser. No download, no sign-up, no waiting. POW!</p>
            </div>
            <div class="step-card">
                <div class="step-num" style="color:var(--yellow)">03</div>
                <span class="step-icon">🏆</span>
                <div class="step-h">Raid &amp; Win</div>
                <p class="step-p">Conquer the game and come back for more! New games every week. The vault never sleeps. BAM!</p>
            </div>
        </div>
    </div>
</section>


<!-- ══════ CONTACT ══════ -->
<section id="contact" class="contact-section">
    <div class="container">
        <div style="margin-bottom:44px">
            <div class="sec-label">GET IN TOUCH</div>
            <h2 class="sec-title">SEND US A <span class="blue">MESSAGE!</span></h2>
            <div class="sec-underline" style="background:var(--blue)"></div>
            <p style="font-family:'Nunito Sans',sans-serif;font-size:0.88rem;font-weight:700;color:var(--muted);line-height:1.8;margin-top:14px;max-width:480px">Game requests, bug reports, or anything at all — we reply within 24 hours!</p>
        </div>

        <div class="contact-box">
            <div class="contact-box-header">💬 DROP US A LINE!</div>
            <div class="contact-box-body">
                <form style="display:flex;flex-direction:column;gap:18px">
                    <div class="contact-row-2col" style="display:grid;grid-template-columns:1fr 1fr;gap:16px">
                        <div>
                            <label class="c-label">Your Name</label>
                            <input type="text" placeholder="Enter your name…" class="c-input">
                        </div>
                        <div>
                            <label class="c-label">Email Address</label>
                            <input type="email" placeholder="you@example.com" class="c-input">
                        </div>
                    </div>
                    <div>
                        <label class="c-label">Subject</label>
                        <input type="text" placeholder="What's up?" class="c-input">
                    </div>
                    <div>
                        <label class="c-label">Message</label>
                        <textarea rows="5" placeholder="Write your message here…" class="c-input" style="resize:vertical;font-family:'Nunito Sans',sans-serif"></textarea>
                    </div>
                    <div>
                        <button type="submit" class="btn-primary">💥 SEND MESSAGE!</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<?php include 'footer.php'; ?>