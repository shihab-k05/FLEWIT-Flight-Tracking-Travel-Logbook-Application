<style>
    
</style>
<?php
$all_table_cols = [
    'title'        => 'Trip Title',
    'start_date'   => 'Start Date',
    'end_date'     => 'End Date',
    'flight_count' => 'Number of Flights',
    'companions'   => 'Travel Companion',
];
$default_cols = ['title','start_date','end_date','flight_count'];
$active_cols  = isset($visible_cols) ? $visible_cols : $default_cols;

$current_view = $this->input->get('view') ?: 'grid';
function tr_url($changes = []) {
    $params = array_merge($_GET, $changes);
    $params = array_filter($params, fn($v) => $v !== '' && $v !== null);
    return '?' . http_build_query($params);
}
$has_sort   = ($sort_col !== 'start_date' || $sort_dir !== 'DESC');
$has_filter = !empty($active_filters);

// Airport coords for map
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
    'DOH'=>[25.2609,51.6138],'KUL'=>[2.7456,101.7072],
];
?>
<link rel="stylesheet" href="<?= base_url() ?>assets/css/trips.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

<div class="tr-page">
    <div class="right-bg-img"></div>

    <!-- PAGE HEADER -->
    <div class="tr-header">
        <div>
            <div class="tr-header-title">Trips</div>
            <div class="tr-header-sub">All your trips, neatly organized.</div>
        </div>
        <a href="<?= base_url('trips/add') ?>" class="btn-add-trip">
            <i class="bi bi-plus-lg"></i> Add Trip
        </a>
    </div>

    <!-- CONTENT CARD -->
    <div class="tr-content-card">

        <!-- CONTROLS -->
        <div class="tr-controls-wrap">
            <div class="tr-controls-top">
                <div class="tr-controls-left">
                    <button class="tr-ctrl-btn <?= $has_sort?'active':'' ?>" onclick="openModal('sortModal')">
                        <img src="<?= base_url() ?>assets/icons/sort-icon.svg" style="width:18px;height:18px;"> Sort
                    </button>
                    <button class="tr-ctrl-btn <?= $has_filter?'active':'' ?>" onclick="openModal('filterModal')">
                        <img src="<?= base_url() ?>assets/icons/filter-icon.svg" style="width:18px;height:18px;"> Filter
                        <?php if ($has_filter): ?><span
                            class="tr-ctrl-badge"><?= count($active_filters) ?></span><?php endif; ?>
                    </button>
                    <?php if ($current_view==='table'): ?>
                    <button class="tr-ctrl-btn-customize" onclick="openModal('customizeModal')">
                        <i class="bi bi-pencil-square"></i> Customize Table
                    </button>
                    <?php endif; ?>
                </div>
                <div class="tr-view-toggle">
                    <a href="<?= base_url('trips').tr_url(['view'=>'grid']) ?>"
                        class="tr-view-btn <?= $current_view==='grid'?'active':'' ?>" title="Gallery">
                        <img src="<?= base_url() ?>assets/icons/grid-icon.svg" style="width:20px;height:20px;">
                    </a>
                    <a href="<?= base_url('trips').tr_url(['view'=>'list']) ?>"
                        class="tr-view-btn <?= $current_view==='list'?'active':'' ?>" title="List">
                        <img src="<?= base_url() ?>assets/icons/list-icon.svg" style="width:20px;height:20px;">
                    </a>
                    <a href="<?= base_url('trips').tr_url(['view'=>'table']) ?>"
                        class="tr-view-btn desktop-only <?= $current_view==='table'?'active':'' ?>" title="Table">
                        <img src="<?= base_url() ?>assets/icons/table-icon.svg" style="width:20px;height:20px;">
                    </a>
                </div>
            </div>
            <?php if ($has_sort || $has_filter): ?>
            <div class="tr-filters-row">
                <?php foreach ($active_filters as $key=>$val): ?>
                <span class="tr-filter-pill">
                    <?= htmlspecialchars($val) ?>
                    <button onclick="window.location='<?= base_url('trips').tr_url([$key=>'','page'=>1]) ?>'"><i
                            class="bi bi-x"></i></button>
                </span>
                <?php endforeach; ?>
                <?php if ($has_sort): ?>
                <span class="tr-filter-pill">Sort Applied
                    <button
                        onclick="window.location='<?= base_url('trips').tr_url(['sort'=>'start_date','dir'=>'DESC','page'=>1]) ?>'"><i
                            class="bi bi-x"></i></button>
                </span>
                <?php endif; ?>
                <button class="tr-clear-all"
                    onclick="window.location='<?= base_url('trips').tr_url(['date_from'=>'','date_to'=>'','date_range'=>'','sort'=>'start_date','dir'=>'DESC','page'=>1]) ?>'">Clear
                    all filters</button>
            </div>
            <?php endif; ?>
        </div>

        <?php if (empty($trips)): ?>
        <div class="tr-empty">
            <img src ="<?php echo base_url()?>assets/icons/map.svg">
            <h3 class="user_details1">No trips found</h3>
            <p><?= $has_filter ? 'Try clearing your filters.' : 'Log your first trip to get started.' ?></p>
            <a href="<?= base_url('trips/add') ?>" class="btn-add-trip" style="margin-top:16px;display:inline-flex;">
                <i class="bi bi-plus-lg"></i> Add Trip
            </a>
        </div>

        <?php elseif ($current_view==='grid'): ?>
        <!-- GRID VIEW -->
        <div class="tr-grid">
            <?php $gi=0; foreach ($trips as $t):
            if ($gi>0 && $gi%8===0): ?>
            <div class="tr-banner-ad tr-banner-ad-grid">Banner Ad</div>
            <?php endif; $gi++;
            $flight_count = $this->db->where('trip_id',$t->id)->count_all_results('flights');
            $map_id = 'trmap_'.$t->id;
            // Get first flight for map center
            $first_fl = $this->db->where('trip_id',$t->id)->order_by('departure_datetime','ASC')->limit(1)->get('flights')->row();
        ?>
            <a href="<?= base_url('trips/view/'.$t->id) ?>" class="tr-card">
                <div class="tr-card-map" id="<?= $map_id ?>">
                    <div class="tr-card-dots">
                        <div class="tr-card-dot active"></div>
                        <div class="tr-card-dot"></div>
                        <div class="tr-card-dot"></div>
                    </div>
                </div>
                <div class="tr-card-body">
                    <div class="tr-card-meta">
                        <?= $t->start_date?date('M d, Y',strtotime($t->start_date)):'—' ?>
                        <?php if ($t->end_date): ?> &bull; <?= date('M d, Y',strtotime($t->end_date)) ?><?php endif; ?>
                    </div>
                    <div class="tr-card-title"><?= htmlspecialchars($t->title) ?></div>
                    <div class="tr-card-flights">
                        <img src="<?= base_url() ?>assets/icons/plane-departure.svg" style="width:14px;height:14px;">
                        <?= $flight_count ?> Flight<?= $flight_count!=1?'s':'' ?>
                    </div>
                    <?php if (!empty($t->tags)): ?>
                    <div class="tr-card-tags">
                        <?php foreach (array_slice(explode(',', $t->tags), 0, 3) as $tag): if(trim($tag)): ?>
                        <span class="tr-card-tag"><?= htmlspecialchars(trim($tag)) ?></span>
                        <?php endif; endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </a>
            <?php endforeach; ?>
        </div>

        <?php elseif ($current_view==='list'): ?>


        <!-- LIST VIEW -->
        <div class="tr-list">
            <?php $li=0; foreach ($trips as $t):
            if ($li>0 && $li%6===0): ?>
                <div class="tr-banner-ad tr-banner-ad-list">Banner Ad</div>
            <?php endif; $li++;

            $flight_count = $this->db->where('trip_id',$t->id)->count_all_results('flights');
            ?>

            <div class="tr-list-item">

                <!-- ACTIONS -->
                <div class="tr-list-actions-bg">
                    <a href="<?= base_url('trips/edit/'.$t->id) ?>" class="tr-action-btn edit">
                        <img src="<?php echo base_url()?>/assets/icons/edit-icon.svg" style="width:14px;height:14px;">
                    </a>

                    <a href="<?= base_url('trips/delete/'.$t->id) ?>" 
                    class="tr-action-btn delete"
                    onclick="return confirm('Delete this trip?')">
                        <i class="bi bi-trash"></i>
                    </a>
                </div>

                <!-- ROW -->
                <div class="tr-list-row">
                    <div class="tr-list-main">

                        <!-- LEFT -->
                        <div class="tr-list-left" onclick="window.location='<?= base_url('trips/view/'.$t->id) ?>'">
                            <div class="tr-list-meta">
                                <?= $t->start_date?date('M d, Y',strtotime($t->start_date)):'—' ?>
                                <?php if ($t->end_date): ?> •
                                <?= date('M d, Y',strtotime($t->end_date)) ?><?php endif; ?>
                            </div>

                            <div class="tr-list-title">
                                <?= htmlspecialchars($t->title) ?>
                            </div>
                        </div>

                        <!-- RIGHT -->
                        <div class="tr-list-right">

                            <div class="tr-list-flights">
                                <img src="<?= base_url() ?>assets/icons/plane-departure.svg" style="width:14px;">
                                <?= $flight_count ?> Flights
                            </div>

                            <?php if (!empty($t->tags)): ?>
                            <div class="tr-list-tags">
                                <?php foreach (array_slice(explode(',', $t->tags), 0, 3) as $tag): ?>
                                    <span class="tr-list-tag">#<?= htmlspecialchars(trim($tag)) ?></span>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>

                            <i class="bi bi-chevron-right tr-list-chevron" onclick="slideRow(this)"></i>

                        </div>

                    </div>
                </div>

            </div>

            <?php endforeach; ?>
        </div>

        <?php else: ?>
        <!-- TABLE VIEW -->
        <div class="tr-table-wrap">
            <table class="tr-table">
                <thead>
                    <tr>
                        <?php
                        // Only required columns
                        $col_map = [
                            'title'       => 'Trip',
                            'start_date'  => 'Start Date',
                            'end_date'    => 'End Date',
                            'companions'  => 'Companions'
                        ];

                        // Active columns (IMPORTANT)
                        $active_cols = ['title','start_date','end_date','companions'];

                        foreach ($col_map as $col => $label):
                            if (!in_array($col, $active_cols)) continue;

                            $is_active = ($sort_col === $col);
                            $next_dir  = ($is_active && $sort_dir === 'ASC') ? 'DESC' : 'ASC';
                        ?>
                        <th onclick="window.location='<?= base_url('trips').tr_url(['sort'=>$col,'dir'=>$next_dir,'view'=>'table','page'=>1]) ?>'">
                            <div class="th-inner">
                                <?= $label ?>
                                <?php if ($is_active): ?>
                                    <i class="bi bi-chevron-<?= $sort_dir === 'ASC' ? 'up' : 'down' ?>"></i>
                                <?php else: ?>
                                    <i class="bi bi-chevron-expand"></i>
                                <?php endif; ?>
                            </div>
                        </th>
                        <?php endforeach; ?>

                        <!-- Edit Column -->
                        <th style="text-align:center;width:80px;">
                            <i class="bi bi-pencil-square" style="opacity:.7;"></i>
                        </th>
                    </tr>
                </thead>

                <tbody>
                    <?php $ti = 0; foreach ($trips as $t): ?>

                        <!-- Banner after every 5 rows -->
                        <?php if ($ti > 0 && $ti % 5 === 0): ?>
                        <tr>
                            <td colspan="<?= count($active_cols) + 1 ?>" style="padding:0;">
                                <div class="tr-banner-ad" style="height:70px;border-radius:0;">
                                    Banner Ad
                                </div>
                            </td>
                        </tr>
                        <?php endif; $ti++; ?>

                        <tr onclick="window.location='<?= base_url('trips/view/'.$t->id) ?>'">

                            <!-- Trip -->
                            <td class="td-title">
                                <?= htmlspecialchars($t->title) ?>
                            </td>

                            <!-- Start Date -->
                            <td class="td-date">
                                <?= $t->start_date ? date('M d, Y', strtotime($t->start_date)) : '—' ?>
                            </td>

                            <!-- End Date -->
                            <td class="td-date">
                                <?= $t->end_date ? date('M d, Y', strtotime($t->end_date)) : '—' ?>
                            </td>

                            <!-- Companions -->
                            <td style="text-align:center;">
                                <?php
                                    $companions = trim($t->companions ?? '');

                                    if (!empty($companions)) {

                                        // Split all companions (comma separated)
                                        $people = array_map('trim', explode(',', $companions));

                                        // Color palette
                                        $colors = ['#338DD8'];
                                    }
                                ?>

                                <?php if (!empty($companions)): ?>
                                    <div style="display:flex;justify-content:center;gap:4px;flex-wrap:wrap;">
                                        
                                        <?php foreach ($people as $p): 
                                            
                                            // Split name into words
                                            $words = preg_split('/\s+/', $p);

                                            $first = strtoupper(substr($words[0], 0, 1));
                                            $last  = (count($words) > 1) ? strtoupper(substr(end($words), 0, 1)) : '';

                                            $initials = $first . $last;

                                            // Pick color
                                            $bg = $colors[ord($first) % count($colors)];
                                        ?>

                                            <span class="fl-class-badge"
                                                title="<?= htmlspecialchars($p) ?>"
                                                style="display:inline-flex;align-items:center;justify-content:center;
                                                    width:32px;height:32px;border-radius:50%;
                                                    background:<?= $bg ?>;
                                                    font-size:13px;font-weight:700;color:#fff;">
                                                <?= $initials ?>
                                            </span>

                                        <?php endforeach; ?>

                                    </div>
                                <?php else: ?>
                                    <span style="color:#999;">—</span>
                                <?php endif; ?>
                            </td>

                            <!-- Edit/Delete -->
                            <td>
                                <div style="display:flex;gap:6px;justify-content:center;">
                                    
                                    <!-- Edit -->
                                    <a href="<?= base_url('trips/edit/'.$t->id) ?>" 
                                    class="fl-action-btn edit"
                                    onclick="event.stopPropagation()">
                                        <img src="<?= base_url() ?>assets/icons/edit-icon.svg"
                                            style="width:14px;height:14px;">
                                    </a>

                                    <!-- Delete -->
                                    <a href="<?= base_url('trips/delete/'.$t->id) ?>" 
                                    class="fl-action-btn del"
                                    onclick="event.stopPropagation();return confirm('Delete this trip?')">
                                        <img src="<?= base_url() ?>assets/icons/delete-icon.svg"
                                            style="width:14px;height:14px;">
                                    </a>

                                </div>
                            </td>

                        </tr>

                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>

    </div><!-- /tr-content-card -->

    <!-- PAGINATION -->
    <?php if ($total>0): ?>
    <div class="tr-pagination-wrap">
        <div class="tr-per-page">
            Items per page
            <select
                onchange="window.location='<?= base_url('trips').tr_url(['per_page'=>'__PP__','page'=>1]) ?>'.replace('__PP__',this.value)">
                <?php foreach([10,25,50,100] as $pp): ?>
                <option value="<?= $pp ?>" <?= $per_page==$pp?'selected':'' ?>><?= $pp ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="tr-count-text"><?= number_format($offset+1) ?>–<?= number_format(min($offset+$per_page,$total)) ?>
            of <?= number_format($total) ?> items</div>
        <div class="tr-pages">
            <a href="<?= base_url('trips').tr_url(['page'=>$page-1]) ?>"
                class="tr-page-btn <?= $page<=1?'disabled':'' ?>"><i class="bi bi-chevron-left"></i></a>
            <?php
            $range=2;$start=max(1,$page-$range);$end=min($total_pages,$page+$range);
            if($start>1): ?><a href="<?= base_url('trips').tr_url(['page'=>1]) ?>"
                class="tr-page-btn">1</a><?php if($start>2): ?><span class="tr-page-dots">...</span><?php endif; endif;
            for($p=$start;$p<=$end;$p++): ?><a href="<?= base_url('trips').tr_url(['page'=>$p]) ?>"
                class="tr-page-btn <?= $p==$page?'active':'' ?>"><?= $p ?></a><?php endfor;
            if($end<$total_pages): if($end<$total_pages-1): ?><span class="tr-page-dots">...</span><?php endif; ?><a
                href="<?= base_url('trips').tr_url(['page'=>$total_pages]) ?>"
                class="tr-page-btn"><?= $total_pages ?></a><?php endif; ?>
            <a href="<?= base_url('trips').tr_url(['page'=>$page+1]) ?>"
                class="tr-page-btn <?= $page>=$total_pages?'disabled':'' ?>"><i class="bi bi-chevron-right"></i></a>
        </div>
    </div>
    <?php endif; ?>

</div><!-- /tr-page -->


<!-- SORT MODAL -->
<div class="tr-modal-overlay" id="sortModal">
    <div class="tr-modal">
        <div class="tr-modal-header">
            <div class="tr-modal-title">Sort Trips</div>
            <button class="tr-modal-close" onclick="closeModal('sortModal')"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="tr-modal-body">
            <?php $sort_opts=[
                ['col'=>'start_date','dir'=>'ASC', 'label'=>'Date: Old to New'],
                ['col'=>'start_date','dir'=>'DESC','label'=>'Date: New to Old'],
                ['col'=>'end_date',  'dir'=>'ASC', 'label'=>'Duration: Shortest first'],
                ['col'=>'end_date',  'dir'=>'DESC','label'=>'Duration: Longest first'],
                ['col'=>'title',     'dir'=>'ASC', 'label'=>'Title: A to Z'],
                ['col'=>'title',     'dir'=>'DESC','label'=>'Title: Z to A'],
            ];
            foreach($sort_opts as $opt): $sel=($sort_col===$opt['col']&&$sort_dir===$opt['dir']); ?>
            <div class="tr-sort-option <?= $sel?'selected':'' ?>"
                onclick="selectSort('<?= $opt['col'] ?>','<?= $opt['dir'] ?>',this)">
                <span class="tr-sort-option-label"><?= $opt['label'] ?></span>
                <div class="tr-radio">
                    <div class="tr-radio-dot"></div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="tr-modal-footer">
            <button class="tr-modal-btn-reset" onclick="sortReset()">Reset</button>
            <button class="tr-modal-btn-apply" onclick="sortApply()">Apply</button>
        </div>
    </div>
</div>

<!-- FILTER MODAL -->
<div class="tr-modal-overlay" id="filterModal">
    <div class="tr-modal">
        <div class="tr-modal-header">
            <div class="tr-modal-title">Filter Trips</div>
            <button class="tr-modal-close" onclick="closeModal('filterModal')"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="tr-modal-body">
            <form method="GET" action="<?= base_url('trips') ?>" id="filterForm">
                <input type="hidden" name="view" value="<?= $current_view ?>">
                <input type="hidden" name="page" value="1">
                <input type="hidden" name="sort" value="<?= $sort_col ?>">
                <input type="hidden" name="dir" value="<?= $sort_dir ?>">
                <div class="tr-filter-group">
                    <div class="tr-filter-select-wrap">
                        <span class="tr-filter-date-inner-label">Date Range</span>
                        <select name="date_range" id="dateRangeSelect" class="tr-filter-select"
                            style="padding-top:26px;padding-bottom:8px;" onchange="handleDateRangeChange(this.value)">
                            <option value="">All Time</option>
                            <option value="custom" <?= ($filter_date_range??'')==='custom'    ?'selected':'' ?>>Custom
                            </option>
                            <option value="this_month" <?= ($filter_date_range??'')==='this_month'?'selected':'' ?>>This
                                Month</option>
                            <option value="last_month" <?= ($filter_date_range??'')==='last_month'?'selected':'' ?>>Last
                                Month</option>
                            <option value="this_year" <?= ($filter_date_range??'')==='this_year' ?'selected':'' ?>>This
                                Year</option>
                            <option value="last_year" <?= ($filter_date_range??'')==='last_year' ?'selected':'' ?>>Last
                                Year</option>
                        </select>
                        <i class="bi bi-chevron-down tr-filter-select-icon"></i>
                    </div>
                </div>
                <div class="tr-filter-date-row" id="customDateRow"
                    style="<?= ($filter_date_range??'')==='custom'?'':'display:none;' ?>">
                    <div class="tr-filter-date-wrap">
                        <span class="tr-filter-date-inner-label">From</span>
                        <input type="date" name="date_from" id="dateFromInput" class="tr-filter-date"
                            value="<?= htmlspecialchars($filter_date_from??'') ?>">
                        <i class="bi bi-calendar3 tr-filter-date-icon"></i>
                    </div>
                    <div class="tr-filter-date-wrap">
                        <span class="tr-filter-date-inner-label">To</span>
                        <input type="date" name="date_to" id="dateToInput" class="tr-filter-date"
                            value="<?= htmlspecialchars($filter_date_to??'') ?>">
                        <i class="bi bi-calendar3 tr-filter-date-icon"></i>
                    </div>
                </div>
            </form>
        </div>
        <div class="tr-modal-footer">
            <button class="tr-modal-btn-reset" onclick="filterReset()">Reset</button>
            <button class="tr-modal-btn-apply" onclick="document.getElementById('filterForm').submit()">Apply</button>
        </div>
    </div>
</div>

<!-- CUSTOMIZE TABLE MODAL -->
<div class="tr-modal-overlay" id="customizeModal">
    <div class="tr-modal">
        <div class="tr-modal-header">
            <div>
                <div class="tr-modal-title">Customize Table</div>
                <div class="tr-modal-sub">Choose which columns are visible in the table view.</div>
            </div>
            <button class="tr-modal-close" onclick="closeModal('customizeModal')"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="tr-modal-body" id="customizeCols">
            <div class="tr-customize-row select-all indeterminate" id="selectAllRow" onclick="toggleAllCols()">
                <span class="tr-customize-row-label">SELECT ALL</span>
                <div class="tr-checkbox" id="selectAllCheck">
                    <div class="tr-checkbox-dash"></div>
                </div>
            </div>
            <?php $col_labels=['title'=>'Trip Title','start_date'=>'Start Date','end_date'=>'End Date','flight_count'=>'Number of Flights in this Trip','companions'=>'Travel Companion'];
            foreach($col_labels as $key=>$label): $checked=in_array($key,$active_cols); ?>
            <div class="tr-customize-row <?= $checked?'checked':'' ?>" data-col="<?= $key ?>" onclick="toggleCol(this)">
                <span class="tr-customize-row-label"><?= $label ?></span>
                <div class="tr-checkbox"><i class="bi bi-check"></i></div>
            </div>
            <?php endforeach; ?>
        </div>
        <div class="tr-modal-footer">
            <button class="tr-modal-btn-reset" onclick="resetCols()">Reset</button>
            <button class="tr-modal-btn-apply" onclick="saveCols()">Apply</button>
        </div>
    </div>
</div>


<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
function openModal(id) {
    document.getElementById(id).classList.add('open');
    document.body.style.overflow = 'hidden';
}

function closeModal(id) {
    document.getElementById(id).classList.remove('open');
    document.body.style.overflow = '';
}
document.querySelectorAll('.tr-modal-overlay').forEach(function(el) {
    el.addEventListener('click', function(e) {
        if (e.target === el) closeModal(el.id);
    });
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') document.querySelectorAll('.tr-modal-overlay.open').forEach(function(el) {
        closeModal(el.id);
    });
});

var _sortCol = '<?= $sort_col ?>',
    _sortDir = '<?= $sort_dir ?>';

function selectSort(col, dir, el) {
    _sortCol = col;
    _sortDir = dir;
    document.querySelectorAll('.tr-sort-option').forEach(function(r) {
        r.classList.remove('selected');
    });
    el.classList.add('selected');
}

function sortApply() {
    window.location = '<?= base_url('trips') ?>' + buildQuery({
        sort: _sortCol,
        dir: _sortDir,
        page: 1
    });
}

function sortReset() {
    window.location = '<?= base_url('trips') ?>' + buildQuery({
        sort: 'start_date',
        dir: 'DESC',
        page: 1
    });
}

function handleDateRangeChange(val) {
    var row = document.getElementById('customDateRow');
    if (val === 'custom') {
        row.style.display = 'grid';
    } else {
        row.style.display = 'none';
        document.getElementById('dateFromInput').value = '';
        document.getElementById('dateToInput').value = '';
    }
}

function filterReset() {
    window.location = '<?= base_url('trips') ?>' + buildQuery({
        date_from: '',
        date_to: '',
        date_range: '',
        page: 1
    });
}

function toggleCol(row) {
    row.classList.toggle('checked');
    updateSelectAll();
}

function toggleAllCols() {
    var rows = document.querySelectorAll('#customizeCols .tr-customize-row[data-col]');
    var all = [...rows].every(function(r) {
        return r.classList.contains('checked');
    });
    rows.forEach(function(r) {
        all ? r.classList.remove('checked') : r.classList.add('checked');
    });
    updateSelectAll();
}

function updateSelectAll() {
    var rows = document.querySelectorAll('#customizeCols .tr-customize-row[data-col]');
    var n = [...rows].filter(function(r) {
        return r.classList.contains('checked');
    }).length;
    var sa = document.getElementById('selectAllRow');
    var cb = document.getElementById('selectAllCheck');
    sa.classList.remove('checked', 'indeterminate');
    cb.innerHTML = '<div class="tr-checkbox-dash"></div>';
    if (n === rows.length) {
        sa.classList.add('checked');
        cb.innerHTML = '<i class="bi bi-check"></i>';
    } else if (n > 0) {
        sa.classList.add('indeterminate');
    }
}

function resetCols() {
    var defaults = ['title', 'start_date', 'end_date', 'flight_count'];
    document.querySelectorAll('#customizeCols .tr-customize-row[data-col]').forEach(function(r) {
        defaults.indexOf(r.dataset.col) !== -1 ? r.classList.add('checked') : r.classList.remove('checked');
    });
    updateSelectAll();
}

function saveCols() {
    var cols = [];
    document.querySelectorAll('#customizeCols .tr-customize-row[data-col].checked').forEach(function(r) {
        cols.push(r.dataset.col);
    });
    if (cols.length === 0) {
        alert('Please select at least one column.');
        return;
    }
    document.cookie = 'tr_visible_cols=' + encodeURIComponent(JSON.stringify(cols)) + '; path=/; max-age=' + (86400 *
        30);
    closeModal('customizeModal');
    window.location.reload();
}
updateSelectAll();

function buildQuery(overrides) {
    var p = {};
    new URLSearchParams(window.location.search).forEach(function(v, k) {
        p[k] = v;
    });
    Object.keys(overrides).forEach(function(k) {
        if (overrides[k] === '' || overrides[k] === null) delete p[k];
        else p[k] = overrides[k];
    });
    var s = Object.keys(p).map(function(k) {
        return encodeURIComponent(k) + '=' + encodeURIComponent(p[k]);
    }).join('&');
    return s ? '?' + s : '';
}

<?php if ($current_view==='grid' && !empty($trips)): ?>
    (function() {
        var coords = <?= json_encode($airport_coords) ?>;
        var trips = <?= json_encode(array_map(function($t) {
        $fl = $this->db->where('trip_id',$t->id)->order_by('departure_datetime','ASC')->limit(1)->get('flights')->row();
        return ['id'=>$t->id,'dep'=>$fl?strtoupper($fl->departure_airport??''):'','arr'=>$fl?strtoupper($fl->arrival_airport??''):''];
    }, $trips)) ?>;
        trips.forEach(function(t) {
            var el = document.getElementById('trmap_' + t.id);
            if (!el) return;
            var dep = coords[t.dep],
                arr = coords[t.arr];
            var center = [20, 100],
                zoom = 2;
            if (dep && arr) {
                center = [(dep[0] + arr[0]) / 2, (dep[1] + arr[1]) / 2];
                var mx = Math.max(Math.abs(dep[0] - arr[0]), Math.abs(dep[1] - arr[1]));
                zoom = mx < 5 ? 7 : mx < 15 ? 5 : mx < 40 ? 4 : mx < 80 ? 3 : 2;
            } else if (dep) {
                center = dep;
                zoom = 5;
            } else if (arr) {
                center = arr;
                zoom = 5;
            }
            var map = L.map(el, {
                center: center,
                zoom: zoom,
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
            }).addTo(map);
            if (dep && arr) {
                L.polyline([dep, [(dep[0] + arr[0]) / 2 + 3, (dep[1] + arr[1]) / 2], arr], {
                    color: '#0057F5',
                    weight: 2,
                    opacity: .8
                }).addTo(map);
                L.circleMarker(dep, {
                    radius: 4,
                    fillColor: '#0057F5',
                    color: 'white',
                    weight: 2,
                    fillOpacity: 1
                }).addTo(map);
                L.circleMarker(arr, {
                    radius: 4,
                    fillColor: '#F05F6E',
                    color: 'white',
                    weight: 2,
                    fillOpacity: 1
                }).addTo(map);
            }
        });
    })();
<?php endif; ?>
</script>
<script>
function slideRow(el) {
    const item = el.closest('.tr-list-item');

    // close others
    document.querySelectorAll('.tr-list-item').forEach(i => {
        if (i !== item) i.classList.remove('active');
    });

    // toggle current
    item.classList.toggle('active');
}
</script>