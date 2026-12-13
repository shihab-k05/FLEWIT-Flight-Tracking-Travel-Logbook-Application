<?php
// Airport coords for OSM map
$airport_coords = ['MNL'=>[14.5086,121.0194],'NRT'=>[35.7719,140.3929],'LAX'=>[33.9425,-118.4081],'JFK'=>[40.6413,-73.7781],'LHR'=>[51.4700,-0.4543],'CDG'=>[49.0097,2.5479],'DXB'=>[25.2532,55.3657],'SIN'=>[1.3644,103.9915],'HKG'=>[22.3080,113.9185],'SYD'=>[-33.9399,151.1753],'ICN'=>[37.4602,126.4407],'BKK'=>[13.6900,100.7501],'DEL'=>[28.5562,77.1000],'BOM'=>[19.0896,72.8656]];
$current_view = $this->input->get('view') ?: 'grid';
function fl_m_url($changes=[]) { $p=array_merge($_GET,$changes); $p=array_filter($p,fn($v)=>$v!==''&&$v!==null); return '?'.http_build_query($p); }
?>

<link rel="stylesheet" href="<?= base_url() ?>assets/css/flight/flight-tablet.css">

<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<main class="fl-tablet-page">
    <!-- Background map -->
    <img class="bg-map" src="<?= base_url() ?>assets/img/map-1.png" alt="" aria-hidden="true">

    <!-- Page header -->
    <section class="fl-tablet-header-section">
        <div class="fl-tablet-header-left">
            <h1 class="fl-tablet-page-title">Flights</h1>
            <p class="fl-tablet-page-sub">All your flights at a glance.</p>
        </div>
        <a href="<?= base_url('flights/add') ?>" class="fl-tablet-add-btn">
            <img src="<?= base_url() ?>assets/icons/icons-small-8.svg" alt="">
            <span>Add Flight</span>
        </a>
    </section>

    <!-- White content panel -->
    <div class="fl-tablet-content-panel">

        <!-- Controls -->
        <div class="fl-tablet-controls">
            <div class="fl-tablet-controls-top">
                <div class="fl-tablet-ctrl-btns">
                    <button class="fl-tablet-ctrl-btn <?= ($sort_col!=='departure_datetime'||$sort_dir!=='DESC')?'active':'' ?>" onclick="openModal('tSortModal')">
                        <img src="<?= base_url() ?>assets/icons/sort-icon.svg" alt="">
                        <span>Sort</span>
                    </button>
                    <button class="fl-tablet-ctrl-btn <?= !empty($active_filters)?'active':'' ?>" onclick="openModal('tFilterModal')">
                        <img src="<?= base_url() ?>assets/icons/filter-icon.svg" alt="">
                        <span>Filter</span>
                    </button>
                </div>
                <div class="fl-tablet-view-toggle">
                    <a href="<?= base_url('flights').fl_m_url(['view'=>'grid']) ?>" class="fl-tablet-view-btn <?= $current_view==='grid'?'active':'' ?>">
                        <img src="<?= base_url() ?>assets/icons/grid-icon.svg" alt="Grid">
                    </a>
                    <a href="<?= base_url('flights').fl_m_url(['view'=>'list']) ?>" class="fl-tablet-view-btn <?= $current_view==='list'?'active':'' ?>">
                        <img src="<?= base_url() ?>assets/icons/list-icon.svg" alt="List">
                    </a>
                </div>
            </div>

            <?php if (!empty($active_filters) || ($sort_col!=='departure_datetime'||$sort_dir!=='DESC')): ?>
            <div class="fl-tablet-filter-pills">
                <?php foreach($active_filters as $key=>$val): ?>
                <button class="fl-tablet-filter-pill" onclick="window.location='<?= base_url('flights').fl_m_url([$key=>'','page'=>1]) ?>'">
                    <span><?= htmlspecialchars($val) ?></span>
                    <img src="<?= base_url() ?>assets/icons/icons-small-2.svg" alt="Remove">
                </button>
                <?php endforeach; ?>
                <?php if ($sort_col!=='departure_datetime'||$sort_dir!=='DESC'): ?>
                <button class="fl-tablet-filter-pill" onclick="window.location='<?= base_url('flights').fl_m_url(['sort'=>'departure_datetime','dir'=>'DESC','page'=>1]) ?>'">
                    <span>Sort Applied</span>
                    <img src="<?= base_url() ?>assets/icons/icons-small-2.svg" alt="Remove">
                </button>
                <?php endif; ?>
                <button class="fl-tablet-clear-btn" onclick="window.location='<?= base_url('flights').fl_m_url(['cabin'=>'','seat'=>'','airline'=>'','date_from'=>'','date_to'=>'','date_range'=>'','sort'=>'departure_datetime','dir'=>'DESC','page'=>1]) ?>'">Clear all filters</button>
            </div>
            <?php endif; ?>
        </div>

        <?php if (empty($flights)): ?>
        <div style="text-align:center;padding:48px 16px;">
            <img src="<?= base_url() ?>assets/icons/icon-ionicons-filled-airplane-1.svg" style="width:56px;height:56px;opacity:.3;margin-bottom:16px;">
            <div style="font-size:16px;font-weight:600;color:var(--corejet-black);margin-bottom:6px;">No flights found</div>
            <div style="font-size:12px;color:var(--neutralspanel-gray);"><?= !empty($active_filters)?'Try clearing filters.':'Log your first flight to get started.' ?></div>
        </div>

        <?php else: ?>
        <!-- 2-column grid -->
        <div class="fl-tablet-grid">
        <?php
        $gi = 0;
        $chunk = array_chunk($flights, 3);
        foreach ($chunk as $row_idx => $row):
            // Banner ad every 4 rows (8 cards)
            if ($row_idx > 0 && $row_idx % 3 === 0): ?>
            <div class="fl-tablet-grid-row">
                <div class="fl-tablet-banner-ad" style="grid-column:span 2;"><span>Banner Ad</span></div>
            </div>
            <?php endif; ?>
            <div class="fl-tablet-grid-row">
            <?php foreach ($row as $f):
                $dep = strtoupper($f->departure_airport ?? '?');
                $arr = strtoupper($f->arrival_airport ?? '?');
            ?>
            <a href="<?= base_url('flights/view/'.$f->id) ?>" class="fl-tablet-card">
                <div class="fl-tablet-card-map" id="tmap_<?= $f->id ?>">
                    <div class="fl-tablet-card-dots">
                        <span class="fl-tablet-card-dot active"></span>
                        <span class="fl-tablet-card-dot"></span>
                        <span class="fl-tablet-card-dot"></span>
                        <span class="fl-tablet-card-dot sm"></span>
                        <span class="fl-tablet-card-dot xs"></span>
                    </div>
                </div>
                <div class="fl-tablet-card-body">
                    <span class="fl-tablet-card-meta">
                        <?= $f->departure_datetime ? date('M d, Y', strtotime($f->departure_datetime)) : '—' ?>
                        <?php if($f->flight_number): ?>&nbsp;&nbsp;•&nbsp;&nbsp;<?= htmlspecialchars($f->flight_number) ?><?php endif; ?>
                    </span>
                    <div class="fl-tablet-card-route">
                        <span><?= $dep ?></span>
                        <img src="<?= base_url() ?>assets/icons/icons-small-1.svg" alt="→" style="width:12px;height:12px;">
                        <span><?= $arr ?></span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
            <!-- Fill empty slot if odd number -->
            <?php if (count($row) === 1): ?><div style="flex:1;"></div><?php endif; ?>
            </div>
        <?php endforeach; ?>
        </div>
        <?php endif; ?>

        <!-- Pagination (simplified for mobile) -->
        <?php if ($total > 0): ?>
        <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 0;font-size:10px;color:var(--neutralspanel-gray);">
            <span><?= number_format($offset+1) ?>–<?= number_format(min($offset+$per_page,$total)) ?> of <?= number_format($total) ?></span>
            <div style="display:flex;gap:6px;align-items:center;">
                <?php if ($page > 1): ?>
                <a href="<?= base_url('flights').fl_m_url(['page'=>$page-1]) ?>" style="width:32px;height:32px;border:1px solid var(--neutralslight-gray);border-radius:8px;display:flex;align-items:center;justify-content:center;text-decoration:none;"><i class="bi bi-chevron-left" style="font-size:13px;color:var(--neutralspanel-gray);"></i></a>
                <?php endif; ?>
                <span style="font-weight:600;"><?= $page ?> / <?= $total_pages ?></span>
                <?php if ($page < $total_pages): ?>
                <a href="<?= base_url('flights').fl_m_url(['page'=>$page+1]) ?>" style="width:32px;height:32px;border:1px solid var(--neutralslight-gray);border-radius:8px;display:flex;align-items:center;justify-content:center;text-decoration:none;"><i class="bi bi-chevron-right" style="font-size:13px;color:var(--neutralspanel-gray);"></i></a>
                <?php endif; ?>
            </div>
        </div>
        <?php endif; ?>
    </div><!-- /fl-tablet-content-panel -->
</main>

<!-- SORT MODAL -->
<div style="display:none;position:fixed;inset:0;background:rgba(38,38,42,.45);z-index:900;align-items:flex-end;" id="tSortModal" onclick="if(event.target===this)closeModal('tSortModal')">
    <div style="background:#fff;border-radius:20px 20px 0 0;width:100%;padding:24px 24px 40px;max-height:80vh;overflow-y:auto;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <span style="font-size:16px;font-weight:600;background:var(--grad-brand);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;">Sort Flights</span>
            <button onclick="closeModal('tSortModal')" style="all:unset;font-size:20px;color:var(--neutralspanel-gray);cursor:pointer;"><i class="bi bi-x-lg"></i></button>
        </div>
        <?php $sort_opts=[['col'=>'departure_datetime','dir'=>'ASC','label'=>'Date: Old to New'],['col'=>'departure_datetime','dir'=>'DESC','label'=>'Date: New to Old'],['col'=>'distance','dir'=>'ASC','label'=>'Duration: Shortest first'],['col'=>'distance','dir'=>'DESC','label'=>'Duration: Longest first'],['col'=>'price','dir'=>'ASC','label'=>'Price: Low to High'],['col'=>'price','dir'=>'DESC','label'=>'Price: High to Low']];
        foreach($sort_opts as $opt): $sel=($sort_col===$opt['col']&&$sort_dir===$opt['dir']); ?>
        <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 0;border-bottom:1px solid var(--neutralslight-gray);cursor:pointer;" onclick="selectSort('<?= $opt['col'] ?>','<?= $opt['dir'] ?>',this)">
            <span style="font-size:14px;<?= $sel?'font-weight:600;background:var(--grad-brand);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;':'' ?>"><?= $opt['label'] ?></span>
            <div style="width:20px;height:20px;border-radius:50%;border:2px solid <?= $sel?'rgba(0,113,206,0.8)':'var(--neutralslight-gray)' ?>;display:flex;align-items:center;justify-content:center;">
                <?php if($sel): ?><div style="width:10px;height:10px;border-radius:50%;background:var(--grad-brand);"></div><?php endif; ?>
            </div>
        </div>
        <?php endforeach; ?>
        <div style="display:flex;gap:12px;margin-top:20px;">
            <button onclick="sortReset()" style="flex:1;padding:14px;border-radius:8px;border:1px solid var(--neutralslight-gray);background:#fff;font-size:14px;font-weight:600;cursor:pointer;">Reset</button>
            <button onclick="sortApply()" style="flex:2;padding:14px;border-radius:8px;border:none;background:var(--grad-brand);color:#fff;font-size:14px;font-weight:600;cursor:pointer;">Apply</button>
        </div>
    </div>
</div>

<!-- FILTER MODAL -->
<div style="display:none;position:fixed;inset:0;background:rgba(38,38,42,.45);z-index:900;align-items:flex-end;" id="tFilterModal" onclick="if(event.target===this)closeModal('tFilterModal')">
    <div style="background:#fff;border-radius:20px 20px 0 0;width:100%;padding:24px 24px 40px;max-height:80vh;overflow-y:auto;">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:20px;">
            <span style="font-size:16px;font-weight:600;background:var(--grad-brand);-webkit-background-clip:text;background-clip:text;-webkit-text-fill-color:transparent;">Filter Flights</span>
            <button onclick="closeModal('tFilterModal')" style="all:unset;font-size:20px;color:var(--neutralspanel-gray);cursor:pointer;"><i class="bi bi-x-lg"></i></button>
        </div>
        <form method="GET" action="<?= base_url('flights') ?>">
            <input type="hidden" name="view" value="<?= $current_view ?>">
            <input type="hidden" name="page" value="1">
            <input type="hidden" name="sort" value="<?= $sort_col ?>">
            <input type="hidden" name="dir"  value="<?= $sort_dir ?>">
            <div style="margin-bottom:12px;position:relative;">
                <span style="font-size:10px;font-weight:600;color:rgba(0,113,206,0.8);position:absolute;top:10px;left:16px;pointer-events:none;z-index:1;">Date Range</span>
                <select name="date_range" id="tDateRange" style="width:100%;padding:26px 16px 10px;border:1.5px solid rgba(0,113,206,0.6);border-radius:8px;background:#fff;font-size:14px;appearance:none;outline:none;" onchange="handleTDateRange(this.value)">
                    <option value="">All Time</option>
                    <option value="custom" <?= ($filter_date_range??'')==='custom'?'selected':'' ?>>Custom</option>
                    <option value="this_month" <?= ($filter_date_range??'')==='this_month'?'selected':'' ?>>This Month</option>
                    <option value="last_month" <?= ($filter_date_range??'')==='last_month'?'selected':'' ?>>Last Month</option>
                    <option value="this_year"  <?= ($filter_date_range??'')==='this_year' ?'selected':'' ?>>This Year</option>
                    <option value="last_year"  <?= ($filter_date_range??'')==='last_year' ?'selected':'' ?>>Last Year</option>
                </select>
            </div>
            <div id="tCustomDate" style="<?= ($filter_date_range??'')==='custom'?'display:grid;':'display:none;' ?>grid-template-columns:1fr 1fr;gap:10px;margin-bottom:12px;">
                <div style="position:relative;">
                    <span style="font-size:10px;font-weight:600;color:rgba(0,113,206,0.8);position:absolute;top:10px;left:12px;pointer-events:none;">From</span>
                    <input type="date" name="date_from" value="<?= htmlspecialchars($filter_date_from??'') ?>" style="width:100%;padding:26px 12px 10px;border:1.5px solid rgba(0,113,206,0.6);border-radius:8px;background:#fff;font-size:13px;outline:none;">
                </div>
                <div style="position:relative;">
                    <span style="font-size:10px;font-weight:600;color:rgba(0,113,206,0.8);position:absolute;top:10px;left:12px;pointer-events:none;">To</span>
                    <input type="date" name="date_to" value="<?= htmlspecialchars($filter_date_to??'') ?>" style="width:100%;padding:26px 12px 10px;border:1.5px solid rgba(0,113,206,0.6);border-radius:8px;background:#fff;font-size:13px;outline:none;">
                </div>
            </div>
            <div style="margin-bottom:12px;position:relative;">
                <select name="cabin" style="width:100%;padding:13px 16px;border:1.5px solid var(--neutralslight-gray);border-radius:8px;background:#fff;font-size:14px;appearance:none;outline:none;">
                    <option value="">Class — All</option>
                    <?php foreach(['economy','business','first','premium'] as $c): ?>
                    <option value="<?= $c ?>" <?= ($filter_cabin??'')===$c?'selected':'' ?>><?= ucfirst($c) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div style="display:flex;gap:12px;margin-top:20px;">
                <button type="button" onclick="filterReset()" style="flex:1;padding:14px;border-radius:8px;border:1px solid var(--neutralslight-gray);background:#fff;font-size:14px;font-weight:600;cursor:pointer;">Reset</button>
                <button type="submit" style="flex:2;padding:14px;border-radius:8px;border:none;background:var(--grad-brand);color:#fff;font-size:14px;font-weight:600;cursor:pointer;">Apply</button>
            </div>
        </form>
    </div>
</div>

<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
/* Modals */
function openModal(id){ var m=document.getElementById(id); m.style.display='flex'; document.body.style.overflow='hidden'; }
function closeModal(id){ document.getElementById(id).style.display='none'; document.body.style.overflow=''; }
document.addEventListener('keydown',function(e){ if(e.key==='Escape'){ ['tSortModal','tFilterModal'].forEach(closeModal); } });

/* Sort */
var _sc='<?= $sort_col ?>',_sd='<?= $sort_dir ?>';
function selectSort(col,dir,el){_sc=col;_sd=dir;el.parentNode.querySelectorAll('[onclick^="selectSort"]').forEach(function(r){r.querySelector('div:last-child').style.borderColor='var(--neutralslight-gray)';r.querySelector('div:last-child').innerHTML='';});el.querySelector('div:last-child').style.borderColor='rgba(0,113,206,0.8)';el.querySelector('div:last-child').innerHTML='<div style="width:10px;height:10px;border-radius:50%;background:var(--grad-brand);"></div>';}
function sortApply(){ window.location='<?= base_url('flights') ?>'+buildQ({sort:_sc,dir:_sd,page:1}); }
function sortReset(){ window.location='<?= base_url('flights') ?>'+buildQ({sort:'departure_datetime',dir:'DESC',page:1}); }
function handleTDateRange(v){ var r=document.getElementById('tCustomDate'); r.style.display=v==='custom'?'grid':'none'; }
function filterReset(){ window.location='<?= base_url('flights') ?>'+buildQ({date_from:'',date_to:'',date_range:'',cabin:'',seat:'',page:1}); }
function buildQ(o){ var p={}; new URLSearchParams(window.location.search).forEach(function(v,k){p[k]=v;}); Object.keys(o).forEach(function(k){if(o[k]===''||o[k]===null)delete p[k];else p[k]=o[k];}); var s=Object.keys(p).map(function(k){return encodeURIComponent(k)+'='+encodeURIComponent(p[k]);}).join('&'); return s?'?'+s:''; }

/* Mini maps */
<?php if ($current_view==='grid' && !empty($flights)): ?>
(function(){
    var coords=<?= json_encode($airport_coords) ?>;
    var flights=<?= json_encode(array_map(function($f){ return ['id'=>$f->id,'dep'=>strtoupper($f->departure_airport??''),'arr'=>strtoupper($f->arrival_airport??'')]; },$flights)) ?>;
    flights.forEach(function(f){
        var el=document.getElementById('tmap_'+f.id); if(!el) return;
        var dep=coords[f.dep],arr=coords[f.arr];
        var center=[20,100],zoom=2;
        if(dep&&arr){center=[(dep[0]+arr[0])/2,(dep[1]+arr[1])/2];var mx=Math.max(Math.abs(dep[0]-arr[0]),Math.abs(dep[1]-arr[1]));zoom=mx<5?7:mx<15?5:mx<40?4:3;}
        else if(dep){center=dep;zoom=5;} else if(arr){center=arr;zoom=5;}
        var map=L.map(el,{center:center,zoom:zoom,zoomControl:false,attributionControl:false,dragging:false,scrollWheelZoom:false,doubleClickZoom:false,touchZoom:false,keyboard:false});
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'',maxZoom:19}).addTo(map);
        if(dep&&arr){
            L.polyline([dep,[(dep[0]+arr[0])/2+3,(dep[1]+arr[1])/2],arr],{color:'#0071CE',weight:2,opacity:.8}).addTo(map);
            L.circleMarker(dep,{radius:3,fillColor:'#0071CE',color:'white',weight:1,fillOpacity:1}).addTo(map);
            L.circleMarker(arr,{radius:3,fillColor:'#F05F6E',color:'white',weight:1,fillOpacity:1}).addTo(map);
        }
    });
})();
<?php endif; ?>

var showAlert = {
    success: function(title,msg,redirect){ if(redirect) window.location=redirect; },
    error: function(title,msg){ alert(msg); }
};
</script>