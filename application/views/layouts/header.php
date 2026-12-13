<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Flewlt - <?= isset($page_title) ? $page_title : 'Dashboard' ?></title>

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- DM Sans Font -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600;9..40,700&display=swap" rel="stylesheet">

    <!-- SweetAlert2 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.1/dist/sweetalert2.min.css">

    <!-- Global styles -->
    <link rel="stylesheet" href="<?= base_url() ?>assets/css/main.css?q=1">

</head>

<body>
    <?php
        $current = $this->uri->segment(1);
        $this->db->where('id', $this->session->userdata('user_id'));
        $user = $this->db->get('users')->row();
        $is_pro = ($user && ($user->is_pro == 1 || $user->account_type === 'pro')) ? true : false;

    ?>
    <!-- ═══ HEADER ══════════════════════════════════════════════ -->
    <header class="header">
        <div class="header-inner">

            <!-- Logo -->
            <a href="<?= base_url()?>dashboard" class="logo">
                <img src="<?= base_url() ?>assets/icons/flewlt-logo.png" alt="Flewlt">
            </a>
 
            <!-- Desktop Nav -->
            <?php $current = $this->uri->segment(1); ?>
            <!-- <div class="header-nav-wrap">
                
            </div> -->

            <!-- Right Actions -->
            <div class="header-actions">
                <nav class="desktop-menu">
                    <a href="<?= base_url('dashboard') ?>"
                       class="nav-item <?= $current === 'dashboard' ? 'active' : '' ?>"><?= lang('nav_dashboard') ?></a>
                    <a href="<?= base_url('flights') ?>"
                       class="nav-item <?= $current === 'flights' ? 'active' : '' ?>"><?= lang('nav_flights') ?></a>
                    <a href="<?= base_url('trips') ?>"
                       class="nav-item <?= $current === 'trips' ? 'active' : '' ?>"><?= lang('nav_trips') ?></a>
                    <a href="<?= base_url('badges') ?>"
                       class="nav-item <?= $current === 'badges' ? 'active' : '' ?>"><?= lang('nav_badges') ?></a>
                    <a href="<?= base_url('account') ?>"
                       class="nav-item <?= $current === 'account' ? 'active' : '' ?>"><?= lang('nav_account') ?></a>
                </nav>
                <?php if ($is_pro): ?>
                    <a href="<?= base_url('landing/pro_perks') ?>" class="btn-get-pro">Pro</a>
                <?php else: ?>
                    <a href="#" class="btn-get-pro" id="go-pro-btn">Get Pro</a>
                <?php endif; ?>
                <button class="mobile-menu-toggle" id="mobileMenuToggle">
                    <img src="<?= base_url() ?>assets/icons/menubar-icon.svg" alt="" style="width:24px;height:24px;">
                </button>
            </div>

        </div>
    </header>

    <!-- ═══ MOBILE SIDEBAR ══════════════════════════════════════ -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <div class="mobile-sidebar" id="mobileSidebar">

        <div class="sidebar-header">
            <!-- <a href="<?= base_url() ?>" class="logo">
                <div class="logo-icon"><i class="bi bi-airplane-engines"></i></div>
                <span class="logo-text">FLEWLT</span>
            </a> -->

            <a href="<?= base_url()?>dashboard" class="logo">
                <img src="<?= base_url() ?>assets/icons/flewlt-logo.png" alt="Flewlt">
            </a>
            <button class="sidebar-close" id="sidebarClose">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <div class="sidebar-nav">
            <?php $current = $this->uri->segment(1); ?>
            <a href="<?= base_url('dashboard') ?>"
               class="mobile-nav-item <?= $current==='dashboard'?'active':'' ?>">
                <i class="bi bi-speedometer2"></i> <?= lang('nav_dashboard') ?>
            </a>
            <a href="<?= base_url('flights') ?>"
               class="mobile-nav-item <?= $current==='flights'?'active':'' ?>">
                <i class="bi bi-airplane"></i> <?= lang('nav_flights') ?>
            </a>
            <a href="<?= base_url('trips') ?>"
               class="mobile-nav-item <?= $current==='trips'?'active':'' ?>">
                <i class="bi bi-map"></i> <?= lang('nav_trips') ?>
            </a>
            <a href="<?= base_url('badges') ?>"
               class="mobile-nav-item <?= $current==='badges'?'active':'' ?>">
                <i class="bi bi-patch-check"></i> <?= lang('nav_badges') ?>
            </a>
            <a href="<?= base_url('account') ?>"
               class="mobile-nav-item <?= $current==='account'?'active':'' ?>">
                <i class="bi bi-person"></i> <?= lang('nav_account') ?>
            </a>
        </div>

        <div class="sidebar-footer">
             <?php if ($is_pro): ?>
                <a href="<?= base_url('landing/pro_perks') ?>" class="mobile-get-pro mobile-already-pro">
                    <i class="bi bi-patch-check-fill"></i> Pro Member
                </a>
            <?php else: ?>
                <a href="#" class="mobile-get-pro">Get Pro</a>
            <?php endif; ?>
            <a href="<?= base_url('logout') ?>" class="mobile-logout">
                <i class="bi bi-box-arrow-right"></i> <?= lang('nav_logout') ?>
            </a>
        </div>

    </div>

    <!-- ═══ MAIN CONTENT ════════════════════════════════════════ -->


    <main class="main-content right-bg">