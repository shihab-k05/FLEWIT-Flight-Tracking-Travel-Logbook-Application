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
    background: linear-gradient(135deg,#f8faff,#f0f4ff);
    border-bottom: 1px solid #e8edf5;
    display: flex; align-items: center; gap: 12px;
}
.edit-header-icon {
    width: 38px; height: 38px; border-radius: 11px;
    background: linear-gradient(135deg,#6366f1,#8b5cf6);
    display: flex; align-items: center; justify-content: center;
    color: #fff; font-size: 15px; flex-shrink: 0;
    box-shadow: 0 3px 10px rgba(99,102,241,0.25);
}
.edit-card-header h6 { font-weight:800; color:#1e293b; margin:0; font-size:15px; }
.edit-card-header p  { font-size:12px; color:#94a3b8; margin:0; }
.edit-card-body { padding: 26px; }

/* Section divider */
.form-section {
    margin-bottom: 26px;
}
.form-section-title {
    font-size: 11px; font-weight: 700; color: #94a3b8;
    text-transform: uppercase; letter-spacing: 0.8px;
    margin-bottom: 14px; padding-bottom: 8px;
    border-bottom: 1px solid #f1f5f9;
    display: flex; align-items: center; gap: 7px;
}
.form-section-title i { font-size:12px; color:#6366f1; }

/* Form controls */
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
    border-color: #6366f1;
    box-shadow: 0 0 0 3px rgba(99,102,241,0.10);
    background: #fff; outline: none;
}
.form-control::placeholder { color: #c4cfe0; }
textarea.form-control { resize: vertical; min-height: 80px; }

/* Input with icon */
.input-wrap { position: relative; }
.input-wrap i {
    position: absolute; left: 12px; top: 50%;
    transform: translateY(-50%);
    color: #94a3b8; font-size: 12px; pointer-events: none;
}
.input-wrap .form-control { padding-left: 34px; }

/* Route visual */
.route-preview {
    display: flex; align-items: center; gap: 10px;
    background: #f0f4ff; border-radius: 12px;
    padding: 12px 16px; margin-bottom: 16px;
    border: 1px solid #ddd6fe;
}
.route-airport {
    text-align: center; flex: 1;
}
.route-airport .code {
    font-size: 20px; font-weight: 800; color: #6366f1; line-height: 1;
}
.route-airport .label {
    font-size: 10px; color: #94a3b8; margin-top: 2px;
}
.route-arrow { color: #94a3b8; font-size: 18px; }

/* Footer */
.form-footer {
    display: flex; align-items: center; gap: 12px;
    padding-top: 20px; border-top: 1px solid #f1f5f9;
    flex-wrap: wrap;
}
.btn-save {
    background: linear-gradient(135deg,#6366f1,#8b5cf6);
    color: #fff; border: none; border-radius: 10px;
    padding: 11px 28px; font-weight: 700; font-size: 14px;
    cursor: pointer; transition: all 0.25s;
    display: inline-flex; align-items: center; gap: 8px;
}
.btn-save:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 22px rgba(99,102,241,0.30);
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

<!-- Back -->
<?php
$back_url = ($ref === 'user_profile' && $user_id)
    ? base_url('admin/user_profile/'.$user_id)
    : base_url('admin/flights');
?>
<a href="<?= $back_url ?>" class="btn-back">
    <i class="fa fa-arrow-left"></i> Back
</a>

<!-- Flash -->
<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger alert-dismissible fade show rounded-3 mb-3 border-0"
     style="background:#fee2e2;color:#dc2626;font-size:13px;font-weight:600;">
    <i class="fa fa-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="edit-card">
    <div class="edit-card-header">
        <div class="edit-header-icon">
            <i class="fa fa-plane"></i>
        </div>
        <div>
            <h6>Edit Flight</h6>
            <p>
                <?= htmlspecialchars($flight['departure_airport']??'?') ?>
                &rarr;
                <?= htmlspecialchars($flight['arrival_airport']??'?') ?>
                <?= $flight['flight_number'] ? ' &bull; '.$flight['flight_number'] : '' ?>
            </p>
        </div>
    </div>
    <div class="edit-card-body">
        <form method="post"
              action="<?= base_url('admin/flight_edit/'.$flight['id'])
                        .'?ref='.urlencode($ref ?? '')
                        .'&user_id='.urlencode($user_id ?? '') ?>">

            <!-- Route preview (live update) -->
            <div class="route-preview" id="routePreview">
                <div class="route-airport">
                    <div class="code" id="prevDep">
                        <?= strtoupper(htmlspecialchars($flight['departure_airport']??'DEP')) ?>
                    </div>
                    <div class="label">Departure</div>
                </div>
                <div class="route-arrow"><i class="fa fa-long-arrow-alt-right"></i></div>
                <div class="route-airport">
                    <div class="code" id="prevArr">
                        <?= strtoupper(htmlspecialchars($flight['arrival_airport']??'ARR')) ?>
                    </div>
                    <div class="label">Arrival</div>
                </div>
            </div>

            <!-- Section: Route Info -->
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fa fa-route"></i> Route Information
                </div>
                <div class="row g-3">
                    <div class="col-md-4 col-6">
                        <label class="form-label">Flight Number</label>
                        <div class="input-wrap">
                            <i class="fa fa-hashtag"></i>
                            <input type="text" name="flight_number" class="form-control"
                                   value="<?= htmlspecialchars($flight['flight_number']??'') ?>"
                                   placeholder="e.g. AA101">
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <label class="form-label">Departure Airport</label>
                        <div class="input-wrap">
                            <i class="fa fa-plane-departure"></i>
                            <input type="text" name="departure_airport" id="depInput"
                                   class="form-control"
                                   value="<?= htmlspecialchars($flight['departure_airport']??'') ?>"
                                   placeholder="e.g. JFK" maxlength="10"
                                   oninput="document.getElementById('prevDep').textContent=this.value.toUpperCase()||'DEP'">
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <label class="form-label">Arrival Airport</label>
                        <div class="input-wrap">
                            <i class="fa fa-plane-arrival"></i>
                            <input type="text" name="arrival_airport" id="arrInput"
                                   class="form-control"
                                   value="<?= htmlspecialchars($flight['arrival_airport']??'') ?>"
                                   placeholder="e.g. LHR" maxlength="10"
                                   oninput="document.getElementById('prevArr').textContent=this.value.toUpperCase()||'ARR'">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section: Airline & Aircraft -->
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fa fa-building"></i> Airline & Aircraft
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Airline</label>
                        <div class="input-wrap">
                            <i class="fa fa-building"></i>
                            <input type="text" name="airline" class="form-control"
                                   value="<?= htmlspecialchars($flight['airline']??'') ?>"
                                   placeholder="e.g. United Airlines">
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Aircraft</label>
                        <div class="input-wrap">
                            <i class="fa fa-fighter-jet"></i>
                            <input type="text" name="aircraft" class="form-control"
                                   value="<?= htmlspecialchars($flight['aircraft']??'') ?>"
                                   placeholder="e.g. Boeing 737">
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <label class="form-label">Cabin Class</label>
                        <select name="cabin_class" class="form-select">
                            <?php
                            $cabins = ['economy'=>'Economy','premium'=>'Premium Economy',
                                       'business'=>'Business','first'=>'First Class'];
                            foreach ($cabins as $val => $lbl):
                            ?>
                            <option value="<?= $val ?>"
                                <?= ($flight['cabin_class']??'economy')===$val?'selected':'' ?>>
                                <?= $lbl ?>
                            </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 col-6">
                        <label class="form-label">Seat Number</label>
                        <div class="input-wrap">
                            <i class="fa fa-chair"></i>
                            <input type="text" name="seat_number" class="form-control"
                                   value="<?= htmlspecialchars($flight['seat_number']??'') ?>"
                                   placeholder="e.g. 12A">
                        </div>
                    </div>
                    <div class="col-md-4 col-6">
                        <label class="form-label">Price ($)</label>
                        <div class="input-wrap">
                            <i class="fa fa-dollar-sign"></i>
                            <input type="number" step="0.01" name="price" class="form-control"
                                   value="<?= htmlspecialchars($flight['price']??'') ?>"
                                   placeholder="0.00">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section: Dates & Distance -->
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fa fa-clock"></i> Dates & Distance
                </div>
                <div class="row g-3">
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label">Departure Date & Time</label>
                        <input type="datetime-local" name="departure_datetime" class="form-control"
                               value="<?= $flight['departure_datetime']
                                   ? date('Y-m-d\TH:i',strtotime($flight['departure_datetime']))
                                   : '' ?>">
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label">Arrival Date & Time</label>
                        <input type="datetime-local" name="arrival_datetime" class="form-control"
                               value="<?= $flight['arrival_datetime']
                                   ? date('Y-m-d\TH:i',strtotime($flight['arrival_datetime']))
                                   : '' ?>">
                    </div>
                    <div class="col-md-4 col-sm-6">
                        <label class="form-label">Distance (miles)</label>
                        <div class="input-wrap">
                            <i class="fa fa-route"></i>
                            <input type="number" name="distance" class="form-control"
                                   value="<?= htmlspecialchars($flight['distance']??'') ?>"
                                   placeholder="e.g. 3450">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section: Notes -->
            <div class="form-section">
                <div class="form-section-title">
                    <i class="fa fa-sticky-note"></i> Notes
                </div>
                <textarea name="notes" class="form-control"
                          placeholder="Any extra notes about this flight..."><?= htmlspecialchars($flight['notes']??'') ?></textarea>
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
