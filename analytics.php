<?php
/**
 * Plugin Name: BA Analytics
 * Description: Analytics builder for your website.
 * Version:     1.0.0
 * Author:      Bjornar Schinkel
 */

if (!defined('ABSPATH')) {
    exit; // Prevent direct access
}

// Plugin constants (keep here)
define('BA_ANALYTICS_PATH', plugin_dir_path(__FILE__));
define('BA_ANALYTICS_URL', plugin_dir_url(__FILE__));
define('BA_ANALYTICS_VERSION', '1.0.0');

if (file_exists(__DIR__ . '/vendor/autoload.php')) {
    require_once __DIR__ . '/vendor/autoload.php';
}

use YahnisElsts\PluginUpdateChecker\v5\PucFactory;

function ba_analytics_activate() {
    
}
register_activation_hook(__FILE__, 'ba_analytics_activate');

/**
 * Plugin deactivation hook
 */
function ba_analytics_deactivate() {
    
}
register_deactivation_hook(__FILE__, 'ba_analytics_deactivate');

/**
 * Init plugin
 */
function ba_analytics_init() {
    // Load files later
}
add_action('init', 'ba_analytics_init');

function ba_analytics_update_check()
{
    $installed = get_option('ba_analytics_version');

    if ($installed !== BA_ANALYTICS_VERSION)
    {
        ba_analytics_run_updates($installed);
        update_option('ba_analytics_version', BA_ANALYTICS_VERSION);
    }
}

add_action('plugins_loaded', 'ba_analytics_update_check');

// ----------------------
// GitHub Auto Update
// ----------------------

// Require the Plugin Update Checker library
require_once ba_analytics_PATH . 'vendor/yahnis-elsts/plugin-update-checker/plugin-update-checker.php';

$updateChecker = PucFactory::buildUpdateChecker(
    'https://github.com/GITFalz/ba-analytics/', // GitHub repo URL
    __FILE__,                                      // Full path to the main plugin file
    'ba-chatbot'                                   // Plugin slug (folder name)
);

// Optional: use a GitHub release instead of the default branch
$updateChecker->setBranch('main'); // or 'master' if your default branch is master