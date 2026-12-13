<style>
    /* ── TOKENS ─────────────────────────────────────────────────── */
    :root {
        --blue-1:     #2563eb;
        --blue-2:     #1e40af;
        --indigo:     #4f46e5;
        --violet:     #7c3aed;
        --ink:        #0a0f1e;
        --ink-2:      #1e2740;
        --muted:      #64748b;
        --border:     #e4e8f0;
        --bg:         #f4f6fb;
        --card:       #ffffff;
        --red:        #ef4444;
        --green:      #10b981;
        --amber:      #f59e0b;

        --grad-brand: linear-gradient(135deg, #2563eb 0%, #4f46e5 55%, #7c3aed 100%);
        --grad-amber: linear-gradient(135deg, #f59e0b, #d97706);
        --blue-glow:  rgba(37,99,235,.20);
        --shadow-sm:  0 2px 14px rgba(10,15,30,.07);
        --shadow-md:  0 8px 32px rgba(10,15,30,.11);
        --shadow-lg:  0 20px 56px rgba(10,15,30,.14);
        --r-md:       18px;
        --r-lg:       24px;
    }

    body { background: var(--bg); font-family: 'Manrope', sans-serif; }
    a    { text-decoration: none; color: inherit; }

    /* ── HERO ───────────────────────────────────────────────────── */
    .flights-hero {
        position: relative;
        overflow: hidden;
        background: var(--grad-brand);
        border-radius: var(--r-lg);
        padding: 34px 38px;
        margin-bottom: 28px;
        box-shadow: 0 16px 48px rgba(37,99,235,.28);
    }

    .flights-hero::before,
    .flights-hero::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
    }
    .flights-hero::before { top: -60px; right: -50px; width: 260px; height: 260px; background: rgba(255,255,255,.06); }
    .flights-hero::after  { bottom: -80px; left: 35%; width: 200px; height: 200px; background: rgba(255,255,255,.04); }

    .flights-hero-content {
        position: relative;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
    }

    .flights-hero-text h1 {
        font-family: 'Clash Display', sans-serif;
        font-size: clamp(22px, 4vw, 30px);
        font-weight: 700;
        color: white;
        letter-spacing: -.3px;
        margin-bottom: 6px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .flights-hero-text p {
        font-size: 14px;
        color: rgba(255,255,255,.75);
    }

    .flights-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: white;
        color: var(--blue-1);
        font-family: 'Manrope', sans-serif;
        font-size: 13.5px;
        font-weight: 700;
        padding: 11px 22px;
        border-radius: 40px;
        box-shadow: 0 4px 16px rgba(0,0,0,.14);
        transition: .22s ease;
        white-space: nowrap;
    }
    .flights-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 24px rgba(0,0,0,.20); color: var(--blue-1); }

    /* ── TOOLBAR ────────────────────────────────────────────────── */
    .flights-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        margin-bottom: 22px;
    }

    .view-switcher { display: flex; gap: 6px; }

    .view-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 8px 16px;
        border-radius: 40px;
        border: 1.5px solid var(--border);
        background: var(--card);
        font-family: 'Manrope', sans-serif;
        font-size: 13px;
        font-weight: 600;
        color: var(--muted);
        cursor: pointer;
        transition: .2s;
    }
    .view-btn:hover { border-color: var(--blue-1); color: var(--blue-1); }
    .view-btn.active {
        background: var(--grad-brand);
        border-color: transparent;
        color: white;
        box-shadow: 0 3px 12px var(--blue-glow);
    }

    /* ── VIEW TOGGLE ────────────────────────────────────────────── */
    .view-container { display: none; }
    .view-container.active { display: block; }

    /* ── GRID VIEW ──────────────────────────────────────────────── */
    .flights-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 18px;
        margin-bottom: 28px;
    }

    .flight-card {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: var(--r-lg);
        padding: 24px;
        display: flex;
        flex-direction: column;
        position: relative;
        overflow: hidden;
        transition: .25s ease;
    }

    /* top accent bar */
    .flight-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: var(--grad-brand);
    }

    .flight-card:hover {
        transform: translateY(-5px);
        box-shadow: var(--shadow-lg);
    }

    .flight-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 18px;
    }

    .flight-date {
        font-size: 12px;
        font-weight: 600;
        color: var(--muted);
        background: var(--bg);
        padding: 5px 12px;
        border-radius: 20px;
        border: 1px solid var(--border);
    }

    .flight-cabin {
        font-size: 11.5px;
        font-weight: 700;
        padding: 5px 12px;
        border-radius: 20px;
        background: rgba(37,99,235,.10);
        color: var(--blue-1);
        text-transform: capitalize;
    }

    .flight-route {
        font-family: 'Clash Display', sans-serif;
        font-size: 22px;
        font-weight: 700;
        color: var(--ink);
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 18px;
    }
    .flight-route i { color: var(--blue-1); font-size: 16px; }

    .flight-details {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 14px;
        padding: 16px 0;
        border-top: 1px solid var(--border);
        border-bottom: 1px solid var(--border);
        margin-bottom: 18px;
    }

    .flight-detail-item { display: flex; flex-direction: column; gap: 4px; }

    .flight-detail-label {
        font-size: 11px;
        font-weight: 600;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .flight-detail-value {
        font-size: 14px;
        font-weight: 700;
        color: var(--ink-2);
        font-family: 'Clash Display', sans-serif;
    }

    .flight-actions {
        display: flex;
        gap: 8px;
        margin-top: auto;
    }

    .flight-actions a {
        flex: 1;
        padding: 9px 12px;
        border-radius: 12px;
        font-size: 13px;
        font-weight: 600;
        font-family: 'Manrope', sans-serif;
        text-align: center;
        transition: .2s;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 5px;
    }

    .action-btn-primary {
        background: var(--grad-brand);
        color: white;
        box-shadow: 0 4px 14px var(--blue-glow);
    }
    .action-btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px var(--blue-glow); color: white; }

    .action-btn-secondary {
        background: rgba(239,68,68,.08);
        color: var(--red);
        border: 1px solid rgba(239,68,68,.20);
    }
    .action-btn-secondary:hover { background: rgba(239,68,68,.15); color: var(--red); }

    /* ── LIST VIEW ──────────────────────────────────────────────── */
    .flight-list-item {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: var(--r-md);
        padding: 16px 20px;
        margin-bottom: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        transition: .2s;
    }
    .flight-list-item:hover { transform: translateX(4px); box-shadow: var(--shadow-sm); }

    .list-route {
        font-family: 'Clash Display', sans-serif;
        font-size: 16px;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 4px;
    }

    .flight-meta {
        font-size: 12.5px;
        color: var(--muted);
    }

    .list-actions {
        display: flex;
        align-items: center;
        gap: 10px;
        flex-shrink: 0;
    }

    .list-cabin-badge {
        font-size: 11px;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 20px;
        background: rgba(37,99,235,.10);
        color: var(--blue-1);
        text-transform: capitalize;
    }

    .list-icon-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        transition: .2s;
    }
    .list-icon-btn.view { background: rgba(37,99,235,.08); color: var(--blue-1); }
    .list-icon-btn.edit { background: rgba(16,185,129,.08); color: var(--green); }
    .list-icon-btn.view:hover { background: rgba(37,99,235,.16); }
    .list-icon-btn.edit:hover { background: rgba(16,185,129,.16); }

    /* ── TABLE VIEW ─────────────────────────────────────────────── */
    .table-wrapper {
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: var(--r-lg);
        overflow: hidden;
        box-shadow: var(--shadow-sm);
    }

    .flight-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13.5px;
    }

    .flight-table thead {
        background: var(--bg);
    }

    .flight-table th {
        padding: 13px 16px;
        text-align: left;
        font-size: 11px;
        font-weight: 700;
        color: var(--muted);
        text-transform: uppercase;
        letter-spacing: .5px;
        border-bottom: 1px solid var(--border);
    }

    .flight-table td {
        padding: 13px 16px;
        border-bottom: 1px solid #f1f5f9;
        color: var(--ink-2);
        font-weight: 500;
    }

    .flight-table tbody tr:last-child td { border-bottom: none; }

    .flight-table tbody tr:hover { background: rgba(37,99,235,.03); }

    .table-route {
        font-family: 'Clash Display', sans-serif;
        font-weight: 700;
        font-size: 14px;
        color: var(--ink);
    }

    .table-badge {
        font-size: 11px;
        font-weight: 600;
        padding: 3px 10px;
        border-radius: 20px;
        background: rgba(37,99,235,.10);
        color: var(--blue-1);
        text-transform: capitalize;
    }

    .table-actions { display: flex; gap: 8px; }
    .table-icon-btn {
        width: 30px; height: 30px; border-radius: 7px;
        display: flex; align-items: center; justify-content: center;
        font-size: 14px; transition: .2s;
    }
    .table-icon-btn.view { background: rgba(37,99,235,.08); color: var(--blue-1); }
    .table-icon-btn.edit { background: rgba(16,185,129,.08); color: var(--green); }
    .table-icon-btn.view:hover { background: rgba(37,99,235,.18); }
    .table-icon-btn.edit:hover { background: rgba(16,185,129,.18); }

    /* ── EMPTY STATE ────────────────────────────────────────────── */
    .empty-state {
        text-align: center;
        padding: 60px 24px;
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: var(--r-lg);
        box-shadow: var(--shadow-sm);
    }
    .empty-state-icon {
        font-size: 52px;
        color: var(--border);
        margin-bottom: 16px;
    }
    .empty-state-title {
        font-family: 'Clash Display', sans-serif;
        font-size: 22px;
        font-weight: 700;
        color: var(--ink);
        margin-bottom: 8px;
    }
    .empty-state-text {
        font-size: 14px;
        color: var(--muted);
        margin-bottom: 24px;
    }

    /* ── ANIMATIONS ─────────────────────────────────────────────── */
    @keyframes fadeUp {
        from { opacity: 0; transform: translateY(14px); }
        to   { opacity: 1; transform: translateY(0); }
    }
    .anim { animation: fadeUp .4s ease both; }
    .d1 { animation-delay: .04s; } .d2 { animation-delay: .10s; } .d3 { animation-delay: .16s; }

    /* ── RESPONSIVE ─────────────────────────────────────────────── */
    @media (max-width: 768px) {
        .flights-hero { padding: 22px 20px; }
        .flights-grid { grid-template-columns: 1fr; }
        .flight-details { grid-template-columns: 1fr 1fr; }
        .flights-hero-text h1 { font-size: 20px; }
    }
    @media (max-width: 480px) {
        .flight-actions { flex-direction: column; }
        .flights-toolbar { flex-direction: column; align-items: flex-start; }
    }
</style>


<!-- ═══ HERO ═════════════════════════════════════════════════════ -->
<div class="flights-hero anim d1">
    <div class="flights-hero-content">
        <div class="flights-hero-text">
            <h1><i class="bi bi-airplane"></i> My Flights</h1>
            <p>Track all your flights and travel memories in one place</p>
        </div>
        <a href="<?= base_url('flights/add2') ?>" class="flights-btn">
            <i class="bi bi-plus-circle-fill"></i> Add Flight
        </a>
    </div>
</div>


<?php if (count($flights) > 0): ?>

    <!-- ═══ TOOLBAR ══════════════════════════════════════════════ -->
    <div class="flights-toolbar anim d2">
        <div style="font-size:13px; color:var(--muted); font-weight:600;">
            <?= count($flights) ?> flight<?= count($flights) != 1 ? 's' : '' ?> logged
        </div>
        <div class="view-switcher">
            <button class="view-btn active" data-view="grid">
                <i class="bi bi-grid-3x3-gap"></i> Grid
            </button>
            <button class="view-btn" data-view="list">
                <i class="bi bi-list-ul"></i> List
            </button>
            <button class="view-btn" data-view="table">
                <i class="bi bi-table"></i> Table
            </button>
        </div>
    </div>


    <!-- ═══ GRID VIEW ════════════════════════════════════════════ -->
    <div class="view-container grid-view active anim d3">
        <div class="flights-grid">
            <?php foreach ($flights as $flight): ?>
                <div class="flight-card">
                    <div class="flight-card-header">
                        <span class="flight-date">
                            <?= date('M d, Y', strtotime($flight->departure_datetime)) ?>
                        </span>
                        <span class="flight-cabin"><?= ucfirst($flight->cabin_class) ?></span>
                    </div>

                    <div class="flight-route">
                        <?= strtoupper($flight->departure_airport) ?>
                        <i class="bi bi-arrow-right"></i>
                        <?= strtoupper($flight->arrival_airport) ?>
                    </div>

                    <div class="flight-details">
                        <div class="flight-detail-item">
                            <span class="flight-detail-label">Flight</span>
                            <span class="flight-detail-value"><?= $flight->flight_number ?: 'N/A' ?></span>
                        </div>
                        <div class="flight-detail-item">
                            <span class="flight-detail-label">Airline</span>
                            <span class="flight-detail-value"><?= $flight->airline ?: 'Unknown' ?></span>
                        </div>
                        <div class="flight-detail-item">
                            <span class="flight-detail-label">Seat</span>
                            <span class="flight-detail-value"><?= $flight->seat_number ?: 'N/A' ?></span>
                        </div>
                        <div class="flight-detail-item">
                            <span class="flight-detail-label">Distance</span>
                            <span class="flight-detail-value"><?= $flight->distance ?: 'N/A' ?> mi</span>
                        </div>
                    </div>

                    <div class="flight-actions">
                        <a href="<?= base_url('flights/view/' . $flight->id) ?>" class="action-btn-primary">
                            <i class="bi bi-eye"></i> View
                        </a>
                        <a href="<?= base_url('flights/edit/' . $flight->id) ?>" class="action-btn-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <a href="<?= base_url('flights/delete/' . $flight->id) ?>" class="action-btn-secondary">
                            <i class="bi bi-trash"></i>
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>


    <!-- ═══ LIST VIEW ════════════════════════════════════════════ -->
    <div class="view-container list-view">
        <?php foreach ($flights as $flight): ?>
            <div class="flight-list-item">
                <div>
                    <div class="list-route">
                        <?= strtoupper($flight->departure_airport) ?> → <?= strtoupper($flight->arrival_airport) ?>
                    </div>
                    <div class="flight-meta">
                        <?= date('M d, Y', strtotime($flight->departure_datetime)) ?>
                        <?php if ($flight->airline): ?> · <?= $flight->airline ?><?php endif; ?>
                        <?php if ($flight->flight_number): ?> · <?= $flight->flight_number ?><?php endif; ?>
                    </div>
                </div>
                <div class="list-actions">
                    <span class="list-cabin-badge"><?= ucfirst($flight->cabin_class) ?></span>
                    <a href="<?= base_url('flights/view/' . $flight->id) ?>" class="list-icon-btn view" title="View">
                        <i class="bi bi-eye"></i>
                    </a>
                    <a href="<?= base_url('flights/edit/' . $flight->id) ?>" class="list-icon-btn edit" title="Edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>


    <!-- ═══ TABLE VIEW ═══════════════════════════════════════════ -->
    <div class="view-container table-view">
        <div class="table-wrapper">
            <table class="flight-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Route</th>
                        <th>Airline</th>
                        <th>Class</th>
                        <th>Distance</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($flights as $flight): ?>
                        <tr>
                            <td><?= date('M d, Y', strtotime($flight->departure_datetime)) ?></td>
                            <td class="table-route">
                                <?= strtoupper($flight->departure_airport) ?> → <?= strtoupper($flight->arrival_airport) ?>
                            </td>
                            <td><?= $flight->airline ?: '—' ?></td>
                            <td><span class="table-badge"><?= ucfirst($flight->cabin_class) ?></span></td>
                            <td><?= $flight->distance ? $flight->distance . ' mi' : '—' ?></td>
                            <td>
                                <div class="table-actions">
                                    <a href="<?= base_url('flights/view/' . $flight->id) ?>" class="table-icon-btn view" title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?= base_url('flights/edit/' . $flight->id) ?>" class="table-icon-btn edit" title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>


<?php else: ?>

    <!-- ═══ EMPTY STATE ══════════════════════════════════════════ -->
    <div class="empty-state anim d2">
        <div class="empty-state-icon"><i class="bi bi-airplane"></i></div>
        <div class="empty-state-title">No Flights Yet</div>
        <div class="empty-state-text">Start building your aviation logbook — log your first flight!</div>
        <a href="<?= base_url('flights/add') ?>" class="flights-btn" style="display:inline-flex;">
            <i class="bi bi-plus-circle-fill"></i> Add Your First Flight
        </a>
    </div>

<?php endif; ?>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    $(document).ready(function () {
        $('.view-btn').click(function () {
            let view = $(this).data('view');

            $('.view-btn').removeClass('active');
            $(this).addClass('active');

            $('.view-container').removeClass('active');
            $('.' + view + '-view').addClass('active');
        });
    });
</script>