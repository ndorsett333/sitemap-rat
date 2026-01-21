<?php
/**
 * Plugin Name: Sitemap Rat
 * Plugin URI: https://yourwebsite.com/sitemap-rat-plugin
 * Description: A WordPress plugin for generating and managing sitemaps.
 * Version: 1.0.0
 * Author: Your Name
 * Author URI: https://yourwebsite.com
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: sitemap-rat
 * Domain Path: /languages
 */

// If this file is called directly, abort.
if (!defined('WPINC')) {
    die;
}

/**
 * Currently plugin version.
 */
define('SITEMAP_VERSION', '1.0.0');

/**
 * The code that runs during plugin activation.
 */
function activate_sitemap() {
    require_once plugin_dir_path(__FILE__) . 'includes/class-sitemap-activator.php';
    Sitemap_Activator::activate();
}

/**
 * The code that runs during plugin deactivation.
 */
function deactivate_sitemap() {
    require_once plugin_dir_path(__FILE__) . 'includes/class-sitemap-deactivator.php';
    Sitemap_Deactivator::deactivate();
}

register_activation_hook(__FILE__, 'activate_sitemap');
register_deactivation_hook(__FILE__, 'deactivate_sitemap');

/**
 * The core plugin class that is used to define internationalization,
 * admin-specific hooks, and public-facing site hooks.
 */
require plugin_dir_path(__FILE__) . 'includes/class-sitemap.php';

/**
 * Begins execution of the plugin.
 */
function run_sitemap() {
    $plugin = new Sitemap();
    $plugin->run();
}
run_sitemap();