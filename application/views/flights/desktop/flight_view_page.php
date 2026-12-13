<link rel="stylesheet" href="<?= base_url() ?>assets/css/flight/flights.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />



<?php

function get_airline_logo($airline_name)
{
    static $cache = [];

    if (!$airline_name) {
        return base_url() . 'assets/icons/image-1.png';
    }

    $key = strtolower(trim($airline_name));

    // Return cached result for this request
    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }

    $CI = &get_instance();

    // ── 1. Try exact match on nameAirline (case-insensitive) ─────────────────
    $row = $CI->db
        ->select('codeIcaoAirline, codeIataAirline')
        ->from('airlines')
        ->where('LOWER(nameAirline)', $key)
        ->limit(1)
        ->get()
        ->row();

    // ── 2. Fallback: LIKE match (handles "Fly Emirates" → "Emirates" etc.) ───
    if (!$row) {
        $row = $CI->db
            ->select('codeIcaoAirline, codeIataAirline')
            ->from('airlines')
            ->like('nameAirline', $key, 'both')
            ->limit(1)
            ->get()
            ->row();
    }

    // ── 3. Reverse LIKE: DB name is a substring of the input ─────────────────
    //    e.g. input = "Fly Emirates" contains DB nameAirline = "Emirates"
    if (!$row) {
        $all = $CI->db
            ->select('codeIcaoAirline, codeIataAirline, nameAirline')
            ->from('airlines')
            ->get()
            ->result();

        foreach ($all as $airline) {
            if (
                !empty($airline->nameAirline) &&
                stripos($key, strtolower($airline->nameAirline)) !== false
            ) {
                $row = $airline;
                break;
            }
        }
    }

    // ── 4. Build logo URL from ICAO code ──────────────────────────────────────
    $logo_url = base_url() . 'assets/icons/image-1.png'; // default fallback

    if ($row && !empty($row->codeIcaoAirline)) {
        $icao      = strtoupper($row->codeIcaoAirline);
        $logo_path = FCPATH . 'assets/airline-logos/' . $icao . '.svg';

        if (file_exists($logo_path)) {
            $logo_url = base_url() . 'assets/airline-logos/' . $icao . '.svg';
        }
        // If SVG not found but we have the IATA code, try that too (unlikely but safe)
        elseif (!empty($row->codeIataAirline)) {
            $iata      = strtoupper($row->codeIataAirline);
            $logo_path = FCPATH . 'assets/airline-logos/' . $iata . '.svg';
            if (file_exists($logo_path)) {
                $logo_url = base_url() . 'assets/airline-logos/' . $iata . '.svg';
            }
        }
    }

    $cache[$key] = $logo_url;
    return $logo_url;
}

function get_city_name($airport_code)
{
    static $cache = [];

    if (!$airport_code) {
        return '—';
    }

    $key = strtoupper(trim($airport_code));

    // Return cached result for this request
    if (array_key_exists($key, $cache)) {
        return $cache[$key];
    }

    $CI = &get_instance();

    // ── 1. Try to look up airport code in airports table ─────────────────
    $airport = $CI->db
        ->select('codeIataCity')
        ->from('airports')
        ->where('codeIataAirport', $key)
        ->limit(1)
        ->get()
        ->row();

    if ($airport) {
        // ── 2. Look up city name from cities table ───────────────────────
        $city = $CI->db
            ->select('nameCity')
            ->from('cities')
            ->where('codeIataCity', $airport->codeIataCity)
            ->limit(1)
            ->get()
            ->row();

        if ($city) {
            $cache[$key] = $city->nameCity;
            return $city->nameCity;
        }
    }

    // ── 3. If lookup fails, use original value ──────────────────────────
    $cache[$key] = $airport_code;
    return $airport_code;
}

?>



<!-- HERO MAP / BANNER -->
<div class="fv-hero" id="fvHero">
    <div id="fvHeroMap" style="width:100%;height:100%;position:absolute;inset:0;z-index:0;"></div>

    <div class="fv-hero-nav">
        <a href="<?= base_url('flights') ?>" class="fv-hero-btn">
            <img src="<?= base_url() ?>assets/icons/back-icon.svg" alt="back" style="width:24px;height:24px;">
        </a>
        <div class="fv-hero-btn-right">
            <a href="<?= base_url('flights/edit/' . $flight->id) ?>" class="fv-hero-btn" title="<?= lang('btn_edit') ?>">
                <img src="<?= base_url() ?>assets/icons/edit-icon.svg" alt="edit" style="width:24px;height:24px;">
            </a>
        </div>
    </div>

    <div class="fv-hero-dots" id="heroDots">
        <!-- Dots will be generated dynamically -->
    </div>

    <?php
    $flightPhotos = !empty($flight->photos)
        ? json_decode($flight->photos, true)
        : [];
    ?>
    <?php if (!empty($flightPhotos)): ?>
        <div class="fv-carousel">
            <button class="fv-carousel-btn fv-carousel-prev" id="carouselPrev" onclick="scrollCarousel(-1)" title="Previous">
                <img src="<?= base_url() ?>assets/icons/back-icon.svg" alt="back" style="width:24px;height:24px;">
            </button>
            <div class="fv-carousel-container" id="photoCarousel">
                <div class="fv-carousel-item"></div>
                <?php foreach ($flightPhotos as $photo): if (!$photo) continue; ?>
                    <div class="fv-carousel-item">
                        <img src="<?= base_url('uploads/banners/' . $photo) ?>" alt="<?= lang('fv_flight_photo') ?>">
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="fv-carousel-btn fv-carousel-next" id="carouselNext" onclick="scrollCarousel(1)" title="Next">
                <img src="<?= base_url() ?>assets/icons/next-icon.svg" alt="next" style="width:24px;height:24px;">
            </button>
        </div>
    <?php endif; ?>
</div>

<!-- DETAIL CARD -->
<div class="fv-card" style="position:relative;">

    <div style="
            position: absolute;
            top: 140px;
            left: 150px;
            width: 75%;
            height: 100%;
            background-image: url(http://localhost/flightapp/flewlt/assets/icons/bg-map.png);
            background-size: contain;
            background-repeat: no-repeat;
            z-index: -10;
            
        "></div>

    <!-- Title row -->
    <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:6px;">
        <div>
            <div class="fv-title">
                <?= htmlspecialchars(get_city_name($flight->departure_airport)) ?> <?= lang('fv_to') ?> <?= htmlspecialchars(get_city_name($flight->arrival_airport)) ?>
            </div>
            <div class="fv-date-line">
                <?= strtoupper(date('M d, Y', strtotime($flight->departure_datetime))) ?>
                &bull; <?= strtoupper(htmlspecialchars($flight->flight_number)) ?>
            </div>
        </div>
        <a href="<?= base_url('account') ?>" class="fv-get-pro"><?= lang('fv_get_pro') ?></a>
    </div>

    <!-- Tags -->
    <?php if (!empty($flight->tags)): ?>
        <div class="fv-tags">
            <?php foreach (explode(',', $flight->tags) as $tag): if (trim($tag)): ?>
                    <span style="background-color:rgba(229, 241, 250, 1); border-radius: 24px;">
                        <span class="fv-tag">#<?= htmlspecialchars(trim($tag)) ?></span>
                    </span>
            <?php endif;
            endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Route visual -->
    <?php
    $dep_dt   = new DateTime($flight->departure_datetime);
    $arr_dt   = new DateTime($flight->arrival_datetime);
    $interval = $dep_dt->diff($arr_dt);
    $dur_h    = $interval->h + ($interval->days * 24);
    $dur_text = $dur_h . lang('fv_hrs') . ' ' . $interval->i . lang('fv_mins');
    $next_day = $arr_dt->format('Y-m-d') > $dep_dt->format('Y-m-d');
    ?>
    <div class="fv-route">
        <div class="fv-airport">
            <div class="fv-iata"><?= strtoupper($flight->departure_airport) ?></div>
            <div class="fv-city"><?= htmlspecialchars($flight->departure_airport) ?></div>
        </div>
        <div class="fv-route-mid">
            <div class="fv-dashes">
                <img id="flight-line-desk" src="<?= base_url() ?>assets/icons/flight-line.svg">
                <img id="flight-line-mob" src="<?= base_url() ?>assets/icons/flight-line-2.svg">
                <img class="flight-icon" src="<?= base_url() ?>assets/icons/flight-icon.svg" style="width:48px;height:48px;">
            </div>
            <div class="fv-duration">
                <?= $dur_text ?>
                <?= $flight->distance ? ' &bull; ' . number_format($flight->distance) . ' km' : '' ?>
            </div>
        </div>
        <div class="fv-airport" style="text-align:right;">
            <div class="fv-iata"><?= strtoupper($flight->arrival_airport) ?></div>
            <div class="fv-city"><?= htmlspecialchars($flight->arrival_airport) ?></div>
        </div>
    </div>
    <div style="display:flex;justify-content:space-between; width:100%;">
        <div style="margin-left: 30px;" class="fv-time"><?= date('g:i A', strtotime($flight->departure_datetime)) ?></div>
        <div style="margin-right: 30px;" class="fv-time">
            <?= date('g:i A', strtotime($flight->arrival_datetime)) ?>
            <?php if ($next_day): ?>(+1)<?php endif; ?>
        </div>
    </div>
    <div style="display:flex;justify-content:space-between; width:100%; margin: 0 0 48px 0;">
        <div style="margin-left: 30px;" class="fv-terminal"><?= htmlspecialchars($flight->departure_terminal ?? '') ?></div>
        <div style="margin-right: 30px;" class="fv-terminal"><?= htmlspecialchars($flight->arrival_terminal ?? '') ?></div>
    </div>

    <!-- Info boxes -->
    <div class="fv-info-grid">

        <div class="fv-info-box">
            <div class="fv-info-icon">
                <img src="<?= get_airline_logo($flight->airline) ?>" alt="<?= htmlspecialchars($flight->airline ?? 'Airline') ?>" style="width:100%;height:100%;object-fit:contain;padding:4px;">
            </div>
            <div>
                <div class="fv-info-label"><?= lang('fv_label_airline') ?></div>
                <div class="fv-info-value"><?= htmlspecialchars($flight->airline ?? '—') ?></div>
            </div>
        </div>

        <?php if ($flight->price): ?>
            <div class="fv-info-box">
                <div class="fv-info-icon">
                    <img src="<?= base_url() ?>assets/icons/dollar-icon.svg" style="width:40px;height:40px;">
                </div>
                <div>
                    <div class="fv-info-label"><?= lang('fv_label_price') ?></div>
                    <div class="fv-info-value">USD $<?= number_format($flight->price, 2) ?></div>
                </div>
            </div>
        <?php endif; ?>

        <div class="fv-info-box">
            <div class="fv-info-icon">
                <img src="<?= base_url() ?>assets/icons/fan-icon.svg" style="width:40px;height:40px;">
            </div>
            <div>
                <div class="fv-info-label"><?= lang('fv_label_aircraft') ?></div>
                <div class="fv-info-value">
                    <?= htmlspecialchars($flight->aircraft ?? '—') ?>
                    <?php if (!empty($flight->registration)): ?>
                        &bull; <?= htmlspecialchars($flight->registration) ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php if (!empty($flight->meals)): ?>
            <div class="fv-info-box">
                <div class="fv-info-icon">
                    <img src="<?= base_url() ?>assets/icons/meal-icon.svg" style="width:40px;height:40px;">
                </div>
                <div>
                    <div class="fv-info-label"><?= lang('fv_label_meals') ?></div>
                    <div class="fv-info-value" style="font-size:13px;font-weight:400;line-height:1.5;">
                        <?= htmlspecialchars($flight->meals) ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <div class="fv-info-box">
            <div class="fv-info-icon">
                <img src="<?= base_url() ?>assets/icons/seat-icon.svg" style="width:40px;height:40px;object-fit:contain;">
            </div>
            <div>
                <div class="fv-info-label"><?= lang('fv_label_seat') ?></div>
                <div class="fv-info-value">
                    <?= $flight->seat_number ?? lang('fv_na') ?>
                    <?php if ($flight->cabin_class): ?> &bull; <?= ucfirst($flight->cabin_class) ?><?php endif; ?>
                        <?php if (!empty($flight->seat_position)): ?> &bull; <?= ucfirst($flight->seat_position) ?><?php endif; ?>
                </div>
            </div>
        </div>

    </div>

    <!-- Included in Trip -->
    <?php if (!empty($flight->trip_id)):
        $trip = $this->db->get_where('trips', ['id' => $flight->trip_id])->row();
        if ($trip):
            $trip_flight_count = $this->db->where('trip_id', $trip->id)->count_all_results('flights');
    ?>
            <div class="fv-section-title"><?= lang('fv_included_in_trip') ?></div>
            <a href="<?= base_url('trips/view/' . $trip->id) ?>" class="fv-trip-row">

                <div class="fv-trip-thumbnail">
                    <div id="tripMap<?= $trip->id ?>" class="fv-trip-map"></div>
                </div>

                <div class="fv-trip-main">
                    <div class="fv-trip-header">
                        <div class="fv-trip-info">
                            <div class="fv-trip-dates"><?= date('M d, Y', strtotime($trip->start_date)) ?> &bull; <?= date('M d, Y', strtotime($trip->end_date)) ?></div>
                            <div class="fv-trip-name"><?= htmlspecialchars($trip->title) ?></div>
                        </div>

                    </div>
                    <div class="fv-trip-footer">
                        <div class="fv-trip-flights">
                            <img src="<?= base_url() ?>assets/icons/plane-departure.svg" style="width:14px;height:14px;">
                            <?= $trip_flight_count ?> Flight<?= $trip_flight_count != 1 ? 's' : '' ?>
                        </div>

                    </div>
                </div>
                <?php if (!empty($trip->tags)): ?>
                    <div class="fv-trip-tags">
                        <?php foreach (array_slice(explode(',', $trip->tags), 0, 3) as $t): if (trim($t)): ?>
                                <span class="fv-tag">#<?= htmlspecialchars(trim($t)) ?></span>
                        <?php endif;
                        endforeach; ?>
                    </div>
                <?php endif; ?>
                <img src="<?= base_url() ?>assets/icons/next-icon.svg" alt="" class="fv-trip-next-icon">
            </a>
    <?php endif;
    endif; ?>

    <!-- Banner Ad (non-pro) -->
    <?php if (!is_pro_user()): ?>
        <div class="fl-banner-ad fl-banner-ad-list" style="margin:20px 0;">Banner Ad</div>
    <?php endif; ?>

    <!-- Travel Companions -->
    <?php if (!empty($flight->companions)): ?>
        <div class="fv-section-title"><?= lang('af_companions') ?></div>
        <div class="fv-companions-grid">
            <?php foreach (explode(',', $flight->companions) as $c): if (trim($c)): ?>
                    <div class="fv-companion-chip">
                        <?= htmlspecialchars(trim($c)) ?>
                    </div>
            <?php endif;
            endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- Notes -->
    <?php if (!empty($flight->notes)): ?>
        <div class="fv-section-title"><?= lang('af_notes') ?></div>
        <div class="fv-companion-chip">
            <div class="fv-notes"><?= nl2br(htmlspecialchars($flight->notes)) ?></div>
        </div>
    <?php endif; ?>

    <!-- Actions -->
    <div class="fv-actions-footer">
        <button class="fv-btn-delete"
            onclick="openDeleteModal(<?= $flight->id ?>, '<?= addslashes($flight->departure_airport ?? '?') ?>', '<?= addslashes($flight->arrival_airport ?? '?') ?>')">
            <img src="<?= base_url() ?>assets/icons/delete-icon.svg" style="width:16px;height:16px;"> <?= lang('fv_delete_flight') ?>
        </button>
        <a href="<?= base_url('flights/edit/' . $flight->id) ?>" class="fv-btn-edit">
            <img src="<?= base_url() ?>assets/icons/icons-small.svg" style="width:16px;height:16px;"> <?= lang('fv_edit_flight') ?>
        </a>
    </div>

</div><!-- /fv-card -->


<div class="fl-modal-overlay" id="deleteModal">
    <div class="fl-modal">
        <div class="fl-modal-header">
            <div style="font-size:18px;font-weight:700;color:#1450c8;">
                <?=
                //lang('fl_delete_title') ??
                'Delete Flight' ?></div>
            <button class="fl-modal-close" onclick="closeDeleteModal()"><i class="bi bi-x-lg"></i></button>
        </div>

        <div style="padding:24px 20px;">
            <p id="deleteModalMsg" style="font-size:15px;font-weight:600;color:#2b3a5c;margin:0 0 10px 0;line-height:1.5;"></p>
            <p style="font-size:13px;color:#8a96b0;margin:0;line-height:1.5;">
                <?=
                //lang('fl_delete_desc') ?? 
                'This action cannot be undone. The flight record will be permanently removed from your logbook.' ?>
            </p>
        </div>
        <div style="height:1px;background:#eef0f8;margin:0 20px;"></div>
        <div class="fl-modal-footer">
            <a id="deleteModalBtn" href="#" class="fl-modal-btn-delete">
                <i class="bi bi-trash3"></i>
                <?=
                //lang('fl_delete_confirm_btn') ??
                'Delete Flight' ?>
            </a>
            <button class="fl-modal-btn-apply" onclick="closeDeleteModal()">
                <?=
                // lang('fl_cancel') ?? 
                'Cancel' ?>
            </button>
        </div>
    </div>
</div>


<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    /* ── Hero flight map ── */
    var fvMap = L.map('fvHeroMap', {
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
    }).addTo(fvMap);

    var dep = (<?= (float)($flight->origin_lat ?? 0) ?> && <?= (float)($flight->origin_lng ?? 0) ?>) ?
        [<?= (float)($flight->origin_lat ?? 0) ?>, <?= (float)($flight->origin_lng ?? 0) ?>] :
        null;

    var arr = (<?= (float)($flight->dest_lat ?? 0) ?> && <?= (float)($flight->dest_lng ?? 0) ?>) ?
        [<?= (float)($flight->dest_lat ?? 0) ?>, <?= (float)($flight->dest_lng ?? 0) ?>] :
        null;

    function getCurvePoints(start, end, segments) {
        segments = segments || 80;
        var points = [];
        var lat1 = start[0],
            lng1 = start[1],
            lat2 = end[0],
            lng2 = end[1];
        var offsetX = lng2 - lng1,
            offsetY = lat2 - lat1;
        var r = Math.sqrt(offsetX * offsetX + offsetY * offsetY);
        var normX = -offsetY / r,
            normY = offsetX / r;
        if (normY < 0) {
            normX *= -1;
            normY *= -1;
        }
        var curveHeight = r * 0.3;
        var midLng = (lng1 + lng2) / 2 + normX * curveHeight,
            midLat = (lat1 + lat2) / 2 + normY * curveHeight;
        var control = [midLat, midLng];
        for (var i = 0; i <= segments; i++) {
            var t = i / segments;
            points.push([
                (1 - t) * (1 - t) * lat1 + 2 * (1 - t) * t * control[0] + t * t * lat2,
                (1 - t) * (1 - t) * lng1 + 2 * (1 - t) * t * control[1] + t * t * lng2
            ]);
        }
        return points;
    }

    if (dep && arr) {
        L.polyline(getCurvePoints(dep, arr), {
            color: '#0057F5',
            weight: 2,
            opacity: 0.8,
            smoothFactor: 1
        }).addTo(fvMap);
        L.circleMarker(dep, {
            radius: 6,
            fillColor: '#0057F5',
            color: 'white',
            weight: 2,
            fillOpacity: 1
        }).addTo(fvMap);
        L.circleMarker(arr, {
            radius: 6,
            fillColor: '#F05F6E',
            color: 'white',
            weight: 2,
            fillOpacity: 1
        }).addTo(fvMap);
        fvMap.fitBounds(L.latLngBounds([dep, arr]).pad(0.3));
    } else if (dep) {
        fvMap.setView(dep, 5);
    } else if (arr) {
        fvMap.setView(arr, 5);
    }

    /* ── Photo carousel ── */
    function scrollCarousel(direction) {
        var container = document.getElementById('photoCarousel');
        if (!container) return;
        container.scrollBy({
            left: direction * container.clientWidth,
            behavior: 'smooth'
        });
    }

    function updateDots() {
        var container = document.getElementById('photoCarousel');
        if (!container) return;
        var dots = document.querySelectorAll('#heroDots .fv-hero-dot');
        var currentIndex = Math.round(container.scrollLeft / container.clientWidth);
        dots.forEach(function(dot, index) {
            dot.classList.toggle('active', index === currentIndex);
        });
    }

    function initCarouselDots() {
        var container = document.getElementById('photoCarousel');
        var dotsContainer = document.getElementById('heroDots');
        if (!container || !dotsContainer) return;
        var items = container.querySelectorAll('.fv-carousel-item');
        var itemCount = items.length - 1; // subtract the empty first placeholder

        for (var i = 0; i < itemCount; i++) {
            (function(idx) {
                var dot = document.createElement('div');
                dot.className = 'fv-hero-dot' + (idx === 0 ? ' active' : '');
                dot.onclick = function() {
                    container.scrollTo({
                        left: (idx + 1) * container.clientWidth,
                        behavior: 'smooth'
                    });
                };
                dotsContainer.appendChild(dot);
            })(i);
        }

        container.addEventListener('scroll', updateDots);
    }

    initCarouselDots();

    var autoScrollInterval = setInterval(function() {
        var container = document.getElementById('photoCarousel');
        if (!container) return;
        var maxScroll = container.scrollWidth - container.clientWidth;
        if (container.scrollLeft >= maxScroll) {
            container.scrollTo({
                left: 0,
                behavior: 'smooth'
            });
        } else {
            container.scrollBy({
                left: container.clientWidth,
                behavior: 'smooth'
            });
        }
    }, 3000);

    /* ── Trip thumbnail map — only rendered when a trip exists ── */
    <?php if (!empty($flight->trip_id) && isset($trip) && $trip): ?>
            (function() {
                var tripMapEl = document.getElementById('tripMap<?= $trip->id ?>');
                if (!tripMapEl) return;

                var tMap = L.map('tripMap<?= $trip->id ?>', {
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
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(tMap);

                var tDep = [<?= (float)($flight->origin_lat ?? 0) ?>, <?= (float)($flight->origin_lng ?? 0) ?>];
                var tArr = [<?= (float)($flight->dest_lat  ?? 0) ?>, <?= (float)($flight->dest_lng  ?? 0) ?>];

                if (tDep[0] && tDep[1] && tArr[0] && tArr[1]) {
                    L.polyline(getCurvePoints(tDep, tArr), {
                        color: '#0057F5',
                        weight: 1.5,
                        opacity: 0.7
                    }).addTo(tMap);
                    L.circleMarker(tDep, {
                        radius: 4,
                        fillColor: '#0057F5',
                        color: 'white',
                        weight: 1.5,
                        fillOpacity: 1
                    }).addTo(tMap);
                    L.circleMarker(tArr, {
                        radius: 4,
                        fillColor: '#F05F6E',
                        color: 'white',
                        weight: 1.5,
                        fillOpacity: 1
                    }).addTo(tMap);
                    tMap.fitBounds(L.latLngBounds([tDep, tArr]).pad(0.5));
                } else if (tDep[0] && tDep[1]) {
                    tMap.setView(tDep, 4);
                }
            })();
    <?php endif; ?>

    /* ── Delete confirm modal ─────────────────────────────────── */
    function openDeleteModal(id, dep, arr) {
        var depCity = dep.toUpperCase();
        var arrCity = arr.toUpperCase();
        document.getElementById('deleteModalMsg').textContent =
            'Are you sure you want to delete Flight ' + depCity + ' to ' + arrCity + ' (' + depCity + ' → ' + arrCity + ')?';
        document.getElementById('deleteModalBtn').href = '<?= base_url('flights/delete/') ?>' + id;
        document.getElementById('deleteModal').classList.add('open');
        document.body.style.overflow = 'hidden';
    }

    function closeDeleteModal() {
        document.getElementById('deleteModal').classList.remove('open');
        document.body.style.overflow = '';
    }
    document.getElementById('deleteModal').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') closeDeleteModal();
    });
</script>