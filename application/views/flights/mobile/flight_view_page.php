<?php
function flight_duration_m($dep,$arr){if(!$dep||!$arr)return '';$d=strtotime($arr)-strtotime($dep);if($d<=0)return '';return floor($d/3600).'h '.str_pad(floor(($d%3600)/60),2,'0',STR_PAD_LEFT).'m';}
$dur = flight_duration_m($flight->departure_datetime,$flight->arrival_datetime);
$dep_upper = strtoupper($flight->departure_airport??'?');
$arr_upper = strtoupper($flight->arrival_airport??'?');
?>

<link rel="stylesheet" href="<?= base_url('assets/css/flight/flight-mobile.css') ?>">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<style>
.fv-carousel {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    z-index: 5;
}
.fv-carousel-container {
    display: flex;
    overflow-x: auto;
    scroll-behavior: smooth;
    width: 100%;
    height: 100%;
    scrollbar-width: none; /* Firefox */
    -ms-overflow-style: none; /* IE and Edge */
    scroll-snap-type: x mandatory;
}
.fv-carousel-container::-webkit-scrollbar {
    display: none; /* Chrome, Safari, Opera */
}
.fv-carousel-item {
    flex: 0 0 100%;
    height: 100%;
    scroll-snap-align: start;
}
.fv-carousel-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
}
.fv-carousel-btn {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(0,0,0,0.5);
    color: white;
    border: none;
    width: 40px;
    height: 40px;
    border-radius: 50%;
    cursor: pointer;
    z-index: 10;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
}
.fv-carousel-prev {
    left: 10px;
}
.fv-carousel-next {
    right: 10px;
}
</style>

<main class="fl-mobile-single">
    <!-- Hero map -->
    <div style="width:100%;height:481px;position:relative;overflow:hidden;" id="fvHero">
        <div id="fvHeroMap" style="width:100%;height:100%;position:absolute;inset:0;z-index:0;"></div>

        <div class="fv-hero-nav">
            <a href="<?= base_url('flights') ?>" class="fv-hero-btn">
                <img src="<?= base_url() ?>assets/icons/back-icon.svg" alt="back" style="width:24px;height:24px;">
            </a>
            <div class="fv-hero-btn-right">
                <a href="<?= base_url('flights/edit/' . $flight->id) ?>" class="fv-hero-btn" title="Edit">
                    <img src="<?= base_url() ?>assets/icons/edit-icon.svg" alt="edit" style="width:24px;height:24px;">
                </a>
            </div>
        </div>

        <?php
        $flightPhotos = !empty($flight->photos)
            ? json_decode($flight->photos, true)
            : [];
        ?>
        <?php if (!empty($flightPhotos)): ?>
        <div class="fv-carousel">
            <div class="fv-carousel-container" id="photoCarousel">
                <div class="fv-carousel-item">
                    <!-- Map view -->
                </div>
                <?php foreach ($flightPhotos as $photo): if (!$photo) continue; ?>
                    <div class="fv-carousel-item">
                        <img src="<?= base_url('uploads/banners/' . $photo) ?>" alt="Flight photo">
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
    </div>


 
    <!-- Content overlapping hero -->
    <div class="content-frame">
        <!-- Carousel dots -->
        <nav class="carousel-dots">
            <div class="c-dot active"></div>
            <div class="c-dot"></div>
            <div class="c-dot"></div>
            <div class="c-dot sm"></div>
            <div class="c-dot xs"></div>
        </nav>

        <!-- Main card -->
        <div class="card">
            <!-- Title + Pro -->
            <div style="width:100%;">
                <div class="title-row">
                    <div>
                        <h1 class="flight-title"><?= $dep_upper ?> to <?= $arr_upper ?></h1>
                        <p class="flight-meta">
                            <?= $flight->departure_datetime ? date('M d, Y', strtotime($flight->departure_datetime)) : '—' ?>
                            <?php if ($flight->flight_number): ?>&nbsp;&nbsp;•&nbsp;&nbsp;<?= htmlspecialchars($flight->flight_number) ?><?php endif; ?>
                        </p>
                    </div>
                    <a href="<?= base_url('account') ?>" class="pro-btn">Get Pro</a>
                </div>

                <!-- Tags -->
                <?php if (!empty($flight->tags)): ?>
                <div class="tags-row" style="margin-top:12px;">
                    <?php foreach (explode(',', $flight->tags) as $tag): if(trim($tag)): ?>
                    <span class="flight-tag"><span>#<?= htmlspecialchars(trim($tag)) ?></span></span>
                    <?php endif; endforeach; ?>
                </div>
                <?php endif; ?>
            </div>

            <!-- Route map section -->
            <div class="route-section">
                <div class="route-info" style="
                    background-image: url('<?= base_url('assets/icons/bg-map.png') ?>');
                    background-size: cover;
                    background-repeat: no-repeat;
                    background-position: center;
                ">
                    <div class="route-airports">
                        <div>
                            <div class="iata"><?= $dep_upper ?></div>
                            <div class="country"><?= htmlspecialchars($flight->departure_airport ?? '') ?></div>
                        </div>
                        <div class="route-mid">
                            <img src="<?= base_url() ?>assets/icons/flight-icon.svg" alt="flight">
                            <img src="<?= base_url() ?>assets/icons/flight-line-2.svg" alt="flight" style="width: 210px;     margin-top: -18px;">
                            <div class="route-duration"><?= $dur ? $dur.'&nbsp;&nbsp;•&nbsp;&nbsp;'.(number_format($flight->distance??0)).' km' : '' ?></div>
                        </div>
                        <div style="text-align:right;">
                            <div class="iata"><?= $arr_upper ?></div>
                            <div class="country"><?= htmlspecialchars($flight->arrival_airport ?? '') ?></div>
                        </div>
                    </div>
                    <div class="time-row">
                        <?php if ($flight->departure_datetime): ?>
                        <div class="time-item">
                            <div class="time-value"><?= date('g:i A', strtotime($flight->departure_datetime)) ?></div>
                            <div class="time-terminal"><?= htmlspecialchars($flight->departure_terminal ?? 'Departure Terminal') ?></div>
                        </div>
                        <?php endif; ?>
                        <?php if ($flight->arrival_datetime): ?>
                        <div class="time-item">
                            <div class="time-value"><?= date('g:i A', strtotime($flight->arrival_datetime)) ?></div>
                            <div class="time-terminal"><?= htmlspecialchars($flight->arrival_terminal ?? 'Arrival Terminal') ?></div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>



            <!-- Info boxes -->
            <div class="info-section">
                <!-- Airline -->
                <div class="info-box">
                    <div class="info-icon"><img src="<?= base_url() ?>assets/icons/image-1.png" alt="Airline"></div>
                    <div>
                        <div class="info-label">AIRLINE</div>
                        <div class="info-value"><?= htmlspecialchars($flight->airline ?? '—') ?></div>
                    </div>
                </div>
                <!-- Price -->
                <div class="info-box">
                    <div class="info-icon"><img src="<?= base_url() ?>assets/icons/dollar-icon.svg" alt="Price" style="width:28px;height:28px;"></div>
                    <div>
                        <div class="info-label">PRICE</div>
                        <div class="info-value"><?= $flight->price ? '$'.number_format($flight->price,2) : '—' ?></div>
                    </div>
                </div>
                <!-- Aircraft -->
                <div class="info-box">
                    <div class="info-icon"><img src="<?= base_url() ?>assets/icons/fan-icon.svg" alt="Aircraft" style="width:28px;height:28px;"></div>
                    <div>
                        <div class="info-label">AIRCRAFT</div>
                        <div class="info-value"><?= htmlspecialchars($flight->aircraft ?? '—') ?></div>
                    </div>
                </div>
                <!-- Seat -->
                <div class="info-box">
                    <div class="info-icon"><img src="<?= base_url() ?>assets/icons/seat-icon.svg" alt="Seat" style="width:28px;height:28px;"></div>
                    <div>
                        <div class="info-label">SEAT</div>
                        <div class="info-value"><?= htmlspecialchars(($flight->seat_number??'?').' '.ucfirst($flight->seat_position??'')) ?></div>
                    </div>
                </div>
                <!-- Meals -->
                <div class="info-box" style="grid-column:span 2;">
                    <div class="info-icon"><img src="<?= base_url() ?>assets/icons/meal-icon.svg" alt="Meals" style="width:24px;height:24px;"></div>
                    <div>
                        <div class="info-label">MEALS</div>
                        <div class="info-value"><?= htmlspecialchars($flight->meals ?? '—') ?></div>
                    </div>
                </div>
            </div>

                        <!-- Banner Ad -->
            <div style="width:100%;background:rgba(153, 198, 235, 1);;border-radius:8px;padding:20px;text-align:center;">
                <span style="font-size:16px;font-weight:600;color:var(--tintsblue-2);">Banner Ad</span>
            </div>

            <!-- Notes -->
            <?php if (!empty($flight->notes)): ?>
            <div style="width:100%;background:var(--corepure-white);border-radius:16px;padding:16px;">
                <div style="font-size:10px;font-weight:600;color:var(--neutralspanel-gray);text-transform:uppercase;margin-bottom:6px;">NOTES</div>
                <div style="font-size:12px;color:var(--neutralspanel-gray);line-height:1.7;"><?= nl2br(htmlspecialchars($flight->notes)) ?></div>
            </div>
            <?php endif; ?>

            <!-- Action buttons -->
            <div class="action-row">
                <button class="btn-delete" onclick="if(confirm('Delete this flight?')) window.location='<?= base_url('flights/delete/'.$flight->id) ?>'">
                    <img src="<?= base_url() ?>assets/icons/delete-icon.svg" alt=""> Delete Flight
                </button>
                <a href="<?= base_url('flights/edit/'.$flight->id) ?>" class="btn-edit">
                    <img src="<?= base_url() ?>assets/icons/edit-icon.svg" alt=""> Edit Flight
                </a>
            </div>
        </div>
    </div>
</main> 

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
var fvMap = L.map('fvHeroMap', {
    center: [20, 100], zoom: 2,
    zoomControl: false, attributionControl: false,
    dragging: false, scrollWheelZoom: false,
    doubleClickZoom: false, touchZoom: false, keyboard: false
});
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '', maxZoom: 19
}).addTo(fvMap);
// Use coords saved from API at flight-add time — no hardcoded list needed
var dep = (<?= (float)($flight->departure_lat ?? 0) ?> && <?= (float)($flight->departure_lng ?? 0) ?>)
    ? [<?= (float)($flight->departure_lat ?? 0) ?>, <?= (float)($flight->departure_lng ?? 0) ?>]
    : null;
 
var arr = (<?= (float)($flight->arrival_lat ?? 0) ?> && <?= (float)($flight->arrival_lng ?? 0) ?>)
    ? [<?= (float)($flight->arrival_lat ?? 0) ?>, <?= (float)($flight->arrival_lng ?? 0) ?>]
    : null;
 

    function getCurvePoints(start, end, segments = 80) {
        var points = [];

        var lat1 = start[0], lng1 = start[1];
        var lat2 = end[0],   lng2 = end[1];

        var offsetX = lng2 - lng1;
        var offsetY = lat2 - lat1;

        var r = Math.sqrt(offsetX * offsetX + offsetY * offsetY);

        // 🔥 perpendicular direction (this controls curve side)
        var normX = -offsetY / r;
        var normY =  offsetX / r;

        // 🔥 ALWAYS push curve upward
        if (normY < 0) {
            normX *= -1;
            normY *= -1;
        }

        var curveHeight = r * 0.3; // adjust curve strength

        var midLng = (lng1 + lng2) / 2 + normX * curveHeight;
        var midLat = (lat1 + lat2) / 2 + normY * curveHeight;

        var control = [midLat, midLng];

        // Quadratic Bezier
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
    // Curved arc line
    var curvePoints = getCurvePoints(dep, arr);

    L.polyline(curvePoints, {
        color: '#0057F5',
        weight: 2,
        opacity: 0.8,
        smoothFactor: 1
    }).addTo(fvMap);
 
    L.circleMarker(dep, {
        radius: 6, fillColor: '#0057F5', color: 'white', weight: 2, fillOpacity: 1
    }).addTo(fvMap);
 
    L.circleMarker(arr, {
        radius: 6, fillColor: '#F05F6E', color: 'white', weight: 2, fillOpacity: 1
    }).addTo(fvMap);
 
    fvMap.fitBounds(L.latLngBounds([dep, arr]).pad(0.3));
 
} else if (dep) {
    fvMap.setView(dep, 5);
} else if (arr) {
    fvMap.setView(arr, 5);
}

function scrollCarousel(direction) {
    var container = document.getElementById('photoCarousel');
    var scrollAmount = container.clientWidth;
    container.scrollBy({
        left: direction * scrollAmount,
        behavior: 'smooth'
    });
}

// Auto-slide every 3 seconds
setInterval(function() {
    var container = document.getElementById('photoCarousel');
    var scrollAmount = container.clientWidth;
    var maxScroll = container.scrollWidth - container.clientWidth;
    var currentScroll = container.scrollLeft;
    if (currentScroll >= maxScroll) {
        container.scrollTo({ left: 0, behavior: 'smooth' });
    } else {
        container.scrollBy({ left: scrollAmount, behavior: 'smooth' });
    }
}, 3000);
</script>