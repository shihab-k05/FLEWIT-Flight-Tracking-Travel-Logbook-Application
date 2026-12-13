<style>
    @keyframes cardIn {
        from {
            opacity: 0;
            transform: translateY(16px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* ── UPLOAD CARD ── */
    .upload-card {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 2px 16px rgba(99, 102, 241, 0.06);
        margin-bottom: 28px;
        animation: cardIn .4s ease both;
    }

    .upload-card-header {
        padding: 16px 24px;
        background: linear-gradient(135deg, #f8faff, #f0f4ff);
        border-bottom: 1px solid #e8edf5;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .upload-card-header .hicon {
        width: 34px;
        height: 34px;
        border-radius: 10px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 14px;
        box-shadow: 0 3px 10px rgba(99, 102, 241, 0.25);
    }

    .upload-card-header h6 {
        font-weight: 800;
        color: #1e293b;
        margin: 0;
        font-size: 15px;
    }

    .upload-card-header p {
        font-size: 12px;
        color: #94a3b8;
        margin: 0;
    }

    .upload-card-body {
        padding: 24px;
    }

    /* ── FORM ELEMENTS ── */
    .form-label {
        font-size: 11px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .6px;
        margin-bottom: 7px;
        display: block;
    }

    .form-control,
    .form-select {
        border: 1.5px solid #e8edf5;
        border-radius: 10px;
        font-size: 13.5px;
        color: #1e293b;
        padding: 10px 14px;
        background: #f8faff;
        transition: all .2s;
        width: 100%;
        outline: none;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, .10);
        background: #fff;
    }

    .form-control::placeholder {
        color: #c4cfe0;
    }

    .form-hint {
        font-size: 11px;
        color: #94a3b8;
        margin-top: 5px;
        display: block;
    }

    /* ── UPLOAD ZONE ── */
    .upload-zone {
        border: 2px dashed #c4b5fd;
        border-radius: 14px;
        padding: 28px 20px;
        text-align: center;
        cursor: pointer;
        transition: .22s;
        position: relative;
        background: #faf9ff;
    }

    .upload-zone:hover {
        border-color: #6366f1;
        background: #f0edff;
    }

    .upload-zone input[type="file"] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        width: 100%;
        height: 100%;
    }

    .upload-zone i {
        font-size: 30px;
        color: #a78bfa;
        margin-bottom: 8px;
        display: block;
    }

    .upload-zone .uz-title {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 4px;
    }

    .upload-zone .uz-sub {
        font-size: 12px;
        color: #94a3b8;
    }

    .upload-zone .uz-selected {
        font-size: 13px;
        font-weight: 700;
        color: #6366f1;
        margin-top: 8px;
        display: none;
    }

    .btn-upload {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 11px 0;
        font-weight: 700;
        font-size: 14px;
        cursor: pointer;
        transition: .25s;
        width: 30%;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .btn-upload:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 22px rgba(99, 102, 241, .3);
    }

    .btn-upload:disabled {
        opacity: .6;
        cursor: not-allowed;
        transform: none;
    }

    /* ── SECURITY RULES BOX ── */
    .rules-box {
        background: #f8faff;
        border: 1px solid #e8edf5;
        border-radius: 12px;
        padding: 14px 16px;
        margin-top: 16px;
    }

    .rules-box h6 {
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        margin: 0 0 8px;
    }

    .rules-box ul {
        margin: 0;
        padding-left: 16px;
    }

    .rules-box li {
        font-size: 11.5px;
        color: #64748b;
        margin-bottom: 4px;
        line-height: 1.5;
    }

    /* ── SECTION HEADER ── */
    .section-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        animation: cardIn .4s ease .1s both;
    }

    .section-title {
        font-size: 16px;
        font-weight: 800;
        color: #1e293b;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .section-title .ticon {
        width: 32px;
        height: 32px;
        border-radius: 9px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 13px;
        box-shadow: 0 3px 10px rgba(99, 102, 241, .3);
    }

    .count-pill {
        padding: 5px 14px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
        background: #ede9fe;
        color: #6366f1;
        border: 1px solid #ddd6fe;
    }

    /* ── WIDGET CARDS ── */
    .widget-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
        gap: 18px;
    }

    .widget-card {
        background: #fff;
        border: 1.5px solid #e8edf5;
        border-radius: 18px;
        padding: 22px 20px 18px;
        position: relative;
        transition: .3s cubic-bezier(.4, 0, .2, 1);
        animation: cardIn .5s ease both;
        overflow: hidden;
    }

    /* Top accent */
    .widget-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        border-radius: 18px 18px 0 0;
    }

    .widget-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 36px rgba(99, 102, 241, .10);
    }

    .widget-icon-box {
        width: 50px;
        height: 50px;
        border-radius: 14px;
        background: #ede9fe;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #6366f1;
        margin-bottom: 14px;
        transition: .3s;
    }

    .widget-card:hover .widget-icon-box {
        transform: rotate(-6deg) scale(1.08);
    }

    .widget-name {
        font-size: 15px;
        font-weight: 800;
        color: #1e293b;
        margin-bottom: 5px;
    }

    .widget-desc {
        font-size: 12px;
        color: #94a3b8;
        line-height: 1.6;
        margin-bottom: 12px;
        min-height: 36px;
    }

    .widget-key {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 700;
        font-family: monospace;
        background: #f1f5f9;
        color: #475569;
        border: 1px solid #e8edf5;
    }

    .widget-file {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 10px;
        border-radius: 8px;
        font-size: 11px;
        font-weight: 600;
        font-family: monospace;
        background: #f0fdf4;
        color: #16a34a;
        border: 1px solid #bbf7d0;
        margin-left: 6px;
    }

    .widget-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 12px;
    }

    /* System badge */
    .system-badge {
        font-size: 10px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 20px;
        background: #ede9fe;
        color: #6366f1;
    }

    .custom-badge {
        font-size: 10px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 20px;
        background: #fef9c3;
        color: #ca8a04;
    }

    /* Status toggle */
    .status-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding-top: 12px;
        border-top: 1px solid #f1f5f9;
        margin-top: 4px;
    }

    .status-label {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
    }

    .toggle-switch {
        position: relative;
        width: 40px;
        height: 22px;
    }

    .toggle-switch input {
        display: none;
    }

    .toggle-slider {
        position: absolute;
        inset: 0;
        background: #e2e8f0;
        border-radius: 22px;
        cursor: pointer;
        transition: .3s;
    }

    .toggle-slider::before {
        content: '';
        position: absolute;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        background: #fff;
        top: 3px;
        left: 3px;
        transition: .3s;
        box-shadow: 0 1px 4px rgba(0, 0, 0, .15);
    }

    .toggle-switch input:checked+.toggle-slider {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
    }

    .toggle-switch input:checked+.toggle-slider::before {
        transform: translateX(18px);
    }

    /* Delete btn */
    .widget-del {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 28px;
        height: 28px;
        border-radius: 8px;
        border: 1px solid #fee2e2;
        background: #fff;
        color: #ef4444;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        font-size: 11px;
        text-decoration: none;
        transition: .2s;
        opacity: 0;
    }

    .widget-card:hover .widget-del {
        opacity: 1;
    }

    .widget-del:hover {
        background: #fee2e2;
        transform: scale(1.1);
    }

    .widget-card.is-system .widget-del {
        display: none !important;
    }

    /* Empty */
    .empty-state {
        grid-column: 1/-1;
        text-align: center;
        padding: 60px 20px;
        background: #fff;
        border-radius: 18px;
        border: 1.5px dashed #e8edf5;
    }

    .empty-icon {
        width: 72px;
        height: 72px;
        border-radius: 20px;
        background: #f8faff;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 16px;
        font-size: 28px;
        color: #c4cfe0;
    }

    .empty-state h6 {
        font-weight: 800;
        color: #475569;
        margin-bottom: 6px;
    }

    .empty-state p {
        font-size: 13px;
        color: #94a3b8;
        margin: 0;
    }

    @media(max-width:576px) {
        .widget-grid {
            grid-template-columns: 1fr;
        }

        .upload-card-body {
            padding: 16px;
        }
    }
</style>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-3 border-0"
        style="background:#dcfce7;color:#15803d;font-weight:600;">
        <i class="fa fa-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3 border-0"
        style="background:#fee2e2;color:#991b1b;font-weight:600;">
        <i class="fa fa-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>


<!-- ══════════════════════════════
     UPLOAD NEW WIDGET
══════════════════════════════ -->
<div class="upload-card">
    <div class="upload-card-header">
        <div class="hicon"><i class="fa fa-upload"></i></div>
        <div>
            <h6>Upload New Widget</h6>
            <p>Upload a PHP widget file to add it to the dashboard</p>
        </div>
    </div>
    <div class="upload-card-body">
        <form method="post" action="<?= base_url('admin/widget_upload') ?>"
            enctype="multipart/form-data" id="uploadForm">
            <div class="row g-3">
                <div class="col-lg-3 col-md-6">
                    <label class="form-label">Widget Name <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="name" class="form-control"
                        placeholder="e.g. Top Airports" required>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label">Widget Key <span style="color:#ef4444;">*</span></label>
                    <input type="text" name="widget_key" class="form-control"
                        placeholder="e.g. top_airports"
                        pattern="[a-z0-9_]+" required>
                    <span class="form-hint">lowercase, underscores only</span>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label">Icon Class</label>
                    <input type="text" name="icon" class="form-control"
                        placeholder="bi-graph-up" value="bi-grid-fill">
                    <span class="form-hint">Bootstrap Icons class</span>
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label">Description</label>
                    <input type="text" name="description" class="form-control"
                        placeholder="What this widget shows">
                </div>


                <div class="col-12">
                    <label class="form-label">Widget PHP File <span style="color:#ef4444;">*</span></label>
                    <div class="upload-zone" id="uploadZone">
                        <input type="file" name="widget_file" id="widgetFileInput"
                            accept=".php" required>
                        <i class="fa fa-file-code"></i>
                        <div class="uz-title">Choose or drag a .php file</div>
                        <div class="uz-sub">Only .php files · Max 512KB</div>
                        <div class="uz-selected" id="selectedFileName"></div>
                    </div>
                </div>

                <div class="col-lg-12 col-md-6">
                    <label class="form-label">Widget setting options</label>
                    <div class="form-check" style="margin-bottom:4px;">
                        <input class="form-check-input" type="checkbox" id="settingsDataOption" name="settings_data_option" checked>
                        <label class="form-check-label" for="settingsDataOption">Data Option (all / last_7 / last_30 / date)</label>
                    </div>
                    <div class="form-check" style="margin-bottom:4px;">
                        <input class="form-check-input" type="checkbox" id="settingsDateRange" name="settings_date_range" checked>
                        <label class="form-check-label" for="settingsDateRange">Date Range (from / to)</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="settingsChartType" name="settings_chart_type" checked>
                        <label class="form-check-label" for="settingsChartType">Chart Type (list / chart)</label>
                    </div>
                </div>

                <div class="col-lg-12 col-md-12">
                    <button type="submit" class="btn-upload float-end" id="uploadBtn">
                        <i class="fa fa-upload"></i> Upload Widget
                    </button>
                </div>
            </div>
        </form>

        <!-- Security Rules -->
        <div class="rules-box">
            <h6><i class="fa fa-shield-alt me-1" style="color:#6366f1;"></i> Widget File Rules</h6>
            <ul>
                <li>Only <code>.php</code> files are accepted</li>
                <li>File must start with <code>&lt;?php</code> or contain valid PHP/HTML</li>
                <li>Available variables: <code>$total_flights</code>, <code>$total_distance</code>, <code>$countries_visited</code>, <code>$top_airlines</code>, <code>$class_breakdown</code>, <code>$recent_flights</code>, <code>$earned_badges</code>, <code>$total_trips</code>, <code>$total_badges</code>, <code>$flight_coords</code></li>
                <li>Functions like <code>exec()</code>, <code>shell_exec()</code>, <code>system()</code> are blocked for security</li>
                <li>Max file size: 512KB</li>
            </ul>
        </div>
    </div>
</div>


<!-- ══════════════════════════════
     WIDGETS LIST
══════════════════════════════ -->
<div class="section-header">
    <div class="section-title">
        <div class="ticon"><i class="fa fa-th-large"></i></div>
        All Widgets
    </div>
    <span class="count-pill"><?= count($widgets) ?> Total</span>
</div>

<div class="widget-grid">
    <?php if (empty($widgets)): ?>
        <div class="empty-state">
            <div class="empty-icon"><i class="fa fa-th-large"></i></div>
            <h6>No Widgets Yet</h6>
            <p>Upload your first widget using the form above</p>
        </div>
    <?php else: ?>
        <?php foreach ($widgets as $i => $w): ?>
            <div class="widget-card <?= $w['is_system'] ? 'is-system' : '' ?>"
                style="animation-delay:<?= $i * 0.05 ?>s;">

                <!-- Delete btn (custom only) -->
                <?php if (!$w['is_system']): ?>
                    <a href="<?= base_url('admin/widget_delete/' . $w['id']) ?>"
                        class="widget-del" title="Delete Widget"
                        onclick="return confirm('Delete \'<?= htmlspecialchars($w['name']) ?>\' widget? Users who have it active will lose it.')">
                        <i class="fa fa-trash"></i>
                    </a>
                <?php endif; ?>

                <!-- Icon -->
                <div class="widget-icon-box">
                    <i class="bi <?= htmlspecialchars($w['icon'] ?? 'bi-grid-fill') ?>"></i>
                </div>

                <!-- Name -->
                <div class="widget-name"><?= htmlspecialchars($w['name']) ?></div>
                <div class="widget-desc">
                    <?= $w['description'] ? htmlspecialchars($w['description']) : '<span style="color:#dde1ea;">No description</span>' ?>
                </div>

                <!-- Meta chips -->
                <div class="widget-meta">
                    <span class="widget-key"><i class="fa fa-key" style="font-size:9px;"></i><?= htmlspecialchars($w['widget_key']) ?></span>
                    <span class="widget-file"><i class="fa fa-file-code" style="font-size:9px;"></i><?= htmlspecialchars($w['file_name']) ?></span>
                    <?php if (!empty($w['settings_schema'])): ?>
                        <?php $schema = json_decode($w['settings_schema'], true) ?: []; ?>
                        <span class="widget-settings"><i class="fa fa-cog" style="font-size:9px;"></i>
                            <?= implode(', ', array_filter([
                                isset($schema['data_option']) && $schema['data_option'] ? 'data_option' : null,
                                isset($schema['date_range']) && $schema['date_range'] ? 'date_range' : null,
                                isset($schema['chart_type']) && $schema['chart_type'] ? 'chart_type' : null,
                            ])) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <!-- System / Custom badge -->
                <div style="margin-bottom:8px;">
                    <?php if ($w['is_system']): ?>
                        <span class="system-badge"><i class="fa fa-lock" style="font-size:9px;"></i> Built-in</span>
                    <?php else: ?>
                        <span class="custom-badge"><i class="fa fa-upload" style="font-size:9px;"></i> Custom</span>
                    <?php endif; ?>
                </div>

                <!-- Active toggle -->
                <div class="status-row">
                    <span class="status-label">
                        <?= $w['is_active'] ? '● Active' : '○ Disabled' ?>
                    </span>
                    <label class="toggle-switch" title="Toggle global availability">
                        <input type="checkbox"
                            <?= $w['is_active'] ? 'checked' : '' ?>
                            onchange="toggleWidgetStatus(<?= $w['id'] ?>, this.checked)">
                        <span class="toggle-slider"></span>
                    </label>
                </div>

            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>


<script>
    // Show selected filename
    document.getElementById('widgetFileInput').addEventListener('change', function() {
        const el = document.getElementById('selectedFileName');
        if (this.files.length > 0) {
            el.textContent = '✓ Selected: ' + this.files[0].name;
            el.style.display = 'block';
            document.getElementById('uploadZone').style.borderColor = '#6366f1';
        }
    });

    // Upload form loading state
    document.getElementById('uploadForm').addEventListener('submit', function() {
        const btn = document.getElementById('uploadBtn');
        btn.disabled = true;
        btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Uploading...';
    });

    // Toggle widget active status via AJAX
    function toggleWidgetStatus(id, active) {
        fetch('<?= base_url('admin/widget_toggle') ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'id=' + id + '&active=' + (active ? 1 : 0)
            })
            .then(r => r.json())
            .then(res => {
                if (res.status !== 'success') {
                    alert('Failed to update widget status.');
                    location.reload();
                }
            })
            .catch(() => {
                alert('Network error.');
                location.reload();
            });
    }
</script>