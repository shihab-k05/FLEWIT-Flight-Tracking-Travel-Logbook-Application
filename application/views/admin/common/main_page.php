<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'Admin' ?> — FLEWLT Admin</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-main:      #f0f4ff;
            --sidebar-bg:   #ffffff;
            --topbar-bg:    #ffffff;
            --accent:       #6366f1;
            --accent2:      #8b5cf6;
            --accent-light: #ede9fe;
            --text-main:    #1e293b;
            --text-muted:   #94a3b8;
            --border:       #e8edf5;
            --sidebar-w:    255px;
            --sidebar-mini: 70px;
            --shadow:       0 4px 24px rgba(99,102,241,0.08);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            background: var(--bg-main);
            color: var(--text-main);
            font-family: 'Segoe UI', system-ui, sans-serif;
            overflow-x: hidden;
        }

        /* ============================================
           SIDEBAR
        ============================================ */
        #sidebar {
            width: var(--sidebar-w);
            height: 100vh;
            background: var(--sidebar-bg);
            position: fixed;
            top: 0; left: 0;
            z-index: 1050;
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            box-shadow: 4px 0 24px rgba(99,102,241,0.07);
            transition: transform 0.35s cubic-bezier(.4,0,.2,1),
                        width    0.35s cubic-bezier(.4,0,.2,1);
            overflow: hidden;
            overflow-y: auto;
        }

        /* ── Desktop Mini (collapsed) ── */
        body.sidebar-mini #sidebar          { width: var(--sidebar-mini); }
        body.sidebar-mini .brand-text,
        body.sidebar-mini .admin-badge,
        body.sidebar-mini .nav-label,
        body.sidebar-mini .nav-arrow,
        body.sidebar-mini .nav-section-label,
        body.sidebar-mini .footer-info      { display: none !important; }
        body.sidebar-mini .sidebar-brand    { justify-content: center; padding: 18px 0; }
        body.sidebar-mini .side-nav-link    { justify-content: center; padding: 12px 0; margin: 3px 8px; }
        body.sidebar-mini .nav-icon         { margin: 0; }
        body.sidebar-mini .sidebar-footer   { justify-content: center; }
        body.sidebar-mini #content          { margin-left: var(--sidebar-mini); }

        /* ── Tablet/Mobile: hidden by default ── */
        @media (max-width: 991px) {
            #sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-w) !important;
                box-shadow: none;
            }
            #sidebar.open {
                transform: translateX(0);
                box-shadow: 8px 0 40px rgba(0,0,0,0.12);
            }
            #content { margin-left: 0 !important; }
        }

        /* ============================================
           OVERLAY (mobile/tablet)
        ============================================ */
        #sideOverlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15,23,42,0.35);
            z-index: 1040;
            backdrop-filter: blur(3px);
            -webkit-backdrop-filter: blur(3px);
            animation: overlayIn 0.3s ease;
        }
        @keyframes overlayIn {
            from { opacity: 0; }
            to   { opacity: 1; }
        }

        /* ============================================
           SIDEBAR BRAND
        ============================================ */
        .sidebar-brand {
            padding: 20px 18px;
            display: flex;
            align-items: center;
            gap: 11px;
            border-bottom: 1px solid var(--border);
            flex-shrink: 0;
        }
        .logo-icon {
            width: 40px; height: 40px; min-width: 40px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px; color: #fff;
            box-shadow: 0 4px 14px rgba(99,102,241,0.35);
            animation: logoPulse 3s ease-in-out infinite;
            flex-shrink: 0;
        }
        @keyframes logoPulse {
            0%,100% { box-shadow: 0 4px 14px rgba(99,102,241,0.35); }
            50%      { box-shadow: 0 6px 24px rgba(99,102,241,0.60); }
        }
        .brand-name {
            font-size: 18px; font-weight: 800;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: 1.5px;
            white-space: nowrap;
        }
        .admin-badge {
            font-size: 9px;
            background: var(--accent-light);
            color: var(--accent);
            padding: 2px 8px;
            border-radius: 20px;
            letter-spacing: 1px; font-weight: 700;
            margin-top: 3px; display: inline-block;
            white-space: nowrap;
        }

        /* ============================================
           CONTENT AREA
        ============================================ */
        #content {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            display: flex; flex-direction: column;
            transition: margin-left 0.35s cubic-bezier(.4,0,.2,1);
        }

        /* ============================================
           TOPBAR
        ============================================ */
        .topbar {
            background: var(--topbar-bg);
            padding: 12px 24px;
            border-bottom: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky; top: 0; z-index: 999;
            box-shadow: 0 2px 12px rgba(99,102,241,0.06);
            gap: 12px;
            animation: slideDown 0.4s ease;
        }
        @keyframes slideDown {
            from { transform: translateY(-60px); opacity: 0; }
            to   { transform: translateY(0);     opacity: 1; }
        }

        .page-breadcrumb {
            font-size: 13px;
            color: var(--text-muted);
            white-space: nowrap;
        }
        .page-breadcrumb span {
            color: var(--text-main);
            font-weight: 700;
        }

        .topbar-icon-btn {
            width: 38px; height: 38px; min-width: 38px;
            border-radius: 10px;
            border: 1px solid var(--border);
            background: #f8faff;
            color: var(--text-muted);
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; font-size: 14px;
            transition: all 0.25s ease;
            text-decoration: none;
        }
        .topbar-icon-btn:hover {
            background: var(--accent);
            color: #fff;
            border-color: var(--accent);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(99,102,241,0.3);
        }

        .admin-avatar {
            width: 38px; height: 38px; min-width: 38px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 800; color: #fff;
            cursor: pointer;
            box-shadow: 0 3px 10px rgba(99,102,241,0.3);
            transition: transform 0.2s;
        }
        .admin-avatar:hover { transform: scale(1.1); }

        /* Hide bell on very small screens */
        @media (max-width: 400px) {
            .hide-xs { display: none !important; }
        }

        /* ============================================
           PAGE CONTENT
        ============================================ */
        .page-content {
            padding: 26px;
            flex: 1;
            animation: fadeUp 0.45s ease;
        }
        @keyframes fadeUp {
            from { transform: translateY(18px); opacity: 0; }
            to   { transform: translateY(0);    opacity: 1; }
        }

        @media (max-width: 576px) {
            .page-content { padding: 14px; }
            .topbar       { padding: 10px 14px; }
        }

        /* ============================================
           CUSTOM SCROLLBAR
        ============================================ */
        #sidebar::-webkit-scrollbar { width: 4px; }
        #sidebar::-webkit-scrollbar-thumb {
            background: var(--accent-light);
            border-radius: 4px;
        }
    </style>
</head>
<body>

<!-- OVERLAY -->
<div id="sideOverlay" onclick="closeSidebar()"></div>

<!-- SIDEBAR -->
<div id="sidebar">
    <div class="sidebar-brand">
        <div class="logo-icon">✈</div>
        <div>
            <div class="brand-name brand-text">FLEWLT</div>
            <div class="admin-badge">ADMIN PANEL</div>
        </div>
    </div>
    <?php $this->load->view('admin/common/side_menu'); ?>
</div>

<!-- MAIN -->
<div id="content">

    <!-- TOPBAR -->
    <div class="topbar">
        <div class="d-flex align-items-center gap-2">
            <div class="topbar-icon-btn" id="sidebarToggle" title="Toggle Menu">
                <i class="fa fa-bars"></i>
            </div>
            <div class="page-breadcrumb">
                Admin &rsaquo; <span><?= $page_title ?? 'Dashboard' ?></span>
            </div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <div class="topbar-icon-btn hide-xs" title="Notifications">
                <i class="fa fa-bell"></i>
            </div>
            <div class="admin-avatar" title="Admin">A</div>
            <a href="<?= base_url('admin/logout') ?>" class="topbar-icon-btn" title="Logout">
                <i class="fa fa-sign-out-alt"></i>
            </a>
        </div>
    </div>

    <!-- DYNAMIC VIEW -->
    <div class="page-content">
        <?php $this->load->view($content_view, $data ?? []); ?>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const sidebar    = document.getElementById('sidebar');
    const overlay    = document.getElementById('sideOverlay');
    const body       = document.body;
    const BREAKPOINT = 992;

    const isMobile = () => window.innerWidth < BREAKPOINT;

    function openSidebar() {
        sidebar.classList.add('open');
        overlay.style.display = 'block';
    }
    function closeSidebar() {
        sidebar.classList.remove('open');
        overlay.style.display = 'none';
    }
    function toggleDesktop() {
        body.classList.toggle('sidebar-mini');
        localStorage.setItem('sidebar_mini', body.classList.contains('sidebar-mini') ? '1' : '0');
    }

    // Restore mini state on desktop
    if (!isMobile() && localStorage.getItem('sidebar_mini') === '1') {
        body.classList.add('sidebar-mini');
    }

    document.getElementById('sidebarToggle').addEventListener('click', function () {
        isMobile()
            ? (sidebar.classList.contains('open') ? closeSidebar() : openSidebar())
            : toggleDesktop();
    });

    // Auto close on resize to desktop
    window.addEventListener('resize', function () {
        if (!isMobile()) closeSidebar();
    });

    // Close on Escape
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && isMobile()) closeSidebar();
    });
</script>
</body>
</html>
