<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Landing extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function index()
    {
        if (!$this->session->userdata('user_id')) {
            redirect('auth/login');
        }

        $user_id = $this->session->userdata('user_id');

        $user = $this->db
            ->select('is_pro, account_type')
            ->get_where('users', ['id' => $user_id])
            ->row();

        $is_pro = false;
        if ($user) {
            $is_pro = ($user->is_pro == 1 || $user->account_type === 'pro');

            // ✅ Session har page load pe DB se sync
            $this->session->set_userdata('is_pro', $is_pro ? 1 : 0);
            $this->session->set_userdata('account_type', $user->account_type);
        }

        $data['page_title'] = 'Home';
        $data['is_pro']     = $is_pro;

        $this->load->view('layouts/header', $data);       // ✅ header add
        $this->load->view('landing/landing_page', $data);
        $this->load->view('layouts/footer');
    }

    // === AJAX: Upgrade to Pro ===
    public function upgrade_pro()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $user_id = $this->session->userdata('user_id');

        if (!$user_id) {
            echo json_encode(['status' => 'error', 'message' => 'Not logged in']);
            return;
        }

        $user = $this->db
            ->select('is_pro, account_type')
            ->get_where('users', ['id' => $user_id])
            ->row();

        // Already pro
        if ($user && ($user->is_pro == 1 || $user->account_type === 'pro')) {
            $this->session->set_userdata('is_pro', 1);
            $this->session->set_userdata('account_type', 'pro');
            echo json_encode(['status' => 'already_pro']);
            return;
        }

        // DB update
        $this->db->where('id', $user_id)->update('users', [
            'is_pro'       => 1,
            'account_type' => 'pro',
        ]);

        // ✅ affected_rows ki jagah DB re-verify
        $updated = $this->db
            ->select('is_pro, account_type')
            ->get_where('users', ['id' => $user_id])
            ->row();

        if ($updated && $updated->is_pro == 1) {
            $this->session->set_userdata('is_pro', 1);
            $this->session->set_userdata('account_type', 'pro');
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'DB update failed']);
        }
    }

	// Landing.php mein add karo
public function pro_perks()
{
    if (!$this->session->userdata('user_id')) {
        redirect('auth/login');
    }

    $user_id = $this->session->userdata('user_id');
    $user    = $this->db->where('id', $user_id)->get('users')->row();

    $is_pro  = ($user && ($user->is_pro == 1 || $user->account_type === 'pro'));

    // Pro nahi hai toh modal wala page pe redirect
    if (!$is_pro) {
        redirect('dashboard');
    }

    $data['page_title'] = 'Pro Perks';
    $data['is_pro']     = $is_pro;
    $data['user']       = $user;

    $this->load->view('layouts/header', $data);
    $this->load->view('landing/pro_perks', $data);
    $this->load->view('layouts/footer');
}
}