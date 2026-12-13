<style>
    .page-card {
        background: #fff;
        border-radius: 18px;
        border: 1px solid #e8edf5;
        overflow: hidden;
        box-shadow: 0 2px 16px rgba(99,102,241,0.06);
        animation: cardIn 0.5s ease both;
    }
    @keyframes cardIn {
        from { opacity:0; transform:translateY(18px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .page-card-header {
        padding: 16px 22px;
        background: #f8faff;
        border-bottom: 1px solid #e8edf5;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
    }
    .page-card-header h6 {
        font-weight: 800; color: #1e293b;
        margin: 0; font-size: 15px;
    }

    /* Search Box */
    .search-form {
        display: flex;
        align-items: center;
        gap: 8px;
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 10px;
        padding: 7px 14px;
        transition: all 0.2s;
    }
    .search-form:focus-within {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.08);
    }
    .search-form input {
        border: none; outline: none;
        font-size: 13px; color: #1e293b;
        background: transparent;
        width: 200px;
    }
    .search-form i { color: #94a3b8; font-size: 13px; }
    .btn-search {
        background: #6366f1; color: #fff;
        border: none; border-radius: 7px;
        padding: 4px 12px; font-size: 12px;
        font-weight: 700; cursor: pointer;
        transition: 0.2s;
    }
    .btn-search:hover { background: #4f46e5; }

    /* Total chip */
    .total-chip {
        background: #ede9fe; color: #6366f1;
        padding: 4px 12px; border-radius: 20px;
        font-size: 12px; font-weight: 700;
    }

    /* Table */
    .admin-table thead th {
        background: #f8faff;
        color: #94a3b8;
        font-size: 11px;
        letter-spacing: 1px;
        text-transform: uppercase;
        font-weight: 700;
        padding: 13px 16px;
        border-bottom: 1px solid #e8edf5;
        border-top: none;
        white-space: nowrap;
    }
    .admin-table tbody td {
        padding: 12px 16px;
        font-size: 13px;
        color: #334155;
        border-color: #f1f5f9;
        vertical-align: middle;
    }
    .admin-table tbody tr { transition: background 0.2s; }
    .admin-table tbody tr:hover { background: #f8faff; }

    /* User Cell */
    .user-cell { display: flex; align-items: center; gap: 10px; }
    .u-avatar {
        width: 36px; height: 36px;
        border-radius: 50%;
        display: flex; align-items: center; justify-content: center;
        font-size: 13px; font-weight: 800; color: #fff;
        flex-shrink: 0;
    }
    .u-name  { font-weight: 700; color: #1e293b; font-size: 13px; line-height: 1.3; }
    .u-email { font-size: 11px; color: #94a3b8; }
    .u-username { font-size: 11px; color: #6366f1; font-weight: 600; }

    /* Badges */
    .pill {
        padding: 4px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }
    .pill-admin   { background: #ede9fe; color: #6366f1; }
    .pill-user    { background: #f1f5f9; color: #64748b; }
    .pill-pro     { background: #fef9c3; color: #ca8a04; }
    .pill-free    { background: #f1f5f9; color: #94a3b8; }
    .pill-active  { background: #dcfce7; color: #16a34a; }
    .pill-blocked { background: #fee2e2; color: #dc2626; }

    /* Action Buttons */
    .act-btn {
        width: 30px; height: 30px;
        border-radius: 8px;
        border: 1px solid #e8edf5;
        background: #f8faff;
        color: #64748b;
        display: inline-flex;
        align-items: center; justify-content: center;
        font-size: 12px; text-decoration: none;
        transition: all 0.2s; cursor: pointer;
    }
    .act-btn:hover         { transform: translateY(-2px); }
    .act-btn.btn-edit:hover  { background: #ede9fe; color: #6366f1; border-color: #c4b5fd; }
    .act-btn.btn-block:hover { background: #fef9c3; color: #ca8a04; border-color: #fde68a; }
    .act-btn.btn-pro:hover   { background: #dcfce7; color: #16a34a; border-color: #bbf7d0; }
    .act-btn.btn-del:hover   { background: #fee2e2; color: #dc2626; border-color: #fecaca; }

    /* Theme chip */
    .theme-chip {
        font-size: 11px; color: #94a3b8;
        display: inline-flex; align-items: center; gap: 4px;
    }

    @media (max-width: 768px) {
        .page-card { overflow-x: auto; }
        .admin-table { min-width: 750px; }
        .search-form input { width: 140px; }
    }
</style>

<!-- Flash Messages -->
<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show rounded-3 mb-3" role="alert">
    <i class="fa fa-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3" role="alert">
    <i class="fa fa-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="page-card">

    <!-- Header -->
    <div class="page-card-header">
        <div class="d-flex align-items-center gap-3">
            <h6><i class="fa fa-users me-2 text-primary"></i>User Management</h6>
            <span class="total-chip"><?= count($users) ?> Users</span>
        </div>
        <form method="get" action="<?= base_url('admin/users') ?>">
            <div class="search-form">
                <i class="fa fa-search"></i>
                <input type="text" name="search"
                       placeholder="Search name, email, username..."
                       value="<?= htmlspecialchars($this->input->get('search') ?? '') ?>">
                <button type="submit" class="btn-search">Go</button>
                <?php if ($this->input->get('search')): ?>
                <a href="<?= base_url('admin/users') ?>"
                   style="color:#94a3b8;font-size:13px;text-decoration:none;" title="Clear">
                    <i class="fa fa-times"></i>
                </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Table -->
    <table class="table table-borderless admin-table mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Role</th>
                <th>Plan</th>
                <th>Status</th>
                <th>Theme</th>
                <th>Joined</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>

        <?php if (empty($users)): ?>
            <tr>
                <td colspan="8" class="text-center py-5">
                    <div style="color:#94a3b8;">
                        <i class="fa fa-users fa-2x mb-2 d-block"></i>
                        No users found.
                        <?php if ($this->input->get('search')): ?>
                            <br>
                            <a href="<?= base_url('admin/users') ?>"
                               style="color:#6366f1;font-size:13px;">Clear search</a>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>

        <?php else: ?>
        <?php
        // Avatar gradient colors cycle
        $colors = [
            'linear-gradient(135deg,#6366f1,#8b5cf6)',
            'linear-gradient(135deg,#0ea5e9,#38bdf8)',
            'linear-gradient(135deg,#22c55e,#16a34a)',
            'linear-gradient(135deg,#f97316,#fb923c)',
            'linear-gradient(135deg,#ec4899,#db2777)',
        ];
        ?>
        <?php foreach ($users as $i => $u): ?>
            <tr>
                <td style="font-size:12px; color:#94a3b8; font-weight:600;">
                    <?= $i + 1 ?>
                </td>

                <!-- User Info -->
                <td>
                    <div class="user-cell">
                        <div class="u-avatar"
                             style="background:<?= $colors[$i % count($colors)] ?>">
                            <?= strtoupper(substr($u['first_name'] ?? '?', 0, 1)) ?>
                        </div>
                        <div>
                            <div class="u-name">
                                <?= htmlspecialchars(trim($u['first_name'].' '.$u['last_name'])) ?>
                            </div>
                            <div class="u-username">@<?= htmlspecialchars($u['username']) ?></div>
                            <div class="u-email"><?= htmlspecialchars($u['email']) ?></div>
                        </div>
                    </div>
                </td>

                <!-- Role -->
                <td>
                    <span class="pill <?= ($u['role'] ?? 'user') === 'admin' ? 'pill-admin' : 'pill-user' ?>">
                        <i class="fa fa-<?= ($u['role'] ?? 'user') === 'admin' ? 'shield-alt' : 'user' ?>"></i>
                        <?= ucfirst($u['role'] ?? 'user') ?>
                    </span>
                </td>

                <!-- Plan -->
                <td>
                    <span class="pill <?= $u['account_type'] === 'pro' ? 'pill-pro' : 'pill-free' ?>">
                        <i class="fa fa-<?= $u['account_type'] === 'pro' ? 'star' : 'circle' ?>"></i>
                        <?= strtoupper($u['account_type']) ?>
                    </span>
                </td>

                <!-- Status -->
                <td>
                    <span class="pill <?= !empty($u['is_blocked']) ? 'pill-blocked' : 'pill-active' ?>">
                        <?= !empty($u['is_blocked']) ? '● Blocked' : '● Active' ?>
                    </span>
                </td>

                <!-- Theme -->
                <td>
                    <span class="theme-chip">
                        <i class="fa fa-<?= ($u['theme'] ?? 'light') === 'dark' ? 'moon' : 'sun' ?>"></i>
                        <?= ucfirst($u['theme'] ?? 'light') ?>
                    </span>
                </td>

                <!-- Joined -->
                <td style="font-size:12px; color:#94a3b8; white-space:nowrap;">
                    <?= date('d M Y', strtotime($u['created_at'])) ?>
                </td>

                <!-- Actions -->
                <td>
                    <div class="d-flex gap-1 flex-wrap">
                        
                        <!-- View Profile — page pe jaayega -->
                        <a href="<?= base_url('admin/user_profile/'.$u['id']) ?>"
                           class="act-btn btn-view" title="View Profile">
                            <i class="fa fa-eye"></i>
                        </a>

                        <!-- Edit -->
                        <a href="<?= base_url('admin/user_edit/'.$u['id']) ?>"
                           class="act-btn btn-edit" title="Edit User">
                            <i class="fa fa-pen"></i>
                        </a>

                        <!-- Block / Unblock -->
                        <a href="<?= base_url('admin/user_toggle_block/'.$u['id']) ?>"
                           class="act-btn btn-block"
                           title="<?= !empty($u['is_blocked']) ? 'Unblock' : 'Block' ?> User">
                            <i class="fa fa-<?= !empty($u['is_blocked']) ? 'unlock' : 'ban' ?>"></i>
                        </a>

                        <!-- Upgrade to PRO -->
                        <?php if ($u['account_type'] !== 'pro'): ?>
                        <a href="<?= base_url('admin/user_make_pro/'.$u['id']) ?>"
                           class="act-btn btn-pro" title="Upgrade to PRO">
                            <i class="fa fa-star"></i>
                        </a>
                        <?php endif; ?>

                        <!-- Delete -->
                        <a href="<?= base_url('admin/user_delete/'.$u['id']) ?>"
                           class="act-btn btn-del" title="Delete User"
                           onclick="return confirm('Delete <?= htmlspecialchars($u['first_name']) ?>? This cannot be undone!')">
                            <i class="fa fa-trash"></i>
                        </a>
                    </div>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php endif; ?>

        </tbody>
    </table>
</div>
