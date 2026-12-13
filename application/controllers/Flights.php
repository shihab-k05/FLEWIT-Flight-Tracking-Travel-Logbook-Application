<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Flights extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('user_id')) {
            redirect('login');
        }
    }

    public function index()
    {
        $user_id = $this->session->userdata('user_id');

        // ── Pagination ────────────────────────────────────────────
        $per_page = (int)($this->input->get('per_page') ?: 25);
        $per_page = in_array($per_page, [10, 25, 50, 100]) ? $per_page : 25;
        $page     = max(1, (int)($this->input->get('page') ?: 1));
        $offset   = ($page - 1) * $per_page;

        // ── Sort ──────────────────────────────────────────────────
        $sort_col = $this->input->get('sort') ?: 'departure_datetime';
        $sort_dir = $this->input->get('dir')  ?: 'DESC';
        $allowed_sorts = ['departure_datetime', 'flight_number', 'airline', 'distance', 'cabin_class', 'price', 'aircraft', 'departure_airport', 'arrival_airport', 'registration', 'seat_number'];
        if (!in_array($sort_col, $allowed_sorts)) $sort_col = 'departure_datetime';
        if (!in_array(strtoupper($sort_dir), ['ASC', 'DESC'])) $sort_dir = 'DESC';

        // ── Filters ───────────────────────────────────────────────
        $filter_cabin      = $this->input->get('cabin');
        $filter_seat       = $this->input->get('seat');
        $filter_airline    = $this->input->get('airline');
        $filter_date_range = $this->input->get('date_range');
        $filter_date_from  = $this->input->get('date_from');
        $filter_date_to    = $this->input->get('date_to');

        // Resolve date_range presets into actual dates
        if ($filter_date_range && $filter_date_range !== 'custom') {
            switch ($filter_date_range) {
                case 'this_month':
                    $filter_date_from = date('Y-m-01');
                    $filter_date_to   = date('Y-m-t');
                    break;
                case 'last_month':
                    $filter_date_from = date('Y-m-01', strtotime('first day of last month'));
                    $filter_date_to   = date('Y-m-t',  strtotime('last day of last month'));
                    break;
                case 'this_year':
                    $filter_date_from = date('Y-01-01');
                    $filter_date_to   = date('Y-12-31');
                    break;
                case 'last_year':
                    $filter_date_from = date('Y-01-01', strtotime('-1 year'));
                    $filter_date_to   = date('Y-12-31', strtotime('-1 year'));
                    break;
            }
        }

        $active_filters = [];

        // ── Build filter conditions ───────────────────────────────
        $this->db->where('user_id', $user_id);
        if ($filter_cabin && in_array($filter_cabin, ['economy', 'business', 'first', 'premium'])) {
            $this->db->where('cabin_class', $filter_cabin);
            $active_filters['cabin'] = ucfirst($filter_cabin);
        }
        if ($filter_seat && in_array($filter_seat, ['window', 'middle', 'aisle'])) {
            $this->db->where('seat_position', $filter_seat);
            $active_filters['seat'] = ucfirst($filter_seat);
        }
        if ($filter_airline) {
            $this->db->like('airline', $filter_airline);
            $active_filters['airline'] = $filter_airline;
        }
        if ($filter_date_from) {
            $this->db->where('DATE(departure_datetime) >=', $filter_date_from);
            $active_filters['date_from'] = 'From ' . date('M d, Y', strtotime($filter_date_from));
        }
        if ($filter_date_to) {
            $this->db->where('DATE(departure_datetime) <=', $filter_date_to);
            $active_filters['date_to'] = 'To ' . date('M d, Y', strtotime($filter_date_to));
        }

        // ── Total count ───────────────────────────────────────────
        $total = $this->db->count_all_results('flights');

        // ── Flights query ─────────────────────────────────────────
        $this->db->where('user_id', $user_id);
        if ($filter_cabin)     $this->db->where('cabin_class', $filter_cabin);
        if ($filter_seat)      $this->db->where('seat_position', $filter_seat);
        if ($filter_airline)   $this->db->like('airline', $filter_airline);
        if ($filter_date_from) $this->db->where('DATE(departure_datetime) >=', $filter_date_from);
        if ($filter_date_to)   $this->db->where('DATE(departure_datetime) <=', $filter_date_to);

        $flights = $this->db
            ->order_by($sort_col, $sort_dir)
            ->limit($per_page, $offset)
            ->get('flights')
            ->result();

        // ── Airline options for filter dropdown ───────────────────
        $airlines = $this->db
            ->select('DISTINCT airline', false)
            ->where('user_id', $user_id)
            ->where('airline IS NOT NULL', null, false)
            ->where('airline !=', '')
            ->get('flights')
            ->result();

        $data = [
            'flights'           => $flights,
            'total'             => $total,
            'page'              => $page,
            'per_page'          => $per_page,
            'total_pages'       => ceil($total / $per_page),
            'offset'            => $offset,
            'sort_col'          => $sort_col,
            'sort_dir'          => $sort_dir,
            'active_filters'    => $active_filters,
            'filter_cabin'      => $filter_cabin,
            'filter_seat'       => $filter_seat,
            'filter_airline'    => $filter_airline,
            'filter_date_range' => $filter_date_range,
            'filter_date_from'  => $filter_date_from,
            'filter_date_to'    => $filter_date_to,
            'airlines'          => $airlines,
        ];

        $this->load->view('layouts/header', ['page_title' => 'Flights']);
        $this->load->view('flights/desktop/flights_grid_page', $data);
        $this->load->view('layouts/footer');
    }

    public function add()
    {
        $user_id = $this->session->userdata('user_id');
        $data['trips'] = $this->db
            ->where('user_id', $user_id)
            ->order_by('start_date', 'DESC')
            ->get('trips')
            ->result();

        $this->load->view('layouts/header');
        $this->load->view('flights/desktop/flight_add_page', $data);
        $this->load->view('layouts/footer');
    }

    public function store()
    {
        $user_id = $this->session->userdata('user_id');

        $allowed = [
            'flight_number',
            'departure_airport',
            'arrival_airport',
            'departure_datetime',
            'arrival_datetime',
            'airline',
            'aircraft',
            'registration',
            'cabin_class',
            'seat_number',
            'seat_position',
            'price',
            'currency',
            'meals',
            'companions',
            'notes',
            'trip_id',
            'tags',
            'origin_lat',
            'origin_lng',
            'dest_lat',
            'dest_lng',
        ];

        $raw  = $this->input->post();
        $data = [];

        foreach ($allowed as $col) {
            if (array_key_exists($col, $raw)) {
                $val = $raw[$col];
                // Convert arrays to comma-separated strings (e.g. meals[])
                if (is_array($val)) {
                    $val = implode(', ', array_filter(array_map('trim', $val)));
                }
                $data[$col] = ($val === '' || $val === null) ? null : $val;
            }
        }

        $data['user_id'] = $user_id;
        if (empty($data['trip_id'])) $data['trip_id'] = null;
        if (empty($data['currency'])) $data['currency'] = 'USD';

        if (is_pro_user() && !empty($_FILES['photos']['name'][0])) {
            $savedPhotos = $this->upload_flight_photos('photos');
            if (!empty($savedPhotos)) {
                $data['photos']       = json_encode($savedPhotos);
                $data['banner_photo'] = $savedPhotos[0];
            }
        }

        $this->db->insert('flights', $data);
        $new_id = $this->db->insert_id();

        echo json_encode([
            'status'   => 'success',
            'redirect' => base_url('flights/view/' . $new_id)
        ]);
    }

    public function create_trip_quick()
    {
        $user_id = $this->session->userdata('user_id');
        $trip_title = trim($this->input->post('title'));

        if (empty($trip_title)) {
            echo json_encode([
                'status'  => 'error',
                'message' => 'Trip title is required'
            ]);
            return;
        }

        // Create the trip with just the title
        $trip_data = [
            'user_id'    => $user_id,
            'title'      => $trip_title,
            'start_date' => date('Y-m-d'),
            'end_date'   => date('Y-m-d'),
            'created_at' => date('Y-m-d H:i:s')
        ];

        $this->db->insert('trips', $trip_data);
        $trip_id = $this->db->insert_id();

        echo json_encode([
            'status'  => 'success',
            'trip_id' => $trip_id,
            'title'   => $trip_title,
            'dates'   => date('M d, Y', strtotime($trip_data['start_date'])) . ' · ' . date('M d, Y', strtotime($trip_data['end_date']))
        ]);
    }

    public function view($id)
    {
        $user_id = $this->session->userdata('user_id');

        $flight = $this->db
            ->where('id', $id)
            ->where('user_id', $user_id)
            ->get('flights')
            ->row();

        if (!$flight) show_404();

        // ── If coords are missing, look them up from the airports table ──
        // This covers: flights added before autocomplete, manual IATA entry, etc.
        if (empty($flight->origin_lat) || empty($flight->origin_lng)) {
            $dep_airport = $this->db
                ->select('latitudeAirport, longitudeAirport')
                ->where('codeIataAirport', strtoupper(trim($flight->departure_airport)))
                ->get('airports')
                ->row();

            if ($dep_airport) {
                $flight->origin_lat = (float) str_replace(',', '.', $dep_airport->latitudeAirport);
                $flight->origin_lng = (float) str_replace(',', '.', $dep_airport->longitudeAirport);
            }
        }

        if (empty($flight->dest_lat) || empty($flight->dest_lng)) {
            $arr_airport = $this->db
                ->select('latitudeAirport, longitudeAirport')
                ->where('codeIataAirport', strtoupper(trim($flight->arrival_airport)))
                ->get('airports')
                ->row();

            if ($arr_airport) {
                $flight->dest_lat = (float) str_replace(',', '.', $arr_airport->latitudeAirport);
                $flight->dest_lng = (float) str_replace(',', '.', $arr_airport->longitudeAirport);
            }
        }

        $data['flight'] = $flight;

        $this->load->view('layouts/header');
        $this->load->view('flights/desktop/flight_view_page', $data);
        $this->load->view('layouts/footer');
    }

    public function edit($id)
    {
        $user_id = $this->session->userdata('user_id');

        $data['flight'] = $this->db
            ->where('id', $id)
            ->where('user_id', $user_id)
            ->get('flights')
            ->row();

        if (!$data['flight']) show_404();

        $data['trips'] = $this->db
            ->where('user_id', $user_id)
            ->order_by('start_date', 'DESC')
            ->get('trips')
            ->result();

        $this->load->view('layouts/header');
        $this->load->view('flights/desktop/flight_edit_page', $data);
        $this->load->view('layouts/footer');
    }

    public function update($id)
    {
        $user_id = $this->session->userdata('user_id');

        $flight = $this->db
            ->where('id', $id)
            ->where('user_id', $user_id)
            ->get('flights')
            ->row();

        if (!$flight) {
            echo json_encode(['status' => 'error', 'message' => 'Flight not found.']);
            return;
        }

        $allowed = [
            'flight_number',
            'departure_airport',
            'arrival_airport',
            'departure_datetime',
            'arrival_datetime',
            'airline',
            'aircraft',
            'registration',
            'cabin_class',
            'seat_number',
            'seat_position',
            'price',
            'currency',
            'meals',
            'companions',
            'notes',
            'trip_id',
            'tags',
            'origin_lat',
            'origin_lng',
            'dest_lat',
            'dest_lng',
            'distance',
        ];

        $raw  = $this->input->post();
        $data = [];

        foreach ($allowed as $col) {
            if (array_key_exists($col, $raw)) {
                $val = $raw[$col];
                if (is_array($val)) {
                    $val = implode(', ', array_filter(array_map('trim', $val)));
                }
                $data[$col] = ($val === '' || $val === null) ? null : $val;
            }
        }

        if (empty($data['trip_id']))   $data['trip_id']  = null;
        if (empty($data['currency']))  $data['currency'] = 'USD';

        if (is_pro_user()) {
            $removed    = json_decode($this->input->post('removed_photos'), true) ?: [];
            $oldPhotos  = json_decode($flight->photos, true) ?: [];
            $keptPhotos = array_values(array_diff($oldPhotos, $removed));

            foreach ($removed as $remFile) {
                $path = './uploads/banners/' . basename($remFile);
                if (file_exists($path)) unlink($path);
            }

            $savedPhotos = [];
            // Only attempt upload if a real file was sent
            if (
                !empty($_FILES['photos']['name']) &&
                is_array($_FILES['photos']['name']) &&
                !empty($_FILES['photos']['name'][0])
            ) {
                $savedPhotos = $this->upload_flight_photos('photos');
            }

            $allPhotos = array_values(array_merge($keptPhotos, $savedPhotos));

            $data['photos']       = !empty($allPhotos) ? json_encode($allPhotos) : null;
            $data['banner_photo'] = !empty($allPhotos) ? $allPhotos[0] : null;
        }

        $this->db->where('id', $id)->where('user_id', $user_id)->update('flights', $data);

        if ($this->db->affected_rows() >= 0) {
            echo json_encode([
                'status'   => 'success',
                'redirect' => base_url('flights/view/' . $id)
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Database update failed.']);
        }
    }

    private function upload_flight_photos($field = 'photos')
    {
        $saved = [];
        if (empty($_FILES[$field]['name']) || !is_array($_FILES[$field]['name'])) {
            return $saved;
        }

        $upload_path = './uploads/banners/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        $config = [
            'upload_path'   => $upload_path,
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size'      => 4096,
            'encrypt_name'  => true
        ];

        $this->load->library('upload', $config);

        $count = min(count($_FILES[$field]['name']), 10);
        for ($i = 0; $i < $count; $i++) {
            if (empty($_FILES[$field]['name'][$i])) {
                continue;
            }

            $_FILES['single_photo'] = [
                'name'     => $_FILES[$field]['name'][$i],
                'type'     => $_FILES[$field]['type'][$i],
                'tmp_name' => $_FILES[$field]['tmp_name'][$i],
                'error'    => $_FILES[$field]['error'][$i],
                'size'     => $_FILES[$field]['size'][$i],
            ];

            $this->upload->initialize($config);
            if ($this->upload->do_upload('single_photo')) {
                $saved[] = $this->upload->data('file_name');
            }
        }

        return $saved;
    }

    public function delete($id)
    {
        $user_id = $this->session->userdata('user_id');

        $flight = $this->db
            ->where('id', $id)
            ->where('user_id', $user_id)
            ->get('flights')
            ->row();

        if ($flight && !empty($flight->banner_photo) && file_exists('./uploads/banners/' . $flight->banner_photo)) {
            unlink('./uploads/banners/' . $flight->banner_photo);
        }

        $this->db->where('id', $id)->where('user_id', $user_id)->delete('flights');
        redirect('flights');
    }

    public function route_check()
    {
        $user_id = $this->session->userdata('user_id');
        $dep     = strtoupper($this->input->post('departure_airport'));
        $arr     = strtoupper($this->input->post('arrival_airport'));

        if (!$dep || !$arr) {
            echo json_encode(['count' => 0, 'distance' => 0]);
            return;
        }

        $count = $this->db
            ->where('user_id', $user_id)
            ->where('departure_airport', $dep)
            ->where('arrival_airport', $arr)
            ->count_all_results('flights');

        $dist = $this->db
            ->select_sum('distance')
            ->where('user_id', $user_id)
            ->where('departure_airport', $dep)
            ->where('arrival_airport', $arr)
            ->get('flights')
            ->row()->distance ?? 0;

        echo json_encode([
            'count'    => $count,
            'distance' => number_format((int)$dist)
        ]);
    }




    private function get_airport_coords($icao_code)
    {
        if (!$icao_code) return [null, null];

        $apiKey = ''; // your api key
        $url    = '' . urlencode($icao_code);

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 5,
            CURLOPT_HTTPHEADER     => ['x-apikey: ' . $apiKey],
        ]);
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if (!$response || $httpCode !== 200) return [null, null];

        $airport = json_decode($response, true);

        $lat = $airport['latitude']  ?? null;
        $lng = $airport['longitude'] ?? null;

        return [$lat, $lng];
    }


    public function get_flight_ajax()
    {
        if (!is_pro_user()) {
            echo json_encode(['status' => 'error', 'message' => 'Flight lookup is available for Pro users only.']);
            return;
        }

        $flight_no   = strtoupper(trim($this->input->post('flight_no')));
        $flight_date = trim($this->input->post('flight_date'));

        if (!$flight_no) {
            echo json_encode(['status' => 'error', 'message' => 'Flight number is required.']);
            return;
        }

        if (!$flight_date || !DateTime::createFromFormat('Y-m-d', $flight_date)) {
            echo json_encode(['status' => 'error', 'message' => 'Departure date is required.']);
            return;
        }

        $apiKey = ''; // Replace with your actual FlightAware AeroAPI key
        $start  = new DateTime($flight_date . ' 00:00:00', new DateTimeZone('UTC'));
        $end    = clone $start;
        $end->modify('+1 day -1 second');

        // ── API Call 1: Flight data ──────────────────────────────────
        $start_iso = $start->format('Y-m-d\TH:i:s\Z');
        $end_iso   = $end->format('Y-m-d\TH:i:s\Z');

        $url = 'https://aeroapi.flightaware.com/aeroapi/flights/' . urlencode($flight_no)
            . '?start=' . urlencode($start_iso)
            . '&end='   . urlencode($end_iso);

        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL            => $url,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
            CURLOPT_HTTPHEADER     => ['x-apikey: ' . $apiKey],
        ]);
        $response = curl_exec($curl);
        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if (!$response || $httpCode !== 200) {
            echo json_encode(['status' => 'error', 'message' => 'Could not reach FlightAware API. (HTTP ' . $httpCode . ')']);
            return;
        }

        $data = json_decode($response, true);

        if (empty($data['flights'])) {
            echo json_encode(['status' => 'error', 'message' => 'No flight found for ' . $flight_no . ' on ' . $flight_date . '.']);
            return;
        }

        $f = null;
        foreach ($data['flights'] as $candidate) {
            $dep_utc = $candidate['scheduled_out'] ?? $candidate['scheduled_off'] ?? null;
            if ($dep_utc && date('Y-m-d', strtotime($dep_utc)) === $flight_date) {
                $f = $candidate;
                break;
            }
        }

        if (!$f) {
            $f = $data['flights'][0];
        }

        // ── Local times ─────────────────────────────────────────────
        $dep_utc      = $f['scheduled_out'] ?? $f['scheduled_off'] ?? null;
        $arr_utc      = $f['scheduled_in']  ?? $f['scheduled_on']  ?? null;
        $dep_timezone = $f['origin']['timezone']      ?? 'UTC';
        $arr_timezone = $f['destination']['timezone'] ?? 'UTC';

        $dep_local_date = $dep_utc ? (new DateTime($dep_utc, new DateTimeZone('UTC')))
            ->setTimezone(new DateTimeZone($dep_timezone))
            ->format('Y-m-d') : '';
        $dep_local_time = $dep_utc ? (new DateTime($dep_utc, new DateTimeZone('UTC')))
            ->setTimezone(new DateTimeZone($dep_timezone))
            ->format('H:i') : '';
        $arr_local_time = $arr_utc ? (new DateTime($arr_utc, new DateTimeZone('UTC')))
            ->setTimezone(new DateTimeZone($arr_timezone))
            ->format('H:i') : '';

        // ── Distance nm → km ────────────────────────────────────────
        $distance_km = !empty($f['route_distance'])
            ? (int) round($f['route_distance'] * 1.852)
            : null;

        // ── Delays ──────────────────────────────────────────────────
        $dep_delay_min = isset($f['departure_delay']) ? (int) round($f['departure_delay'] / 60) : 0;
        $arr_delay_min = isset($f['arrival_delay'])   ? (int) round($f['arrival_delay']   / 60) : 0;

        // ── API Call 2 & 3: Airport coords ───────────────────────────
        // Uses ICAO code from flight response to call /airports/{icao}
        $origin_icao = $f['origin']['code_icao']      ?? $f['origin']['code']      ?? '';
        $dest_icao   = $f['destination']['code_icao'] ?? $f['destination']['code'] ?? '';

        [$origin_lat, $origin_lng] = $this->get_airport_coords($origin_icao);
        [$dest_lat,   $dest_lng]   = $this->get_airport_coords($dest_icao);

        // ── Live aircraft position (only when airborne) ─────────────
        $live_lat    = $f['last_position']['latitude']    ?? null;
        $live_lng    = $f['last_position']['longitude']   ?? null;
        $altitude    = $f['last_position']['altitude']    ?? null;
        $groundspeed = $f['last_position']['groundspeed'] ?? null;
        $heading     = $f['last_position']['heading']     ?? null;

        echo json_encode([
            'status' => 'success',
            'data'   => [
                'ident'            => $f['ident']            ?? $flight_no,
                'ident_iata'       => $f['ident_iata']       ?? '',
                'status_text'      => $f['status']           ?? '',
                'progress_percent' => $f['progress_percent'] ?? 0,

                'airline'       => $f['operator_iata'] ?? $f['operator'] ?? '',
                'airline_name'  => $f['operator']      ?? '',
                'aircraft'      => $f['aircraft_type'] ?? '',
                'registration'  => $f['registration']  ?? '',
                'flight_number' => $f['flight_number'] ?? '',

                'departure_airport' => $f['origin']['code_iata']      ?? $f['origin']['code_icao']      ?? '',
                'arrival_airport'   => $f['destination']['code_iata'] ?? $f['destination']['code_icao'] ?? '',
                'origin_name'  => $f['origin']['name']      ?? '',
                'origin_city'  => $f['origin']['city']      ?? '',
                'dest_name'    => $f['destination']['name'] ?? '',
                'dest_city'    => $f['destination']['city'] ?? '',

                // Airport coords from /airports/{icao} API
                'origin_lat' => $origin_lat,
                'origin_lng' => $origin_lng,
                'dest_lat'   => $dest_lat,
                'dest_lng'   => $dest_lng,

                // Live aircraft position — only when airborne
                'live_lat'    => $live_lat,
                'live_lng'    => $live_lng,
                'altitude'    => $altitude,
                'groundspeed' => $groundspeed,
                'heading'     => $heading,

                'dep_date'     => $dep_local_date,
                'dep_time'     => $dep_local_time,
                'arr_time'     => $arr_local_time,
                'dep_timezone' => $dep_timezone,
                'arr_timezone' => $arr_timezone,

                'departure_terminal' => $f['terminal_origin']      ?? '',
                'arrival_terminal'   => $f['terminal_destination'] ?? '',
                'gate_origin'        => $f['gate_origin']          ?? '',
                'gate_destination'   => $f['gate_destination']     ?? '',

                'distance_km'    => $distance_km,
                'dep_delay_min'  => $dep_delay_min,
                'arr_delay_min'  => $arr_delay_min,
                'baggage_claim'  => $f['baggage_claim']  ?? '',
                'filed_airspeed' => $f['filed_airspeed'] ?? '',
                'filed_altitude' => $f['filed_altitude'] ?? '',
            ]
        ]);
    }



    public function search_airports()
    {
        $q = trim($this->input->post('q') ?: ($this->input->get('q') ?: ''));

        if (strlen($q) < 2) {
            header('Content-Type: application/json');
            echo json_encode([]);
            return;
        }

        $q_upper = strtoupper($q);

        // Search by airport code and name
        $this->db->select('codeIataAirport, nameAirport, nameCountry, latitudeAirport, longitudeAirport');
        $this->db->group_start();
        $this->db->like('codeIataAirport', $q_upper, 'after');
        $this->db->or_like('nameAirport', $q, 'both');
        $this->db->group_end();
        $this->db->where('codeIataAirport !=', '');
        $this->db->order_by('popularity', 'DESC');
        $this->db->limit(8);

        $results = $this->db->get('airports')->result();

        $out = [];
        $airport_map = [];

        foreach ($results as $row) {
            $lat = $row->latitudeAirport  !== null ? (float) str_replace(',', '.', $row->latitudeAirport)  : null;
            $lng = $row->longitudeAirport !== null ? (float) str_replace(',', '.', $row->longitudeAirport) : null;
            $iata = $row->codeIataAirport;

            // Avoid duplicates
            if (!isset($airport_map[$iata])) {
                $out[] = [
                    'iata'    => $iata,
                    'name'    => $row->nameAirport,
                    'country' => $row->nameCountry ?? '',
                    'lat'     => $lat,
                    'lng'     => $lng,
                ];
                $airport_map[$iata] = true;
            }
        }

        // If we have less than 8 results, also search by city name
        if (count($out) < 8) {
            $this->db->select('codeIataCity');
            $this->db->where('codeIataCity !=', '');
            $this->db->group_start();
            $this->db->like('nameCity', $q, 'both');
            $this->db->or_like('nameTranslations', $q, 'both');
            $this->db->group_end();
            $this->db->order_by('popularity', 'DESC');
            $this->db->limit(100);

            $city_results = $this->db->get('cities')->result();
            $city_codes = [];
            foreach ($city_results as $city) {
                $city_codes[] = $city->codeIataCity;
            }

            if (!empty($city_codes)) {
                // Get all airports for those cities
                $this->db->select('codeIataAirport, nameAirport, nameCountry, latitudeAirport, longitudeAirport, codeIataCity');
                $this->db->where_in('codeIataCity', $city_codes);
                $this->db->where('codeIataAirport !=', '');
                $this->db->order_by('popularity', 'DESC');
                $this->db->limit(100);

                $city_airport_results = $this->db->get('airports')->result();

                foreach ($city_airport_results as $row) {
                    $iata = $row->codeIataAirport;

                    // Skip if already in results
                    if (isset($airport_map[$iata])) {
                        continue;
                    }

                    // Stop if we've reached 8 results
                    if (count($out) >= 8) {
                        break;
                    }

                    $lat = $row->latitudeAirport  !== null ? (float) str_replace(',', '.', $row->latitudeAirport)  : null;
                    $lng = $row->longitudeAirport !== null ? (float) str_replace(',', '.', $row->longitudeAirport) : null;

                    $out[] = [
                        'iata'    => $iata,
                        'name'    => $row->nameAirport,
                        'country' => $row->nameCountry ?? '',
                        'lat'     => $lat,
                        'lng'     => $lng,
                    ];
                    $airport_map[$iata] = true;
                }
            }
        }

        header('Content-Type: application/json');
        echo json_encode($out);
    }

    public function search_airlines()
    {
        $q = trim($this->input->post('q') ?: ($this->input->get('q') ?: ''));

        if (strlen($q) < 2) {
            header('Content-Type: application/json');
            echo json_encode([]);
            return;
        }

        $q_upper = strtoupper($q);

        $this->db->select('codeIataAirline, codeIcaoAirline, nameAirline, nameCountry, codeHub');
        $this->db->where('statusAirline', 'active');
        $this->db->group_start();
        $this->db->like('codeIataAirline', $q_upper, 'after');
        $this->db->or_like('codeIcaoAirline', $q_upper, 'after');
        $this->db->or_like('nameAirline', $q, 'both');
        $this->db->group_end();
        $this->db->order_by('sizeAirline', 'DESC');
        $this->db->limit(8);

        $results = $this->db->get('airlines')->result();

        $out = [];
        foreach ($results as $row) {
            $out[] = [
                'iata'    => $row->codeIataAirline ?? '',
                'icao'    => $row->codeIcaoAirline ?? '',
                'name'    => $row->nameAirline,
                'country' => $row->nameCountry ?? '',
                'hub'     => $row->codeHub ?? '',
            ];
        }

        header('Content-Type: application/json');
        echo json_encode($out);
    }


    public function search_aircraft_types()
    {
        $q = trim($this->input->post('q') ?: ($this->input->get('q') ?: ''));

        if (strlen($q) < 1) {
            header('Content-Type: application/json');
            echo json_encode([]);
            return;
        }

        $q_upper = strtoupper($q);

        $this->db->select('codeIataAircraft, nameAircraft');
        $this->db->group_start();
        $this->db->like('codeIataAircraft', $q_upper, 'after'); // prefix match on IATA code e.g. "73" → 737,738
        $this->db->or_like('nameAircraft', $q, 'both');         // name match e.g. "boeing" → all Boeing
        $this->db->group_end();
        $this->db->order_by('codeIataAircraft', 'ASC');
        $this->db->limit(8);

        $results = $this->db->get('plane-type')->result();

        $out = [];
        foreach ($results as $row) {
            $out[] = [
                'code' => $row->codeIataAircraft,
                'name' => $row->nameAircraft,
            ];
        }

        header('Content-Type: application/json');
        echo json_encode($out);
    }

    public function search_registrations()
    {
        $q = trim($this->input->post('q') ?: ($this->input->get('q') ?: ''));

        if (strlen($q) < 2) {
            header('Content-Type: application/json');
            echo json_encode([]);
            return;
        }

        $q_upper = strtoupper($q);

        $this->db->select('numberRegistration, planeModel, airplaneIataType, codeIataAirline, planeAge, planeStatus');
        $this->db->like('numberRegistration', $q_upper, 'after'); // prefix match: "VT-" shows all Indian reg
        $this->db->where('planeStatus', 'active');
        $this->db->order_by('numberRegistration', 'ASC');
        $this->db->limit(8);

        $results = $this->db->get('airplanes')->result();

        $out = [];
        foreach ($results as $row) {
            $out[] = [
                'reg'      => $row->numberRegistration,
                'model'    => $row->planeModel,
                'type'     => $row->airplaneIataType,   // e.g. "B737-300"
                'airline'  => $row->codeIataAirline ?? '',
                'age'      => $row->planeAge,
            ];
        }

        header('Content-Type: application/json');
        echo json_encode($out);
    }
}
