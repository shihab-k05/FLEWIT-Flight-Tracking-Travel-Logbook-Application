<?php
$active = $active_menu ?? '';
// side_menu.php mein sirf yeh rakho
$menus = [
    ['key' => 'dashboard', 'label' => 'Dashboard', 'icon' => 'fa-chart-pie',   'url' => 'admin/dashboard',  'color' => '#6366f1'],
    ['key' => 'users',     'label' => 'Users',      'icon' => 'fa-users',       'url' => 'admin/users',      'color' => '#8b5cf6'],
    ['key' => 'flights',   'label' => 'Flights',    'icon' => 'fa-plane',       'url' => 'admin/flights',    'color' => '#0ea5e9'],
    ['key' => 'trips',     'label' => 'Trips',      'icon' => 'fa-suitcase',    'url' => 'admin/trips',      'color' => '#22c55e'],
    ['key' => 'badges',    'label' => 'Badges',     'icon' => 'fa-medal',       'url' => 'admin/badges',     'color' => '#f59e0b'],
 
    // ── NEW: Languages ──
    ['key' => 'languages', 'label' => 'Languages',  'icon' => 'fa-language',    'url' => 'admin/languages',  'color' => '#ec4899'],
 
    ['key' => 'settings',  'label' => 'Settings',   'icon' => 'fa-cog',         'url' => 'admin/settings',   'color' => '#64748b'],
    ['key' => 'widgets',   'label' => 'Widgets',    'icon' => 'fa-th-large',    'url' => 'admin/widgets',    'color' => '#0ea5e9'],
];

?>

<style>
    /* ── Section Label ── */
    .nav-section-label {
        font-size: 10px;
        letter-spacing: 1.8px;
        color: #b0bdd0;
        padding: 20px 20px 8px;
        font-weight: 700;
        text-transform: uppercase;
    }

    /* ── Nav Link Base ── */
    .side-nav-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 14px;
        margin: 2px 10px;
        border-radius: 12px;
        color: #64748b;
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        border-left: none;                      /* removed dark-mode left border */
        transition: all 0.25s cubic-bezier(.4,0,.2,1);
        position: relative;
        overflow: hidden;
    }

    /* Ripple bg on hover */
    .side-nav-link::before {
        content: '';
        position: absolute;
        inset: 0;
        border-radius: 12px;
        background: var(--link-color, #6366f1);
        opacity: 0;
        transition: opacity 0.25s ease;
    }
    .side-nav-link:hover::before  { opacity: 0.07; }
    .side-nav-link.active::before { opacity: 0.10; }

    /* Hover state */
    .side-nav-link:hover {
        color: var(--link-color, #6366f1);
        transform: translateX(4px);
    }

    /* Active state */
    .side-nav-link.active {
        color: var(--link-color, #6366f1);
        background: transparent;
        box-shadow: 0 2px 10px rgba(99,102,241,0.10);
    }

    /* ── Nav Icon ── */
    .side-nav-link .nav-icon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 14px;
        background: #f1f5f9;               /* light grey default */
        color: #94a3b8;
        transition: all 0.25s ease;
        position: relative;
        z-index: 1;
        flex-shrink: 0;
    }

    /* Icon on hover & active — use per-menu color */
    .side-nav-link:hover .nav-icon,
    .side-nav-link.active .nav-icon {
        background: var(--link-color, #6366f1);
        color: #ffffff;
        box-shadow: 0 4px 12px color-mix(in srgb, var(--link-color,#6366f1) 40%, transparent);
        transform: rotate(-6deg) scale(1.1);
    }

    /* ── Label & Arrow ── */
    .nav-label {
        position: relative;
        z-index: 1;
        flex: 1;
    }
    .nav-arrow {
        font-size: 10px;
        color: var(--link-color, #6366f1);
        opacity: 0;
        transition: all 0.2s;
        position: relative;
        z-index: 1;
    }
    .side-nav-link:hover  .nav-arrow,
    .side-nav-link.active .nav-arrow {
        opacity: 1;
        transform: translateX(3px);
    }

    /* Active left indicator bar */
    .side-nav-link.active::after {
        content: '';
        position: absolute;
        left: 0; top: 20%; bottom: 20%;
        width: 3px;
        border-radius: 0 3px 3px 0;
        background: var(--link-color, #6366f1);
        animation: barIn 0.3s ease;
    }
    @keyframes barIn {
        from { height: 0; top: 50%; }
        to   { top: 20%; }
    }

    /* ── Sidebar Footer ── */
    .sidebar-footer {
        margin-top: auto;
        padding: 14px 18px;
        border-top: 1px solid #e8edf5;         /* light border */
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }
    .avatar-sm {
        width: 34px; height: 34px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        display: flex; align-items: center; justify-content: center;
        font-size: 12px; font-weight: 800; color: #fff;
        flex-shrink: 0;
        box-shadow: 0 3px 8px rgba(99,102,241,0.3);
    }
    .footer-name { font-size: 13px; font-weight: 700; color: #1e293b; }
    .footer-role { font-size: 11px; color: #94a3b8; }

    /* ── Mini sidebar (desktop collapsed) ── */
    body.sidebar-mini .side-nav-link {
        justify-content: center;
        padding: 11px 0;
        margin: 3px 8px;
    }
    body.sidebar-mini .side-nav-link.active::after { display: none; }
    body.sidebar-mini .side-nav-link:hover { transform: none; }
    body.sidebar-mini .nav-icon { transform: none !important; }
</style>

<!-- Section Label -->
<div class="nav-section-label">Navigation</div>

<!-- Nav Links -->
<nav style="flex:1;">
    <?php foreach ($menus as $menu): ?>
    <a href="<?= base_url($menu['url']) ?>"
       class="side-nav-link <?= ($active == $menu['key']) ? 'active' : '' ?>"
       style="--link-color: <?= $menu['color'] ?>;">

        <div class="nav-icon">
            <i class="fa <?= $menu['icon'] ?>"></i>
        </div>
        <span class="nav-label"><?= $menu['label'] ?></span>
        <i class="fa fa-chevron-right nav-arrow"></i>

    </a>
    <?php endforeach; ?>
</nav>

<!-- Footer -->
<div class="sidebar-footer">
    <div class="avatar-sm">A</div>
    <div class="footer-info">
        <div class="footer-name">Admin</div>
        <div class="footer-role">Super Admin</div>
    </div>
</div>
