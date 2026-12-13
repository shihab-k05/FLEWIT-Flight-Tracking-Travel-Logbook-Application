<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Account extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();

        if (!$this->session->userdata('user_id')) {
            redirect('login');
        }
    }

    // Personal Details Page
    public function index()
    {
        $user_id = $this->session->userdata('user_id');

        $data['user']      = $this->db->get_where('users', ['id' => $user_id])->row();
        $data['languages'] = $this->db
            ->where('is_active', 1)
            ->order_by('name', 'ASC')
            ->get('languages')
            ->result_array();

        $this->load->view('layouts/header');
        $this->load->view('account/account_page', $data);
        $this->load->view('layouts/footer');
    }

    // Update Personal Details
    public function update()
    {
        $user_id = $this->session->userdata('user_id');

        $update_data = [
            'username'   => $this->input->post('username'),
            'first_name' => $this->input->post('first_name'),
            'last_name'  => $this->input->post('last_name'),
            'email'      => $this->input->post('email')
        ];

        $this->db->where('id', $user_id)->update('users', $update_data);

        // Update session username
        $this->session->set_userdata('username', $update_data['username']);

        redirect('account');
    }

    // Save Language Preference (AJAX)
    public function save_language()
    {
        if (!$this->session->userdata('user_id')) {
            echo json_encode(['status' => 'error']); return;
        }

        $user_id = $this->session->userdata('user_id');
        $code    = $this->input->post('language_code');

        // Validate: language must exist and be active
        $lang = $this->db->get_where('languages', ['code' => $code, 'is_active' => 1])->row();
        if (!$lang) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid language']); return;
        }

        // Save to DB
        $this->db->where('id', $user_id)->update('users', ['language_code' => $code]);

        // Clear old translation cache and set new language in session
        reload_lang($code);

        echo json_encode([
            'status'   => 'success',
            'message'  => 'Language updated!',
            'lang_name' => $lang->name,
        ]);
    }

    public function save_step_form_pref()
    {
        if (!$this->session->userdata('user_id')) {
            echo json_encode(['status' => 'error']); return;
        }
        $enabled = $this->input->post('enabled');
        if ($enabled === '1') {
            $this->session->set_userdata('fl_step_form', true);
        } else {
            $this->session->unset_userdata('fl_step_form');
        }
        echo json_encode(['status' => 'success', 'enabled' => (bool)$enabled]);
    }
}