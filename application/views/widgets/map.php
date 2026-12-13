<?php

/**
 * Widget: Flight Map
 * Key:    map
 * Vars:   $flight_coords (array of objects with departure_airport, arrival_airport)
 */
?>
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
<style>
    #w-dash-map {
        height: 310px;
        border-radius: 18px 18px 0 0 ;
        overflow: hidden;
        border: 1px solid #e4e8f0;
        box-shadow: 0 2px 14px rgba(10, 15, 30, .07);
    }

    .map-wrapper{
        position: relative;
        z-index: 1;
    }

    .map-overlay {
        position: absolute;
        inset: 0;
        pointer-events: none;
    }

    .widget-drag-handle,
    .widget-menu-btn {
        z-index: 2001 !important;
    }
</style>

<div class="map-wrapper">
    <div class="map-overlay"></div>
    <div id="w-dash-map"></div>
</div>
<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
    (function() {
        var mapEl = document.getElementById('w-dash-map');
        if (!mapEl) return;

        var map = L.map('w-dash-map').setView([20, 0], 2);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '© OpenStreetMap'
        }).addTo(map);

        var coords = {
            'MNL': [14.5086, 121.0194],
            'NRT': [35.7719, 140.3929],
            'LAX': [33.9425, -118.4081],
            'JFK': [40.6413, -73.7781],
            'LHR': [51.4700, -0.4543],
            'CDG': [49.0097, 2.5479],
            'DXB': [25.2532, 55.3657],
            'SIN': [1.3644, 103.9915],
            'HKG': [22.3080, 113.9185],
            'SYD': [-33.9399, 151.1753],
            'ICN': [37.4602, 126.4407],
            'BKK': [13.6900, 100.7501],
            'DEL': [28.5562, 77.1000],
            'BOM': [19.0896, 72.8656],
            'YYZ': [43.6777, -79.6248],
            'YVR': [49.1967, -123.1815],
            'ORD': [41.9742, -87.9073],
            'ATL': [33.6407, -84.4277],
            'FRA': [50.0379, 8.5622],
            'AMS': [52.3105, 4.7683],
            'CPH': [55.6180, 12.6561],
            'MAD': [40.4719, -3.5626],
            'DFW': [32.8998, -97.0403],
            'SFO': [37.6213, -122.3790],
            'MIA': [25.7959, -80.2870],
            'SEA': [47.4502, -122.3088],
            'PEK': [40.0799, 116.6031],
            'PVG': [31.1443, 121.8083],
            'KUL': [2.7456, 101.7072],
            'DOH': [25.2609, 51.6138],
        };

        var flights = <?= json_encode(array_map(function ($f) {
                            return [$f->departure_airport, $f->arrival_airport];
                        }, $flight_coords ?? [])) ?>;

        var bounds = [];

        var palette = [
    '#0057F5', '#E53935', '#00ACC1', '#43A047',
    '#FB8C00', '#8E24AA', '#F4511E', '#1E88E5',
    '#D81B60', '#00897B'
];

function getCurvePoints(start, end, segments) {
    segments = segments || 80;
    var points = [];
    var lat1=start[0], lng1=start[1], lat2=end[0], lng2=end[1];
    var offsetX=lng2-lng1, offsetY=lat2-lat1;
    var r=Math.sqrt(offsetX*offsetX+offsetY*offsetY);
    var normX=-offsetY/r, normY=offsetX/r;
    if(normY<0){normX*=-1;normY*=-1;}
    var curveHeight=r*0.25;
    var midLng=(lng1+lng2)/2+normX*curveHeight;
    var midLat=(lat1+lat2)/2+normY*curveHeight;
    for(var i=0;i<=segments;i++){
        var t=i/segments;
        points.push([
            (1-t)*(1-t)*lat1+2*(1-t)*t*midLat+t*t*lat2,
            (1-t)*(1-t)*lng1+2*(1-t)*t*midLng+t*t*lng2
        ]);
    }
    return points;
}

flights.forEach(function(f, idx) {
    var dep = coords[f[0]];
    var arr = coords[f[1]];
    if (!dep || !arr) return;

    bounds.push(dep);
    bounds.push(arr);

    var color = palette[idx % palette.length];
    var curve = getCurvePoints(dep, arr);

    // Shadow layer — wide, very dark, low opacity
    L.polyline(curve, {
        color: '#000000',
        weight: 2,
        opacity: 0.20,
        smoothFactor: 1
    }).addTo(map);

    // Glow layer — wide, colored, low opacity
    L.polyline(curve, {
        color: color,
        weight: 2,
        opacity: 0.38,
        smoothFactor: 1
    }).addTo(map);

    // Mid layer — medium, colored, semi-transparent
    L.polyline(curve, {
        color: color,
        weight: 2,
        opacity: 0.5,
        smoothFactor: 1
    }).addTo(map);

    // Top layer — thin, full opacity, crisp
    L.polyline(curve, {
        color: color,
        weight: 1.5,
        opacity: 1,
        smoothFactor: 1
    }).addTo(map);

    L.circleMarker(dep, {
        radius: 5,
        fillColor: color,
        color: 'white',
        weight: 2,
        fillOpacity: 1
    }).bindTooltip(f[0]).addTo(map);

    L.circleMarker(arr, {
        radius: 5,
        fillColor: color,
        color: 'white',
        weight: 2,
        fillOpacity: 1
    }).bindTooltip(f[1]).addTo(map);
});

        if (bounds.length > 0) {
            try {
                map.fitBounds(bounds, {
                    padding: [30, 30]
                });
            } catch (e) {}
        }
    })();
</script>