<?php
/**
 * Widget: Stats Overview
 * Key:    stats
 * Vars:   $total_flights, $total_distance, $countries_visited,
 *         $total_trips, $total_badges, $business_class_flights
 */
?>
<style>
.w-stats-grid {
    display:grid; grid-template-columns:repeat(6,1fr); gap:16px;
}
.w-stat-card {
    background:#fff; border:1px solid #e4e8f0;
    border-radius:18px; padding:22px 20px;
    display:flex; flex-direction:column; gap:8px;
    transition:.22s ease; position:relative; overflow:hidden;
}
.w-stat-card::after {
    content:''; position:absolute; bottom:0; left:0; right:0; height:3px;
    background:linear-gradient(135deg,#2563eb 0%,#4f46e5 55%,#7c3aed 100%);
    transform:scaleX(0); transform-origin:left; transition:.3s; border-radius:0 0 3px 3px;
}
.w-stat-card:hover { transform:translateY(-4px); box-shadow:0 8px 32px rgba(10,15,30,.11); }
.w-stat-card:hover::after { transform:scaleX(1); }
.w-stat-icon { width:40px; height:40px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:18px; }
.w-stat-icon.blue   { background:rgba(37,99,235,.10);  color:#2563eb; }
.w-stat-icon.indigo { background:rgba(79,70,229,.10);   color:#4f46e5; }
.w-stat-icon.cyan   { background:rgba(6,182,212,.10);   color:#06b6d4; }
.w-stat-icon.green  { background:rgba(16,185,129,.10);  color:#10b981; }
.w-stat-icon.amber  { background:rgba(245,158,11,.12);  color:#f59e0b; }
.w-stat-icon.violet { background:rgba(124,58,237,.10);  color:#7c3aed; }
.w-stat-num   { font-family:'Clash Display',sans-serif; font-size:28px; font-weight:700; color:#0a0f1e; line-height:1; }
.w-stat-label { font-size:12px; font-weight:500; color:#64748b; text-transform:uppercase; letter-spacing:.5px; }

@media(max-width:1200px) { .w-stats-grid { grid-template-columns:repeat(3,1fr); } }
@media(max-width:700px)  { .w-stats-grid { grid-template-columns:repeat(2,1fr); } }
</style>

<div class="w-stats-grid">
    <div class="w-stat-card">
        <div class="w-stat-icon blue"><i class="bi bi-airplane"></i></div>
        <div class="w-stat-num"><?= $total_flights ?? 0 ?></div>
        <div class="w-stat-label">Total Flights</div>
    </div>
    <div class="w-stat-card">
        <div class="w-stat-icon indigo"><i class="bi bi-geo-alt"></i></div>
        <div class="w-stat-num"><?= number_format($total_distance ?? 0) ?></div>
        <div class="w-stat-label">Distance (km)</div>
    </div>
    <div class="w-stat-card">
        <div class="w-stat-icon cyan"><i class="bi bi-globe"></i></div>
        <div class="w-stat-num"><?= $countries_visited ?? 0 ?></div>
        <div class="w-stat-label">Countries</div>
    </div>
    <div class="w-stat-card">
        <div class="w-stat-icon green"><i class="bi bi-calendar-check"></i></div>
        <div class="w-stat-num"><?= $total_trips ?? 0 ?></div>
        <div class="w-stat-label">Trips</div>
    </div>
    <div class="w-stat-card">
        <div class="w-stat-icon amber"><i class="bi bi-patch-check-fill"></i></div>
        <div class="w-stat-num"><?= $total_badges ?? 0 ?></div>
        <div class="w-stat-label">Badges</div>
    </div>
    <div class="w-stat-card">
        <div class="w-stat-icon violet"><i class="bi bi-star-fill"></i></div>
        <div class="w-stat-num"><?= $business_class_flights ?? 0 ?></div>
        <div class="w-stat-label">Business+</div>
    </div>
</div>