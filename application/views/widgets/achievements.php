<?php
/**
 * Widget: Achievements
 * Key:    achievements
 * Vars:   $total_flights, $business_class_flights, $total_trips, $total_badges, $countries_visited
 */
?>
<style>
.w-card { background:#fff; border:1px solid #e4e8f0; border-radius:18px; padding:20px; }
.w-card-title { font-family:'Clash Display',sans-serif; font-size:14px; font-weight:600; color:#0a0f1e; margin-bottom:16px; display:flex; align-items:center; gap:7px; }
.w-card-title i { color:#2563eb; }
.w-list-item { display:flex; justify-content:space-between; align-items:center; font-size:13px; padding:9px 0; border-bottom:1px solid #f1f5f9; color:#1e2740; }
.w-list-item:last-child { border-bottom:none; }
.w-ach-icon { width:28px; height:28px; border-radius:8px; display:flex; align-items:center; justify-content:center; font-size:13px; flex-shrink:0; }
.w-badge { font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
.w-badge-indigo { background:rgba(79,70,229,.10);   color:#4f46e5; }
.w-badge-cyan   { background:rgba(6,182,212,.10);   color:#06b6d4; }
.w-badge-amber  { background:rgba(245,158,11,.12);  color:#d97706; }
.w-badge-green  { background:rgba(16,185,129,.10);  color:#10b981; }
</style>

<div class="w-card">
    <div class="w-card-title">
        <i class="bi bi-trophy-fill"></i> Flight Achievements
    </div>

    <div class="w-list-item">
        <span style="display:flex;align-items:center;gap:8px;">
            <span class="w-ach-icon" style="background:rgba(79,70,229,.10);color:#4f46e5;">
                <i class="bi bi-airplane-fill"></i>
            </span>
            Total Flights
        </span>
        <span class="w-badge w-badge-indigo"><?= $total_flights ?? 0 ?></span>
    </div>

    <div class="w-list-item">
        <span style="display:flex;align-items:center;gap:8px;">
            <span class="w-ach-icon" style="background:rgba(124,58,237,.10);color:#7c3aed;">
                <i class="bi bi-star-fill"></i>
            </span>
            Business / First / Premium
        </span>
        <span class="w-badge w-badge-indigo"><?= $business_class_flights ?? 0 ?></span>
    </div>

    <div class="w-list-item">
        <span style="display:flex;align-items:center;gap:8px;">
            <span class="w-ach-icon" style="background:rgba(6,182,212,.10);color:#06b6d4;">
                <i class="bi bi-map-fill"></i>
            </span>
            Trips Completed
        </span>
        <span class="w-badge w-badge-cyan"><?= $total_trips ?? 0 ?></span>
    </div>

    <div class="w-list-item">
        <span style="display:flex;align-items:center;gap:8px;">
            <span class="w-ach-icon" style="background:rgba(245,158,11,.12);color:#f59e0b;">
                <i class="bi bi-patch-check-fill"></i>
            </span>
            Badges Unlocked
        </span>
        <span class="w-badge w-badge-amber"><?= $total_badges ?? 0 ?></span>
    </div>

    <div class="w-list-item">
        <span style="display:flex;align-items:center;gap:8px;">
            <span class="w-ach-icon" style="background:rgba(16,185,129,.10);color:#10b981;">
                <i class="bi bi-globe2"></i>
            </span>
            Countries Visited
        </span>
        <span class="w-badge w-badge-green"><?= $countries_visited ?? 0 ?></span>
    </div>
</div>