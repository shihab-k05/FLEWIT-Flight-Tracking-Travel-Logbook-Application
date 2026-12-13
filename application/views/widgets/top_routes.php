<?php
/**
 * Widget: Top Routes
 * Key:    top_routes
 * Vars:   $this->db, $this->session (available via CI3 view scope)
 *
 * Upload instructions:
 *   Name:        Top Routes
 *   Key:         top_routes
 *   Icon:        bi-signpost-2-fill
 *   Description: Your most flown flight routes
 */

// Query top routes directly
$ci =& get_instance();
$user_id = $ci->session->userdata('user_id');

$top_routes = $ci->db
    ->select('departure_airport, arrival_airport, COUNT(*) as count')
    ->where('user_id', $user_id)
    ->where('departure_airport IS NOT NULL', null, false)
    ->where('arrival_airport IS NOT NULL', null, false)
    ->group_by('departure_airport, arrival_airport')
    ->order_by('count', 'DESC')
    ->limit(5)
    ->get('flights')
    ->result();
?>

<style>
.tr-card {
    background: #fff;
    border: 1px solid #e4e8f0;
    border-radius: 20px;
    overflow: hidden;
}

.tr-header {
    padding: 18px 22px 14px;
    display: flex; align-items: center;
    justify-content: space-between;
}

.tr-title {
    font-family: 'Clash Display', sans-serif;
    font-size: 15px; font-weight: 700;
    color: #0a0f1e;
    display: flex; align-items: center; gap: 8px;
}

.tr-title i { color: #4f46e5; font-size: 16px; }

.tr-total {
    font-size: 11px; font-weight: 700;
    background: rgba(79,70,229,.10); color: #4f46e5;
    padding: 3px 10px; border-radius: 20px;
}

/* Route rows */
.tr-list { padding: 0 16px 16px; display: flex; flex-direction: column; gap: 8px; }

.tr-row {
    display: flex; align-items: center; gap: 12px;
    padding: 12px 14px; border-radius: 14px;
    background: var(--tr-bg);
    transition: .2s; cursor: default;
    position: relative; overflow: hidden;
}

.tr-row::before {
    content: '';
    position: absolute; left: 0; top: 0; bottom: 0;
    width: 3px; border-radius: 3px 0 0 3px;
    background: var(--tr-accent);
}

.tr-row:hover { transform: translateX(3px); }

/* Rank number */
.tr-rank {
    width: 24px; height: 24px;
    border-radius: 50%;
    background: var(--tr-accent);
    color: white;
    display: flex; align-items: center; justify-content: center;
    font-size: 11px; font-weight: 800;
    flex-shrink: 0;
}

/* Route IATA */
.tr-route {
    flex: 1; display: flex; align-items: center; gap: 6px;
}

.tr-iata {
    font-family: 'Clash Display', sans-serif;
    font-size: 16px; font-weight: 700;
    color: #0a0f1e; letter-spacing: -.3px;
}

.tr-arrow {
    display: flex; align-items: center; gap: 3px;
    color: var(--tr-accent); flex-shrink: 0;
}

.tr-arrow-line {
    width: 20px; height: 1.5px;
    background: var(--tr-accent);
    border-radius: 2px;
}

/* Count badge */
.tr-count {
    font-size: 12px; font-weight: 800;
    color: var(--tr-accent);
    background: rgba(255,255,255,.8);
    border: 1.5px solid var(--tr-accent);
    padding: 3px 10px; border-radius: 20px;
    white-space: nowrap; flex-shrink: 0;
}

/* Progress bar */
.tr-bar-wrap {
    position: absolute; bottom: 0; left: 0; right: 0;
    height: 2px; background: rgba(0,0,0,.04);
}
.tr-bar {
    height: 100%;
    background: var(--tr-accent);
    opacity: .4;
    border-radius: 2px;
    transition: width .6s ease;
}

/* Empty */
.tr-empty {
    padding: 32px 20px; text-align: center;
    color: #64748b; font-size: 13px;
}
.tr-empty i { font-size: 32px; opacity: .25; display: block; margin-bottom: 10px; }
</style>

<?php
// Color palette per rank
$palettes = [
    1 => ['bg' => 'rgba(79,70,229,.08)',  'accent' => '#4f46e5'], // indigo
    2 => ['bg' => 'rgba(37,99,235,.07)',  'accent' => '#2563eb'], // blue
    3 => ['bg' => 'rgba(16,185,129,.07)', 'accent' => '#10b981'], // green
    4 => ['bg' => 'rgba(245,158,11,.08)', 'accent' => '#f59e0b'], // amber
    5 => ['bg' => 'rgba(236,72,153,.07)', 'accent' => '#ec4899'], // pink
];

$max_count = !empty($top_routes) ? $top_routes[0]->count : 1;
?>

<div class="tr-card">
    <div class="tr-header">
        <div class="tr-title">
            <i class="bi bi-signpost-2-fill"></i> Top Routes
        </div>
        <?php if (!empty($top_routes)): ?>
            <span class="tr-total"><?= count($top_routes) ?> routes</span>
        <?php endif; ?>
    </div>

    <div class="tr-list">
        <?php if (!empty($top_routes)): ?>
            <?php foreach ($top_routes as $i => $route):
                $rank    = $i + 1;
                $palette = $palettes[$rank] ?? $palettes[5];
                $pct     = $max_count > 0 ? round(($route->count / $max_count) * 100) : 0;
            ?>
            <div class="tr-row"
                 style="--tr-bg:<?= $palette['bg'] ?>; --tr-accent:<?= $palette['accent'] ?>;">

                <!-- Rank -->
                <div class="tr-rank"><?= $rank ?></div>

                <!-- Route -->
                <div class="tr-route">
                    <span class="tr-iata"><?= strtoupper($route->departure_airport) ?></span>
                    <span class="tr-arrow">
                        <div class="tr-arrow-line"></div>
                        <i class="bi bi-airplane-fill" style="font-size:11px;"></i>
                        <div class="tr-arrow-line"></div>
                    </span>
                    <span class="tr-iata"><?= strtoupper($route->arrival_airport) ?></span>
                </div>

                <!-- Count -->
                <span class="tr-count">
                    <?= $route->count ?> <?= $route->count == 1 ? 'flight' : 'flights' ?>
                </span>

                <!-- Progress bar -->
                <div class="tr-bar-wrap">
                    <div class="tr-bar" style="width:<?= $pct ?>%"></div>
                </div>

            </div>
            <?php endforeach; ?>

        <?php else: ?>
            <div class="tr-empty">
                <i class="bi bi-signpost-2"></i>
                No routes yet — log some flights!
            </div>
        <?php endif; ?>
    </div>
</div>
