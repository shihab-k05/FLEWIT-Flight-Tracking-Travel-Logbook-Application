<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends CI_Controller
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

        $this->_seed_default_widgets($user_id);

        // ── Active widgets in order ───────────────────────────────
        $rows = $this->db
            ->select('user_widgets.widget_key, user_widgets.position, user_widgets.settings, user_widgets.layout, widgets.settings_schema')
            ->from('user_widgets')
            ->join('widgets', 'widgets.widget_key = user_widgets.widget_key')
            ->where('user_widgets.user_id', $user_id)
            ->where('user_widgets.is_active', 1)
            ->where('widgets.is_active', 1)
            ->order_by('user_widgets.position', 'ASC')
            ->get()->result();

        $data['active_widgets'] = array_map(fn($r) => $r->widget_key, $rows);

        // ── Widget settings map: key => decoded settings object ───
        $widget_settings = [];
        $widget_schemas  = [];
        $widget_layouts = [];

        $default_schema = [
            'data_option' => true,
            'date_range'  => true,
            'chart_type'  => true,
        ];

        foreach ($rows as $r) {
            $s = !empty($r->settings) ? json_decode($r->settings, true) : [];
            $widget_settings[$r->widget_key] = array_merge([
                'data_option' => 'all',
                'date_from'   => '',
                'date_to'     => '',
                'chart_type'  => 'list',
            ], $s);

            $schema = $default_schema;
            if (!empty($r->settings_schema)) {
                $decoded = json_decode($r->settings_schema, true);
                if (is_array($decoded)) {
                    $schema = array_merge($default_schema, [
                        'data_option' => isset($decoded['data_option']) ? (bool)$decoded['data_option'] : true,
                        'date_range'  => isset($decoded['date_range'])  ? (bool)$decoded['date_range']  : true,
                        'chart_type'  => isset($decoded['chart_type'])  ? (bool)$decoded['chart_type']  : true,
                    ]);
                }
            }
            $widget_schemas[$r->widget_key] = $schema;

            $layout = $r->layout;

            if (!empty($layout)) {
                $decoded = json_decode($layout, true);

                if (is_array($decoded)) {
                    $widget_layouts[$r->widget_key] = $decoded;
                } else {
                    // fallback old system
                    $map = [
                        'full'  => 12,
                        'half'  => 6,
                        'third' => 4,
                    ];
                    $widget_layouts[$r->widget_key] = [
                        'w' => $map[$layout] ?? 12
                    ];
                }
            } else {
                $widget_layouts[$r->widget_key] = ['w' => 12];
            }
        }

        $data['widget_settings'] = $widget_settings;
        $data['widget_schemas'] = $widget_schemas;
        $data['widget_layouts'] = $widget_layouts;

        // ── Picker widgets (active flag + settings) ───────────────
        $all_widgets = $this->db
            ->where('is_active', 1)
            ->order_by('id', 'ASC')
            ->get('widgets')->result();

        $saved = $this->db
            ->where('user_id', $user_id)
            ->get('user_widgets')->result_array();

        $saved_map = array_column($saved, null, 'widget_key');

        $picker = [];
        foreach ($all_widgets as $w) {
            $picker[] = [
                'key'       => $w->widget_key,
                'name'      => $w->name,
                'icon'      => $w->icon,
                'desc'      => $w->description,
                'is_system' => $w->is_system,
                'is_active' => isset($saved_map[$w->widget_key])
                    ? (int)$saved_map[$w->widget_key]['is_active'] : 0,
                'position'  => isset($saved_map[$w->widget_key])
                    ? (int)$saved_map[$w->widget_key]['position'] : 99,
            ];
        }
        $data['picker_widgets'] = $picker;

        // ── Widget files map ──────────────────────────────────────
        $widgets_path    = APPPATH . 'views/widgets/';
        $all_widget_rows = $this->db
            ->select('widget_key, file_name')
            ->where('is_active', 1)
            ->get('widgets')->result();

        $data['widget_files'] = [];
        foreach ($all_widget_rows as $wr) {
            $data['widget_files'][$wr->widget_key] = $widgets_path . $wr->file_name;
        }

        // ── Stats data ────────────────────────────────────────────
        $data['total_flights'] = $this->db
            ->where('user_id', $user_id)
            ->count_all_results('flights');

        $data['total_distance'] = (int)($this->db
            ->select_sum('distance')
            ->where('user_id', $user_id)
            ->get('flights')->row()->distance ?? 0);

        $data['business_class_flights'] = $this->db
            ->where('user_id', $user_id)
            ->where_in('cabin_class', ['business', 'first', 'premium'])
            ->count_all_results('flights');

        $data['countries_visited'] = (int)($this->db
            ->select('COUNT(DISTINCT arrival_airport) as total')
            ->where('user_id', $user_id)
            ->get('flights')->row()->total ?? 0);

        $data['total_trips'] = $this->db
            ->where('user_id', $user_id)
            ->count_all_results('trips');

        $earned = $this->db
            ->select('badges.*, user_badges.earned_at')
            ->from('badges')
            ->join('user_badges', 'badges.id = user_badges.badge_id')
            ->where('user_badges.user_id', $user_id)
            ->order_by('user_badges.earned_at', 'DESC')
            ->get()->result();

        $data['total_badges']  = count($earned);
        $data['earned_badges'] = $earned;

        $data['recent_flights'] = $this->db
            ->where('user_id', $user_id)
            ->order_by('departure_datetime', 'DESC')
            ->limit(6)
            ->get('flights')->result();

        $data['top_airlines'] = $this->db
            ->select('airline, COUNT(*) as count')
            ->where('user_id', $user_id)
            ->where('airline IS NOT NULL', null, false)
            ->where('airline !=', '')
            ->group_by('airline')
            ->order_by('count', 'DESC')
            ->limit(5)
            ->get('flights')->result();

        $data['class_breakdown'] = $this->db
            ->select('cabin_class, COUNT(*) as count')
            ->where('user_id', $user_id)
            ->group_by('cabin_class')
            ->order_by('count', 'DESC')
            ->get('flights')->result();

        $data['flight_coords'] = $this->db
            ->select('departure_airport, arrival_airport')
            ->where('user_id', $user_id)
            ->where('departure_airport IS NOT NULL', null, false)
            ->where('arrival_airport IS NOT NULL', null, false)
            ->get('flights')->result();

        $this->load->view('layouts/header', ['page_title' => 'Dashboard']);
        $this->load->view('dashboard/dashboard_page', $data);
        $this->load->view('layouts/footer');
    }

    // ── SAVE WIDGETS (AJAX) ───────────────────────────────────────
    public function save_widgets()
    {
        $user_id = $this->session->userdata('user_id');
        $widgets = $this->input->post('widgets');

        if (!$user_id || !is_array($widgets)) {
            echo json_encode(['status' => 'error']);
            return;
        }

        $valid_keys = array_column(
            $this->db->select('widget_key')->get('widgets')->result_array(),
            'widget_key'
        );

        foreach ($widgets as $w) {
            $key = $w['key'] ?? '';
            if (!in_array($key, $valid_keys)) continue;

            $active   = isset($w['active'])   ? (int)$w['active']   : 0;
            $position = isset($w['position']) ? (int)$w['position'] : 0;

            $existing = $this->db->get_where('user_widgets', [
                'user_id' => $user_id,
                'widget_key' => $key
            ])->row();

            if ($existing) {
                $this->db->where('user_id', $user_id)
                    ->where('widget_key', $key)
                    ->update('user_widgets', [
                        'is_active' => $active,
                        'position'  => $position
                    ]);
            } else {
                $this->db->insert('user_widgets', [
                    'user_id'    => $user_id,
                    'widget_key' => $key,
                    'is_active'  => $active,
                    'position'   => $position
                ]);
            }
        }

        echo json_encode(['status' => 'success']);
    }

    // ── SAVE WIDGET SETTINGS (AJAX) ───────────────────────────────
    public function save_widget_settings()
    {
        $user_id    = $this->session->userdata('user_id');
        $widget_key = $this->input->post('widget_key');

        $layout_width = (int)$this->input->post('layout_width');

        if ($layout_width <= 0) $layout_width = 12;

        $layout = json_encode([
            'w' => $layout_width
        ]);

        $widget_row = $this->db->get_where('widgets', ['widget_key' => $widget_key])->row();

        $schema = [
            'data_option' => true,
            'date_range'  => true,
            'chart_type'  => true,
        ];

        if (!empty($widget_row->settings_schema)) {
            $d = json_decode($widget_row->settings_schema, true);
            if (is_array($d)) {
                $schema = array_merge($schema, [
                    'data_option' => isset($d['data_option']) ? (bool)$d['data_option'] : true,
                    'date_range'  => isset($d['date_range'])  ? (bool)$d['date_range']  : true,
                    'chart_type'  => isset($d['chart_type'])  ? (bool)$d['chart_type']  : true,
                ]);
            }
        }

        $settings = [];
        if ($schema['data_option']) {
            $settings['data_option'] = $this->input->post('data_option') ?: 'all';
        }
        if ($schema['date_range']) {
            $settings['date_from'] = $this->input->post('date_from') ?: '';
            $settings['date_to']   = $this->input->post('date_to')   ?: '';
        }
        if ($schema['chart_type']) {
            $settings['chart_type'] = $this->input->post('chart_type') ?: 'list';
        }

        if (!$user_id || !$widget_key) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
            return;
        }

        $existing = $this->db->get_where('user_widgets', [
            'user_id' => $user_id,
            'widget_key' => $widget_key
        ])->row();

        if ($existing) {
            $this->db->where('user_id', $user_id)
                ->where('widget_key', $widget_key)
                ->update('user_widgets', [
                    'settings' => json_encode($settings),
                    'layout'   => $layout
                ]);
        } else {
            $this->db->insert('user_widgets', [
                'user_id'    => $user_id,
                'widget_key' => $widget_key,
                'is_active'  => 1,
                'position'   => 99,
                'settings'   => json_encode($settings),
                'layout' => $layout,
            ]);
        }

        echo json_encode(['status' => 'success']);
    }

    // ── SEED for new users ────────────────────────────────────────
    private function _seed_default_widgets($user_id)
    {
        $count = $this->db
            ->where('user_id', $user_id)
            ->count_all_results('user_widgets');

        if ($count > 0) return;

        $all = $this->db->get('widgets')->result();
        foreach ($all as $w) {
            $this->db->insert('user_widgets', [
                'user_id'    => $user_id,
                'widget_key' => $w->widget_key,
                'is_active'  => ($w->widget_key === 'welcome') ? 1 : 0,
                'position'   => (int)$w->id - 1,
                'layout' => json_encode(['w' => 12]),
                'settings'   => json_encode([
                    'data_option' => 'all',
                    'date_from'   => '',
                    'date_to'     => '',
                    'chart_type'  => 'list',
                ])
            ]);
        }
    }
}
