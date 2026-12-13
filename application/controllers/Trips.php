<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Trips extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('user_id')) redirect('login');
    }

    public function index()
    {
        $user_id = $this->session->userdata('user_id');

        // Pagination
        $per_page = (int)($this->input->get('per_page') ?: 25);
        $per_page = in_array($per_page, [10,25,50,100]) ? $per_page : 25;
        $page     = max(1, (int)($this->input->get('page') ?: 1));
        $offset   = ($page - 1) * $per_page;

        // Sort
        $sort_col = $this->input->get('sort') ?: 'start_date';
        $sort_dir = $this->input->get('dir')  ?: 'DESC';
        $allowed  = ['start_date','end_date','title','created_at'];
        if (!in_array($sort_col, $allowed)) $sort_col = 'start_date';
        if (!in_array(strtoupper($sort_dir), ['ASC','DESC'])) $sort_dir = 'DESC';

        // Filters
        $filter_date_range = $this->input->get('date_range');
        $filter_date_from  = $this->input->get('date_from');
        $filter_date_to    = $this->input->get('date_to');

        if ($filter_date_range && $filter_date_range !== 'custom') {
            switch ($filter_date_range) {
                case 'this_month':  $filter_date_from = date('Y-m-01'); $filter_date_to = date('Y-m-t'); break;
                case 'last_month':  $filter_date_from = date('Y-m-01', strtotime('first day of last month')); $filter_date_to = date('Y-m-t', strtotime('last day of last month')); break;
                case 'this_year':   $filter_date_from = date('Y-01-01'); $filter_date_to = date('Y-12-31'); break;
                case 'last_year':   $filter_date_from = date('Y-01-01', strtotime('-1 year')); $filter_date_to = date('Y-12-31', strtotime('-1 year')); break;
            }
        }

        $active_filters = [];

        // Count query
        $this->db->where('user_id', $user_id);
        if ($filter_date_from) { $this->db->where('start_date >=', $filter_date_from); $active_filters['date_from'] = 'From '.date('M d, Y', strtotime($filter_date_from)); }
        if ($filter_date_to)   { $this->db->where('end_date <=',   $filter_date_to);   $active_filters['date_to']   = 'To '.date('M d, Y', strtotime($filter_date_to)); }
        $total = $this->db->count_all_results('trips');

        // Main query
        $this->db->where('user_id', $user_id);
        if ($filter_date_from) $this->db->where('start_date >=', $filter_date_from);
        if ($filter_date_to)   $this->db->where('end_date <=',   $filter_date_to);

        $trips = $this->db->order_by($sort_col, $sort_dir)->limit($per_page, $offset)->get('trips')->result();

        // Visible columns (cookie)
        $default_cols   = ['title','start_date','end_date','flight_count'];
        $cookie_cols    = $this->input->cookie('tr_visible_cols');
        $visible_cols   = ($cookie_cols && is_array(json_decode($cookie_cols, true))) ? json_decode($cookie_cols, true) : $default_cols;

        $data = [
            'trips'             => $trips,
            'total'             => $total,
            'page'              => $page,
            'per_page'          => $per_page,
            'total_pages'       => max(1, ceil($total / $per_page)),
            'offset'            => $offset,
            'sort_col'          => $sort_col,
            'sort_dir'          => $sort_dir,
            'active_filters'    => $active_filters,
            'filter_date_range' => $filter_date_range,
            'filter_date_from'  => $filter_date_from,
            'filter_date_to'    => $filter_date_to,
            'visible_cols'      => $visible_cols,
        ];

        $this->load->view('layouts/header', ['page_title' => 'Trips']);
        $this->load->view('trips/trips_grid_page', $data);
        $this->load->view('layouts/footer');
    }

    public function view($id)
    {
        $user_id = $this->session->userdata('user_id');

        $data['trip'] = $this->db->where('id', $id)->where('user_id', $user_id)->get('trips')->row();
        if (!$data['trip']) show_404();

        $data['flights'] = $this->db
            ->where('trip_id', $id)
            ->order_by('departure_datetime', 'ASC')
            ->get('flights')->result();

        $this->load->view('layouts/header', ['page_title' => $data['trip']->title]);
        $this->load->view('trips/trip_view_page', $data);
        $this->load->view('layouts/footer');
    }

    public function add()
    {
        $user_id = $this->session->userdata('user_id');
        $data['flights'] = $this->db
            ->where('user_id', $user_id)
            ->where('trip_id IS NULL', null, false)
            ->order_by('departure_datetime', 'DESC')
            ->get('flights')->result();
        $data['use_stepper'] = $this->session->userdata('fl_step_form') ? true : false;

        $this->load->view('layouts/header', ['page_title' => 'Add Trip']);
        $this->load->view('trips/trip_add_page', $data);
        $this->load->view('layouts/footer');
    }

    public function store()
    {
        $user_id = $this->session->userdata('user_id');
        $data = $this->input->post();
        $data['user_id'] = $user_id;
        unset($data['flight_ids']);

        if (!empty($_FILES['banner_photo']['name'])) {
            $upload_path = './uploads/banners/';
            if (!is_dir($upload_path)) mkdir($upload_path, 0755, true);
            $this->load->library('upload', ['upload_path'=>$upload_path,'allowed_types'=>'jpg|jpeg|png|webp','max_size'=>4096,'encrypt_name'=>true]);
            if ($this->upload->do_upload('banner_photo')) {
                $data['banner_photo'] = $this->upload->data('file_name');
            } else { unset($data['banner_photo']); }
        }

        $this->db->insert('trips', $data);
        $trip_id = $this->db->insert_id();

        // Link selected flights to this trip
        $flight_ids = $this->input->post('flight_ids');
        if (!empty($flight_ids) && is_array($flight_ids)) {
            foreach ($flight_ids as $fid) {
                $fid = (int)$fid;
                if ($fid) $this->db->where('id', $fid)->where('user_id', $user_id)->update('flights', ['trip_id' => $trip_id]);
            }
        }

        echo json_encode(['status'=>'success','redirect'=>base_url('trips/view/'.$trip_id)]);
    }

    public function edit($id)
    {
        $user_id = $this->session->userdata('user_id');
        $data['trip'] = $this->db->where('id', $id)->where('user_id', $user_id)->get('trips')->row();
        if (!$data['trip']) show_404();

        $data['trip_flights'] = $this->db->where('trip_id', $id)->order_by('departure_datetime','ASC')->get('flights')->result();
        $data['other_flights'] = $this->db
            ->where('user_id', $user_id)
            ->group_start()->where('trip_id IS NULL', null, false)->or_where('trip_id', $id)->group_end()
            ->order_by('departure_datetime','DESC')
            ->get('flights')->result();
        $data['use_stepper'] = $this->session->userdata('fl_step_form') ? true : false;

        $this->load->view('layouts/header', ['page_title' => 'Edit Trip']);
        $this->load->view('trips/trip_edit_page', $data);
        $this->load->view('layouts/footer');
    }

    public function update($id)
    {
        $user_id = $this->session->userdata('user_id');
        $trip = $this->db->where('id',$id)->where('user_id',$user_id)->get('trips')->row();
        if (!$trip) show_404();

        $data = $this->input->post();
        unset($data['flight_ids']);

        if (!empty($_FILES['banner_photo']['name'])) {
            $upload_path = './uploads/banners/';
            if (!is_dir($upload_path)) mkdir($upload_path, 0755, true);
            $this->load->library('upload', ['upload_path'=>$upload_path,'allowed_types'=>'jpg|jpeg|png|webp','max_size'=>4096,'encrypt_name'=>true]);
            if ($this->upload->do_upload('banner_photo')) {
                if (!empty($trip->banner_photo) && file_exists('./uploads/banners/'.$trip->banner_photo)) unlink('./uploads/banners/'.$trip->banner_photo);
                $data['banner_photo'] = $this->upload->data('file_name');
            } else { unset($data['banner_photo']); }
        }

        $this->db->where('id',$id)->update('trips', $data);

        // Unlink all flights from this trip, then re-link selected
        $this->db->where('trip_id', $id)->where('user_id', $user_id)->update('flights', ['trip_id' => null]);
        $flight_ids = $this->input->post('flight_ids');
        if (!empty($flight_ids) && is_array($flight_ids)) {
            foreach ($flight_ids as $fid) {
                $fid = (int)$fid;
                if ($fid) $this->db->where('id',$fid)->where('user_id',$user_id)->update('flights', ['trip_id'=>$id]);
            }
        }

        echo json_encode(['status'=>'success','redirect'=>base_url('trips/view/'.$id)]);
    }

    public function delete($id)
    {
        $user_id = $this->session->userdata('user_id');
        $trip = $this->db->where('id',$id)->where('user_id',$user_id)->get('trips')->row();
        if ($trip && !empty($trip->banner_photo) && file_exists('./uploads/banners/'.$trip->banner_photo)) {
            unlink('./uploads/banners/'.$trip->banner_photo);
        }
        // Unlink flights
        $this->db->where('trip_id',$id)->where('user_id',$user_id)->update('flights', ['trip_id'=>null]);
        $this->db->where('id',$id)->where('user_id',$user_id)->delete('trips');
        redirect('trips');
    }

    public function save_cols()
    {
        $cols = $this->input->post('cols');
        if (is_array($cols)) {
            $this->input->set_cookie('tr_visible_cols', json_encode($cols), 86400*30);
        }
        echo json_encode(['status'=>'success']);
    }

    public function flight_search()
    {
        $user_id = $this->session->userdata('user_id');
        $q = $this->input->get('q');
        $this->db->where('user_id', $user_id);
        if ($q) {
            $this->db->group_start()
                ->like('departure_airport', $q)
                ->or_like('arrival_airport', $q)
                ->or_like('flight_number', $q)
                ->or_like('airline', $q)
                ->group_end();
        }
        $flights = $this->db->order_by('departure_datetime','DESC')->limit(20)->get('flights')->result();
        $out = [];
        foreach ($flights as $f) {
            $out[] = [
                'id'       => $f->id,
                'meta'     => ($f->departure_datetime ? date('M d, Y', strtotime($f->departure_datetime)) : '—') . ($f->flight_number ? ' • '.$f->flight_number : ''),
                'route'    => strtoupper($f->departure_airport).' → '.strtoupper($f->arrival_airport),
            ];
        }
        echo json_encode($out);
    }
}