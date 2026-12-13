<style>
    /* ══ ADD FORM ══ */
    .add-card {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 2px 16px rgba(99,102,241,0.06);
        margin-bottom: 28px;
        animation: cardIn 0.4s ease both;
    }
    @keyframes cardIn {
        from { opacity:0; transform:translateY(16px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .card-header-bar {
        padding: 16px 24px;
        background: linear-gradient(135deg, #f8faff, #f0f4ff);
        border-bottom: 1px solid #e8edf5;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .card-header-bar .header-icon {
        width: 34px; height: 34px;
        border-radius: 10px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 14px;
        box-shadow: 0 3px 10px rgba(99,102,241,0.25);
    }
    .card-header-bar h6 {
        font-weight: 800; color: #1e293b;
        margin: 0; font-size: 15px;
    }
    .card-header-bar p {
        font-size: 12px; color: #94a3b8; margin: 0;
    }
    .add-card-body { padding: 24px; }

    .form-label {
        font-size: 11px; font-weight: 700;
        color: #64748b; text-transform: uppercase;
        letter-spacing: 0.6px; margin-bottom: 7px;
        display: block;
    }
    .form-control, .form-select {
        border: 1.5px solid #e8edf5;
        border-radius: 10px;
        font-size: 13px; color: #1e293b;
        padding: 10px 14px;
        background: #f8faff;
        transition: all 0.2s;
        width: 100%;
    }
    .form-control:focus, .form-select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.10);
        background: #fff; outline: none;
    }
    .form-control::placeholder { color: #c4cfe0; }

    .btn-add {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff; border: none; border-radius: 10px;
        padding: 11px 0; font-weight: 700; font-size: 14px;
        cursor: pointer; transition: all 0.25s;
        display: flex; align-items: center;
        justify-content: center; gap: 8px;
        width: 100%;
    }
    .btn-add:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(99,102,241,0.3);
    }
    .btn-add:active { transform: translateY(0); }

    /* ══ SECTION HEADER ══ */
    .section-header {
        display: flex; justify-content: space-between;
        align-items: center; margin-bottom: 20px;
        animation: cardIn 0.4s ease 0.1s both;
    }
    .section-title {
        font-size: 16px; font-weight: 800; color: #1e293b;
        display: flex; align-items: center; gap: 8px;
    }
    .section-title .title-icon {
        width: 32px; height: 32px;
        border-radius: 9px;
        background: linear-gradient(135deg,#f59e0b,#fbbf24);
        display: flex; align-items: center; justify-content: center;
        color: #fff; font-size: 13px;
        box-shadow: 0 3px 10px rgba(245,158,11,0.3);
    }
    .count-pill {
        padding: 5px 14px; border-radius: 20px;
        font-size: 12px; font-weight: 700;
        background: #fff7ed; color: #c2410c;
        border: 1px solid #fed7aa;
    }

    /* ══ BADGE CARDS ══ */
    .badge-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 18px;
    }
    .badge-card {
        background: #fff;
        border: 1.5px solid #e8edf5;
        border-radius: 18px;
        padding: 24px 20px 20px;
        position: relative;
        transition: all 0.3s cubic-bezier(.4,0,.2,1);
        animation: cardIn 0.5s ease both;
        overflow: hidden;
        cursor: default;
    }
    /* Top color bar */
    .badge-card::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: var(--badge-color, #6366f1);
        border-radius: 18px 18px 0 0;
    }
    /* Faint bg circle */
    .badge-card::after {
        content: '';
        position: absolute;
        bottom: -30px; right: -30px;
        width: 100px; height: 100px;
        border-radius: 50%;
        background: var(--badge-color, #6366f1);
        opacity: 0.04;
        transition: transform 0.4s ease;
    }
    .badge-card:hover {
        transform: translateY(-5px);
        border-color: var(--badge-border, #e0e7ff);
        box-shadow: 0 14px 36px rgba(99,102,241,0.10);
    }
    .badge-card:hover::after { transform: scale(2); }

    /* Stagger */
    .badge-card:nth-child(1) { animation-delay:0.05s; }
    .badge-card:nth-child(2) { animation-delay:0.10s; }
    .badge-card:nth-child(3) { animation-delay:0.15s; }
    .badge-card:nth-child(4) { animation-delay:0.20s; }
    .badge-card:nth-child(5) { animation-delay:0.25s; }
    .badge-card:nth-child(6) { animation-delay:0.30s; }

    /* Delete btn */
    .badge-del {
        position: absolute; top: 14px; right: 14px;
        width: 28px; height: 28px; border-radius: 8px;
        border: 1px solid #fee2e2;
        background: #fff; color: #ef4444;
        display: flex; align-items: center; justify-content: center;
        cursor: pointer; font-size: 11px;
        text-decoration: none; transition: all 0.2s;
        opacity: 0; z-index: 2;
    }
    .badge-card:hover .badge-del { opacity: 1; }
    .badge-del:hover { background: #fee2e2; transform: scale(1.1); }

    /* Icon box */
    .badge-icon-box {
        width: 56px; height: 56px;
        border-radius: 16px;
        display: flex; align-items: center; justify-content: center;
        background: var(--badge-bg, #ede9fe);
        margin-bottom: 16px;
        transition: all 0.3s ease;
        position: relative; z-index: 1;
    }
    .badge-icon-box i {
        font-size: 22px;
        color: var(--badge-color, #6366f1);
        transition: transform 0.3s ease;
    }
    .badge-card:hover .badge-icon-box {
        transform: rotate(-6deg) scale(1.08);
        box-shadow: 0 6px 18px color-mix(in srgb, var(--badge-color,#6366f1) 25%, transparent);
    }

    .badge-name {
        font-size: 15px; font-weight: 800;
        color: #1e293b; margin-bottom: 6px;
        position: relative; z-index: 1;
    }
    .badge-desc {
        font-size: 12px; color: #94a3b8;
        line-height: 1.6; margin-bottom: 14px;
        position: relative; z-index: 1;
        min-height: 36px;
    }

    /* Rule chip */
    .rule-chip {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 6px 12px; border-radius: 10px;
        font-size: 11px; font-weight: 700;
        background: var(--badge-bg, #ede9fe);
        color: var(--badge-color, #6366f1);
        border: 1px solid var(--badge-border, #e0e7ff);
        position: relative; z-index: 1;
        white-space: nowrap;
    }

    /* Created date */
    .badge-date {
        font-size: 11px; color: #c4cfe0;
        margin-top: 10px;
        position: relative; z-index: 1;
        display: flex; align-items: center; gap: 5px;
    }

    /* Empty */
    .empty-state {
        grid-column: 1 / -1;
        text-align: center; padding: 60px 20px;
        background: #fff; border-radius: 18px;
        border: 1.5px dashed #e8edf5;
    }
    .empty-icon {
        width: 72px; height: 72px;
        border-radius: 20px;
        background: #f8faff;
        display: flex; align-items: center; justify-content: center;
        margin: 0 auto 16px;
        font-size: 28px; color: #c4cfe0;
    }
    .empty-state h6 { font-weight:800; color:#475569; margin-bottom:6px; }
    .empty-state p  { font-size:13px; color:#94a3b8; margin:0; }

    @media(max-width: 576px) {
        .badge-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
        .add-card-body { padding: 16px; }
    }
    @media(max-width: 380px) {
        .badge-grid { grid-template-columns: 1fr; }
    }
</style>

<?php
$criteria_meta = [
    'flights_count'   => [
        'label'  => 'Flights Count',
        'icon'   => 'fa-plane',
        'color'  => '#6366f1',
        'bg'     => '#ede9fe',
        'border' => '#ddd6fe',
    ],
    'countries_count' => [
        'label'  => 'Countries Visited',
        'icon'   => 'fa-globe',
        'color'  => '#16a34a',
        'bg'     => '#dcfce7',
        'border' => '#bbf7d0',
    ],
    'distance'        => [
        'label'  => 'Distance (miles)',
        'icon'   => 'fa-route',
        'color'  => '#2563eb',
        'bg'     => '#dbeafe',
        'border' => '#bfdbfe',
    ],
    'class'           => [
        'label'  => 'Cabin Class',
        'icon'   => 'fa-star',
        'color'  => '#ca8a04',
        'bg'     => '#fef9c3',
        'border' => '#fde68a',
    ],
    'overnight'       => [
        'label'  => 'Overnight Flights',
        'icon'   => 'fa-moon',
        'color'  => '#db2777',
        'bg'     => '#fce7f3',
        'border' => '#fbcfe8',
    ],
];
?>

<!-- Flash -->
<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show rounded-3 mb-3 border-0"
     style="background:#dcfce7; color:#15803d; font-weight:600;">
    <i class="fa fa-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- ══════════════════════════════
     ADD BADGE FORM
══════════════════════════════ -->
<div class="add-card">
    <div class="card-header-bar">
        <div class="header-icon">
            <i class="fa fa-plus"></i>
        </div>
        <div>
            <h6>Add New Badge</h6>
            <p>Define a new achievement badge with criteria</p>
        </div>
    </div>
    <div class="add-card-body">
        <form method="post" action="<?= base_url('admin/badge_add') ?>">
            <div class="row g-3">

                <div class="col-lg-3 col-md-6">
                    <label class="form-label">Badge Name</label>
                    <input type="text" name="name" class="form-control"
                           placeholder="e.g. Sky Legend" required>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label">Icon Class</label>
                    <div style="position:relative;">
                        <input type="text" name="icon" class="form-control"
                               placeholder="e.g. fa-trophy"
                               style="padding-left:36px;">
                        <i class="fa fa-icons"
                           style="position:absolute;left:12px;top:50%;transform:translateY(-50%);
                                  color:#94a3b8;font-size:13px;pointer-events:none;"></i>
                    </div>
                    <div style="font-size:10px;color:#94a3b8;margin-top:4px;">
                        FontAwesome class
                    </div>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label">Criteria Type</label>
                    <select name="criteria_type" class="form-select">
                        <option value="flights_count">Flights Count</option>
                        <option value="countries_count">Countries Visited</option>
                        <option value="distance">Distance (miles)</option>
                        <option value="class">Cabin Class</option>
                        <option value="overnight">Overnight Flights</option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label">Criteria Value</label>
                    <input type="number" name="criteria_value" class="form-control"
                           placeholder="e.g. 100" min="1" required>
                </div>

                <div class="col-lg-3 col-md-12 d-flex align-items-end">
                    <button type="submit" class="btn-add">
                        <i class="fa fa-plus"></i> Add Badge
                    </button>
                </div>

                <div class="col-12">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control"
                           placeholder="e.g. Awarded for completing 100 flights worldwide">
                </div>

            </div>
        </form>
    </div>
</div>

<!-- ══════════════════════════════
     BADGES LIST
══════════════════════════════ -->
<div class="section-header">
    <div class="section-title">
        <div class="title-icon">
            <i class="fa fa-medal"></i>
        </div>
        All Badges
    </div>
    <span class="count-pill"><?= count($badges) ?> Total</span>
</div>

<div class="badge-grid">
<?php if (empty($badges)): ?>
    <div class="empty-state">
        <div class="empty-icon"><i class="fa fa-medal"></i></div>
        <h6>No Badges Yet</h6>
        <p>Add your first badge using the form above</p>
    </div>

<?php else: ?>
<?php foreach ($badges as $b):
    $ctype = $b['criteria_type'] ?? 'flights_count';
    $meta  = $criteria_meta[$ctype] ?? $criteria_meta['flights_count'];
    $fa_icon = !empty($b['icon']) ? $b['icon'] : $meta['icon'];
?>
    <div class="badge-card"
         style="--badge-color:<?= $meta['color'] ?>;
                --badge-bg:<?= $meta['bg'] ?>;
                --badge-border:<?= $meta['border'] ?>;">

        <!-- Delete -->
        <a href="<?= base_url('admin/badge_delete/'.$b['id']) ?>"
           class="badge-del" title="Delete Badge"
           onclick="return confirm('Delete \'<?= htmlspecialchars(addslashes($b['name'])) ?>\' badge? This will also remove it from all users.')">
            <i class="fa fa-trash"></i>
        </a>

        <!-- Icon Box -->
        <div class="badge-icon-box">
            <i class="fa <?= htmlspecialchars($fa_icon) ?>"></i>
        </div>

        <!-- Content -->
        <div class="badge-name"><?= htmlspecialchars($b['name']) ?></div>

        <div class="badge-desc">
            <?= $b['description'] ? htmlspecialchars($b['description']) : '<span style="color:#dde1ea;">No description added</span>' ?>
        </div>

        <!-- Rule -->
        <span class="rule-chip">
            <i class="fa <?= $meta['icon'] ?>"></i>
            <?= $meta['label'] ?> &ge; <?= number_format($b['criteria_value']) ?>
        </span>

        <!-- Date -->
        <div class="badge-date">
            <i class="fa fa-clock" style="font-size:10px;"></i>
            <?= date('d M Y', strtotime($b['created_at'])) ?>
        </div>

    </div>
<?php endforeach; ?>
<?php endif; ?>
</div>
