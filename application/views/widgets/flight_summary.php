<?php
/**
 * Widget: Flight Summary
 * Key:    flight_summary
 * Test widget to verify the dynamic widget upload system works
 */
?>
<style>
.fs-card {
    background: linear-gradient(135deg, #0a0f1e 0%, #1e2740 100%);
    border-radius: 20px;
    padding: 28px 32px;
    color: white;
    position: relative;
    overflow: hidden;
}
.fs-card::before {
    content: '✈️';
    position: absolute;
    font-size: 120px;
    right: -10px; top: -10px;
    opacity: .07; 
    line-height: 1;
}
.fs-title {
    font-family: 'Clash Display', sans-serif;
    font-size: 13px; font-weight: 700;
    text-transform: uppercase; letter-spacing: 1px;
    color: rgba(255,255,255,.5);
    margin-bottom: 20px;
    display: flex; align-items: center; gap: 8px;
}
.fs-title::before {
    content: '';
    width: 24px; height: 2px;
    background: #4f46e5;
    border-radius: 2px;
}
.fs-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 20px;
    margin-bottom: 24px;
}
.fs-stat { }
.fs-num {
    font-family: 'Clash Display', sans-serif;
    font-size: 32px; font-weight: 700;
    color: white; line-height: 1;
    margin-bottom: 5px;
}
.fs-label {
    font-size: 11px; font-weight: 600;
    color: rgba(255,255,255,.45);
    text-transform: uppercase; letter-spacing: .5px;
}
.fs-divider {
    height: 1px;
    background: rgba(255,255,255,.08);
    margin-bottom: 18px;
}
.fs-footer {
    display: flex; align-items: center;
    justify-content: space-between; flex-wrap: wrap; gap: 10px;
}
.fs-avg {
    font-size: 13px; color: rgba(255,255,255,.6);
}
.fs-avg strong { color: white; font-weight: 700; }
.fs-cta {
    display: inline-flex; align-items: center; gap: 6px;
    background: rgba(79,70,229,.6);
    border: 1px solid rgba(79,70,229,.8);
    color: white; font-size: 12px; font-weight: 700;
    padding: 7px 16px; border-radius: 40px;
    text-decoration: none; transition: .2s;
    backdrop-filter: blur(8px);
}
.fs-cta:hover {
    background: rgba(79,70,229,.9);
    color: white;
    transform: translateY(-1px);
}
@media(max-width:580px) { .fs-grid { grid-template-columns: repeat(2,1fr); } }
</style>

<div class="fs-card"> 
    <div class="fs-title">Flight Summary</div>

    <div class="fs-grid">
        <div class="fs-stat">
            <div class="fs-num"><?= $total_flights ?? 0 ?></div>
            <div class="fs-label">Flights</div>
        </div>
        <div class="fs-stat">
            <div class="fs-num"><?= number_format($total_distance ?? 0) ?></div>
            <div class="fs-label">KM Flown</div>
        </div>
        <div class="fs-stat">
            <div class="fs-num"><?= $countries_visited ?? 0 ?></div>
            <div class="fs-label">Countries</div>
        </div>
        <div class="fs-stat">
            <div class="fs-num"><?= $total_trips ?? 0 ?></div>
            <div class="fs-label">Trips</div>
        </div>
        <div class="fs-stat">
            <div class="fs-num"><?= $total_badges ?? 0 ?></div>
            <div class="fs-label">Badges</div>
        </div>
        <div class="fs-stat">
            <div class="fs-num"><?= $business_class_flights ?? 0 ?></div>
            <div class="fs-label">Business+</div>
        </div>
    </div>

    <div class="fs-divider"></div>

    <div class="fs-footer">
        <div class="fs-avg">
            Avg distance per flight:
            <strong>
                <?= ($total_flights > 0)
                    ? number_format(($total_distance ?? 0) / $total_flights)
                    : 0 ?> km
            </strong>
        </div>
        <a href="<?= base_url('flights/add') ?>" class="fs-cta">
            <i class="bi bi-plus-circle-fill"></i> Log Flight
        </a>
    </div>
</div>
