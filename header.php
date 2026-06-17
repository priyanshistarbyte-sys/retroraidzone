<?php
$ROOT_URL = (str_contains($_SERVER['SERVER_NAME'], "localhost")) ? "http://localhost/retroraidzone/" : "https://" . $_SERVER['SERVER_NAME'] . "/";
$primary_id = 0;
if (isset($_REQUEST['id'])) { $primary_id = $_REQUEST['id']; }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>RetroRaidZone — POW! Free Games. BAM! No Downloads.</title>
    <meta name="description" content="RetroRaidZone: 300+ free browser games with a bold comic book style. Play instantly — no downloads, no sign-up. POW!">
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='80'>💥</text></svg>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bangers&family=Nunito+Sans:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'cb-bg':     '#FFFEF0',
                        'cb-bg2':    '#FFF9D6',
                        'cb-yellow': '#FFE500',
                        'cb-red':    '#E8000D',
                        'cb-blue':   '#0047AB',
                        'cb-black':  '#0a0a0a',
                        'cb-white':  '#FFFFFF',
                        'cb-muted':  '#555555',
                    },
                    fontFamily: {
                        'bang':   ['Bangers', 'cursive'],
                        'nunito': ['"Nunito Sans"', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <script>
        var ROOT_URL   = "<?php echo $ROOT_URL; ?>";
        var PRIMARY_ID = '<?php echo $primary_id; ?>';
    </script>
    <script>
        window.googletag = window.googletag || { cmd: [] };
        googletag.cmd.push(() => {
            googletag.defineSlot("/23334516659/h5_1",[[970,90],[728,90],[300,250]],"banner-ad").addService(googletag.pubads());
            googletag.enableServices();
        });
        let anchorSlot;
        googletag.cmd.push(() => {
            anchorSlot = googletag.defineOutOfPageSlot("/23334516659/h5_3",
                document.body.clientWidth<=500
                    ? googletag.enums.OutOfPageFormat.BOTTOM_ANCHOR
                    : googletag.enums.OutOfPageFormat.BOTTOM_ANCHOR);
            if (anchorSlot) anchorSlot.addService(googletag.pubads());
            googletag.pubads().enableSingleRequest();
            googletag.enableServices();
        });
    </script>

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:     #FFFEF0;
            --bg2:    #FFF9D6;
            --yellow: #FFE500;
            --red:    #E8000D;
            --blue:   #0047AB;
            --black:  #0a0a0a;
            --white:  #FFFFFF;
            --muted:  #555555;
            --border: #0a0a0a;
        }

        html { scroll-behavior: smooth; }

        body {
            background-color: var(--bg);
            color: var(--black);
            font-family: 'Nunito Sans', sans-serif;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .container { max-width: 1280px; margin: 0 auto; padding: 0 24px; width: 100%; }

        /* ── BUTTONS ── */
        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--red); color: var(--white);
            font-family: 'Bangers', cursive;
            font-size: 1.2rem; letter-spacing: 0.1em;
            padding: 12px 32px;
            border: 3px solid var(--black); border-radius: 4px;
            cursor: pointer; transition: all 0.15s; text-decoration: none;
            white-space: nowrap;
            box-shadow: 4px 4px 0 var(--black);
        }
        .btn-primary:hover { transform: translate(-2px,-2px); box-shadow: 6px 6px 0 var(--black); background: #c00009; }
        .btn-primary:active { transform: translate(2px,2px); box-shadow: 2px 2px 0 var(--black); }

        .btn-secondary {
            display: inline-flex; align-items: center; gap: 8px;
            background: var(--blue); color: var(--white);
            font-family: 'Bangers', cursive;
            font-size: 1.2rem; letter-spacing: 0.1em;
            padding: 12px 32px;
            border: 3px solid var(--black); border-radius: 4px;
            cursor: pointer; transition: all 0.15s; text-decoration: none;
            white-space: nowrap;
            box-shadow: 4px 4px 0 var(--black);
        }
        .btn-secondary:hover { transform: translate(-2px,-2px); box-shadow: 6px 6px 0 var(--black); background: #003490; }

        /* ── NAV ── */
        .site-nav {
            position: sticky; top: 0; z-index: 100;
            background: var(--yellow);
            border-bottom: 4px solid var(--black);
            box-shadow: 0 4px 0 var(--black);
        }

        .logo-panel {
            background: var(--blue); color: var(--white);
            font-family: 'Bangers', cursive; font-size: 1.6rem; letter-spacing: 0.06em;
            padding: 6px 16px;
            border: 3px solid var(--black); border-radius: 4px;
            box-shadow: 3px 3px 0 var(--black);
            white-space: nowrap; flex-shrink: 0;
            text-decoration: none; display: inline-block;
        }
        .logo-sub {
            font-family: 'Nunito Sans', sans-serif;
            font-size: 0.55rem; font-weight: 800;
            color: var(--black); letter-spacing: 0.12em;
            text-transform: uppercase; margin-top: 3px;
        }

        .nav-link {
            font-family: 'Bangers', cursive;
            font-size: 1.1rem; letter-spacing: 0.08em;
            color: var(--black); text-decoration: none;
            padding: 6px 14px; transition: all 0.15s;
            border: 2px solid transparent; border-radius: 4px;
        }
        .nav-link:hover { background: var(--black); color: var(--yellow); border-color: var(--black); }

        .search-wrap { position: relative; }
        .search-bar {
            background: var(--white);
            border: 3px solid var(--black); border-radius: 4px;
            color: var(--black);
            font-family: 'Nunito Sans', sans-serif; font-size: 0.82rem; font-weight: 700;
            padding: 8px 14px 8px 36px; width: 190px; outline: none;
            transition: all 0.15s;
            box-shadow: 3px 3px 0 var(--black);
        }
        .search-bar::placeholder { color: #aaa; }
        .search-bar:focus { width: 220px; box-shadow: 4px 4px 0 var(--black); }
        .search-icon { position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--muted); font-size:0.8rem; }

        .btn-nav {
            background: var(--red); color: var(--white);
            font-family: 'Bangers', cursive; font-size: 1rem;
            letter-spacing: 0.08em;
            padding: 8px 20px;
            border: 3px solid var(--black); border-radius: 4px;
            cursor: pointer; transition: all 0.15s; white-space: nowrap;
            box-shadow: 3px 3px 0 var(--black);
        }
        .btn-nav:hover { transform: translate(-1px,-1px); box-shadow: 4px 4px 0 var(--black); }

        #mobile-menu { display: none; }
        #mobile-menu.open { display: block; }

        @media (max-width: 480px) {
            .logo-panel { font-size: 1.3rem; padding: 5px 12px; }
            .logo-sub   { display: none; }
            .btn-nav    { font-size: 0.88rem; padding: 7px 14px; }
        }
        @media (max-width: 360px) {
            .logo-panel { font-size: 1.1rem; padding: 4px 10px; }
            .btn-nav    { font-size: 0.78rem; padding: 6px 10px; }
            .container  { padding: 0 14px; }
        }
        @media (max-width: 320px) {
            .logo-panel { font-size: 0.95rem; padding: 4px 8px; }
            .btn-nav    { font-size: 0.7rem; padding: 5px 8px; }
        }
    </style>
</head>
<body>

<!-- ── NAV ── -->
<nav class="site-nav">
    <div class="container">
        <div class="flex justify-between items-center" style="height:64px">

            <a href="<?php echo $ROOT_URL; ?>index.php" style="display:flex;align-items:center;gap:10px;text-decoration:none">
                <div class="logo-panel">💥 RRZ</div>
                <div>
                    <div style="font-family:'Bangers',cursive;font-size:1.15rem;letter-spacing:0.06em;color:var(--black)">RETRO<span style="color:var(--red)">RAID</span>ZONE</div>
                    <div class="logo-sub">Free Arcade · Est. 2025</div>
                </div>
            </a>

            <div class="hidden md:flex items-center gap-1">
                <a href="<?php echo $ROOT_URL; ?>index.php"           class="nav-link">Home</a>
                <a href="<?php echo $ROOT_URL; ?>index.php#games"     class="nav-link">Games</a>
                <a href="<?php echo $ROOT_URL; ?>index.php#features"  class="nav-link">Features</a>
                <a href="<?php echo $ROOT_URL; ?>index.php#contact"   class="nav-link">Contact</a>
            </div>

            <div class="flex items-center gap-3">
                <div class="search-wrap hidden lg:block">
                    <span class="search-icon">🔍</span>
                    <input type="text" id="desktop-search" placeholder="Search games…" class="search-bar">
                </div>
                <button class="btn-nav" onclick="document.getElementById('games').scrollIntoView({behavior:'smooth'})">▶ PLAY FREE!</button>
                <button id="mobile-menu-btn" class="md:hidden" style="background:var(--black);border:3px solid var(--black);border-radius:4px;padding:7px 9px;cursor:pointer;color:var(--yellow);line-height:0;flex-shrink:0;box-shadow:3px 3px 0 rgba(0,0,0,0.3)">
                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile menu -->
        <div id="mobile-menu" style="border-top:3px solid var(--black);padding:18px 0;background:var(--yellow)">
            <div style="display:flex;flex-direction:column;gap:4px;margin-bottom:16px">
                <a href="<?php echo $ROOT_URL; ?>index.php"           class="nav-link" style="padding:10px 14px;border-bottom:2px solid var(--black)">Home</a>
                <a href="<?php echo $ROOT_URL; ?>index.php#games"     class="nav-link" style="padding:10px 14px;border-bottom:2px solid var(--black)">Games</a>
                <a href="<?php echo $ROOT_URL; ?>index.php#features"  class="nav-link" style="padding:10px 14px;border-bottom:2px solid var(--black)">Features</a>
                <a href="<?php echo $ROOT_URL; ?>index.php#contact"   class="nav-link" style="padding:10px 14px">Contact</a>
            </div>
            <div class="search-wrap">
                <span class="search-icon">🔍</span>
                <input type="text" id="mobile-search" placeholder="Search games…" class="search-bar" style="width:100%">
            </div>
        </div>
    </div>
</nav>

<div id="page-wrap">