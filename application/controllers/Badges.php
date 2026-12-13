<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Badges extends CI_Controller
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

        // ── Auto-award badges before loading page ─────────────────
        $this->_check_and_award_badges($user_id);

        // ── All badges ────────────────────────────────────────────
        $data['all_badges'] = $this->db
            ->order_by('id', 'ASC')
            ->get('badges')
            ->result();

        // ── Earned badges with timestamp ──────────────────────────
        $data['earned_badges'] = $this->db
            ->select('badges.*, user_badges.earned_at')
            ->from('badges')
            ->join('user_badges', 'badges.id = user_badges.badge_id')
            ->where('user_badges.user_id', $user_id)
            ->order_by('user_badges.earned_at', 'DESC')
            ->get()
            ->result();

        // ── Earned badge IDs for quick lookup ─────────────────────
        $earned_ids = [];
        foreach ($data['earned_badges'] as $badge) {
            $earned_ids[] = $badge->id;
        }
        $data['earned_badge_ids'] = $earned_ids;

        // ── User stats ────────────────────────────────────────────
        $total_flights = $this->db
            ->where('user_id', $user_id)
            ->count_all_results('flights');

        $total_distance = $this->db
            ->select_sum('distance')
            ->where('user_id', $user_id)
            ->get('flights')
            ->row()->distance ?? 0;

        $overnight_flights = $this->db
            ->where('user_id', $user_id)
            ->where('DATE(departure_datetime) != DATE(arrival_datetime)')
            ->count_all_results('flights');

        $business_class = $this->db
            ->where('user_id', $user_id)
            ->where('cabin_class', 'business')
            ->count_all_results('flights');

        $countries_visited = $this->db
            ->select('COUNT(DISTINCT arrival_airport) as total')
            ->where('user_id', $user_id)
            ->get('flights')
            ->row()->total ?? 0;

        $data['stats'] = [
            'total_badges'     => count($data['earned_badges']),
            'total_flights'    => $total_flights,
            'total_distance'   => (int)$total_distance,
            'countries_visited'=> (int)$countries_visited,
            'overnight_flights'=> $overnight_flights,
            'business_class'   => $business_class,
        ];

        // ── Progress per badge ────────────────────────────────────
        // Maps criteria_type → actual user value
        $user_values = [
            'flights_count' => $total_flights,
            'countries_count'=> (int)$countries_visited,
            'distance'      => (int)$total_distance,
            'class'         => $business_class,
            'overnight'     => $overnight_flights,
        ];
        $data['user_values'] = $user_values;

        $this->load->view('layouts/header', ['page_title' => 'Badges']);
        $this->load->view('badges/badges_page', $data);
        $this->load->view('layouts/footer');
    }

    // ── AUTO-AWARD BADGES ─────────────────────────────────────────
    private function _check_and_award_badges($user_id)
    {
        // Get current stats
        $flights_count = $this->db
            ->where('user_id', $user_id)
            ->count_all_results('flights');

        $countries_count = (int)$this->db
            ->select('COUNT(DISTINCT arrival_airport) as total')
            ->where('user_id', $user_id)
            ->get('flights')
            ->row()->total ?? 0;

        $distance = (int)($this->db
            ->select_sum('distance')
            ->where('user_id', $user_id)
            ->get('flights')
            ->row()->distance ?? 0);

        $business_class = $this->db
            ->where('user_id', $user_id)
            ->where('cabin_class', 'business')
            ->count_all_results('flights');

        $overnight = $this->db
            ->where('user_id', $user_id)
            ->where('DATE(departure_datetime) != DATE(arrival_datetime)')
            ->count_all_results('flights');

        $user_values = [
            'flights_count'  => $flights_count,
            'countries_count'=> $countries_count,
            'distance'       => $distance,
            'class'          => $business_class,
            'overnight'      => $overnight,
        ];

        // Get already earned badge IDs
        $already_earned = $this->db
            ->where('user_id', $user_id)
            ->get('user_badges')
            ->result_array();

        $earned_ids = array_column($already_earned, 'badge_id');

        // Get all badges
        $all_badges = $this->db->get('badges')->result();

        foreach ($all_badges as $badge) {
            // Skip already earned
            if (in_array($badge->id, $earned_ids)) continue;

            $user_val = $user_values[$badge->criteria_type] ?? 0;

            // Award if user meets criteria
            if ($user_val >= $badge->criteria_value) {
                $this->db->insert('user_badges', [
                    'user_id'   => $user_id,
                    'badge_id'  => $badge->id,
                    'earned_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }
    }
}