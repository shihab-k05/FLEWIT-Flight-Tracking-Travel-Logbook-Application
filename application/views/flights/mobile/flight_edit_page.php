<?php
$use_stepper = $this->session->userdata('fl_step_form') ? true : false;
?>
<link rel="stylesheet" href="<?= base_url() ?>assets/css/flight/flight-mobile.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<?php if ($use_stepper): ?>
<style>
.af-step { display:none; }
.af-step.active { display:block; }
.af-step-header { display:flex; align-items:flex-start; justify-content:space-between; margin-bottom:28px; padding-bottom:20px; border-bottom:1px solid var(--border); }
.af-step-meta { }
.af-step-title { font-size:20px; font-weight:700; color:var(--sky-blue); letter-spacing:-.2px; margin-bottom:4px; }
.af-step-sub { font-size:13px; color:var(--muted); }
.af-progress-ring { position:relative; width:52px; height:52px; flex-shrink:0; }
.af-progress-ring svg { transform:rotate(-90deg); }
.af-progress-ring-bg { fill:none; stroke:var(--border); stroke-width:3; }
.af-progress-ring-fg { fill:none; stroke:var(--sky-blue); stroke-width:3; stroke-linecap:round; transition:stroke-dashoffset .4s ease; }
.af-progress-label { position:absolute; inset:0; display:flex; align-items:center; justify-content:center; font-size:12px; font-weight:700; color:var(--sky-blue); }
.af-step-dots { display:flex; justify-content:center; gap:6px; margin-bottom:20px; }
.af-step-dot { width:8px; height:8px; border-radius:50%; background:var(--border); transition:.2s; }
.af-step-dot.active { background:var(--sky-blue); width:22px; border-radius:4px; }
.af-step-dot.done { background:var(--sky-blue); opacity:.4; }
.af-step-actions { display:flex; gap:12px; margin-top:28px; padding-top:20px; border-top:1px solid var(--border); }
.af-step-actions .af-btn-cancel { flex:1; text-align:center; }
.af-step-actions .af-btn-save { flex:2; }
</style>
<?php endif; ?>

<style>
.fv-carousel {
    position: relative;
    width: 100%;
    height: 100%;
    overflow: hidden;
    scroll-snap-type: x mandatory;
    display: flex;
    flex-direction: row;
}
.fv-carousel-item {
    flex: 0 0 100%;
    width: 100%;
    height: 100%;
    scroll-snap-align: start;
    position: relative;
}
.fv-carousel-item.active {
    display: block;
}
.fv-carousel-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0,0,0,0.5);
    border: none;
    color: white;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    z-index: 10;
}
.fv-carousel-prev {
    left: 10px;
}
.fv-carousel-next {
    right: 10px;
}
.fv-carousel-dots {
    position: absolute;
    bottom: 10px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 8px;
}
.fv-carousel-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: rgba(255,255,255,0.5);
    cursor: pointer;
}
.fv-carousel-dot.active {
    background: white;
}
</style>

<!-- EDIT TOP BAR -->
<div class="fe-top-bar">
    <a href="<?= base_url('flights/view/' . $flight->id) ?>" class="af-back">
        <img src="<?= base_url() ?>assets/icons/back-icon.svg" style="width:20px;height:20px;">
        <span>
            <span style="font-weight:700;"><?= htmlspecialchars($flight->departure_airport) ?> to <?= htmlspecialchars($flight->arrival_airport) ?></span><br>
            <span style="font-size:13px;font-weight:400;color:var(--panel-gray);">
                <?= htmlspecialchars($flight->flight_number) ?> &bull; <?= date('M d, Y', strtotime($flight->departure_datetime)) ?>
            </span>
        </span>
    </a>
</div>

<!-- HERO MAP / BANNER -->
<div class="af-hero" id="afHero">
    <?php $photos = !empty($flight->photos) ? json_decode($flight->photos, true) : []; ?>
    <?php if (!empty($photos)): ?>
        <div class="fv-carousel" id="afCarousel">
            <div class="fv-carousel-item active" data-type="map">
                <div id="afHeroMap" style="width:100%;height:100%;position:absolute;inset:0;z-index:0;"></div>
            </div>
            <?php foreach ($photos as $photo): ?>
            <div class="fv-carousel-item" data-type="photo">
                <img src="<?= base_url('uploads/banners/' . $photo) ?>" alt="" style="width:100%;height:100%;object-fit:cover;">
            </div>
            <?php endforeach; ?>
        </div>
        <!-- <button class="fv-carousel-btn fv-carousel-prev" id="afPrevBtn">
            <img src="<?= base_url() ?>assets/icons/chevron-left.svg" alt="Previous">
        </button>
        <button class="fv-carousel-btn fv-carousel-next" id="afNextBtn">
            <img src="<?= base_url() ?>assets/icons/chevron-right.svg" alt="Next">
        </button> -->
        <div class="fv-carousel-dots">
            <div class="fv-carousel-dot active"></div>
            <?php for ($i = 1; $i < count($photos) + 1; $i++): ?>
            <div class="fv-carousel-dot"></div>
            <?php endfor; ?>
        </div>
    <?php elseif (!empty($flight->banner_photo)): ?>
        <img src="<?= base_url('uploads/banners/' . $flight->banner_photo) ?>" alt=""
             style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
    <?php else: ?>
        <div id="afHeroMap" style="width:100%;height:100%;position:absolute;inset:0;z-index:0;"></div>
    <?php endif; ?>
    <div class="af-hero-dots">
        <div class="af-hero-dot active"></div>
        <div class="af-hero-dot"></div>
        <div class="af-hero-dot"></div>
    </div>
</div>

<div class="af-card">

<?php if ($use_stepper): ?>
<div class="af-step-dots" id="stepDots">
    <div class="af-step-dot active"></div>
    <div class="af-step-dot"></div>
    <div class="af-step-dot"></div>
    <div class="af-step-dot"></div>
</div>
<?php endif; ?>

<form id="editFlightForm" enctype="multipart/form-data">

<?php if ($use_stepper): ?>
<!-- ══ STEP 1 — Flight & Route ══ -->
<div class="af-step active" data-step="1">
    <div class="af-step-header">
        <div class="af-step-meta">
            <div class="af-step-title">Flight & Route</div>
            <div class="af-step-sub">Basic flight info, airline, and journey details</div>
        </div>
        <div class="af-progress-ring">
            <svg width="52" height="52" viewBox="0 0 52 52">
                <circle class="af-progress-ring-bg" cx="26" cy="26" r="22"/>
                <circle class="af-progress-ring-fg" cx="26" cy="26" r="22"
                    stroke-dasharray="138.2" stroke-dashoffset="103.65"/>
            </svg>
            <div class="af-progress-label">1/4</div>
        </div>
    </div>
<?php endif; ?>

    <!-- FLIGHT DETAILS -->
    <div class="af-section">
        <div class="af-section-title">Flight Details</div>
        <div class="af-row">
            <div class="af-group">
                <label class="af-label">Flight Number <span class="req">*</span></label>
                <input type="text" name="flight_number" class="af-input"
                       value="<?= htmlspecialchars($flight->flight_number) ?>" required>
            </div>
            <div class="af-group">
                <label class="af-label">Departure Date <span class="req">*</span></label>
                <input type="date" id="depDate" class="af-input"
                       value="<?= date('Y-m-d', strtotime($flight->departure_datetime)) ?>" required>
            </div>
        </div>
        <div class="af-row">
            <div class="af-group">
                <label class="af-label">Departure Time</label>
                <input type="time" id="depTime" class="af-input"
                       value="<?= date('H:i', strtotime($flight->departure_datetime)) ?>">
            </div>
            <div class="af-group">
                <label class="af-label">Arrival Time</label>
                <input type="time" id="arrTime" class="af-input"
                       value="<?= date('H:i', strtotime($flight->arrival_datetime)) ?>">
            </div>
        </div>
        <input type="hidden" name="departure_datetime" id="departure_datetime" value="<?= $flight->departure_datetime ?>">
        <input type="hidden" name="arrival_datetime"   id="arrival_datetime"   value="<?= $flight->arrival_datetime ?>">
        <div class="af-row">
            <div class="af-group">
                <label class="af-label">Departure Airport <span class="req">*</span></label>
                <input type="text" name="departure_airport" id="depAirport" class="af-input"
                       value="<?= htmlspecialchars($flight->departure_airport) ?>"
                       required maxlength="10" style="text-transform:uppercase;">
            </div>
            <div class="af-group">
                <label class="af-label">Arrival Airport <span class="req">*</span></label>
                <input type="text" name="arrival_airport" id="arrAirport" class="af-input"
                       value="<?= htmlspecialchars($flight->arrival_airport) ?>"
                       required maxlength="10" style="text-transform:uppercase;">
            </div>
        </div>
        <div class="af-note" id="routeNote">
            <img src="<?= base_url() ?>assets/icons/icon-ionicons-filled-airplane-2.svg" style="width:16px;height:16px;flex-shrink:0;">
            <span id="routeNoteText"></span>
            <span class="af-note-x" onclick="this.closest('.af-note').classList.remove('show')">
                <i class="bi bi-x-lg"></i>
            </span>
        </div>
    </div>

    <!-- BANNER AD -->
    <div class="fl-banner-ad fl-banner-ad-list" style="margin-bottom:28px;">Banner Ad</div>

    <!-- AIRLINE & AIRCRAFT -->
    <div class="af-section">
        <div class="af-section-title">Airline & Aircraft Details</div>
        <div class="af-group">
            <label class="af-label">Airline</label>
            <input type="text" name="airline" class="af-input"
                   value="<?= htmlspecialchars($flight->airline ?? '') ?>">
        </div>
        <div class="af-row">
            <div class="af-group">
                <label class="af-label">Aircraft Type</label>
                <input type="text" name="aircraft" class="af-input"
                       value="<?= htmlspecialchars($flight->aircraft ?? '') ?>">
            </div>
            <div class="af-group">
                <label class="af-label">Registration</label>
                <input type="text" name="registration" class="af-input"
                       value="<?= htmlspecialchars($flight->registration ?? '') ?>">
            </div>
        </div>
    </div>

    <!-- TERMINAL INFO -->
    <div class="af-section">
        <div class="af-section-title">Terminal Info</div>
        <div class="af-row">
            <div class="af-group">
                <label class="af-label">Departure Terminal</label>
                <input type="text" name="departure_terminal" class="af-input"
                       value="<?= htmlspecialchars($flight->departure_terminal ?? '') ?>">
            </div>
            <div class="af-group">
                <label class="af-label">Arrival Terminal</label>
                <input type="text" name="arrival_terminal" class="af-input"
                       value="<?= htmlspecialchars($flight->arrival_terminal ?? '') ?>">
            </div>
        </div>
    </div>

<?php if ($use_stepper): ?>
    <div class="af-step-actions">
        <a href="<?= base_url('flights/view/'.$flight->id) ?>" class="af-btn-cancel">Cancel</a>
        <button type="button" class="af-btn-save" onclick="goStep(2)">Next</button>
    </div>
</div>

<!-- ══ STEP 2 — Seat & Class ══ -->
<div class="af-step" data-step="2">
    <div class="af-step-header">
        <div class="af-step-meta">
            <div class="af-step-title">Seat & Class</div>
            <div class="af-step-sub">Your seat details and cabin preferences</div>
        </div>
        <div class="af-progress-ring">
            <svg width="52" height="52" viewBox="0 0 52 52">
                <circle class="af-progress-ring-bg" cx="26" cy="26" r="22"/>
                <circle class="af-progress-ring-fg" cx="26" cy="26" r="22"
                    stroke-dasharray="138.2" stroke-dashoffset="69.1"/>
            </svg>
            <div class="af-progress-label">2/4</div>
        </div>
    </div>
<?php endif; ?>

    <!-- SEAT & CABIN -->
    <div class="af-section">
        <div class="af-section-title">Seat & Cabin</div>
        <div class="af-row">
            <div class="af-group">
                <label class="af-label">Seat Number</label>
                <input type="text" name="seat_number" class="af-input"
                       value="<?= htmlspecialchars($flight->seat_number ?? '') ?>">
            </div>
            <div class="af-group">
                <label class="af-label">Seat Position</label>
                <select name="seat_position" class="af-select">
                    <option value="">— Select —</option>
                    <option value="window" <?= ($flight->seat_position??'')==='window'?'selected':'' ?>>Window</option>
                    <option value="middle" <?= ($flight->seat_position??'')==='middle'?'selected':'' ?>>Middle</option>
                    <option value="aisle"  <?= ($flight->seat_position??'')==='aisle' ?'selected':'' ?>>Aisle</option>
                </select>
            </div>
        </div>
        <div class="af-group">
            <label class="af-label">Class</label>
            <select name="cabin_class" class="af-select">
                <option value="">— Select —</option>
                <option value="economy"  <?= $flight->cabin_class==='economy' ?'selected':'' ?>>Economy</option>
                <option value="premium"  <?= $flight->cabin_class==='premium' ?'selected':'' ?>>Premium Economy</option>
                <option value="business" <?= $flight->cabin_class==='business'?'selected':'' ?>>Business Class</option>
                <option value="first"    <?= $flight->cabin_class==='first'   ?'selected':'' ?>>First Class</option>
            </select>
        </div>
    </div>

    <!-- BANNER AD -->
    <div class="fl-banner-ad fl-banner-ad-list" style="margin-bottom:28px;">Banner Ad</div>

    <!-- FLIGHT PRICE -->
    <div class="af-section">
        <div class="af-section-title">Flight Price</div>
        <div class="af-group">
            <div class="af-price-wrap">
                <span class="af-price-prefix">USD</span>
                <input type="number" name="price" class="af-input"
                       value="<?= $flight->price ?>" placeholder="1850.50" step="0.01" min="0">
            </div>
        </div>
        <div class="af-group">
            <label class="af-label">Distance (km)</label>
            <input type="number" name="distance" class="af-input"
                   value="<?= $flight->distance ?>" placeholder="e.g. 3050" min="0">
        </div>
    </div>

    <!-- MEAL CHOICE -->
    <div class="af-section">
        <div class="af-section-title">Meal Choice</div>
        <div class="af-group">
            <textarea name="meals" class="af-textarea"><?= htmlspecialchars($flight->meals ?? '') ?></textarea>
        </div>
    </div>

<?php if ($use_stepper): ?>
    <div class="af-step-actions">
        <button type="button" class="af-btn-cancel" onclick="goStep(1)">Back</button>
        <button type="button" class="af-btn-save" onclick="goStep(3)">Next</button>
    </div>
</div>

<!-- ══ STEP 3 — Trip & People ══ -->
<div class="af-step" data-step="3">
    <div class="af-step-header">
        <div class="af-step-meta">
            <div class="af-step-title">Trip & People</div>
            <div class="af-step-sub">Tag a trip and add companions</div>
        </div>
        <div class="af-progress-ring">
            <svg width="52" height="52" viewBox="0 0 52 52">
                <circle class="af-progress-ring-bg" cx="26" cy="26" r="22"/>
                <circle class="af-progress-ring-fg" cx="26" cy="26" r="22"
                    stroke-dasharray="138.2" stroke-dashoffset="34.55"/>
            </svg>
            <div class="af-progress-label">3/4</div>
        </div>
    </div>
<?php endif; ?>

    <!-- INCLUDE IN TRIP -->
    <div class="af-section">
        <div class="af-section-title">Add to Trip</div>
        <div class="af-trip-search">
            <i class="bi bi-search af-search-icon"></i>
            <input type="text" id="tripSearchInput" class="af-input af-trip-input"
                   placeholder="Search trips..."
                   value="<?php
                       if ($flight->trip_id) {
                           foreach ($trips as $t) {
                               if ($t->id == $flight->trip_id) { echo htmlspecialchars($t->title); break; }
                           }
                       }
                   ?>">
            <input type="hidden" name="trip_id" id="tripIdHidden" value="<?= $flight->trip_id ?>">
            <div class="af-dropdown" id="tripDropdown">
                <?php foreach ($trips as $trip): ?>
                <div class="af-dropdown-item"
                     data-id="<?= $trip->id ?>"
                     data-title="<?= htmlspecialchars($trip->title) ?>"
                     data-dates="<?= date('M d, Y', strtotime($trip->start_date)) ?> · <?= date('M d, Y', strtotime($trip->end_date)) ?>">
                    <div class="item-dates"><?= date('M d, Y', strtotime($trip->start_date)) ?> · <?= date('M d, Y', strtotime($trip->end_date)) ?></div>
                    <div class="item-name"><?= htmlspecialchars($trip->title) ?></div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php
        $selTrip = null;
        if ($flight->trip_id) {
            foreach ($trips as $t) { if ($t->id == $flight->trip_id) { $selTrip = $t; break; } }
        }
        ?>
        <div id="selectedTripDisplay" class="af-selected-trip" style="<?= $selTrip ? '' : 'display:none;' ?>">
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:48px;height:48px;border-radius:8px;background:var(--blue-10);flex-shrink:0;"></div>
                <div>
                    <div class="af-selected-trip-name" id="selectedTripName"><?= $selTrip ? htmlspecialchars($selTrip->title) : '' ?></div>
                    <div class="af-selected-trip-dates" id="selectedTripDates">
                        <?= $selTrip ? date('M d, Y', strtotime($selTrip->start_date)).' · '.date('M d, Y', strtotime($selTrip->end_date)) : '' ?>
                    </div>
                </div>
            </div>
            <span class="af-remove-trip" onclick="clearTrip()"><i class="bi bi-x-lg"></i></span>
        </div>
    </div>

    <!-- BANNER AD -->
    <div class="fl-banner-ad fl-banner-ad-list" style="margin-bottom:28px;">Banner Ad</div>

    <!-- TRAVEL COMPANIONS -->
    <div class="af-section">
        <div class="af-section-title">Travel Companions</div>
        <div id="companionsContainer">
            <?php
            $comp_list = $flight->companions
                ? array_filter(array_map('trim', explode(',', $flight->companions)))
                : [''];
            foreach ($comp_list as $ci => $comp_val):
            ?>
            <div class="af-companion-row">
                <div class="af-group" style="flex:1;margin-bottom:0;">
                    <label class="af-label" style="font-size:11px;color:var(--sky-blue);">Travel Companion <?= $ci + 1 ?></label>
                    <input type="text" name="companions[]" class="af-input"
                           value="<?= htmlspecialchars($comp_val) ?>" placeholder="Firstname Lastname">
                </div>
                <button type="button" class="af-companion-remove" onclick="removeCompanionRow(this)">
                    <i class="bi bi-dash-lg"></i>
                </button>
            </div>
            <?php endforeach; ?>
        </div>
        <input type="hidden" name="companions" id="companionsHidden" value="<?= htmlspecialchars($flight->companions ?? '') ?>">
        <button type="button" class="af-add-companion-btn" onclick="addCompanionRow()">
            <i class="bi bi-plus-lg"></i> Add another travel companion
        </button>
    </div>

<?php if ($use_stepper): ?>
    <div class="af-step-actions">
        <button type="button" class="af-btn-cancel" onclick="goStep(2)">Back</button>
        <button type="button" class="af-btn-save" onclick="goStep(4)">Next</button>
    </div>
</div>

<!-- ══ STEP 4 — Memories ══ -->
<div class="af-step" data-step="4">
    <div class="af-step-header">
        <div class="af-step-meta">
            <div class="af-step-title">Memories</div>
            <div class="af-step-sub">Photos and notes to remember the flight</div>
        </div>
        <div class="af-progress-ring">
            <svg width="52" height="52" viewBox="0 0 52 52">
                <circle class="af-progress-ring-bg" cx="26" cy="26" r="22"/>
                <circle class="af-progress-ring-fg" cx="26" cy="26" r="22"
                    stroke-dasharray="138.2" stroke-dashoffset="0"/>
            </svg>
            <div class="af-progress-label">4/4</div>
        </div>
    </div>
<?php endif; ?>

    <!-- TAGS -->
    <div class="af-section">
        <div class="af-section-title">Tags</div>
        <div class="af-tags-wrap" id="tagsWrap" onclick="document.getElementById('tagTextInput').focus()">
            <input type="text" id="tagTextInput" class="af-tag-input" placeholder="Type a tag, separate by comma..">
        </div>
        <input type="hidden" name="tags" id="tagsHidden" value="<?= htmlspecialchars($flight->tags ?? '') ?>">
        <input type="hidden" name="removed_photos" id="removedPhotosHidden" value="">
    </div>

    <!-- BANNER AD -->
    <div class="fl-banner-ad fl-banner-ad-list" style="margin-bottom:28px;">Banner Ad</div>

    <!-- ADD PHOTOS -->
    <div class="af-section">
        <div class="af-section-title">Add Photos</div>
        <div class="af-photo-zone">
            <input type="file" name="photos[]" id="photosInput" multiple accept=".jpg,.jpeg,.png,.webp">
            <div class="af-photo-icon">
                <img src="<?= base_url() ?>assets/icons/icon-ionicons-filled-airplane-1.svg" style="width:48px;height:48px;">
            </div>
            <div class="af-photo-title">Upload photos or Take a Photo</div>
            <div class="af-photo-sub">JPG, JPEG, PNG and WEBP &middot; Max 4 MB each &middot; Up to 10 photos</div>
        </div>
        <div id="photoPreviewsWrap" style="display:flex;gap:12px;margin-top:12px;flex-wrap:wrap;">
            <?php
            $existingPhotos = !empty($flight->photos) ? json_decode($flight->photos, true) : [];
            foreach ($existingPhotos as $photo):
            ?>
            <div style="position:relative;width:calc(50% - 6px);border-radius:10px;overflow:hidden;" class="existing-photo">
                <img src="<?= base_url('uploads/banners/' . $photo) ?>"
                     style="width:100%;height:120px;object-fit:cover;display:block;">
                <button type="button" onclick="removeExistingPhoto(this, '<?= $photo ?>')"
                        style="position:absolute;top:6px;right:6px;width:22px;height:22px;border-radius:50%;background:rgba(0,0,0,.5);border:none;color:white;display:flex;align-items:center;justify-content:center;font-size:12px;cursor:pointer;">
                    <i class="bi bi-x"></i>
                </button>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <!-- NOTES -->
    <div class="af-section">
        <div class="af-section-title">Notes</div>
        <textarea name="notes" class="af-textarea"><?= htmlspecialchars($flight->notes ?? '') ?></textarea>
    </div>

<?php if ($use_stepper): ?>
    <div class="af-step-actions">
        <button type="button" class="af-btn-cancel" onclick="goStep(3)">Back</button>
        <button type="submit" class="af-btn-save" id="saveBtn">Save Changes</button>
    </div>
</div>

<?php else: ?>
    <!-- Normal mode actions -->
    <div class="af-actions">
        <button type="button" class="fv-btn-delete"
            onclick="if(confirm('Delete this flight?')) window.location='<?= base_url('flights/delete/' . $flight->id) ?>'">
            <img src="<?= base_url() ?>assets/icons/delete-icon.svg" style="width:16px;height:16px;"> Delete Flight
        </button>
        <button type="submit" class="af-btn-save" id="saveBtn">Save Changes</button>
    </div>
<?php endif; ?>

</form>
</div>


<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
<?php if (empty($flight->banner_photo)): ?>

    var heroMap = L.map('afHeroMap', {
    center: [20, 100],
    zoom: 2,
    zoomControl: false,
    attributionControl: false,
    dragging: false,
    scrollWheelZoom: false,
    doubleClickZoom: false,
    touchZoom: false,
    keyboard: false
});

L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '',
    maxZoom: 19
}).addTo(heroMap);


// Use coords saved from API at flight-add time — no hardcoded list
(function() {
    var dep = (<?= (float)($flight->origin_lat ?? 0) ?> && <?= (float)($flight->origin_lng ?? 0) ?>)
        ? [<?= (float)($flight->origin_lat ?? 0) ?>, <?= (float)($flight->origin_lng ?? 0) ?>]
        : null;
 
    var arr = (<?= (float)($flight->dest_lat ?? 0) ?> && <?= (float)($flight->dest_lng ?? 0) ?>)
        ? [<?= (float)($flight->dest_lat ?? 0) ?>, <?= (float)($flight->dest_lng ?? 0) ?>]
        : null;


        function getCurvePoints(start, end, segments = 80) {
    var points = [];

    var lat1 = start[0], lng1 = start[1];
    var lat2 = end[0],   lng2 = end[1];

    var offsetX = lng2 - lng1;
    var offsetY = lat2 - lat1;

    var r = Math.sqrt(offsetX * offsetX + offsetY * offsetY);

    // perpendicular vector
    var normX = -offsetY / r;
    var normY =  offsetX / r;

    // 🔥 FORCE CURVE TO TOP
    if (normY < 0) {
        normX *= -1;
        normY *= -1;
    }

    var curveHeight = r * 0.3;

    var midLng = (lng1 + lng2) / 2 + normX * curveHeight;
    var midLat = (lat1 + lat2) / 2 + normY * curveHeight;

    var control = [midLat, midLng];

    for (var i = 0; i <= segments; i++) {
        var t = i / segments;

        var lat = (1 - t)*(1 - t)*lat1 +
                  2*(1 - t)*t*control[0] +
                  t*t*lat2;

        var lng = (1 - t)*(1 - t)*lng1 +
                  2*(1 - t)*t*control[1] +
                  t*t*lng2;

        points.push([lat, lng]);
    }

    return points;
}
 
    if (dep && arr) {
        var curvePoints = getCurvePoints(dep, arr);

        L.polyline(curvePoints, {
            color: '#0057F5',
            weight: 2,
            opacity: 0.8
        }).addTo(heroMap);
        L.circleMarker(dep, {
            radius: 5, fillColor: '#0057F5', color: 'white', weight: 2, fillOpacity: 1
        }).addTo(heroMap);
        L.circleMarker(arr, {
            radius: 5, fillColor: '#F05F6E', color: 'white', weight: 2, fillOpacity: 1
        }).addTo(heroMap);
        heroMap.fitBounds(L.latLngBounds([dep, arr]).pad(0.3));
    } else if (dep) {
        heroMap.setView(dep, 5);
    } else if (arr) {
        heroMap.setView(arr, 5);
    }
})();
<?php endif; ?>

/* ── Stepper ───────────────────────────────────────────────── */
<?php if ($use_stepper): ?>
var currentStep = 1;

function goStep(n) {
    if (currentStep === 1 && n > 1) {
        var fn  = document.querySelector('input[name="flight_number"]');
        var dep = document.getElementById('depDate');
        var da  = document.getElementById('depAirport');
        var aa  = document.getElementById('arrAirport');
        if (!fn.value.trim() || !dep.value || !da.value.trim() || !aa.value.trim()) {
            fn.reportValidity(); dep.reportValidity(); da.reportValidity(); aa.reportValidity();
            return;
        }
    }
    document.querySelectorAll('.af-step').forEach(function(s){ s.classList.remove('active'); });
    document.querySelector('.af-step[data-step="'+n+'"]').classList.add('active');
    var dots = document.querySelectorAll('#stepDots .af-step-dot');
    dots.forEach(function(d, i){
        d.classList.remove('active','done');
        if (i+1 === n) d.classList.add('active');
        else if (i+1 < n) d.classList.add('done');
    });
    currentStep = n;
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
<?php endif; ?>

/* ── Datetime ──────────────────────────────────────────────── */
function buildDatetime() {
    var d  = document.getElementById('depDate').value;
    var dt = document.getElementById('depTime').value || '00:00';
    var at = document.getElementById('arrTime').value || '00:00';
    if (d) {
        document.getElementById('departure_datetime').value = d + ' ' + dt + ':00';
        document.getElementById('arrival_datetime').value   = d + ' ' + at + ':00';
    }
}
['depDate','depTime','arrTime'].forEach(function(id) {
    document.getElementById(id).addEventListener('change', buildDatetime);
});
['depAirport','arrAirport'].forEach(function(id) {
    document.getElementById(id).addEventListener('input', function() { this.value = this.value.toUpperCase(); });
});

/* ── Trip search ───────────────────────────────────────────── */
var tripItems = document.querySelectorAll('#tripDropdown .af-dropdown-item');
document.getElementById('tripSearchInput').addEventListener('input', function() {
    var val = this.value.toLowerCase();
    var dd  = document.getElementById('tripDropdown');
    var any = false;
    tripItems.forEach(function(item) {
        var show = item.querySelector('.item-name').textContent.toLowerCase().includes(val) && val;
        item.style.display = show ? 'block' : 'none';
        if (show) any = true;
    });
    dd.classList.toggle('open', any);
});
tripItems.forEach(function(item) {
    item.addEventListener('click', function() {
        document.getElementById('tripIdHidden').value            = this.dataset.id;
        document.getElementById('tripSearchInput').value         = this.dataset.title;
        document.getElementById('selectedTripDates').textContent = this.dataset.dates;
        document.getElementById('selectedTripName').textContent  = this.dataset.title;
        document.getElementById('selectedTripDisplay').style.display = 'flex';
        document.getElementById('tripDropdown').classList.remove('open');
    });
});
function clearTrip() {
    document.getElementById('tripIdHidden').value = '';
    document.getElementById('tripSearchInput').value = '';
    document.getElementById('selectedTripDisplay').style.display = 'none';
}

/* ── Tags pre-fill ─────────────────────────────────────────── */
var tagsList = [];
var tagInput = document.getElementById('tagTextInput');
var tagsWrap = document.getElementById('tagsWrap');
var existingTags = document.getElementById('tagsHidden').value;
if (existingTags) { existingTags.split(',').forEach(function(t) { if (t.trim()) addTag(t.trim()); }); }
tagInput.addEventListener('keydown', function(e) {
    if (e.key === 'Enter' || e.key === ',') {
        e.preventDefault();
        var v = this.value.trim().replace(/,/g, '');
        if (v) addTag(v);
        this.value = '';
    }
});
function addTag(val) {
    if (!val || tagsList.includes(val)) return;
    tagsList.push(val);
    var chip = document.createElement('span');
    chip.className = 'af-tag-chip';
    chip.innerHTML = val + '<span class="af-tag-x" onclick="removeTag(this,\'' + val + '\')">×</span>';
    tagsWrap.insertBefore(chip, tagInput);
    document.getElementById('tagsHidden').value = tagsList.join(',');
}
function removeTag(el, val) {
    tagsList.splice(tagsList.indexOf(val), 1);
    el.closest('.af-tag-chip').remove();
    document.getElementById('tagsHidden').value = tagsList.join(',');
}

/* ── Companions ────────────────────────────────────────────── */
var companionCount = document.querySelectorAll('#companionsContainer .af-companion-row').length;
function addCompanionRow() {
    companionCount++;
    var div = document.createElement('div');
    div.className = 'af-companion-row';
    div.innerHTML = '<div class="af-group" style="flex:1;margin-bottom:0;">' +
        '<label class="af-label" style="font-size:11px;color:var(--sky-blue);">Travel Companion ' + companionCount + '</label>' +
        '<input type="text" name="companions[]" class="af-input" placeholder="Firstname Lastname">' +
        '</div><button type="button" class="af-companion-remove" onclick="removeCompanionRow(this)"><i class="bi bi-dash-lg"></i></button>';
    document.getElementById('companionsContainer').appendChild(div);
}
function removeCompanionRow(btn) { btn.closest('.af-companion-row').remove(); }

/* ── Photo preview ─────────────────────────────────────────── */
var selectedPhotoFiles = [];
var removedPhotos = [];

function syncPhotoInput() {
    var photosInput = document.getElementById('photosInput');
    if (!photosInput) return;
    var dt = new DataTransfer();
    selectedPhotoFiles.forEach(function(file) {
        dt.items.add(file);
    });
    photosInput.files = dt.files;
}

function renderPhotoPreviews() {
    var wrap = document.getElementById('photoPreviewsWrap');
    // Keep existing photos, add new previews
    var existingDivs = wrap.querySelectorAll('.existing-photo');
    var newPreviews = [];
    selectedPhotoFiles.forEach(function(file, index) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var div = document.createElement('div');
            div.style.cssText = 'position:relative;width:calc(50% - 6px);border-radius:10px;overflow:hidden;background:var(--blue-10);';
            div.innerHTML = '<img src="' + e.target.result + '" style="width:100%;height:120px;object-fit:cover;display:block;">' +
                '<button type="button" onclick="removePhoto(' + index + ')" style="position:absolute;top:6px;right:6px;width:22px;height:22px;border-radius:50%;background:rgba(0,0,0,.5);border:none;color:white;display:flex;align-items:center;justify-content:center;font-size:12px;cursor:pointer;"><i class="bi bi-x"></i></button>';
            newPreviews.push(div);
        };
        reader.readAsDataURL(file);
    });
    // Clear and re-add existing + new
    wrap.innerHTML = '';
    existingDivs.forEach(function(div) { wrap.appendChild(div); });
    newPreviews.forEach(function(div) { wrap.appendChild(div); });
}

function setSelectedPhotoFiles(files) {
    selectedPhotoFiles = Array.from(files).slice(0, 10);
    syncPhotoInput();
    renderPhotoPreviews();
    if (files.length > 10) {
        showBadge('error', 'A maximum of 10 photos is allowed.');
    }
}

function removePhoto(index) {
    selectedPhotoFiles.splice(index, 1);
    syncPhotoInput();
    renderPhotoPreviews();
}

function removeExistingPhoto(btn, photoName) {
    removedPhotos.push(photoName);
    document.getElementById('removedPhotosHidden').value = JSON.stringify(removedPhotos);
    btn.closest('div').remove();
}

var photosInput = document.getElementById('photosInput');
if (photosInput) {
    photosInput.addEventListener('change', function() {
        setSelectedPhotoFiles(this.files);
    });
}

/* ── Close dropdowns ───────────────────────────────────────── */
document.addEventListener('click', function(e) {
    if (!e.target.closest('.af-trip-search')) document.getElementById('tripDropdown').classList.remove('open');
});

/* ── AJAX Submit ───────────────────────────────────────────── */
$('#editFlightForm').submit(function(e) {
    e.preventDefault();
    buildDatetime();
    var companions = [];
    document.querySelectorAll('input[name="companions[]"]').forEach(function(inp) {
        if (inp.value.trim()) companions.push(inp.value.trim());
    });
    document.getElementById('companionsHidden').value = companions.join(',');
    var btn = document.getElementById('saveBtn');
    btn.disabled = true;
    btn.textContent = 'Saving...';
    var formData = new FormData(this);
    $.ajax({
        url:         '<?= base_url('flights/update/' . $flight->id) ?>',
        type:        'POST',
        data:        formData,
        processData: false,
        contentType: false,
        dataType:    'json',
        success: function(res) {
            if (res.status === 'success') {
                showAlert.success('Flight Updated! ✈️', 'Your flight has been updated.', res.redirect);
            } else {
                showAlert.error('Error', res.message || 'Something went wrong.');
                btn.disabled = false; btn.textContent = 'Save Changes';
            }
        },
        error: function() {
            showAlert.error('Error', 'Could not save. Please try again.');
            btn.disabled = false; btn.textContent = 'Save Changes';
        }
    });
});
</script><script>
document.addEventListener('DOMContentLoaded', function() {
    const carousel = document.getElementById('afCarousel');
    if (!carousel) return;
    const items = carousel.querySelectorAll('.fv-carousel-item');
    const dots = carousel.querySelectorAll('.fv-carousel-dot');
    const prevBtn = document.getElementById('afPrevBtn');
    const nextBtn = document.getElementById('afNextBtn');
    let currentIndex = 0;
    let autoSlideInterval;
    function updateCarousel() {
        items.forEach((item, index) => {
            item.classList.toggle('active', index === currentIndex);
        });
        dots.forEach((dot, index) => {
            dot.classList.toggle('active', index === currentIndex);
        });
        carousel.scrollLeft = currentIndex * carousel.clientWidth;
    }
    function nextSlide() {
        currentIndex = (currentIndex + 1) % items.length;
        updateCarousel();
    }
    function prevSlide() {
        currentIndex = (currentIndex - 1 + items.length) % items.length;
        updateCarousel();
    }
    function goToSlide(index) {
        currentIndex = index;
        updateCarousel();
    }
    prevBtn.addEventListener('click', prevSlide);
    nextBtn.addEventListener('click', nextSlide);
    dots.forEach((dot, index) => {
        dot.addEventListener('click', () => goToSlide(index));
    });
    // Auto slide
    function startAutoSlide() {
        autoSlideInterval = setInterval(nextSlide, 3000);
    }
    function stopAutoSlide() {
        clearInterval(autoSlideInterval);
    }
    carousel.addEventListener('mouseenter', stopAutoSlide);
    carousel.addEventListener('mouseleave', startAutoSlide);
    startAutoSlide();
    updateCarousel();
});
</script>
