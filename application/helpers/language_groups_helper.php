<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Language Groups Helper
 * File: application/helpers/language_groups_helper.php
 *
 * Load with: $this->load->helper('language_groups');
 *
 * Tables used:
 *   language_groups       — id, group_name, group_slug, group_description, is_system, sort_order
 *   language_key_mappings — id, key_name, group_id, sort_order
 *   languages             — code, translations (JSON)
 *
 * NOTE: get_all_lang_keys() is defined in language_helper.php (reads from DB).
 * Do NOT redefine it here to avoid conflicts.
 */


/**
 * Load all groups from DB, each with their mapped keys in sort order.
 *
 * Returns:
 * [
 *   [
 *     'id'                => 1,
 *     'group_name'        => 'Navigation',
 *     'group_slug'        => 'nav',
 *     'group_description' => '...',
 *     'is_system'         => 1,
 *     'sort_order'        => 10,
 *     'keys'              => [ ['key_name' => 'nav_dashboard', 'sort_order' => 0], ... ]
 *   ],
 *   ...
 * ]
 */
if (!function_exists('get_language_groups'))
{
    function get_language_groups($db)
    {
        $groups = $db
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('language_groups')
            ->result_array();

        foreach ($groups as &$group) {
            $group['keys'] = $db
                ->where('group_id', $group['id'])
                ->order_by('sort_order', 'ASC')
                ->order_by('id', 'ASC')
                ->get('language_key_mappings')
                ->result_array();
        }
        unset($group);

        return $groups;
    }
}


/**
 * Build a slug → [label, desc, id] map for view tabs.
 *
 * Input:  result of get_language_groups()
 * Output: [ 'nav' => ['label' => 'Navigation', 'desc' => '...', 'id' => 1], ... ]
 */
if (!function_exists('groups_to_tab_map'))
{
    function groups_to_tab_map($groups)
    {
        $map = [];
        foreach ($groups as $g) {
            $map[$g['group_slug']] = [
                'label' => $g['group_name'],
                'desc'  => $g['group_description'] ?? '',
                'id'    => (int) $g['id'],
            ];
        }
        return $map;
    }
}


/**
 * Build a key_name → group_slug lookup (O(1) access in views).
 *
 * Input:  result of get_language_groups()
 * Output: [ 'nav_dashboard' => 'nav', 'btn_save' => 'btn', ... ]
 */
if (!function_exists('build_key_group_map'))
{
    function build_key_group_map($groups)
    {
        $map = [];
        foreach ($groups as $g) {
            foreach ($g['keys'] as $k) {
                $map[$k['key_name']] = $g['group_slug'];
            }
        }
        return $map;
    }
}


/**
 * Get the group_id for a single key. Returns int or null if unmapped.
 */
if (!function_exists('get_key_group'))
{
    function get_key_group($db, $key_name)
    {
        $row = $db
            ->select('group_id')
            ->where('key_name', $key_name)
            ->get('language_key_mappings')
            ->row();

        return $row ? (int) $row->group_id : null;
    }
}