<style>
    .filter-card {
        background: #fff;
        border: 1px solid #e8edf5;
        border-radius: 16px;
        padding: 18px 22px;
        margin-bottom: 22px;
        box-shadow: 0 2px 12px rgba(99,102,241,0.05);
        animation: cardIn 0.4s ease both;
    }
    @keyframes cardIn {
        from { opacity:0; transform:translateY(16px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .filter-card .filter-title {
        font-size: 12px; font-weight: 700;
        color: #94a3b8; text-transform: uppercase;
        letter-spacing: 0.8px; margin-bottom: 14px;
    }
    .form-control, .form-select {
        border: 1px solid #e8edf5; border-radius: 10px;
        font-size: 13px; color: #1e293b;
        padding: 9px 12px; background: #f8faff;
        transition: all 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99,102,241,0.1);
        background: #fff;
    }
    .btn-filter {
        background: linear-gradient(135deg,#6366f1,#8b5cf6);
        color:#fff; border:none; border-radius:10px;
        padding:9px 20px; font-weight:700; font-size:13px;
        cursor:pointer; transition:all 0.25s;
        white-space: nowrap;
    }
    .btn-filter:hover { transform:translateY(-2px); box-shadow:0 5px 16px rgba(99,102,241,0.3); }
    .btn-reset {
        background:#f1f5f9; color:#64748b;
        border:1px solid #e8edf5; border-radius:10px;
        padding:9px 16px; font-weight:600; font-size:13px;
        text-decoration:none; transition:0.2s;
        white-space: nowrap;
    }
    .btn-reset:hover { background:#e8edf5; color:#1e293b; }

    /* Table */
    .page-card {
        background:#fff; border-radius:18px;
        border:1px solid #e8edf5; overflow:hidden;
        box-shadow:0 2px 16px rgba(99,102,241,0.06);
        animation: cardIn 0.5s ease 0.1s both;
    }
    .page-card-header {
        padding:16px 22px; background:#f8faff;
        border-bottom:1px solid #e8edf5;
        display:flex; justify-content:space-between;
        align-items:center; flex-wrap:wrap; gap:10px;
    }
    .page-card-header h6 { font-weight:800; color:#1e293b; margin:0; font-size:15px; }
    .total-chip {
        background:#ede9fe; color:#6366f1;
        padding:4px 12px; border-radius:20px;
        font-size:12px; font-weight:700;
    }

    .admin-table thead th {
        background:#f8faff; color:#94a3b8;
        font-size:11px; letter-spacing:1px;
        text-transform:uppercase; font-weight:700;
        padding:13px 16px;
        border-bottom:1px solid #e8edf5; border-top:none;
    }
    .admin-table tbody td {
        padding:12px 16px; font-size:13px;
        color:#334155; border-color:#f1f5f9;
        vertical-align:middle;
    }
    .admin-table tbody tr { transition:background 0.2s; }
    .admin-table tbody tr:hover { background:#f8faff; }

    /* Chips */
    .route-chip {
        display:inline-flex; align-items:center; gap:6px;
        background:#f0f4ff; color:#6366f1;
        padding:4px 10px; border-radius:8px;
        font-size:12px; font-weight:700;
    }
    .airline-chip {
        display:inline-flex; align-items:center; gap:5px;
        background:#f8faff; color:#475569;
        padding:3px 10px; border-radius:8px;
        font-size:12px; font-weight:600;
        border:1px solid #e8edf5;
    }
    .cabin-badge {
        padding:3px 9px; border-radius:20px;
        font-size:11px; font-weight:700;
    }
    .cabin-economy  { background:#f1f5f9; color:#64748b; }
    .cabin-business { background:#fef9c3; color:#ca8a04; }
    .cabin-first    { background:#ede9fe; color:#6366f1; }
    .cabin-premium  { background:#dcfce7; color:#16a34a; }

    .act-btn {
        width:30px; height:30px; border-radius:8px;
        border:1px solid #e8edf5; background:#f8faff;
        color:#64748b; display:inline-flex;
        align-items:center; justify-content:center;
        font-size:12px; text-decoration:none;
        transition:all 0.2s;
    }
    .act-btn:hover { background:#fee2e2; color:#dc2626; border-color:#fecaca; transform:scale(1.1); }

    .user-cell { display:flex; align-items:center; gap:8px; }
    .u-ava {
        width:28px; height:28px; border-radius:50%;
        background:linear-gradient(135deg,#6366f1,#8b5cf6);
        display:flex; align-items:center; justify-content:center;
        font-size:11px; font-weight:800; color:#fff; flex-shrink:0;
    }

    @media(max-width:768px) {
        .page-card { overflow-x:auto; }
        .admin-table { min-width: 780px; }
    }
</style>

<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show rounded-3 mb-3">
    <i class="fa fa-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<!-- FILTERS -->
<div class="filter-card">
    <div class="filter-title"><i class="fa fa-filter me-2"></i>Filter Flights</div>
    <form method="get" action="<?= base_url('admin/flights') ?>">
        <div class="row g-3 align-items-end">
            <div class="col-md-3 col-sm-6">
                <label class="form-label" style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;">User</label>
                <select name="user_id" class="form-select">
                    <option value="">All Users</option>
                    <?php foreach ($users_list as $u): ?>
                    <option value="<?= $u['id'] ?>"
                        <?= $this->input->get('user_id') == $u['id'] ? 'selected':'' ?>>
                        <?= htmlspecialchars($u['first_name'].' '.$u['last_name']) ?>
                        (@<?= $u['username'] ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-3 col-sm-6">
                <label class="form-label" style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;">Airline</label>
                <input type="text" name="airline" class="form-control"
                       placeholder="e.g. IndiGo"
                       value="<?= htmlspecialchars($this->input->get('airline') ?? '') ?>">
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label" style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;">Date</label>
                <input type="date" name="date" class="form-control"
                       value="<?= $this->input->get('date') ?>">
            </div>
            <div class="col-md-2 col-sm-6">
                <label class="form-label" style="font-size:11px;font-weight:700;color:#64748b;text-transform:uppercase;letter-spacing:0.5px;">Cabin Class</label>
                <select name="cabin" class="form-select">
                    <option value="">All Classes</option>
                    <option value="economy"  <?= $this->input->get('cabin')==='economy'  ? 'selected':'' ?>>Economy</option>
                    <option value="premium"  <?= $this->input->get('cabin')==='premium'  ? 'selected':'' ?>>Premium</option>
                    <option value="business" <?= $this->input->get('cabin')==='business' ? 'selected':'' ?>>Business</option>
                    <option value="first"    <?= $this->input->get('cabin')==='first'    ? 'selected':'' ?>>First</option>
                </select>
            </div>
            <div class="col-md-2 col-sm-12 d-flex gap-2">
                <button type="submit" class="btn-filter w-100">
                    <i class="fa fa-search me-1"></i> Filter
                </button>
                <a href="<?= base_url('admin/flights') ?>" class="btn-reset">
                    <i class="fa fa-times"></i>
                </a>
            </div>
        </div>
    </form>
</div>

<!-- TABLE -->
<div class="page-card">
    <div class="page-card-header">
        <h6><i class="fa fa-plane me-2 text-primary"></i>All Flights</h6>
        <span class="total-chip"><?= count($flights) ?> Records</span>
    </div>
    <table class="table table-borderless admin-table mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>User</th>
                <th>Flight No.</th>
                <th>Route</th>
                <th>Airline</th>
                <th>Cabin</th>
                <th>Departure</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($flights)): ?>
            <tr><td colspan="9" class="text-center py-4 text-muted">No flights found.</td></tr>
        <?php else: ?>
        <?php foreach ($flights as $i => $f): ?>
            <tr>
                <td style="font-size:12px;color:#94a3b8;"><?= $i+1 ?></td>
                <td>
                    <div class="user-cell">
                        <div class="u-ava"><?= strtoupper(substr($f['first_name'],0,1)) ?></div>
                        <div>
                            <div style="font-weight:600;font-size:13px;">
                                <?= htmlspecialchars($f['first_name'].' '.$f['last_name']) ?>
                            </div>
                            <div style="font-size:11px;color:#94a3b8;">@<?= $f['username'] ?></div>
                        </div>
                    </div>
                </td>
                <td>
                    <span style="font-weight:700;color:#1e293b;font-size:13px;">
                        <?= htmlspecialchars($f['flight_number'] ?? '—') ?>
                    </span>
                </td>
                <td>
                    <span class="route-chip">
                        <i class="fa fa-plane" style="font-size:10px;"></i>
                        <?= htmlspecialchars($f['departure_airport']??'?') ?>
                        →
                        <?= htmlspecialchars($f['arrival_airport']??'?') ?>
                    </span>
                </td>
                <td>
                    <span class="airline-chip">
                        <?= htmlspecialchars($f['airline'] ?? '—') ?>
                    </span>
                </td>
                <td>
                    <span class="cabin-badge cabin-<?= $f['cabin_class'] ?? 'economy' ?>">
                        <?= ucfirst($f['cabin_class'] ?? 'economy') ?>
                    </span>
                </td>
                <td style="font-size:12px;color:#475569;">
                    <?= $f['departure_datetime'] ? date('d M Y, H:i', strtotime($f['departure_datetime'])) : '—' ?>
                </td>
                <td style="font-weight:700;color:#1e293b;font-size:13px;">
                    <?= $f['price'] ? '$'.number_format($f['price'],2) : '—' ?>
                </td>
                <td>
                    <a href="<?= base_url('admin/flight_delete/'.$f['id']) ?>"
                       class="act-btn" title="Delete"
                       onclick="return confirm('Delete this flight?')">
                        <i class="fa fa-trash"></i>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
