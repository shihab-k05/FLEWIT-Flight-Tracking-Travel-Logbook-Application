<?php
$avatar_colors = ['#6366f1','#0ea5e9','#22c55e','#f97316','#ec4899','#8b5cf6'];
$av_color      = $avatar_colors[$user['id'] % count($avatar_colors)];

$criteria_icons = [
    'flights_count'   => 'fa-plane',
    'countries_count' => 'fa-globe',
    'distance'        => 'fa-route',
    'class'           => 'fa-star',
    'overnight'       => 'fa-moon',
];
$criteria_meta = [
    'flights_count'   => ['label'=>'Flights Count',    'color'=>'#6366f1','bg'=>'#ede9fe','border'=>'#ddd6fe'],
    'countries_count' => ['label'=>'Countries Visited','color'=>'#16a34a','bg'=>'#dcfce7','border'=>'#bbf7d0'],
    'distance'        => ['label'=>'Distance (miles)', 'color'=>'#2563eb','bg'=>'#dbeafe','border'=>'#bfdbfe'],
    'class'           => ['label'=>'Cabin Class',      'color'=>'#ca8a04','bg'=>'#fef9c3','border'=>'#fde68a'],
    'overnight'       => ['label'=>'Overnight Flights','color'=>'#db2777','bg'=>'#fce7f3','border'=>'#fbcfe8'],
];
?>
<style>
/* ══ ANIMATIONS ══ */
@keyframes cardIn {
    from { opacity:0; transform:translateY(16px); }
    to   { opacity:1; transform:translateY(0); }
}
@keyframes fadeIn { from{opacity:0;} to{opacity:1;} }

/* ══ BACK BTN ══ */
.btn-back {
    display: inline-flex; align-items: center; gap: 8px;
    background: #fff; color: #64748b;
    border: 1.5px solid #e8edf5; border-radius: 10px;
    padding: 9px 18px; font-size: 13px; font-weight: 700;
    text-decoration: none; margin-bottom: 20px;
    transition: all 0.2s; animation: fadeIn 0.3s ease both;
}
.btn-back:hover {
    background: #f8faff; color: #6366f1;
    border-color: #c4b5fd; transform: translateX(-3px);
    text-decoration: none;
}

/* ══ HERO ══ */
.profile-hero {
    background: #fff; border: 1.5px solid #e8edf5;
    border-radius: 20px; overflow: hidden;
    margin-bottom: 20px;
    box-shadow: 0 2px 16px rgba(99,102,241,0.06);
    animation: cardIn 0.4s ease both;
}
.hero-banner {
    height: 86px;
    background: linear-gradient(135deg,#6366f1 0%,#8b5cf6 50%,#a78bfa 100%);
    position: relative;
}
.hero-banner::after {
    content:''; position:absolute; inset:0;
    background: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Ccircle cx='30' cy='30' r='20'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
}
.hero-body {
    padding: 0 22px 20px;
    display: flex; align-items: flex-end;
    justify-content: space-between;
    flex-wrap: wrap; gap: 12px;
}
.hero-left  { display: flex; align-items: flex-end; gap: 14px; }
.hero-avatar {
    width: 74px; height: 74px; border-radius: 50%;
    display: flex; align-items: center; justify-content: center;
    font-size: 26px; font-weight: 800; color: #fff;
    border: 4px solid #fff;
    box-shadow: 0 6px 20px rgba(0,0,0,0.14);
    margin-top: -37px; flex-shrink: 0; position: relative; z-index: 1;
}
.hero-info h4 { font-size: 18px; font-weight:800; color:#1e293b; margin:0 0 5px; }
.hero-meta { display:flex; align-items:center; gap:12px; flex-wrap:wrap; }
.hero-meta-item {
    font-size: 12px; color: #94a3b8;
    display: flex; align-items: center; gap: 4px;
}
.hero-right { display:flex; gap:7px; flex-wrap:wrap; padding-bottom:4px; }

/* ══ PILLS ══ */
.pill {
    padding: 4px 11px; border-radius: 20px;
    font-size: 11px; font-weight: 700;
    display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;
}
.pill-admin   { background:#ede9fe; color:#6366f1; }
.pill-user    { background:#f1f5f9; color:#64748b; }
.pill-pro     { background:#fef9c3; color:#ca8a04; }
.pill-free    { background:#f1f5f9; color:#94a3b8; }
.pill-active  { background:#dcfce7; color:#16a34a; }
.pill-blocked { background:#fee2e2; color:#dc2626; }

/* ══ STATS ══ */
.stats-row {
    display: grid;
    grid-template-columns: repeat(4,1fr);
    gap: 14px; margin-bottom: 20px;
}
.stat-card {
    background: #fff; border: 1.5px solid #e8edf5;
    border-radius: 16px; padding: 16px 14px;
    display: flex; align-items: center; gap: 12px;
    transition: all 0.25s; animation: cardIn 0.5s ease both;
    min-width: 0;
}
.stat-card:nth-child(1){animation-delay:0.05s;}
.stat-card:nth-child(2){animation-delay:0.10s;}
.stat-card:nth-child(3){animation-delay:0.15s;}
.stat-card:nth-child(4){animation-delay:0.20s;}
.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 10px 28px rgba(99,102,241,0.10);
    border-color: transparent;
}
.stat-icon {
    width: 44px; height: 44px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 17px; flex-shrink: 0;
}
.stat-val   { font-size:21px; font-weight:800; color:#1e293b; line-height:1; }
.stat-label { font-size:11px; color:#94a3b8; font-weight:600;
              text-transform:uppercase; letter-spacing:0.5px; margin-top:3px; }

/* ══ TABS CARD ══ */
.tabs-card {
    background: #fff; border: 1.5px solid #e8edf5;
    border-radius: 20px; overflow: hidden;
    box-shadow: 0 2px 16px rgba(99,102,241,0.06);
    animation: cardIn 0.5s ease 0.2s both;
}
.tabs-nav {
    display: flex; border-bottom: 1px solid #e8edf5;
    background: #f8faff; padding: 0 8px;
    overflow-x: auto; scrollbar-width: none;
}
.tabs-nav::-webkit-scrollbar { display: none; }
.tab-btn {
    padding: 13px 20px; font-size: 13px; font-weight: 700;
    color: #94a3b8; cursor: pointer;
    border-bottom: 2px solid transparent;
    border-top: none; border-left: none; border-right: none;
    transition: all 0.2s; display: flex; align-items: center; gap: 7px;
    white-space: nowrap; background: none; margin-bottom: -1px;
    flex-shrink: 0;
}
.tab-btn:hover { color: #6366f1; }
.tab-btn.active { color:#6366f1; border-bottom-color:#6366f1; }
.tab-count {
    padding: 2px 7px; border-radius: 10px;
    font-size: 10px; font-weight: 800;
    background: #f1f5f9; color: #94a3b8;
}
.tab-btn.active .tab-count { background:#ede9fe; color:#6366f1; }

.tab-content { padding: 22px; }
.tab-panel { display:none; animation: fadeIn 0.3s ease both; }
.tab-panel.active { display:block; }

/* ══ PANEL HEADER ══ */
.panel-header {
    display: flex; justify-content: space-between;
    align-items: center; flex-wrap: wrap; gap: 10px;
    margin-bottom: 16px;
}
.panel-header h6 { font-weight:800; color:#1e293b; margin:0; font-size:14px; }
.total-chip {
    padding: 4px 12px; border-radius: 20px;
    font-size: 12px; font-weight: 700;
}

/* ══ RESPONSIVE TABLE WRAP ══ */
.table-wrap {
    width: 100%; overflow-x: auto;
    -webkit-overflow-scrolling: touch;
    border-radius: 12px;
    border: 1px solid #e8edf5;
}
.table-wrap::-webkit-scrollbar { height: 4px; }
.table-wrap::-webkit-scrollbar-thumb {
    background: #e8edf5; border-radius: 4px;
}

/* ══ ADMIN TABLE ══ */
.admin-table { width:100%; min-width:700px; margin:0; }
.admin-table thead th {
    background: #f8faff; color: #94a3b8;
    font-size: 11px; letter-spacing: 1px;
    text-transform: uppercase; font-weight: 700;
    padding: 12px 14px;
    border-bottom: 1px solid #e8edf5;
    border-top: none; white-space: nowrap;
}
.admin-table tbody td {
    padding: 11px 14px; font-size: 13px;
    color: #334155; border-color: #f1f5f9;
    vertical-align: middle;
}
.admin-table tbody tr { transition: background 0.2s; }
.admin-table tbody tr:hover { background: #f8faff; }

/* ══ CHIPS ══ */
.route-chip {
    display: inline-flex; align-items: center; gap: 5px;
    background: #f0f4ff; color: #6366f1;
    padding: 4px 10px; border-radius: 8px;
    font-size: 12px; font-weight: 700; white-space: nowrap;
}
.airline-chip {
    display: inline-flex; align-items: center;
    background: #f8faff; color: #475569;
    padding: 3px 9px; border-radius: 8px;
    font-size: 12px; font-weight: 600;
    border: 1px solid #e8edf5; white-space: nowrap;
}
.cabin-badge { padding:3px 9px; border-radius:20px; font-size:11px; font-weight:700; white-space:nowrap; }
.cabin-economy  { background:#f1f5f9; color:#64748b; }
.cabin-business { background:#fef9c3; color:#ca8a04; }
.cabin-first    { background:#ede9fe; color:#6366f1; }
.cabin-premium  { background:#dcfce7; color:#16a34a; }

.date-chip {
    display: inline-flex; align-items: center; gap: 5px;
    background: #f0f4ff; color: #6366f1;
    padding: 4px 10px; border-radius: 8px;
    font-size: 12px; font-weight: 600; white-space: nowrap;
}
.fc-chip {
    display: inline-flex; align-items: center; gap: 5px;
    background: #fff7ed; color: #f97316;
    padding: 4px 10px; border-radius: 8px;
    font-size: 12px; font-weight: 700;
}
.dur-badge {
    background: #f1f5f9; color: #475569;
    padding: 3px 9px; border-radius: 8px;
    font-size: 11px; font-weight: 700;
}

/* ══ ACTION BUTTONS ══ */
.act-wrap { display: flex; gap: 5px; flex-wrap: nowrap; }
.act-btn {
    width: 30px; height: 30px; border-radius: 8px;
    border: 1.5px solid #e8edf5; background: #f8faff;
    color: #64748b; display: inline-flex;
    align-items: center; justify-content: center;
    font-size: 11px; text-decoration: none;
    transition: all 0.2s; cursor: pointer; flex-shrink: 0;
}
.act-btn:hover { transform: translateY(-2px); text-decoration: none; }
.act-btn.btn-edit:hover  { background:#ede9fe; color:#6366f1; border-color:#c4b5fd; }
.act-btn.btn-del:hover   { background:#fee2e2; color:#dc2626; border-color:#fecaca; }

/* ══ BADGES GRID ══ */
.badge-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(180px,1fr));
    gap: 14px;
}
.badge-card {
    background: #fff; border: 1.5px solid #e8edf5;
    border-radius: 16px; padding: 20px 14px;
    text-align: center; position: relative; overflow: hidden;
    transition: all 0.3s cubic-bezier(.4,0,.2,1);
}
.badge-card::before {
    content:''; position:absolute; top:0; left:0; right:0; height:3px;
    background: var(--badge-color,#6366f1);
    border-radius: 16px 16px 0 0;
}
.badge-card:hover {
    transform: translateY(-5px);
    border-color: var(--badge-border,#ddd6fe);
    box-shadow: 0 12px 30px rgba(99,102,241,0.12);
}
.badge-icon-box {
    width: 50px; height: 50px; border-radius: 13px;
    display: flex; align-items: center; justify-content: center;
    background: var(--badge-bg,#ede9fe);
    margin: 0 auto 11px;
    transition: all 0.3s;
}
.badge-icon-box i { font-size:19px; color: var(--badge-color,#6366f1); }
.badge-card:hover .badge-icon-box { transform: rotate(-6deg) scale(1.08); }
.badge-name { font-weight:800; color:#1e293b; font-size:13px; margin-bottom:5px; }
.badge-desc { font-size:11px; color:#94a3b8; line-height:1.5; margin-bottom:9px; min-height:30px; }
.rule-chip {
    display: inline-flex; align-items: center; gap: 5px;
    padding: 4px 10px; border-radius: 10px;
    font-size: 11px; font-weight: 700;
    background: var(--badge-bg,#ede9fe);
    color: var(--badge-color,#6366f1);
    border: 1px solid var(--badge-border,#ddd6fe);
}
.badge-date {
    font-size: 10px; color: #c4cfe0; margin-top: 8px;
    display: flex; align-items: center; gap: 4px; justify-content: center;
}

/* ══ EMPTY STATE ══ */
.empty-state { text-align:center; padding:48px 20px; }
.empty-icon {
    width: 58px; height: 58px; border-radius: 16px;
    background: #f8faff; border: 1.5px dashed #e8edf5;
    display: flex; align-items: center; justify-content: center;
    margin: 0 auto 13px; font-size: 21px; color: #c4cfe0;
}
.empty-state h6 { font-weight:800; color:#475569; margin-bottom:5px; }
.empty-state p  { font-size:13px; color:#94a3b8; margin:0; }

/* ══ MOBILE CARD VIEW (< 640px) ══ */
.mobile-cards { display: none; }
.mob-card {
    background: #fff; border: 1.5px solid #e8edf5;
    border-radius: 14px; padding: 14px;
    margin-bottom: 10px; position: relative;
    transition: all 0.2s; overflow: hidden;
}
.mob-card::before {
    content:''; position:absolute; left:0; top:0; bottom:0;
    width:3px; border-radius:3px 0 0 3px;
}
.mob-card.flight-mc::before { background: linear-gradient(180deg,#6366f1,#8b5cf6); }
.mob-card.trip-mc::before   { background: linear-gradient(180deg,#22c55e,#16a34a); }
.mob-card:hover { border-color:#e0e7ff; background:#fafbff; }
.mob-card-top {
    display: flex; justify-content: space-between;
    align-items: flex-start; gap: 8px; margin-bottom: 8px;
}
.mob-card-title { font-size:14px; font-weight:800; color:#1e293b; }
.mob-card-sub   { font-size:11px; color:#94a3b8; margin-top:2px; }
.mob-card-meta  {
    display: flex; flex-wrap: wrap; gap: 6px; margin-top: 8px;
}
.mob-card-actions { display: flex; gap: 5px; flex-shrink: 0; }

/* ══ BREAKPOINTS ══ */
@media (max-width: 1024px) {
    .stats-row { grid-template-columns: repeat(2,1fr); }
}
@media (max-width: 768px) {
    .stats-row { grid-template-columns: repeat(2,1fr); }
    .hero-body  { flex-direction: column; align-items: flex-start; gap: 10px; }
    .badge-grid { grid-template-columns: repeat(2,1fr); }
    .tab-content { padding: 16px; }
    .panel-header { flex-direction: row; }
}
@media (max-width: 640px) {
    /* Hide desktop table, show mobile cards */
    .desktop-table { display: none !important; }
    .mobile-cards  { display: block; }

    .stats-row { grid-template-columns: repeat(2,1fr); gap:10px; }
    .stat-card  { padding: 13px 10px; gap: 10px; }
    .stat-val   { font-size: 18px; }
    .hero-avatar { width:62px; height:62px; font-size:22px; margin-top:-31px; }
    .hero-info h4 { font-size: 16px; }
    .hero-meta { gap: 8px; }
    .badge-grid { grid-template-columns: 1fr 1fr; gap:10px; }
    .tab-btn { padding: 11px 14px; font-size: 12px; }
    .tab-content { padding: 14px; }
}
@media (max-width: 420px) {
    .stats-row { grid-template-columns: repeat(2,1fr); }
    .badge-grid { grid-template-columns: 1fr; }
    .hero-right { gap: 5px; }
    .pill { font-size:10px; padding:3px 9px; }
}
</style>

<!-- ── BACK ── -->
<a href="<?= base_url('admin/users') ?>" class="btn-back">
    <i class="fa fa-arrow-left"></i> Back to Users
</a>

<!-- ══ HERO ══ -->
<div class="profile-hero">
    <div class="hero-banner"></div>
    <div class="hero-body">
        <div class="hero-left">
            <div class="hero-avatar"
                 style="background:linear-gradient(135deg,<?= $av_color ?>,<?= $av_color ?>cc);">
                <?= strtoupper(substr($user['first_name'],0,1)) ?>
            </div>
            <div class="hero-info">
                <h4><?= htmlspecialchars($user['first_name'].' '.$user['last_name']) ?></h4>
                <div class="hero-meta">
                    <span class="hero-meta-item">
                        <i class="fa fa-at"></i><?= htmlspecialchars($user['username']) ?>
                    </span>
                    <span class="hero-meta-item">
                        <i class="fa fa-envelope"></i><?= htmlspecialchars($user['email']) ?>
                    </span>
                    <span class="hero-meta-item">
                        <i class="fa fa-calendar"></i>
                        Joined <?= date('d M Y',strtotime($user['created_at'])) ?>
                    </span>
                </div>
            </div>
        </div>
        <div class="hero-right">
            <span class="pill <?= ($user['role']??'user')==='admin'?'pill-admin':'pill-user' ?>">
                <i class="fa fa-<?= ($user['role']??'user')==='admin'?'shield-alt':'user' ?>"></i>
                <?= ucfirst($user['role']??'user') ?>
            </span>
            <span class="pill <?= $user['account_type']==='pro'?'pill-pro':'pill-free' ?>">
                <i class="fa fa-<?= $user['account_type']==='pro'?'star':'circle' ?>"></i>
                <?= strtoupper($user['account_type']) ?>
            </span>
            <span class="pill <?= !empty($user['is_blocked'])?'pill-blocked':'pill-active' ?>">
                <?= !empty($user['is_blocked'])?'● Blocked':'● Active' ?>
            </span>
        </div>
    </div>
</div>

<!-- ══ STATS ══ -->
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-icon" style="background:#ede9fe;">
            <i class="fa fa-plane" style="color:#6366f1;"></i>
        </div>
        <div>
            <div class="stat-val" style="color:#6366f1;"><?= $stats['flights'] ?></div>
            <div class="stat-label">Flights</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dcfce7;">
            <i class="fa fa-suitcase" style="color:#16a34a;"></i>
        </div>
        <div>
            <div class="stat-val" style="color:#16a34a;"><?= $stats['trips'] ?></div>
            <div class="stat-label">Trips</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#fef9c3;">
            <i class="fa fa-medal" style="color:#ca8a04;"></i>
        </div>
        <div>
            <div class="stat-val" style="color:#ca8a04;"><?= $stats['badges'] ?></div>
            <div class="stat-label">Badges</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon" style="background:#dbeafe;">
            <i class="fa fa-route" style="color:#2563eb;"></i>
        </div>
        <div>
            <div class="stat-val" style="color:#2563eb;"><?= $stats['distance'] ?></div>
            <div class="stat-label">Miles</div>
        </div>
    </div>
</div>

<!-- ══ TABS ══ -->
<div class="tabs-card">
    <div class="tabs-nav">
        <button class="tab-btn active" onclick="switchTab(this,'flights')">
            <i class="fa fa-plane"></i> Flights
            <span class="tab-count"><?= count($flights) ?></span>
        </button>
        <button class="tab-btn" onclick="switchTab(this,'trips')">
            <i class="fa fa-suitcase"></i> Trips
            <span class="tab-count"><?= count($trips) ?></span>
        </button>
        <button class="tab-btn" onclick="switchTab(this,'badges')">
            <i class="fa fa-medal"></i> Badges
            <span class="tab-count"><?= count($badges) ?></span>
        </button>
    </div>

    <div class="tab-content">

        <!-- ════════════════════════
             FLIGHTS TAB
        ════════════════════════ -->
        <div class="tab-panel active" id="panel-flights">
            <div class="panel-header">
                <h6><i class="fa fa-plane me-2" style="color:#6366f1;"></i>All Flights</h6>
                <span class="total-chip" style="background:#ede9fe;color:#6366f1;">
                    <?= count($flights) ?> Records
                </span>
            </div>

            <?php if (empty($flights)): ?>
                <div class="empty-state">
                    <div class="empty-icon"><i class="fa fa-plane"></i></div>
                    <h6>No Flights Yet</h6>
                    <p>This user has not recorded any flights</p>
                </div>
            <?php else: ?>

            <!-- Desktop Table -->
            <div class="table-wrap desktop-table">
                <table class="table table-borderless admin-table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Flight No.</th>
                            <th>Route</th>
                            <th>Airline</th>
                            <th>Cabin</th>
                            <th>Seat</th>
                            <th>Departure</th>
                            <th>Distance</th>
                            <th>Price</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($flights as $i => $f): ?>
                    <tr>
                        <td style="color:#94a3b8;font-size:12px;font-weight:600;"><?= $i+1 ?></td>
                        <td style="font-weight:800;color:#1e293b;">
                            <?= htmlspecialchars($f['flight_number']??'—') ?>
                        </td>
                        <td>
                            <span class="route-chip">
                                <i class="fa fa-plane" style="font-size:10px;"></i>
                                <?= htmlspecialchars($f['departure_airport']??'?') ?>
                                &rarr;
                                <?= htmlspecialchars($f['arrival_airport']??'?') ?>
                            </span>
                        </td>
                        <td>
                            <?php if ($f['airline']): ?>
                            <span class="airline-chip"><?= htmlspecialchars($f['airline']) ?></span>
                            <?php else: ?><span style="color:#94a3b8;">—</span><?php endif; ?>
                        </td>
                        <td>
                            <span class="cabin-badge cabin-<?= $f['cabin_class']??'economy' ?>">
                                <?= ucfirst($f['cabin_class']??'economy') ?>
                            </span>
                        </td>
                        <td style="font-size:12px;color:#475569;">
                            <?= $f['seat_number']?'Seat '.$f['seat_number']:'—' ?>
                        </td>
                        <td style="font-size:12px;color:#475569;white-space:nowrap;">
                            <?= $f['departure_datetime']?date('d M Y, H:i',strtotime($f['departure_datetime'])):'—' ?>
                        </td>
                        <td style="font-size:12px;color:#2563eb;font-weight:600;">
                            <?= $f['distance']?number_format($f['distance']).' mi':'—' ?>
                        </td>
                        <td style="font-weight:800;color:#1e293b;white-space:nowrap;">
                            <?= $f['price']?'$'.number_format($f['price'],2):'—' ?>
                        </td>
                        <td>
                            <div class="act-wrap">
                                <a href="<?= base_url('admin/flight_edit/'.$f['id'].'?ref=user_profile&user_id='.$user['id']) ?>"
                                   class="act-btn btn-edit" title="Edit Flight">
                                    <i class="fa fa-pen"></i>
                                </a>
                                <a href="<?= base_url('admin/flight_delete_from_profile/'.$f['id'].'/'.$user['id']) ?>"
                                   class="act-btn btn-del" title="Delete Flight"
                                   onclick="return confirm('Delete this flight? This cannot be undone!')">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php if (!empty($f['notes'])): ?>
                    <tr style="background:#fafbff;">
                        <td></td>
                        <td colspan="9" style="font-size:11px;color:#94a3b8;font-style:italic;padding-top:2px;">
                            <i class="fa fa-quote-left" style="font-size:9px;margin-right:4px;"></i>
                            <?= htmlspecialchars($f['notes']) ?>
                        </td>
                    </tr>
                    <?php endif; ?>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="mobile-cards">
            <?php foreach ($flights as $i => $f): ?>
                <div class="mob-card flight-mc">
                    <div class="mob-card-top">
                        <div>
                            <div class="mob-card-title">
                                <?= htmlspecialchars($f['departure_airport']??'?') ?>
                                <i class="fa fa-arrow-right" style="font-size:10px;color:#94a3b8;margin:0 4px;"></i>
                                <?= htmlspecialchars($f['arrival_airport']??'?') ?>
                                <?php if ($f['flight_number']): ?>
                                <span style="font-size:11px;color:#94a3b8;font-weight:600;">
                                    (<?= htmlspecialchars($f['flight_number']) ?>)
                                </span>
                                <?php endif; ?>
                            </div>
                            <div class="mob-card-sub">
                                <?= $f['airline']?htmlspecialchars($f['airline']):'Unknown Airline' ?>
                                <?= $f['departure_datetime']?' &bull; '.date('d M Y',strtotime($f['departure_datetime'])):'' ?>
                            </div>
                        </div>
                        <div class="mob-card-actions">
                            <a href="<?= base_url('admin/flight_edit/'.$f['id'].'?ref=user_profile&user_id='.$user['id']) ?>"
                               class="act-btn btn-edit" title="Edit">
                                <i class="fa fa-pen"></i>
                            </a>
                            <a href="<?= base_url('admin/flight_delete_from_profile/'.$f['id'].'/'.$user['id']) ?>"
                               class="act-btn btn-del" title="Delete"
                               onclick="return confirm('Delete this flight?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </div>
                    </div>
                    <div class="mob-card-meta">
                        <span class="cabin-badge cabin-<?= $f['cabin_class']??'economy' ?>">
                            <?= ucfirst($f['cabin_class']??'economy') ?>
                        </span>
                        <?php if ($f['seat_number']): ?>
                        <span class="dur-badge">Seat <?= htmlspecialchars($f['seat_number']) ?></span>
                        <?php endif; ?>
                        <?php if ($f['price']): ?>
                        <span style="font-size:12px;font-weight:800;color:#1e293b;">
                            $<?= number_format($f['price'],2) ?>
                        </span>
                        <?php endif; ?>
                        <?php if ($f['distance']): ?>
                        <span style="font-size:11px;color:#2563eb;font-weight:600;">
                            <i class="fa fa-route" style="font-size:10px;"></i>
                            <?= number_format($f['distance']) ?> mi
                        </span>
                        <?php endif; ?>
                    </div>
                    <?php if ($f['notes']): ?>
                    <div style="font-size:11px;color:#94a3b8;font-style:italic;margin-top:7px;">
                        <i class="fa fa-quote-left" style="font-size:9px;"></i>
                        <?= htmlspecialchars($f['notes']) ?>
                    </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
            </div><!-- /mobile-cards -->

            <?php endif; ?>
        </div><!-- /panel-flights -->

        <!-- ════════════════════════
             TRIPS TAB
        ════════════════════════ -->
        <div class="tab-panel" id="panel-trips">
            <div class="panel-header">
                <h6><i class="fa fa-suitcase me-2" style="color:#16a34a;"></i>All Trips</h6>
                <span class="total-chip" style="background:#dcfce7;color:#16a34a;">
                    <?= count($trips) ?> Trips
                </span>
            </div>

            <?php if (empty($trips)): ?>
                <div class="empty-state">
                    <div class="empty-icon"><i class="fa fa-suitcase"></i></div>
                    <h6>No Trips Yet</h6>
                    <p>This user has not created any trips</p>
                </div>
            <?php else: ?>

            <!-- Desktop Table -->
            <div class="table-wrap desktop-table">
                <table class="table table-borderless admin-table mb-0">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Trip</th>
                            <th>Date Range</th>
                            <th>Duration</th>
                            <th>Flights</th>
                            <th>Created</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    <?php foreach ($trips as $i => $t):
                        $duration = '—';
                        if ($t['start_date'] && $t['end_date']) {
                            $diff     = round((strtotime($t['end_date'])-strtotime($t['start_date']))/86400);
                            $duration = max(1,$diff).' day'.($diff>1?'s':'');
                        }
                    ?>
                    <tr>
                        <td style="color:#94a3b8;font-size:12px;font-weight:600;"><?= $i+1 ?></td>
                        <td>
                            <div style="font-weight:800;color:#1e293b;font-size:14px;">
                                <?= htmlspecialchars($t['title']) ?>
                            </div>
                            <?php if ($t['description']): ?>
                            <div style="font-size:11px;color:#94a3b8;margin-top:2px;
                                        max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;">
                                <?= htmlspecialchars($t['description']) ?>
                            </div>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if ($t['start_date'] && $t['end_date']): ?>
                            <span class="date-chip">
                                <i class="fa fa-calendar" style="font-size:10px;"></i>
                                <?= date('d M',strtotime($t['start_date'])) ?>
                                &rarr;
                                <?= date('d M Y',strtotime($t['end_date'])) ?>
                            </span>
                            <?php else: ?>
                                <span style="color:#94a3b8;">—</span>
                            <?php endif; ?>
                        </td>
                        <td><span class="dur-badge"><?= $duration ?></span></td>
                        <td>
                            <span class="fc-chip">
                                <i class="fa fa-plane" style="font-size:10px;"></i>
                                <?= $t['flight_count'] ?> flights
                            </span>
                        </td>
                        <td style="font-size:12px;color:#94a3b8;white-space:nowrap;">
                            <?= date('d M Y',strtotime($t['created_at'])) ?>
                        </td>
                        <td>
                            <div class="act-wrap">
                                <a href="<?= base_url('admin/trip_edit/'.$t['id'].'?ref=user_profile&user_id='.$user['id']) ?>"
                                   class="act-btn btn-edit" title="Edit Trip">
                                    <i class="fa fa-pen"></i>
                                </a>
                                <a href="<?= base_url('admin/trip_delete_from_profile/'.$t['id'].'/'.$user['id']) ?>"
                                   class="act-btn btn-del" title="Delete Trip"
                                   onclick="return confirm('Delete <?= htmlspecialchars($t['title']) ?>? This cannot be undone!')">
                                    <i class="fa fa-trash"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <!-- Mobile Cards -->
            <div class="mobile-cards">
            <?php foreach ($trips as $t):
                $duration = '—';
                if ($t['start_date'] && $t['end_date']) {
                    $diff     = round((strtotime($t['end_date'])-strtotime($t['start_date']))/86400);
                    $duration = max(1,$diff).' day'.($diff>1?'s':'');
                }
            ?>
                <div class="mob-card trip-mc">
                    <div class="mob-card-top">
                        <div>
                            <div class="mob-card-title"><?= htmlspecialchars($t['title']) ?></div>
                            <?php if ($t['description']): ?>
                            <div class="mob-card-sub"><?= htmlspecialchars($t['description']) ?></div>
                            <?php endif; ?>
                        </div>
                        <div class="mob-card-actions">
                            <a href="<?= base_url('admin/trip_edit/'.$t['id'].'?ref=user_profile&user_id='.$user['id']) ?>"
                               class="act-btn btn-edit" title="Edit">
                                <i class="fa fa-pen"></i>
                            </a>
                            <a href="<?= base_url('admin/trip_delete_from_profile/'.$t['id'].'/'.$user['id']) ?>"
                               class="act-btn btn-del" title="Delete"
                               onclick="return confirm('Delete this trip?')">
                                <i class="fa fa-trash"></i>
                            </a>
                        </div>
                    </div>
                    <div class="mob-card-meta">
                        <?php if ($t['start_date'] && $t['end_date']): ?>
                        <span class="date-chip" style="font-size:11px;">
                            <i class="fa fa-calendar" style="font-size:9px;"></i>
                            <?= date('d M',strtotime($t['start_date'])) ?>
                            &rarr;
                            <?= date('d M Y',strtotime($t['end_date'])) ?>
                        </span>
                        <?php endif; ?>
                        <span class="dur-badge"><?= $duration ?></span>
                        <span class="fc-chip">
                            <i class="fa fa-plane" style="font-size:10px;"></i>
                            <?= $t['flight_count'] ?> flights
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
            </div><!-- /mobile-cards -->

            <?php endif; ?>
        </div><!-- /panel-trips -->

        <!-- ════════════════════════
             BADGES TAB
        ════════════════════════ -->
        <div class="tab-panel" id="panel-badges">
            <div class="panel-header">
                <h6><i class="fa fa-medal me-2" style="color:#ca8a04;"></i>Earned Badges</h6>
                <span class="total-chip" style="background:#fff7ed;color:#c2410c;border:1px solid #fed7aa;">
                    <?= count($badges) ?> Total
                </span>
            </div>

            <?php if (empty($badges)): ?>
                <div class="empty-state">
                    <div class="empty-icon"><i class="fa fa-medal"></i></div>
                    <h6>No Badges Yet</h6>
                    <p>This user has not earned any badges</p>
                </div>
            <?php else: ?>
            <div class="badge-grid">
            <?php foreach ($badges as $b):
                $ctype = $b['criteria_type'] ?? 'flights_count';
                $meta  = $criteria_meta[$ctype] ?? $criteria_meta['flights_count'];
                $icon  = !empty($b['icon']) ? $b['icon'] : ($criteria_icons[$ctype]??'fa-medal');
            ?>
                <div class="badge-card"
                     style="--badge-color:<?= $meta['color'] ?>;
                            --badge-bg:<?= $meta['bg'] ?>;
                            --badge-border:<?= $meta['border'] ?>;">
                    <div class="badge-icon-box">
                        <i class="fa <?= htmlspecialchars($icon) ?>"></i>
                    </div>
                    <div class="badge-name"><?= htmlspecialchars($b['name']) ?></div>
                    <div class="badge-desc">
                        <?= $b['description']
                            ? htmlspecialchars($b['description'])
                            : '<span style="color:#dde1ea;">No description</span>' ?>
                    </div>
                    <span class="rule-chip">
                        <i class="fa <?= $criteria_icons[$ctype]??'fa-star' ?>"></i>
                        <?= $meta['label'] ?> &ge; <?= number_format($b['criteria_value']) ?>
                    </span>
                    <div class="badge-date">
                        <i class="fa fa-check-circle" style="color:#6366f1;font-size:10px;"></i>
                        Earned <?= date('d M Y',strtotime($b['earned_at'])) ?>
                    </div>
                </div>
            <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div><!-- /panel-badges -->

    </div><!-- /tab-content -->
</div><!-- /tabs-card -->

<script>
function switchTab(btn, tab) {
    document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    btn.classList.add('active');
    document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    document.getElementById('panel-' + tab).classList.add('active');
}
</script>
