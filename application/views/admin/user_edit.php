<style>
    .edit-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid #e8edf5;
        box-shadow: 0 2px 16px rgba(99,102,241,0.06);
        overflow: hidden;
        animation: cardIn 0.5s ease both;
    }
    @keyframes cardIn {
        from { opacity:0; transform:translateY(18px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .edit-card-header {
        padding: 18px 24px;
        background: #f8faff;
        border-bottom: 1px solid #e8edf5;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .edit-card-header h6 { font-weight:800; color:#1e293b; margin:0; font-size:15px; }
    .edit-card-body { padding: 26px; }

    /* Stats row */
    .stat-mini {
        background: #f8faff;
        border: 1px solid #e8edf5;
        border-radius: 12px;
        padding: 14px 18px;
        text-align: center;
        transition: all 0.25s ease;
    }
    .stat-mini:hover {
        transform: translateY(-3px);
        box-shadow: 0 6px 20px rgba(99,102,241,0.1);
    }
    .stat-mini .sm-val  { font-size:22px; font-weight:800; color:#1e293b; }
    .stat-mini .sm-label { font-size:11px; color:#94a3b8; font-weight:600;
                           text-transform:uppercase; letter-spacing:0.5px; margin-top:3px; }

    /* User avatar big */
    .user-avatar-lg {
        width: 72px; height: 72px;
        border-radius: 50%;
        background: linear-gradient(135deg,#6366f1,#8b5cf6);
        display: flex; align-items: center; justify-content: center;
        font-size: 26px; font-weight: 800; color: #fff;
        box-shadow: 0 6px 20px rgba(99,102,241,0.3);
        flex-shrink: 0;
    }

    /* Form */
    .form-label  {
        font-size: 11px; font-weight: 700;
        color: #64748b; text-transform: uppercase;
        letter-spacing: 0.5px; margin-bottom: 6px;
    }
    .form-control, .form-select {
        border: 1px solid #e8edf5;
        border-radius: 10px;
        font-size: 14px; color: #1e293b;
        padding: 10px 14px;
        transition: all 0.2s;
        background: #f8faff;
    }
    .form-control:focus, .form-select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
        background: #fff;
    }

    .btn-save {
        background: linear-gradient(135deg,#6366f1,#8b5cf6);
        color: #fff; border: none; border-radius: 10px;
        padding: 11px 28px; font-weight: 700; font-size: 14px;
        cursor: pointer; transition: all 0.25s;
    }
    .btn-save:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(99,102,241,0.3);
    }
    .btn-cancel {
        background: #f1f5f9; color: #64748b;
        border: 1px solid #e8edf5; border-radius: 10px;
        padding: 11px 24px; font-weight: 600; font-size: 14px;
        cursor: pointer; text-decoration: none;
        transition: all 0.2s;
        display: inline-flex; align-items: center;
    }
    .btn-cancel:hover { background: #e8edf5; color: #1e293b; }

    /* Plan/Role badge preview */
    .badge-preview {
        display: inline-flex; align-items: center; gap: 6px;
        padding: 4px 12px; border-radius: 20px;
        font-size: 12px; font-weight: 700;
    }
    .bp-pro     { background:#fef9c3; color:#ca8a04; }
    .bp-free    { background:#f1f5f9; color:#64748b; }
    .bp-admin   { background:#ede9fe; color:#6366f1; }
    .bp-user    { background:#f1f5f9; color:#64748b; }
    .bp-blocked { background:#fee2e2; color:#dc2626; }
    .bp-active  { background:#dcfce7; color:#16a34a; }
</style>

<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show rounded-3 mb-4">
    <i class="fa fa-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- User Info Header -->
<div class="edit-card mb-4">
    <div class="edit-card-body">
        <div class="d-flex align-items-center gap-4 flex-wrap">
            <div class="user-avatar-lg">
                <?= strtoupper(substr($user['first_name'],0,1)) ?>
            </div>
            <div class="flex-grow-1">
                <h5 class="fw-800 mb-1" style="color:#1e293b;">
                    <?= htmlspecialchars($user['first_name'].' '.$user['last_name']) ?>
                </h5>
                <div class="text-muted mb-2" style="font-size:13px;">
                    @<?= htmlspecialchars($user['username']) ?> &bull; <?= htmlspecialchars($user['email']) ?>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <span class="badge-preview <?= $user['account_type']==='pro' ? 'bp-pro' : 'bp-free' ?>">
                        <i class="fa fa-<?= $user['account_type']==='pro' ? 'star' : 'user' ?>"></i>
                        <?= strtoupper($user['account_type']) ?>
                    </span>
                    <span class="badge-preview <?= $user['role']==='admin' ? 'bp-admin' : 'bp-user' ?>">
                        <i class="fa fa-shield-alt"></i>
                        <?= ucfirst($user['role'] ?? 'user') ?>
                    </span>
                    <span class="badge-preview <?= $user['is_blocked'] ? 'bp-blocked' : 'bp-active' ?>">
                        <i class="fa fa-<?= $user['is_blocked'] ? 'ban' : 'check-circle' ?>"></i>
                        <?= $user['is_blocked'] ? 'Blocked' : 'Active' ?>
                    </span>
                    <span class="badge-preview" style="background:#f0f4ff; color:#6366f1;">
                        <i class="fa fa-calendar"></i>
                        Joined <?= date('d M Y', strtotime($user['created_at'])) ?>
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stats Mini -->
<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="stat-mini">
            <div class="sm-val" style="color:#6366f1;"><?= $user_stats['flights'] ?></div>
            <div class="sm-label">✈ Flights</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-mini">
            <div class="sm-val" style="color:#22c55e;"><?= $user_stats['trips'] ?></div>
            <div class="sm-label">🧳 Trips</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-mini">
            <div class="sm-val" style="color:#f59e0b;"><?= $user_stats['badges'] ?></div>
            <div class="sm-label">🏅 Badges</div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="stat-mini">
            <div class="sm-val" style="color:#0ea5e9;"><?= $user_stats['distance'] ?></div>
            <div class="sm-label">📍 Miles</div>
        </div>
    </div>
</div>

<!-- Edit Form -->
<div class="edit-card">
    <div class="edit-card-header">
        <i class="fa fa-pen text-primary"></i>
        <h6>Edit User Details</h6>
    </div>
    <div class="edit-card-body">
        <form method="post" action="<?= base_url('admin/user_update/'.$user['id']) ?>">
            <div class="row g-4">
                <div class="col-md-6">
                    <label class="form-label">First Name</label>
                    <input type="text" name="first_name" class="form-control"
                           value="<?= htmlspecialchars($user['first_name']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Last Name</label>
                    <input type="text" name="last_name" class="form-control"
                           value="<?= htmlspecialchars($user['last_name']) ?>">
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email Address</label>
                    <input type="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($user['email']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Username</label>
                    <input type="text" class="form-control"
                           value="<?= htmlspecialchars($user['username']) ?>" disabled>
                    <div style="font-size:11px; color:#94a3b8; margin-top:4px;">
                        Username cannot be changed
                    </div>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Account Plan</label>
                    <select name="account_type" class="form-select">
                        <option value="free"  <?= $user['account_type']==='free'  ? 'selected':'' ?>>Free</option>
                        <option value="pro"   <?= $user['account_type']==='pro'   ? 'selected':'' ?>>Pro</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        <option value="user"  <?= ($user['role']??'user')==='user'  ? 'selected':'' ?>>User</option>
                        <option value="admin" <?= ($user['role']??'user')==='admin' ? 'selected':'' ?>>Admin</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label">Theme Preference</label>
                    <input type="text" class="form-control"
                           value="<?= ucfirst($user['theme']) ?>" disabled>
                </div>
                <div class="col-12 d-flex gap-3 pt-2">
                    <button type="submit" class="btn-save">
                        <i class="fa fa-save me-2"></i>Save Changes
                    </button>
                    <a href="<?= base_url('admin/users') ?>" class="btn-cancel">
                        <i class="fa fa-arrow-left me-2"></i>Back
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
