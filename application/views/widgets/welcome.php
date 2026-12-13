<?php

/**
 * Widget: Welcome Banner
 * Key:    welcome
 * Vars:   $total_flights, $countries_visited, $this->session
 */
?>
<style>
    .dashboard-hero {
        position: relative;
        overflow: hidden;
        /* background: linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #7c3aed 100%); */
        border-radius: 2px;
        padding: 30px 34px;
        /* box-shadow: 0 16px 48px rgba(37, 99, 235, .28); */
    }

    .dashboard-hero::before {
        content: '';
        position: absolute;
        top: -70px;
        right: -50px;
        width: 280px;
        height: 280px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .06);
        pointer-events: none;
    }

    .dashboard-hero::after {
        content: '';
        position: absolute;
        bottom: -90px;
        left: 38%;
        width: 220px;
        height: 220px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .04);
        pointer-events: none;
    }

    .hero-inner {
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 18px;
    }

    .hero-title {
        font-family: 'Clash Display', sans-serif;
        font-size: 26px;
        font-weight: 700;
        color: black;
        letter-spacing: -.2px;
        margin-bottom: 6px;
    }

    .hero-subtitle {
        font-size: 14px;
        color: rgb(59, 57, 57);
    }

    .hero-subtitle strong {
        color: white;
        font-weight: 600;
    }

    .hero-actions {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    .btn-hero {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        font-family: 'Manrope', sans-serif;
        font-size: 13px;
        font-weight: 600;
        padding: 10px 18px;
        border-radius: 40px;
        transition: .22s;
        white-space: nowrap;
    }

    .btn-hero-white {
        background: white;
        color: #2563eb;
        box-shadow: 0 4px 16px rgba(0, 0, 0, .14);
    }

    .btn-hero-white:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px rgba(0, 0, 0, .20);
    }

    .btn-hero-ghost {
        background: rgba(255, 255, 255, .14);
        border: 1px solid rgba(255, 255, 255, .28);
        color: white;
        backdrop-filter: blur(8px);
    }

    .btn-hero-ghost:hover {
        background: rgba(255, 255, 255, .24);
    }

    .btn-add-flight {
        display:inline-flex; align-items:center; gap:6px;
        background:var(--grad-sky); color:white;
        font-size:14px; font-weight:600; padding:13px 16px;
        border-radius:8px; border:none; cursor:pointer;
        transition:var(--t-normal); white-space:nowrap;
        width:158px; height:48px; justify-content:center;
        text-decoration:none;
    }
    .btn-add-flight:hover { opacity:.92; transform:translateY(-1px); color:white; }
    .btn-add-flight i { font-size:15px; }

    .btn-add-trip {
        display: inline-flex;
        align-items: center;
        gap: 8px;

        background: transparent; /* default outline */
        color: var(--altitude-blue);

        font-size: 14px;
        font-weight: 600;
        padding: 12px 22px;

        border-radius: 10px;
        border: 2px solid var(--altitude-blue); /* outline */

        cursor: pointer;
        transition: var(--t-normal);
        white-space: nowrap;

        box-shadow: none;
        text-decoration: none;
    }

    .btn-add-trip:hover {
        background: var(--grad-sky); /* filled on hover */
        color: white;
        transform: translateY(-1px);
        box-shadow: 0 6px 20px rgba(0,87,245,.38);
    }

    .btn-add-trip i {
        font-size: 15px;
    }

    .user_details{
        background: linear-gradient(124deg, rgba(0, 113, 206, 0.80) -8.3%, #005AB6 43.6%, #062F87 97.5%);
        background-clip: text;
        color: transparent;
    }
</style>

<div class="dashboard-hero">
    <div class="hero-inner">
        <div>
            <div class="hero-title">
                Hi, <span class="user_details"><?php echo $this->session->userdata('username') ?></span>
            </div>
            <div class="hero-subtitle">
                <!-- <strong><?= $total_flights ?? 0 ?> flights</strong> across
                <strong><?= $countries_visited ?? 0 ?> countries</strong> — keep exploring the skies. -->
                Let's explore your travels.
            </div>
        </div>
        <div class="hero-actions fl-header">
            <a href="<?= base_url('flights/add') ?>" class="btn-add-flight">
                <i class="bi bi-plus-lg"></i> <?= lang('flights_add') ?>
            </a>
           
            <a href="<?= base_url('trips/add') ?>" class="btn-add-trip">
                <!-- <i class="bi bi-plus-lg"></i>  -->
                Add Trip
            </a>
        </div>
    </div>
</div>