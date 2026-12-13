<style>
    :root {
        --blue-1:#2563eb; --blue-2:#1e40af; --indigo:#4f46e5; --violet:#7c3aed;
        --ink:#0a0f1e; --ink-2:#1e2740; --muted:#64748b;
        --border:#e4e8f0; --bg:#f4f6fb; --card:#ffffff;
        --green:#10b981; --amber:#f59e0b; --amber-dark:#d97706;
        --grad-brand:linear-gradient(135deg,#2563eb 0%,#4f46e5 55%,#7c3aed 100%);
        --grad-earned:linear-gradient(135deg,#f59e0b 0%,#d97706 100%);
        --grad-locked:linear-gradient(135deg,#cbd5e1,#94a3b8);
        --blue-glow:rgba(37,99,235,.20); --amber-glow:rgba(245,158,11,.30);
        --shadow-sm:0 2px 14px rgba(10,15,30,.07);
        --shadow-md:0 8px 32px rgba(10,15,30,.11);
        --r-md:18px; --r-lg:24px;
    }
    body { background:var(--bg); font-family:'Manrope',sans-serif; color:var(--ink); }
    a    { text-decoration:none; color:inherit; }

    .badges-hero { position:relative; overflow:hidden; background:var(--grad-brand); border-radius:var(--r-lg); padding:34px 38px; margin-bottom:28px; box-shadow:0 16px 48px rgba(37,99,235,.28); }
    .badges-hero::before { content:''; position:absolute; top:-60px; right:-50px; width:260px; height:260px; border-radius:50%; background:rgba(255,255,255,.06); pointer-events:none; }
    .badges-hero::after  { content:''; position:absolute; bottom:-80px; left:35%; width:200px; height:200px; border-radius:50%; background:rgba(255,255,255,.04); pointer-events:none; }
    .badges-hero-inner { position:relative; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; }
    .page-title { font-family:'Clash Display',sans-serif; font-size:clamp(22px,4vw,30px); font-weight:700; color:white; letter-spacing:-.3px; margin-bottom:6px; display:flex; align-items:center; gap:10px; }
    .page-subtitle { font-size:14px; color:rgba(255,255,255,.75); }
    .hero-badge-count { display:flex; align-items:center; gap:10px; background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.25); backdrop-filter:blur(8px); padding:10px 20px; border-radius:40px; color:white; font-size:14px; font-weight:700; }
    .hero-badge-count i { font-size:18px; color:#fcd34d; }

    .stats-container { display:grid; grid-template-columns:repeat(6,1fr); gap:14px; margin-bottom:28px; }
    .stat-card { background:var(--card); border:1px solid var(--border); border-radius:var(--r-md); padding:20px 16px; text-align:center; transition:.22s ease; position:relative; overflow:hidden; }
    .stat-card::after { content:''; position:absolute; bottom:0; left:0; right:0; height:3px; background:var(--grad-brand); transform:scaleX(0); transform-origin:left; transition:.3s; border-radius:0 0 3px 3px; }
    .stat-card:hover { transform:translateY(-4px); box-shadow:var(--shadow-md); }
    .stat-card:hover::after { transform:scaleX(1); }
    .stat-value { font-family:'Clash Display',sans-serif; font-size:26px; font-weight:700; color:var(--blue-1); line-height:1; margin-bottom:6px; }
    .stat-label { font-size:11px; font-weight:700; color:var(--muted); text-transform:uppercase; letter-spacing:.5px; }

    .badges-container { background:var(--card); border:1px solid var(--border); border-radius:var(--r-lg); padding:32px 36px; box-shadow:var(--shadow-sm); }
    .section-title { font-family:'Clash Display',sans-serif; font-size:17px; font-weight:700; color:var(--ink); margin-bottom:28px; display:flex; align-items:center; gap:9px; }
    .section-title .count-pill { font-family:'Manrope',sans-serif; font-size:11px; font-weight:700; background:rgba(37,99,235,.10); color:var(--blue-1); padding:3px 10px; border-radius:20px; }
    .section-divider { border:none; border-top:1px solid var(--border); margin:36px 0; }

    .badge-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(120px,1fr)); gap:28px 20px; margin-bottom:8px; }

    .badge-item { text-align:center; transition:.25s ease; cursor:default; }
    .badge-item:hover { transform:translateY(-6px); }
    .badge-item-wrapper { position:relative; display:inline-block; }

    .badge-hex {
        width:100px; height:100px; margin:0 auto;
        clip-path:polygon(25% 6.7%,75% 6.7%,100% 50%,75% 93.3%,25% 93.3%,0% 50%);
        display:flex; align-items:center; justify-content:center;
        font-size:26px; color:white; transition:.25s ease; position:relative;
    }
    .badge-hex.earned { background:var(--grad-earned); box-shadow:0 10px 28px var(--amber-glow); filter:drop-shadow(0 0 10px rgba(245,158,11,.35)); }
    .badge-hex.locked { background:var(--grad-locked); opacity:.55; filter:grayscale(1); }

    .earned-check { position:absolute; top:-8px; right:-8px; background:var(--green); color:white; border-radius:50%; width:26px; height:26px; display:flex; align-items:center; justify-content:center; font-size:13px; font-weight:700; box-shadow:0 4px 10px rgba(16,185,129,.40); border:2px solid white; }

    .badge-title { font-family:'Clash Display',sans-serif; font-size:12px; font-weight:600; color:var(--ink-2); margin-top:12px; line-height:1.3; min-height:32px; display:flex; align-items:center; justify-content:center; }
    .badge-description { font-size:10.5px; color:var(--muted); margin-top:4px; line-height:1.4; }
    .badge-item.is-locked .badge-title       { color:var(--muted); }
    .badge-item.is-locked .badge-description { opacity:.7; }
    .badge-item.is-earned .badge-title       { color:var(--amber-dark); font-weight:700; }
    .badge-earned-date { font-size:10px; color:var(--green); font-weight:600; margin-top:4px; }

    .badge-progress-wrap  { width:80%; margin:6px auto 0; height:4px; background:var(--border); border-radius:40px; overflow:hidden; }
    .badge-progress-bar   { height:100%; background:var(--grad-brand); border-radius:40px; transition:width .6s ease; }
    .badge-progress-label { font-size:10px; color:var(--muted); margin-top:4px; font-weight:600; }

    .banner-ad { background:linear-gradient(135deg,#eef2ff 0%,#e0f2fe 100%); border:1px solid var(--border); border-radius:var(--r-lg); padding:28px 36px; text-align:center; margin-top:36px; display:flex; flex-direction:column; align-items:center; gap:10px; }
    .banner-ad h3 { font-family:'Clash Display',sans-serif; font-size:18px; font-weight:700; color:var(--ink); margin:0; }
    .banner-ad p  { font-size:13.5px; color:var(--muted); margin:0; }
    .btn-banner { display:inline-flex; align-items:center; gap:8px; background:var(--grad-brand); color:white; font-family:'Manrope',sans-serif; font-size:13.5px; font-weight:700; padding:10px 24px; border-radius:40px; box-shadow:0 4px 16px var(--blue-glow); transition:.22s ease; margin-top:4px; }
    .btn-banner:hover { transform:translateY(-2px); box-shadow:0 8px 24px var(--blue-glow); color:white; }

    @keyframes fadeUp { from{opacity:0;transform:translateY(14px);}to{opacity:1;transform:translateY(0);} }
    .anim { animation:fadeUp .4s ease both; }
    .d1{animation-delay:.04s;} .d2{animation-delay:.10s;} .d3{animation-delay:.16s;}
    .badge-item { animation:fadeUp .4s ease both; }
    .badge-item:nth-child(1) {animation-delay:.05s;} .badge-item:nth-child(2) {animation-delay:.09s;}
    .badge-item:nth-child(3) {animation-delay:.13s;} .badge-item:nth-child(4) {animation-delay:.17s;}
    .badge-item:nth-child(5) {animation-delay:.21s;} .badge-item:nth-child(6) {animation-delay:.25s;}
    .badge-item:nth-child(n+7){animation-delay:.29s;}

    @media(max-width:1100px){.stats-container{grid-template-columns:repeat(3,1fr);}}
    @media(max-width:768px) {.stats-container{grid-template-columns:repeat(2,1fr);}.badges-container{padding:22px 18px;}.badges-hero{padding:22px 20px;}}
    @media(max-width:480px) {.badge-grid{grid-template-columns:repeat(auto-fill,minmax(90px,1fr));}.badge-hex{width:80px;height:80px;font-size:22px;}}
</style>

<?php
// ── Helpers ───────────────────────────────────────────────────
function badge_icon($icon) {
    $icon = trim($icon ?? '');
    if (empty($icon)) return 'bi-award-fill';
    // Already has the bi class prefix
    if (strpos($icon, 'bi-') === 0) return $icon;
    // Has space like "bi bi-airplane"
    if (strpos($icon, 'bi ') !== false) {
        // Extract just the bi-xxx part
        $parts = explode(' ', $icon);
        foreach ($parts as $p) {
            if (strpos($p, 'bi-') === 0) return $p;
        }
    }
    return 'bi-' . ltrim($icon, '-');
}

function badge_progress($user_values, $badge) {
    $val = $user_values[$badge->criteria_type] ?? 0;
    if ($badge->criteria_value <= 0) return 0;
    return min(100, round(($val / $badge->criteria_value) * 100));
}

function badge_progress_label($user_values, $badge) {
    $val    = $user_values[$badge->criteria_type] ?? 0;
    $target = $badge->criteria_value;
    $units  = [
        'flights_count'   => 'flights',
        'countries_count' => 'countries',
        'distance'        => 'km',
        'class'           => 'business flights',
        'overnight'       => 'overnight',
    ];
    $unit = $units[$badge->criteria_type] ?? '';
    return min($val, $target) . ' / ' . $target . ($unit ? ' ' . $unit : '');
}

// Separate locked badges
$locked_badges = [];
foreach ($all_badges as $b) {
    if (!in_array($b->id, $earned_badge_ids ?? [])) {
        $locked_badges[] = $b;
    }
}
?>


<!-- ═══ HERO ════════════════════════════════════════════════════ -->
<div class="badges-hero anim d1">
    <div class="badges-hero-inner">
        <div>
            <div class="page-title">
                <i class="bi bi-patch-check-fill"></i> Awards & Achievements
            </div>
            <div class="page-subtitle">
                Collect badges as you explore, fly, and level up your logbook.
            </div>
        </div>
        <div class="hero-badge-count">
            <i class="bi bi-award-fill"></i>
            <?= $stats['total_badges'] ?? 0 ?> badge<?= ($stats['total_badges'] ?? 0) != 1 ? 's' : '' ?> earned
        </div>
    </div>
</div>


<!-- ═══ STATS ═══════════════════════════════════════════════════ -->
<div class="stats-container anim d2">
    <div class="stat-card">
        <div class="stat-value"><?= $stats['total_badges'] ?? 0 ?></div>
        <div class="stat-label">Badges Earned</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= $stats['total_flights'] ?? 0 ?></div>
        <div class="stat-label">Flights</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= number_format($stats['total_distance'] ?? 0) ?></div>
        <div class="stat-label">Distance (km)</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= $stats['countries_visited'] ?? 0 ?></div>
        <div class="stat-label">Countries</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= $stats['overnight_flights'] ?? 0 ?></div>
        <div class="stat-label">Overnight</div>
    </div>
    <div class="stat-card">
        <div class="stat-value"><?= $stats['business_class'] ?? 0 ?></div>
        <div class="stat-label">Business Class</div>
    </div>
</div>


<!-- ═══ BADGES ══════════════════════════════════════════════════ -->
<div class="badges-container anim d3">


    <!-- ── EARNED ──────────────────────────────────────────────── -->
    <?php if (!empty($earned_badges)): ?>

        <div class="section-title">
            ✨ Your Earned Badges
            <span class="count-pill"><?= count($earned_badges) ?></span>
        </div>

        <div class="badge-grid">
            <?php foreach ($earned_badges as $badge): ?>
            <div class="badge-item is-earned" title="<?= htmlspecialchars($badge->description ?? '') ?>">
                <div class="badge-item-wrapper">
                    <div class="badge-hex earned">
                        <i class="bi <?= badge_icon($badge->icon) ?>"></i>
                    </div>
                    <div class="earned-check"><i class="bi bi-check-lg"></i></div>
                </div>
                <div class="badge-title"><?= htmlspecialchars($badge->name) ?></div>
                <div class="badge-description"><?= htmlspecialchars($badge->description ?? '') ?></div>
                <?php if (!empty($badge->earned_at)): ?>
                    <div class="badge-earned-date">
                        <i class="bi bi-calendar3"></i>
                        <?= date('M d, Y', strtotime($badge->earned_at)) ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <?php if (!empty($locked_badges)): ?>
            <hr class="section-divider">
        <?php endif; ?>

    <?php endif; ?>


    <!-- ── LOCKED ──────────────────────────────────────────────── -->
    <?php if (!empty($locked_badges)): ?>

        <div class="section-title">
            🎯 <?= !empty($earned_badges) ? 'Locked Badges' : 'All Available Badges' ?>
            <span class="count-pill"><?= count($locked_badges) ?></span>
        </div>

        <div class="badge-grid">
            <?php foreach ($locked_badges as $badge):
                $progress   = badge_progress($user_values, $badge);
                $prog_label = badge_progress_label($user_values, $badge);
            ?>
            <div class="badge-item is-locked" title="<?= htmlspecialchars($badge->description ?? '') ?>">
                <div class="badge-item-wrapper">
                    <div class="badge-hex locked">
                        <i class="bi <?= badge_icon($badge->icon) ?>"></i>
                    </div>
                </div>
                <div class="badge-title"><?= htmlspecialchars($badge->name) ?></div>
                <div class="badge-description"><?= htmlspecialchars($badge->description ?? '') ?></div>
                <div class="badge-progress-wrap">
                    <div class="badge-progress-bar" style="width:<?= $progress ?>%"></div>
                </div>
                <div class="badge-progress-label"><?= $prog_label ?></div>
            </div>
            <?php endforeach; ?>
        </div>

    <?php elseif (empty($earned_badges)): ?>

        <!-- No badges at all — empty state -->
        <div style="text-align:center;padding:48px 24px;color:var(--muted);">
            <i class="bi bi-patch-check" style="font-size:48px;opacity:.3;display:block;margin-bottom:14px;"></i>
            <div style="font-family:'Clash Display',sans-serif;font-size:18px;font-weight:700;color:var(--ink);margin-bottom:8px;">No badges yet!</div>
            <div style="font-size:14px;margin-bottom:20px;">Log flights to start earning badges.</div>
            <a href="<?= base_url('flights/add') ?>" style="display:inline-flex;align-items:center;gap:8px;background:var(--grad-brand);color:white;padding:10px 22px;border-radius:40px;font-weight:700;font-size:14px;box-shadow:0 4px 16px var(--blue-glow);">
                <i class="bi bi-plus-circle-fill"></i> Log Your First Flight
            </a>
        </div>

    <?php else: ?>

        <!-- All badges earned -->
        <div style="text-align:center;padding:32px 24px;color:var(--muted);">
            <i class="bi bi-trophy-fill" style="font-size:48px;color:var(--amber);display:block;margin-bottom:12px;"></i>
            <div style="font-family:'Clash Display',sans-serif;font-size:20px;font-weight:700;color:var(--ink);margin-bottom:6px;">🎉 All badges earned!</div>
            <div style="font-size:14px;">You've collected every badge. You're a true aviator!</div>
        </div>

    <?php endif; ?>


    <!-- ── MOTIVATIONAL BANNER ──────────────────────────────────── -->
    <div class="banner-ad">
        <h3>🚀 Keep Flying, Keep Earning</h3>
        <p>Log more flights to unlock new badges and climb the leaderboard.</p>
        <a href="<?= base_url('flights/add') ?>" class="btn-banner">
            <i class="bi bi-plus-circle-fill"></i> Log a Flight
        </a>
    </div>

</div>