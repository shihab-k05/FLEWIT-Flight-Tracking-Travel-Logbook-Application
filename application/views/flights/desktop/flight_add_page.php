<link rel="stylesheet" href="<?= base_url() ?>assets/css/flight/flights.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />



<!-- TOP BAR -->
<div class="fe-top-bar">
    <a href="<?= base_url('flights') ?>" class="af-back">
        <img src="<?= base_url() ?>assets/icons/back-icon.svg" style="width:20px;height:20px;">
        <span><span style="font-weight:700;"> <?= lang('add_flight_title') ?></span></span>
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

    <?php $enableStepByStep = $this->session->userdata('fl_step_form'); ?>

    <!-- Step indicator: only rendered when step mode is ON -->
    <?php if ($enableStepByStep): ?>
        <div class="af-step-indicator" id="afStepIndicator" style="display:block;">
            <svg viewBox="0 0 44 44" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <linearGradient id="siGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" style="stop-color:#0057F5" />
                        <stop offset="100%" style="stop-color:#00B4D8" />
                    </linearGradient>
                </defs>
                <circle class="si-track" cx="22" cy="22" r="18" />
                <circle class="si-progress" cx="22" cy="22" r="18"
                    id="siProgressCircle"
                    stroke-dasharray="113.1"
                    stroke-dashoffset="84.8" />
            </svg>
            <div class="si-text" id="siText">1/4</div>
        </div>
    <?php endif; ?>

    <form id="addFlightForm" enctype="multipart/form-data">

        <!-- ══════════════════════════════════════════
     SECTION 1 — Flight & Route
══════════════════════════════════════════ -->
        <div class="af-step-block" data-step="1">
            <span class="af-step-label"><?= lang('af_s1_title') ?></span>
            <span class="af-step-label-sub"><?= lang('af_s1_sub') ?></span>

            <div class="af-section-title"><?= lang('af_flight_details') ?></div>

            <div class="af-row">
                <div class="fl-field">
                    <input type="text" name="flight_number" id="flightNoInput"
                        placeholder=" " required autocomplete="off"
                        style="text-transform:uppercase;">
                    <label><?= lang('af_flight_number') ?> <span class="req">*</span></label>
                    <div id="fetchSpinner" style="display:none;position:absolute;right:14px;top:50%;
                transform:translateY(-50%);width:16px;height:16px;border:2px solid #E0E6EF;
                border-top-color:#0071CE;border-radius:50%;animation:spin .6s linear infinite;z-index:2;"></div>
                    <div id="flightStatusBadge" style="display:none;margin-top:8px;font-size:13px;font-weight:500;padding:8px 12px;border-radius:8px;"></div>
                </div>
                <div class="fl-field">
                    <input type="date" id="depDate" placeholder=" " required>
                    <label><?= lang('af_dep_date') ?> <span class="req">*</span></label>
                </div>
            </div>

            <div class="af-row">
                <div class="fl-field">
                    <input type="time" id="depTime" placeholder=" ">
                    <label><?= lang('af_dep_time') ?></label>
                </div>
                <div class="fl-field">
                    <input type="time" id="arrTime" placeholder=" ">
                    <label><?= lang('af_arr_time') ?></label>
                </div>
            </div>

            <input type="hidden" name="departure_datetime" id="departure_datetime">
            <input type="hidden" name="arrival_datetime" id="arrival_datetime">
            <input type="hidden" name="origin_lat" id="originLat">
            <input type="hidden" name="origin_lng" id="originLng">
            <input type="hidden" name="dest_lat" id="destLat">
            <input type="hidden" name="dest_lng" id="destLng">

            <div class="af-row">
                <div class="fl-field">
                    <input type="text" name="departure_airport" id="depAirport"
                        placeholder=" " required maxlength="10"
                        autocomplete="off" style="text-transform:uppercase;">
                    <label><?= lang('af_dep_airport') ?> <span class="req">*</span></label>
                </div>
                <div class="fl-field">
                    <input type="text" name="arrival_airport" id="arrAirport"
                        placeholder=" " required maxlength="10"
                        autocomplete="off" style="text-transform:uppercase;">
                    <label><?= lang('af_arr_airport') ?> <span class="req">*</span></label>
                </div>
            </div>

            <div class="af-note" id="routeNote">
                <img src="<?= base_url() ?>assets/icons/flight-icon.svg" style="width:20px;height:20px;flex-shrink:0;">
                <span id="routeNoteText" style="color: #626262;"></span>
                <span class="af-note-x" onclick="this.closest('.af-note').classList.remove('show')"><i class="bi bi-x-lg"></i></span>
            </div>

            <div class="af-section-title" style="margin-top:24px;"><?= lang('af_airline_details') ?></div>

            <div class="fl-field">
                <input type="text" name="airline" placeholder=" " autocomplete="off">
                <label><?= lang('af_airline') ?></label>
            </div>

            <div class="af-row">
                <div class="fl-field">
                    <input type="text" name="aircraft" placeholder=" " autocomplete="off">
                    <label><?= lang('af_aircraft_type') ?></label>
                </div>
                <div class="fl-field">
                    <input type="text" name="registration" placeholder=" " autocomplete="off">
                    <label><?= lang('af_registration') ?></label>
                </div>
            </div>

            <div class="af-note" id="aircraftNote">
                <img src="<?= base_url() ?>assets/icons/flight-icon.svg" style="width:20px;height:20px;flex-shrink:0;">
                <span id="aircraftNoteText" style="color: #626262;"></span>
                <span class="af-note-x" onclick="this.closest('.af-note').classList.remove('show')"><i class="bi bi-x-lg"></i></span>
            </div>
        </div>


        <!-- ══════════════════════════════════════════
     SECTION 2 — Seat & Class
══════════════════════════════════════════ -->
        <div class="af-step-block" data-step="2">
            <span class="af-step-label"><?= lang('af_s2_title') ?></span>
            <span class="af-step-label-sub"><?= lang('af_s2_sub') ?></span>

            <div class="af-section-title"><?= lang('af_seat_cabin') ?></div>

            <div class="af-row">
                <div class="fl-field">
                    <input type="text" name="seat_number" placeholder=" " autocomplete="off">
                    <label><?= lang('af_seat_number') ?></label>
                </div>
                <div class="cs-field" id="seatPositionField">
                    <div class="cs-field-trigger" tabindex="0"></div>
                    <label class="cs-field-label"><?= lang('af_seat_position') ?></label>
                    <input type="hidden" name="seat_position" id="seatPositionSelect" value="">
                    <div class="cs-dropdown">
                        <div class="cs-option" data-value=""><?= lang('af_opt_none') ?></div>
                        <div class="cs-option" data-value="window"><?= lang('af_opt_window') ?></div>
                        <div class="cs-option" data-value="middle"><?= lang('af_opt_middle') ?></div>
                        <div class="cs-option" data-value="aisle"><?= lang('af_opt_aisle') ?></div>
                    </div>
                </div>
            </div>

            <div class="cs-field" id="cabinClassField">
                <div class="cs-field-trigger" tabindex="0"></div>
                <label class="cs-field-label"><?= lang('af_class') ?></label>
                <input type="hidden" name="cabin_class" id="cabinClassSelect" value="">
                <div class="cs-dropdown">
                    <div class="cs-option" data-value=""><?= lang('af_opt_none') ?></div>
                    <div class="cs-option" data-value="economy"><?= lang('af_opt_economy') ?></div>
                    <div class="cs-option" data-value="premium"><?= lang('af_opt_premium') ?></div>
                    <div class="cs-option" data-value="business"><?= lang('af_opt_business') ?></div>
                    <div class="cs-option" data-value="first"><?= lang('af_opt_first') ?></div>
                    <div class="cs-option" data-value="privet-jet"><?= lang('Privet Jet') ?></div>
                </div>
            </div>

            <div class="af-section-title" style="margin-top:24px;"><?= lang('af_flight_price') ?></div>

            <div class="fp-wrapper" id="fpWrapper">
                <div class="fp-container">
                    <button type="button" class="fp-currency-trigger" id="fpCurrencyTrigger" tabindex="0">USD</button>
                    <div class="fp-currency-dropdown" id="fpCurrencyDropdown">
                        <div class="fp-currency-option selected" data-value="USD">USD</div>
                        <div class="fp-currency-option" data-value="EUR">EUR</div>
                        <div class="fp-currency-option" data-value="GBP">GBP</div>
                        <div class="fp-currency-option" data-value="JPY">JPY</div>
                        <div class="fp-currency-option" data-value="INR">INR</div>
                        <div class="fp-currency-option" data-value="AUD">AUD</div>
                    </div>
                    <div class="fp-input-group">
                        <input type="number" name="price" id="priceInput" placeholder=" " step="0.01" min="0">
                        <label class="fp-label"><?= lang('af_amount') ?></label>
                    </div>
                </div>
                <input type="hidden" name="currency" id="currencyHidden" value="USD">
            </div>

            <?php if (!is_pro_user()): ?>
                <div class="fl-banner-ad fl-banner-ad-list" style="margin-bottom:4px;">Banner Ad</div>
            <?php endif; ?>

            <!-- Meal Choice: always rendered; blurred + locked for non-pro -->
            <div class="af-section-title" style="margin-top:24px;"><?= lang('af_meal_choice') ?></div>
            <?php if (!is_pro_user()): ?>
                <div class="af-pro-gate">
                    <div>
                    <?php endif; ?>
                    <div id="mealsContainer">
                        <div class="af-meal-row">
                            <div class="fl-field">
                                <input type="text" name="meals[]" placeholder=" " autocomplete="off" <?= !is_pro_user() ? 'tabindex="-1"' : '' ?>>
                                <label><?= lang('af_meal_1') ?></label>
                            </div>
                            <button type="button" class="af-meal-remove" onclick="removeMealRow(this)" <?= !is_pro_user() ? 'tabindex="-1"' : '' ?>>
                                <i class="bi bi-dash-lg"></i>
                            </button>
                        </div>
                    </div>
                    <button type="button" class="af-add-btn" onclick="addMealRow()" <?= !is_pro_user() ? 'tabindex="-1"' : '' ?>>
                        <i class="bi bi-plus-lg"></i> <?= lang('af_add_meal') ?>
                    </button>
                    <?php if (!is_pro_user()): ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>


        <!-- ══════════════════════════════════════════
     SECTION 3 — Trip & People
══════════════════════════════════════════ -->
        <div class="af-step-block" data-step="3">
            <span class="af-step-label"><?= lang('af_s3_title') ?></span>
            <span class="af-step-label-sub"><?= lang('af_s3_sub') ?></span>

            <div class="af-section-title"><?= lang('af_include_trip') ?></div>

            <div class="af-trip-search">
                <i class="bi bi-search af-search-icon"></i>
                <div class="fl-field" style="margin-bottom:0;">
                    <input type="text" id="tripSearchInput" placeholder=" " autocomplete="off" style="padding-left:42px;">
                    <label style="left:42px;"><?= lang('af_search_trips') ?></label>
                </div>
                <input type="hidden" name="trip_id" id="tripIdHidden">
                <div class="af-dropdown" id="tripDropdown">
                    <?php foreach ($trips as $trip): ?>
                        <div class="af-dropdown-item"
                            data-id="<?= $trip->id ?>"
                            data-title="<?= htmlspecialchars($trip->title) ?>"
                            data-dates="<?= date('M d, Y', strtotime($trip->start_date)) ?> &bull; <?= date('M d, Y', strtotime($trip->end_date)) ?>">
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

            <?php if (!is_pro_user()): ?>
                <div class="fl-banner-ad fl-banner-ad-list" style="margin-top:16px;margin-bottom:4px;">Banner Ad</div>
            <?php endif; ?>

            <!-- Companions: always rendered; blurred + locked for non-pro -->
            <div class="af-section-title" style="margin-top:24px;"><?= lang('af_companions') ?></div>
            <?php if (!is_pro_user()): ?>
                <div class="af-pro-gate">
                    <div>
                    <?php endif; ?>
                    <div id="companionsContainer">
                        <div class="af-companion-row">
                            <div class="fl-field">
                                <input type="text" name="companions[]" placeholder=" " autocomplete="on" <?= !is_pro_user() ? 'tabindex="-1"' : '' ?>>
                                <label><?= lang('af_companion_1') ?></label>
                            </div>
                            <button type="button" class="af-companion-remove" onclick="removeCompanionRow(this)" <?= !is_pro_user() ? 'tabindex="-1"' : '' ?>>
                                <i class="bi bi-dash-lg"></i>
                            </button>
                        </div>
                    </div>
                    <input type="hidden" name="companions" id="companionsHidden">
                    <button type="button" class="af-add-btn" onclick="addCompanionRow()" <?= !is_pro_user() ? 'tabindex="-1"' : '' ?>>
                        <i class="bi bi-plus-lg"></i> <?= lang('af_add_companion') ?>
                    </button>
                    <?php if (!is_pro_user()): ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>


        <!-- ══════════════════════════════════════════
     SECTION 4 — Memories
══════════════════════════════════════════ -->
        <div class="af-step-block" data-step="4">
            <span class="af-step-label"><?= lang('af_s4_title') ?></span>
            <span class="af-step-label-sub"><?= lang('af_s4_sub') ?></span>

            <!-- Tags: always rendered; blurred + locked for non-pro -->
            <div class="af-section-title"><?= lang('af_tags') ?></div>
            <?php if (!is_pro_user()): ?>
                <div class="af-pro-gate">
                    <div>
                    <?php endif; ?>
                    <div class="af-tags-wrap" id="tagsWrap" onclick="<?= is_pro_user() ? "document.getElementById('tagTextInput').focus()" : '' ?>">
                        <input type="text" id="tagTextInput" autocomplete="on" class="af-tag-input" placeholder="<?= lang('af_tags_placeholder') ?>" <?= !is_pro_user() ? 'tabindex="-1" readonly' : '' ?>>
                    </div>
                    <div class="af-tags-list" id="tagsListWrap"></div>
                    <input type="hidden" name="tags" id="tagsHidden">
                    <div style="margin-bottom:14px;"></div>
                    <?php if (!is_pro_user()): ?>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!is_pro_user()): ?>
                <div class="fl-banner-ad fl-banner-ad-list" style="margin-bottom:20px;">Banner Ad</div>
            <?php endif; ?>

            <!-- Photos: always rendered; blurred for non-pro -->
            <div class="af-section-title"><?= lang('af_add_photos') ?></div>
            <?php if (!is_pro_user()): ?>
                <div class="af-pro-gate">
                    <div>
                    <?php endif; ?>
                    <div class="af-photo-zone" id="photoZone">
                        <input type="file" name="photos[]" id="photosInput" multiple accept=".jpg,.jpeg,.png,.webp" <?= !is_pro_user() ? 'tabindex="-1" disabled' : '' ?>>
                        <img src="<?= base_url() ?>assets/icons/input-bg.svg" class="af-photo-icon" alt="Upload">
                        <div class="af-photo-title"><?= lang('af_photo_title') ?></div>
                        <div class="af-photo-sub"><?= lang('af_photo_sub') ?></div>
                    </div>
                    <div id="photoUploadProgressWrap"></div>
                    <div id="photoPreviewsWrap"></div>
                    <div style="margin-bottom:14px;"></div>
                    <?php if (!is_pro_user()): ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="af-section-title"><?= lang('af_notes') ?></div>
            <div class="fl-field">
                <textarea name="notes" placeholder=" "></textarea>
                <label style="top:20px;transform:none;"><?= lang('af_notes') ?></label>
            </div>
        </div>


        <!-- ACTION BAR — rendered differently based on mode -->
        <?php if ($enableStepByStep): ?>
            <!-- Step mode: JS will control this dynamically -->
            <div class="af-actions step-first" id="afActions">
                <button type="button" class="af-btn-next" id="afNextBtn" onclick="goToNextStep()"><?= lang('btn_next') ?></button>
            </div>
        <?php else: ?>
            <!-- Normal mode: static Cancel + Save -->
            <div class="af-actions" id="afActions">
                <a style="width:48%;text-align:center;" href="<?= base_url('flights') ?>" class="af-btn-cancel"><?= lang('btn_cancel') ?></a>
                <button style="width:48%;" type="submit" class="af-btn-save" id="saveBtn"><?= lang('btn_save') ?></button>
            </div>
        <?php endif; ?>

    </form>
</div><!-- /af-card -->

<!-- Pro popover — JS moves this to document.body on init -->
<div class="af-pro-popover" id="afProPopover" style="display:none;">
    <div class="pp-bg-img"></div>
    <div class="pp-title">Don't miss out!</div>
    <div class="pp-body">Unlock meals, companions, tags, photos &amp; more with a Pro account.</div>
    <a href="<?= base_url('upgrade') ?>" class="pp-btn">Get Pro</a>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    var IS_PRO_USER = <?php echo is_pro_user() ? 'true' : 'false'; ?>;
    var ENABLE_STEP_BY_STEP = <?php echo $enableStepByStep ? 'true' : 'false'; ?>;

    var LANG = {
        saving: '<?= lang('af_saving') ?>',
        save: '<?= lang('btn_save') ?>',
        flight_added: '<?= lang('af_flight_added') ?>',
        flight_saved: '<?= lang('af_flight_saved') ?>',
        pro_only: '<?= lang('af_pro_only') ?>',
        network_error: '<?= lang('af_network_error') ?>',
        companion_label: '<?= lang('af_companion_label') ?>',
        meal_label: '<?= lang('af_meal_label') ?>',
    };

    /* ══ Pro popover ═════════════════════════════════════════════ */
    (function() {
        // Move popover to body to escape any stacking/overflow contexts
        var popover = document.getElementById('afProPopover');
        document.body.appendChild(popover);

        function showPopover(gate) {
            popover.style.display = 'block';
            popover.style.position = 'fixed';

            // Center of screen
            popover.style.top = '50%';
            popover.style.left = '50%';
            popover.style.transform = 'translate(-50%, -50%)';

            popover.style.opacity = '1';
            popover.classList.add('visible');
        }

        function hidePopover() {
            popover.style.display = 'none';
            popover.classList.remove('visible');
        }

        // Use event delegation on document — catches clicks on .af-pro-gate and all its children
        document.addEventListener('click', function(e) {
            var gate = e.target.closest('.af-pro-gate');
            if (gate) {
                e.stopPropagation();
                e.preventDefault();
                showPopover(gate);
                return;
            }
            // Click outside popover — close it
            if (!popover.contains(e.target)) {
                hidePopover();
            }
        });

        // Close on scroll or Escape
        window.addEventListener('scroll', hidePopover, {
            passive: true
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') hidePopover();
        });
    })();

    /* ══ Floating label ══════════════════════════════════════════ */
    function initFloatField(el) {
        function check() {
            var val = el.value;
            if (val && val !== '' && val !== '0') {
                el.classList.add('has-value');
                if (el.closest('.fl-field')) el.closest('.fl-field').classList.add('floated');
                if (el.closest('.fl-price-field')) el.closest('.fl-price-field').classList.add('floated');
            } else {
                el.classList.remove('has-value');
                if (el.tagName !== 'SELECT' && el.tagName !== 'INPUT') return;
                if (document.activeElement !== el) {
                    if (el.closest('.fl-field')) el.closest('.fl-field').classList.remove('floated');
                    if (el.closest('.fl-price-field')) el.closest('.fl-price-field').classList.remove('floated');
                }
            }
        }
        el.addEventListener('change', check);
        el.addEventListener('input', check);
        el.addEventListener('focus', function() {
            if (el.closest('.fl-field')) el.closest('.fl-field').classList.add('floated');
            if (el.closest('.fl-price-field')) el.closest('.fl-price-field').classList.add('floated');
            el.classList.add('has-value');
        });
        el.addEventListener('blur', function() {
            check();
            if (!el.value) {
                el.classList.remove('has-value');
                if (el.closest('.fl-field')) el.closest('.fl-field').classList.remove('floated');
                if (el.closest('.fl-price-field')) el.closest('.fl-price-field').classList.remove('floated');
            }
        });
        check();
    }
    document.querySelectorAll('.fl-field input[type="date"], .fl-field input[type="time"], .fl-field select, .fl-field input[type="number"], .fl-price-field input').forEach(initFloatField);

    /* ══ Custom Select Dropdowns ════════════════════════════════ */
    function initCustomSelect(fieldId, selectInputId) {
        var field = document.getElementById(fieldId);
        if (!field) return;
        var trigger = field.querySelector('.cs-field-trigger');
        var dropdown = field.querySelector('.cs-dropdown');
        var options = field.querySelectorAll('.cs-option');
        var hiddenInput = document.getElementById(selectInputId);

        function updateDisplay(value, text) {
            trigger.textContent = text;
            trigger.classList.toggle('has-value', value !== '');
            field.classList.toggle('has-value', value !== '');
            hiddenInput.value = value;
            options.forEach(function(opt) {
                opt.classList.toggle('selected', opt.dataset.value === value);
            });
        }
        trigger.addEventListener('click', function() {
            dropdown.classList.toggle('open');
            trigger.classList.toggle('open');
            field.classList.toggle('focused', dropdown.classList.contains('open'));
        });
        trigger.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                trigger.click();
            }
        });
        trigger.addEventListener('focus', function() {
            field.classList.add('focused');
        });
        trigger.addEventListener('blur', function() {
            setTimeout(function() {
                if (document.activeElement !== trigger && !dropdown.contains(document.activeElement)) {
                    dropdown.classList.remove('open');
                    trigger.classList.remove('open');
                    field.classList.remove('focused');
                }
            }, 100);
        });
        options.forEach(function(option) {
            option.addEventListener('click', function() {
                updateDisplay(this.dataset.value, this.textContent);
                dropdown.classList.remove('open');
                trigger.classList.remove('open');
                field.classList.remove('focused');
                trigger.focus();
            });
        });
        document.addEventListener('click', function(e) {
            if (!field.contains(e.target)) {
                dropdown.classList.remove('open');
                trigger.classList.remove('open');
                field.classList.remove('focused');
            }
        });
    }
    initCustomSelect('seatPositionField', 'seatPositionSelect');
    initCustomSelect('cabinClassField', 'cabinClassSelect');

    /* ══ Currency Selector ══════════════════════════════════════ */
    (function() {
        var wrapper = document.getElementById('fpWrapper');
        var trigger = document.getElementById('fpCurrencyTrigger');
        var dropdown = document.getElementById('fpCurrencyDropdown');
        var options = dropdown.querySelectorAll('.fp-currency-option');
        var priceInput = document.getElementById('priceInput');
        var currencyHidden = document.getElementById('currencyHidden');

        function updateDisplay(value) {
            trigger.textContent = value;
            currencyHidden.value = value;
            options.forEach(function(opt) {
                opt.classList.toggle('selected', opt.dataset.value === value);
            });
        }
        trigger.addEventListener('click', function() {
            dropdown.classList.toggle('open');
            trigger.classList.toggle('open');
            wrapper.classList.toggle('focused', dropdown.classList.contains('open'));
        });
        trigger.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                trigger.click();
            }
        });
        options.forEach(function(option) {
            option.addEventListener('click', function() {
                updateDisplay(this.dataset.value);
                dropdown.classList.remove('open');
                trigger.classList.remove('open');
                wrapper.classList.remove('focused');
                trigger.focus();
            });
        });
        priceInput.addEventListener('focus', function() {
            wrapper.classList.add('focused');
        });
        priceInput.addEventListener('blur', function() {
            wrapper.classList.remove('focused');
            checkPriceValue();
        });
        priceInput.addEventListener('input', checkPriceValue);

        function checkPriceValue() {
            if (priceInput.value && priceInput.value !== '0') {
                wrapper.classList.add('has-value');
            } else {
                if (document.activeElement !== priceInput) wrapper.classList.remove('has-value');
            }
        }
        document.addEventListener('click', function(e) {
            if (!wrapper.contains(e.target)) {
                dropdown.classList.remove('open');
                trigger.classList.remove('open');
                wrapper.classList.remove('focused');
            }
        });
    })();

    /* ══ Hero map ════════════════════════════════════════════════ */
    var heroMap = L.map('afHeroMap', {
        center: [0, 120],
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


    var heroDepMarker = null,
        heroArrMarker = null,
        heroLiveMarker = null,
        heroLine = null;

    function planeIcon(h) {
        return L.divIcon({
            className: '',
            html: '<div style="transform:rotate(' + (h || 0) + 'deg);font-size:20px;line-height:1;">✈️</div>',
            iconSize: [24, 24],
            iconAnchor: [12, 12]
        });
    }

    function getCurvePoints(s, e, seg) {
        seg = seg || 80;
        var pts = [],
            dx = e[1] - s[1],
            dy = e[0] - s[0],
            r = Math.sqrt(dx * dx + dy * dy),
            theta = Math.atan2(dy, dx),
            to = Math.PI / 5,
            r2 = r / 2 / Math.cos(to),
            cx = r2 * Math.cos(theta + to) + s[1],
            cy = r2 * Math.sin(theta + to) + s[0];
        for (var i = 0; i <= seg; i++) {
            var t = i / seg;
            pts.push([(1 - t) * (1 - t) * s[0] + 2 * (1 - t) * t * cy + t * t * e[0], (1 - t) * (1 - t) * s[1] + 2 * (1 - t) * t * cx + t * t * e[1]]);
        }
        return pts;
    }

    function updateHeroMap(depC, arrC, liveC, heading) {
        [heroDepMarker, heroArrMarker, heroLiveMarker, heroLine].forEach(function(l) {
            if (l) heroMap.removeLayer(l);
        });
        heroDepMarker = heroArrMarker = heroLiveMarker = heroLine = null;
        if (!depC || !arrC) return;
        heroDepMarker = L.circleMarker(depC, {
            radius: 6,
            fillColor: '#0057F5',
            color: '#fff',
            weight: 2,
            fillOpacity: 1
        }).addTo(heroMap);
        heroArrMarker = L.circleMarker(arrC, {
            radius: 6,
            fillColor: '#F05F6E',
            color: '#fff',
            weight: 2,
            fillOpacity: 1
        }).addTo(heroMap);
        heroLine = L.polyline(getCurvePoints(depC, arrC), {
            color: '#0057F5',
            weight: 2,
            opacity: 0.8
        }).addTo(heroMap);
        if (liveC) heroLiveMarker = L.marker(liveC, {
            icon: planeIcon(heading)
        }).addTo(heroMap);
        heroMap.fitBounds(L.latLngBounds([depC, arrC]).pad(0.3));
    }

    /* ══ Datetime builder ════════════════════════════════════════ */
    function buildDatetime() {
        var d = document.getElementById('depDate').value;
        var dt = document.getElementById('depTime').value || '00:00';
        var at = document.getElementById('arrTime').value || '00:00';
        if (d) {
            document.getElementById('departure_datetime').value = d + ' ' + dt + ':00';
            document.getElementById('arrival_datetime').value = d + ' ' + at + ':00';
        }
    }
    ['depDate', 'depTime', 'arrTime'].forEach(function(id) {
        document.getElementById(id).addEventListener('change', buildDatetime);
    });

    /* ══ Airport uppercase + route check ════════════════════════ */
    ['depAirport', 'arrAirport'].forEach(function(id) {
        document.getElementById(id).addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });
        document.getElementById(id).addEventListener('blur', checkRoute);
    });

    function checkRoute() {
        var dep = document.getElementById('depAirport').value.trim(),
            arr = document.getElementById('arrAirport').value.trim();
        if (dep.length < 2 || arr.length < 2) return;
        $.post('<?= base_url('flights/route_check') ?>', {
            departure_airport: dep,
            arrival_airport: arr
        }, function(res) {
            var note = document.getElementById('routeNote'),
                txt = document.getElementById('routeNoteText');
            if (res.count > 0) {
                txt.textContent = '<?= lang('af_route_flown') ?> ' + res.count + ' <?= lang('af_route_times') ?> ' + (res.count > 1 ? '' : '') + '! <?= lang('af_route_distance') ?> ' + (res.distance || 0) + ' km.';
                note.classList.add('show');
            } else {
                note.classList.remove('show');
            }
        }, 'json').fail(function() {});
    }

    /* ══ Trip search ═════════════════════════════════════════════ */
    var tripItems = document.querySelectorAll('#tripDropdown .af-dropdown-item');
    var tripSearchInput = document.getElementById('tripSearchInput');
    var tripDropdown = document.getElementById('tripDropdown');

    tripSearchInput.addEventListener('input', function() {
        var val = this.value.toLowerCase(),
            dd = tripDropdown,
            any = false;

        // Reset dropdown to show only matching items
        tripItems.forEach(function(item) {
            var show = val && item.querySelector('.item-name').textContent.toLowerCase().includes(val);
            item.style.display = show ? 'block' : 'none';
            if (show) any = true;
        });

        // Check if we should show the "Create new trip" option
        var createOption = dd.querySelector('.af-dropdown-create-trip');
        if (!createOption && val) {
            createOption = document.createElement('div');
            createOption.className = 'af-dropdown-item af-dropdown-create-trip';
            createOption.style.borderTop = '1px solid #E0E6EF';
            createOption.style.fontWeight = '600';
            createOption.style.color = '#0071CE';
            createOption.innerHTML = '<i class="bi bi-plus-lg" style="margin-right:8px;"></i>Create trip: <strong>' + escapeHtml(val) + '</strong>';
            dd.appendChild(createOption);
        }

        if (createOption) {
            // Only show if value doesn't exactly match an existing trip
            var hasExactMatch = Array.from(tripItems).some(function(item) {
                return item.style.display !== 'none' && item.querySelector('.item-name').textContent.toLowerCase() === val;
            });
            createOption.style.display = (val && !hasExactMatch) ? 'block' : 'none';
            if (val && !hasExactMatch) any = true;
        }

        dd.classList.toggle('open', any);
    });

    // Handle existing trip clicks
    tripItems.forEach(function(item) {
        item.addEventListener('click', function() {
            selectTrip(this.dataset.id, this.dataset.title, this.dataset.dates);
        });
    });

    // Handle "Create new trip" option clicks
    tripDropdown.addEventListener('click', function(e) {
        var createOption = e.target.closest('.af-dropdown-create-trip');
        if (createOption) {
            var tripTitle = tripSearchInput.value.trim();
            if (tripTitle) {
                createNewTrip(tripTitle);
            }
        }
    });

    function selectTrip(tripId, tripTitle, tripDates) {
        document.getElementById('tripIdHidden').value = tripId;
        tripSearchInput.value = tripTitle;
        document.getElementById('selectedTripDates').innerHTML = tripDates;
        document.getElementById('selectedTripName').textContent = tripTitle;
        document.getElementById('selectedTripDisplay').style.display = 'flex';
        tripDropdown.classList.remove('open');
        var fl = tripSearchInput.closest('.fl-field');
        if (fl) fl.classList.add('floated');
    }

    function createNewTrip(tripTitle) {
        $.ajax({
            url: '<?= base_url('flights/create_trip_quick') ?>',
            type: 'POST',
            data: {
                title: tripTitle
            },
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    // Add the new trip to the dropdown
                    var newItem = document.createElement('div');
                    newItem.className = 'af-dropdown-item';
                    newItem.dataset.id = res.trip_id;
                    newItem.dataset.title = res.title;
                    newItem.dataset.dates = res.dates;
                    newItem.innerHTML = '<div class="item-dates">' + res.dates + '</div><div class="item-name">' + escapeHtml(res.title) + '</div>';
                    tripDropdown.insertBefore(newItem, tripDropdown.querySelector('.af-dropdown-create-trip'));

                    // Re-bind click handler for new item
                    newItem.addEventListener('click', function() {
                        selectTrip(this.dataset.id, this.dataset.title, this.dataset.dates);
                    });

                    // Select the newly created trip
                    selectTrip(res.trip_id, res.title, res.dates);

                    // Re-cache all trip items
                    tripItems = document.querySelectorAll('#tripDropdown .af-dropdown-item:not(.af-dropdown-create-trip)');
                } else {
                    alert('<?= lang('msg_error') ?>: ' + (res.message || 'Failed to create trip'));
                }
            },
            error: function() {
                alert('<?= lang('af_network_error') ?>');
            }
        });
    }

    function escapeHtml(text) {
        var map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, function(m) {
            return map[m];
        });
    }

    function clearTrip() {
        document.getElementById('tripIdHidden').value = '';
        tripSearchInput.value = '';
        document.getElementById('selectedTripDisplay').style.display = 'none';
        var fl = tripSearchInput.closest('.fl-field');
        if (fl) fl.classList.remove('floated');
    }
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.af-trip-search')) tripDropdown.classList.remove('open');
    });

    /* ══ Tags (pro only) ═════════════════════════════════════════ */
    var tagsList = [],
        tagInput = document.getElementById('tagTextInput');
    if (tagInput && IS_PRO_USER) {
        tagInput.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                var v = this.value.trim().replace(/,/g, '');
                if (v) addTag(v);
                this.value = '';
            }
        });
    }

    function addTag(val) {
        if (!IS_PRO_USER || !val || tagsList.includes(val)) return;
        tagsList.push(val);
        var chip = document.createElement('span');
        chip.className = 'af-tag-chip';
        chip.innerHTML = val + '<span class="af-tag-x" onclick="removeTag(this,\'' + val + '\')">×</span>';
        document.getElementById('tagsListWrap').appendChild(chip);
        document.getElementById('tagsHidden').value = tagsList.join(',');
    }

    function removeTag(el, val) {
        if (!IS_PRO_USER) return;
        tagsList.splice(tagsList.indexOf(val), 1);
        el.closest('.af-tag-chip').remove();
        document.getElementById('tagsHidden').value = tagsList.join(',');
    }

    /* ══ Companions (pro only) ═══════════════════════════════════ */
    var companionCount = 1;

    function addCompanionRow() {
        if (!IS_PRO_USER) return;
        companionCount++;
        var div = document.createElement('div');
        div.className = 'af-companion-row';
        div.innerHTML = '<div class="fl-field"><input type="text" name="companions[]" placeholder=" " autocomplete="on"><label>' + LANG.companion_label + ' ' + companionCount + '</label></div><button type="button" class="af-companion-remove" onclick="removeCompanionRow(this)"><i class="bi bi-dash-lg"></i></button>';
        document.getElementById('companionsContainer').appendChild(div);
    }

    function removeCompanionRow(btn) {
        if (!IS_PRO_USER) return;
        btn.closest('.af-companion-row').remove();
    }

    /* ══ Meal rows (pro only) ════════════════════════════════════ */
    var mealCount = 1;

    function addMealRow() {
        if (!IS_PRO_USER) return;
        mealCount++;
        var c = document.getElementById('mealsContainer');
        if (!c) return;
        var div = document.createElement('div');
        div.className = 'af-meal-row';
        div.innerHTML = '<div class="fl-field"><input type="text" name="meals[]" placeholder=" " autocomplete="off"><label>' + LANG.meal_label + ' ' + mealCount + '</label></div><button type="button" class="af-meal-remove" onclick="removeMealRow(this)"><i class="bi bi-dash-lg"></i></button>';
        c.appendChild(div);
    }

    function removeMealRow(btn) {
        if (!IS_PRO_USER) return;
        btn.closest('.af-meal-row').remove();
    }

    /* ══ Photo preview (pro only) ════════════════════════════════ */
    var selectedPhotoFiles = [],
        photosInput = document.getElementById('photosInput');

    function syncPhotoInput() {
        if (!photosInput || !IS_PRO_USER) return;
        var dt = new DataTransfer();
        selectedPhotoFiles.forEach(function(f) {
            dt.items.add(f);
        });
        photosInput.files = dt.files;
    }

    function formatFileSize(bytes) {
        if (bytes === 0) return '0 B';
        var k = 1024,
            sizes = ['B', 'KB', 'MB'],
            i = Math.floor(Math.log(bytes) / Math.log(k));
        return Math.round(bytes / Math.pow(k, i) * 100) / 100 + ' ' + sizes[i];
    }

    function renderPhotoPreviews() {
        var wrap = document.getElementById('photoPreviewsWrap');
        if (!wrap || !IS_PRO_USER) return;
        wrap.innerHTML = '';
        var progressWrap = document.getElementById('photoUploadProgressWrap');
        if (!progressWrap) return;
        var totalFiles = selectedPhotoFiles.length,
            filesProcessed = 0,
            hasError = false;
        if (totalFiles === 0) {
            progressWrap.classList.remove('show');
            return;
        }
        progressWrap.innerHTML = '';
        progressWrap.classList.add('show');
        selectedPhotoFiles.forEach(function(file, index) {
            var reader = new FileReader(),
                progressItem = document.createElement('div'),
                progressName = document.createElement('div'),
                progressInfo = document.createElement('div'),
                progressSize = document.createElement('div'),
                progressBarWrapper = document.createElement('div'),
                progressBar = document.createElement('div');
            progressItem.className = 'af-photo-progress-item';
            progressName.className = 'af-photo-progress-item-name';
            progressName.textContent = file.name;
            progressInfo.className = 'af-photo-progress-item-info';
            progressSize.className = 'af-photo-progress-item-size';
            progressSize.textContent = '0% ' + formatFileSize(file.size);
            progressBarWrapper.className = 'af-photo-progress-bar-wrapper';
            progressBar.className = 'af-photo-progress-bar';
            progressBar.style.width = '0%';
            progressBarWrapper.appendChild(progressBar);
            progressItem.appendChild(progressName);
            progressInfo.appendChild(progressSize);
            progressItem.appendChild(progressInfo);
            progressItem.appendChild(progressBarWrapper);
            progressWrap.appendChild(progressItem);
            reader.onprogress = function(event) {
                if (event.lengthComputable) {
                    var percentComplete = Math.round((event.loaded / event.total) * 100);
                    progressBar.style.width = percentComplete + '%';
                    progressSize.textContent = percentComplete + '% ' + formatFileSize(file.size);
                }
            };
            reader.onload = function(e) {
                progressBar.style.width = '100%';
                progressSize.textContent = '100% ' + formatFileSize(file.size);
                filesProcessed++;
                if (filesProcessed === totalFiles) {
                    setTimeout(function() {
                        progressWrap.classList.remove('show');
                    }, 800);
                }
                var div = document.createElement('div');
                div.className = 'af-photo-preview';
                var img = document.createElement('img');
                img.src = e.target.result;
                div.appendChild(img);
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'af-photo-delete';
                btn.innerHTML = '<i class="bi bi-x-lg"></i>';
                btn.onclick = function() {
                    removePhoto(index);
                };
                div.appendChild(btn);
                wrap.appendChild(div);
            };
            reader.onerror = function() {
                hasError = true;
                filesProcessed++;
            };
            reader.readAsDataURL(file);
        });
    }

    function removePhoto(i) {
        if (!IS_PRO_USER) return;
        selectedPhotoFiles.splice(i, 1);
        syncPhotoInput();
        renderPhotoPreviews();
    }
    if (photosInput && IS_PRO_USER) {
        photosInput.addEventListener('change', function() {
            selectedPhotoFiles = Array.from(this.files).slice(0, 10);
            syncPhotoInput();
            renderPhotoPreviews();
        });
    }

    /* ══ Flight auto-fetch ═══════════════════════════════════════ */
    (function() {
        var flightIn = document.getElementById('flightNoInput'),
            depDate = document.getElementById('depDate'),
            spinner = document.getElementById('fetchSpinner'),
            badge = document.getElementById('flightStatusBadge');

        function tryFetch() {
            if (!IS_PRO_USER) {
                if (flightIn.value.trim().length >= 3 && depDate.value) showBadge('error', LANG.pro_only);
                return;
            }
            if (flightIn.value.trim().length >= 3 && depDate.value) doFetch();
        }
        flightIn.addEventListener('blur', tryFetch);
        depDate.addEventListener('change', tryFetch);
        flightIn.addEventListener('input', function() {
            this.value = this.value.toUpperCase();
        });

        function doFetch() {
            var no = flightIn.value.trim().toUpperCase(),
                date = depDate.value;
            if (!no || no.length < 3 || !date) return;
            spinner.style.display = 'block';
            badge.style.display = 'none';
            $.ajax({
                url: '<?= base_url('flights/get_flight_ajax') ?>',
                type: 'POST',
                data: {
                    flight_no: no,
                    flight_date: date
                },
                dataType: 'json',
                success: function(res) {
                    spinner.style.display = 'none';
                    if (res.status !== 'success') {
                        showBadge('error', '✈️ ' + (res.message || '<?= lang('af_flight_not_found') ?>'));
                        return;
                    }
                    fillForm(res.data);
                    showBadge('success', '✅ ' + res.data.ident + ' — ' + res.data.status_text);
                },
                error: function() {
                    spinner.style.display = 'none';
                    showBadge('error', '⚠️ ' + LANG.network_error);
                }
            });
        }

        function fillForm(d) {
            function set(sel, val, force) {
                if (val === null || val === undefined || val === '') return;
                var el = document.querySelector(sel);
                if (!el || (!force && el.value.trim())) return;
                el.value = val;
                initFloatField(el);
            }
            set('input[name="airline"]', d.airline_name || d.airline, true);
            set('input[name="aircraft"]', d.aircraft, true);
            set('input[name="registration"]', d.registration, true);
            set('#depAirport', d.departure_airport, true);
            set('#arrAirport', d.arrival_airport, true);
            set('#depDate', d.dep_date, true);
            set('#depTime', d.dep_time, true);
            set('#arrTime', d.arr_time, true);
            set('input[name="distance"]', d.distance_km, true);
            set('#originLat', d.origin_lat, true);
            set('#originLng', d.origin_lng, true);
            set('#destLat', d.dest_lat, true);
            set('#destLng', d.dest_lng, true);
            buildDatetime();
            var depC = (d.origin_lat && d.origin_lng) ? [d.origin_lat, d.origin_lng] : null,
                arrC = (d.dest_lat && d.dest_lng) ? [d.dest_lat, d.dest_lng] : null,
                liveC = (d.live_lat && d.live_lng) ? [d.live_lat, d.live_lng] : null;
            updateHeroMap(depC, arrC, liveC, d.heading);
            checkRoute();
            if (d.aircraft || d.registration) {
                var parts = [];
                if (d.aircraft) parts.push(d.aircraft);
                if (d.registration) parts.push('Reg: ' + d.registration);
                if (d.filed_altitude) parts.push('FL' + d.filed_altitude);
                if (d.filed_airspeed) parts.push(d.filed_airspeed + ' kts');
                var an = document.getElementById('aircraftNote'),
                    at = document.getElementById('aircraftNoteText');
                if (an && at) {
                    at.textContent = parts.join(' · ');
                    an.classList.add('show');
                }
            }
        }

        function showBadge(type, msg) {
            badge.style.cssText = 'display:block;padding:8px 12px;border-radius:8px;font-size:13px;font-weight:500;margin-top:8px;' + (type === 'success' ? 'background:rgba(40,167,69,.12);color:#1e7e34;border:1px solid rgba(40,167,69,.25);' : 'background:rgba(220,53,69,.10);color:#c0392b;border:1px solid rgba(220,53,69,.2);');
            badge.textContent = msg;
            if (type === 'success') setTimeout(function() {
                badge.style.display = 'none';
            }, 4000);
        }
    })();

    /* ══ NORMAL MODE: plain submit ══════════════════════════════ */
    if (!ENABLE_STEP_BY_STEP) {
        $('#addFlightForm').on('submit', function(e) {
            e.preventDefault();
            buildDatetime();
            var companions = [];
            document.querySelectorAll('input[name="companions[]"]').forEach(function(inp) {
                if (inp.value.trim()) companions.push(inp.value.trim());
            });
            var ch = document.getElementById('companionsHidden');
            if (ch) ch.value = companions.join(',');
            var btn = document.getElementById('saveBtn');
            if (btn) {
                btn.disabled = true;
                btn.textContent = LANG.saving;
            }
            $.ajax({
                url: '<?= base_url('flights/store') ?>',
                type: 'POST',
                data: new FormData(this),
                processData: false,
                contentType: false,
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'success') {
                        showAlert.success(LANG.flight_added, LANG.flight_saved, res.redirect);
                    } else {
                        showAlert.error('<?= lang('msg_error') ?>', res.message || '<?= lang('msg_error') ?>');
                        if (btn) {
                            btn.disabled = false;
                            btn.textContent = LANG.save;
                        }
                    }
                },
                error: function() {
                    showAlert.error('<?= lang('msg_error') ?>', '<?= lang('af_network_error') ?>');
                    if (btn) {
                        btn.disabled = false;
                        btn.textContent = LANG.save;
                    }
                }
            });
        });
    }

    /* ══ STEP-BY-STEP MODE ══════════════════════════════════════ */
    if (ENABLE_STEP_BY_STEP) {
        var currentStep = 1;
        var totalSteps = 4;
        var CIRC = 113.1;
        var FLIGHTS_BASE_URL = '<?= base_url('flights') ?>';
        var BTN_NEXT_TEXT = '<?= lang('Next') ?>';
        var BTN_SAVE_TEXT = '<?= lang('btn_save') ?>';
        var BTN_CANCEL_TEXT = '<?= lang('btn_cancel') ?>';

        // Hide all steps except first
        document.querySelectorAll('[data-step]').forEach(function(block) {
            block.style.display = parseInt(block.getAttribute('data-step')) === 1 ? 'block' : 'none';
        });

        // Wrap step label + sub in header div for indicator spacing
        document.querySelectorAll('[data-step]').forEach(function(block) {
            var labels = block.querySelectorAll('.af-step-label, .af-step-label-sub');
            if (labels.length && !block.querySelector('.af-step-header')) {
                var header = document.createElement('div');
                header.className = 'af-step-header';
                labels[0].parentNode.insertBefore(header, labels[0]);
                labels.forEach(function(l) {
                    header.appendChild(l);
                });
            }
        });

        function updateStepIndicator(step) {
            var offset = CIRC * (1 - step / totalSteps);
            var circle = document.getElementById('siProgressCircle');
            var label = document.getElementById('siText');
            if (circle) circle.setAttribute('stroke-dashoffset', offset.toFixed(1));
            if (label) label.textContent = step + '/' + totalSteps;
        }

        function renderActionBar(step) {
            var bar = document.getElementById('afActions');
            if (!bar) return;
            if (step === 1) {
                bar.className = 'af-actions step-first';
                bar.innerHTML = '<button type="button" class="af-btn-next" id="afNextBtn" onclick="goToNextStep()">' + BTN_NEXT_TEXT + '</button>';
            } else if (step < totalSteps) {
                bar.className = 'af-actions';
                bar.innerHTML = '<a href="' + FLIGHTS_BASE_URL + '" class="af-btn-cancel">' + BTN_CANCEL_TEXT + '</a>' +
                    '<button type="button" class="af-btn-next" id="afNextBtn" onclick="goToNextStep()">' + BTN_NEXT_TEXT + '</button>';
            } else {
                bar.className = 'af-actions';
                bar.innerHTML = '<a href="' + FLIGHTS_BASE_URL + '" class="af-btn-cancel">' + BTN_CANCEL_TEXT + '</a>' +
                    '<button type="submit" class="af-btn-save" id="saveBtn">' + BTN_SAVE_TEXT + '</button>';
            }
        }

        function validateStep(step) {
            document.querySelectorAll('.af-field-error').forEach(function(el) {
                el.classList.remove('af-field-error');
            });
            if (step !== 1) return true;
            var valid = true;
            var checks = [
                document.getElementById('flightNoInput'),
                document.getElementById('depDate'),
                document.getElementById('depAirport'),
                document.getElementById('arrAirport')
            ];
            checks.forEach(function(input) {
                if (!input.value.trim()) {
                    var field = input.closest('.fl-field') || input.parentElement;
                    if (field) {
                        field.classList.add('af-field-error');
                        input.addEventListener('input', function fix() {
                            field.classList.remove('af-field-error');
                            input.removeEventListener('input', fix);
                        });
                    }
                    if (valid) input.focus(); // focus only first error
                    valid = false;
                }
            });
            return valid;
        }

        window.goToNextStep = function() {
            if (!validateStep(currentStep)) return;
            if (currentStep >= totalSteps) {
                // Trigger save
                buildDatetime();
                var companions = [];
                document.querySelectorAll('input[name="companions[]"]').forEach(function(inp) {
                    if (inp.value.trim()) companions.push(inp.value.trim());
                });
                var ch = document.getElementById('companionsHidden');
                if (ch) ch.value = companions.join(',');
                var btn = document.getElementById('saveBtn');
                if (btn) {
                    btn.disabled = true;
                    btn.textContent = LANG.saving;
                }
                $.ajax({
                    url: '<?= base_url('flights/store') ?>',
                    type: 'POST',
                    data: new FormData(document.getElementById('addFlightForm')),
                    processData: false,
                    contentType: false,
                    dataType: 'json',
                    success: function(res) {
                        if (res.status === 'success') {
                            showAlert.success(LANG.flight_added, LANG.flight_saved, res.redirect);
                        } else {
                            showAlert.error('<?= lang('msg_error') ?>', res.message || '<?= lang('msg_error') ?>');
                            if (btn) {
                                btn.disabled = false;
                                btn.textContent = BTN_SAVE_TEXT;
                            }
                        }
                    },
                    error: function() {
                        showAlert.error('<?= lang('msg_error') ?>', '<?= lang('af_network_error') ?>');
                        if (btn) {
                            btn.disabled = false;
                            btn.textContent = BTN_SAVE_TEXT;
                        }
                    }
                });
                return;
            }
            document.querySelector('[data-step="' + currentStep + '"]').style.display = 'none';
            currentStep++;
            document.querySelector('[data-step="' + currentStep + '"]').style.display = 'block';
            updateStepIndicator(currentStep);
            renderActionBar(currentStep);
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        };

        // Init
        updateStepIndicator(1);
        renderActionBar(1);

        // Step 4 save button (rendered by renderActionBar) — handle form submit
        $(document).on('submit', '#addFlightForm', function(e) {
            e.preventDefault();
            window.goToNextStep();
        });
    }
</script>


<script>
    /* ══════════════════════════════════════════════════════════════
   DB AUTOCOMPLETE — non-pro users only
   Replace the entire second <script> block at the bottom of
   flight_add_page with this block.
   ══════════════════════════════════════════════════════════ */
    (function() {
        if (IS_PRO_USER) return;

        var BASE = '<?= base_url() ?>';

        /* ── debounce ── */
        function debounce(fn, ms) {
            var t;
            return function() {
                var args = arguments,
                    ctx = this;
                clearTimeout(t);
                t = setTimeout(function() {
                    fn.apply(ctx, args);
                }, ms);
            };
        }

        /* ── XHR fetch (uses POST so CI input->post works, avoids GET config issues) ── */
        function ajaxSearch(endpoint, query, cb) {
            $.ajax({
                url: BASE + endpoint,
                type: 'POST',
                data: {
                    q: query
                },
                dataType: 'json',
                success: function(data) {
                    cb(Array.isArray(data) ? data : []);
                },
                error: function() {
                    cb([]);
                }
            });
        }

        /* ── Create and attach a suggestion dropdown to an input ── */
        function createSuggest(inputEl, fetchFn, onSelect) {
            var fieldEl = inputEl.closest('.fl-field');
            if (!fieldEl) return;

            // positioning context
            fieldEl.style.position = 'relative';

            var drop = document.createElement('div');
            drop.style.cssText = [
                'position:absolute',
                'top:calc(100% + 2px)',
                'left:0',
                'right:0',
                'background:#fff',
                'border:1.5px solid #E0E6EF',
                'border-radius:12px',
                'box-shadow:0 8px 24px rgba(0,90,182,.12)',
                'z-index:99999',
                'display:none',
                'max-height:260px',
                'overflow-y:auto',
                'overflow-x:hidden',
            ].join(';');
            fieldEl.appendChild(drop);

            var items = [];
            var active = -1;
            var mouseIn = false; // true while mouse is inside dropdown

            drop.addEventListener('mouseenter', function() {
                mouseIn = true;
            });
            drop.addEventListener('mouseleave', function() {
                mouseIn = false;
            });

            function open() {
                drop.style.display = 'block';
            }

            function close() {
                drop.style.display = 'none';
                items = [];
                active = -1;
            }

            function highlight(idx) {
                active = idx;
                Array.prototype.forEach.call(drop.children, function(el, i) {
                    el.style.background = i === idx ? '#F1F7FE' : '';
                });
            }

            function pick(idx) {
                if (idx < 0 || idx >= items.length) return;
                onSelect(items[idx]);
                close();
            }

            function render(data) {
                items = data;
                active = -1;
                drop.innerHTML = '';

                if (!data.length) {
                    close();
                    return;
                }

                data.forEach(function(item, i) {
                    var el = document.createElement('div');
                    el.style.cssText = 'padding:10px 14px;cursor:pointer;border-bottom:1px solid #F1F1F1;display:flex;align-items:center;gap:10px;font-family:"DM Sans",Helvetica,sans-serif;font-size:13.5px;';

                    var badge = document.createElement('span');
                    badge.style.cssText = 'flex-shrink:0;min-width:38px;text-align:center;padding:3px 7px;border-radius:6px;background:#E8F0FE;color:#0057F5;font-size:12px;font-weight:700;letter-spacing:0.04em;';
                    badge.textContent = item.badge || '';

                    var label = document.createElement('span');
                    label.style.cssText = 'flex:1;min-width:0;';

                    var name = document.createElement('div');
                    name.style.cssText = 'font-weight:600;color:#26262A;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;';
                    name.textContent = item.name;

                    label.appendChild(name);

                    if (item.sub) {
                        var sub = document.createElement('div');
                        sub.style.cssText = 'font-size:11.5px;color:#8a96a3;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;';
                        sub.textContent = item.sub;
                        label.appendChild(sub);
                    }

                    el.appendChild(badge);
                    el.appendChild(label);

                    // mousedown fires before blur — preventDefault keeps focus
                    el.addEventListener('mousedown', function(e) {
                        e.preventDefault();
                    });
                    el.addEventListener('click', function() {
                        pick(i);
                    });
                    el.addEventListener('mouseenter', function() {
                        highlight(i);
                    });

                    drop.appendChild(el);
                });

                open();
            }

            var doFetch = debounce(function(q) {
                if (q.length < 2) {
                    close();
                    return;
                }
                fetchFn(q, render);
            }, 200);

            inputEl.addEventListener('input', function() {
                doFetch(this.value.trim());
            });

            inputEl.addEventListener('keydown', function(e) {
                if (drop.style.display === 'none') return;
                if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    highlight((active + 1) % items.length);
                } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    highlight((active - 1 + items.length) % items.length);
                } else if (e.key === 'Enter' && active >= 0) {
                    e.preventDefault();
                    pick(active);
                } else if (e.key === 'Escape') {
                    close();
                }
            });

            inputEl.addEventListener('blur', function() {
                // If mouse is inside dropdown a click is pending — don't close yet
                if (mouseIn) return;
                setTimeout(close, 150);
            });

            inputEl.addEventListener('focus', function() {
                if (items.length) open();
            });
        }

        /* ── Programmatically set value + float label ── */
        function setField(inputEl, value) {
            inputEl.value = value;
            var field = inputEl.closest('.fl-field');
            if (field) field.classList.add('floated');
            inputEl.classList.add('has-value');
        }

        /* ── Coord cache so map updates when both airports are picked ── */
        var coords = {
            dep: null,
            arr: null
        };

        function tryMap() {
            if (coords.dep && coords.arr) {
                updateHeroMap(coords.dep, coords.arr, null, null);
            }
        }

        /* ── Airport fetch (POST) ── */
        function fetchAirports(q, cb) {
            ajaxSearch('flights/search_airports', q, function(data) {
                cb(data.map(function(a) {
                    return {
                        badge: a.iata,
                        name: a.name,
                        sub: a.country,
                        iata: a.iata,
                        lat: a.lat,
                        lng: a.lng
                    };
                }));
            });
        }

        /* ── Airline fetch (POST) ── */
        function fetchAirlines(q, cb) {
            ajaxSearch('flights/search_airlines', q, function(data) {
                cb(data.map(function(a) {
                    return {
                        badge: a.iata || a.icao,
                        name: a.name,
                        sub: a.country
                    };
                }));
            });
        }

        /* ── Attach to departure airport ── */
        var depEl = document.getElementById('depAirport');
        if (depEl) {
            createSuggest(depEl, fetchAirports, function(item) {
                setField(depEl, item.iata);
                if (item.lat != null) document.getElementById('originLat').value = item.lat;
                if (item.lng != null) document.getElementById('originLng').value = item.lng;
                if (item.lat != null && item.lng != null) {
                    coords.dep = [item.lat, item.lng];
                    tryMap();
                }
                checkRoute();
            });
        }

        /* ── Attach to arrival airport ── */
        var arrEl = document.getElementById('arrAirport');
        if (arrEl) {
            createSuggest(arrEl, fetchAirports, function(item) {
                setField(arrEl, item.iata);
                if (item.lat != null) document.getElementById('destLat').value = item.lat;
                if (item.lng != null) document.getElementById('destLng').value = item.lng;
                if (item.lat != null && item.lng != null) {
                    coords.arr = [item.lat, item.lng];
                    tryMap();
                }
                checkRoute();
            });
        }

        /* ── Attach to airline ── */
        var airlineEl = document.querySelector('input[name="airline"]');
        if (airlineEl) {
            createSuggest(airlineEl, fetchAirlines, function(item) {
                setField(airlineEl, item.name);
            });
        }


        /* ── Aircraft type fetch (POST) ── */
        function fetchAircraftTypes(q, cb) {
            ajaxSearch('flights/search_aircraft_types', q, function(data) {
                cb(data.map(function(a) {
                    return {
                        badge: a.code,
                        name: a.name,
                        sub: null,
                        code: a.code,
                    };
                }));
            });
        }

        /* ── Registration fetch (POST) ── */
        function fetchRegistrations(q, cb) {
            ajaxSearch('flights/search_registrations', q, function(data) {
                cb(data.map(function(a) {
                    // Sub-line: "Boeing 737 Classic · AA · 28 yrs"
                    var parts = [];
                    if (a.model) parts.push(a.model);
                    if (a.airline) parts.push(a.airline);
                    if (a.age) parts.push(a.age + ' yrs');
                    return {
                        badge: a.reg,
                        name: a.type || a.model || a.reg,
                        sub: parts.join(' · '),
                        reg: a.reg,
                        type: a.type,
                        model: a.model,
                    };
                }));
            });
        }

        /* ── Attach to aircraft type field ── */
        var aircraftEl = document.querySelector('input[name="aircraft"]');
        if (aircraftEl) {
            createSuggest(aircraftEl, fetchAircraftTypes, function(item) {
                // Fill the aircraft field with the full name (e.g. "Boeing 737-800")
                // so the user sees something meaningful, not just "738"
                setField(aircraftEl, item.name);
            });
        }

        /* ── Attach to registration field ── */
        var regEl = document.querySelector('input[name="registration"]');
        if (regEl) {
            createSuggest(regEl, fetchRegistrations, function(item) {
                setField(regEl, item.reg);
                // Also auto-fill the aircraft field with the model if it's currently empty
                var acEl = document.querySelector('input[name="aircraft"]');
                if (acEl && !acEl.value.trim() && item.type) {
                    setField(acEl, item.type);
                }
            });
        }

    })();
</script>