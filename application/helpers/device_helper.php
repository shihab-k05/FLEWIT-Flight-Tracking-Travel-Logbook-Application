<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * FLEWLT Device Helper
 * Detects device type server-side via User-Agent + JS cookie fallback
 * Breakpoints: Mobile <768px | Tablet 768-1024px | Desktop >1024px
 */

function get_device() {
    // 1. Cookie override — set by JS when UA detection doesn't match screen width
    if (!empty($_COOKIE['flewlt_device'])) {
        $d = $_COOKIE['flewlt_device'];
        if (in_array($d, ['mobile', 'tablet', 'desktop'])) return $d;
    }

    $ua = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');

    // 2. Tablet first (iPad, Android tablet, Kindle, etc.)
    if (preg_match('/(tablet|ipad|playbook|silk)|(android(?!.*mobile))/i', $ua)) {
        return 'tablet';
    }

    // 3. Mobile
    if (preg_match('/(mobile|android|iphone|ipod|blackberry|opera mini|iemobile|wpdesktop|windows phone)/i', $ua)) {
        return 'mobile';
    }

    // 4. Default desktop
    return 'desktop';
}

/**
 * Returns the device-specific view path.
 * Usage: device_view('flights/flights_grid_page')
 * Returns e.g.: 'flights/mobile/flights_grid_page'
 */
function device_view($view_path) {
    $device = get_device();
    $parts  = explode('/', $view_path);
    $file   = array_pop($parts);
    $dir    = implode('/', $parts);
    return ($dir ? $dir . '/' : '') . $device . '/' . $file;
}