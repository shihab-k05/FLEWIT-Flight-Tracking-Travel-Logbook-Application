<?php
/**
 * Widget: Recent Flights
 * Key:    recent_flights
 * Vars:   $recent_flights (array of objects)
 */
?>
<style>
.w-section-divider { display:flex; align-items:center; gap:12px; margin-bottom:16px; }
.w-section-title { font-family:'Clash Display',sans-serif; font-size:13px; font-weight:600; color:#64748b; text-transform:uppercase; letter-spacing:.5px; white-space:nowrap; }
.w-section-line { flex:1; height:1px; background:#e4e8f0; }

.w-flights-grid { display:grid; grid-template-columns:repeat(auto-fill,minmax(280px,1fr)); gap:12px; }

.w-recent-card {
    background:#fff; border:1px solid #e4e8f0;
    border-radius:18px; padding:16px 18px;
    font-size:13px; transition:.22s;
    text-decoration:none; color:inherit; display:block;
}
.w-recent-card:hover { transform:translateY(-3px); box-shadow:0 8px 32px rgba(10,15,30,.11); color:inherit; }

.w-recent-route {
    font-family:'Clash Display',sans-serif;
    font-size:17px; font-weight:700; color:#0a0f1e;
    display:flex; align-items:center; gap:8px; margin-bottom:9px;
}
.w-dash-line { flex:1; border-top:2px dashed #e4e8f0; }
.w-recent-meta { display:flex; gap:14px; flex-wrap:wrap; color:#64748b; font-size:12px; }
.w-recent-meta span { display:flex; align-items:center; gap:5px; }
.w-empty { text-align:center; color:#64748b; font-size:13px; padding:28px 0; }
</style>

<div class="w-section-divider">
    <span class="w-section-title">Recent Flights</span>
    <div class="w-section-line"></div>
    <a href="<?= base_url('flights') ?>" style="font-size:12px;font-weight:700;color:#2563eb;white-space:nowrap;">
        View all →
    </a>
</div>

<div class="w-flights-grid">
    <?php if (!empty($recent_flights)): ?>
        <?php foreach ($recent_flights as $f): ?>
        <a href="<?= base_url('flights/view/' . $f->id) ?>" class="w-recent-card">
            <div class="w-recent-route">
                <span><?= htmlspecialchars($f->departure_airport) ?></span>
                <div class="w-dash-line"></div>
                <i class="bi bi-airplane" style="color:#2563eb;font-size:13px;"></i>
                <div class="w-dash-line"></div>
                <span><?= htmlspecialchars($f->arrival_airport) ?></span>
            </div>
            <div class="w-recent-meta">
                <span><i class="bi bi-hash"></i><?= htmlspecialchars($f->flight_number) ?></span>
                <span><i class="bi bi-calendar3"></i><?= date('M d, Y', strtotime($f->departure_datetime)) ?></span>
                <?php if (!empty($f->airline)): ?>
                <span><i class="bi bi-building"></i><?= htmlspecialchars($f->airline) ?></span>
                <?php endif; ?>
            </div>
        </a>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="w-empty" style="grid-column:1/-1;">
            <i class="bi bi-airplane" style="font-size:28px;opacity:.3;display:block;margin-bottom:8px;"></i>
            No recent flights.
            <a href="<?= base_url('flights/add') ?>" style="color:#2563eb;font-weight:600;">Log your first flight →</a>
        </div>
    <?php endif; ?>
</div>