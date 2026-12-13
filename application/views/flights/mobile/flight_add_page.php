<?php
// Read stepper preference from session
$use_stepper = $this->session->userdata('fl_step_form') ? true : false;
?>
<link rel="stylesheet" href="<?= base_url() ?>assets/css/flight/flight-mobile.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<?php if ($use_stepper): ?>
<!-- ══ STEPPER STYLES ══ -->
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

@keyframes spin { to { transform: translateY(-50%) rotate(360deg); } }
</style>
<?php endif; ?>

<!-- EDIT TOP BAR -->
<div class="fe-top-bar">
    <a href="<?= base_url('flights') ?>" class="af-back">
        <img src="<?= base_url() ?>assets/icons/back-icon.svg" style="width:20px;height:20px;">
        <span><span style="font-weight:700;"> Add Flight</span></span>
    </a>
</div>

<!-- HERO MAP -->
<div class="af-hero" id="afHero">
    <div id="afHeroMap" style="width:100%;height:100%;position:absolute;inset:0;z-index:0;"></div>
    <div class="af-hero-dots">
        <div class="af-hero-dot active"></div>
        <div class="af-hero-dot"></div>
        <div class="af-hero-dot"></div>
    </div>
</div>

<div class="af-card">

<?php if ($use_stepper): ?>
<!-- ══ STEPPER DOTS ══ -->
<div class="af-step-dots" id="stepDots">
    <div class="af-step-dot active"></div>
    <div class="af-step-dot"></div>
    <div class="af-step-dot"></div>
    <div class="af-step-dot"></div>
</div>
<?php endif; ?>

<form id="addFlightForm" enctype="multipart/form-data">

<?php if ($use_stepper): ?>
<!-- ══════════════════════════════════════════════
     STEP 1 — Flight & Route
══════════════════════════════════════════════ -->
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
                    stroke-dasharray="138.2" stroke-dashoffset="103.65" id="ring1"/>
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
                <div style="position:relative;">
                    <input type="text" name="flight_number" id="flightNoInput"
                        class="af-input" placeholder="e.g. EK312, SJ5054" required
                        style="text-transform:uppercase;">
                    <!-- Spinner shown while fetching -->
                    <div id="fetchSpinner" style="display:none;position:absolute;right:12px;top:50%;
                        transform:translateY(-50%);width:16px;height:16px;border:2px solid var(--border);
                        border-top-color:var(--sky-blue);border-radius:50%;animation:spin .6s linear infinite;">
                    </div>
                </div>
                <div id="flightStatusBadge" style="display:none;margin-top:8px;"></div>
            </div>


            <div class="af-group">
                <label class="af-label">Departure Date <span class="req">*</span></label>
                <input type="date" id="depDate" class="af-input" required>
            </div>
        </div>
        <div class="af-row">
            <div class="af-group">
                <label class="af-label">Departure Time</label>
                <input type="time" id="depTime" class="af-input">
            </div>
            <div class="af-group">
                <label class="af-label">Arrival Time</label>
                <input type="time" id="arrTime" class="af-input">
            </div>
        </div>
        <input type="hidden" name="departure_datetime" id="departure_datetime">
        <input type="hidden" name="arrival_datetime"   id="arrival_datetime">

        <!-- ADD THESE 4 -->
        <input type="hidden" name="origin_lat" id="originLat">
        <input type="hidden" name="origin_lng" id="originLng">
        <input type="hidden" name="dest_lat"   id="destLat">
        <input type="hidden" name="dest_lng"   id="destLng">

        <div class="af-row">
            <div class="af-group">
                <label class="af-label">Departure Airport <span class="req">*</span></label>
                <input type="text" name="departure_airport" id="depAirport" class="af-input"
                       placeholder="e.g. MNL" required maxlength="10" style="text-transform:uppercase;">
            </div>
            <div class="af-group">
                <label class="af-label">Arrival Airport <span class="req">*</span></label>
                <input type="text" name="arrival_airport" id="arrAirport" class="af-input"
                       placeholder="e.g. NRT" required maxlength="10" style="text-transform:uppercase;">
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
            <input type="text" name="airline" class="af-input" placeholder="Philippine Airlines">
        </div>
        <div class="af-row">
            <div class="af-group">
                <label class="af-label">Aircraft Type</label>
                <input type="text" name="aircraft" class="af-input" placeholder="Airbus A321">
            </div>
            <div class="af-group">
                <label class="af-label">Registration</label>
                <input type="text" name="registration" class="af-input" placeholder="RP-C7772">
            </div>
        </div>
        <div class="af-note" id="aircraftNote">
            <img src="<?= base_url() ?>assets/icons/icon-ionicons-filled-airplane-2.svg" style="width:16px;height:16px;flex-shrink:0;">
            <span id="aircraftNoteText">Aircraft info loaded.</span>
            <span class="af-note-x" onclick="this.closest('.af-note').classList.remove('show')">
                <i class="bi bi-x-lg"></i>
            </span>
        </div>
    </div>

    <!-- TERMINAL INFO -->
    <div class="af-section">
        <div class="af-section-title">Terminal Info</div>
        <div class="af-row">
            <div class="af-group">
                <label class="af-label">Departure Terminal</label>
                <input type="text" name="departure_terminal" class="af-input" placeholder="e.g. Terminal 1 - NAIA">
            </div>
            <div class="af-group">
                <label class="af-label">Arrival Terminal</label>
                <input type="text" name="arrival_terminal" class="af-input" placeholder="e.g. Terminal 2 - Narita">
            </div>
        </div>
    </div>

<?php if ($use_stepper): ?>
    <div class="af-step-actions">
        <a href="<?= base_url('flights') ?>" class="af-btn-cancel">Cancel</a>
        <button type="button" class="af-btn-save" onclick="goStep(2)">Next</button>
    </div>
</div>

<!-- ══════════════════════════════════════════════
     STEP 2 — Seat & Class
══════════════════════════════════════════════ -->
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
                    stroke-dasharray="138.2" stroke-dashoffset="69.1" id="ring2"/>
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
                <input type="text" name="seat_number" class="af-input" placeholder="13A">
            </div>
            <div class="af-group">
                <label class="af-label">Seat Position</label>
                <select name="seat_position" class="af-select">
                    <option value="">— Select —</option>
                    <option value="window">Window</option>
                    <option value="middle">Middle</option>
                    <option value="aisle">Aisle</option>
                </select>
            </div>
        </div>
        <div class="af-group">
            <label class="af-label">Class</label>
            <select name="cabin_class" class="af-select">
                <option value="">— Select —</option>
                <option value="economy">Economy</option>
                <option value="premium">Premium Economy</option>
                <option value="business">Business Class</option>
                <option value="first">First Class</option>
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
                <input type="number" name="price" class="af-input" placeholder="1850.50" step="0.01" min="0">
            </div>
        </div>
        <div class="af-group">
            <label class="af-label">Distance (km)</label>
            <input type="number" name="distance" class="af-input" placeholder="e.g. 3050" min="0">
        </div>
    </div>

    <!-- MEAL CHOICE -->
    <div class="af-section">
        <div class="af-section-title">Meal Choice</div>
        <div class="af-group">
            <textarea name="meals" class="af-textarea"
                placeholder="Pork Adobo with Steamed Rice, Chicken Inasal with Steamed Rice"></textarea>
        </div>
    </div>

<?php if ($use_stepper): ?>
    <div class="af-step-actions">
        <button type="button" class="af-btn-cancel" onclick="goStep(1)">Back</button>
        <button type="button" class="af-btn-save" onclick="goStep(3)">Next</button>
    </div>
</div>

<!-- ══════════════════════════════════════════════
     STEP 3 — Trip & People
══════════════════════════════════════════════ -->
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
                    stroke-dasharray="138.2" stroke-dashoffset="34.55" id="ring3"/>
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
            <input type="text" id="tripSearchInput" class="af-input af-trip-input" placeholder="Search trips...">
            <input type="hidden" name="trip_id" id="tripIdHidden">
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
        <div id="selectedTripDisplay" class="af-selected-trip" style="display:none;">
            <div style="display:flex;align-items:center;gap:12px;">
                <div style="width:48px;height:48px;border-radius:8px;background:var(--blue-10);flex-shrink:0;"></div>
                <div>
                    <div class="af-selected-trip-name" id="selectedTripName"></div>
                    <div class="af-selected-trip-dates" id="selectedTripDates"></div>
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
            <div class="af-companion-row">
                <div class="af-group" style="flex:1;margin-bottom:0;">
                    <label class="af-label" style="font-size:11px;color:var(--sky-blue);">Travel Companion 1</label>
                    <input type="text" name="companions[]" class="af-input" placeholder="Firstname Lastname">
                </div>
                <button type="button" class="af-companion-remove" onclick="removeCompanionRow(this)">
                    <i class="bi bi-dash-lg"></i>
                </button>
            </div>
        </div>
        <input type="hidden" name="companions" id="companionsHidden">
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

<!-- ══════════════════════════════════════════════
     STEP 4 — Memories
══════════════════════════════════════════════ -->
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
                    stroke-dasharray="138.2" stroke-dashoffset="0" id="ring4"/>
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
        <input type="hidden" name="tags" id="tagsHidden">
    </div>

    <!-- BANNER AD -->
    <div class="fl-banner-ad fl-banner-ad-list" style="margin-bottom:28px;">Banner Ad</div>

    <!-- ADD PHOTOS -->
    <div class="af-section">
        <div class="af-section-title">Add Photos</div>
        <div class="af-photo-zone" id="photoZone">
            <input type="file" name="photos[]" id="photosInput" multiple accept=".jpg,.jpeg,.png,.webp">
            <div class="af-photo-icon">
                <img src="<?= base_url() ?>assets/icons/icon-ionicons-filled-airplane-1.svg" style="width:48px;height:48px;">
            </div>
            <div class="af-photo-title">Upload photos or Take a Photo</div>
            <div class="af-photo-sub">JPG, JPEG, PNG and WEBP &middot; Max 4 MB each &middot; Up to 10 photos</div>
        </div>
        <div id="photoPreviewsWrap" style="display:flex;gap:12px;margin-top:12px;flex-wrap:wrap;"></div>
    </div>

    <!-- NOTES -->
    <div class="af-section">
        <div class="af-section-title">Notes</div>
        <textarea name="notes" class="af-textarea" placeholder="Add any notes about this flight..."></textarea>
    </div>

<?php if ($use_stepper): ?>
    <div class="af-step-actions">
        <button type="button" class="af-btn-cancel" onclick="goStep(3)">Back</button>
        <button type="submit" class="af-btn-save" id="saveBtn">Save</button>
    </div>
</div>

<?php else: ?>
    <!-- Normal mode actions -->
    <div class="af-actions">
        <a href="<?= base_url('flights') ?>" class="af-btn-cancel">Cancel</a>
        <button type="submit" class="af-btn-save" id="saveBtn">Save</button>
    </div>
<?php endif; ?>


</form>
</div>


<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
/* ── Hero map ──────────────────────────────────────────────── */
var heroMap = L.map('afHeroMap', {
    center: [0, 120], zoom: 2,
    zoomControl: false, attributionControl: false,
    dragging: false, scrollWheelZoom: false,
    doubleClickZoom: false, touchZoom: false, keyboard: false
});
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '', maxZoom: 19 }).addTo(heroMap);
var heroDepMarker = null, heroArrMarker = null, heroLine = null;



/* ── Stepper ───────────────────────────────────────────────── */
<?php if ($use_stepper): ?>
var currentStep = 1;
var totalSteps  = 4;

function goStep(n) {
    // Validate step 1 required fields before leaving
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
    // Update dots
    var dots = document.querySelectorAll('#stepDots .af-step-dot');
    dots.forEach(function(d, i){
        d.classList.remove('active','done');
        if (i+1 === n) d.classList.add('active');
        else if (i+1 < n) d.classList.add('done');
    });
    currentStep = n;
    window.scrollTo({ top: 0, behavior: 'smooth' });
    // Invalidate map size on step 1
    if (n === 1) { setTimeout(function(){ heroMap.invalidateSize(); }, 100); }
}
<?php endif; ?>

/* ── Datetime ──────────────────────────────────────────────── */
function buildDatetime() {
    var d  = document.getElementById('depDate').value;
    var dt = document.getElementById('depTime').value  || '00:00';
    var at = document.getElementById('arrTime').value  || '00:00';
    if (d) {
        document.getElementById('departure_datetime').value = d + ' ' + dt + ':00';
        document.getElementById('arrival_datetime').value   = d + ' ' + at + ':00';
    }
}
['depDate','depTime','arrTime'].forEach(function(id) {
    document.getElementById(id).addEventListener('change', buildDatetime);
});

/* ── Airport uppercase + route check ──────────────────────── */
['depAirport','arrAirport'].forEach(function(id) {
    document.getElementById(id).addEventListener('input', function() { this.value = this.value.toUpperCase(); });
    document.getElementById(id).addEventListener('blur',  function() { checkRoute(); updateHeroMap(); });
});

function checkRoute() {
    var dep = document.getElementById('depAirport').value.trim();
    var arr = document.getElementById('arrAirport').value.trim();
    if (dep.length < 2 || arr.length < 2) return;
    $.post('<?= base_url('flights/route_check') ?>', { departure_airport: dep, arrival_airport: arr }, function(res) {
        var note = document.getElementById('routeNote');
        var txt  = document.getElementById('routeNoteText');
        if (res.count > 0) {
            txt.textContent = 'You have flown this route ' + res.count + ' time' + (res.count > 1 ? 's' : '') +
                '! That is equal to ' + (res.distance || 0) + ' km total.';
            note.classList.add('show');
        } else { note.classList.remove('show'); }
    }, 'json').fail(function(){});
}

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

/* ── Tags ──────────────────────────────────────────────────── */
var tagsList = [];
var tagInput = document.getElementById('tagTextInput');
var tagsWrap = document.getElementById('tagsWrap');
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
var companionCount = 1;
function addCompanionRow() {
    companionCount++;
    var div = document.createElement('div');
    div.className = 'af-companion-row';
    div.innerHTML = '<div class="af-group" style="flex:1;margin-bottom:0;">' +
        '<label class="af-label" style="font-size:11px;color:var(--sky-blue);">Travel Companion ' + companionCount + '</label>' +
        '<input type="text" name="companions[]" class="af-input" placeholder="Firstname Lastname">' +
        '</div>' +
        '<button type="button" class="af-companion-remove" onclick="removeCompanionRow(this)"><i class="bi bi-dash-lg"></i></button>';
    document.getElementById('companionsContainer').appendChild(div);
}
function removeCompanionRow(btn) { btn.closest('.af-companion-row').remove(); }

/* ── Photo preview ─────────────────────────────────────────── */
var selectedPhotoFiles = [];
 
function syncPhotoInput() {
    var photosInput = document.getElementById('photosInput');
    var dt = new DataTransfer();
    selectedPhotoFiles.forEach(function(file) {
        dt.items.add(file);
    });
    photosInput.files = dt.files;
}

function renderPhotoPreviews() {
    var wrap = document.getElementById('photoPreviewsWrap');
    wrap.innerHTML = '';

    selectedPhotoFiles.forEach(function(file, index) {
        var reader = new FileReader();
        reader.onload = function(e) {
            var div = document.createElement('div');
            div.style.cssText = 'position:relative;width:calc(50% - 6px);border-radius:10px;overflow:hidden;background:var(--blue-10);';
            div.innerHTML = '<img src="' + e.target.result + '" style="width:100%;height:120px;object-fit:cover;display:block;">' +
                '<button type="button" onclick="removePhoto(' + index + ')" style="position:absolute;top:6px;right:6px;width:22px;height:22px;border-radius:50%;background:rgba(0,0,0,.5);border:none;color:white;display:flex;align-items:center;justify-content:center;font-size:12px;cursor:pointer;"><i class="bi bi-x"></i></button>';
            wrap.appendChild(div);
        };
        reader.readAsDataURL(file);
    });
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
$('#addFlightForm').submit(function(e) {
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
        url:         '<?= base_url('flights/store') ?>',
        type:        'POST',
        data:        formData,
        processData: false,
        contentType: false,
        dataType:    'json',
        success: function(res) {
            if (res.status === 'success') {
                showAlert.success('Flight Added! ✈️', 'Your flight has been saved.', res.redirect);
            } else {
                showAlert.error('Error', res.message || 'Something went wrong.');
                btn.disabled = false; btn.textContent = 'Save';
            }
        },
        error: function() {
            showAlert.error('Error', 'Could not save. Please try again.');
            btn.disabled = false; btn.textContent = 'Save';
        }
    });
});
</script>

<script>
/* ══ Hero map helpers ══════════════════════════════════════════ */
 
// Layers stored so we can clear & redraw on each fetch
var heroDepMarker  = null;
var heroArrMarker  = null;
var heroLiveMarker = null;
var heroLine       = null;
 
// Plane SVG icon pointing in a given heading
function planeIcon(heading) {
    heading = heading || 0;
    return L.divIcon({
        className: '',
        html: '<div style="transform:rotate(' + heading + 'deg);font-size:20px;line-height:1;">✈️</div>',
        iconSize:   [24, 24],
        iconAnchor: [12, 12]
    });
}
 
// Draw arc midpoint (lifts the route line so it looks curved)
function arcMid(depC, arrC) {
    var lat1 = depC[0], lng1 = depC[1];
    var lat2 = arrC[0], lng2 = arrC[1];

    var offsetX = lng2 - lng1;
    var offsetY = lat2 - lat1;

    var r = Math.sqrt(offsetX * offsetX + offsetY * offsetY);

    var theta = Math.atan2(offsetY, offsetX);

    var thetaOffset = Math.PI / 4; // curve strength (increase for more curve)

    var r2 = r / 2 / Math.cos(thetaOffset);

    var midLng = r2 * Math.cos(theta + thetaOffset) + lng1;
    var midLat = r2 * Math.sin(theta + thetaOffset) + lat1;

    return [midLat, midLng];
}


function getCurvePoints(start, end, segments = 80) {
    var points = [];

    // Control point (curvature)
    var lat1 = start[0], lng1 = start[1];
    var lat2 = end[0],   lng2 = end[1];

    var offsetX = lng2 - lng1;
    var offsetY = lat2 - lat1;

    var r = Math.sqrt(offsetX * offsetX + offsetY * offsetY);
    var theta = Math.atan2(offsetY, offsetX);

    // 🔥 adjust this for curve strength
    var thetaOffset = Math.PI / 5;

    var r2 = r / 2 / Math.cos(thetaOffset);

    var midLng = r2 * Math.cos(theta + thetaOffset) + lng1;
    var midLat = r2 * Math.sin(theta + thetaOffset) + lat1;

    var control = [midLat, midLng];

    // Quadratic Bezier curve
    for (var i = 0; i <= segments; i++) {
        var t = i / segments;

        var lat = (1 - t)*(1 - t)*start[0] +
                  2*(1 - t)*t*control[0] +
                  t*t*end[0];

        var lng = (1 - t)*(1 - t)*start[1] +
                  2*(1 - t)*t*control[1] +
                  t*t*end[1];

        points.push([lat, lng]);
    }

    return points;
}
 
// Updated updateHeroMap — uses API-supplied coords, no hardcoded list
function updateHeroMap(depC, arrC, liveC, heading) {
 
    // Clear previous layers
    [heroDepMarker, heroArrMarker, heroLiveMarker, heroLine].forEach(function(l) {
        if (l) heroMap.removeLayer(l);
    });
    heroDepMarker = heroArrMarker = heroLiveMarker = heroLine = null;
 
    if (!depC || !arrC) return;
 
    // Origin pin (blue)
    heroDepMarker = L.circleMarker(depC, {
        radius: 6, fillColor: '#0057F5', color: '#fff', weight: 2, fillOpacity: 1
    }).addTo(heroMap);
 
    // Destination pin (red)
    heroArrMarker = L.circleMarker(arrC, {
        radius: 6, fillColor: '#F05F6E', color: '#fff', weight: 2, fillOpacity: 1
    }).addTo(heroMap);
 
    // Curved route line
    var mid = arcMid(depC, arrC);
    var curvePoints = getCurvePoints(depC, arrC);

    heroLine = L.polyline(curvePoints, {
        color: '#0057F5',
        weight: 2,
        opacity: 0.8,
        smoothFactor: 1
    }).addTo(heroMap);
 
    // Live aircraft pin (only when airborne)
    if (liveC) {
        heroLiveMarker = L.marker(liveC, { icon: planeIcon(heading) }).addTo(heroMap);
    }
 
    // Fit map to show both airports
    heroMap.fitBounds(L.latLngBounds([depC, arrC]).pad(0.3));
}
 
 
/* ══ Flight Fetch & Auto-fill ══════════════════════════════════ */
(function () {
 
    var flightIn = document.getElementById('flightNoInput');
    var depDate  = document.getElementById('depDate');
    var spinner  = document.getElementById('fetchSpinner');
    var badge    = document.getElementById('flightStatusBadge');
    var photosInput = document.getElementById('photosInput');
 
    function tryFetchFlight() {
        if (!IS_PRO_USER) {
            if (flightIn.value.trim().length >= 3 && depDate.value) {
                showBadge('error', 'Flight lookup is available for Pro users only.');
            }
            return;
        }
        if (flightIn.value.trim().length >= 3 && depDate.value) {
            doFetch();
        }
    }

    // Auto-fetch when user clicks outside (blur) or changes the date
    flightIn.addEventListener('blur', tryFetchFlight);
    depDate.addEventListener('change', tryFetchFlight);
 
    // Uppercase as user types
    flightIn.addEventListener('input', function () {
        this.value = this.value.toUpperCase();
    });
 
    function doFetch() {
        var flightNo = flightIn.value.trim().toUpperCase();
        var flightDate = depDate.value;
        if (!flightNo || flightNo.length < 3 || !flightDate) {
            if (IS_PRO_USER && flightNo && flightNo.length >= 3 && !flightDate) {
                showBadge('error', 'Please select a departure date to fetch flight details.');
            }
            return;
        }
 
        spinner.style.display = 'block';
        badge.style.display   = 'none';
 
        $.ajax({
            url:      '<?= base_url('flights/get_flight_ajax') ?>',
            type:     'POST',
            data:     { flight_no: flightNo, flight_date: flightDate },
            dataType: 'json',
            success: function (res) {
                spinner.style.display = 'none';
                if (res.status !== 'success') {
                    showBadge('error', '✈️ ' + (res.message || 'Flight not found.'));
                    return;
                }
                fillForm(res.data);
                showBadge('success', '✅ ' + res.data.ident + ' — ' + res.data.status_text);
            },
            error: function () {
                spinner.style.display = 'none';
                showBadge('error', '⚠️ Network error. Please try again.');
            }
        });
    }
 
    function fillForm(d) {
 
        function set(selector, value, force) {
            if (value === null || value === undefined || value === '') return;
            var el = document.querySelector(selector);
            if (!el) return;
            if (force || !el.value.trim()) el.value = value;
        }
 
        // Airline & Aircraft
        set('input[name="airline"]',      d.airline_name || d.airline, true);
        set('input[name="aircraft"]',     d.aircraft,                  true);
        set('input[name="registration"]', d.registration,              true);

 
        // Route airports
        set('#depAirport', d.departure_airport, true);
        set('#arrAirport', d.arrival_airport,   true);
 
        // Dates & times
        set('#depDate', d.dep_date, true);
        set('#depTime', d.dep_time, true);
        set('#arrTime', d.arr_time, true);
 
        // Terminal & gate
        if (d.departure_terminal || d.gate_origin) {
            var depTerm = [d.departure_terminal, d.gate_origin ? 'Gate ' + d.gate_origin : '']
                            .filter(Boolean).join(' · ');
            set('input[name="departure_terminal"]', depTerm, true);
        }
        if (d.arrival_terminal || d.gate_destination) {
            var arrTerm = [d.arrival_terminal, d.gate_destination ? 'Gate ' + d.gate_destination : '']
                            .filter(Boolean).join(' · ');
            set('input[name="arrival_terminal"]', arrTerm, true);
        }
 
        // Distance
        // Distance
        set('input[name="distance"]', d.distance_km, true);

        // ADD THESE — airport coordinates from API
        set('#originLat', d.origin_lat, true);
        set('#originLng', d.origin_lng, true);
        set('#destLat',   d.dest_lat,   true);
        set('#destLng',   d.dest_lng,   true);
        // Rebuild hidden datetime fields
        buildDatetime();
 
        // ── Update hero map using API coords (no hardcoded list!) ──
        var depC  = (d.origin_lat && d.origin_lng) ? [d.origin_lat, d.origin_lng] : null;
        var arrC  = (d.dest_lat   && d.dest_lng)   ? [d.dest_lat,   d.dest_lng]   : null;
        var liveC = (d.live_lat   && d.live_lng)   ? [d.live_lat,   d.live_lng]   : null;
        updateHeroMap(depC, arrC, liveC, d.heading);
 
        // Route check note (how many times flown this route)
        checkRoute();
 
        // Aircraft note
        if (d.aircraft || d.registration) {
            var parts = [];
            if (d.aircraft)       parts.push(d.aircraft);
            if (d.registration)   parts.push('Reg: ' + d.registration);
            if (d.filed_altitude) parts.push('FL' + d.filed_altitude);
            if (d.filed_airspeed) parts.push(d.filed_airspeed + ' kts');
            var an = document.getElementById('aircraftNote');
            var at = document.getElementById('aircraftNoteText');
            if (an && at) { at.textContent = parts.join(' · '); an.classList.add('show'); }
        }
    }
 
    function showBadge(type, msg) {
        badge.style.cssText = [
            'display:block',
            'padding:8px 12px',
            'border-radius:8px',
            'font-size:13px',
            'font-weight:500',
            'margin-top:8px',
            type === 'success'
                ? 'background:rgba(40,167,69,.12);color:#1e7e34;border:1px solid rgba(40,167,69,.25);'
                : 'background:rgba(220,53,69,.10);color:#c0392b;border:1px solid rgba(220,53,69,.2);'
        ].join(';');
        badge.textContent = msg;
        if (type === 'success') setTimeout(function () { badge.style.display = 'none'; }, 4000);
    }
 
})();
</script>