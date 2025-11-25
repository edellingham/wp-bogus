<?php
/**
 * Plugin Name: WP Bogus
 * Plugin URI: https://cloudnineweb.co
 * Description: A lightweight, minimalistic plugin to generate bogus Gravity Forms entries, forms, pages, posts, products, and categories using fun movie themes.
 * Version: 1.0.0
 * Author: Cloud Nine Web
 * Author URI: https://cloudnineweb.co
 * License: GPL2
 * Text Domain: wp-bogus
 */

if (!defined('ABSPATH')) {
    exit;
}

define('WP_BOGUS_VERSION', '1.0.0');
define('WP_BOGUS_PATH', plugin_dir_path(__FILE__));
define('WP_BOGUS_URL', plugin_dir_url(__FILE__));

require_once WP_BOGUS_PATH . 'includes/class-wp-bogus-generator.php';
require_once WP_BOGUS_PATH . 'includes/class-wp-bogus-admin.php';

function wp_bogus_init()
{
    $generator = new WP_Bogus_Generator();
    $admin = new WP_Bogus_Admin($generator);
    $admin->init();
}
add_action('plugins_loaded', 'wp_bogus_init');
