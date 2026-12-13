<?php
/**
 * Widget: Cabin Classes
 * Key:    cabin_class
 * Vars:   $class_breakdown (array of objects: cabin_class, count)
 */
?>
<style>
.w-card { background:#fff; border:1px solid #e4e8f0; border-radius:18px; padding:20px; }
.w-card-title { font-family:'Clash Display',sans-serif; font-size:14px; font-weight:600; color:#0a0f1e; margin-bottom:16px; display:flex; align-items:center; gap:7px; }
.w-card-title i { color:#2563eb; }
.w-list-item { display:flex; justify-content:space-between; align-items:center; font-size:13px; padding:9px 0; border-bottom:1px solid #f1f5f9; color:#1e2740; }
.w-list-item:last-child { border-bottom:none; }
.w-badge { font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
.w-badge-economy  { background:rgba(37,99,235,.10);  color:#2563eb; }
.w-badge-premium  { background:rgba(79,70,229,.10);   color:#4f46e5; }
.w-badge-business { background:rgba(245,158,11,.12);  color:#d97706; }
.w-badge-first    { background:rgba(16,185,129,.10);  color:#10b981; }
.w-badge-default  { background:#f4f6fb; color:#64748b; }
.w-empty { text-align:center; color:#64748b; font-size:13px; padding:24px 0; }
</style>

<div class="w-card">
    <div class="w-card-title">
        <i class="bi bi-grid-fill"></i> Cabin Classes
    </div>
    <?php if (!empty($class_breakdown)): ?>
        <?php foreach ($class_breakdown as $c):
            $cls = strtolower($c->cabin_class ?? 'default');
            $allowed = ['economy','premium','business','first'];
            $badge_cls = in_array($cls, $allowed) ? 'w-badge-'.$cls : 'w-badge-default';
        ?>
        <div class="w-list-item">
            <span><?= ucfirst($c->cabin_class ?? '—') ?></span>
            <span class="w-badge <?= $badge_cls ?>"><?= $c->count ?></span>
        </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="w-empty"><i class="bi bi-grid" style="font-size:24px;opacity:.3;display:block;margin-bottom:8px;"></i> No data yet</div>
    <?php endif; ?>
</div>