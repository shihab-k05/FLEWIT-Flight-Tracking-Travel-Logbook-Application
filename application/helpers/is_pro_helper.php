<?php
function is_pro_user()
{
    $CI =& get_instance();

    $user_id = $CI->session->userdata('user_id');

    if (!$user_id) return false;

    $CI->db->where("id", $user_id);
    $user = $CI->db->get("users")->row();

    return ($user && $user->is_pro == 1);
}
?>