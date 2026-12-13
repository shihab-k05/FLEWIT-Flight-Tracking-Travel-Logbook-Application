<link rel="stylesheet" href="<?= base_url() ?>assets/css/flight/flight-mobile.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<?php
function flight_duration($dep, $arr) {
    if (!$dep || !$arr) return '';
    $diff = strtotime($arr) - strtotime($dep);
    if ($diff <= 0) return '';
    $h = floor($diff/3600);
    $m = floor(($diff%3600)/60);
    return $h.'h '.str_pad($m,2,'0',STR_PAD_LEFT).'m';
}
function seat_letter($seat) {
    $map = ['window'=>'W','middle'=>'M','aisle'=>'A'];
    return $map[strtolower($seat ?? '')] ?? '?';
} 
$airport_coords = [
    'MNL'=>[14.5086,121.0194],'NRT'=>[35.7719,140.3929],
    'LAX'=>[33.9425,-118.4081],'JFK'=>[40.6413,-73.7781],
    'LHR'=>[51.4700,-0.4543],'CDG'=>[49.0097,2.5479],
    'DXB'=>[25.2532,55.3657],'SIN'=>[1.3644,103.9915],
    'HKG'=>[22.3080,113.9185],'SYD'=>[-33.9399,151.1753],
    'ICN'=>[37.4602,126.4407],'BKK'=>[13.6900,100.7501],
    'DEL'=>[28.5562,77.1000],'BOM'=>[19.0896,72.8656],
    'YYZ'=>[43.6777,-79.6248],'YVR'=>[49.1967,-123.1815],
    'ORD'=>[41.9742,-87.9073],'ATL'=>[33.6407,-84.4277],
    'FRA'=>[50.0379,8.5622],'AMS'=>[52.3105,4.7683],
    'CPH'=>[55.6180,12.6561],'MAD'=>[40.4719,-3.5626],
    'DFW'=>[32.8998,-97.0403],'SFO'=>[37.6213,-122.3790],
    'DOH'=>[25.2609,51.6138],'KUL'=>[2.7456,101.7072],
    'AND'=>[38.6632,7.0263],'BRT'=>[-33.8696,151.2081],
];
$current_view = $this->input->get('view') ?: 'grid';
function fl_url($changes = []) {
    $params = array_merge($_GET, $changes);
    $params = array_filter($params, fn($v) => $v !== '' && $v !== null);
    return '?' . http_build_query($params);
}

// ── Visible columns for table view (cookie-based) ─────────────
$all_table_cols = [
    'departure_datetime' => 'Departure',
    'flight_number'      => 'Flight',
    'departure_airport'  => 'From',
    'arrival_airport'    => 'To',
    'airline'            => 'Airline',
    'distance'           => 'Distance',
    'aircraft'           => 'Aircraft',
    'cabin_class'        => 'Class',
    'seat_number'        => 'Seat',
    'registration'       => 'Reg.',
    'price'              => 'Price',
];
$default_cols  = ['departure_datetime','flight_number','departure_airport','arrival_airport','airline','distance','cabin_class','price'];
$cookie_cols   = $this->input->cookie('fl_visible_cols');
$active_cols   = ($cookie_cols && is_array(json_decode($cookie_cols, true)))
    ? json_decode($cookie_cols, true)
    : $default_cols;
?>

<div class="fl-page">

    
    <!-- PAGE HEADER -->
    <div class="fl-header">
        <div>
            <div class="fl-header-title">Flights</div>
            <div class="fl-header-sub">All your flights at a glance.</div>
        </div>
        <a href="<?= base_url('flights/add') ?>" class="btn-add-flight">
            <i class="bi bi-plus-lg"></i> Add Flight
        </a>
    </div>

    <!-- CONTENT CARD: controls + grid/list/table inside one white card -->
    <div class="fl-content-card">

    <!-- CONTROLS BAR -->
    <div class="fl-controls-wrap">
        <div class="fl-controls-top">
            <div class="fl-controls-left">
                <button class="fl-ctrl-btn <?= ($sort_col!=='departure_datetime'||$sort_dir!=='DESC')?'active':'' ?>"
                        onclick="openModal('sortModal')">
                    <img src="<?= base_url() ?>assets/icons/sort-icon.svg" alt="" style="width:24px;height:24px;"> <span>Sort</span> 
                </button>
                <button class="fl-ctrl-btn <?= !empty($active_filters)?'active':'' ?>"
                        onclick="openModal('filterModal')">
                    <img src="<?= base_url() ?>assets/icons/filter-icon.svg" alt="" style="width:24px;height:24px;"">  <span>Filter</span>
                    <!-- <?php if (!empty($active_filters)): ?>
                    <span class="fl-ctrl-badge"><?= count($active_filters) ?></span>
                    <?php endif; ?> -->
                </button>
                <?php if ($current_view==='table'): ?>
                <button class="fl-ctrl-btn-customize" onclick="openModal('customizeModal')">
                    <i class="bi bi-pencil-square"></i> Customize Table
                </button>
                <?php endif; ?>
            </div> 
            <div class="fl-view-toggle">
                <a href="<?= base_url('flights').fl_url(['view'=>'grid']) ?>"
                   class="fl-view-btn <?= $current_view==='grid'?'active':'' ?>" title="Gallery">
                    <img src="<?= base_url() ?>assets/icons/grid-icon.svg" alt="" style="width:24px;height:24px;">
                </a>
                <a href="<?= base_url('flights').fl_url(['view'=>'list']) ?>"
                   class="fl-view-btn <?= $current_view==='list'?'active':'' ?>" title="List">
                    <img src="<?= base_url() ?>assets/icons/list-icon.svg" alt="" style="width:24px;height:24px;"">
                </a>
                <a href="<?= base_url('flights').fl_url(['view'=>'table']) ?>"
                   class="fl-view-btn <?= $current_view==='table'?'active':'' ?>" title="Table">
                    <img src="<?= base_url() ?>assets/icons/table-icon.svg" alt="" style="width:24px;height:24px;"">
                </a>
            </div>
        </div>

        <?php if (!empty($active_filters)||($sort_col!=='departure_datetime'||$sort_dir!=='DESC')): ?>
        <div class="fl-filters-row">
            <?php foreach ($active_filters as $key=>$val): ?>
            <span class="fl-filter-pill">
                <?= htmlspecialchars($val) ?>
                <button onclick="window.location='<?= base_url('flights').fl_url([$key=>'','page'=>1]) ?>'">
                    <img src="<?= base_url() ?>assets/icons/cross-icon.svg" alt="" style="width:12px;height:12px;">
                </button>
            </span>
            <?php endforeach; ?>
            <?php if ($sort_col!=='departure_datetime'||$sort_dir!=='DESC'): ?>
            <span class="fl-filter-pill">Sort Applied
                <button onclick="window.location='<?= base_url('flights').fl_url(['sort'=>'departure_datetime','dir'=>'DESC','page'=>1]) ?>'">
                    <img src="<?= base_url() ?>assets/icons/cross-icon.svg" alt="" style="width:12px;height:12px;">
                </button>
            </span>
            <?php endif; ?>
            <button class="fl-clear-all"
                onclick="window.location='<?= base_url('flights').fl_url(['cabin'=>'','seat'=>'','airline'=>'','date_from'=>'','date_to'=>'','date_range'=>'','sort'=>'departure_datetime','dir'=>'DESC','page'=>1]) ?>'">
                Clear all filters
            </button>
        </div>
        <?php endif; ?>
    </div>


    <?php if (empty($flights)): ?>
    <div class="fl-empty">
        <i class="bi bi-airplane"></i>
        <h3>No flights found</h3>
        <p><?= !empty($active_filters)?'Try clearing filters.':'Log your first flight to get started.' ?></p>
        <a href="<?= base_url('flights/add') ?>" class="btn-add-flight" style="margin-top:16px;display:inline-flex;">
            <i class="bi bi-plus-lg"></i> Add Flight
        </a>
    </div>

    <?php elseif ($current_view==='grid'): ?>
    <!-- GRID VIEW -->
    <div class="fl-grid">
    <?php $gi=0; foreach ($flights as $f):
        if ($gi>0 && $gi%6===0): ?>
        <div class="fl-banner-ad fl-banner-ad-grid" style="grid-column:span 2;">Banner Ad</div>
        <?php endif; $gi++;
        $dep_city=strtoupper($f->departure_airport??'?');
        $arr_city=strtoupper($f->arrival_airport??'?');
        $map_id='map_'.$f->id;
    ?>
    <a href="<?= base_url('flights/view/'.$f->id) ?>" class="fl-card">
        <div class="fl-card-map" id="<?= $map_id ?>">
            <div class="fl-card-dots">
                <div class="fl-card-dot active"></div>
                <div class="fl-card-dot"></div>
                <div class="fl-card-dot"></div>
            </div>
        </div>
        <div class="fl-card-body">
            <div class="fl-card-meta">
               <?= $f->departure_datetime 
                    ? strtoupper(date('M d, Y', strtotime($f->departure_datetime))) 
                    : '—' ?>

                <?php if ($f->flight_number): ?> 
                    &bull; <?= strtoupper(htmlspecialchars($f->flight_number)) ?>
                <?php endif; ?>
            </div>
            <div class="fl-card-route">
                <?= htmlspecialchars($dep_city) ?> <span class="arrow">→</span> <?= htmlspecialchars($arr_city) ?>
            </div>
        </div>
    </a>
    <?php endforeach; ?>
    </div>

    <?php elseif ($current_view==='list'): ?>
    <!-- LIST VIEW -->
    <div class="fl-list">
    <?php $li=0; foreach ($flights as $f):
        if ($li>0 && $li%6===0): ?>
        <div class="fl-banner-ad fl-banner-ad-list">Banner Ad</div>
        <?php endif; $li++;
        $duration=flight_duration($f->departure_datetime,$f->arrival_datetime);
        $cabin_label=ucfirst($f->cabin_class??'Economy');
        $seat_label=ucfirst($f->seat_position??'');
    ?>
    <div class="fl-list-row" onclick="window.location='<?= base_url('flights/view/'.$f->id) ?>'">
        <div class="fl-airline-logo">
            <img src="<?= base_url() ?>assets/icons/image-1.png" alt="">
        </div>
        <div class="fl-list-left">
            <div class="fl-list-meta">
                <?= $f->departure_datetime?date('M d, Y',strtotime($f->departure_datetime)):'—' ?>
                <?php if ($f->flight_number): ?> &bull; <?= htmlspecialchars($f->flight_number) ?><?php endif; ?>
            </div>
            <div class="fl-list-route">
                <?= htmlspecialchars(strtoupper($f->departure_airport??'?')) ?>
                <span class="arr">→</span>
                <?= htmlspecialchars(strtoupper($f->arrival_airport??'?')) ?>
            </div>
        </div>
        <div class="fl-list-info">
            <?php if ($duration): ?>
            <div class="fl-list-chip"><i class="bi bi-clock"></i> <?= $duration ?></div>
            <?php endif; ?>
            <div class="fl-list-chip">
                <i class="bi bi-person-seat"></i>
                <?= htmlspecialchars($cabin_label) ?><?= $seat_label?', '.$seat_label:'' ?>
            </div>
            <?php if ($f->aircraft): ?>
            <div class="fl-list-chip"><i class="bi bi-airplane"></i> <?= htmlspecialchars($f->aircraft) ?></div>
            <?php endif; ?>
        </div>
        <div class="fl-list-actions">
            <a href="<?= base_url('flights/edit/'.$f->id) ?>" class="fl-action-btn edit" title="Edit"
               onclick="event.stopPropagation()">
                <img src="<?= base_url() ?>assets/icons/edit-icon.svg" alt="Edit" style="width:20px;height:20px;">
            </a>
            <a href="<?= base_url('flights/delete/'.$f->id) ?>" class="fl-action-btn del" title="Delete"
               onclick="event.stopPropagation();return confirm('Delete this flight?')">
                <img src="<?= base_url() ?>assets/icons/delete-icon.svg" alt="Delete" style="width:20px;height:20px;">
            </a>
        </div>
    </div>
    <?php endforeach; ?>
    </div>

    <?php else: ?>
    <!-- TABLE VIEW — only show active_cols -->
    <div class="fl-table-wrap">
        <table class="fl-table">
            <thead>
                <tr>
                    <?php foreach ($all_table_cols as $col=>$label):
                        if (!in_array($col, $active_cols)) continue;
                        $is_active = ($sort_col===$col);
                        $next_dir  = ($is_active && $sort_dir==='ASC') ? 'DESC' : 'ASC';
                    ?>
                    <th onclick="window.location='<?= base_url('flights').fl_url(['sort'=>$col,'dir'=>$next_dir,'view'=>'table','page'=>1]) ?>'">
                        <div class="th-inner">
                            <?= $label ?>
                            <?php if ($is_active): ?>
                                <i class="bi bi-chevron-<?= $sort_dir==='ASC'?'up':'down' ?>"></i>
                            <?php else: ?>
                                <i class="bi bi-chevron-expand"></i>
                            <?php endif; ?>
                        </div>
                    </th>
                    <?php endforeach; ?>
                    <th style="text-align:center;width:80px;"><i class="bi bi-pencil-square" style="opacity:.7;"></i></th>
                </tr>
            </thead>
            <tbody>
            <?php $ti=0; foreach ($flights as $f):
                if ($ti>0&&$ti%5===0): ?>
                <tr><td colspan="<?= count($active_cols)+1 ?>" style="padding:0;">
                    <div class="fl-banner-ad" style="height:70px;border-radius:0;">Banner Ad</div>
                </td></tr>
                <?php endif; $ti++;
                $cabin=strtolower($f->cabin_class??'economy');
                $seat=strtolower($f->seat_position??'');
                $dur=flight_duration($f->departure_datetime,$f->arrival_datetime);
            ?>
            <tr onclick="window.location='<?= base_url('flights/view/'.$f->id) ?>'" style="cursor:pointer;">
                <?php if(in_array('departure_datetime',$active_cols)): ?>
                <td class="td-date"><?= $f->departure_datetime?date('M d, Y',strtotime($f->departure_datetime)):'—' ?></td>
                <?php endif; ?>
                <?php if(in_array('flight_number',$active_cols)): ?>
                <td class="td-flight"><?= htmlspecialchars($f->flight_number??'—') ?></td>
                <?php endif; ?>
                <?php if(in_array('departure_airport',$active_cols)): ?>
                <td><?= strtoupper($f->departure_airport??'—') ?></td>
                <?php endif; ?>
                <?php if(in_array('arrival_airport',$active_cols)): ?>
                <td><?= strtoupper($f->arrival_airport??'—') ?></td>
                <?php endif; ?>
                <?php if(in_array('airline',$active_cols)): ?>
                <td><?= htmlspecialchars($f->airline??'—') ?></td>
                <?php endif; ?>
                <?php if(in_array('distance',$active_cols)): ?>
                <td><?= $f->distance?number_format($f->distance).' km':'—' ?></td>
                <?php endif; ?>
                <?php if(in_array('aircraft',$active_cols)): ?>
                <td><?= htmlspecialchars($f->aircraft??'—') ?></td>
                <?php endif; ?>
                <?php if(in_array('cabin_class',$active_cols)): ?>
                <td><span class="fl-class-badge <?= $cabin ?>"><?= strtoupper(substr($cabin,0,1)) ?></span></td>
                <?php endif; ?>
                <?php if(in_array('seat_number',$active_cols)): ?>
                <td>
                    <?php if ($f->seat_number): ?>
                    <span style="font-weight:500;"><?= htmlspecialchars($f->seat_number) ?></span>
                    <?php if ($f->seat_position): ?>
                    <span class="fl-seat-badge" style="margin-left:4px;"><?= seat_letter($seat) ?></span>
                    <?php endif; ?>
                    <?php else: ?>—<?php endif; ?>
                </td>
                <?php endif; ?>
                <?php if(in_array('registration',$active_cols)): ?>
                <td><?= htmlspecialchars($f->registration??'—') ?></td>
                <?php endif; ?>
                <?php if(in_array('price',$active_cols)): ?>
                <td><?= $f->price?'$'.number_format($f->price,2):'—' ?></td>
                <?php endif; ?>
                <td>
                    <div style="display:flex;gap:6px;justify-content:center;">
                        <a href="<?= base_url('flights/edit/'.$f->id) ?>" class="fl-action-btn edit"
                           onclick="event.stopPropagation()">
                            <img src="<?= base_url() ?>assets/icons/edit-icon.svg" alt="Edit" style="width:20px;height:20px;">
                        </a>
                        <a href="<?= base_url('flights/delete/'.$f->id) ?>" class="fl-action-btn del"
                           onclick="event.stopPropagation();return confirm('Delete this flight?')">
                            <img src="<?= base_url() ?>assets/icons/delete-icon.svg" alt="Delete" style="width:20px;height:20px;">
                        </a>
                    </div>
                </td>
            </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php endif; ?>


    <!-- PAGINATION -->
    <?php if ($total>0): ?>
    <div class="fl-pagination-wrap">
        <div class="fl-per-page">
            Items per page
            <select onchange="window.location='<?= base_url('flights').fl_url(['per_page'=>'__PP__','page'=>1]) ?>'.replace('__PP__',this.value)">
                <?php foreach ([10,25,50,100] as $pp): ?>
                <option value="<?= $pp ?>" <?= $per_page==$pp?'selected':'' ?>><?= $pp ?></option>
                <?php endforeach; ?>
            </select>
            <div class="fl-count-text">
                <?= number_format($offset+1) ?>–<?= number_format(min($offset+$per_page,$total)) ?> of <?= number_format($total) ?> items
            </div>
        </div>
        
        <div class="fl-pages">
            <a href="<?= base_url('flights').fl_url(['page'=>$page-1]) ?>"
               class="fl-page-btn <?= $page<=1?'disabled':'' ?>"><img src="<?= base_url() ?>assets/icons/back-icon.svg" alt="Edit" style="width:20px;height:20px;"></i></a>
            <?php
            $range=2;$start=max(1,$page-$range);$end=min($total_pages,$page+$range);
            if ($start>1): ?>
                <a href="<?= base_url('flights').fl_url(['page'=>1]) ?>" class="fl-page-btn">1</a>
                <?php if ($start>2): ?><span class="fl-page-dots">...</span><?php endif; ?>
            <?php endif;
            for ($p=$start;$p<=$end;$p++): ?>
                <a href="<?= base_url('flights').fl_url(['page'=>$p]) ?>"
                   class="fl-page-btn <?= $p==$page?'active':'' ?>"><?= $p ?></a>
            <?php endfor;
            if ($end<$total_pages): ?>
                <?php if ($end<$total_pages-1): ?><span class="fl-page-dots">...</span><?php endif; ?>
                <a href="<?= base_url('flights').fl_url(['page'=>$total_pages]) ?>" class="fl-page-btn"><?= $total_pages ?></a>
            <?php endif; ?>
            <a href="<?= base_url('flights').fl_url(['page'=>$page+1]) ?>"
               class="fl-page-btn <?= $page>=$total_pages?'disabled':'' ?>"><img src="<?= base_url() ?>assets/icons/next-icon.svg" alt="Edit" style="width:20px;height:20px;"></i></a>
        </div>
    </div>
    <?php endif; ?>


    </div><!-- /fl-content-card -->

    

</div><!-- /fl-page -->


<!-- SORT MODAL — exact same UI, Apply/Reset now work -->
<div class="fl-modal-overlay" id="sortModal">
    <div class="fl-modal">
        <div class="fl-modal-header">
            <div class="fl-modal-title">Sort Flights</div>
            <button class="fl-modal-close" onclick="closeModal('sortModal')"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="fl-modal-body">
            <?php
            $sort_opts=[
                ['col'=>'departure_datetime','dir'=>'ASC', 'label'=>'Date: Old to New'],
                ['col'=>'departure_datetime','dir'=>'DESC','label'=>'Date: New to Old'],
                ['col'=>'distance',          'dir'=>'ASC', 'label'=>'Duration: Shortest first'],
                ['col'=>'distance',          'dir'=>'DESC','label'=>'Duration: Longest first'],
                ['col'=>'price',             'dir'=>'ASC', 'label'=>'Price: Low to High'],
                ['col'=>'price',             'dir'=>'DESC','label'=>'Price: High to Low'],
            ];
            foreach ($sort_opts as $opt):
                $sel=($sort_col===$opt['col']&&$sort_dir===$opt['dir']);
            ?>
            <div class="fl-sort-option <?= $sel?'selected':'' ?>"
                 onclick="selectSort('<?= $opt['col'] ?>','<?= $opt['dir'] ?>', this)">
                <span class="fl-sort-option-label"><?= $opt['label'] ?></span>
                <div class="fl-radio"><div class="fl-radio-dot"></div></div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="fl-modal-footer">
            <button class="fl-modal-btn-reset" onclick="sortReset()">Reset</button>
            <button class="fl-modal-btn-apply" onclick="sortApply()">Apply</button>
        </div>
    </div>
</div>

<!-- FILTER MODAL — exact same UI, date show/hide works -->
<div class="fl-modal-overlay" id="filterModal">
    <div class="fl-modal">
        <div class="fl-modal-header">
            <div class="fl-modal-title">Filter Flights</div>
            <button class="fl-modal-close" onclick="closeModal('filterModal')"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="fl-modal-body">
            <form method="GET" action="<?= base_url('flights') ?>" id="filterForm">
                <input type="hidden" name="view"  value="<?= $current_view ?>">
                <input type="hidden" name="page"  value="1">
                <input type="hidden" name="sort"  value="<?= $sort_col ?>">
                <input type="hidden" name="dir"   value="<?= $sort_dir ?>">

                <div class="fl-filter-group">
                    <div class="fl-filter-select-wrap">
                        <span class="fl-filter-date-inner-label">Date Range</span>
                        <select name="date_range" id="dateRangeSelect"
                                class="fl-filter-select" style="padding-top:26px;padding-bottom:8px;"
                                onchange="handleDateRangeChange(this.value)">
                            <option value="">All Time</option>
                            <option value="custom"     <?= ($filter_date_range??'')==='custom'    ?'selected':'' ?>>Custom</option>
                            <option value="this_month" <?= ($filter_date_range??'')==='this_month'?'selected':'' ?>>This Month</option>
                            <option value="last_month" <?= ($filter_date_range??'')==='last_month'?'selected':'' ?>>Last Month</option>
                            <option value="this_year"  <?= ($filter_date_range??'')==='this_year' ?'selected':'' ?>>This Year</option>
                            <option value="last_year"  <?= ($filter_date_range??'')==='last_year' ?'selected':'' ?>>Last Year</option>
                        </select>
                        <i class="bi bi-chevron-down fl-filter-select-icon"></i>
                    </div>
                </div>
                <div class="fl-filter-date-row" id="customDateRow"
                     style="<?= ($filter_date_range??'')==='custom'?'':'display:none;' ?>">
                    <div class="fl-filter-date-wrap">
                        <span class="fl-filter-date-inner-label">From</span>
                        <input type="date" name="date_from" id="dateFromInput" class="fl-filter-date"
                               value="<?= htmlspecialchars($filter_date_from??'') ?>">
                        <i class="bi bi-calendar3 fl-filter-date-icon"></i>
                    </div>
                    <div class="fl-filter-date-wrap">
                        <span class="fl-filter-date-inner-label">To</span>
                        <input type="date" name="date_to" id="dateToInput" class="fl-filter-date"
                               value="<?= htmlspecialchars($filter_date_to??'') ?>">
                        <i class="bi bi-calendar3 fl-filter-date-icon"></i>
                    </div>
                </div>
                <div class="fl-filter-row-2" style="margin-top:12px;">
                    <div class="fl-filter-select-wrap">
                        <select name="cabin" class="fl-filter-select">
                            <option value="">Class</option>
                            <?php foreach (['economy','business','first','premium'] as $c): ?>
                            <option value="<?= $c ?>" <?= $filter_cabin===$c?'selected':'' ?>><?= ucfirst($c) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <i class="bi bi-chevron-down fl-filter-select-icon"></i>
                    </div>
                    <div class="fl-filter-select-wrap">
                        <span class="fl-filter-date-inner-label">Seat Position</span>
                        <select name="seat" class="fl-filter-select" style="padding-top:26px;padding-bottom:8px;">
                            <option value="">All</option>
                            <?php foreach (['window','middle','aisle'] as $s): ?>
                            <option value="<?= $s ?>" <?= $filter_seat===$s?'selected':'' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <i class="bi bi-chevron-down fl-filter-select-icon"></i>
                    </div>
                </div>
            </form>
        </div>
        <div class="fl-modal-footer">
            <button class="fl-modal-btn-reset" onclick="filterReset()">Reset</button>
            <button class="fl-modal-btn-apply" onclick="document.getElementById('filterForm').submit()">Apply</button>
        </div>
    </div>
</div>

<!-- CUSTOMIZE TABLE MODAL — exact same UI, saves to cookie -->
<div class="fl-modal-overlay" id="customizeModal">
    <div class="fl-modal">
        <div class="fl-modal-header">
            <div>
                <div class="fl-modal-title">Customize Table</div>
                <div class="fl-modal-sub">Choose which columns are visible in the table view.</div>
            </div>
            <button class="fl-modal-close" onclick="closeModal('customizeModal')"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="fl-modal-body" id="customizeCols">
            <div class="fl-customize-row select-all indeterminate" id="selectAllRow" onclick="toggleAllCols()">
                <span class="fl-customize-row-label">SELECT ALL</span>
                <div class="fl-checkbox" id="selectAllCheck"><div class="fl-checkbox-dash"></div></div>
            </div>
            <?php
            $all_cols_labels=[
                'departure_datetime'=>'Departure Date',
                'flight_number'=>'Flight Number',
                'departure_airport'=>'From (Departure City)',
                'arrival_airport'=>'To (Arrival City)',
                'airline'=>'Airline',
                'distance'=>'Distance',
                'aircraft'=>'Aircraft Type',
                'cabin_class'=>'Class of Service',
                'seat_number'=>'Seat & Seat Position',
                'registration'=>'Aircraft Registration',
                'price'=>'Price',
            ];
            foreach ($all_cols_labels as $key=>$label):
                $checked=in_array($key,$active_cols);
            ?>
            <div class="fl-customize-row <?= $checked?'checked':'' ?>" data-col="<?= $key ?>" onclick="toggleCol(this)">
                <span class="fl-customize-row-label"><?= $label ?></span>
                <div class="fl-checkbox"><i class="bi bi-check"></i></div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="fl-modal-footer">
            <button class="fl-modal-btn-reset" onclick="resetCols()">Reset</button>
            <button class="fl-modal-btn-apply" onclick="saveCols()">Apply</button>
        </div>
    </div>
</div>


<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
/* ── Modal open/close ──────────────────────────────────────── */
function openModal(id){document.getElementById(id).classList.add('open');document.body.style.overflow='hidden';}
function closeModal(id){document.getElementById(id).classList.remove('open');document.body.style.overflow='';}
document.querySelectorAll('.fl-modal-overlay').forEach(function(el){
    el.addEventListener('click',function(e){if(e.target===el)closeModal(el.id);});
});
document.addEventListener('keydown',function(e){
    if(e.key==='Escape')document.querySelectorAll('.fl-modal-overlay.open').forEach(function(el){closeModal(el.id);});
});

/* ── Sort — select option, Apply navigates, Reset clears ───── */
var _sortCol = '<?= $sort_col ?>';
var _sortDir = '<?= $sort_dir ?>';

function selectSort(col, dir, el) {
    _sortCol = col; _sortDir = dir;
    document.querySelectorAll('.fl-sort-option').forEach(function(r){ r.classList.remove('selected'); });
    el.classList.add('selected');
}
function sortApply() {
    window.location = '<?= base_url('flights') ?>' + buildQuery({sort:_sortCol, dir:_sortDir, page:1});
}
function sortReset() {
    window.location = '<?= base_url('flights') ?>' + buildQuery({sort:'departure_datetime', dir:'DESC', page:1});
}

/* ── Filter — date range show/hide, reset ──────────────────── */
function handleDateRangeChange(val) {
    var row = document.getElementById('customDateRow');
    if (val === 'custom') {
        row.style.display = 'grid';
    } else {
        row.style.display = 'none';
        document.getElementById('dateFromInput').value = '';
        document.getElementById('dateToInput').value   = '';
    }
}
function filterReset() {
    window.location = '<?= base_url('flights') ?>' + buildQuery({
        cabin:'', seat:'', date_from:'', date_to:'', date_range:'', page:1
    });
}

/* ── Customize Table — toggle, save to cookie, reload ──────── */
function toggleCol(row) { row.classList.toggle('checked'); updateSelectAll(); }

function toggleAllCols() {
    var rows = document.querySelectorAll('#customizeCols .fl-customize-row[data-col]');
    var all  = [...rows].every(function(r){ return r.classList.contains('checked'); });
    rows.forEach(function(r){ all ? r.classList.remove('checked') : r.classList.add('checked'); });
    updateSelectAll();
}

function updateSelectAll() {
    var rows = document.querySelectorAll('#customizeCols .fl-customize-row[data-col]');
    var n    = [...rows].filter(function(r){ return r.classList.contains('checked'); }).length;
    var sa   = document.getElementById('selectAllRow');
    var cb   = document.getElementById('selectAllCheck');
    sa.classList.remove('checked','indeterminate');
    cb.innerHTML = '<div class="fl-checkbox-dash"></div>';
    if (n === rows.length) { sa.classList.add('checked'); cb.innerHTML = '<i class="bi bi-check"></i>'; }
    else if (n > 0)        { sa.classList.add('indeterminate'); }
}

function resetCols() {
    var defaults = ['departure_datetime','flight_number','departure_airport','arrival_airport','airline','distance','cabin_class','price'];
    document.querySelectorAll('#customizeCols .fl-customize-row[data-col]').forEach(function(r){
        defaults.indexOf(r.dataset.col) !== -1 ? r.classList.add('checked') : r.classList.remove('checked');
    });
    updateSelectAll();
}

function saveCols() {
    var cols = [];
    document.querySelectorAll('#customizeCols .fl-customize-row[data-col].checked').forEach(function(r){
        cols.push(r.dataset.col);
    });
    if (cols.length === 0) { alert('Please select at least one column.'); return; }
    // Save as cookie (30 days), then reload
    document.cookie = 'fl_visible_cols=' + encodeURIComponent(JSON.stringify(cols)) + '; path=/; max-age=' + (86400*30);
    closeModal('customizeModal');
    window.location.reload();
}

// Init select-all state on load
updateSelectAll();

/* ── URL query builder (merges with current params) ────────── */
function buildQuery(overrides) {
    var p = {};
    new URLSearchParams(window.location.search).forEach(function(v,k){ p[k]=v; });
    Object.keys(overrides).forEach(function(k){
        if(overrides[k]===''||overrides[k]===null) delete p[k];
        else p[k]=overrides[k];
    });
    var s = Object.keys(p).map(function(k){ return encodeURIComponent(k)+'='+encodeURIComponent(p[k]); }).join('&');
    return s ? '?'+s : '';
}

<?php if ($current_view==='grid' && !empty($flights)): ?>
/* ── Leaflet mini-maps (coords from DB, no hardcoded list) ── */
(function(){
    var flights = <?= json_encode(array_map(function($f) {
        return [
            'id'      => $f->id,
            'dep'     => [
                // Use saved API coords; fall back to null if not stored yet
                'lat' => isset($f->origin_lat) ? (float)$f->origin_lat : null,
                'lng' => isset($f->origin_lng) ? (float)$f->origin_lng : null,
            ],
            'arr'     => [
                'lat' => isset($f->dest_lat)   ? (float)$f->dest_lat   : null,
                'lng' => isset($f->dest_lng)   ? (float)$f->dest_lng   : null,
            ],
        ];
    }, $flights)) ?>;


    function getCurvePoints(start, end, segments = 50) {
    var points = [];

    var lat1 = start[0], lng1 = start[1];
    var lat2 = end[0],   lng2 = end[1];

    var offsetX = lng2 - lng1;
    var offsetY = lat2 - lat1;

    var r = Math.sqrt(offsetX * offsetX + offsetY * offsetY);

    var normX = -offsetY / r;
    var normY =  offsetX / r;

    // 🔥 always curve upward
    if (normY < 0) {
        normX *= -1;
        normY *= -1;
    }

    var curveHeight = r * 0.25;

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
 
    flights.forEach(function(f) {
        var el = document.getElementById('map_' + f.id);
        if (!el) return;
 
        var dep = (f.dep.lat && f.dep.lng) ? [f.dep.lat, f.dep.lng] : null;
        var arr = (f.arr.lat && f.arr.lng) ? [f.arr.lat, f.arr.lng] : null;
 
        var center = [20, 100], zoom = 2;
        if (dep && arr) {
            center = [(dep[0]+arr[0])/2, (dep[1]+arr[1])/2];
            var mx = Math.max(Math.abs(dep[0]-arr[0]), Math.abs(dep[1]-arr[1]));
            zoom = mx < 5 ? 7 : mx < 15 ? 5 : mx < 40 ? 4 : mx < 80 ? 3 : 2;
        } else if (dep) {
            center = dep; zoom = 5;
        } else if (arr) {
            center = arr; zoom = 5;
        }
 
        var map = L.map(el, {
            center: center, zoom: zoom,
            zoomControl: false, attributionControl: false,
            dragging: false, scrollWheelZoom: false,
            doubleClickZoom: false, touchZoom: false, keyboard: false
        });
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '', maxZoom: 19
        }).addTo(map);
 
        if (dep && arr) {
            var curvePoints = getCurvePoints(dep, arr);

L.polyline(curvePoints, {
    color: '#0057F5', 
    weight: 2,
    opacity: 0.8
}).addTo(map);
            L.circleMarker(dep, {
                radius: 4, fillColor: '#0057F5', color: 'white', weight: 2, fillOpacity: 1
            }).addTo(map);
            L.circleMarker(arr, {
                radius: 4, fillColor: '#F05F6E', color: 'white', weight: 2, fillOpacity: 1
            }).addTo(map);
        }
    });
})();
<?php endif; ?>
</script>