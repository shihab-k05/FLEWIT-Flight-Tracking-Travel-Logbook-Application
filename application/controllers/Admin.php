<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    // this my branch
    
  public function __construct() {
    parent::__construct();
    $this->load->database();
    $this->load->library('session');
    $this->load->helper('language_groups');
    $this->_check_login();
}

private function _check_login() {
    $user_id   = $this->session->userdata('user_id');
    $user_role = $this->session->userdata('user_role');

    if (!$user_id || $user_role !== 'admin') {
        redirect('login');
        exit;
    }
}

    private function _view($content_view, $data = []) {
        $data['content_view'] = $content_view;
        $this->load->view('admin/common/main_page', $data);
    }

    // ══════════════════════════════════════
    //  DASHBOARD
    // ══════════════════════════════════════
    public function index() { $this->dashboard(); }

    public function dashboard() {
        $dist = $this->db->select_sum('distance')->get('flights')->row();

        $stats = [
            'total_users'    => $this->db->count_all('users'),
            'total_flights'  => $this->db->count_all('flights'),
            'total_trips'    => $this->db->count_all('trips'),
            'total_badges'   => $this->db->count_all('badges'),
            'pro_users'      => $this->db->where('account_type','pro')->count_all_results('users'),
            'free_users'     => $this->db->where('account_type','free')->count_all_results('users'),
            'blocked_users'  => $this->db->where('is_blocked',1)->count_all_results('users'),
            'new_today'      => $this->db->where('DATE(created_at)', date('Y-m-d'))->count_all_results('users'),
            'total_distance' => number_format($dist->distance ?? 0),
        ];

        $recent_users = $this->db
            ->order_by('created_at','DESC')
            ->limit(5)->get('users')->result_array();

        $recent_flights = $this->db
            ->select('flights.*, users.first_name, users.last_name, users.username')
            ->join('users','users.id = flights.user_id')
            ->order_by('flights.created_at','DESC')
            ->limit(5)->get('flights')->result_array();

        $popular_airlines = $this->db
            ->select('airline, COUNT(*) as total')
            ->where('airline IS NOT NULL')
            ->group_by('airline')
            ->order_by('total','DESC')
            ->limit(5)->get('flights')->result_array();

        $data = [
            'page_title'       => 'Dashboard',
            'active_menu'      => 'dashboard',
            'stats'            => $stats,
            'recent_users'     => $recent_users,
            'recent_flights'   => $recent_flights,
            'popular_airlines' => $popular_airlines,
        ];
        $this->_view('admin/dashboard', $data);
    }

    // ══════════════════════════════════════
    //  USERS
    // ══════════════════════════════════════
    public function users() {
        $search = $this->input->get('search');

        if ($search) {
            $this->db->group_start();
            $this->db->like('first_name', $search);
            $this->db->or_like('last_name',  $search);
            $this->db->or_like('username',   $search);
            $this->db->or_like('email',      $search);
            $this->db->group_end();
        }

        $users = $this->db->order_by('created_at','DESC')->get('users')->result_array();

        $data = [
            'page_title'  => 'User Management',
            'active_menu' => 'users',
            'users'       => $users,
        ];
        $this->_view('admin/users', $data);
    }

    public function user_profile($id) {
        $user = $this->db->where('id',$id)->get('users')->row_array();
        if (!$user) show_404();

        // Stats
        $dist_row = $this->db->select_sum('distance')->where('user_id',$id)->get('flights')->row();
        $stats = [
            'flights'  => $this->db->where('user_id',$id)->count_all_results('flights'),
            'trips'    => $this->db->where('user_id',$id)->count_all_results('trips'),
            'badges'   => $this->db->where('user_id',$id)->count_all_results('user_badges'),
            'distance' => number_format($dist_row->distance ?? 0),
        ];

        // Flights
        $flights = $this->db
            ->where('user_id',$id)
            ->order_by('departure_datetime','DESC')
            ->get('flights')->result_array();

        // Trips with flight count
        $trips = $this->db
            ->select('trips.*, COUNT(flights.id) as flight_count')
            ->join('flights','flights.trip_id = trips.id','left')
            ->where('trips.user_id',$id)
            ->group_by('trips.id')
            ->order_by('trips.created_at','DESC')
            ->get('trips')->result_array();

        // Badges earned
        $badges = $this->db
            ->select('badges.*, user_badges.earned_at')
            ->join('badges','badges.id = user_badges.badge_id')
            ->where('user_badges.user_id',$id)
            ->order_by('user_badges.earned_at','DESC')
            ->get('user_badges')->result_array();

        $data = [
            'page_title'  => $user['first_name']."'s Profile",
            'active_menu' => 'users',
            'user'        => $user,
            'stats'       => $stats,
            'flights'     => $flights,
            'trips'       => $trips,
            'badges'      => $badges,
        ];
        $this->_view('admin/user_profile', $data);
    }

    public function user_edit($id) {
        $user = $this->db->where('id',$id)->get('users')->row_array();
        if (!$user) show_404();

        $dist_row = $this->db->select_sum('distance')->where('user_id',$id)->get('flights')->row();
        $user_stats = [
            'flights'  => $this->db->where('user_id',$id)->count_all_results('flights'),
            'trips'    => $this->db->where('user_id',$id)->count_all_results('trips'),
            'badges'   => $this->db->where('user_id',$id)->count_all_results('user_badges'),
            'distance' => number_format($dist_row->distance ?? 0),
        ];

        $data = [
            'page_title'  => 'Edit User',
            'active_menu' => 'users',
            'user'        => $user,
            'user_stats'  => $user_stats,
        ];
        $this->_view('admin/user_edit', $data);
    }

    public function user_update($id) {
        $this->db->where('id',$id)->update('users', [
            'first_name'   => $this->input->post('first_name'),
            'last_name'    => $this->input->post('last_name'),
            'email'        => $this->input->post('email'),
            'account_type' => $this->input->post('account_type'),
            'role'         => $this->input->post('role'),
        ]);
        $this->session->set_flashdata('success', 'User updated successfully!');
        redirect('admin/users');
    }

    public function user_toggle_block($id) {
        $user = $this->db->where('id',$id)->get('users')->row_array();
        $this->db->where('id',$id)->update('users', [
            'is_blocked' => $user['is_blocked'] ? 0 : 1
        ]);
        $this->session->set_flashdata('success', 'User status updated!');
        redirect('admin/users');
    }

    public function user_delete($id) {
        $this->db->where('id',$id)->delete('users');
        $this->session->set_flashdata('success', 'User deleted!');
        redirect('admin/users');
    }

    public function user_make_pro($id) {
        $this->db->where('id',$id)->update('users', ['account_type' => 'pro']);
        $this->session->set_flashdata('success', 'User upgraded to PRO!');
        redirect('admin/users');
    }

    // ══════════════════════════════════════
    //  FLIGHTS
    // ══════════════════════════════════════
    public function flights() {
        $user_id = $this->input->get('user_id');
        $airline = $this->input->get('airline');
        $date    = $this->input->get('date');
        $cabin   = $this->input->get('cabin');

        $this->db->select('flights.*, users.first_name, users.last_name, users.username')
                 ->join('users','users.id = flights.user_id');

        if ($user_id) $this->db->where('flights.user_id', $user_id);
        if ($airline) $this->db->like('flights.airline', $airline);
        if ($date)    $this->db->where('DATE(flights.departure_datetime)', $date);
        if ($cabin)   $this->db->where('flights.cabin_class', $cabin);

        $flights    = $this->db->order_by('flights.created_at','DESC')->get('flights')->result_array();
        $users_list = $this->db->select('id, first_name, last_name, username')->get('users')->result_array();

        $data = [
            'page_title'  => 'Flights Management',
            'active_menu' => 'flights',
            'flights'     => $flights,
            'users_list'  => $users_list,
        ];
        $this->_view('admin/flights', $data);
    }

    public function flight_delete($id) {
        $this->db->where('id',$id)->delete('flights');
        $this->session->set_flashdata('success', 'Flight deleted!');
        redirect('admin/flights');
    }

    // ══════════════════════════════════════
    //  TRIPS
    // ══════════════════════════════════════
    public function trips() {
        $trips = $this->db
            ->select('trips.*, users.first_name, users.last_name, users.username,
                      COUNT(flights.id) as flight_count')
            ->join('users','users.id = trips.user_id')
            ->join('flights','flights.trip_id = trips.id','left')
            ->group_by('trips.id')
            ->order_by('trips.created_at','DESC')
            ->get('trips')->result_array();

        $data = [
            'page_title'  => 'Trips Management',
            'active_menu' => 'trips',
            'trips'       => $trips,
        ];
        $this->_view('admin/trips', $data);
    }

    public function trip_delete($id) {
        $this->db->where('id',$id)->delete('trips');
        $this->session->set_flashdata('success', 'Trip deleted!');
        redirect('admin/trips');
    }
    
   // ══════════════════════════════════════
//  FLIGHT EDIT (from user profile)
// ══════════════════════════════════════
public function flight_edit($id) {
    $flight = $this->db->where('id', $id)->get('flights')->row_array();
    if (!$flight) show_404();

    $ref     = $this->input->get('ref');
    $user_id = $this->input->get('user_id');

    if ($this->input->post('submit')) {
        $this->db->where('id', $id)->update('flights', [
            'flight_number'      => $this->input->post('flight_number'),
            'departure_airport'  => $this->input->post('departure_airport'),
            'arrival_airport'    => $this->input->post('arrival_airport'),
            'airline'            => $this->input->post('airline'),
            'aircraft'           => $this->input->post('aircraft'),
            'cabin_class'        => $this->input->post('cabin_class'),
            'seat_number'        => $this->input->post('seat_number'),
            'departure_datetime' => $this->input->post('departure_datetime'),
            'arrival_datetime'   => $this->input->post('arrival_datetime'),
            'price'              => $this->input->post('price'),
            'distance'           => $this->input->post('distance'),
            'notes'              => $this->input->post('notes'),
        ]);
        $this->session->set_flashdata('success', 'Flight updated successfully!');

        // Redirect back to profile if came from there
        if ($ref === 'user_profile' && $user_id) {
            redirect('admin/user_profile/' . $user_id);
        } else {
            redirect('admin/flights');
        }
    }

    $data = [
        'page_title'  => 'Edit Flight',
        'active_menu' => 'flights',
        'flight'      => $flight,
        'ref'         => $ref,
        'user_id'     => $user_id,
    ];
    $this->_view('admin/flight_edit', $data);
}

// ══════════════════════════════════════
//  TRIP EDIT (from user profile)
// ══════════════════════════════════════
public function trip_edit($id) {
    $trip = $this->db->where('id', $id)->get('trips')->row_array();
    if (!$trip) show_404();

    $ref     = $this->input->get('ref');
    $user_id = $this->input->get('user_id');

    if ($this->input->post('submit')) {
        $this->db->where('id', $id)->update('trips', [
            'title'       => $this->input->post('title'),
            'description' => $this->input->post('description'),
            'start_date'  => $this->input->post('start_date'),
            'end_date'    => $this->input->post('end_date'),
        ]);
        $this->session->set_flashdata('success', 'Trip updated successfully!');

        if ($ref === 'user_profile' && $user_id) {
            redirect('admin/user_profile/' . $user_id);
        } else {
            redirect('admin/trips');
        }
    }

    $data = [
        'page_title'  => 'Edit Trip',
        'active_menu' => 'trips',
        'trip'        => $trip,
        'ref'         => $ref,
        'user_id'     => $user_id,
    ];
    $this->_view('admin/trip_edit', $data);
}

public function flight_delete_from_profile($flight_id, $user_id) {
    $this->db->where('id', $flight_id)->delete('flights');
    $this->session->set_flashdata('success', 'Flight deleted successfully!');
    redirect('admin/user_profile/' . $user_id);
}

public function trip_delete_from_profile($trip_id, $user_id) {
    $this->db->where('id', $trip_id)->delete('trips');
    $this->session->set_flashdata('success', 'Trip deleted successfully!');
    redirect('admin/user_profile/' . $user_id);
}


    // ══════════════════════════════════════
    //  BADGES
    // ══════════════════════════════════════
    public function badges() {
        $badges = $this->db->get('badges')->result_array();

        $data = [
            'page_title'  => 'Badge Management',
            'active_menu' => 'badges',
            'badges'      => $badges,
        ];
        $this->_view('admin/badges', $data);
    }

    public function badge_add() {
        $this->db->insert('badges', [
            'name'           => $this->input->post('name'),
            'description'    => $this->input->post('description'),
            'icon'           => $this->input->post('icon'),
            'criteria_type'  => $this->input->post('criteria_type'),
            'criteria_value' => $this->input->post('criteria_value'),
        ]);
        $this->session->set_flashdata('success', 'Badge added successfully!');
        redirect('admin/badges');
    }

    public function badge_delete($id) {
        $this->db->where('badge_id',$id)->delete('user_badges');
        $this->db->where('id',$id)->delete('badges');
        $this->session->set_flashdata('success', 'Badge deleted!');
        redirect('admin/badges');
    }


     // ══════════════════════════════════════
    //  WIDGETS
    // ══════════════════════════════════════
    public function widgets() {
        $widgets = $this->db
            ->order_by('is_system', 'DESC')
            ->order_by('id', 'ASC')
            ->get('widgets')
            ->result_array();
 
        $data = [
            'page_title'  => 'Widget Management',
            'active_menu' => 'widgets',
            'widgets'     => $widgets,
        ];
        $this->_view('admin/widgets', $data);
    }
 
    public function widget_upload() {
        // ── Validate form fields ──────────────────────────────────
        $name        = trim($this->input->post('name'));
        $widget_key  = strtolower(trim($this->input->post('widget_key')));
        $icon        = trim($this->input->post('icon')) ?: 'bi-grid-fill';
        $description = trim($this->input->post('description'));
 
        // widget_key: only lowercase letters, numbers, underscores
        if (!preg_match('/^[a-z0-9_]+$/', $widget_key)) {
            $this->session->set_flashdata('error', 'Widget key must be lowercase letters, numbers and underscores only.');
            redirect('admin/widgets');
            return;
        }
 
        // Check duplicate key
        $existing = $this->db->get_where('widgets', ['widget_key' => $widget_key])->row();
        if ($existing) {
            $this->session->set_flashdata('error', 'Widget key "' . $widget_key . '" already exists. Choose a different key.');
            redirect('admin/widgets');
            return;
        }
 
        // ── Validate uploaded file ────────────────────────────────
        if (empty($_FILES['widget_file']['name'])) {
            $this->session->set_flashdata('error', 'Please upload a PHP file.');
            redirect('admin/widgets');
            return;
        }
 
        $file      = $_FILES['widget_file'];
        $file_name = $file['name'];
        $file_tmp  = $file['tmp_name'];
        $file_size = $file['size'];
 
        // Must be .php
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
        if ($ext !== 'php') {
            $this->session->set_flashdata('error', 'Only .php files are allowed.');
            redirect('admin/widgets');
            return;
        }
 
        // Max 512KB
        if ($file_size > 512 * 1024) {
            $this->session->set_flashdata('error', 'File is too large. Maximum size is 512KB.');
            redirect('admin/widgets');
            return;
        }
 
        // ── Security scan ─────────────────────────────────────────
        $content = file_get_contents($file_tmp);
 
        $blocked = ['exec(', 'shell_exec(', 'system(', 'passthru(', 'popen(', 'proc_open(',
                    'eval(', 'base64_decode(', 'file_put_contents(', 'file_get_contents(\'http',
                    'curl_exec(', 'assert(', '`'];
 
        foreach ($blocked as $b) {
            if (stripos($content, $b) !== false) {
                $this->session->set_flashdata('error', 'Security check failed: file contains blocked function "' . htmlspecialchars($b) . '".');
                redirect('admin/widgets');
                return;
            }
        }
 
        // ── Save file ─────────────────────────────────────────────
        $save_dir  = APPPATH . 'views/widgets/';
        $save_name = $widget_key . '.php';
        $save_path = $save_dir . $save_name;
 
        if (!is_dir($save_dir)) {
            mkdir($save_dir, 0755, true);
        }
 
        if (!move_uploaded_file($file_tmp, $save_path)) {
            $this->session->set_flashdata('error', 'Failed to save widget file. Check folder permissions.');
            redirect('admin/widgets');
            return;
        }
 
        // ── Insert into widgets table ─────────────────────────────
        $settings_schema = [
            'data_option' => $this->input->post('settings_data_option') ? 1 : 0,
            'date_range'  => $this->input->post('settings_date_range') ? 1 : 0,
            'chart_type'  => $this->input->post('settings_chart_type') ? 1 : 0,
        ];

        $this->db->insert('widgets', [
            'name'            => $name,
            'widget_key'      => $widget_key,
            'file_name'       => $save_name,
            'icon'            => $icon,
            'description'     => $description,
            'settings_schema' => json_encode($settings_schema),
            'is_system'       => 0,
            'is_active'       => 1,
        ]);
  
        // ── Seed into existing users' widget preferences (inactive by default) ──
        $users = $this->db->select('id')->get('users')->result();
        foreach ($users as $u) {
            // Only add if user doesn't have it yet
            $has = $this->db->get_where('user_widgets', [
                'user_id'    => $u->id,
                'widget_key' => $widget_key
            ])->row();
 
            if (!$has) {
                $this->db->insert('user_widgets', [
                    'user_id'    => $u->id,
                    'widget_key' => $widget_key,
                    'is_active'  => 0,   // off by default, user decides
                    'position'   => 99,
                ]);
            }
        }
 
        $this->session->set_flashdata('success', 'Widget "' . $name . '" uploaded and added successfully!');
        redirect('admin/widgets');
    }
 
    public function widget_delete($id) {
        $widget = $this->db->where('id', $id)->get('widgets')->row_array();
 
        if (!$widget) {
            $this->session->set_flashdata('error', 'Widget not found.');
            redirect('admin/widgets');
            return;
        }
 
        // Cannot delete built-in widgets
        if ($widget['is_system']) {
            $this->session->set_flashdata('error', 'Built-in widgets cannot be deleted.');
            redirect('admin/widgets');
            return;
        }
 
        // Delete the PHP file
        $file_path = APPPATH . 'views/widgets/' . $widget['file_name'];
        if (file_exists($file_path)) {
            unlink($file_path);
        }
 
        // Remove from user_widgets
        $this->db->where('widget_key', $widget['widget_key'])->delete('user_widgets');
 
        // Remove from widgets table
        $this->db->where('id', $id)->delete('widgets');
 
        $this->session->set_flashdata('success', 'Widget "' . $widget['name'] . '" deleted successfully.');
        redirect('admin/widgets');
    }
 
    public function widget_toggle() {
        // AJAX — toggle global is_active for a widget
        $id     = (int)$this->input->post('id');
        $active = (int)$this->input->post('active');
 
        $widget = $this->db->where('id', $id)->get('widgets')->row();
        if (!$widget) {
            echo json_encode(['status' => 'error', 'message' => 'Widget not found']);
            return;
        }
 
        $this->db->where('id', $id)->update('widgets', ['is_active' => $active]);
 
        echo json_encode(['status' => 'success']);
    }



    // ══════════════════════════════════════
    //  SETTINGS
    // ══════════════════════════════════════
    public function settings() {
        $data = [
            'page_title'  => 'Settings',
            'active_menu' => 'settings',
        ];
        $this->_view('admin/settings', $data);
    }

    // ══════════════════════════════════════
    //  LOGOUT
    // ══════════════════════════════════════
    public function logout() {
        $this->session->sess_destroy();
        redirect('auth/login');
    }


    // ══════════════════════════════════════
    //  LANGUAGES
    // ══════════════════════════════════════
  
    public function languages()
{
    $this->load->helper('language_groups');
 
    $languages = $this->db->order_by('id', 'ASC')->get('languages')->result_array();
 
    foreach ($languages as &$lang) {
        $lang['user_count'] = $this->db
            ->where('language_code', $lang['code'])
            ->count_all_results('users');
    }
    unset($lang);
 
    $groups    = get_language_groups($this->db);
    $lang_keys = get_all_lang_keys();
 
    // Keys not yet mapped to any group
    $key_grp_map   = build_key_group_map($groups);
    $unmapped_keys = [];
    foreach ($lang_keys as $key => $value) {
        if (!isset($key_grp_map[$key])) {
            $unmapped_keys[$key] = $value;
        }
    }
 
    $data = [
        'page_title'    => 'Language Management',
        'active_menu'   => 'languages',
        'languages'     => $languages,
        'lang_keys'     => $lang_keys,
        'groups'        => $groups,
        'unmapped_keys' => $unmapped_keys,
    ];
    $this->_view('admin/languages', $data);
}



    public function language_groups_page()
{
    $this->load->helper('language_groups');
 
    $languages = $this->db->order_by('id', 'ASC')->get('languages')->result_array();
 
    foreach ($languages as &$lang) {
        $lang['user_count'] = $this->db
            ->where('language_code', $lang['code'])
            ->count_all_results('users');
    }
    unset($lang);
 
    $groups    = get_language_groups($this->db);
    $lang_keys = get_all_lang_keys();
 
    // Keys not yet mapped to any group
    $key_grp_map   = build_key_group_map($groups);
    $unmapped_keys = [];
    foreach ($lang_keys as $key => $value) {
        if (!isset($key_grp_map[$key])) {
            $unmapped_keys[$key] = $value;
        }
    }
 
    $data = [
        'page_title'    => 'Language Management',
        'active_menu'   => 'languages',
        'languages'     => $languages,
        'lang_keys'     => $lang_keys,
        'groups'        => $groups,
        'unmapped_keys' => $unmapped_keys,
    ];
    $this->_view('admin/language_groups', $data);
}
 
 
// =============================================================================
//  ADD LANGUAGE
// =============================================================================
 
public function language_add()
{
    $this->load->helper('language_groups');
 
    $code = strtolower(trim($this->input->post('code')));
    $name = trim($this->input->post('name'));
    $flag = '';
 
    if (!empty($_FILES['flag_image']['name'])) {
        $upload_path = FCPATH . 'uploads/flags/';
        if (!is_dir($upload_path)) mkdir($upload_path, 0755, true);
 
        $this->load->library('upload', [
            'upload_path'   => $upload_path,
            'allowed_types' => 'gif|jpg|jpeg|png',
            'max_size'      => 500,
            'file_name'     => 'flag_' . $code . '_' . time(),
        ]);
 
        if ($this->upload->do_upload('flag_image')) {
            $flag = 'uploads/flags/' . $this->upload->data()['file_name'];
        } else {
            $this->session->set_flashdata('error', 'Image upload failed: ' . $this->upload->display_errors());
            redirect('admin/languages');
            return;
        }
    }
 
    if (!preg_match('/^[a-z]{2,10}$/', $code)) {
        $this->session->set_flashdata('error', 'Language code must be 2–10 lowercase letters (e.g. en, ur, fr).');
        redirect('admin/languages');
        return;
    }
 
    if ($this->db->get_where('languages', ['code' => $code])->row()) {
        $this->session->set_flashdata('error', 'Language code "' . $code . '" already exists.');
        redirect('admin/languages');
        return;
    }
 
    $en_keys      = get_all_lang_keys();
    $translations = [];
    foreach ($en_keys as $key => $en_value) {
        $posted = $this->input->post('trans_' . $key);
        $translations[$key] = ($posted !== false && trim($posted) !== '')
            ? trim($posted)
            : $en_value;
    }
 
    $this->db->insert('languages', [
        'code'         => $code,
        'name'         => $name,
        'flag'         => $flag,
        'is_active'    => 1,
        'translations' => json_encode($translations, JSON_UNESCAPED_UNICODE),
    ]);
 
    $this->session->set_flashdata('success', 'Language "' . $name . '" added successfully!');
    redirect('admin/languages');
}
 
 
// =============================================================================
//  EDIT LANGUAGE (show form)
// =============================================================================
 
public function language_edit($id)
{
    $this->load->helper('language_groups');
 
    $lang = $this->db->get_where('languages', ['id' => $id])->row_array();
    if (!$lang) show_404();
 
    $lang['translations_array'] = json_decode($lang['translations'], true) ?: [];
 
    $groups = get_language_groups($this->db);
 
    $data = [
        'page_title'  => 'Edit Language: ' . $lang['name'],
        'active_menu' => 'languages',
        'language'    => $lang,
        'lang_keys'   => get_all_lang_keys(),
        'groups'      => $groups,
    ];
    $this->_view('admin/language_edit', $data);
}
 
 
// =============================================================================
//  UPDATE LANGUAGE (save translations)
// =============================================================================
 
public function language_update($id)
{
    $this->load->helper('language_groups');
 
    $lang = $this->db->get_where('languages', ['id' => $id])->row_array();
    if (!$lang) show_404();
 
    $name = trim($this->input->post('name'));
    $flag = $lang['flag'];
 
    if (!empty($_FILES['flag_image']['name'])) {
        $upload_path = FCPATH . 'uploads/flags/';
        if (!is_dir($upload_path)) mkdir($upload_path, 0755, true);
 
        $this->load->library('upload', [
            'upload_path'   => $upload_path,
            'allowed_types' => 'gif|jpg|jpeg|png',
            'max_size'      => 500,
            'file_name'     => 'flag_' . $lang['code'] . '_' . time(),
        ]);
 
        if ($this->upload->do_upload('flag_image')) {
            if ($lang['flag'] && file_exists(FCPATH . $lang['flag'])) {
                unlink(FCPATH . $lang['flag']);
            }
            $flag = 'uploads/flags/' . $this->upload->data()['file_name'];
        } else {
            $this->session->set_flashdata('error', 'Image upload failed: ' . $this->upload->display_errors());
            redirect('admin/language_edit/' . $id);
            return;
        }
    }
 
    $en_keys      = get_all_lang_keys();
    $translations = [];
    foreach ($en_keys as $key => $en_value) {
        $posted = $this->input->post('trans_' . $key);
        $translations[$key] = ($posted !== false && trim($posted) !== '')
            ? trim($posted)
            : $en_value;
    }
 
    $this->db->where('id', $id)->update('languages', [
        'name'         => $name,
        'flag'         => $flag,
        'translations' => json_encode($translations, JSON_UNESCAPED_UNICODE),
    ]);
 
    $this->session->set_flashdata('success', 'Language "' . $lang['name'] . '" updated successfully!');
    redirect('admin/languages');
}
 
 
// =============================================================================
//  TOGGLE ACTIVE (AJAX)
// =============================================================================
 
public function language_toggle()
{
    $id     = (int) $this->input->post('id');
    $active = (int) $this->input->post('active');
 
    $lang = $this->db->get_where('languages', ['id' => $id])->row();
    if (!$lang) {
        echo json_encode(['status' => 'error', 'message' => 'Language not found.']);
        return;
    }
 
    if ($lang->code === 'en' && $active === 0) {
        echo json_encode(['status' => 'error', 'message' => 'English cannot be deactivated.']);
        return;
    }
 
    $this->db->where('id', $id)->update('languages', ['is_active' => $active]);
    echo json_encode(['status' => 'success']);
}
 
 
// =============================================================================
//  DELETE LANGUAGE
// =============================================================================
 
public function language_delete($id)
{
    $lang = $this->db->get_where('languages', ['id' => $id])->row_array();
    if (!$lang) show_404();
 
    if ($lang['code'] === 'en') {
        $this->session->set_flashdata('error', 'English cannot be deleted — it is the default language.');
        redirect('admin/languages');
        return;
    }
 
    $this->db->where('language_code', $lang['code'])->update('users', ['language_code' => 'en']);
    $this->db->where('id', $id)->delete('languages');
 
    $this->session->set_flashdata('success', 'Language "' . $lang['name'] . '" deleted. Affected users reset to English.');
    redirect('admin/languages');
}
 
 
// =============================================================================
//  GROUP CRUD (AJAX)
// =============================================================================
 
public function group_create()
{
    $group_name  = trim($this->input->post('group_name'));
    $group_slug  = strtolower(trim($this->input->post('group_slug')));
    $description = trim($this->input->post('description') ?: '');
 
    if (empty($group_name)) {
        echo json_encode(['status' => 'error', 'message' => 'Group name is required.']); return;
    }
    if (!preg_match('/^[a-z_]{2,50}$/', $group_slug)) {
        echo json_encode(['status' => 'error', 'message' => 'Slug: 2–50 lowercase letters and underscores only.']); return;
    }
    if ($this->db->get_where('language_groups', ['group_slug' => $group_slug])->row()) {
        echo json_encode(['status' => 'error', 'message' => 'Slug "' . $group_slug . '" already exists.']); return;
    }
 
    $max        = $this->db->select_max('sort_order')->get('language_groups')->row();
    $next_order = ((int) ($max->sort_order ?? 0)) + 10;
 
    $this->db->insert('language_groups', [
        'group_name'        => $group_name,
        'group_slug'        => $group_slug,
        'group_description' => $description,
        'is_system'         => 0,
        'sort_order'        => $next_order,
    ]);
 
    echo json_encode([
        'status'     => 'success',
        'group_id'   => $this->db->insert_id(),
        'group_name' => $group_name,
        'group_slug' => $group_slug,
    ]);
}
 
 
public function group_rename()
{
    $group_id   = (int) $this->input->post('group_id');
    $group_name = trim($this->input->post('group_name'));
    $group_desc = trim($this->input->post('group_desc') ?: '');
 
    if (!$group_id || empty($group_name)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid parameters.']); return;
    }
 
    if (!$this->db->get_where('language_groups', ['id' => $group_id])->row()) {
        echo json_encode(['status' => 'error', 'message' => 'Group not found.']); return;
    }
 
    $this->db->where('id', $group_id)->update('language_groups', [
        'group_name'        => $group_name,
        'group_description' => $group_desc,
    ]);
 
    echo json_encode(['status' => 'success', 'group_name' => $group_name]);
}
 
 
public function group_delete()
{
    $group_id = (int) $this->input->post('group_id');
 
    $group = $this->db->get_where('language_groups', ['id' => $group_id])->row_array();
    if (!$group) {
        echo json_encode(['status' => 'error', 'message' => 'Group not found.']); return;
    }
    if ($group['is_system']) {
        echo json_encode(['status' => 'error', 'message' => 'System groups cannot be deleted.']); return;
    }
 
    // Unassign all keys in this group
    $this->db->where('group_id', $group_id)->update('language_key_mappings', ['group_id' => null]);
    $this->db->where('id', $group_id)->delete('language_groups');
 
    echo json_encode(['status' => 'success']);
}
 
 
public function group_reorder()
{
    $order = $this->input->post('order');
    if (!is_array($order)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid data.']); return;
    }
 
    foreach ($order as $position => $id) {
        $this->db->where('id', (int) $id)->update('language_groups', [
            'sort_order' => ((int) $position + 1) * 10,
        ]);
    }
 
    echo json_encode(['status' => 'success']);
}
 
 
// =============================================================================
//  KEY MAPPING (AJAX)
// =============================================================================
 
public function key_to_group()
{
    $key_name = trim($this->input->post('key_name'));
    $group_id = (int) $this->input->post('group_id');
 
    if (empty($key_name) || $group_id <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid parameters.']); return;
    }
 
    $group = $this->db->get_where('language_groups', ['id' => $group_id])->row();
    if (!$group) {
        echo json_encode(['status' => 'error', 'message' => 'Group not found.']); return;
    }
 
    $max  = $this->db->select_max('sort_order')->where('group_id', $group_id)->get('language_key_mappings')->row();
    $next = ((int) ($max->sort_order ?? 0)) + 10;
 
    $existing = $this->db->get_where('language_key_mappings', ['key_name' => $key_name])->row();
    if ($existing) {
        $this->db->where('key_name', $key_name)->update('language_key_mappings', [
            'group_id'   => $group_id,
            'sort_order' => $next,
        ]);
    } else {
        $this->db->insert('language_key_mappings', [
            'key_name'   => $key_name,
            'group_id'   => $group_id,
            'sort_order' => $next,
        ]);
    }
 
    echo json_encode([
        'status'     => 'success',
        'key_name'   => $key_name,
        'group_id'   => $group_id,
        'group_name' => $group->group_name,
    ]);
}
 
 
public function key_unassign()
{
    $key_name = trim($this->input->post('key_name'));
    if (empty($key_name)) {
        echo json_encode(['status' => 'error', 'message' => 'key_name required.']); return;
    }
 
    $this->db->where('key_name', $key_name)->update('language_key_mappings', ['group_id' => null]);
    echo json_encode(['status' => 'success']);
}
 
 
public function key_reorder()
{
    $keys     = $this->input->post('keys');
    $group_id = (int) $this->input->post('group_id');
 
    if (!is_array($keys)) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid data.']); return;
    }
 
    foreach ($keys as $position => $key_name) {
        $existing = $this->db->get_where('language_key_mappings', ['key_name' => $key_name])->row();
        if ($existing) {
            $this->db->where('key_name', $key_name)->update('language_key_mappings', [
                'group_id'   => $group_id ?: null,
                'sort_order' => ((int) $position + 1) * 10,
            ]);
        } else {
            $this->db->insert('language_key_mappings', [
                'key_name'   => $key_name,
                'group_id'   => $group_id ?: null,
                'sort_order' => ((int) $position + 1) * 10,
            ]);
        }
    }
 
    echo json_encode(['status' => 'success']);
}
 
 
// =============================================================================
//  LABEL MANAGEMENT
// =============================================================================
 
/**
 * Add a new translation label (key + English value + group assignment).
 * POST → redirect
 */
public function label_add()
{
    $this->load->helper('language_groups');
 
    $key_name = strtolower(trim($this->input->post('key_name')));
    $en_value = trim($this->input->post('en_value'));
    $group_id = (int) $this->input->post('group_id');
 
    if (!preg_match('/^[a-z][a-z0-9_]{0,98}$/', $key_name)) {
        $this->session->set_flashdata('error', 'Invalid key name. Use lowercase letters, numbers and underscores. Must start with a letter.');
        redirect('admin/language_groups_page');
        return;
    }
 
    if (empty($en_value)) {
        $this->session->set_flashdata('error', 'English value is required.');
        redirect('admin/language_groups_page');
        return;
    }
 
    if ($this->db->get_where('language_key_mappings', ['key_name' => $key_name])->row()) {
        $this->session->set_flashdata('error', 'Label key "' . $key_name . '" already exists.');
        redirect('admin/language_groups_page');
        return;
    }
 
    if ($group_id && !$this->db->get_where('language_groups', ['id' => $group_id])->row()) {
        $this->session->set_flashdata('error', 'Selected group does not exist.');
        redirect('admin/language_groups_page');
        return;
    }
 
    $max  = $this->db->select_max('sort_order')->where('group_id', $group_id ?: null)->get('language_key_mappings')->row();
    $next = ((int) ($max->sort_order ?? 0)) + 10;
 
    $this->db->insert('language_key_mappings', [
        'key_name'   => $key_name,
        'group_id'   => $group_id ?: null,
        'sort_order' => $next,
    ]);
 
    // Add English value
    $en = $this->db->get_where('languages', ['code' => 'en'])->row_array();
    if ($en) {
        $trans = json_decode($en['translations'], true) ?: [];
        $trans[$key_name] = $en_value;
        $this->db->where('code', 'en')->update('languages', [
            'translations' => json_encode($trans, JSON_UNESCAPED_UNICODE),
        ]);
    }
 
    // Add empty placeholder to all other languages (falls back to EN at runtime)
    foreach ($this->db->where('code !=', 'en')->get('languages')->result_array() as $lang) {
        $lt = json_decode($lang['translations'], true) ?: [];
        if (!isset($lt[$key_name])) {
            $lt[$key_name] = '';
            $this->db->where('id', $lang['id'])->update('languages', [
                'translations' => json_encode($lt, JSON_UNESCAPED_UNICODE),
            ]);
        }
    }
 
    $this->session->set_flashdata('success', 'Label "' . $key_name . '" added with English value "' . $en_value . '".');
    redirect('admin/language_groups_page');
}
 
 
/**
 * Update a label's key name and/or English value.
 * POST → AJAX JSON
 */
public function label_update()
{
    $key_name     = trim($this->input->post('key_name'));
    $en_value     = trim($this->input->post('en_value'));
    $new_key_name = strtolower(trim($this->input->post('new_key_name') ?: $key_name));
 
    if (empty($key_name)) {
        echo json_encode(['status' => 'error', 'message' => 'key_name required.']); return;
    }
 
    // Handle rename
    if ($new_key_name !== $key_name) {
        if (!preg_match('/^[a-z][a-z0-9_]{0,98}$/', $new_key_name)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid new key name format.']); return;
        }
        if ($this->db->get_where('language_key_mappings', ['key_name' => $new_key_name])->row()) {
            echo json_encode(['status' => 'error', 'message' => 'Key "' . $new_key_name . '" already exists.']); return;
        }
 
        $this->db->where('key_name', $key_name)->update('language_key_mappings', ['key_name' => $new_key_name]);
 
        // Rename key in all language JSONs
        foreach ($this->db->get('languages')->result_array() as $lang) {
            $trans = json_decode($lang['translations'], true) ?: [];
            if (array_key_exists($key_name, $trans)) {
                $trans[$new_key_name] = $trans[$key_name];
                unset($trans[$key_name]);
                $this->db->where('id', $lang['id'])->update('languages', [
                    'translations' => json_encode($trans, JSON_UNESCAPED_UNICODE),
                ]);
            }
        }
        $key_name = $new_key_name;
    }
 
    // Update English value
    $en = $this->db->get_where('languages', ['code' => 'en'])->row_array();
    if ($en) {
        $trans = json_decode($en['translations'], true) ?: [];
        $trans[$key_name] = $en_value;
        $this->db->where('code', 'en')->update('languages', [
            'translations' => json_encode($trans, JSON_UNESCAPED_UNICODE),
        ]);
    }
 
    echo json_encode(['status' => 'success', 'key_name' => $key_name, 'en_value' => $en_value]);
}
 
 
/**
 * Delete a label from mappings and all language JSONs.
 * GET → redirect
 */
public function language_label_delete($key_name)
{
    $key_name = urldecode($key_name);
 
    $this->db->where('key_name', $key_name)->delete('language_key_mappings');
 
    foreach ($this->db->get('languages')->result_array() as $lang) {
        $trans = json_decode($lang['translations'], true) ?: [];
        if (array_key_exists($key_name, $trans)) {
            unset($trans[$key_name]);
            $this->db->where('id', $lang['id'])->update('languages', [
                'translations' => json_encode($trans, JSON_UNESCAPED_UNICODE),
            ]);
        }
    }
 
    $this->session->set_flashdata('success', 'Label "' . $key_name . '" deleted from all languages.');
    redirect('admin/languages');
}
 
 
// =============================================================================
//  DATA ENDPOINT (AJAX)
// =============================================================================
 
public function get_groups_data()
{
    $this->load->helper('language_groups');
    $groups = get_language_groups($this->db);
    echo json_encode(['status' => 'success', 'groups' => $groups]);
}
}
    