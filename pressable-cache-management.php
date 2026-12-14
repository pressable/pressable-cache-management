<?php
/*
Plugin Name:  Pressable Cache Management
Description:  Pressable cache management made easy
Plugin URI:   https://pressable.com/knowledgebase/pressable-cache-management-plugin/#overview
Author:       Pressable CS Team
Version:      6.6.5
Requires at least: 5.0
Tested up to: 6.7
Requires PHP: 7.4
Text Domain:  pressable_cache_management
Domain Path:  /languages
License:      GPL v2 or later
License URI:  https://www.gnu.org/licenses/gpl-2.0.txt
*/

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// ─── GitHub Auto-Updates via plugin-update-checker (YahnisElsts/plugin-update-checker) ──
// Library lives at: includes/plugin-update-checker/plugin-update-checker.php
// How updates are triggered: create a GitHub Release (or tag) on the repo and
// bump the Version header in this file. WordPress will show the update notice
// to all sites running the plugin within ~12 hours.
require_once plugin_dir_path( __FILE__ ) . 'includes/plugin-update-checker/plugin-update-checker.php';

use YahnisElsts\PluginUpdateChecker\v5\PucFactory;

$pcm_update_checker = PucFactory::buildUpdateChecker(
    'https://github.com/pressable/pressable-cache-management/', // GitHub repo URL (with trailing slash)
    __FILE__,                                                     // Full path to main plugin file
    'pressable-cache-management'                                  // Plugin slug (folder name)
);

// Use tagged GitHub Releases as the update source.
// To release an update: tag the commit as v5.x.x in GitHub and publish a Release.
$pcm_update_checker->getVcsApi()->enableReleaseAssets();

// ─── Friendly notice when update checks are rate-limited ─────────────────────
// Pressable sites share outbound IPs, and the update source allows only 60
// unauthenticated checks per hour per IP, so "Check for Updates" can fail with
// 403/429 errors that mean nothing to a site owner. Replace them with a plain
// message saying when to try again.
add_action( 'puc_api_error', function ( $error, $response, $url, $slug ) {
    if ( 'pressable-cache-management' !== $slug ) {
        return;
    }
    $code = (int) wp_remote_retrieve_response_code( $response );
    if ( 429 !== $code && ! ( 403 === $code && '0' === wp_remote_retrieve_header( $response, 'x-ratelimit-remaining' ) ) ) {
        return;
    }
    $reset = (int) wp_remote_retrieve_header( $response, 'x-ratelimit-reset' );
    if ( $reset <= time() ) {
        $reset = time() + HOUR_IN_SECONDS;
    }
    set_site_transient( 'pcm_update_check_limited', $reset, $reset - time() );
}, 10, 4 );

// Hide the raw error list while limited; the message below explains it.
add_filter( 'pre_set_site_transient_puc_manual_check_errors-pressable-cache-management', function ( $errors ) {
    return get_site_transient( 'pcm_update_check_limited' ) ? array() : $errors;
} );

add_filter( 'puc_manual_check_message-pressable-cache-management', function ( $message, $status ) {
    $reset = (int) get_site_transient( 'pcm_update_check_limited' );
    if ( 'update_available' === $status || $reset <= time() ) {
        return $message;
    }
    $minutes = max( 1, (int) ceil( ( $reset - time() ) / MINUTE_IN_SECONDS ) );
    return esc_html( sprintf(
        /* translators: %d: minutes until update checks work again */
        _n(
            'We couldn\'t check for updates to Pressable Cache Management just now, because this server has reached its limit of update checks for the hour. Your site and the plugin are working normally. Please try Check for Updates again in about %d minute, or contact Pressable Support and we\'ll update it for you.',
            'We couldn\'t check for updates to Pressable Cache Management just now, because this server has reached its limit of update checks for the hour. Your site and the plugin are working normally. Please try Check for Updates again in about %d minutes, or contact Pressable Support and we\'ll update it for you.',
            $minutes,
            'pressable_cache_management'
        ),
        $minutes
    ) );
}, 10, 2 );

// ─── Platform check ──────────────────────────────────────────────────────────
if ( ! defined( 'IS_PRESSABLE' ) ) {
    add_action( 'admin_notices', 'pcm_auto_deactivation_notice' );
    add_action( 'admin_init',    'deactivate_plugin_if_not_pressable' );
}

function deactivate_plugin_if_not_pressable() {
    deactivate_plugins( plugin_basename( __FILE__ ) );
}

function pcm_auto_deactivation_notice() {
    $style = 'margin:50px 20px 20px 0;background:#fff;'
           . 'border-left:4px solid #dd3a03;border-radius:0 8px 8px 0;'
           . 'padding:18px 20px;box-shadow:0 2px 8px rgba(4,0,36,.07);font-family:sans-serif;';
    echo '<div style="' . $style . '">';
    echo '<h3 style="margin:0 0 8px;color:#dd3a03;font-weight:700;">'
       . esc_html__( 'Attention!', 'pressable_cache_management' ) . '</h3>';
    echo '<p style="margin:0;color:#040024;">'
       . esc_html__( 'This plugin is not supported on this platform.', 'pressable_cache_management' ) . '</p>';
    echo '</div>';
}

// ─── i18n – load translations (en_US, es_ES, fr_FR, etc.) ───────────────────
function pressable_cache_management_load_textdomain() {
    // Third parameter must be relative to WP_PLUGIN_DIR (no leading slash, no absolute path)
    load_plugin_textdomain(
        'pressable_cache_management',
        false,
        dirname( plugin_basename( __FILE__ ) ) . '/languages/'
    );
}
add_action( 'plugins_loaded', 'pressable_cache_management_load_textdomain' );

// ─── Admin-only includes ─────────────────────────────────────────────────────
if ( is_admin() ) {
    require_once plugin_dir_path( __FILE__ ) . 'admin/admin-menu.php';
    require_once plugin_dir_path( __FILE__ ) . 'admin/settings-page.php';
    require_once plugin_dir_path( __FILE__ ) . 'admin/settings-register.php';
    require_once plugin_dir_path( __FILE__ ) . 'admin/settings-callbacks.php';
    require_once plugin_dir_path( __FILE__ ) . 'admin/settings-validate.php';
    require_once plugin_dir_path( __FILE__ ) . 'remove_old_mu_plugins.php';

    // Must load turn_on_off BEFORE purge (purge reuses pcm_edge_notice)
    require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/turn_on_off_edge_cache.php';
    require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/purge_edge_cache.php';
    require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/flush_object_cache.php';
    require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/extend_batcache.php';
    require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/object_cache_admin_bar.php';
    require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/flush_batcache_for_woo_individual_page.php';
    require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/exclude_pages_from_batcache.php';
    require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/flush_batcache_for_particular_page.php';
    require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/remove_pressable_branding.php';
    require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/defensive_mode_edge_cache.php';
    require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/cache_preload.php';
    require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/woo_cart_cache.php';
    require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/batcache_diagnose.php';
}

// ─── Front-end + admin cache flush triggers ──────────────────────────────────
// Leaves at its first line on every request except the status check's own traced request.
require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/batcache_trace.php';
require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/flush_batcache_url.php';
require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/flush_cache_on_theme_plugin_update.php';
require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/flush_cache_on_page_edit.php';
require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/flush_cache_on_page_post_delete.php';
require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/flush_cache_on_comment_delete.php';
require_once plugin_dir_path( __FILE__ ) . 'admin/custom-functions/flush_single_page_toolbar.php';

// ─── Settings link on plugin list page ──────────────────────────────────────
function pcm_settings_link( $links ) {
    $settings_link = '<a href="admin.php?page=pressable_cache_management">'
                   . esc_html__( 'Settings', 'pressable_cache_management' ) . '</a>';
    array_unshift( $links, $settings_link );
    return $links;
}
add_filter( 'plugin_action_links_' . plugin_basename( __FILE__ ), 'pcm_settings_link' );
