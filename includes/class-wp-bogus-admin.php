<?php

if (!defined('ABSPATH')) {
    exit;
}

class WP_Bogus_Admin
{

    private $generator;

    public function __construct($generator)
    {
        $this->generator = $generator;
    }

    public function init()
    {
        add_action('admin_menu', [$this, 'add_menu_page']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
        add_action('wp_ajax_wp_bogus_generate', [$this, 'handle_generation']);
    }

    public function add_menu_page()
    {
        add_menu_page(
            'WP Bogus',
            'WP Bogus',
            'manage_options',
            'wp-bogus',
            [$this, 'render_page'],
            'dashicons-tickets-alt',
            80
        );
    }

    public function enqueue_assets($hook)
    {
        if ('toplevel_page_wp-bogus' !== $hook) {
            return;
        }

        wp_enqueue_style('wp-bogus-admin', WP_BOGUS_URL . 'assets/css/admin.css', [], WP_BOGUS_VERSION);
        wp_enqueue_script('wp-bogus-admin', WP_BOGUS_URL . 'assets/js/admin.js', ['jquery'], WP_BOGUS_VERSION, true);

        wp_localize_script('wp-bogus-admin', 'wpBogus', [
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('wp_bogus_generate'),
        ]);
    }

    public function render_page()
    {
        ?>
        <div class="wp-bogus-wrap">
            <header class="wp-bogus-header">
                <h1>WP Bogus Generator</h1>
                <p>Generate fun, movie-themed content for your WordPress site.</p>
            </header>

            <div class="wp-bogus-grid">
                <!-- Gravity Forms Card -->
                <div class="wp-bogus-card">
                    <div class="card-icon dashicons dashicons-feedback"></div>
                    <h2>Gravity Forms</h2>
                    <p>Create a movie quiz form with 12 bogus entries.</p>
                    <button class="wp-bogus-btn" data-action="gravity_forms">Generate Form & Entries</button>
                    <div class="status-message"></div>
                </div>

                <!-- Posts Card -->
                <div class="wp-bogus-card">
                    <div class="card-icon dashicons dashicons-admin-post"></div>
                    <h2>Posts</h2>
                    <p>Generate 5 blog posts with movie quotes and lists.</p>
                    <button class="wp-bogus-btn" data-action="posts">Generate Posts</button>
                    <div class="status-message"></div>
                </div>

                <!-- Pages Card -->
                <div class="wp-bogus-card">
                    <div class="card-icon dashicons dashicons-admin-page"></div>
                    <h2>Pages</h2>
                    <p>Generate 5 static pages with movie content.</p>
                    <button class="wp-bogus-btn" data-action="pages">Generate Pages</button>
                    <div class="status-message"></div>
                </div>

                <!-- Products Card -->
                <div class="wp-bogus-card">
                    <div class="card-icon dashicons dashicons-cart"></div>
                    <h2>WooCommerce Products</h2>
                    <p>Generate 5 products (e.g., Proton Pack, Hoverboard).</p>
                    <button class="wp-bogus-btn" data-action="products">Generate Products</button>
                    <div class="status-message"></div>
                </div>
            </div>

            <footer class="wp-bogus-footer">
                <p>Inspired by Ghostbusters, Big Trouble in Little China, Back to the Future, TMNT, and Nightmare on Elm Street.
                </p>
            </footer>
        </div>
        <?php
    }

    public function handle_generation()
    {
        check_ajax_referer('wp_bogus_generate', 'nonce');

        if (!current_user_can('manage_options')) {
            wp_send_json_error('Permission denied.');
        }

        $action = isset($_POST['generation_type']) ? sanitize_text_field($_POST['generation_type']) : '';
        $result = false;
        $message = '';

        switch ($action) {
            case 'gravity_forms':
                $form_id = $this->generator->generate_gravity_form();
                if (is_wp_error($form_id)) {
                    wp_send_json_error($form_id->get_error_message());
                }
                $entries = $this->generator->generate_gravity_entries($form_id);
                if (is_wp_error($entries)) {
                    wp_send_json_error($entries->get_error_message());
                }
                $message = sprintf('Created Form ID %d with %d entries.', $form_id, count($entries));
                break;

            case 'posts':
                $ids = $this->generator->generate_posts('post', 5);
                $message = sprintf('Created %d posts.', count($ids));
                break;

            case 'pages':
                $ids = $this->generator->generate_posts('page', 5);
                $message = sprintf('Created %d pages.', count($ids));
                break;

            case 'products':
                if (!class_exists('WooCommerce')) {
                    wp_send_json_error('WooCommerce is not active.');
                }
                $ids = $this->generator->generate_posts('product', 5);
                $message = sprintf('Created %d products.', count($ids));
                break;

            default:
                wp_send_json_error('Invalid action.');
        }

        wp_send_json_success($message);
    }
}
