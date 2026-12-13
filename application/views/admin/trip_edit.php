<style>
@keyframes cardIn {
    from { opacity:0; transform:translateY(16px); }
    to   { opacity:1; transform:translateY(0); }
}
.btn-back {
    display: inline-flex; align-items: center; gap: 8px;
    background: #fff; color: #64748b;
    border: 1.5px solid #e8edf5; border-radius: 10px;
    padding: 9px 18px; font-size: 13px; font-weight: 700;
    text-decoration: none; margin-bottom: 20px; transition: all 0.2s;
}
.btn-back:hover {
    background: #f8faff; color: #6366f1;
    border-color: #c4b5fd; transform: translateX(-3px);
    text-decoration: none;
}
.edit-card {
    background: #fff; border: 1.5px solid #e8edf5;
    border-radius: 20px; overflow: hidden;
    box-shadow: 0 2px 16px rgba(99,102,241,0.06);
    animation: cardIn 0.4s ease both;
}
.edit-card-header {
    padding: 18px 24px;
    background: linear-gradient(135deg,#f0fdf4,#dcfce7);
    border-bottom: 1px solid #e8edf5;
    display: flex; align-items: center; gap: 12px;
}
.edit-header-icon {
    width: 38px; height: 38px; border-radius: 11px;
    background: linear-gradient(135deg,#22c55e,#16a34a);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 15px; flex-shrink: 0;
    box-shadow: 0 3px 10px rgba(22,163,74,0.25);
}
.edit-card-header h6 { font-weight:800; color:#1e293b; margin:0; font-size:15px; }
.edit-card-header p  { font-size:12px; color:#94a3b8; margin:0; }
.edit-card-body { padding: 26px; }

.form-section { margin-bottom: 24px; }
.form-section-title {
    font-size: 11px; font-weight: 700; color: #94a3b8;
    text-transform: uppercase; letter-spacing: 0.8px;
    margin-bottom: 14px; padding-bottom: 8px;
    border-bottom: 1px solid #f1f5f9;
    display: flex; align-items: center; gap: 7px;
}
.form-section-title i { font-size:12px; color:#22c55e; }

.form-label {
    font-size: 11px; font-weight: 700; color: #64748b;
    text-transform: uppercase; letter-spacing: 0.6px;
    margin-bottom: 6px; display: block;
}
.form-control, .form-select {
    border: 1.5px solid #e8edf5; border-radius: 10px;
    font-size: 13px; color: #1e293b; padding: 10px 14px;
    background: #f8faff; transition: all 0.2s; width: 100%;
}
.form-control:focus, .form-select:focus {
    border-color: #22c55e;
    box-shadow: 0 0 0 3px rgba(34,197,94,0.10);
    background: #fff; outline: none;
}
.form-control::placeholder { color: #c4cfe0; }
textarea.form-control { resize: vertical; min-height: 90px; }

/* Duration preview */
.dur-preview {
    background: linear-gradient(135deg,#f0fdf4,#dcfce7);
    border: 1px solid #bbf7d0; border-radius: 12px;
    padding: 12px 18px; margin-bottom: 16px;
    display: flex; align-items: center; justify-content: space-between;
    flex-wrap: wrap; gap: 8px;
}
.dur-preview-label { font-size:12px; color:#94a3b8; font-weight:600; }
.dur-preview-val {
    font-size: 18px; font-weight: 800; color: #16a34a;
    display: flex; align-items: center; gap: 6px;
}

.form-footer {
    display: flex; align-items: center; gap: 12px;
    padding-top: 20px; border-top: 1px solid #f1f5f9;
    flex-wrap: wrap;
}
.btn-save {
    background: linear-gradient(135deg,#22c55e,#16a34a);
    color: #fff; border: none; border-radius: 10px;
    padding: 11px 28px; font-weight: 700; font-size: 14px;
    cursor: pointer; transition: all 0.25s;
    display: inline-flex; align-items: center; gap: 8px;
}
.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(34,197,94,0.30);
}
.btn-cancel {
    background: #fff; color: #64748b;
    border: 1.5px solid #e8edf5; border-radius: 10px;
    padding: 10px 22px; font-weight: 700; font-size: 13px;
    cursor: pointer; transition: all 0.2s;
    text-decoration: none; display: inline-flex; align-items: center; gap: 7px;
}
.btn-cancel:hover {
    background: #f8faff; color: #6366f1;
    border-color: #c4b5fd; text-decoration: none;
}
@media (max-width: 576px) {
    .edit-card-body { padding: 16px; }
    .form-footer { flex-direction: column; align-items: stretch; }
    .btn-save, .btn-cancel { justify-content: center; }
}
</style>

<?php
$back_url = ($ref === 'user_profile' && $user_id)
    ? base_url('admin/user_profile/'.$user_id)
    : base_url('admin/trips');
?>
<a href="<?= $back_url ?>" class="btn-back">
    <i class="fa fa-arrow-left"></i> Back
</a>

<div class="edit-card">
    <div class="edit-card-header">
        <div class="edit-header-icon">
            <i class="fa fa-suitcase"></i>
        </div>
        <div>
            <h6>Edit Trip</h6>
            <p><?= htmlspecialchars($trip['title']) ?></p>
        </div>
    </div>
    <div class="edit-card-body">
        <form method="post"
              action="<?= base_url('admin/trip_edit/'.$trip['id'])
                        .'?ref='.urlencode($ref ?? '')
                        .'&user_id='.urlencode($user_id ?? '') ?>">

            <!-- Duration Preview -->
            <div class="dur-preview" id="durPreview">
                <div>
                    <div class="dur-preview-label">Trip Duration</div>
                    <div class="dur-preview-val">
                        <i class="fa fa-clock" style="font-size:16px;"></i>
                        <span id="durVal">
                            <?php
                            if ($trip['start_date'] && $trip['end_date']) {
                                $d = round((strtotime($trip['end_date'])-strtotime($trip['start_date']))/86400);
                                echo max(1,$d).' day'.($d>1?'s':'');
                            } else { echo '—'; }
                            ?>
                        </span>
                    </div>
                </div>
                <div style="text-align:right;">
                    <div class="dur-preview-label">Flights in Trip</div>
                    <div style="font-size:16px;font-weight:800;color:#f97316;">
                        <?= $trip['flight_count'] ?? 0 ?> flights
                    </div>
                </div>
            </div>

            <!-- Section: Trip Details -->
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fa fa-suitcase"></i> Trip Details
                </div>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Trip Title</label>
                        <input type="text" name="title" class="form-control" required
                               value="<?= htmlspecialchars($trip['title']) ?>"
                               placeholder="e.g. European Adventure">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Description</label>
                        <textarea name="description" class="form-control"
                                  placeholder="What is this trip about..."><?= htmlspecialchars($trip['description']??'') ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Section: Dates -->
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fa fa-calendar"></i> Trip Dates
                </div>
                <div class="row g-3">
                    <div class="col-md-6 col-sm-6">
                        <label class="form-label">Start Date</label>
                        <input type="date" name="start_date" id="startDate"
                               class="form-control"
                               value="<?= htmlspecialchars($trip['start_date']??'') ?>"
                               onchange="calcDuration()">
                    </div>
                    <div class="col-md-6 col-sm-6">
                        <label class="form-label">End Date</label>
                        <input type="date" name="end_date" id="endDate"
                               class="form-control"
                               value="<?= htmlspecialchars($trip['end_date']??'') ?>"
                               onchange="calcDuration()">
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="form-footer">
                <button type="submit" name="submit" value="1" class="btn-save">
                    <i class="fa fa-save"></i> Save Changes
                </button>
                <a href="<?= $back_url ?>" class="btn-cancel">
                    <i class="fa fa-times"></i> Cancel
                </a>
            </div>
        </form>
    </div>
</div>

<script>
function calcDuration() {
    var s = document.getElementById('startDate').value;
    var e = document.getElementById('endDate').value;
    var el = document.getElementById('durVal');
    if (s && e) {
        var diff = Math.round((new Date(e) - new Date(s)) / 86400000);
        diff = Math.max(1, diff);
        el.textContent = diff + ' day' + (diff > 1 ? 's' : '');
    } else {
        el.textContent = '—';
    }
}
</script>
