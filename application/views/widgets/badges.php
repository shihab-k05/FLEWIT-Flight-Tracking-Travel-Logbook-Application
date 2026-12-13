<?php
/**
 * Widget: Badges Earned
 * Key:    badges
 * Vars:   $earned_badges (array of objects: name, icon, earned_at)
 *         $total_badges
 */
?>
<style>
.w-card { background:#fff; border:1px solid #e4e8f0; border-radius:18px; padding:20px; }
.w-card-title { font-family:'Clash Display',sans-serif; font-size:14px; font-weight:600; color:#0a0f1e; margin-bottom:16px; display:flex; align-items:center; gap:7px; }
.w-card-title i { color:#2563eb; }
.w-list-item { display:flex; justify-content:space-between; align-items:center; font-size:13px; padding:9px 0; border-bottom:1px solid #f1f5f9; color:#1e2740; }
.w-list-item:last-child { border-bottom:none; }
.w-badge { font-size:11px; font-weight:600; padding:3px 10px; border-radius:20px; }
.w-badge-amber { background:rgba(245,158,11,.12); color:#d97706; }
.w-badge-icon { width:28px; height:28px; border-radius:8px; background:rgba(245,158,11,.12); display:flex; align-items:center; justify-content:center; color:#f59e0b; font-size:13px; flex-shrink:0; }
.w-empty { text-align:center; color:#64748b; font-size:13px; padding:24px 0; }
</style>

<div class="w-card">
    <div class="w-card-title">
        <i class="bi bi-patch-check-fill"></i> Badges Earned
    </div>
    <?php
    $show_badges = !empty($earned_badges) ? array_slice((array)$earned_badges, 0, 5) : [];
    ?>
    <?php if (!empty($show_badges)): ?>
        <?php foreach ($show_badges as $eb): ?>
        <div class="w-list-item">
            <span style="display:flex;align-items:center;gap:8px;">
                <span class="w-badge-icon">
                    <i class="bi <?= !empty($eb->icon) ? $eb->icon : 'bi-award-fill' ?>"></i>
                </span>
                <?= htmlspecialchars($eb->name) ?>
            </span>
            <span class="w-badge w-badge-amber">
                <?= date('M d', strtotime($eb->earned_at)) ?>
            </span>
        </div>
        <?php endforeach; ?>
        <div style="margin-top:12px;">
            <a href="<?= base_url('badges') ?>" style="font-size:12px;font-weight:700;color:#2563eb;display:flex;align-items:center;gap:5px;">
                View all badges <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    <?php else: ?>
        <div class="w-empty">
            <i class="bi bi-patch-check" style="font-size:24px;opacity:.3;display:block;margin-bottom:8px;"></i>
            No badges yet — keep flying!
            <br><a href="<?= base_url('badges') ?>" style="font-size:12px;font-weight:700;color:#2563eb;">See available badges →</a>
        </div>
    <?php endif; ?>
</div>