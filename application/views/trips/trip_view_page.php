<link rel="stylesheet" href="<?= base_url() ?>assets/css/trips.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<!-- HERO MAP / BANNER -->
<div class="tv-hero" id="tvHero">
    <?php if (!empty($trip->banner_photo)): ?>
        <img src="<?= base_url('uploads/banners/'.$trip->banner_photo) ?>" alt="">
    <?php else: ?>
        <div id="tvHeroMap" style="width:100%;height:100%;position:absolute;inset:0;z-index:0;"></div>
    <?php endif; ?>
    <div class="tv-hero-nav">
        <a href="<?= base_url('trips') ?>" class="tv-hero-btn">
            <img src="<?= base_url() ?>assets/icons/back-icon.svg" style="width:18px;height:18px;">
        </a>
        <a href="<?= base_url('trips/edit/'.$trip->id) ?>" class="tv-hero-btn">
            <img src="<?= base_url() ?>assets/icons/edit-icon.svg" style="width:16px;height:16px;">
        </a>
    </div>
    <div class="tv-hero-dots">
        <div class="tv-hero-dot active"></div>
        <div class="tv-hero-dot"></div>
        <div class="tv-hero-dot"></div>
        <div class="tv-hero-dot"></div>
    </div>
</div>

<!-- DETAIL CARD -->
<div class="tv-card">

    <!-- Title row -->
    <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:6px;">
        <div>
            <div class="tv-title"><?= htmlspecialchars($trip->title) ?></div>
            <div class="tv-date-line">
                <?= $trip->start_date ? date('M d, Y', strtotime($trip->start_date)) : '—' ?>
                &bull; <?= $trip->end_date ? date('M d, Y', strtotime($trip->end_date)) : '—' ?>
            </div>
        </div>
        <a href="<?= base_url('account') ?>" class="tv-get-pro">Get Pro</a>
    </div>

    <!-- Description -->
    <?php if (!empty($trip->description)): ?>
    <div class="tv-description"><?= nl2br(htmlspecialchars($trip->description)) ?></div>
    <?php endif; ?>

    <!-- Tags -->
    <?php if (!empty($trip->tags)): ?>
    <div class="tv-tags">
        <?php foreach (explode(',', $trip->tags) as $tag): if(trim($tag)): ?>
        <span class="tv-tag">#<?= htmlspecialchars(trim($tag)) ?></span>
        <?php endif; endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Flights in Trip -->
    <div class="tv-section-title">Flights in Trip</div>
    <?php if (!empty($flights)): ?>
    <div class="tv-flight-list">
        <?php foreach ($flights as $f): ?>
        <a href="<?= base_url('flights/view/'.$f->id) ?>" class="tv-flight-row">
            <div class="tv-flight-logo">
                <img src="<?= base_url() ?>assets/icons/image-1.png" alt="">
            </div>
            <div class="tv-flight-info">
                <div class="tv-flight-meta">
                    <?= $f->departure_datetime ? date('M d, Y', strtotime($f->departure_datetime)) : '—' ?>
                    <?php if ($f->flight_number): ?> &bull; <?= htmlspecialchars($f->flight_number) ?><?php endif; ?>
                </div>
                <div class="tv-flight-route">
                    <?= strtoupper($f->departure_airport) ?>
                    <span class="arr">→</span>
                    <?= strtoupper($f->arrival_airport) ?>
                </div>
            </div>
            <i class="bi bi-chevron-right tv-flight-chevron"></i>
        </a>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p style="font-size:13px;color:var(--muted);margin-bottom:16px;">No flights linked to this trip yet.</p>
    <?php endif; ?>

    <!-- Banner Ad -->
    <div class="tr-banner-ad tr-banner-ad-list" style="margin:20px 0;">Banner Ad</div>

    <!-- Travel Companions -->
    <?php if (!empty($trip->companions)): ?>
    <div class="tv-section-title">Travel Companions</div>
    <div class="tv-companions-grid">
        <?php foreach (explode(',', $trip->companions) as $c): if(trim($c)): ?>
        <div class="tv-companion-chip">
            <div class="tv-companion-avatar"><?= strtoupper(substr(trim($c),0,1)) ?></div>
            <?= htmlspecialchars(trim($c)) ?>
        </div>
        <?php endif; endforeach; ?>
    </div>
    <?php endif; ?>

    <!-- Notes -->
    <?php if (!empty($trip->notes)): ?>
    <div class="tv-section-title">Notes</div>
    <div class="tv-notes"><?= nl2br(htmlspecialchars($trip->notes)) ?></div>
    <?php endif; ?>

    <!-- Actions -->
    <div class="tv-actions-footer">
        <button class="tv-btn-delete"
            onclick="if(confirm('Delete this trip?')) window.location='<?= base_url('trips/delete/'.$trip->id) ?>'">
            <img src="<?= base_url() ?>assets/icons/delete-icon.svg" style="width:16px;height:16px;"> Delete Trip
        </button>
        <a href="<?= base_url('trips/edit/'.$trip->id) ?>" class="tv-btn-edit">
            <img src="<?= base_url() ?>assets/icons/edit-icon.svg" style="width:16px;height:16px;"> Edit Trip
        </a>
    </div>

</div><!-- /tv-card -->

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
<?php if (empty($trip->banner_photo)): ?>
var tvMap = L.map('tvHeroMap',{center:[20,100],zoom:2,zoomControl:false,attributionControl:false,dragging:false,scrollWheelZoom:false,doubleClickZoom:false,touchZoom:false,keyboard:false});
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'',maxZoom:19}).addTo(tvMap);
var tvCoords=<?= json_encode([
    'MNL'=>[14.5086,121.0194],'NRT'=>[35.7719,140.3929],
    'LAX'=>[33.9425,-118.4081],'JFK'=>[40.6413,-73.7781],
    'LHR'=>[51.4700,-0.4543],'CDG'=>[49.0097,2.5479],
    'DXB'=>[25.2532,55.3657],'SIN'=>[1.3644,103.9915],
    'HKG'=>[22.3080,113.9185],'SYD'=>[-33.9399,151.1753],
    'ICN'=>[37.4602,126.4407],'BKK'=>[13.6900,100.7501],
    'DEL'=>[28.5562,77.1000],'BOM'=>[19.0896,72.8656],
    'YYZ'=>[43.6777,-79.6248],'YVR'=>[49.1967,-123.1815],
]) ?>;
<?php if (!empty($flights)): $f = $flights[0]; ?>
var dep=tvCoords['<?= strtoupper($f->departure_airport) ?>'];
var arr=tvCoords['<?= strtoupper($flights[count($flights)-1]->arrival_airport) ?>'];
if(dep&&arr){
    L.polyline([dep,[(dep[0]+arr[0])/2+3,(dep[1]+arr[1])/2],arr],{color:'#0057F5',weight:2,opacity:.8}).addTo(tvMap);
    L.circleMarker(dep,{radius:6,fillColor:'#0057F5',color:'white',weight:2,fillOpacity:1}).addTo(tvMap);
    L.circleMarker(arr,{radius:6,fillColor:'#F05F6E',color:'white',weight:2,fillOpacity:1}).addTo(tvMap);
    tvMap.fitBounds(L.latLngBounds([dep,arr]).pad(0.3));
}
<?php endif; ?>
<?php endif; ?>
</script>