<div id="banner-ad" style="text-align:center;margin:20px 0;height:250px"></div>
<script>googletag.cmd.push(() => { googletag.display("banner-ad"); });</script>

<!-- ══════ FOOTER ══════ -->
<footer style="background:var(--black);border-top:4px solid var(--yellow);position:relative;overflow:hidden">

    <div class="container" style="padding-top:64px;padding-bottom:0;position:relative;z-index:1">

        <div style="display:grid;grid-template-columns:1.6fr 1fr 1fr;gap:52px;margin-bottom:52px" class="ftr-grid">

            <!-- Brand -->
            <div>
                <a href="<?php echo $ROOT_URL; ?>index.php" style="text-decoration:none;display:inline-flex;align-items:center;gap:12px;margin-bottom:20px">
                    <div style="background:var(--yellow);color:var(--black);font-family:'Bangers',cursive;font-size:1.5rem;letter-spacing:0.06em;padding:6px 14px;border:3px solid #fff;border-radius:4px;box-shadow:3px 3px 0 rgba(255,255,255,0.3);flex-shrink:0">💥 RRZ</div>
                    <div>
                        <div style="font-family:'Bangers',cursive;font-size:1.1rem;letter-spacing:0.06em;color:#fff">RETRO<span style="color:var(--red)">RAID</span><span style="color:var(--yellow)">ZONE</span></div>
                        <div style="font-family:'Nunito Sans',sans-serif;font-size:0.5rem;font-weight:800;color:#666;letter-spacing:0.14em;text-transform:uppercase;margin-top:2px">Free Arcade · Est. 2025</div>
                    </div>
                </a>
                <p style="font-family:'Nunito Sans',sans-serif;color:#888;font-size:0.82rem;font-weight:600;line-height:1.85;max-width:280px;margin-bottom:26px">
                    RetroRaidZone is your free online gaming vault — 300+ games, zero friction, all the POW! and BAM! you can handle.
                </p>

                <!-- Socials -->
                <div style="display:flex;gap:8px;margin-bottom:28px">
                    <?php foreach([['f','Facebook'],['𝕏','Twitter'],['▶','YouTube'],['💬','Discord']] as [$icon,$title]): ?>
                    <a href="#" title="<?php echo $title ?>"
                       style="width:38px;height:38px;background:#1a1a1a;border:2px solid #333;display:flex;align-items:center;justify-content:center;text-decoration:none;color:#666;font-family:'Nunito Sans',sans-serif;font-size:0.8rem;font-weight:700;border-radius:4px;transition:all 0.15s"
                       onmouseover="this.style.background='var(--yellow)';this.style.borderColor='var(--yellow)';this.style.color='var(--black)';this.style.boxShadow='2px 2px 0 #fff'"
                       onmouseout="this.style.background='#1a1a1a';this.style.borderColor='#333';this.style.color='#666';this.style.boxShadow='none'">
                       <?php echo $icon ?>
                    </a>
                    <?php endforeach; ?>
                </div>

                <!-- Status badge -->
                <div style="display:inline-flex;align-items:center;gap:8px;background:#0a2a0a;border:2px solid #1a4a1a;border-radius:4px;padding:8px 16px">
                    <span style="width:7px;height:7px;border-radius:50%;background:#22cc22;animation:ftr-dot 2s infinite;flex-shrink:0"></span>
                    <span style="font-family:'Nunito Sans',sans-serif;font-size:0.5rem;font-weight:900;color:#22cc22;letter-spacing:0.16em;text-transform:uppercase">VAULT ONLINE</span>
                </div>
            </div>

            <!-- Navigate -->
            <div>
                <div style="font-family:'Bangers',cursive;font-size:1rem;letter-spacing:0.12em;color:var(--yellow);margin-bottom:18px;padding-bottom:10px;border-bottom:2px solid #222;text-transform:uppercase">Navigate</div>
                <ul style="list-style:none;display:flex;flex-direction:column;gap:2px">
                    <?php foreach([
                        ['index.php',          'Home'],
                        ['index.php#games',    'Game Vault'],
                        ['index.php#features', 'Features'],
                        ['index.php#about',    'How It Works'],
                        ['index.php#contact',  'Contact'],
                    ] as [$href,$label]): ?>
                    <li>
                        <a href="<?php echo $ROOT_URL.$href ?>"
                           style="font-family:'Nunito Sans',sans-serif;color:#666;font-size:0.82rem;font-weight:700;text-decoration:none;transition:color 0.15s;display:flex;align-items:center;gap:8px;text-transform:uppercase;letter-spacing:0.08em;padding:9px 0;border-bottom:1px solid #1a1a1a"
                           onmouseover="this.style.color='var(--yellow)'" onmouseout="this.style.color='#666'">
                            <span style="color:var(--red);font-size:0.5rem">►</span><?php echo $label ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Legal -->
            <div>
                <div style="font-family:'Bangers',cursive;font-size:1rem;letter-spacing:0.12em;color:var(--red);margin-bottom:18px;padding-bottom:10px;border-bottom:2px solid #222;text-transform:uppercase">Legal</div>
                <ul style="list-style:none;display:flex;flex-direction:column;gap:2px;margin-bottom:28px">
                    <?php foreach([
                        ['privacy.php',    'Privacy Policy'],
                        ['terms.php',      'Terms of Service'],
                        ['disclaimer.php', 'Disclaimer'],
                    ] as [$href,$label]): ?>
                    <li>
                        <a href="<?php echo $ROOT_URL.$href ?>"
                           style="font-family:'Nunito Sans',sans-serif;color:#666;font-size:0.82rem;font-weight:700;text-decoration:none;transition:color 0.15s;display:flex;align-items:center;gap:8px;text-transform:uppercase;letter-spacing:0.08em;padding:9px 0;border-bottom:1px solid #1a1a1a"
                           onmouseover="this.style.color='var(--red)'" onmouseout="this.style.color='#666'">
                            <span style="color:var(--yellow);font-size:0.5rem">►</span><?php echo $label ?>
                        </a>
                    </li>
                    <?php endforeach; ?>
                </ul>

                <div style="background:#111;border:2px solid #222;border-left:3px solid var(--yellow);padding:14px 16px;border-radius:4px">
                    <div style="font-family:'Nunito Sans',sans-serif;font-size:0.52rem;font-weight:900;color:var(--yellow);letter-spacing:0.14em;text-transform:uppercase;margin-bottom:5px">Support</div>
                    <div style="font-family:'Nunito Sans',sans-serif;font-size:0.76rem;font-weight:700;color:#aaa;word-break:break-all">support@retroraidzone.com</div>
                </div>
            </div>
        </div>

        <!-- Bottom bar -->
        <div class="ftr-bottom-bar" style="border-top:2px solid #1a1a1a;padding:20px 0;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:10px">
            <p style="font-family:'Nunito Sans',sans-serif;font-size:0.62rem;font-weight:800;color:#444;letter-spacing:0.08em;text-transform:uppercase">&copy; 2025 RETRORAIDZONE.COM — ALL RIGHTS RESERVED</p>
            <div style="display:flex;gap:20px;flex-wrap:wrap">
                <?php foreach([['privacy.php','Privacy'],['terms.php','Terms'],['disclaimer.php','Disclaimer']] as [$href,$label]): ?>
                <a href="<?php echo $ROOT_URL.$href ?>"
                   style="font-family:'Nunito Sans',sans-serif;font-size:0.62rem;font-weight:800;color:#444;text-decoration:none;transition:color 0.15s;letter-spacing:0.08em;text-transform:uppercase"
                   onmouseover="this.style.color='var(--yellow)'" onmouseout="this.style.color='#444'"><?php echo $label ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</footer>

</div><!-- #page-wrap -->

<style>
    @keyframes ftr-dot { 0%,100%{opacity:1} 50%{opacity:0.2} }
    @media (max-width:900px) { .ftr-grid { grid-template-columns:1fr 1fr !important; gap:36px !important; } }
    @media (max-width:560px) { .ftr-grid { grid-template-columns:1fr !important; gap:28px !important; } }
    @media (max-width:480px) { .ftr-bottom-bar { flex-direction:column; align-items:flex-start !important; gap:12px !important; } }
</style>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $('#mobile-menu-btn').click(function(){
        $('#mobile-menu').toggleClass('open');
    });
    $('#desktop-search, #mobile-search').on('input', function(){
        searchTerm = $(this).val().toLowerCase();
        if (typeof renderGames === 'function') renderGames();
    });
    $('[data-category]').click(function(){
        $('[data-category]').removeClass('active');
        $(this).addClass('active');
        currentCategory = $(this).data('category');
        displayedGames  = 12;
        if (typeof renderGames === 'function') renderGames();
    });
});
</script>

<script>googletag.cmd.push(() => { googletag.display(anchorSlot); });</script>

<script>
let games = [], displayedGames = 12, currentCategory = 'all', searchTerm = '';

async function loadGames() {
    try {
        const data = await (await fetch(ROOT_URL + 'data.json')).json();
        games = data.map((g, i) => ({
            id:       i + 1,
            title:    g.name.replace(/-/g,' ').replace(/\b\w/g, c => c.toUpperCase()),
            category: g.category.split(',')[0],
            image:    ROOT_URL + g.img,
            rating:   (Math.random()*1.5+3.5).toFixed(1),
            players:  Math.floor(Math.random()*2000+100),
            featured: g.category.includes('popular'),
            isNew:    Math.random() > 0.7,
            url:      ROOT_URL + g.url
        }));
        renderGames();
    } catch(e) { console.error('RetroRaidZone: load error —', e); }
}

function renderGames() {
    const grid = document.getElementById('games-grid');
    if (!grid) return;
    const list = games
        .filter(g => (currentCategory==='all'||g.category===currentCategory) && (!searchTerm||g.title.toLowerCase().includes(searchTerm)))
        .sort((a,b) => b.rating - a.rating)
        .slice(0, displayedGames);

    grid.innerHTML = list.map(g => `
        <div class="game-card" onclick="window.open('${g.url}','_blank')">
            <div style="position:relative;overflow:hidden">
                <img src="${g.image}" alt="${g.title}" class="gc-img">
                <div style="position:absolute;top:8px;left:8px;display:flex;gap:4px">
                    ${g.isNew    ? '<span class="gc-badge-new">NEW!</span>'     : ''}
                    ${g.featured ? '<span class="gc-badge-hot">🔥 HOT</span>'  : ''}
                </div>
                <div style="position:absolute;top:8px;right:8px;background:var(--yellow);border:2px solid var(--black);padding:2px 7px;font-family:'Nunito Sans',sans-serif;font-size:0.55rem;font-weight:900;color:var(--black)">★ ${g.rating}</div>
            </div>
            <div style="padding:11px 12px 0">
                <h3 style="font-family:'Bangers',cursive;font-size:1rem;color:var(--black);margin-bottom:3px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;letter-spacing:0.04em">${g.title}</h3>
                <p style="font-family:'Nunito Sans',sans-serif;font-size:0.6rem;font-weight:800;color:var(--muted);margin-bottom:8px;text-transform:uppercase;letter-spacing:0.06em">${g.players.toLocaleString()} plays</p>
            </div>
            <button class="gc-play">▶ PLAY NOW!</button>
        </div>
    `).join('');
}

document.addEventListener('DOMContentLoaded', () => {
    loadGames();
    document.getElementById('load-more')?.addEventListener('click', () => { displayedGames += 8; renderGames(); });
});
</script>
</body>
</html>