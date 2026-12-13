<style>
    .page-card {
        background:#fff; border-radius:18px;
        border:1px solid #e8edf5; overflow:hidden;
        box-shadow:0 2px 16px rgba(99,102,241,0.06);
        animation: cardIn 0.5s ease both;
    }
    @keyframes cardIn {
        from { opacity:0; transform:translateY(16px); }
        to   { opacity:1; transform:translateY(0); }
    }
    .page-card-header {
        padding:16px 22px; background:#f8faff;
        border-bottom:1px solid #e8edf5;
        display:flex; justify-content:space-between;
        align-items:center; gap:10px; flex-wrap:wrap;
    }
    .page-card-header h6 { font-weight:800; color:#1e293b; margin:0; font-size:15px; }
    .total-chip {
        background:#dcfce7; color:#16a34a;
        padding:4px 12px; border-radius:20px;
        font-size:12px; font-weight:700;
    }

    .admin-table thead th {
        background:#f8faff; color:#94a3b8;
        font-size:11px; letter-spacing:1px;
        text-transform:uppercase; font-weight:700;
        padding:13px 18px;
        border-bottom:1px solid #e8edf5; border-top:none;
    }
    .admin-table tbody td {
        padding:13px 18px; font-size:13px;
        color:#334155; border-color:#f1f5f9;
        vertical-align:middle;
    }
    .admin-table tbody tr { transition:background 0.2s; }
    .admin-table tbody tr:hover { background:#f8faff; }

    /* Trip title */
    .trip-title {
        font-weight:700; color:#1e293b; font-size:14px;
    }
    .trip-desc {
        font-size:12px; color:#94a3b8;
        max-width:200px;
        white-space:nowrap; overflow:hidden; text-overflow:ellipsis;
    }

    /* Date range chip */
    .date-chip {
        display:inline-flex; align-items:center; gap:5px;
        background:#f0f4ff; color:#6366f1;
        padding:4px 10px; border-radius:8px;
        font-size:12px; font-weight:600;
        white-space:nowrap;
    }

    /* Flights count */
    .fc-chip {
        display:inline-flex; align-items:center; gap:5px;
        background:#fff7ed; color:#f97316;
        padding:4px 10px; border-radius:8px;
        font-size:12px; font-weight:700;
    }

    /* User cell */
    .user-cell { display:flex; align-items:center; gap:8px; }
    .u-ava {
        width:30px; height:30px; border-radius:50%;
        background:linear-gradient(135deg,#6366f1,#8b5cf6);
        display:flex; align-items:center; justify-content:center;
        font-size:12px; font-weight:800; color:#fff; flex-shrink:0;
    }

    /* Duration badge */
    .dur-badge {
        background:#f1f5f9; color:#475569;
        padding:3px 9px; border-radius:8px;
        font-size:11px; font-weight:700;
    }

    .act-btn {
        width:30px; height:30px; border-radius:8px;
        border:1px solid #e8edf5; background:#f8faff;
        color:#64748b; display:inline-flex;
        align-items:center; justify-content:center;
        font-size:12px; text-decoration:none;
        transition:all 0.2s;
    }
    .act-btn:hover { background:#fee2e2; color:#dc2626; border-color:#fecaca; transform:scale(1.1); }

    @media(max-width:768px) {
        .page-card { overflow-x:auto; }
        .admin-table { min-width: 700px; }
    }
</style>

<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success alert-dismissible fade show rounded-3 mb-3">
    <i class="fa fa-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="page-card">
    <div class="page-card-header">
        <h6><i class="fa fa-suitcase me-2 text-success"></i>All Trips</h6>
        <span class="total-chip"><?= count($trips) ?> Trips</span>
    </div>

    <table class="table table-borderless admin-table mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Trip</th>
                <th>User</th>
                <th>Date Range</th>
                <th>Duration</th>
                <th>Flights</th>
                <th>Created</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if (empty($trips)): ?>
            <tr><td colspan="8" class="text-center py-4 text-muted">No trips found.</td></tr>
        <?php else: ?>
        <?php foreach ($trips as $i => $t):
            // Duration calculate
            $duration = '—';
            if ($t['start_date'] && $t['end_date']) {
                $diff = (strtotime($t['end_date']) - strtotime($t['start_date'])) / 86400;
                $duration = $diff > 0 ? $diff.' days' : '1 day';
            }
        ?>
            <tr>
                <td style="font-size:12px;color:#94a3b8;"><?= $i+1 ?></td>
                <td>
                    <div class="trip-title"><?= htmlspecialchars($t['title']) ?></div>
                    <?php if ($t['description']): ?>
                    <div class="trip-desc"><?= htmlspecialchars($t['description']) ?></div>
                    <?php endif; ?>
                </td>
                <td>
                    <div class="user-cell">
                        <div class="u-ava"><?= strtoupper(substr($t['first_name'],0,1)) ?></div>
                        <div>
                            <div style="font-weight:600;font-size:13px;">
                                <?= htmlspecialchars($t['first_name'].' '.$t['last_name']) ?>
                            </div>
                            <div style="font-size:11px;color:#94a3b8;">@<?= $t['username'] ?></div>
                        </div>
                    </div>
                </td>
                <td>
                    <?php if ($t['start_date'] && $t['end_date']): ?>
                    <span class="date-chip">
                        <i class="fa fa-calendar" style="font-size:10px;"></i>
                        <?= date('d M', strtotime($t['start_date'])) ?>
                        →
                        <?= date('d M Y', strtotime($t['end_date'])) ?>
                    </span>
                    <?php else: ?>
                        <span style="color:#94a3b8;">—</span>
                    <?php endif; ?>
                </td>
                <td>
                    <span class="dur-badge"><?= $duration ?></span>
                </td>
                <td>
                    <span class="fc-chip">
                        <i class="fa fa-plane" style="font-size:10px;"></i>
                        <?= $t['flight_count'] ?> flights
                    </span>
                </td>
                <td style="font-size:12px;color:#94a3b8;">
                    <?= date('d M Y', strtotime($t['created_at'])) ?>
                </td>
                <td>
                    <a href="<?= base_url('admin/trip_delete/'.$t['id']) ?>"
                       class="act-btn" title="Delete"
                       onclick="return confirm('Delete this trip? All linked flights will be unlinked.')">
                        <i class="fa fa-trash"></i>
                    </a>
                </td>
            </tr>
        <?php endforeach; ?>
        <?php endif; ?>
        </tbody>
    </table>
</div>
