<?php
/*
Plugin Name: MineNepal Avatar
Plugin URI: https://news.minenepal.xyz/
Description: Automatically sets WordPress user avatars to their Minecraft skin based on username.
Version: 1.0
Author: MineNepal
Author URI: https://kiratdewas.minenepal.xyz/
License: MIT
*/

if (!defined('ABSPATH')) exit; // Exit if accessed directly

/**
 * Replace WordPress avatars with Minecraft skins
 */
function minenepal_avatar($avatar, $id_or_email, $size, $default, $alt) {
    $user = false;

    if (is_numeric($id_or_email)) {
        $user = get_user_by('id', (int) $id_or_email);
    } elseif (is_object($id_or_email)) {
        if (!empty($id_or_email->user_id)) {
            $user = get_user_by('id', (int) $id_or_email->user_id);
        }
    } else {
        $user = get_user_by('email', $id_or_email);
    }

    if ($user && $user->user_login) {
        $username = $user->user_login;
        // Minecraft skin bust URL
        $skin_url = 'https://render.crafty.gg/3d/bust/' . urlencode($username);
        // Build avatar HTML
        $avatar = "<img alt='" . esc_attr($alt) . "' src='" . esc_url($skin_url) . "' class='avatar avatar-{$size} photo' height='{$size}' width='{$size}' />";
    }

    return $avatar;
}

add_filter('get_avatar', 'minenepal_avatar', 10, 5);

