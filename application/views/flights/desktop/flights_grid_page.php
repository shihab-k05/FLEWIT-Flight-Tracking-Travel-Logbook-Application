<link rel="stylesheet" href="<?= base_url() ?>assets/css/flight/flights.css">
<link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />



<?php
function flight_duration($dep, $arr)
{
    if (!$dep || !$arr) return '';
    $diff = strtotime($arr) - strtotime($dep);
    if ($diff <= 0) return '';
    $h = floor($diff / 3600);
    $m = floor(($diff % 3600) / 60);
    return $h . 'h ' . str_pad($m, 2, '0', STR_PAD_LEFT) . 'm';
}
function seat_letter($seat)
{
    $map = ['window' => 'W', 'middle' => 'M', 'aisle' => 'A'];
    return $map[strtolower($seat ?? '')] ?? '?';
}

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
 
    $CI =& get_instance();
 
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
            if (!empty($airline->nameAirline) &&
                stripos($key, strtolower($airline->nameAirline)) !== false) {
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


$airport_coords = [
    'MNL' => [14.5086, 121.0194], 'NRT' => [35.7719, 140.3929],
    'LAX' => [33.9425, -118.4081], 'JFK' => [40.6413, -73.7781],
    'LHR' => [51.4700, -0.4543],  'CDG' => [49.0097, 2.5479],
    'DXB' => [25.2532, 55.3657],  'SIN' => [1.3644, 103.9915],
    'HKG' => [22.3080, 113.9185], 'SYD' => [-33.9399, 151.1753],
    'ICN' => [37.4602, 126.4407], 'BKK' => [13.6900, 100.7501],
    'DEL' => [28.5562, 77.1000],  'BOM' => [19.0896, 72.8656],
    'YYZ' => [43.6777, -79.6248], 'YVR' => [49.1967, -123.1815],
    'ORD' => [41.9742, -87.9073], 'ATL' => [33.6407, -84.4277],
    'FRA' => [50.0379, 8.5622],   'AMS' => [52.3105, 4.7683],
    'CPH' => [55.6180, 12.6561],  'MAD' => [40.4719, -3.5626],
    'DFW' => [32.8998, -97.0403], 'SFO' => [37.6213, -122.3790],
    'DOH' => [25.2609, 51.6138],  'KUL' => [2.7456, 101.7072],
    'AND' => [38.6632, 7.0263],   'BRT' => [-33.8696, 151.2081],
];
$current_view = $this->input->get('view') ?: 'grid';
function fl_url($changes = [])
{
    $params = array_merge($_GET, $changes);
    $params = array_filter($params, fn($v) => $v !== '' && $v !== null);
    return '?' . http_build_query($params);
}

$all_table_cols = [
    'departure_datetime' => lang('fl_col_departure'),
    'flight_number'      => lang('fl_col_flight'),
    'departure_airport'  => lang('fl_col_from'),
    'arrival_airport'    => lang('fl_col_to'),
    'airline'            => lang('fl_col_airline'),
    'distance'           => lang('fl_col_distance'),
    'aircraft'           => lang('fl_col_aircraft'),
    'cabin_class'        => lang('fl_col_class'),
    'seat_number'        => lang('fl_col_seat'),
    'duration'           => lang('fl_col_duration'),
    'registration'       => lang('fl_col_reg'),
    'price'              => lang('fl_col_airfare'),
    'distance_flown'     => lang('fl_col_distance_flown'),
];

$default_cols = [
    'departure_datetime', 'flight_number', 'departure_airport',
    'arrival_airport', 'airline', 'distance', 'aircraft', 'cabin_class', 'seat_number',
];

$cookie_cols = $this->input->cookie('fl_visible_cols');
$active_cols = ($cookie_cols && is_array(json_decode($cookie_cols, true)))
    ? json_decode($cookie_cols, true)
    : $default_cols;

if (!in_array('departure_datetime', $active_cols)) array_unshift($active_cols, 'departure_datetime');
if (!in_array('flight_number', $active_cols)) {
    $pos = array_search('departure_datetime', $active_cols);
    array_splice($active_cols, $pos + 1, 0, ['flight_number']);
}
?>


<div class="fl-page">

    <div class="right-bg-img"></div>

    <!-- PAGE HEADER -->
    <div class="fl-header">
        <div>
            <div class="fl-header-title"><?= lang('flights_title') ?></div>
            <div class="fl-header-sub"><?= lang('fl_header_sub') ?></div>
        </div>
        <a href="<?= base_url('flights/add') ?>" class="btn-add-flight">
            <i class="bi bi-plus-lg"></i> <?= lang('flights_add') ?>
        </a>
    </div>

    <!-- CONTENT CARD -->
    <div class="fl-content-card">

        <!-- CONTROLS BAR -->
        <?php if (!empty($flights)) { ?>
            <div class="fl-controls-wrap">
                <div class="fl-controls-top">
                    <div class="fl-controls-left">
                        <button class="fl-ctrl-btn <?= ($sort_col !== 'departure_datetime' || $sort_dir !== 'DESC') ? 'active' : '' ?>"
                            onclick="openModal('sortModal')">
                            <img src="<?= base_url() ?>assets/icons/sort-icon.svg" alt="" style="width:24px;height:24px;"> <span><?= lang('fl_sort') ?></span>
                        </button>
                        <button class="fl-ctrl-btn <?= !empty($active_filters) ? 'active' : '' ?>"
                            onclick="openModal('filterModal')">
                            <img src="<?= base_url() ?>assets/icons/filter-icon.svg" alt="" style="width:24px;height:24px;"> <span><?= lang('fl_filter') ?></span>
                        </button>
                        <?php if ($current_view === 'table'): ?>
                            <!-- <button class="fl-ctrl-btn-customize" onclick="openModal('customizeModal')">
                                <i class="bi bi-pencil-square"></i>
                            </button> -->
                        <?php endif; ?>
                    </div> 
                    <div class="fl-view-toggle">
                        <a href="<?= base_url('flights') . fl_url(['view' => 'grid']) ?>"
                            class="fl-view-btn <?= $current_view === 'grid' ? 'active' : '' ?>" title="Gallery">
                            <img src="<?= base_url() ?>assets/icons/<?= $current_view === 'grid' ? 'grid-icon.svg' : 'grid-icon-2.svg' ?>"
                                alt="" style="width:24px;height:24px;">
                        </a>
                        <a href="<?= base_url('flights') . fl_url(['view' => 'list']) ?>"
                            class="fl-view-btn <?= $current_view === 'list' ? 'active' : '' ?>" title="List">
                            <img src="<?= base_url() ?>assets/icons/<?= $current_view === 'list' ? 'list-color-icon.svg' : 'list-icon.svg' ?>"
                                alt="" style="width:24px;height:24px;">
                        </a>
                        
                        <a href="<?= base_url('flights') . fl_url(['view' => 'table']) ?>"
                            class="fl-view-btn <?= $current_view === 'table' ? 'active' : '' ?>" title="Table">
                            <img src="<?= base_url() ?>assets/icons/<?= $current_view === 'table' ? 'table-color-icon.svg' : 'table-icon.svg' ?>"
                                alt="" style="width:24px;height:24px;">
                        </a>
                    </div>
                </div>

                <?php if (!empty($active_filters) || ($sort_col !== 'departure_datetime' || $sort_dir !== 'DESC')): ?>
                    <div class="fl-filters-row">
                        <?php foreach ($active_filters as $key => $val): ?>
                            <span class="fl-filter-pill">
                                <?= htmlspecialchars($val) ?>
                                <button onclick="window.location='<?= base_url('flights') . fl_url([$key => '', 'page' => 1]) ?>'">
                                    <img src="<?= base_url() ?>assets/icons/cross-icon.svg" alt="" style="width:12px;height:12px;">
                                </button>
                            </span>
                        <?php endforeach; ?>
                        <?php if ($sort_col !== 'departure_datetime' || $sort_dir !== 'DESC'): ?>
                            <span class="fl-filter-pill"><?= lang('fl_sort_applied') ?>
                                <button onclick="window.location='<?= base_url('flights') . fl_url(['sort' => 'departure_datetime', 'dir' => 'DESC', 'page' => 1]) ?>'">
                                    <img src="<?= base_url() ?>assets/icons/cross-icon.svg" alt="" style="width:12px;height:12px;">
                                </button>
                            </span>
                        <?php endif; ?>
                        <button class="fl-clear-all"
                            onclick="window.location='<?= base_url('flights') . fl_url(['cabin' => '', 'seat' => '', 'airline' => '', 'date_from' => '', 'date_to' => '', 'date_range' => '', 'sort' => 'departure_datetime', 'dir' => 'DESC', 'page' => 1]) ?>'">
                            <?= lang('fl_clear_all') ?>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        <?php } ?>


        <?php if (empty($flights)): ?>
            <!-- EMPTY STATE -->
            <div class="fl-empty">
                <img class="fl-empty-icon" src="<?= base_url() ?>assets/icons/flight-icon.svg" alt="" style="height:37px;">
                <img src="<?= base_url() ?>assets/icons/flight-line-2.svg" alt="">
                <h3><?= lang('fl_empty_title') ?></h3>
                <p><?= !empty($active_filters) ? lang('fl_empty_filters') : lang('fl_empty_start') ?></p>
                <a href="<?= base_url('flights/add') ?>" class="btn-add-flight" style="margin-top:20px;display:inline-flex;">
                    <i class="bi bi-plus-lg"></i> <?= lang('flights_add') ?>
                </a>
            </div>

        <?php elseif ($current_view === 'grid'): ?>
            <!-- GRID VIEW -->
            <div class="fl-grid">
                <?php $gi = 0;
                foreach ($flights as $f):
                    if ($gi > 0 && $gi % 6 === 0): ?>
                        <?php if (!is_pro_user()) { ?>
                            <div class="fl-banner-ad fl-banner-ad-grid" style="grid-column:span 1;">Banner Ad</div>
                        <?php } ?>
                    <?php endif;
                    $gi++;
                    $dep_city = strtoupper($f->departure_airport ?? '?');
                    $arr_city = strtoupper($f->arrival_airport ?? '?');
                    $map_id   = 'map_' . $f->id;
                    ?>
                    <a href="<?= base_url('flights/view/' . $f->id) ?>" class="fl-card">
                        <div class="fl-card-map" id="<?= $map_id ?>">
                            <div class="fl-card-dots">
                                <div class="fl-card-dot active"></div>
                                <div class="fl-card-dot"></div>
                                <div class="fl-card-dot"></div>
                            </div>
                        </div>
                        <div class="fl-card-body">
                            <div class="fl-card-meta">
                                <?= $f->departure_datetime ? strtoupper(date('M d, Y', strtotime($f->departure_datetime))) : '—' ?>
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

        <?php elseif ($current_view === 'list'): ?>
            <!-- LIST VIEW -->
            <div class="fl-list">
                <?php $li = 0;
                foreach ($flights as $f):
                    if ($li > 0 && $li % 6 === 0): ?>
                        <?php if (!is_pro_user()) { ?>
                            <div class="fl-banner-ad fl-banner-ad-list">Banner Ad</div>
                        <?php } ?>
                    <?php endif;
                    $li++;
                    $duration    = flight_duration($f->departure_datetime, $f->arrival_datetime);
                    $cabin_label = ucfirst($f->cabin_class ?? 'Economy');
                    $seat_label  = ucfirst($f->seat_position ?? '');
                    ?>
                    <div class="fl-list-row" onclick="window.location='<?= base_url('flights/view/' . $f->id) ?>'">
                        <div class="fl-airline-logo">
                            <img src="<?= get_airline_logo($f->airline) ?>" alt="<?= htmlspecialchars($f->airline ?? 'Airline') ?>">
                        </div>
                        <div class="fl-list-left">
                            <div class="fl-list-meta">
                                <?= $f->departure_datetime ? date('M d, Y', strtotime($f->departure_datetime)) : '—' ?>
                                <?php if ($f->flight_number): ?> &bull; <?= htmlspecialchars($f->flight_number) ?><?php endif; ?>
                            </div>
                            <div class="fl-list-route">
                                <?= htmlspecialchars(strtoupper($f->departure_airport ?? '?')) ?>
                                <span class="arr">→</span>
                                <?= htmlspecialchars(strtoupper($f->arrival_airport ?? '?')) ?>
                            </div>
                        </div>
                        <div class="fl-list-info">
                            <?php if ($duration): ?>
                                <div class="fl-list-chip" style="display:flex;align-items:center;gap:4px; width: 70px;">
                                    <img src="<?= base_url() ?>assets/icons/clock-icon.png" alt="" style="width:19px;height:19px;">
                                     <?= $duration ?></div>
                            <?php endif; ?>
                            <?php if ($cabin_label): ?>
                                <div class="fl-list-chip" style="display:flex;align-items:center;gap:4px; width: 145px;">
                                    <img src="<?= base_url() ?>assets/icons/seat-icon-2.svg" alt="" style="width:19px;height:19px;">
                                    <?= htmlspecialchars($cabin_label) ?><?= $seat_label ? ', ' . $seat_label : '' ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($f->aircraft): ?>
                                <div class="fl-list-chip" style="display:flex;align-items:center;gap:4px; width: 150px;">
                                    <img src="<?= base_url() ?>assets/icons/fan-icon-2.svg" alt="" style="width:19px;height:19px;">
                                    <?= htmlspecialchars($f->aircraft) ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="fl-list-actions">
                            <a id="ls-edit-flight" href="<?= base_url('flights/edit/' . $f->id) ?>" class="fl-action-btn edit" title="<?= lang('btn_edit') ?>"
                                onclick="event.stopPropagation()">
                                <img src="<?= base_url() ?>assets/icons/edit-icon.svg" alt="Edit" style="width:20px;height:20px;">
                            </a>
                           <a id="ls-delete-flight" href="#" class="fl-action-btn del" title="<?= lang('btn_delete') ?>"
                                onclick="event.stopPropagation();openDeleteModal(<?= $f->id ?>, '<?= addslashes($f->departure_airport ?? '?') ?>', '<?= addslashes($f->arrival_airport ?? '?') ?>')">
                                <img src="<?= base_url() ?>assets/icons/delete-icon.svg" alt="Delete" style="width:20px;height:20px;">
                            </a>
                           <a id="ls-next-flight" class="fl-action-btn del" title="<?= lang('btn_delete') ?>"
                                onclick="event.stopPropagation();openDeleteModal(<?= $f->id ?>, '<?= addslashes($f->departure_airport ?? '?') ?>', '<?= addslashes($f->arrival_airport ?? '?') ?>')">
                                <img src="<?= base_url() ?>assets/icons/next-icon.svg" alt="Delete" style="width:20px;height:20px;">
                            </a>
                            
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>

        <?php else: ?>
            <!-- TABLE VIEW -->
            <div class="fl-table-wrap">
                <table class="fl-table">
                    <thead>
                        <tr>
                            <?php
                            foreach ($all_table_cols as $col => $label):
                                if (!in_array($col, $active_cols)) continue;
                                $sortable_col = $col;
                                if ($col === 'duration')       $sortable_col = 'departure_datetime';
                                if ($col === 'distance_flown') $sortable_col = 'distance';
                                $is_active = ($sort_col === $sortable_col && $col !== 'duration');
                                $next_dir  = ($is_active && $sort_dir === 'ASC') ? 'DESC' : 'ASC';
                            ?>
                                <th onclick="window.location='<?= base_url('flights') . fl_url(['sort' => $sortable_col, 'dir' => $next_dir, 'view' => 'table', 'page' => 1]) ?>'">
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
                            <th style="text-align:center;width:80px;">
                                <i onclick="openModal('customizeModal')" class="bi bi-pencil-square"></i>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $ti = 0;
                        foreach ($flights as $f):
                            if ($ti > 0 && $ti % 5 === 0): ?>
                                <tr>
                                    <td colspan="<?= count($active_cols) + 1 ?>" style="padding:0;">
                                        <?php if (!is_pro_user()): ?>
                                            <div class="fl-banner-ad" style="height:70px;border-radius:0;">Banner Ad</div>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endif;
                            $ti++;
                            $cabin = strtolower($f->cabin_class ?? 'economy');
                            $seat  = strtolower($f->seat_position ?? '');
                            $dur   = flight_duration($f->departure_datetime, $f->arrival_datetime);
                            $cabin_colors = [
                                'economy'  => '#4CAF50', 'business' => '#2196F3',
                                'first'    => '#9C27B0', 'premium'  => '#FF9800',
                            ];
                            $cabin_bg = $cabin_colors[$cabin] ?? '#4CAF50';
                            ?>
                            <tr onclick="window.location='<?= base_url('flights/view/' . $f->id) ?>'" style="cursor:pointer;">
                                <?php foreach ($all_table_cols as $col => $label):
                                    if (!in_array($col, $active_cols)) continue; ?>

                                    <?php if ($col === 'departure_datetime'): ?>
                                        <td class="td-date">
                                            <?= $f->departure_datetime ? strtoupper(date('M d, Y', strtotime($f->departure_datetime))) : '—' ?>
                                        </td>

                                    <?php elseif ($col === 'flight_number'): ?>
                                        <td class="td-flight">
                                            <?= $f->flight_number ? htmlspecialchars(strtoupper($f->flight_number)) : '—' ?>
                                        </td>

                                    <?php elseif ($col === 'departure_airport'): ?>
                                        <td><?= $f->departure_airport ? htmlspecialchars(strtoupper($f->departure_airport)) : '—' ?></td>

                                    <?php elseif ($col === 'arrival_airport'): ?>
                                        <td><?= $f->arrival_airport ? htmlspecialchars(strtoupper($f->arrival_airport)) : '—' ?></td>

                                    <?php elseif ($col === 'airline'): ?>
                                        <td><?= $f->airline ? htmlspecialchars($f->airline) : '—' ?></td>

                                    <?php elseif ($col === 'distance'): ?>
                                        <td><?= $f->distance ? number_format($f->distance) . ' km' : '—' ?></td>

                                    <?php elseif ($col === 'aircraft'): ?>
                                        <td><?= $f->aircraft ? htmlspecialchars($f->aircraft) : '—' ?></td>

                                    <?php elseif ($col === 'cabin_class'): ?>
                                        <td style="text-align:center;">
                                            <span class="fl-class-badge <?= $cabin ?>"
                                                style="display:inline-flex;align-items:center;justify-content:center;
                                                       width:32px;height:32px;border-radius:50%;
                                                       background:<?= $cabin_bg ?>;
                                                       font-size:13px;font-weight:700;color:#fff;">
                                                <?= strtoupper(substr($cabin, 0, 1)) ?>
                                            </span>
                                        </td>

                                    <?php elseif ($col === 'seat_number'): ?>
                                        <td style="text-align:center;">
                                            <?php if ($f->seat_number): ?>
                                                <span style="font-weight:500;"><?= htmlspecialchars($f->seat_number) ?></span>
                                                <?php if ($f->seat_position): ?>
                                                    <span class="fl-seat-badge <?= $seat?>"
                                                        style="margin-left:4px;background:#0066cc;color:#fff;
                                                               padding:2px 6px;border-radius:3px;
                                                               font-size:11px;font-weight:700;display:inline-block;">
                                                        <?= seat_letter($seat) ?>
                                                    </span>
                                                <?php endif; ?>
                                            <?php else: ?>—<?php endif; ?>
                                        </td>

                                    <?php elseif ($col === 'duration'): ?>
                                        <td><?= $dur ? $dur : '—' ?></td>

                                    <?php elseif ($col === 'registration'): ?>
                                        <td><?= $f->registration ? htmlspecialchars($f->registration) : '—' ?></td>

                                    <?php elseif ($col === 'price'): ?>
                                        <td><?= ($f->price && $f->price > 0) ? '$' . number_format($f->price, 2) : '—' ?></td>

                                    <?php elseif ($col === 'distance_flown'): ?>
                                        <td><?= $f->distance ? number_format($f->distance) . ' km' : '—' ?></td>

                                    <?php else: ?>
                                        <td>—</td>
                                    <?php endif; ?>

                                <?php endforeach; ?>

                                <td style="text-align:center;">
                                    <div style="display:flex;gap:6px;justify-content:center;">
                                        <a style="padding:0px;" href="<?= base_url('flights/edit/' . $f->id) ?>" class="fl-action-btn edit" title="<?= lang('btn_edit') ?>"
                                            onclick="event.stopPropagation()">
                                            <img src="<?= base_url() ?>assets/icons/edit-icon.svg" alt="Edit" style="width:15px;height:15px;">
                                        </a>
                                        <a style="padding:0px;" href="#" class="fl-action-btn del" title="<?= lang('btn_delete') ?>"
                                            onclick="event.stopPropagation();openDeleteModal(<?= $f->id ?>, '<?= addslashes($f->departure_airport ?? '?') ?>', '<?= addslashes($f->arrival_airport ?? '?') ?>')">
                                            <img src="<?= base_url() ?>assets/icons/delete-icon.svg" alt="Delete" style="width:15px;height:15px;">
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
        <?php if ($total > 0): ?>
            <div class="fl-pagination-wrap">
                <div class="fl-per-page">
                    <?= lang('fl_items_per_page') ?>
                    <select onchange="window.location='<?= base_url('flights') . fl_url(['per_page' => '__PP__', 'page' => 1]) ?>'.replace('__PP__',this.value)">
                        <?php foreach ([10, 25, 50, 100] as $pp): ?>
                            <option value="<?= $pp ?>" <?= $per_page == $pp ? 'selected' : '' ?>><?= $pp ?></option>
                        <?php endforeach; ?>
                    </select>
                    <div class="fl-count-text">
                        <?= number_format($offset + 1) ?>–<?= number_format(min($offset + $per_page, $total)) ?> <?= lang('fl_of') ?> <?= number_format($total) ?> <?= lang('fl_items') ?>
                    </div>
                </div>

                <div class="fl-pages">
                    <a href="<?= base_url('flights') . fl_url(['page' => $page - 1]) ?>"
                        class="fl-page-btn <?= $page <= 1 ? 'disabled' : '' ?>">
                        <img src="<?= base_url() ?>assets/icons/back-icon.svg" alt="Prev" style="width:20px;height:20px;">
                    </a>
                    <?php
                    $range = 2;
                    $start = max(1, $page - $range);
                    $end   = min($total_pages, $page + $range);
                    if ($start > 1): ?>
                        <a href="<?= base_url('flights') . fl_url(['page' => 1]) ?>" class="fl-page-btn">1</a>
                        <?php if ($start > 2): ?><span class="fl-page-dots">...</span><?php endif; ?>
                    <?php endif;
                    for ($p = $start; $p <= $end; $p++): ?>
                        <a href="<?= base_url('flights') . fl_url(['page' => $p]) ?>"
                            class="fl-page-btn <?= $p == $page ? 'active' : '' ?>"><?= $p ?></a>
                    <?php endfor;
                    if ($end < $total_pages): ?>
                        <?php if ($end < $total_pages - 1): ?><span class="fl-page-dots">...</span><?php endif; ?>
                        <a href="<?= base_url('flights') . fl_url(['page' => $total_pages]) ?>" class="fl-page-btn"><?= $total_pages ?></a>
                    <?php endif; ?>
                    <a href="<?= base_url('flights') . fl_url(['page' => $page + 1]) ?>"
                        class="fl-page-btn <?= $page >= $total_pages ? 'disabled' : '' ?>">
                        <img src="<?= base_url() ?>assets/icons/next-icon.svg" alt="Next" style="width:20px;height:20px;">
                    </a>
                </div>
            </div>
        <?php endif; ?>

    </div><!-- /fl-content-card -->

</div><!-- /fl-page -->


<!-- DELETE CONFIRM MODAL -->
<div class="fl-modal-overlay" id="deleteModal">
    <div class="fl-modal">
        <div class="fl-modal-header">
            <div class="fl-modal-title" style="color: #1450c8;"><?= lang('Delete Flight') ?? 'Delete Flight' ?></div>
            <button class="fl-modal-close" onclick="closeModal('deleteModal')"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="fl-modal-body" style="padding: 24px 20px;">
            <p id="deleteModalMsg" style="font-size:15px;font-weight:600;color:#2b3a5c;margin:0 0 10px 0;line-height:1.5;"></p>
            <p style="font-size:13px;color:#8a96b0;margin:0;line-height:1.5;">
                <?= 
                //lang('fl_delete_desc') ?? 
                'This action cannot be undone. The flight record will be permanently removed from your logbook.' ?>
            </p>
        </div>
        <div style="height:1px;background:#eef0f8;margin:0 20px;"></div>
        <div class="fl-modal-footer" style="gap:12px;">
            <a id="deleteModalBtn" href="#" class="fl-modal-btn-delete">
                <i class="bi bi-trash3"></i> <?= lang('Delete Flight') ?? 'Delete Flight' ?>
            </a>
            <button class="fl-modal-btn-apply" onclick="closeModal('deleteModal')" style="flex:1;">
                <?= lang('Cancel') ?? 'Cancel' ?>
            </button>
        </div>
    </div>
</div>


<!-- SORT MODAL -->
<div class="fl-modal-overlay" id="sortModal">
    <div class="fl-modal">
        <div class="fl-modal-header">
            <div class="fl-modal-title"><?= lang('fl_sort_title') ?></div>
            <button class="fl-modal-close" onclick="closeModal('sortModal')"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="fl-modal-body">
            <?php
            $sort_opts = [
                ['col' => 'departure_datetime', 'dir' => 'ASC',  'key' => 'fl_sort_date_asc'],
                ['col' => 'departure_datetime', 'dir' => 'DESC', 'key' => 'fl_sort_date_desc'],
                ['col' => 'distance',           'dir' => 'ASC',  'key' => 'fl_sort_dur_asc'],
                ['col' => 'distance',           'dir' => 'DESC', 'key' => 'fl_sort_dur_desc'],
                ['col' => 'price',              'dir' => 'ASC',  'key' => 'fl_sort_price_asc'],
                ['col' => 'price',              'dir' => 'DESC', 'key' => 'fl_sort_price_desc'],
            ];
            foreach ($sort_opts as $opt):
                $sel = ($sort_col === $opt['col'] && $sort_dir === $opt['dir']);
            ?>
                <div class="fl-sort-option <?= $sel ? 'selected' : '' ?>"
                    onclick="selectSort('<?= $opt['col'] ?>','<?= $opt['dir'] ?>', this)">
                    <span class="fl-sort-option-label"><?= lang($opt['key']) ?></span>
                    <div class="fl-radio"><div class="fl-radio-dot"></div></div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="fl-modal-footer">
            <button class="fl-modal-btn-reset" onclick="sortReset()"><?= lang('btn_reset') ?></button>
            <button class="fl-modal-btn-apply" onclick="sortApply()"><?= lang('btn_apply') ?></button>
        </div>
    </div>
</div>

<!-- FILTER MODAL -->
<div class="fl-modal-overlay" id="filterModal">
    <div class="fl-modal">
        <div class="fl-modal-header">
            <div class="fl-modal-title"><?= lang('fl_filter_title') ?></div>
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
                        <span class="fl-filter-date-inner-label"><?= lang('fl_date_range') ?></span>
                        <select name="date_range" id="dateRangeSelect"
                            class="fl-filter-select" style="padding-top:26px;padding-bottom:8px;"
                            onchange="handleDateRangeChange(this.value)">
                            <option value=""><?= lang('fl_all_time') ?></option>
                            <option value="custom"     <?= ($filter_date_range ?? '') === 'custom'     ? 'selected' : '' ?>><?= lang('fl_custom') ?></option>
                            <option value="this_month" <?= ($filter_date_range ?? '') === 'this_month' ? 'selected' : '' ?>><?= lang('fl_this_month') ?></option>
                            <option value="last_month" <?= ($filter_date_range ?? '') === 'last_month' ? 'selected' : '' ?>><?= lang('fl_last_month') ?></option>
                            <option value="this_year"  <?= ($filter_date_range ?? '') === 'this_year'  ? 'selected' : '' ?>><?= lang('fl_this_year') ?></option>
                            <option value="last_year"  <?= ($filter_date_range ?? '') === 'last_year'  ? 'selected' : '' ?>><?= lang('fl_last_year') ?></option>
                        </select>
                        <i class="bi bi-chevron-down fl-filter-select-icon"></i>
                    </div>
                </div>
                <div class="fl-filter-date-row" id="customDateRow"
                    style="<?= ($filter_date_range ?? '') === 'custom' ? '' : 'display:none;' ?>">
                    <div class="fl-filter-date-wrap">
                        <span class="fl-filter-date-inner-label"><?= lang('flights_from') ?></span>
                        <input type="date" name="date_from" id="dateFromInput" class="fl-filter-date"
                            value="<?= htmlspecialchars($filter_date_from ?? '') ?>">
                        <i class="bi bi-calendar3 fl-filter-date-icon"></i>
                    </div>
                    <div class="fl-filter-date-wrap">
                        <span class="fl-filter-date-inner-label"><?= lang('flights_to') ?></span>
                        <input type="date" name="date_to" id="dateToInput" class="fl-filter-date"
                            value="<?= htmlspecialchars($filter_date_to ?? '') ?>">
                        <i class="bi bi-calendar3 fl-filter-date-icon"></i>
                    </div>
                </div>
                <div class="fl-filter-row-2" style="margin-top:12px;">
                    <div class="fl-filter-select-wrap">
                        <select name="cabin" class="fl-filter-select">
                            <option value=""><?= lang('af_class') ?></option>
                            <?php foreach (['economy', 'business', 'first', 'premium'] as $c): ?>
                                <option value="<?= $c ?>" <?= $filter_cabin === $c ? 'selected' : '' ?>><?= ucfirst($c) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <i class="bi bi-chevron-down fl-filter-select-icon"></i>
                    </div>
                    <div class="fl-filter-select-wrap">
                        <span class="fl-filter-date-inner-label"><?= lang('af_seat_position') ?></span>
                        <select name="seat" class="fl-filter-select" style="padding-top:26px;padding-bottom:8px;">
                            <option value=""><?= lang('fl_all') ?></option>
                            <?php foreach (['window', 'middle', 'aisle'] as $s): ?>
                                <option value="<?= $s ?>" <?= $filter_seat === $s ? 'selected' : '' ?>><?= ucfirst($s) ?></option>
                            <?php endforeach; ?>
                        </select>
                        <i class="bi bi-chevron-down fl-filter-select-icon"></i>
                    </div>
                </div>
            </form>
        </div>
        <div class="fl-modal-footer">
            <button class="fl-modal-btn-reset" onclick="filterReset()"><?= lang('btn_reset') ?></button>
            <button class="fl-modal-btn-apply" onclick="document.getElementById('filterForm').submit()"><?= lang('btn_apply') ?></button>
        </div>
    </div>
</div>

<!-- CUSTOMIZE TABLE MODAL -->
<div class="fl-modal-overlay" id="customizeModal">
    <div class="fl-modal">
        <div class="fl-modal-header">
            <div>
                <div class="fl-modal-title"><?= lang('fl_customize_title') ?></div>
                <div class="fl-modal-sub"><?= lang('fl_customize_sub') ?></div>
            </div>
            <button class="fl-modal-close" onclick="closeModal('customizeModal')"><i class="bi bi-x-lg"></i></button>
        </div>
        <div class="fl-modal-body" id="customizeCols">
            <div class="fl-customize-row select-all indeterminate" id="selectAllRow" onclick="toggleAllCols()">
                <span class="fl-customize-row-label"><?= lang('fl_select_all') ?></span>
                <div class="fl-checkbox" id="selectAllCheck"><div class="fl-checkbox-dash"></div></div>
            </div>
            <?php
            $all_cols_labels = [
                'departure_airport'  => ['key' => 'fl_customize_dep_airport',  'pro' => false],
                'arrival_airport'    => ['key' => 'fl_customize_arr_airport',  'pro' => false],
                'airline'            => ['key' => 'fl_col_airline',            'pro' => false],
                'distance'           => ['key' => 'fl_col_distance',           'pro' => false],
                'cabin_class'        => ['key' => 'fl_customize_class',        'pro' => false],
                'seat_number'        => ['key' => 'fl_customize_seat',         'pro' => true],
                'aircraft'           => ['key' => 'fl_customize_aircraft',     'pro' => true],
                'registration'       => ['key' => 'fl_customize_reg',          'pro' => true],
                'duration'           => ['key' => 'fl_col_duration',           'pro' => false],
                'distance_flown'     => ['key' => 'fl_col_distance_flown',     'pro' => false],
                'price'              => ['key' => 'fl_col_airfare',            'pro' => true],
            ];
            $is_pro = is_pro_user();
            foreach ($all_cols_labels as $key => $col):
                $checked = in_array($key, $active_cols) && ($is_pro || !$col['pro']);
                $locked  = $col['pro'] && !$is_pro;
            ?>
                <div class="fl-customize-row <?= $checked ? 'checked' : '' ?> <?= $locked ? 'locked' : '' ?>"
                    data-col="<?= $key ?>"
                    onclick="<?= $locked ? 'openProModal()' : 'toggleCol(this)' ?>">
                    <span class="fl-customize-row-label">
                        <?= lang($col['key']) ?>
                        <?php if ($locked): ?>
                            <span class="fl-pro-badge">Pro</span>
                        <?php endif; ?>
                    </span>
                    <?php if ($locked): ?>
                        <i class="bi bi-lock-fill" style="opacity:0.4;font-size:14px;"></i>
                    <?php else: ?>
                        <div class="fl-checkbox"><i class="bi bi-check"></i></div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="fl-modal-footer">
            <button class="fl-modal-btn-reset" onclick="resetCols()"><?= lang('btn_reset') ?></button>
            <button class="fl-modal-btn-apply" onclick="saveCols()"><?= lang('btn_apply') ?></button>
        </div>
    </div>
</div>


<script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
<script>
var LANG = {
    select_at_least: '<?= lang('fl_select_at_least') ?>'
};

/* ── Modal open/close ─────────────────────────────────────── */
function openModal(id) { document.getElementById(id).classList.add('open'); document.body.style.overflow = 'hidden'; }
function closeModal(id) { document.getElementById(id).classList.remove('open'); document.body.style.overflow = ''; }
document.querySelectorAll('.fl-modal-overlay').forEach(function(el) {
    el.addEventListener('click', function(e) { if (e.target === el) closeModal(el.id); });
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') document.querySelectorAll('.fl-modal-overlay.open').forEach(function(el) { closeModal(el.id); });
});

/* ── Sort ─────────────────────────────────────────────────── */
var _sortCol = '<?= $sort_col ?>';
var _sortDir = '<?= $sort_dir ?>';
function selectSort(col, dir, el) {
    _sortCol = col; _sortDir = dir;
    document.querySelectorAll('.fl-sort-option').forEach(function(r) { r.classList.remove('selected'); });
    el.classList.add('selected');
}
function sortApply() { window.location = '<?= base_url('flights') ?>' + buildQuery({ sort: _sortCol, dir: _sortDir, page: 1 }); }
function sortReset() { window.location = '<?= base_url('flights') ?>' + buildQuery({ sort: 'departure_datetime', dir: 'DESC', page: 1 }); }

/* ── Filter ───────────────────────────────────────────────── */
function handleDateRangeChange(val) {
    var row = document.getElementById('customDateRow');
    if (val === 'custom') { row.style.display = 'grid'; }
    else {
        row.style.display = 'none';
        document.getElementById('dateFromInput').value = '';
        document.getElementById('dateToInput').value   = '';
    }
}
function filterReset() {
    window.location = '<?= base_url('flights') ?>' + buildQuery({ cabin: '', seat: '', date_from: '', date_to: '', date_range: '', page: 1 });
}

/* ── Customize Table ──────────────────────────────────────── */
function toggleCol(row) { row.classList.toggle('checked'); updateSelectAll(); }
function toggleAllCols() {
    var rows = document.querySelectorAll('#customizeCols .fl-customize-row[data-col]:not(.locked)');
    var all  = [...rows].every(function(r) { return r.classList.contains('checked'); });
    rows.forEach(function(r) { all ? r.classList.remove('checked') : r.classList.add('checked'); });
    updateSelectAll();
}
function updateSelectAll() {
    var rows = document.querySelectorAll('#customizeCols .fl-customize-row[data-col]:not(.locked)');
    var n    = [...rows].filter(function(r) { return r.classList.contains('checked'); }).length;
    var sa   = document.getElementById('selectAllRow');
    var cb   = document.getElementById('selectAllCheck');
    sa.classList.remove('checked', 'indeterminate');
    cb.innerHTML = '<div class="fl-checkbox-dash"></div>';
    if (n === rows.length) { sa.classList.add('checked'); cb.innerHTML = '<i class="bi bi-check"></i>'; }
    else if (n > 0)        { sa.classList.add('indeterminate'); }
}
function resetCols() {
    var defaults = ['departure_airport', 'arrival_airport', 'airline', 'distance', 'aircraft', 'cabin_class', 'seat_number'];
    document.querySelectorAll('#customizeCols .fl-customize-row[data-col]').forEach(function(r) {
        if (r.classList.contains('locked')) return;
        defaults.indexOf(r.dataset.col) !== -1 ? r.classList.add('checked') : r.classList.remove('checked');
    });
    updateSelectAll();
}
function saveCols() {
    var cols = ['departure_datetime', 'flight_number'];
    document.querySelectorAll('#customizeCols .fl-customize-row[data-col].checked:not(.locked)').forEach(function(r) { cols.push(r.dataset.col); });
    if (cols.length <= 2) { alert(LANG.select_at_least); return; }
    document.cookie = 'fl_visible_cols=' + encodeURIComponent(JSON.stringify(cols)) + '; path=/; max-age=' + (86400 * 30);
    closeModal('customizeModal');
    window.location.reload();
}
updateSelectAll();

/* ── URL query builder ────────────────────────────────────── */
function buildQuery(overrides) {
    var p = {};
    new URLSearchParams(window.location.search).forEach(function(v, k) { p[k] = v; });
    Object.keys(overrides).forEach(function(k) {
        if (overrides[k] === '' || overrides[k] === null) delete p[k];
        else p[k] = overrides[k];
    });
    var s = Object.keys(p).map(function(k) { return encodeURIComponent(k) + '=' + encodeURIComponent(p[k]); }).join('&');
    return s ? '?' + s : '';
}

<?php if ($current_view === 'grid' && !empty($flights)): ?>
/* ── Leaflet mini-maps ────────────────────────────────────── */
(function() {
    var flights = <?= json_encode(array_map(function ($f) {
        return [
            'id'  => $f->id,
            'dep' => ['lat' => isset($f->origin_lat) ? (float)$f->origin_lat : null, 'lng' => isset($f->origin_lng) ? (float)$f->origin_lng : null],
            'arr' => ['lat' => isset($f->dest_lat)   ? (float)$f->dest_lat   : null, 'lng' => isset($f->dest_lng)   ? (float)$f->dest_lng   : null],
        ];
    }, $flights)) ?>;

    function getCurvePoints(start, end, segments) {
        segments = segments || 50;
        var points = [], lat1=start[0], lng1=start[1], lat2=end[0], lng2=end[1];
        var offsetX=lng2-lng1, offsetY=lat2-lat1;
        var r=Math.sqrt(offsetX*offsetX+offsetY*offsetY);
        var normX=-offsetY/r, normY=offsetX/r;
        if(normY<0){normX*=-1;normY*=-1;}
        var curveHeight=r*0.25;
        var midLng=(lng1+lng2)/2+normX*curveHeight, midLat=(lat1+lat2)/2+normY*curveHeight;
        var control=[midLat,midLng];
        for(var i=0;i<=segments;i++){
            var t=i/segments;
            points.push([(1-t)*(1-t)*lat1+2*(1-t)*t*control[0]+t*t*lat2,(1-t)*(1-t)*lng1+2*(1-t)*t*control[1]+t*t*lng2]);
        }
        return points;
    }

    flights.forEach(function(f) {
        var el=document.getElementById('map_'+f.id); if(!el)return;
        var dep=(f.dep.lat&&f.dep.lng)?[f.dep.lat,f.dep.lng]:null;
        var arr=(f.arr.lat&&f.arr.lng)?[f.arr.lat,f.arr.lng]:null;
        var map=L.map(el,{center:[20,100],zoom:2,zoomControl:false,attributionControl:false,dragging:false,scrollWheelZoom:false,doubleClickZoom:false,touchZoom:false,keyboard:false});
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',{attribution:'',maxZoom:19}).addTo(map);
        if(dep&&arr){
            var curve=getCurvePoints(dep,arr);
            var line=L.polyline(curve,{color:'#0057F5',weight:2,opacity:0.8}).addTo(map);
            L.circleMarker(dep,{radius:4,fillColor:'#0057F5',color:'white',weight:2,fillOpacity:1}).addTo(map);
            L.circleMarker(arr,{radius:4,fillColor:'#F05F6E',color:'white',weight:2,fillOpacity:1}).addTo(map);
            map.fitBounds(line.getBounds(),{padding:[25,25]});
        }
    });


})();
<?php endif; ?>

    /* ── Delete confirm modal ─────────────────────────────────── */
    function openDeleteModal(id, dep, arr) {
        var depCity = dep.toUpperCase();
        var arrCity = arr.toUpperCase();
        document.getElementById('deleteModalMsg').textContent =
            'Are you sure you want to delete Flight ' + depCity + ' to ' + arrCity + ' (' + depCity + ' → ' + arrCity + ')?';
        document.getElementById('deleteModalBtn').href = '<?= base_url('flights/delete/') ?>' + id;
        openModal('deleteModal');
    }
</script>