<style>
    /* ══ BASE ══ */
    .settings-card {
        background: #fff;
        border: 1.5px solid #e8edf5;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 2px 16px rgba(99,102,241,0.06);
        margin-bottom: 24px;
        animation: cardIn 0.5s ease both;
    }
    @keyframes cardIn {
        from { opacity:0; transform:translateY(16px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .settings-card:nth-child(1) { animation-delay: 0.05s; }
    .settings-card:nth-child(2) { animation-delay: 0.10s; }
    .settings-card:nth-child(3) { animation-delay: 0.15s; }
    .settings-card:nth-child(4) { animation-delay: 0.20s; }

    /* Card Header */
    .sc-header {
        padding: 16px 24px;
        background: linear-gradient(135deg, #f8faff, #f0f4ff);
        border-bottom: 1px solid #e8edf5;
        display: flex;
        align-items: center;
        gap: 12px;
    }
    .sc-header-icon {
        width: 36px; height: 36px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 15px; color: #fff;
        flex-shrink: 0;
        box-shadow: 0 3px 10px rgba(0,0,0,0.12);
    }
    .sc-header-text h6 {
        font-weight: 800; color: #1e293b;
        margin: 0; font-size: 15px;
    }
    .sc-header-text p {
        font-size: 12px; color: #94a3b8; margin: 0;
    }
    .sc-body { padding: 24px; }

    /* Form Elements */
    .form-label {
        font-size: 11px; font-weight: 700;
        color: #64748b; text-transform: uppercase;
        letter-spacing: 0.6px; margin-bottom: 7px;
        display: block;
    }
    .form-control, .form-select {
        border: 1.5px solid #e8edf5;
        border-radius: 10px;
        font-size: 14px; color: #1e293b;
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
    .form-hint {
        font-size: 11px; color: #94a3b8;
        margin-top: 5px; display: block;
    }

    /* Input with icon */
    .input-icon-wrap { position: relative; }
    .input-icon-wrap i {
        position: absolute; left: 13px;
        top: 50%; transform: translateY(-50%);
        color: #94a3b8; font-size: 13px;
        pointer-events: none;
    }
    .input-icon-wrap .form-control { padding-left: 36px; }

    /* Save Button */
    .btn-save {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        color: #fff; border: none; border-radius: 10px;
        padding: 10px 24px; font-weight: 700; font-size: 13px;
        cursor: pointer; transition: all 0.25s;
        display: inline-flex; align-items: center; gap: 8px;
    }
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(99,102,241,0.3);
    }
    .btn-save:active { transform: translateY(0); }

    /* Toggle Switch */
    .toggle-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 14px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .toggle-row:last-child { border-bottom: none; padding-bottom: 0; }
    .toggle-row:first-child { padding-top: 0; }
    .toggle-info h6 {
        font-size: 14px; font-weight: 700;
        color: #1e293b; margin: 0 0 3px;
    }
    .toggle-info p {
        font-size: 12px; color: #94a3b8; margin: 0;
    }
    .toggle-switch {
        position: relative;
        width: 44px; height: 24px; flex-shrink: 0;
    }
    .toggle-switch input { display: none; }
    .toggle-slider {
        position: absolute; inset: 0;
        background: #e2e8f0;
        border-radius: 24px;
        cursor: pointer;
        transition: 0.3s ease;
    }
    .toggle-slider::before {
        content: '';
        position: absolute;
        width: 18px; height: 18px;
        border-radius: 50%;
        background: #fff;
        top: 3px; left: 3px;
        transition: 0.3s ease;
        box-shadow: 0 1px 4px rgba(0,0,0,0.15);
    }
    .toggle-switch input:checked + .toggle-slider {
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
    }
    .toggle-switch input:checked + .toggle-slider::before {
        transform: translateX(20px);
    }

    /* Danger Zone */
    .danger-item {
        display: flex; justify-content: space-between;
        align-items: center; padding: 16px 0;
        border-bottom: 1px solid #f1f5f9;
    }
    .danger-item:last-child { border-bottom: none; padding-bottom: 0; }
    .danger-item:first-child { padding-top: 0; }
    .danger-info h6 {
        font-size: 14px; font-weight: 700;
        color: #1e293b; margin: 0 0 3px;
    }
    .danger-info p { font-size: 12px; color: #94a3b8; margin: 0; }
    .btn-danger-soft {
        background: #fff; color: #dc2626;
        border: 1.5px solid #fecaca;
        border-radius: 9px; padding: 8px 16px;
        font-size: 12px; font-weight: 700;
        cursor: pointer; transition: all 0.2s;
        white-space: nowrap; flex-shrink: 0;
        display: inline-flex; align-items: center; gap: 6px;
    }
    .btn-danger-soft:hover {
        background: #fee2e2;
        border-color: #f87171;
        transform: translateY(-1px);
    }

    /* Info Banner */
    .info-banner {
        background: linear-gradient(135deg, #f0f4ff, #ede9fe);
        border: 1px solid #ddd6fe;
        border-radius: 12px;
        padding: 14px 18px;
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
        animation: cardIn 0.4s ease both;
    }
    .info-banner i { color: #6366f1; font-size: 18px; flex-shrink: 0; }
    .info-banner p { font-size: 13px; color: #4338ca; margin: 0; font-weight: 500; }

    /* Admin profile preview */
    .profile-preview {
        display: flex; align-items: center; gap: 14px;
        padding: 16px;
        background: #f8faff;
        border-radius: 12px;
        border: 1px solid #e8edf5;
        margin-bottom: 22px;
    }
    .profile-avatar {
        width: 52px; height: 52px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1, #8b5cf6);
        display: flex; align-items: center; justify-content: center;
        font-size: 20px; font-weight: 800; color: #fff;
        flex-shrink: 0;
        box-shadow: 0 4px 14px rgba(99,102,241,0.3);
    }
    .profile-info h6 { font-weight: 800; color: #1e293b; margin: 0 0 3px; font-size: 15px; }
    .profile-info p  { font-size: 12px; color: #94a3b8; margin: 0; }

    /* Version badge */
    .version-badge {
        display: inline-flex; align-items: center; gap: 6px;
        background: #f0f4ff; color: #6366f1;
        padding: 4px 12px; border-radius: 20px;
        font-size: 11px; font-weight: 700;
        border: 1px solid #ddd6fe;
    }

    @media (max-width: 576px) {
        .sc-body { padding: 16px; }
        .danger-item { flex-direction: column; align-items: flex-start; gap: 10px; }
        .toggle-row  { gap: 12px; }
    }
</style>

<!-- Flash -->
<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show rounded-3 mb-3 border-0"
     style="background:#dcfce7; color:#15803d; font-weight:600; font-size:13px;">
    <i class="fa fa-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- Info Banner -->
<div class="info-banner">
    <i class="fa fa-info-circle"></i>
    <p>Settings are currently static. Connect these to your database config to make them functional.</p>
</div>

<div class="row g-4">
<div class="col-lg-8">

    <!-- ══ SITE SETTINGS ══ -->
    <div class="settings-card">
        <div class="sc-header">
            <div class="sc-header-icon"
                 style="background: linear-gradient(135deg,#6366f1,#8b5cf6);">
                <i class="fa fa-globe"></i>
            </div>
            <div class="sc-header-text">
                <h6>Site Settings</h6>
                <p>General application configuration</p>
            </div>
        </div>
        <div class="sc-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Site Name</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-tag"></i>
                        <input type="text" class="form-control"
                               value="FLEWLT" placeholder="Your app name">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Site URL</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-link"></i>
                        <input type="text" class="form-control"
                               value="<?= base_url() ?>" readonly
                               style="color:#94a3b8; cursor:not-allowed;">
                    </div>
                    <span class="form-hint">Auto-detected from CodeIgniter config</span>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Admin Email</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-envelope"></i>
                        <input type="email" class="form-control"
                               placeholder="admin@example.com">
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Default Timezone</label>
                    <select class="form-select">
                        <option selected>Asia/Kolkata (IST)</option>
                        <option>UTC</option>
                        <option>America/New_York</option>
                        <option>Europe/London</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Default Units</label>
                    <select class="form-select">
                        <option value="imperial" selected>Imperial (miles)</option>
                        <option value="metric">Metric (km)</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Default Date Format</label>
                    <select class="form-select">
                        <option value="M d, Y" selected>Mar 18, 2026</option>
                        <option value="d/m/Y">18/03/2026</option>
                        <option value="Y-m-d">2026-03-18</option>
                        <option value="d M Y">18 Mar 2026</option>
                    </select>
                </div>
                <div class="col-12 pt-2">
                    <button class="btn-save">
                        <i class="fa fa-save"></i> Save Site Settings
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- ══ FEATURE TOGGLES ══ -->
    <div class="settings-card">
        <div class="sc-header">
            <div class="sc-header-icon"
                 style="background: linear-gradient(135deg,#0ea5e9,#38bdf8);">
                <i class="fa fa-sliders-h"></i>
            </div>
            <div class="sc-header-text">
                <h6>Feature Controls</h6>
                <p>Enable or disable application features</p>
            </div>
        </div>
        <div class="sc-body">

            <div class="toggle-row">
                <div class="toggle-info">
                    <h6>User Registration</h6>
                    <p>Allow new users to sign up</p>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox" checked>
                    <span class="toggle-slider"></span>
                </label>
            </div>

            <div class="toggle-row">
                <div class="toggle-info">
                    <h6>PRO Accounts</h6>
                    <p>Allow users to upgrade to PRO plan</p>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox" checked>
                    <span class="toggle-slider"></span>
                </label>
            </div>

            <div class="toggle-row">
                <div class="toggle-info">
                    <h6>Badge System</h6>
                    <p>Automatically award badges to users</p>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox" checked>
                    <span class="toggle-slider"></span>
                </label>
            </div>

            <div class="toggle-row">
                <div class="toggle-info">
                    <h6>Trip Management</h6>
                    <p>Allow users to create and manage trips</p>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox" checked>
                    <span class="toggle-slider"></span>
                </label>
            </div>

            <div class="toggle-row">
                <div class="toggle-info">
                    <h6>Maintenance Mode</h6>
                    <p>Show maintenance page to all users</p>
                </div>
                <label class="toggle-switch">
                    <input type="checkbox">
                    <span class="toggle-slider"></span>
                </label>
            </div>

        </div>
    </div>

    <!-- ══ DANGER ZONE ══ -->
    <div class="settings-card" style="border-color:#fecaca;">
        <div class="sc-header" style="background: linear-gradient(135deg,#fff5f5,#fee2e2);">
            <div class="sc-header-icon"
                 style="background: linear-gradient(135deg,#ef4444,#dc2626);">
                <i class="fa fa-exclamation-triangle"></i>
            </div>
            <div class="sc-header-text">
                <h6 style="color:#dc2626;">Danger Zone</h6>
                <p>These actions are irreversible — proceed carefully</p>
            </div>
        </div>
        <div class="sc-body">

            <div class="danger-item">
                <div class="danger-info">
                    <h6>Clear All Flights</h6>
                    <p>Permanently delete all flight records from the database</p>
                </div>
                <button class="btn-danger-soft"
                        onclick="return confirm('Delete ALL flights? This cannot be undone!')">
                    <i class="fa fa-trash"></i> Clear Flights
                </button>
            </div>

            <div class="danger-item">
                <div class="danger-info">
                    <h6>Reset Badge Assignments</h6>
                    <p>Remove all earned badges from all users</p>
                </div>
                <button class="btn-danger-soft"
                        onclick="return confirm('Reset all user badges? This cannot be undone!')">
                    <i class="fa fa-undo"></i> Reset Badges
                </button>
            </div>

            <div class="danger-item">
                <div class="danger-info">
                    <h6>Delete All Users</h6>
                    <p>Permanently remove all user accounts except admin</p>
                </div>
                <button class="btn-danger-soft"
                        onclick="return confirm('Delete ALL users? This is permanent!')">
                    <i class="fa fa-user-times"></i> Delete Users
                </button>
            </div>

        </div>
    </div>

</div>

<!-- ══ RIGHT SIDEBAR ══ -->
<div class="col-lg-4">

    <!-- Admin Profile -->
    <div class="settings-card">
        <div class="sc-header">
            <div class="sc-header-icon"
                 style="background: linear-gradient(135deg,#8b5cf6,#a78bfa);">
                <i class="fa fa-user-shield"></i>
            </div>
            <div class="sc-header-text">
                <h6>Admin Profile</h6>
                <p>Your account details</p>
            </div>
        </div>
        <div class="sc-body">
            <div class="profile-preview">
                <div class="profile-avatar">A</div>
                <div class="profile-info">
                    <h6>Admin</h6>
                    <p>Super Administrator</p>
                </div>
            </div>
            <div class="row g-3">
                <div class="col-12">
                    <label class="form-label">Display Name</label>
                    <input type="text" class="form-control" value="Admin">
                </div>
                <div class="col-12">
                    <label class="form-label">New Password</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-lock"></i>
                        <input type="password" class="form-control"
                               placeholder="Leave blank to keep current">
                    </div>
                </div>
                <div class="col-12">
                    <label class="form-label">Confirm Password</label>
                    <div class="input-icon-wrap">
                        <i class="fa fa-lock"></i>
                        <input type="password" class="form-control"
                               placeholder="Repeat new password">
                    </div>
                </div>
                <div class="col-12">
                    <button class="btn-save w-100" style="justify-content:center;">
                        <i class="fa fa-save"></i> Update Profile
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- App Info -->
    <div class="settings-card">
        <div class="sc-header">
            <div class="sc-header-icon"
                 style="background: linear-gradient(135deg,#22c55e,#16a34a);">
                <i class="fa fa-info-circle"></i>
            </div>
            <div class="sc-header-text">
                <h6>System Info</h6>
                <p>Application & server details</p>
            </div>
        </div>
        <div class="sc-body">
            <?php
            $info_rows = [
                ['icon'=>'fa-code-branch',   'label'=>'App Version',    'value'=>'1.0.0'],
                ['icon'=>'fa-php',            'label'=>'PHP Version',    'value'=>phpversion()],
                ['icon'=>'fa-database',       'label'=>'Database',       'value'=>'MySQL / MariaDB'],
                ['icon'=>'fa-layer-group',    'label'=>'Framework',      'value'=>'CodeIgniter 3'],
                ['icon'=>'fa-calendar-check', 'label'=>'Server Date',    'value'=>date('d M Y, H:i')],
            ];
            ?>
            <?php foreach ($info_rows as $row): ?>
            <div style="display:flex; justify-content:space-between; align-items:center;
                        padding:10px 0; border-bottom:1px solid #f1f5f9;">
                <div style="display:flex; align-items:center; gap:8px;
                            font-size:13px; color:#64748b; font-weight:500;">
                    <i class="fa <?= $row['icon'] ?>"
                       style="width:16px; color:#94a3b8; font-size:12px;"></i>
                    <?= $row['label'] ?>
                </div>
                <span style="font-size:12px; font-weight:700; color:#1e293b;">
                    <?= $row['value'] ?>
                </span>
            </div>
            <?php endforeach; ?>
            <div style="padding-top:14px;">
                <span class="version-badge">
                    <i class="fa fa-check-circle"></i> System Healthy
                </span>
            </div>
        </div>
    </div>

</div>
</div>
