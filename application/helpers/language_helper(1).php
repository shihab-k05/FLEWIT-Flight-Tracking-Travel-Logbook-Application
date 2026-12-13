<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Language Helper
 * ---------------------------------------------------------------
 * Call lang('key') in any view to get the translated string.
 * Falls back to the key name itself if translation is missing.
 *
 * How it works:
 *  1. On first call, reads the user's language_code from session
 *  2. Loads that language's JSON translations from the DB
 *  3. Stores in CI session cache so DB is only hit once per session
 *  4. Returns translated string for the given key
 * ---------------------------------------------------------------
 */

if (!function_exists('lang')) {

    function lang($key)
    {
        $CI =& get_instance();

        // Load translations into session cache if not already loaded
        $lang_code    = $CI->session->userdata('app_lang') ?: 'en';
        $session_key  = 'lang_translations_' . $lang_code;
        $translations = $CI->session->userdata($session_key);

        if (empty($translations)) {
            // Fetch from DB
            $row = $CI->db
                ->select('translations')
                ->where('code', $lang_code)
                ->where('is_active', 1)
                ->get('languages')
                ->row();

            if ($row && !empty($row->translations)) {
                $translations = json_decode($row->translations, true);
            }

            // Fallback: try English if the selected language has no translations
            if (empty($translations) && $lang_code !== 'en') {
                $en = $CI->db
                    ->select('translations')
                    ->where('code', 'en')
                    ->get('languages')
                    ->row();
                $translations = ($en && $en->translations)
                    ? json_decode($en->translations, true)
                    : [];
            }

            if (!empty($translations)) {
                $CI->session->set_userdata($session_key, $translations);
            }
        }

        // Return translated string or fallback to the key
        return isset($translations[$key]) ? $translations[$key] : $key;
    }
}


/**
 * reload_lang()
 * ---------------------------------------------------------------
 * Call this after a user changes their language so the old
 * cached translations are cleared from session.
 * ---------------------------------------------------------------
 */
if (!function_exists('reload_lang')) {

    function reload_lang($new_code = null)
    {
        $CI =& get_instance();

        // Clear all cached language keys from session
        $codes = $CI->db->select('code')->get('languages')->result();
        foreach ($codes as $lang) {
            $CI->session->unset_userdata('lang_translations_' . $lang->code);
        }

        // Update session language if a new code is provided
        if ($new_code) {
            $CI->session->set_userdata('app_lang', $new_code);
        }
    }
}


/**
 * get_all_lang_keys()
 * ---------------------------------------------------------------
 * Returns the master key list from English (used in admin panel
 * when adding a new language so all keys are shown as a form).
 * ---------------------------------------------------------------
 */
if (!function_exists('get_all_lang_keys')) {

    function get_all_lang_keys()
    {
        $CI =& get_instance();
        $en = $CI->db
            ->select('translations')
            ->where('code', 'en')
            ->get('languages')
            ->row();

        if ($en && $en->translations) {
            return json_decode($en->translations, true);
        }
        return [];
    }
}