<?php
defined('BASEPATH') or exit('No direct script access allowed');
?>
<link rel="stylesheet" href="<?= base_url() ?>assets/css/flight/flights.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />



<!-- TOP BAR -->
<div class="fe-top-bar">
    <a href="<?= base_url('flights/view/' . $flight->id) ?>" class="af-back">
        <img src="<?= base_url() ?>assets/icons/back-icon.svg" style="width:20px;height:20px;">
        <span><span style="font-weight:700;"><?= lang('edit_flight_title') ?></span></span>
    </a>
</div>

<!-- HERO MAP / BANNER -->
<?php $photos = !empty($flight->photos) ? json_decode($flight->photos, true) : []; ?>
<div class="af-hero" id="afHero" style="overflow:hidden;">
    <?php if (!empty($photos)): ?>
        <div id="afSlideTrack" style="display:flex;height:100%;width:100%;transition:transform .7s cubic-bezier(.4,0,.2,1);will-change:transform;">
            <div style="flex:0 0 100%;height:100%;position:relative;">
                <div id="afHeroMap" style="width:100%;height:100%;position:absolute;inset:0;z-index:0;"></div>
            </div>
            <?php foreach ($photos as $photo): ?>
                <div style="flex:0 0 100%;height:100%;position:relative;">
                    <img src="<?= base_url('uploads/banners/' . $photo) ?>" alt="" style="width:100%;height:100%;object-fit:cover;display:block;">
                </div>
            <?php endforeach; ?>
        </div>
        <div class="af-hero-dots" id="afSlideDots">
            <?php for ($i = 0; $i < count($photos) + 1; $i++): ?>
                <div class="af-hero-dot<?= $i === 0 ? ' active' : '' ?>"></div>
            <?php endfor; ?>
        </div>
    <?php elseif (!empty($flight->banner_photo)): ?>
        <img src="<?= base_url('uploads/banners/' . $flight->banner_photo) ?>" alt="" style="width:100%;height:100%;object-fit:cover;position:absolute;inset:0;">
        <div class="af-hero-dots">
            <div class="af-hero-dot active"></div>
        </div>
    <?php else: ?>
        <div id="afHeroMap" style="width:100%;height:100%;position:absolute;inset:0;z-index:0;"></div>
        <div class="af-hero-dots">
            <div class="af-hero-dot active"></div>
            <div class="af-hero-dot"></div>
            <div class="af-hero-dot"></div>
        </div>
    <?php endif; ?>
</div>

<?php $enableStepByStep = $this->session->userdata('fl_step_form'); ?>

<div class="af-card">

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
                <circle class="si-progress" cx="22" cy="22" r="18" id="siProgressCircle" stroke-dasharray="113.1" stroke-dashoffset="84.8" />
            </svg>
            <div class="si-text" id="siText">1/4</div>
        </div>
    <?php endif; ?>

    <form id="editFlightForm" enctype="multipart/form-data">

        <!-- SECTION 1 -->
        <div class="af-step-block" data-step="1">
            <span class="af-step-label"><?= lang('af_s1_title') ?></span>
            <span class="af-step-label-sub"><?= lang('af_s1_sub') ?></span>
            <div class="af-section-title"><?= lang('af_flight_details') ?></div>

            <div class="af-row">
                <div class="fl-field">
                    <input type="text" name="flight_number" id="flightNoInput" placeholder=" " required autocomplete="off" style="text-transform:uppercase;" value="<?= htmlspecialchars($flight->flight_number) ?>">
                    <label><?= lang('af_flight_number') ?> <span class="req">*</span></label>
                    <div id="fetchSpinner" style="display:none;position:absolute;right:14px;top:50%;transform:translateY(-50%);width:16px;height:16px;border:2px solid #E0E6EF;border-top-color:#0071CE;border-radius:50%;animation:spin .6s linear infinite;z-index:2;"></div>
                    <div id="flightStatusBadge" style="display:none;margin-top:8px;font-size:13px;font-weight:500;padding:8px 12px;border-radius:8px;"></div>
                </div>
                <div class="fl-field">
                    <input type="date" id="depDate" placeholder=" " required value="<?= date('Y-m-d', strtotime($flight->departure_datetime)) ?>">
                    <label><?= lang('af_dep_date') ?> <span class="req">*</span></label>
                </div>
            </div>

            <div class="af-row">
                <div class="fl-field">
                    <input type="time" id="depTime" placeholder=" " value="<?= date('H:i', strtotime($flight->departure_datetime)) ?>">
                    <label><?= lang('af_dep_time') ?></label>
                </div>
                <div class="fl-field">
                    <input type="time" id="arrTime" placeholder=" " value="<?= date('H:i', strtotime($flight->arrival_datetime)) ?>">
                    <label><?= lang('af_arr_time') ?></label>
                </div>
            </div>

            <input type="hidden" name="departure_datetime" id="departure_datetime" value="<?= $flight->departure_datetime ?>">
            <input type="hidden" name="arrival_datetime" id="arrival_datetime" value="<?= $flight->arrival_datetime ?>">
            <input type="hidden" name="origin_lat" id="originLat" value="<?= $flight->origin_lat ?? '' ?>">
            <input type="hidden" name="origin_lng" id="originLng" value="<?= $flight->origin_lng ?? '' ?>">
            <input type="hidden" name="dest_lat" id="destLat" value="<?= $flight->dest_lat ?? '' ?>">
            <input type="hidden" name="dest_lng" id="destLng" value="<?= $flight->dest_lng ?? '' ?>">
            <input type="hidden" name="removed_photos" id="removedPhotosHidden" value="">

            <div class="af-row">
                <div class="fl-field">
                    <input type="text" name="departure_airport" id="depAirport" placeholder=" " required maxlength="10" autocomplete="off" style="text-transform:uppercase;" value="<?= htmlspecialchars($flight->departure_airport) ?>">
                    <label><?= lang('af_dep_airport') ?> <span class="req">*</span></label>
                </div>
                <div class="fl-field">
                    <input type="text" name="arrival_airport" id="arrAirport" placeholder=" " required maxlength="10" autocomplete="off" style="text-transform:uppercase;" value="<?= htmlspecialchars($flight->arrival_airport) ?>">
                    <label><?= lang('af_arr_airport') ?> <span class="req">*</span></label>
                </div>
            </div>

            <div class="af-note" id="routeNote">
                <img src="<?= base_url() ?>assets/icons/flight-icon.svg" style="width:20px;height:20px;flex-shrink:0;">
                <span id="routeNoteText" style="color:#626262;"></span>
                <span class="af-note-x" onclick="this.closest('.af-note').classList.remove('show')"><i class="bi bi-x-lg"></i></span>
            </div>

            <div class="af-section-title" style="margin-top:24px;"><?= lang('af_airline_details') ?></div>
            <div class="fl-field">
                <input type="text" name="airline" placeholder=" " autocomplete="off" value="<?= htmlspecialchars($flight->airline ?? '') ?>">
                <label><?= lang('af_airline') ?></label>
            </div>
            <div class="af-row">
                <div class="fl-field">
                    <input type="text" name="aircraft" placeholder=" " autocomplete="off" value="<?= htmlspecialchars($flight->aircraft ?? '') ?>">
                    <label><?= lang('af_aircraft_type') ?></label>
                </div>
                <div class="fl-field">
                    <input type="text" name="registration" placeholder=" " autocomplete="off" value="<?= htmlspecialchars($flight->registration ?? '') ?>">
                    <label><?= lang('af_registration') ?></label>
                </div>
            </div>
            <div class="af-note" id="aircraftNote">
                <img src="<?= base_url() ?>assets/icons/flight-icon.svg" style="width:20px;height:20px;flex-shrink:0;">
                <span id="aircraftNoteText" style="color:#626262;"></span>
                <span class="af-note-x" onclick="this.closest('.af-note').classList.remove('show')"><i class="bi bi-x-lg"></i></span>
            </div>
        </div>


        <!-- SECTION 2 -->
        <div class="af-step-block" data-step="2">
            <span class="af-step-label"><?= lang('af_s2_title') ?></span>
            <span class="af-step-label-sub"><?= lang('af_s2_sub') ?></span>
            <div class="af-section-title"><?= lang('af_seat_cabin') ?></div>

            <div class="af-row">
                <div class="fl-field">
                    <input type="text" name="seat_number" placeholder=" " autocomplete="off" value="<?= htmlspecialchars($flight->seat_number ?? '') ?>">
                    <label><?= lang('af_seat_number') ?></label>
                </div>
                <div class="cs-field" id="seatPositionField">
                    <div class="cs-field-trigger" tabindex="0"></div>
                    <label class="cs-field-label"><?= lang('af_seat_position') ?></label>
                    <input type="hidden" name="seat_position" id="seatPositionSelect" value="<?= htmlspecialchars($flight->seat_position ?? '') ?>">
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
                <input type="hidden" name="cabin_class" id="cabinClassSelect" value="<?= htmlspecialchars($flight->cabin_class ?? '') ?>">
                <div class="cs-dropdown">
                    <div class="cs-option" data-value=""><?= lang('af_opt_none') ?></div>
                    <div class="cs-option" data-value="economy"><?= lang('af_opt_economy') ?></div>
                    <div class="cs-option" data-value="premium"><?= lang('af_opt_premium') ?></div>
                    <div class="cs-option" data-value="business"><?= lang('af_opt_business') ?></div>
                    <div class="cs-option" data-value="first"><?= lang('af_opt_first') ?></div>
                </div>
            </div>

            <div class="af-section-title" style="margin-top:24px;"><?= lang('af_flight_price') ?></div>
            <div class="fp-wrapper" id="fpWrapper">
                <div class="fp-container">
                    <button type="button" class="fp-currency-trigger" id="fpCurrencyTrigger" tabindex="0"><?= htmlspecialchars($flight->currency ?? 'USD') ?></button>
                    <div class="fp-currency-dropdown" id="fpCurrencyDropdown">
                        <?php $currencies = ['USD', 'EUR', 'GBP', 'JPY', 'INR', 'AUD'];
                        $cur = $flight->currency ?? 'USD';
                        foreach ($currencies as $c): ?>
                            <div class="fp-currency-option<?= $c === $cur ? ' selected' : '' ?>" data-value="<?= $c ?>"><?= $c ?></div>
                        <?php endforeach; ?>
                    </div>
                    <div class="fp-input-group">
                        <input type="number" name="price" id="priceInput" placeholder=" " step="0.01" min="0" value="<?= $flight->price ?? '' ?>">
                        <label class="fp-label"><?= lang('af_amount') ?></label>
                    </div>
                </div>
                <input type="hidden" name="currency" id="currencyHidden" value="<?= htmlspecialchars($flight->currency ?? 'USD') ?>">
            </div>

            <?php if (!is_pro_user()): ?><div class="fl-banner-ad fl-banner-ad-list" style="margin-bottom:4px;">Banner Ad</div><?php endif; ?>

            <div class="af-section-title" style="margin-top:24px;"><?= lang('af_meal_choice') ?></div>
            <?php if (!is_pro_user()): ?><div class="af-pro-gate">
                    <div><?php endif; ?>
                    <div id="mealsContainer">
                        <?php $meal_list = !empty($flight->meals) ? array_filter(array_map('trim', explode(',', $flight->meals))) : [''];
                        foreach ($meal_list as $mi => $meal_val): ?>
                            <div class="af-meal-row">
                                <div class="fl-field">
                                    <input type="text" name="meals[]" placeholder=" " autocomplete="off" value="<?= htmlspecialchars($meal_val) ?>" <?= !is_pro_user() ? 'tabindex="-1"' : '' ?>>
                                    <label><?= lang('af_meal_label') ?> <?= $mi + 1 ?></label>
                                </div>
                                <button type="button" class="af-meal-remove" onclick="removeMealRow(this)" <?= !is_pro_user() ? 'tabindex="-1"' : '' ?>><i class="bi bi-dash-lg"></i></button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <button type="button" class="af-add-btn" onclick="addMealRow()" <?= !is_pro_user() ? 'tabindex="-1"' : '' ?>><i class="bi bi-plus-lg"></i> <?= lang('af_add_meal') ?></button>
                    <?php if (!is_pro_user()): ?>
                    </div>
                </div><?php endif; ?>
        </div>


        <!-- SECTION 3 -->
        <div class="af-step-block" data-step="3">
            <span class="af-step-label"><?= lang('af_s3_title') ?></span>
            <span class="af-step-label-sub"><?= lang('af_s3_sub') ?></span>
            <div class="af-section-title"><?= lang('af_include_trip') ?></div>

            <?php $selTrip = null;
            if ($flight->trip_id) {
                foreach ($trips as $t) {
                    if ($t->id == $flight->trip_id) {
                        $selTrip = $t;
                        break;
                    }
                }
            } ?>
            <div class="af-trip-search">
                <i class="bi bi-search af-search-icon"></i>
                <div class="fl-field" style="margin-bottom:0;">
                    <input type="text" id="tripSearchInput" placeholder=" " autocomplete="off" style="padding-left:42px;" value="<?= $selTrip ? htmlspecialchars($selTrip->title) : '' ?>">
                    <label style="left:42px;"><?= lang('af_search_trips') ?></label>
                </div>
                <input type="hidden" name="trip_id" id="tripIdHidden" value="<?= $flight->trip_id ?? '' ?>">
                <div class="af-dropdown" id="tripDropdown">
                    <?php foreach ($trips as $trip): ?>
                        <div class="af-dropdown-item" data-id="<?= $trip->id ?>" data-title="<?= htmlspecialchars($trip->title) ?>" data-dates="<?= date('M d, Y', strtotime($trip->start_date)) ?> &bull; <?= date('M d, Y', strtotime($trip->end_date)) ?>">
                            <div class="item-dates"><?= date('M d, Y', strtotime($trip->start_date)) ?> · <?= date('M d, Y', strtotime($trip->end_date)) ?></div>
                            <div class="item-name"><?= htmlspecialchars($trip->title) ?></div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div id="selectedTripDisplay" class="af-selected-trip" style="<?= $selTrip ? '' : 'display:none;' ?>">
                <div style="display:flex;align-items:center;gap:12px;">
                    <div style="width:48px;height:48px;border-radius:8px;background:var(--blue-10);flex-shrink:0;"></div>
                    <div>
                        <div class="af-selected-trip-name" id="selectedTripName"><?= $selTrip ? htmlspecialchars($selTrip->title) : '' ?></div>
                        <div class="af-selected-trip-dates" id="selectedTripDates"><?= $selTrip ? date('M d, Y', strtotime($selTrip->start_date)) . ' · ' . date('M d, Y', strtotime($selTrip->end_date)) : '' ?></div>
                    </div>
                </div>
                <span class="af-remove-trip" onclick="clearTrip()"><i class="bi bi-x-lg"></i></span>
            </div>

            <?php if (!is_pro_user()): ?><div class="fl-banner-ad fl-banner-ad-list" style="margin-top:16px;margin-bottom:4px;">Banner Ad</div><?php endif; ?>

            <div class="af-section-title" style="margin-top:24px;"><?= lang('af_companions') ?></div>
            <?php if (!is_pro_user()): ?><div class="af-pro-gate">
                    <div><?php endif; ?>
                    <div id="companionsContainer">
                        <?php $comp_list = !empty($flight->companions) ? array_filter(array_map('trim', explode(',', $flight->companions))) : [''];
                        foreach ($comp_list as $ci => $comp_val): ?>
                            <div class="af-companion-row">
                                <div class="fl-field">
                                    <input type="text" name="companions[]" placeholder=" " autocomplete="off" value="<?= htmlspecialchars($comp_val) ?>" <?= !is_pro_user() ? 'tabindex="-1"' : '' ?>>
                                    <label><?= lang('af_companion_label') ?> <?= $ci + 1 ?></label>
                                </div>
                                <button type="button" class="af-companion-remove" onclick="removeCompanionRow(this)" <?= !is_pro_user() ? 'tabindex="-1"' : '' ?>><i class="bi bi-dash-lg"></i></button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <input type="hidden" name="companions" id="companionsHidden">
                    <button type="button" class="af-add-btn" onclick="addCompanionRow()" <?= !is_pro_user() ? 'tabindex="-1"' : '' ?>><i class="bi bi-plus-lg"></i> <?= lang('af_add_companion') ?></button>
                    <?php if (!is_pro_user()): ?>
                    </div>
                </div><?php endif; ?>
        </div>


        <!-- SECTION 4 -->
        <div class="af-step-block" data-step="4">
            <span class="af-step-label"><?= lang('af_s4_title') ?></span>
            <span class="af-step-label-sub"><?= lang('af_s4_sub') ?></span>

            <div class="af-section-title"><?= lang('af_tags') ?></div>
            <?php if (!is_pro_user()): ?><div class="af-pro-gate">
                    <div><?php endif; ?>
                    <div class="af-tags-wrap" id="tagsWrap" onclick="<?= is_pro_user() ? "document.getElementById('tagTextInput').focus()" : '' ?>">
                        <input type="text" id="tagTextInput" class="af-tag-input" placeholder="<?= lang('af_tags_placeholder') ?>" <?= !is_pro_user() ? 'tabindex="-1" readonly' : '' ?>>
                    </div>
                    <div class="af-tags-list" id="tagsListWrap"></div>
                    <input type="hidden" name="tags" id="tagsHidden" value="<?= htmlspecialchars($flight->tags ?? '') ?>">
                    <div style="margin-bottom:14px;"></div>
                    <?php if (!is_pro_user()): ?>
                    </div>
                </div><?php endif; ?>

            <?php if (!is_pro_user()): ?><div class="fl-banner-ad fl-banner-ad-list" style="margin-bottom:20px;">Banner Ad</div><?php endif; ?>

            <div class="af-section-title"><?= lang('af_add_photos') ?></div>
            <?php if (!is_pro_user()): ?><div class="af-pro-gate">
                    <div><?php endif; ?>
                    <div class="af-photo-zone" id="photoZone">
                        <input type="file" name="photos[]" id="photosInput" multiple accept=".jpg,.jpeg,.png,.webp" <?= !is_pro_user() ? 'tabindex="-1" disabled' : '' ?>>
                        <img src="<?= base_url() ?>assets/icons/input-bg.svg" class="af-photo-icon" alt="Upload">
                        <div class="af-photo-title"><?= lang('af_photo_title') ?></div>
                        <div class="af-photo-sub"><?= lang('af_photo_sub') ?></div>
                    </div>
                    <div id="photoUploadProgressWrap"></div>
                    <div id="photoPreviewsWrap">
                        <?php $existingPhotos = !empty($flight->photos) ? json_decode($flight->photos, true) : [];
                        foreach ($existingPhotos as $photo): ?>
                            <div class="af-photo-preview existing-photo" data-name="<?= htmlspecialchars($photo) ?>">
                                <img src="<?= base_url('uploads/banners/' . $photo) ?>" alt="">
                                <button type="button" class="af-photo-delete" onclick="removeExistingPhoto(this,'<?= htmlspecialchars($photo) ?>')" <?= !is_pro_user() ? 'tabindex="-1"' : '' ?>><i class="bi bi-x-lg"></i></button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <div style="margin-bottom:14px;"></div>
                    <?php if (!is_pro_user()): ?>
                    </div>
                </div><?php endif; ?>

            <div class="af-section-title"><?= lang('af_notes') ?></div>
            <div class="fl-field">
                <textarea name="notes" placeholder=" "><?= htmlspecialchars($flight->notes ?? '') ?></textarea>
                <label style="top:20px;transform:none;"><?= lang('af_notes') ?></label>
            </div>
        </div>


        <!-- ACTION BAR -->
        <?php if ($enableStepByStep): ?>
            <div class="af-actions step-first" id="afActions">
                <button type="button" class="af-btn-next" id="afNextBtn" onclick="goToNextStep()"><?= lang('btn_next') ?></button>
            </div>
        <?php else: ?>
            <div class="af-actions" id="afActions">
                <a style="width:48%;text-align:center;" href="<?= base_url('flights/view/' . $flight->id) ?>" class="af-btn-cancel"><?= lang('btn_cancel') ?></a>
                <button style="width:48%;" type="submit" class="af-btn-save" id="saveBtn"><?= lang('btn_save') ?></button>
            </div>
        <?php endif; ?>

    </form>

    <div class="af-pro-popover" id="afProPopover" style="display:none;">
        <div class="pp-bg-img"></div>
        <div class="pp-title">Don't miss out!</div>
        <div class="pp-body">Unlock meals, companions, tags, photos &amp; more with a Pro account.</div>
        <a href="<?= base_url('upgrade') ?>" class="pp-btn">Get Pro</a>
    </div>

</div><!-- /af-card -->

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
    var IS_PRO_USER = <?php echo is_pro_user() ? 'true' : 'false'; ?>;
    var ENABLE_STEP_BY_STEP = <?php echo $enableStepByStep ? 'true' : 'false'; ?>;
    var FLIGHT_VIEW_URL = '<?= base_url('flights/view/' . $flight->id) ?>';
    var LANG = {
        saving: '<?= lang('af_saving') ?>',
        save: '<?= lang('btn_save') ?>',
        flight_updated: '<?= lang('af_flight_updated') ?>',
        flight_saved: '<?= lang('af_flight_saved') ?>',
        network_error: '<?= lang('af_network_error') ?>',
        pro_only: '<?= lang('af_pro_only') ?>',
        companion_label: '<?= lang('af_companion_label') ?>',
        meal_label: '<?= lang('af_meal_label') ?>',
    };

    /* Pro popover */
    (function() {
        var popover = document.getElementById('afProPopover');
        if (!popover) return;
        document.body.appendChild(popover);

        function showPopover() {
            popover.style.display = 'block';
            popover.style.position = 'fixed';
            popover.style.top = '50%';
            popover.style.left = '50%';
            popover.style.transform = 'translate(-50%,-50%)';
            popover.style.opacity = '1';
            popover.classList.add('visible');
        }

        function hidePopover() {
            popover.style.display = 'none';
            popover.classList.remove('visible');
        }
        document.addEventListener('click', function(e) {
            if (e.target.closest('.af-pro-gate')) {
                e.stopPropagation();
                e.preventDefault();
                showPopover();
                return;
            }
            if (!popover.contains(e.target)) hidePopover();
        });
        window.addEventListener('scroll', hidePopover, {
            passive: true
        });
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') hidePopover();
        });
    })();

    /* Floating label */
    function initFloatField(el) {
        function check() {
            var val = el.value;
            if (val && val !== '' && val !== '0') {
                el.classList.add('has-value');
                if (el.closest('.fl-field')) el.closest('.fl-field').classList.add('floated');
            } else {
                el.classList.remove('has-value');
                if (document.activeElement !== el && el.closest('.fl-field')) el.closest('.fl-field').classList.remove('floated');
            }
        }
        el.addEventListener('change', check);
        el.addEventListener('input', check);
        el.addEventListener('focus', function() {
            if (el.closest('.fl-field')) el.closest('.fl-field').classList.add('floated');
            el.classList.add('has-value');
        });
        el.addEventListener('blur', function() {
            check();
            if (!el.value) {
                el.classList.remove('has-value');
                if (el.closest('.fl-field')) el.closest('.fl-field').classList.remove('floated');
            }
        });
        check();
    }
    document.querySelectorAll('.fl-field input[type="date"], .fl-field input[type="time"], .fl-field select, .fl-field input[type="number"]').forEach(initFloatField);
    document.querySelectorAll('.fl-field input, .fl-field textarea').forEach(function(el) {
        if (el.value && el.value.trim() !== '') el.closest('.fl-field').classList.add('floated');
    });

    /* Custom Select */
    function initCustomSelect(fieldId, hiddenId, presetValue) {
        var field = document.getElementById(fieldId);
        if (!field) return;
        var trigger = field.querySelector('.cs-field-trigger'),
            dropdown = field.querySelector('.cs-dropdown');
        var options = field.querySelectorAll('.cs-option'),
            hiddenInput = document.getElementById(hiddenId);
        if (presetValue) {
            options.forEach(function(opt) {
                if (opt.dataset.value === presetValue) {
                    trigger.textContent = opt.textContent;
                    opt.classList.add('selected');
                    field.classList.add('has-value');
                }
            });
        }

        function updateDisplay(value, text) {
            trigger.textContent = text;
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
                if (!dropdown.contains(document.activeElement)) {
                    dropdown.classList.remove('open');
                    trigger.classList.remove('open');
                    field.classList.remove('focused');
                }
            }, 100);
        });
        options.forEach(function(opt) {
            opt.addEventListener('click', function() {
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
    initCustomSelect('seatPositionField', 'seatPositionSelect', '<?= addslashes($flight->seat_position ?? '') ?>');
    initCustomSelect('cabinClassField', 'cabinClassSelect', '<?= addslashes($flight->cabin_class ?? '') ?>');

    /* Currency */
    (function() {
        var wrapper = document.getElementById('fpWrapper'),
            trigger = document.getElementById('fpCurrencyTrigger');
        var dropdown = document.getElementById('fpCurrencyDropdown'),
            options = dropdown.querySelectorAll('.fp-currency-option');
        var priceInput = document.getElementById('priceInput'),
            currencyHidden = document.getElementById('currencyHidden');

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
        options.forEach(function(opt) {
            opt.addEventListener('click', function() {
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
            if (priceInput.value && priceInput.value !== '0') wrapper.classList.add('has-value');
            else if (document.activeElement !== priceInput) wrapper.classList.remove('has-value');
        }
        checkPriceValue();
        document.addEventListener('click', function(e) {
            if (!wrapper.contains(e.target)) {
                dropdown.classList.remove('open');
                trigger.classList.remove('open');
                wrapper.classList.remove('focused');
            }
        });
    })();

    /* Hero map */
    (function() {
        var _map = null,
            _depM = null,
            _arrM = null,
            _line = null;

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

        function getOrInitMap() {
            if (_map) return _map;
            var el = document.getElementById('afHeroMap');
            if (!el) return null;
            _map = L.map('afHeroMap', {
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
            }).addTo(_map);
            return _map;
        }
        window.updateHeroMap = function(depC, arrC) {
            var map = getOrInitMap();
            if (!map) return;
            if (_depM) map.removeLayer(_depM);
            if (_arrM) map.removeLayer(_arrM);
            if (_line) map.removeLayer(_line);
            _depM = _arrM = _line = null;
            if (!depC || !arrC) return;
            _line = L.polyline(getCurvePoints(depC, arrC), {
                color: '#0057F5',
                weight: 2,
                opacity: 0.8
            }).addTo(map);
            _depM = L.circleMarker(depC, {
                radius: 5,
                fillColor: '#0057F5',
                color: 'white',
                weight: 2,
                fillOpacity: 1
            }).addTo(map);
            _arrM = L.circleMarker(arrC, {
                radius: 5,
                fillColor: '#F05F6E',
                color: 'white',
                weight: 2,
                fillOpacity: 1
            }).addTo(map);
            map.fitBounds(L.latLngBounds([depC, arrC]).pad(0.3));
        };
        var dLat = <?= (float)($flight->origin_lat ?? 0) ?>,
            dLng = <?= (float)($flight->origin_lng ?? 0) ?>;
        var aLat = <?= (float)($flight->dest_lat ?? 0) ?>,
            aLng = <?= (float)($flight->dest_lng ?? 0) ?>;
        if (dLat && dLng && aLat && aLng) {
            window.updateHeroMap([dLat, dLng], [aLat, aLng]);
        } else {
            getOrInitMap();
        }
    })();

    /* Hero carousel */
    (function() {
        var track = document.getElementById('afSlideTrack');
        if (!track) return;
        var dots = document.querySelectorAll('#afSlideDots .af-hero-dot');
        var total = track.children.length,
            current = 0,
            timer;

        function goTo(n) {
            current = (n + total) % total;
            track.style.transform = 'translateX(-' + (current * 100) + '%)';
            dots.forEach(function(d, i) {
                d.classList.toggle('active', i === current);
            });
        }

        function startAuto() {
            timer = setInterval(function() {
                goTo(current + 1);
            }, 3500);
        }

        function stopAuto() {
            clearInterval(timer);
        }
        track.addEventListener('mouseenter', stopAuto);
        track.addEventListener('mouseleave', startAuto);
        track.addEventListener('touchstart', stopAuto, {
            passive: true
        });
        track.addEventListener('touchend', startAuto, {
            passive: true
        });
        dots.forEach(function(d, i) {
            d.addEventListener('click', function() {
                stopAuto();
                goTo(i);
                startAuto();
            });
        });
        setTimeout(startAuto, 2500);
    })();

    /* Datetime builder */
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

    /* Airport uppercase + route check */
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
                txt.textContent = '<?= lang('af_route_flown') ?> ' + res.count + ' <?= lang('af_route_times') ?>! <?= lang('af_route_distance') ?> ' + (res.distance || 0) + ' km.';
                note.classList.add('show');
            } else {
                note.classList.remove('show');
            }
        }, 'json').fail(function() {});
    }

    /* Trip search */
    var tripItems = document.querySelectorAll('#tripDropdown .af-dropdown-item');
    document.getElementById('tripSearchInput').addEventListener('input', function() {
        var val = this.value.toLowerCase(),
            dd = document.getElementById('tripDropdown'),
            any = false;
        tripItems.forEach(function(item) {
            var show = val && item.querySelector('.item-name').textContent.toLowerCase().includes(val);
            item.style.display = show ? 'block' : 'none';
            if (show) any = true;
        });
        dd.classList.toggle('open', any);
    });
    tripItems.forEach(function(item) {
        item.addEventListener('click', function() {
            document.getElementById('tripIdHidden').value = this.dataset.id;
            document.getElementById('tripSearchInput').value = this.dataset.title;
            document.getElementById('selectedTripDates').innerHTML = this.dataset.dates;
            document.getElementById('selectedTripName').textContent = this.dataset.title;
            document.getElementById('selectedTripDisplay').style.display = 'flex';
            document.getElementById('tripDropdown').classList.remove('open');
            var fl = document.getElementById('tripSearchInput').closest('.fl-field');
            if (fl) fl.classList.add('floated');
        });
    });

    function clearTrip() {
        document.getElementById('tripIdHidden').value = '';
        document.getElementById('tripSearchInput').value = '';
        document.getElementById('selectedTripDisplay').style.display = 'none';
        var fl = document.getElementById('tripSearchInput').closest('.fl-field');
        if (fl) fl.classList.remove('floated');
    }
    document.addEventListener('click', function(e) {
        if (!e.target.closest('.af-trip-search')) document.getElementById('tripDropdown').classList.remove('open');
    });
    <?php if ($selTrip): ?>
            (function() {
                var fl = document.getElementById('tripSearchInput').closest('.fl-field');
                if (fl) fl.classList.add('floated');
            })();
    <?php endif; ?>

    /* Tags */
    var tagsList = [],
        tagInput = document.getElementById('tagTextInput');
    var existingTagsVal = document.getElementById('tagsHidden') ? document.getElementById('tagsHidden').value : '';
    if (existingTagsVal) {
        existingTagsVal.split(',').forEach(function(t) {
            if (t.trim()) addTag(t.trim());
        });
    }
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

    /* Companions */
    var companionCount = document.querySelectorAll('#companionsContainer .af-companion-row').length;

    function addCompanionRow() {
        if (!IS_PRO_USER) return;
        companionCount++;
        var div = document.createElement('div');
        div.className = 'af-companion-row';
        div.innerHTML = '<div class="fl-field"><input type="text" name="companions[]" placeholder=" " autocomplete="off"><label>' + LANG.companion_label + ' ' + companionCount + '</label></div><button type="button" class="af-companion-remove" onclick="removeCompanionRow(this)"><i class="bi bi-dash-lg"></i></button>';
        document.getElementById('companionsContainer').appendChild(div);
    }

    function removeCompanionRow(btn) {
        if (!IS_PRO_USER) return;
        btn.closest('.af-companion-row').remove();
    }

    /* Meals */
    var mealCount = document.querySelectorAll('#mealsContainer .af-meal-row').length || 1;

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

    /* Photos */
    var selectedPhotoFiles = [],
        removedPhotos = [],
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

    function renderNewPhotoPreviews() {
        document.querySelectorAll('#photoPreviewsWrap .new-photo-preview').forEach(function(el) {
            el.remove();
        });
        var progressWrap = document.getElementById('photoUploadProgressWrap');
        if (!progressWrap) return;
        progressWrap.innerHTML = '';
        var wrap = document.getElementById('photoPreviewsWrap'),
            totalFiles = selectedPhotoFiles.length,
            filesProcessed = 0;
        if (totalFiles === 0) {
            progressWrap.classList.remove('show');
            return;
        }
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
                div.className = 'af-photo-preview new-photo-preview';
                div.innerHTML = '<img src="' + e.target.result + '" alt=""><button type="button" class="af-photo-delete" onclick="removeNewPhoto(' + index + ')"><i class="bi bi-x-lg"></i></button>';
                wrap.appendChild(div);
            };
            reader.readAsDataURL(file);
        });
    }

    function removeNewPhoto(index) {
        selectedPhotoFiles.splice(index, 1);
        syncPhotoInput();
        renderNewPhotoPreviews();
    }

    function removeExistingPhoto(btn, photoName) {
        if (!IS_PRO_USER) return;
        removedPhotos.push(photoName);
        document.getElementById('removedPhotosHidden').value = JSON.stringify(removedPhotos);
        btn.closest('.af-photo-preview').remove();
    }
    if (photosInput && IS_PRO_USER) {
        photosInput.addEventListener('change', function() {
            selectedPhotoFiles = Array.from(this.files).slice(0, 10);
            syncPhotoInput();
            renderNewPhotoPreviews();
        });
    }

    /* AJAX submit */
    function doSubmit() {
        buildDatetime();
        var companions = [];
        document.querySelectorAll('input[name="companions[]"]').forEach(function(inp) {
            if (inp.value.trim()) companions.push(inp.value.trim());
        });
        var ch = document.getElementById('companionsHidden');
        if (ch) ch.value = companions.join(',');
        var btn = document.getElementById('saveBtn') || document.getElementById('afNextBtn');
        if (btn) {
            btn.disabled = true;
            btn.textContent = LANG.saving;
        }
        $.ajax({
            url: '<?= base_url('flights/update/' . $flight->id) ?>',
            type: 'POST',
            data: new FormData(document.getElementById('editFlightForm')),
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    showAlert.success(LANG.flight_updated, LANG.flight_saved, res.redirect);
                } else {
                    showAlert.error('<?= lang('msg_error') ?>', res.message || '<?= lang('msg_error') ?>');
                    if (btn) {
                        btn.disabled = false;
                        btn.textContent = LANG.save;
                    }
                }
            },
            error: function() {
                showAlert.error('<?= lang('msg_error') ?>', LANG.network_error);
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = LANG.save;
                }
            }
        });
    }

    /* Normal mode */
    if (!ENABLE_STEP_BY_STEP) {
        $('#editFlightForm').on('submit', function(e) {
            e.preventDefault();
            doSubmit();
        });
    }

    /* Step-by-step mode */
    if (ENABLE_STEP_BY_STEP) {
        var currentStep = 1,
            totalSteps = 4,
            CIRC = 113.1;
        var BTN_NEXT_TEXT = '<?= lang('Next') ?>',
            BTN_SAVE_TEXT = '<?= lang('btn_save') ?>',
            BTN_CANCEL_TEXT = '<?= lang('btn_cancel') ?>';
        document.querySelectorAll('[data-step]').forEach(function(block) {
            block.style.display = parseInt(block.getAttribute('data-step')) === 1 ? 'block' : 'none';
        });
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
                bar.innerHTML = '<a href="' + FLIGHT_VIEW_URL + '" class="af-btn-cancel">' + BTN_CANCEL_TEXT + '</a><button type="button" class="af-btn-next" id="afNextBtn" onclick="goToNextStep()">' + BTN_NEXT_TEXT + '</button>';
            } else {
                bar.className = 'af-actions';
                bar.innerHTML = '<a href="' + FLIGHT_VIEW_URL + '" class="af-btn-cancel">' + BTN_CANCEL_TEXT + '</a><button type="button" class="af-btn-save" id="saveBtn">' + BTN_SAVE_TEXT + '</button>';
                document.getElementById('saveBtn').addEventListener('click', doSubmit);
            }
        }

        function validateStep(step) {
            document.querySelectorAll('.af-field-error').forEach(function(el) {
                el.classList.remove('af-field-error');
            });
            if (step !== 1) return true;
            var valid = true;
            var checks = [document.getElementById('flightNoInput'), document.getElementById('depDate'), document.getElementById('depAirport'), document.getElementById('arrAirport')];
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
                    if (valid) input.focus();
                    valid = false;
                }
            });
            return valid;
        }
        window.goToNextStep = function() {
            if (!validateStep(currentStep)) return;
            if (currentStep >= totalSteps) {
                doSubmit();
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
        updateStepIndicator(1);
        renderActionBar(1);
    }

    /* DB Autocomplete — non-pro only */
    (function() {
        if (IS_PRO_USER) return;
        var BASE = '<?= base_url() ?>';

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

        function createSuggest(inputEl, fetchFn, onSelect) {
            var fieldEl = inputEl.closest('.fl-field');
            if (!fieldEl) return;
            fieldEl.style.position = 'relative';
            var drop = document.createElement('div');
            drop.style.cssText = 'position:absolute;top:calc(100% + 2px);left:0;right:0;background:#fff;border:1.5px solid #E0E6EF;border-radius:12px;box-shadow:0 8px 24px rgba(0,90,182,.12);z-index:99999;display:none;max-height:260px;overflow-y:auto;overflow-x:hidden;';
            fieldEl.appendChild(drop);
            var items = [],
                active = -1,
                mouseIn = false;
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
            inputEl.addEventListener('blur', function() {
                if (mouseIn) return;
                setTimeout(close, 150);
            });
            inputEl.addEventListener('focus', function() {
                if (items.length) open();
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
        }

        function setField(inputEl, value) {
            inputEl.value = value;
            var field = inputEl.closest('.fl-field');
            if (field) field.classList.add('floated');
            inputEl.classList.add('has-value');
        }
        var coords = {
            dep: null,
            arr: null
        };

        function tryMap() {
            if (coords.dep && coords.arr) updateHeroMap(coords.dep, coords.arr);
        }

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

        function fetchAircraftTypes(q, cb) {
            ajaxSearch('flights/search_aircraft_types', q, function(data) {
                cb(data.map(function(a) {
                    return {
                        badge: a.code,
                        name: a.name,
                        sub: null
                    };
                }));
            });
        }

        function fetchRegistrations(q, cb) {
            ajaxSearch('flights/search_registrations', q, function(data) {
                cb(data.map(function(a) {
                    var parts = [];
                    if (a.model) parts.push(a.model);
                    if (a.airline) parts.push(a.airline);
                    if (a.age) parts.push(a.age + ' yrs');
                    return {
                        badge: a.reg,
                        name: a.type || a.model || a.reg,
                        sub: parts.join(' · '),
                        reg: a.reg,
                        type: a.type
                    };
                }));
            });
        }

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
            var eLat = parseFloat(document.getElementById('originLat').value),
                eLng = parseFloat(document.getElementById('originLng').value);
            if (eLat && eLng) coords.dep = [eLat, eLng];
        }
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
            var aLat = parseFloat(document.getElementById('destLat').value),
                aLng = parseFloat(document.getElementById('destLng').value);
            if (aLat && aLng) coords.arr = [aLat, aLng];
        }
        var airlineEl = document.querySelector('input[name="airline"]');
        if (airlineEl) {
            createSuggest(airlineEl, fetchAirlines, function(item) {
                setField(airlineEl, item.name);
            });
        }
        var aircraftEl = document.querySelector('input[name="aircraft"]');
        if (aircraftEl) {
            createSuggest(aircraftEl, fetchAircraftTypes, function(item) {
                setField(aircraftEl, item.name);
            });
        }
        var regEl = document.querySelector('input[name="registration"]');
        if (regEl) {
            createSuggest(regEl, fetchRegistrations, function(item) {
                setField(regEl, item.reg);
                var acEl = document.querySelector('input[name="aircraft"]');
                if (acEl && !acEl.value.trim() && item.type) setField(acEl, item.type);
            });
        }
    })();

    /* ══ Flight auto-fetch (PRO ONLY) ════════════════════════════════════════ */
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
</script>