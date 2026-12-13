<?php
/**
 * Widget: Top Airlines
 * Key:    top_airlines
 * Vars:   $top_airlines (array of objects: airline, count)
 */
?>
<style>
.w-card {
    background:#fff; border:1px solid #e4e8f0;
    border-radius:18px; padding:20px;
}
.w-card-title {
    font-family:'Clash Display',sans-serif;
    font-size:14px; font-weight:600; color:#0a0f1e;
    margin-bottom:16px; display:flex; align-items:center; gap:7px;
}
.w-card-title i { color:#2563eb; }
.w-list-item {
    display:flex; justify-content:space-between; align-items:center;
    font-size:13px; padding:9px 0;
    border-bottom:1px solid #f1f5f9; color:#1e2740;
}
.w-list-item:last-child { border-bottom:none; }
.w-badge {
    font-size:11px; font-weight:600;
    padding:3px 10px; border-radius:20px;
}
.w-badge-blue   { background:rgba(37,99,235,.10);  color:#2563eb; }
.w-badge-indigo { background:rgba(79,70,229,.10);   color:#4f46e5; }
.w-badge-cyan   { background:rgba(6,182,212,.10);   color:#06b6d4; }
.w-badge-amber  { background:rgba(245,158,11,.12);  color:#d97706; }
.w-badge-green  { background:rgba(16,185,129,.10);  color:#10b981; }
.w-empty { text-align:center; color:#64748b; font-size:13px; padding:24px 0; }
</style>

<div class="w-card">
    <div class="w-card-title">
        <i class="bi bi-bar-chart-fill"></i> Top Airlines
    </div>
    <?php if (!empty($top_airlines)): ?>
        <?php $colors = ['w-badge-blue','w-badge-indigo','w-badge-cyan','w-badge-amber','w-badge-green']; $i=0; ?>
        <?php foreach ($top_airlines as $a): ?>
        <div class="w-list-item">
            <span><?= htmlspecialchars($a->airline) ?></span>
            <span class="w-badge <?= $colors[$i++ % 5] ?>"><?= $a->count ?> flights</span>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="w-empty"><i class="bi bi-airplane" style="font-size:24px;opacity:.3;display:block;margin-bottom:8px;"></i> No airlines yet</div>
    <?php endif; ?>
</div>